<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;


use Yajra\DataTables\DataTables;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\SchoolYearHelper;

use App\Models\Enrollee_Grade;
use App\Models\TrainerQualification;
use App\Models\Enrollee_Assessor;
use App\Models\Enrollee_Assessor_Grade;

use Illuminate\Support\Facades\Hash;




class TrainerController extends Controller
{
    public function index() {
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;
        $schoolYear = SchoolYearHelper::getSchoolYear();

        // If no semester/year is selected, use current school year as fallback
        if (!$w_sy) {
            $w_sy = $schoolYear;
        }

        // Get trainer qualifications (educational background)
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.trainerID', $trainerId)
        ->where('trainer_qualifications.tq_type',2)
        ->orderBy('trainer_qualifications.id', 'desc')
        ->select(
            'qualification.*',
            'trainer_qualifications.*',
            'trainer_qualifications.id as trainqualID'
        )
        ->get();

        $trainertmc = DB::table('trainer_assessor_tmc')
            ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $trainerId)
            ->where('trainer_assessor_tmc.owner_type', 'Trainer')
            ->select(
                'trainer_assessor_tmc.*',
                'trainer_assessor_tmc.id as train_assessor_tmcID_table'
            )
            ->get();

        $trainernttc = DB::table('trainer_assessor_nttc')
            ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
            ->where('trainer_assessor_nttc.trainer_assessor_ID', $trainerId)
            ->where('trainer_assessor_nttc.owner_type', 'Trainer')
            ->select(
                'qualification.*',
                'trainer_assessor_nttc.*',
                'trainer_assessor_nttc.id as train_assessor_nttc_ID'
            )
            ->get();

        // Calculate statistics for the current semester/year
        $stats = $this->calculateTrainerStats($trainerId, $w_sy);

        // Get current training schedules
        $currentSchedules = $this->getCurrentTrainingSchedules($trainerId, $w_sy);

        // Get recent activities
        $recentActivities = $this->getRecentActivities($trainerId, $w_sy);

