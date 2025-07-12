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
use App\Models\Enrollee_Grade;
use App\Models\TrainerQualification;
use App\Models\Enrollee_Assessor;
use App\Models\Enrollee_Assessor_Grade;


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
    public function datatable_trainerqualificationscheduleenrollee_list($id)
    {
        $roles_id = Auth::user()->roles_id;
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                    'qualification_enrollee.id as enrollID', // Select the 'name' column from 'qualification' table with an alias
                    DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id) as enroll_assessor_id"),
                    DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id) as assessor_id"),
                    DB::raw("(SELECT CONCAT(b.lname, ', ', COALESCE(b.fname, ''), ' ', COALESCE(b.mname, '')) FROM qualification_enrollee_assessor a JOIN users b ON a.assessor_id = b.id WHERE a.qual_enrollee_id = qualification_enrollee.id) AS assessor_name"),
                    DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                    DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id) as average_ass'),
                    DB::raw('(SELECT CASE
                                    WHEN AVG(grades) > 0 AND AVG(grades) < 4 THEN "Competent"
                                    ELSE "Not Yet Competent"
                                END AS remarks FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as remarks'),
                    DB::raw('(SELECT CASE WHEN MAX(grades >=5 ) THEN TRUE ELSE FALSE END AS result FROM enrollee_grade WHERE enrollee_grade.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
                    )
                ->get();
        // Add roles_id to each record
        $trainerqualificationscheduleenrollee->transform(function ($item) use ($roles_id) {
            $item->roles_id = $roles_id;
            return $item;
        });
        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }
    public function count_pending_request(){
        $pendingCount = DB::table('dop_request')
            ->where('status', 1)
            ->count();
        return $pendingCount;
    }
    public function getSemSyUserlogged(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return $quer2;
    }
    public function datatable_viewgrades_list($id)
    {
        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $id)
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.*',
                    'enrollee_grade.id as enrollID'
                )
                ->get();
        return DataTables::of($enrolleegrade)->make(true);
    }
    public function saveChangesIndividualGrade(Request $request){

        $individualGrade = Enrollee_Grade::find($request->input('id'));

        try {
            DB::beginTransaction();

            $validatedIndividualGrade = $request->validate([
                'id' => 'required',
                'grades' => 'required|numeric|gt:0',
            ],[
                'grades.required' => "Grade is required.",
                'grades.numeric' => "Provided grade is invalid.",
                'grades.gt' => 'The grade field must be greater than 0.',
            ]);
            $individualGrade_update = $individualGrade->update($validatedIndividualGrade);

            if($individualGrade_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grade was Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
    }
    public function inputGrade(Request $request){
        $jsonData = $request->getContent();
        $data = json_decode($jsonData, true);
        $allEnrollmentID = null;
        $allGrades = null;

        if (isset($data['allEnrollmentID'])) {
            $allEnrollmentID = $data['allEnrollmentID'];
        }

        if (isset($data['allGrades'])) {
            $allGrades = $data['allGrades'];
        }

        $naayError = false;

        for($a=0; $a < sizeof($allEnrollmentID)-1; $a++ ){
            DB::beginTransaction();
            $enrolleegrade = Enrollee_Grade::find($allEnrollmentID[$a]);
            if(!$enrolleegrade){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Enrollee ID not found! '.$a
                ],404);
            }else {
                try {
                    $inputGrade = Enrollee_Grade::where('id', $allEnrollmentID[$a])->update( ['grades'=>$allGrades[$a]] );
                    DB::commit();
                } catch (\Exception $e) {
                    $naayError = true;
                    break;
                }
            }
        }

        if($naayError==false){
            return response()->json(['status'=> 'success', 'message' => 'Grades Successfully Saved!'], 200);

        }else{
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }

    }
    public function assignAssessor(Request $request){

        try {
            DB::beginTransaction();
            $validatedEnrollee = $request->validate([
                'assessor_id' => 'required',
                'qual_enrollee_id' => 'required',
                'qual_enrollee_status' => 'required'
            ]);
            $newEnrollee = Enrollee_Assessor::create($validatedEnrollee);
            $insertedId = $newEnrollee->id;

            $result = DB::table('qualification_competencies as a')
                ->join('trainer_qualifications as b', 'a.qual_id', '=', 'b.qualificationID')
                ->join('qualification_enrollee as c', 'b.id', '=', 'c.trainer_qualID')
                ->where('c.id', $request->input('qual_enrollee_id'))
                ->select('a.id as qual_comp_id', 'a.comp_category', 'a.comp_desc')
                ->get();

                if($result->isEmpty()){
                    // If there are no competencies, rollback and return an error response
                    DB::rollback();
                    return response()->json(['status' => 'failed', 'message' => 'Qualification has no competencies yet!'], 422);
                }

                $proceed = true;

                    foreach ($result as $row) {

                        $query = DB::table('qualification_enrollee_assessor_grades')->insert(
                            [
                                'qual_comp_id'=>$row->qual_comp_id,
                                'qual_enrollee_assessor_id'=>$insertedId,
                                'grades'=> 0.00,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        if(!$query){
                            $proceed = false;
                            break;
                        }
                    }

            if($result && $proceed==true){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Assessor Successfully Assigned!'], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }

    }

}
