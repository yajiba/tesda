<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Auth;
use Yajra\DataTables\DataTables;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\SchoolYearHelper;

class AssessorController extends Controller
{
    public function index() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID', Auth::id())
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();
        return view('assessor.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'assessqualification' =>  $assessqualification,
            'user' => Auth::id()
        ]);
    }
    public function students()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('id', 4);
        })->get();
        $classifications = Classification::all();
        $documents = Document::all();
        return view('student.list', [
            'students' => $users,
            'classifications' => $classifications,
            'documents' => $documents,
            'page_title' => 'Students',
        ]);

    }
    public function qualification()
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID',Auth::id())
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();

        return view('assessor.qualification', [
            'assessqualification' =>  $assessqualification,
            'page_title' => 'Qualifications'
        ]);
    }
    public function datatable_assessorqualification_list($id)
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID', $id)
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();
        return DataTables::of($assessqualification)->make(true);

    }
    public function schedules()
    {

        $qualifications = DB::table('qualification_enrollee_assessor as a')
            ->join('qualification_enrollee as b', 'a.qual_enrollee_id', '=', 'b.id')
            ->join('trainer_qualifications as c', 'b.trainer_qualID', '=', 'c.id')
            ->join('qualification as e', 'c.qualificationID', '=', 'e.id')
            ->select(
                'c.id as TrainerQualID',
                'c.date_finished',
                'c.date_assessment',
                'e.qual_description',
                'e.nc_type',
                'c.sy',
                'c.tq_status',
                'c.qualificationID',
                'a.qual_enrollee_id',
                'b.trainer_qualID',
                'a.assessor_id',
                DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM users f WHERE f.id = c.trainerID ) as trainer_name"),
            )
            ->where('a.assessor_id', Auth::id())
            ->get();

        // Use Laravel collection to filter unique TrainerQualID
        $uniqueQualifications = $qualifications->unique('TrainerQualID');


        return view('assessor.schedules', [
            'trainerqualificationschedule' =>  $uniqueQualifications,
            'page_title' => 'Schedules'
        ]);
    }
    public function datatable_schedule_list()
    {

         $qualifications = DB::table('qualification_enrollee_assessor as a')
            ->join('qualification_enrollee as b', 'a.qual_enrollee_id', '=', 'b.id')
            ->join('trainer_qualifications as c', 'b.trainer_qualID', '=', 'c.id')
            ->join('qualification as e', 'c.qualificationID', '=', 'e.id')
            ->select(
                'c.id as TrainerQualID',
                'c.date_finished',
                'c.date_assessment',
                'e.qual_description',
                'e.nc_type',
                'c.sy',
                'c.tq_status',
                'c.qualificationID',
                'a.qual_enrollee_id',
                'b.trainer_qualID',
                'a.assessor_id',
                DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM users f WHERE f.id = c.trainerID ) as trainer_name"),
            )
            ->where('a.assessor_id', Auth::id())
            ->get();

        // Use Laravel collection to filter unique TrainerQualID
        $uniqueQualifications = $qualifications->unique('TrainerQualID');

        return DataTables::of($uniqueQualifications)->make(true);
    }
}