        return view('trainer.dashboard', [
            'trainerqualification' =>  $trainerqualification,
            'trainertmc' =>  $trainertmc,
            'trainernttc' =>  $trainernttc,
            'page_title' => 'Qualification',
            'sy' => $schoolYear,
            'user' => $trainerId,
            'stats' => $stats,
            'currentSchedules' => $currentSchedules,
            'recentActivities' => $recentActivities,
            'trainerName' => $this->show_trainer_name($trainerId)
        ]);
    }

    private function calculateTrainerStats($trainerId, $w_sy)
    {
        // Total active qualification schedules for current SY
        $activeSchedules = DB::table('trainer_qualifications')
            ->where('trainerID', $trainerId)
            ->where('tq_type', 1) // Training schedules
            ->where('tq_status', 1) // Active
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('sy', $w_sy);
            })
            ->count();

        // Total enrolled students in current SY
        $totalStudents = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 1)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->count();

        // Completed assessments count
        $completedAssessments = DB::table('trainer_qualifications')
            ->where('trainerID', $trainerId)
            ->where('tq_type', 1)
            ->where('tq_status', 0) // Completed
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('sy', $w_sy);
            })
            ->count();

        // Average student performance
        $avgPerformance = DB::table('enrollee_grade')
            ->join('qualification_enrollee', 'qualification_enrollee.id', '=', 'enrollee_grade.qual_enrollee_id')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->avg('grades') ?? 0;

        // Pass rate calculation
        $passRate = 0;
        if ($totalStudents > 0) {
            $passedStudents = DB::table('qualification_enrollee')
                ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                ->where('trainer_qualifications.trainerID', $trainerId)
                ->where('trainer_qualifications.tq_type', 1)
                ->when($w_sy, function($query, $w_sy) {
                    return $query->where('trainer_qualifications.sy', $w_sy);
                })
                ->whereRaw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) < 4 AND (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) > 0')
                ->count();
            $passRate = ($passedStudents / $totalStudents) * 100;
        }

        return [
            'activeSchedules' => $activeSchedules,
            'totalStudents' => $totalStudents,
            'completedAssessments' => $completedAssessments,
            'avgPerformance' => round($avgPerformance, 2),
            'passRate' => round($passRate, 1)
        ];
    }

    private function getCurrentTrainingSchedules($trainerId, $w_sy)
    {
        return DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 1)
            ->where('trainer_qualifications.tq_status', 1)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->select(
                'qualification.qual_code',
                'qualification.qual_description',
                'qualification.nc_type',
                'trainer_qualifications.date_started',
                'trainer_qualifications.date_finished',
                'trainer_qualifications.date_assessment',
                'trainer_qualifications.id as trainqualID',
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as enrolled_count')
            )
            ->orderBy('trainer_qualifications.date_assessment', 'asc')
            ->take(5)
            ->get();
    }

    private function getRecentActivities($trainerId, $w_sy)
    {
        // Get recent grade updates
        $recentGrades = DB::table('enrollee_grade')
            ->join('qualification_enrollee', 'qualification_enrollee.id', '=', 'enrollee_grade.qual_enrollee_id')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->select(
                'enrollee_grade.updated_at',
                'users.fname',
                'users.lname',
                'qualification_competencies.comp_desc',
                'enrollee_grade.grades',
                DB::raw("'grade_update' as activity_type")
            )
            ->orderBy('enrollee_grade.updated_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($activity) {
                // Convert updated_at string to Carbon instance
                $activity->updated_at = \Carbon\Carbon::parse($activity->updated_at);
                return $activity;
            });

        return $recentGrades;
    }

    public function datatable_trainer_tmc_list()
    {
        $id = Auth::id();
        $trainerassessortmc = DB::table('trainer_assessor_tmc')
                ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $id)
                ->where('trainer_assessor_tmc.owner_type',"Trainer")
                ->orderBy('trainer_assessor_tmc.id', 'desc')
                ->select(
                    'trainer_assessor_tmc.*',
                    'trainer_assessor_tmc.id as train_assessor_tmcID_table'
                )
                ->get();
        return DataTables::of($trainerassessortmc)->make(true);
    }

    public function datatable_trainer_qualifications_list()
    {
        $id = Auth::id();
        $trainerqualification = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type',2)
                ->orderBy('trainer_qualifications.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_qualifications.*',
                    'trainer_qualifications.id as trainqualID'
                )
                ->get();
        return DataTables::of($trainerqualification)->make(true);
    }

    public function datatable_trainer_nttc_list()
    {
        $id = Auth::id();
        $trainerassessornttc = DB::table('trainer_assessor_nttc')
                ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
                ->where('trainer_assessor_nttc.trainer_assessor_ID', $id)
                ->where('trainer_assessor_nttc.owner_type',"Trainer")
                ->orderBy('trainer_assessor_nttc.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_assessor_nttc.*',
                    'trainer_assessor_nttc.id as train_assessor_nttc_ID'
                )
                ->get();
        return DataTables::of($trainerassessornttc)->make(true);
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
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;

        // If no semester/year is selected, use current school year as fallback
        if (!$w_sy) {
            $w_sy = SchoolYearHelper::getSchoolYear();
        }

        $query = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 1)
            ->where('trainer_qualifications.sy', $w_sy)
            ->select(
                'qualification.qual_description',
                'qualification.nc_type',
                'trainer_qualifications.date_started',
                'trainer_qualifications.date_finished',
                'trainer_qualifications.date_assessment',
                'trainer_qualifications.sy',
                'trainer_qualifications.learning_delivery',
                'trainer_qualifications.tq_status',
                'trainer_qualifications.id as trainqualID',
                DB::raw('(SELECT COUNT(id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount')
            );

        return DataTables::of($query)
            ->addIndexColumn()
            ->make(true);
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
/*     public function view_trainerSchedules_enrollee(Request $request, $id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
        ->where('trainer_qualID', $trainerSchedId)
        ->get();

        return view('admin.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);
    } */
   /*  public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.id', $id)
        ->first();

        return $trainerqualification->qual_code;
    } */
    /* public function datatable_trainerqualificationscheduleenrollee_list($id)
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
    } */
    public function count_pending_request(){
        $pendingCount = DB::table('dop_request')
            ->where('status', 1)
            ->count();
        return $pendingCount;
    }
    /* public function getSemSyUserlogged(){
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

    } */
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

    public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.id', $id)
        ->first();

        return $trainerqualification->qual_code;
    }

    public function view_trainerSchedules_enrollee(Request $request, $id)
    {
        // Check if the trainer owns this qualification schedule
        $trainerSchedId = $id;
        $qualification = DB::table('trainer_qualifications')
            ->where('id', $trainerSchedId)
            ->where('trainerID', Auth::id())
            ->first();

        if (!$qualification) {
            abort(403, 'Unauthorized access to this qualification schedule.');
        }

        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
        ->where('trainer_qualID', $trainerSchedId)
        ->get();

        return view('trainer.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);
    }

    public function datatable_trainerqualificationscheduleenrollee_list($id)
    {
        // Check if the trainer owns this qualification schedule
        $qualification = DB::table('trainer_qualifications')
            ->where('id', $id)
            ->where('trainerID', Auth::id())
            ->first();

        if (!$qualification) {
            return DataTables::of([])->make(true);
        }

        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*',
                    'qualification_enrollee.id as enrollID',
                    'qualification_enrollee.qe_status',
                    DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as enroll_assessor_id"),
                    DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as assessor_id"),
                    DB::raw("(SELECT CONCAT(b.lname, ', ', COALESCE(b.fname, ''), ' ', COALESCE(b.mname, '')) FROM qualification_enrollee_assessor a JOIN users b ON a.assessor_id = b.id WHERE a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) AS assessor_name"),
                    DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                    DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qualification_enrollee.id) as average_ass'),
                    // Updated remarks logic
                    DB::raw('(SELECT 
                        CASE 
                            WHEN SUM(grades > 3) > 0 THEN "Not Yet Competent"
                            WHEN SUM(grades = 0) = COUNT(*) THEN "Not Yet Graded"
                            WHEN SUM(grades > 0 AND grades <= 3) = COUNT(*) THEN "Competent"
                            ELSE "Not Yet Graded"
                        END 
                        FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id
                    ) as remarks'),
                    DB::raw('(SELECT CASE WHEN MAX(grades >=5 ) THEN TRUE ELSE FALSE END AS result FROM enrollee_grade WHERE enrollee_grade.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
                    )
                ->get();
        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }

    public function view_student_grades($id)
    {
        $trainerId = Auth::id();

        // Check if the trainer owns the enrollee through the qualification schedule
        $enrolleeInfo = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->where('qualification_enrollee.id', $id)
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'qualification.qual_code',
                'qualification.qual_description',
                'trainer_qualifications.date_started',
                'trainer_qualifications.date_assessment',
                'qualification_enrollee.id as enrollee_id'
            )
            ->first();

        if (!$enrolleeInfo) {
            abort(403, 'You do not have permission to view these grades.');
        }

        $trainerName = $this->show_trainer_name($trainerId);
        $studentName = $enrolleeInfo->fname . ' ' . ($enrolleeInfo->mname ? $enrolleeInfo->mname . ' ' : '') . $enrolleeInfo->lname;

        return view('trainer.view_student_grades', [
            'page_title' => 'Student Grades - ' . $studentName,
            'trainerName' => $trainerName,
            'enrolleeInfo' => $enrolleeInfo,
            'studentName' => $studentName,
            'enrolleeId' => $id
        ]);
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
    public function datatable_viewgrades_list_old($id)
    {
        // Check if the trainer owns the enrollee through the qualification schedule
        $enrolleeCheck = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->where('qualification_enrollee.id', $id)
            ->where('trainer_qualifications.trainerID', Auth::id())
            ->first();

        if (!$enrolleeCheck) {
            return DataTables::of([])->make(true);
        }

        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $id)
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.comp_category',
                    'qualification_competencies.comp_desc',
                    'qualification_competencies.comp_status',
                    'enrollee_grade.id as enrollID'
                )
                ->get();

        return DataTables::of($enrolleegrade)
            ->editColumn('grades', function ($row) {
                if ($row->grades && $row->grades > 0) {
                    if ($row->grades >= 1 && $row->grades < 4) {
                        return '<span class="label label-lg font-weight-bold label-light-success label-inline">' . number_format($row->grades, 2) . '</span>';
                    } elseif ($row->grades >= 4) {
                        return '<span class="label label-lg font-weight-bold label-light-danger label-inline">' . number_format($row->grades, 2) . '</span>';
                    }
                    return number_format($row->grades, 2);
                } else {
                    return '<span class="text-muted">Not graded</span>';
                }
            })
            ->addColumn('status', function ($row) {
                if ($row->grades && $row->grades > 0) {
                    if ($row->grades >= 1 && $row->grades < 4) {
                        return '<span class="label label-lg font-weight-bold label-light-success label-inline">Competent</span>';
                    } elseif ($row->grades >= 4) {
                        return '<span class="label label-lg font-weight-bold label-light-warning label-inline">Not Yet Competent</span>';
                    }
                }
                return '<span class="label label-lg font-weight-bold label-light-secondary label-inline">No Grade</span>';
            })
            ->addColumn('action', function ($row) {
                return '<button type="button" class="btn btn-sm btn-primary" onclick="editGrade(' . $row->enrollID . ', ' . ($row->grades ?: 0) . ')">Edit Grade</button>';
            })
            ->rawColumns(['grades', 'status', 'action'])
            ->make(true);
    }

    public function datatable_viewgrades_modal($id)
    {
        // Check if the trainer owns the enrollee through the qualification schedule
        $enrolleeCheck = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->where('qualification_enrollee.id', $id)
            ->where('trainer_qualifications.trainerID', Auth::id())
            ->first();

        if (!$enrolleeCheck) {
            return DataTables::of([])->make(true);
        }

        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $id)
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.comp_category',
                    'qualification_competencies.comp_desc',
                    'qualification_competencies.comp_status',
                    'enrollee_grade.id as enrollID'
                )
                ->get();

        return DataTables::of($enrolleegrade)->make(true);
    }

    public function inputGrade(Request $request)
    {
        try {
            DB::beginTransaction();

            $allEnrollmentID = $request->input('allEnrollmentID');
            $allGrades = $request->input('allGrades');

            // Verify trainer owns these enrollments
            $enrollmentIds = array_filter($allEnrollmentID, function($id) { return !empty($id); });
            $ownedEnrollments = DB::table('enrollee_grade')
                ->join('qualification_enrollee', 'qualification_enrollee.id', '=', 'enrollee_grade.qual_enrollee_id')
                ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                ->whereIn('enrollee_grade.id', $enrollmentIds)
                ->where('trainer_qualifications.trainerID', Auth::id())
                ->pluck('enrollee_grade.id');

            if (count($ownedEnrollments) !== count($enrollmentIds)) {
                return response()->json(['status' => 'failed', 'message' => 'Unauthorized access to some grades.'], 403);
            }

            for ($i = 0; $i < count($allEnrollmentID) - 1; $i++) {
                $id = $allEnrollmentID[$i];
                $grade = $allGrades[$i];

                if (!empty($id)) {
                    DB::table('enrollee_grade')
                        ->where('id', $id)
                        ->update([
                            'grades' => $grade,
                            'updated_at' => now(),
                        ]);
                }
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Grades successfully updated!'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'failed', 'message' => $e->getMessage()], 422);
        }
    }

    public function saveChangesIndividualGrade(Request $request)
    {
        try {
            DB::beginTransaction();

            $gradeId = $request->input('id');
            $grade = $request->input('grades');

            // Verify trainer owns this grade
            $gradeCheck = DB::table('enrollee_grade')
                ->join('qualification_enrollee', 'qualification_enrollee.id', '=', 'enrollee_grade.qual_enrollee_id')
                ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                ->where('enrollee_grade.id', $gradeId)
                ->where('trainer_qualifications.trainerID', Auth::id())
                ->first();

            if (!$gradeCheck) {
                return response()->json(['status' => 'failed', 'message' => 'Unauthorized access to this grade.'], 403);
            }

            DB::table('enrollee_grade')
                ->where('id', $gradeId)
                ->update([
                    'grades' => $grade,
                    'updated_at' => now(),
                ]);

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Grade successfully updated!'], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'failed', 'message' => $e->getMessage()], 422);
        }
    }

    public function getSemSyUserlogged()
    {
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return response()->json($quer2);
    }

    public function countPendingRequests()
    {
        // Trainers don't have pending requests functionality like admins
        // Return 0 to avoid errors
        return response()->json(0);
    }

        public function datatable_current_schedules()
    {
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;

        $currentSchedules = $this->getCurrentTrainingSchedules($trainerId, $w_sy);

        return DataTables::of($currentSchedules)
            ->addColumn('action', function ($row) {
                return '<a href="/trainer/schedules/qualification/' . $row->trainqualID . '" class="btn btn-sm btn-clean btn-icon" title="View Details"><i class="la la-eye"></i></a>';
            })
            ->editColumn('date_assessment', function ($row) {
                return date('M d, Y', strtotime($row->date_assessment));
            })
            ->editColumn('qual_description', function ($row) {
                return Str::limit($row->qual_description, 50);
            })
            ->addColumn('status', function ($row) {
                return '<span class="label label-lg font-weight-bold label-light-success label-inline">Ongoing</span>';
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    // New Trainer Pages
    public function students()
    {
        $trainerId = Auth::id();
        $trainerName = $this->show_trainer_name($trainerId);

        return view('trainer.students', [
            'page_title' => 'My Students',
            'trainerName' => $trainerName
        ]);
    }

    public function datatable_students_list()
    {
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;

        // Debug logging
        /* \Log::info('Trainer Students DataTable Request', [
            'trainer_id' => $trainerId,
            'working_sy' => $w_sy
        ]); */

        $students = DB::table('qualification_enrollee')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 1)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->select(
                'users.fname',
                'users.mname',
                'users.lname',
                'users.email',
                'qualification.qual_code',
                'qualification.qual_description',
                'trainer_qualifications.date_started',
                'trainer_qualifications.date_assessment',
                'qualification_enrollee.created_at as enrolled_date',
                'qualification_enrollee.id as enrollee_id',
                                                DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average_grade'),
                DB::raw('(SELECT CASE
                    WHEN COUNT(*) = 0 THEN "No Grade"
                    WHEN AVG(grades) >= 1 AND AVG(grades) < 4 THEN "Competent"
                    WHEN AVG(grades) >= 4 THEN "Not Yet Competent"
                    ELSE "No Grade"
                END FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as competency_status')
            )
            ->orderBy('users.lname', 'asc')
            ->get();

        return DataTables::of($students)
            ->addColumn('full_name', function ($row) {
                return $row->lname . ', ' . $row->fname . ' ' . ($row->mname ?? '');
            })
            ->editColumn('average_grade', function ($row) {
                return $row->average_grade ? number_format($row->average_grade, 2) : 'No grades';
            })
            ->editColumn('enrolled_date', function ($row) {
                return date('M d, Y', strtotime($row->enrolled_date));
            })
                                    ->editColumn('competency_status', function ($row) {
                // Clean up the status value and ensure it's a string
                $status = trim((string)$row->competency_status);

                if ($status === 'Competent') {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Competent</span>';
                } elseif ($status === 'Not Yet Competent') {
                    return '<span class="label label-lg font-weight-bold label-light-warning label-inline">Not Yet Competent</span>';
                } elseif (empty($status) || $status === 'No Grade' || is_null($row->competency_status)) {
                    return '<span class="label label-lg font-weight-bold label-light-dark label-inline text-white">No Grade</span>';
                } else {
                    // Fallback for any unexpected values - clean the data
                    $cleanStatus = preg_replace('/[^a-zA-Z0-9\s]/', '', $status);
                    return '<span class="label label-lg font-weight-bold label-light-info label-inline">' . htmlspecialchars($cleanStatus) . '</span>';
                }
            })
            ->addColumn('action', function ($row) {
                return '<a href="/trainer/schedules/qualification/viewgrades/' . $row->enrollee_id . '" class="btn btn-sm btn-primary" title="View Grades">View Grades</a>';
            })
            ->rawColumns(['action', 'competency_status'])
            ->make(true);
    }

    public function assessments()
    {
        $trainerId = Auth::id();
        $trainerName = $this->show_trainer_name($trainerId);

        return view('trainer.assessments', [
            'page_title' => 'Assessments',
            'trainerName' => $trainerName
        ]);
    }

    public function datatable_assessments_list()
    {
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;

        $assessments = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 1)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->select(
                'qualification.qual_code',
                'qualification.qual_description',
                'trainer_qualifications.date_assessment',
                'trainer_qualifications.date_started',
                'trainer_qualifications.date_finished',
                'trainer_qualifications.id as trainqualID',
                'trainer_qualifications.tq_status',
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as total_students'),
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee qe
                    WHERE qe.trainer_qualID = trainer_qualifications.id
                    AND (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) > 0
                    AND (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) < 4) as competent_students')
            )
            ->orderBy('trainer_qualifications.date_assessment', 'desc')
            ->get();

        return DataTables::of($assessments)
            ->editColumn('date_assessment', function ($row) {
                return date('M d, Y', strtotime($row->date_assessment));
            })
            ->addColumn('status', function ($row) {
                if ($row->tq_status == 1) {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Ongoing</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-primary label-inline">Completed</span>';
                }
            })
            ->addColumn('progress', function ($row) {
                $percentage = $row->total_students > 0 ? round(($row->competent_students / $row->total_students) * 100, 1) : 0;
                return $row->competent_students . '/' . $row->total_students . ' (' . $percentage . '%)';
            })
            ->addColumn('action', function ($row) {
                return '<a href="/trainer/schedules/qualification/' . $row->trainqualID . '" class="btn btn-sm btn-primary">Manage</a>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function grades()
    {
        $trainerId = Auth::id();
        $trainerName = $this->show_trainer_name($trainerId);

        return view('trainer.grades', [
            'page_title' => 'Grades & Progress',
            'trainerName' => $trainerName
        ]);
    }

    public function datatable_grades_list()
    {
        $trainerId = Auth::id();
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = optional($selectedSemSy)->w_sy;

        $grades = DB::table('enrollee_grade')
            ->join('qualification_enrollee', 'qualification_enrollee.id', '=', 'enrollee_grade.qual_enrollee_id')
            ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->when($w_sy, function($query, $w_sy) {
                return $query->where('trainer_qualifications.sy', $w_sy);
            })
            ->select(
                'users.fname',
                'users.lname',
                'qualification.qual_code',
                'qualification_competencies.comp_desc',
                'enrollee_grade.grades',
                'enrollee_grade.updated_at',
                'enrollee_grade.id as grade_id'
            )
            ->orderBy('enrollee_grade.updated_at', 'desc')
            ->get();

        return DataTables::of($grades)
            ->addColumn('student_name', function ($row) {
                return $row->lname . ', ' . $row->fname;
            })
            ->addColumn('grade_status', function ($row) {
                if ($row->grades >= 1 && $row->grades <= 3.99) {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Competent</span>';
                } elseif ($row->grades >= 4) {
                    return '<span class="label label-lg font-weight-bold label-light-danger label-inline">Not Yet Competent</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-dark label-inline text-white">No Grade</span>';
                }
            })
            ->editColumn('updated_at', function ($row) {
                return date('M d, Y h:i A', strtotime($row->updated_at));
            })
            ->rawColumns(['grade_status'])
            ->make(true);
    }

    public function my_qualifications()
    {
        $trainerId = Auth::id();
        $trainerName = $this->show_trainer_name($trainerId);

        // Get all trainer qualifications (educational background)
        $trainerqualification = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $trainerId)
            ->where('trainer_qualifications.tq_type', 2)
            ->select('qualification.*', 'trainer_qualifications.*')
            ->get();

        $trainertmc = DB::table('trainer_assessor_tmc')
            ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $trainerId)
            ->where('trainer_assessor_tmc.owner_type', 'Trainer')
            ->get();

        $trainernttc = DB::table('trainer_assessor_nttc')
            ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
            ->where('trainer_assessor_nttc.trainer_assessor_ID', $trainerId)
            ->where('trainer_assessor_nttc.owner_type', 'Trainer')
            ->select('qualification.*', 'trainer_assessor_nttc.*')
            ->get();

        return view('trainer.my_qualifications', [
            'page_title' => 'My Qualifications',
            'trainerName' => $trainerName,
            'trainerqualification' => $trainerqualification,
            'trainertmc' => $trainertmc,
            'trainernttc' => $trainernttc
        ]);
    }

    public function trainer_profile()
    {
        $trainerId = Auth::id();
        $trainer = User::with('profile')->find($trainerId);

        // If trainer doesn't have a profile, create a basic one
        if (!$trainer->profile) {
            $trainer->profile = new \App\Models\Profile([
                'user_id' => $trainerId,
                'mobile' => null,
                'full_address' => null,
                'photo' => null
            ]);
        }

        return view('trainer.profile', [
            'page_title' => 'Profile',
            'trainer' => $trainer
        ]);
    }

    public function update_trainer_profile(Request $request)
    {
        try {
            $trainerId = Auth::id();

            $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $trainerId,
                'contact_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'photo' => 'nullable|string'
            ]);

            DB::beginTransaction();

                        // Update user basic information (only columns that exist in users table)
            DB::table('users')
                ->where('id', $trainerId)
                ->update([
                    'fname' => $request->fname,
                    'mname' => $request->mname,
                    'lname' => $request->lname,
                    'email' => $request->email,
                    'updated_at' => now()
                ]);

            // Handle profile creation/update for contact, address, and photo
            $user = User::find($trainerId);
            $profile = $user->profile;

            if (!$profile) {
                // Create new profile if it doesn't exist
                $profile = new \App\Models\Profile([
                    'user_id' => $trainerId,
                    'mobile' => $request->contact_no, // contact_no maps to mobile in profile
                    'full_address' => $request->address, // address maps to full_address in profile
                    'photo' => $request->photo
                ]);
                $profile->save();
            } else {
                // Update existing profile
                $profile->update([
                    'mobile' => $request->contact_no,
                    'full_address' => $request->address,
                    'photo' => $request->photo
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Profile updated successfully!']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Update the trainer's password.
     */
    public function update_password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        try {
            $user = User::find(auth()->user()->id);
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Password updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error updating password',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function setSemesterSy(Request $request){
        try {
            $currentUser = Auth::id();

            $quer = DB::table("working_sem_sy")
                ->where("user_id", $currentUser)
                ->get();

            if($quer->count() > 0){
                DB::beginTransaction();

                $validatedWorkingSem = $request->validate([
                    'w_semester' => 'required|string',
                    'w_sy' => 'required|string',
                    'status' => 'required|string',
                ]);

                $setSemSy_update = DB::table('working_sem_sy')
                                    ->where('user_id', $currentUser)
                                    ->update($validatedWorkingSem);

                if($setSemSy_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Semester and SY Successfully Set!'], 200);
                }
            } else {
                DB::beginTransaction();
                $request['user_id'] = $currentUser;
                $validatedWorkingSem = $request->validate([
                    'w_semester' => 'required|string',
                    'w_sy' => 'required|string',
                    'status' => 'required|string',
                    'user_id' => 'required|numeric'
                ]);

                $semesterSY = DB::table('working_sem_sy')->insert($validatedWorkingSem);

                if($semesterSY){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Semester and SY Successfully Set!'], 200);
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }
    }

    public function getEnrolleeGrades($id)
    {
        try {
            // Get the enrollee's grades with competency information
            $grades = DB::table('enrollee_grades as eg')
                ->join('enrollees as e', 'e.id', '=', 'eg.enrolleeID')
                ->join('qualification_competencies as qc', 'qc.id', '=', 'eg.competencyID')
                ->where('eg.enrolleeID', $id)
                ->select(
                    'eg.*',
                    'qc.comp_category',
                    'qc.comp_desc',
                    'qc.comp_code'
                )
                ->get();

            return response()->json([
                'data' => $grades,
                'draw' => 1,
                'recordsTotal' => count($grades),
                'recordsFiltered' => count($grades)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function saveEnrolleeGrades(Request $request)
    {
        try {
            DB::beginTransaction();

            $enrollmentIDs = $request->input('allEnrollmentID');
            $grades = $request->input('allGrades');

            foreach ($enrollmentIDs as $key => $enrollID) {
                if (isset($grades[$key])) {
                    $grade = floatval($grades[$key]);
                    
                    // Validate grade
                    if ($grade < 0 || $grade > 100) {
                        throw new \Exception("Grade must be between 0 and 100");
                    }

                    // Update or create the grade
                    Enrollee_Grade::updateOrCreate(
                        ['enrolleeID' => $enrollID],
                        [
                            'grade' => $grade,
                            'updated_at' => now()
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Grades saved successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /* public function datatable_viewgrades_list($id)
    {
        try {
            $grades = DB::table('enrollee_grades as eg')
                ->join('qualification_competencies as qc', 'qc.id', '=', 'eg.competencyID')
                ->where('eg.enrolleeID', $id)
                ->select(
                    'eg.*',
                    'qc.comp_category',
                    'qc.comp_desc',
                    'qc.comp_code'
                )
                ->get();

            return DataTables::of($grades)->make(true);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    } */
   
   
}
