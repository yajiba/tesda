<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use Yajra\DataTables\DataTables;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\SchoolYearHelper;
use App\Models\TrainerQualification;


class TrainerController extends Controller
{
    public function index() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.trainerID', Auth::id())
        ->where('trainer_qualifications.tq_type',2)
        ->orderBy('trainer_qualifications.id', 'desc')
        ->select(
            'qualification.*',
            'trainer_qualifications.*',
            'trainer_qualifications.id as trainqualID'
        )
        ->get();

    $trainertmc = DB::table('trainer_assessor_tmc')
        ->where('trainer_assessor_tmcID', Auth::id())
        ->get();

    $trainernttc = DB::table('trainer_assessor_nttc')
        ->where('trainer_assessor_ID', Auth::id())
        ->get();

    return view('trainer.dashboard', [
        'trainerqualification' =>  $trainerqualification,
        'trainertmc' =>  $trainertmc,
        'trainernttc' =>  $trainernttc,
        'page_title' => 'Qualification',
        'sy' => $schoolYear,
        'user' => Auth::id()
    ]);

    }
    public function qualification_schedules() {
        $selectedSemSy = $this->getSemSyUserlogged2();

            $w_sy = optional($selectedSemSy)->w_sy;

            $trainerId = Auth::id();

            $trainerqualificationschedule = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type',1)
            ->where('trainer_qualifications.sy',$w_sy)
            ->select(
                'qualification.*',
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                'trainer_qualifications.*',
                'trainer_qualifications.id as trainqualID'
            )
            ->get();

            return view('trainer.qualification_schedules', [
                'trainerqualificationschedule' =>  $trainerqualificationschedule,
                'page_title' => $this->show_trainer_name($trainerId)
            ]);


    }
    public function datatable_qualificationschedule_list()
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        if ($selectedSemSy) {
            $w_sy = optional($selectedSemSy)->w_sy;
            $trainerqualificationschedule = DB::table('trainer_qualifications')
                    ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                    //->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
                    ->where('trainer_qualifications.trainerID', Auth::id())
                    ->where('trainer_qualifications.tq_type',1)
                    ->where('trainer_qualifications.sy',$w_sy)
                    ->select(
                        'qualification.*',
                        DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                        'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                        'trainer_qualifications.id as trainqualID', // Select the 'name' column from 'qualification' table with an alias
                        )
                    ->get();
            return DataTables::of($trainerqualificationschedule)->make(true);
        } else {
            return DataTables::of([])->make(true);
        }
    }
    public function getSemSyUserlogged2(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->first();
        return $quer2;
    }
    public function show_trainer_name($id)
    {
        $trainer = User::find($id);
        return $trainer->fname." ".$trainer->lname;
    }
    public function view_trainerSchedules_enrollee(Request $request, $id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
        ->where('trainer_qualID', $trainerSchedId)
        ->get();

        return view('admin.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);
    }
    public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.id', $id)
        ->first();

        return $trainerqualification->qual_code;
    }

}
