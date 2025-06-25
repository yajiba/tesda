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
    public function assessment($id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee as a')
        ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
        ->where('b.assessor_id', Auth::id())
        ->where('a.trainer_qualID', $trainerSchedId)
        ->get();

        return view('assessor.assessment', [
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
    public function datatable_qualificationscheduleenrollee_list($id) {
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('qualification_enrollee_assessor', 'qualification_enrollee_assessor.qual_enrollee_id', '=', 'qualification_enrollee.id')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->where('qualification_enrollee_assessor.assessor_id', Auth::id())
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                    'qualification_enrollee.id as enrollID', // Select the 'name' column from 'qualification' table with an alias
                    DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as enroll_assessor_id"),
                    DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as assessor_id"),
                    DB::raw("(SELECT CONCAT(lname, ', ', COALESCE(fname, ''), ' ', mname) FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as assessor_name"),
                    DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                    DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id) as average_ass'),
                    DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN "Not Yet Competent" ELSE "Competent" END AS result FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id ) as remarks'),
                    //if the composition of the average contains grades above or equal to 4 or less than 0
                    DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN TRUE ELSE FALSE END AS result FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
                    )
                ->get();
        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }


}
