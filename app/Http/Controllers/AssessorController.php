<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use App\SchoolYearHelper;
use App\Models\WorkingSemSy;
use Illuminate\Support\Facades\Hash;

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

        // Get current semester and school year for the assessor
        $currentSemSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();

        $semester = $currentSemSy ? $currentSemSy->w_semester : 'Not Set';
        $sy = $currentSemSy ? $currentSemSy->w_sy : $schoolYear;

        // Get analytics data
        $analytics = $this->getAssessorAnalytics($semester, $sy);

        return view('assessor.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $sy,
            'semester' => $semester,
            'assessqualification' =>  $assessqualification,
            'user' => Auth::id(),
            'analytics' => $analytics
        ]);
    }

    // New method to get comprehensive assessor analytics
    private function getAssessorAnalytics($semester, $schoolYear) {
        $assessorId = Auth::id();

        // Base query conditions for school year only
        $syCondition = [];
        if ($schoolYear !== 'Not Set') {
            $syCondition = [
                ['c.sy', '=', $schoolYear]
            ];
        }

        // Total assessments conducted
        $totalAssessments = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->where('b.assessor_id', $assessorId)
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->count();

        // Pending assessments
        $pendingAssessments = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 1) // Active/pending
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->count();

        // Completed assessments
        $completedAssessments = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->count();

        // Competent vs Not Yet Competent
        $competentCount = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereRaw('d.grades >= 1 AND d.grades <= 3') // Competent grades
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->count();

        $notCompetentCount = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereRaw('d.grades >= 4 OR d.grades <= 0') // Not yet competent grades
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->count();

        // Active qualifications count
        $activeQualifications = DB::table('assess_qualifications')
            ->where('assessorID', $assessorId)
            ->where('aq_status', 1)
            ->count();

        // Monthly assessment trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M Y');

            $count = DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
                ->where('b.assessor_id', $assessorId)
                ->whereYear('a.created_at', $month->year)
                ->whereMonth('a.created_at', $month->month)
                ->when(!empty($syCondition), function($query) use ($syCondition) {
                    return $query->where($syCondition);
                })
                ->count();

            $monthlyTrend[] = [
                'month' => $monthName,
                'count' => $count
            ];
        }

        // Qualification distribution
        $qualificationDistribution = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification as d', 'd.id', '=', 'c.qualificationID')
            ->where('b.assessor_id', $assessorId)
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->select('d.qual_description', DB::raw('count(*) as count'))
            ->groupBy('d.qual_description')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // Average assessment completion time (in days)
        $avgCompletionTime = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereNotNull('a.updated_at')
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->selectRaw('AVG(DATEDIFF(a.updated_at, a.created_at)) as avg_days')
            ->first();

        // STUDENT STATISTICS
        // Total unique students assessed
        $totalStudents = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('b.assessor_id', $assessorId)
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->distinct('a.user_id')
            ->count('a.user_id');

        // Students with competent assessments
        $competentStudents = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereRaw('d.grades >= 1 AND d.grades <= 3') // Competent grades
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->distinct('a.user_id')
            ->count('a.user_id');

        // Students with not yet competent assessments
        $notCompetentStudents = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereRaw('d.grades >= 4 OR d.grades <= 0') // Not yet competent grades
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->distinct('a.user_id')
            ->count('a.user_id');

        // Students with pending assessments
        $pendingStudents = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 1) // Pending
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->distinct('a.user_id')
            ->count('a.user_id');

        // Top 5 students by number of competent assessments
        $topStudents = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('b.assessor_id', $assessorId)
            ->where('a.qe_status', 2) // Completed
            ->whereRaw('d.grades >= 1 AND d.grades <= 3') // Competent grades
            ->when(!empty($syCondition), function($query) use ($syCondition) {
                return $query->where($syCondition);
            })
            ->select(
                'u.id',
                'u.fname',
                'u.lname',
                DB::raw('COUNT(d.id) as competent_count')
            )
            ->groupBy('u.id', 'u.fname', 'u.lname')
            ->orderBy('competent_count', 'desc')
            ->limit(5)
            ->get();

        return [
            'total_assessments' => $totalAssessments,
            'pending_assessments' => $pendingAssessments,
            'completed_assessments' => $completedAssessments,
            'competent_count' => $competentCount,
            'not_competent_count' => $notCompetentCount,
            'active_qualifications' => $activeQualifications,
            'monthly_trend' => $monthlyTrend,
            'qualification_distribution' => $qualificationDistribution,
            'avg_completion_time' => round($avgCompletionTime->avg_days ?? 0, 1),
            'completion_rate' => $totalAssessments > 0 ? round(($completedAssessments / $totalAssessments) * 100, 1) : 0,
            'competency_rate' => ($competentCount + $notCompetentCount) > 0 ? round(($competentCount / ($competentCount + $notCompetentCount)) * 100, 1) : 0,
            // Student statistics
            'total_students' => $totalStudents,
            'competent_students' => $competentStudents,
            'not_competent_students' => $notCompetentStudents,
            'pending_students' => $pendingStudents,
            'student_success_rate' => $totalStudents > 0 ? round(($competentStudents / $totalStudents) * 100, 1) : 0,
            'top_students' => $topStudents
        ];
    }

    // API method to get analytics data for AJAX requests
    public function getAnalyticsData(Request $request) {
        $currentSemSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();

        $semester = $request->get('semester', $currentSemSy ? $currentSemSy->w_semester : 'Not Set');
        $sy = $request->get('school_year', $currentSemSy ? $currentSemSy->w_sy : SchoolYearHelper::getSchoolYear());

        $analytics = $this->getAssessorAnalytics($semester, $sy);

        return response()->json($analytics);
    }

    public function students()
    {
        $schoolYear = SchoolYearHelper::getSchoolYear();

        // Get current semester and school year for the assessor
        $currentSemSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();

        $semester = $currentSemSy ? $currentSemSy->w_semester : 'Not Set';
        $sy = $currentSemSy ? $currentSemSy->w_sy : $schoolYear;

        return view('assessor.students', [
            'page_title' => 'My Students',
            'sy' => $sy,
            'semester' => $semester,
            'user' => Auth::id()
        ]);
    }

    public function datatable_students_list()
    {
        $assessorId = Auth::id();

        $students = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qe.id', '=', 'qea.qual_enrollee_id')
            ->join('users as u', 'u.id', '=', 'qe.user_id')
            ->join('trainer_qualifications as tq', 'tq.id', '=', 'qe.trainer_qualID')
            ->join('qualification as q', 'q.id', '=', 'tq.qualificationID')
            ->where('qea.assessor_id', $assessorId)
            ->select(
                'u.id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as full_name"),
                'u.email',
                'q.qual_code',
                'q.qual_description',
                'tq.date_assessment',
                'qea.id as enrollment_id',
                'qea.qual_enrollee_status as status'
            );

        return DataTables::of($students)
            ->addColumn('qualification', function ($row) {
                return '<span class="font-weight-bold">' . $row->qual_code . '</span><br><small>' . $row->qual_description . '</small>';
            })
            ->addColumn('competency_status', function ($row) {
                $grades = DB::table('qualification_enrollee_assessor_grades')
                    ->where('qual_enrollee_assessor_id', $row->enrollment_id)
                    ->avg('grades');

                if ($grades === null) {
                    return '<span class="label label-lg font-weight-bold label-light-warning label-inline">Pending</span>';
                }

                if ($grades >= 1 && $grades <= 3) {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Competent</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-danger label-inline">Not Yet Competent</span>';
                }
            })
            ->addColumn('grade', function ($row) {
                $grades = DB::table('qualification_enrollee_assessor_grades')
                    ->where('qual_enrollee_assessor_id', $row->enrollment_id)
                    ->avg('grades');

                return $grades ? number_format($grades, 2) : 'Not graded';
            })
            ->addColumn('action', function ($row) {
                return '<a href="/assessor/students/' . $row->enrollment_id . '/grades" class="btn btn-sm btn-clean btn-icon" title="View/Input Grades">
                            <i class="la la-eye"></i>
                        </a>';
            })
            ->editColumn('date_assessment', function ($row) {
                return date('M d, Y', strtotime($row->date_assessment));
            })
            ->rawColumns(['action', 'competency_status', 'qualification'])
            ->make(true);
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
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->join('users as c', 'c.id', '=', 'a.user_id')
                ->where('a.trainer_qualID', $id)
                ->where('b.assessor_id', Auth::id())
                ->orderBy('a.id', 'desc')
                ->select(
                    'c.lname',
                    'c.fname',
                    'c.mname',
                    'a.scholarship',
                    'b.id as enroll_assessor_id',
                    DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a WHERE a.qual_enrollee_assessor_id = b.id) as average_ass'),
                    DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN "Not Yet Competent" ELSE "Competent" END AS result FROM qualification_enrollee_assessor_grades a WHERE a.qual_enrollee_assessor_id = b.id) as remarks'),
                    DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN TRUE ELSE FALSE END AS result FROM qualification_enrollee_assessor_grades a WHERE a.qual_enrollee_assessor_id = b.id) as resultss')
                );

        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }

    public function datatable_assessornttc_list($id)
    {
        $trainerassessornttc = DB::table('trainer_assessor_nttc')
                ->join('qualification', 'qualification.id', '=', 'trainer_assessor_nttc.qualificationID')
                ->where('trainer_assessor_nttc.trainer_assessor_ID', $id)
                ->where('trainer_assessor_nttc.owner_type',"Assessor")
                ->orderBy('trainer_assessor_nttc.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_assessor_nttc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_nttc.id as train_assessor_ID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessornttc)->make(true);
    }

    public function datatable_assessortmc_list($id)
    {
        $trainerassessortmc = DB::table('trainer_assessor_tmc')
                ->where('trainer_assessor_tmc.trainer_assessor_tmcID', $id)
                ->where('trainer_assessor_tmc.owner_type',"Assessor")
                ->orderBy('trainer_assessor_tmc.id', 'desc')
                ->select(
                    'trainer_assessor_tmc.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_assessor_tmc.id as train_assessor_tmcID_table' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerassessortmc)->make(true);
    }

    // Assessor-specific functions to handle dashboard data

    // Count pending assessments for assessor (instead of general pending requests)
    public function count_pending_assessments(){
        try {
            $currentAssessorId = Auth::id();
            $pendingCount = DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->where('b.assessor_id', $currentAssessorId)
                ->where('a.qe_status', 1) // Active/pending assessments
                ->count();
            return response()->json($pendingCount);
        } catch (\Exception $e) {
            return response()->json(0);
        }
    }

    // Get semester and school year for logged assessor
    public function getSemSyUserlogged(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return $quer2;
    }

    // Display assessor's active qualifications (instead of student subjects)
    public function displayAssessorQualifications(){
        try {
            $currentAssessorId = Auth::id();
            $qualifications = DB::table('assess_qualifications as a')
                ->join('qualification as b', 'b.id', '=', 'a.qualificationID')
                ->where('a.assessorID', $currentAssessorId)
                ->where('a.aq_status', 1)
                ->select('a.*', 'b.qual_description', 'b.qual_code', 'b.nc_type')
                ->get();
            return response()->json($qualifications);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    // Get assessor information (instead of student info)
    public function assessorInfo(){
        try {
            $currentAssessorId = Auth::id();
            $assessorData = DB::table('users as a')
                ->leftJoin('user_profile as b', 'b.user_id', '=', 'a.id')
                ->where('a.id', $currentAssessorId)
                ->select('a.*', 'b.*')
                ->first();
            return response()->json([$assessorData]);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    // Get assessor's assessment schedules (instead of qualification info)
    public function assessorAssessmentSchedules(){
        try {
            $currentAssessorId = Auth::id();
            $schedules = DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
                ->join('qualification as d', 'd.id', '=', 'c.qualificationID')
                ->where('b.assessor_id', $currentAssessorId)
                ->where('a.qe_status', 1)
                ->select('a.*', 'c.*', 'd.qual_description', 'd.nc_type', 'd.hours')
                ->get();
            return response()->json($schedules);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    // Set semester and school year for assessor (copied from AdminController)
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

                $setSemSy_update = WorkingSemSy::where('user_id', $currentUser)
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

                $semesterSY = WorkingSemSy::create($validatedWorkingSem);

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

    // Analytics page method
    public function analyticsPage()
    {
        // Get current semester and school year
        $currentSemSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();

        $semester = $currentSemSy ? $currentSemSy->w_semester : 'Not Set';
        $sy = $currentSemSy ? $currentSemSy->w_sy : SchoolYearHelper::getSchoolYear();

        // Get assessor ID
        $assessorId = Auth::id();

        // Get last 6 months data for trend
        $monthlyData = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('qualification_enrollee_assessor_grades as c', 'c.qual_enrollee_assessor_id', '=', 'b.id')
            ->where('b.assessor_id', $assessorId)
            ->whereRaw('a.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->selectRaw('
                MONTH(a.created_at) as month,
                COUNT(*) as total,
                SUM(CASE WHEN c.grades >= 1 AND c.grades <= 3 THEN 1 ELSE 0 END) as competent,
                SUM(CASE WHEN c.grades >= 4 OR c.grades <= 0 THEN 1 ELSE 0 END) as not_competent
            ')
            ->groupBy(DB::raw('MONTH(a.created_at)'))
            ->orderBy(DB::raw('MONTH(a.created_at)'))
            ->get();

        // Format data for charts
        $months = [];
        $competentData = [];
        $notCompetentData = [];

        foreach ($monthlyData as $data) {
            $monthName = date('M', mktime(0, 0, 0, $data->month, 1));
            $months[] = $monthName;
            $competentData[] = $data->competent;
            $notCompetentData[] = $data->not_competent;
        }

        // Get overall statistics
        $stats = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('qualification_enrollee_assessor_grades as c', 'c.qual_enrollee_assessor_id', '=', 'b.id')
            ->where('b.assessor_id', $assessorId)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN c.grades >= 1 AND c.grades <= 3 THEN 1 ELSE 0 END) as competent,
                SUM(CASE WHEN c.grades >= 4 OR c.grades <= 0 THEN 1 ELSE 0 END) as not_competent
            ')
            ->first();

        // Calculate completion rate and competency rate
        $completionRate = $stats->total > 0 ? round(($stats->competent + $stats->not_competent) / $stats->total * 100, 1) : 0;
        $competencyRate = ($stats->competent + $stats->not_competent) > 0 ? round($stats->competent / ($stats->competent + $stats->not_competent) * 100, 1) : 0;

        // Get active qualifications count
        $activeQualifications = DB::table('assess_qualifications')
            ->where('assessorID', $assessorId)
            ->where('aq_status', 1)
            ->count();

        // Average completion time (in days)
        $avgCompletionTime = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->where('b.assessor_id', $assessorId)
            ->whereNotNull('a.updated_at')
            ->where('a.qe_status', 2) // Completed
            ->selectRaw('ROUND(AVG(DATEDIFF(a.updated_at, a.created_at))) as avg_days')
            ->value('avg_days') ?? 0;

        // Prepare analytics data
        $analytics = [
            'performance_trend' => [
                [
                    'name' => 'Competent',
                    'data' => $competentData
                ],
                [
                    'name' => 'Not Yet Competent',
                    'data' => $notCompetentData
                ]
            ],
            'status_distribution' => [$stats->competent, $stats->not_competent],
            'monthly_volume' => array_map(function($c, $nc) { return $c + $nc; }, $competentData, $notCompetentData),
            'student_success' => [$stats->competent, $stats->not_competent],
            'kpis' => [
                'completion_rate' => $completionRate,
                'competency_rate' => $competencyRate,
                'avg_completion_time' => $avgCompletionTime,
                'active_qualifications' => $activeQualifications
            ],
            'student_stats' => [
                'total' => $stats->total,
                'competent' => $stats->competent,
                'not_competent' => $stats->not_competent,
                'pending' => DB::table('qualification_enrollee as a')
                    ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                    ->where('b.assessor_id', $assessorId)
                    ->where('a.qe_status', 1)
                    ->count()
            ],
            'months' => $months
        ];

        return view('assessor.analytics', [
            'analytics' => $analytics,
            'semester' => $semester,
            'sy' => $sy,
            'pageTitle' => 'Analytics & Reports'
        ]);
    }

    // Profile page method
    public function profile() {
        $assessor = User::with('profile')->find(auth()->user()->id);
        return view('assessor.profile', [
            'page_title' => 'Profile',
            'assessor' => $assessor
        ]);
    }

    public function getGrades(Request $request) {
        $enrolleeId = $request->input('id');

        // Get the assessor grades for this enrollee
        $grades = DB::table('qualification_enrollee_assessor_grades as a')
            ->join('qualification_enrollee_assessor as b', 'b.id', '=', 'a.qual_enrollee_assessor_id')
            ->join('qualification_competencies as c', 'c.id', '=', 'a.competency_id')
            ->where('b.qual_enrollee_id', $enrolleeId)
            ->where('b.assessor_id', Auth::id())
            ->select(
                'a.id as ID',
                'a.grades',
                'c.comp_category',
                'c.comp_desc'
            )
            ->orderBy('c.comp_category')
            ->orderBy('c.comp_desc')
            ->get();

        return response()->json($grades);
    }

    public function saveIndividualGrade(Request $request) {
        try {
            $gradeId = $request->input('id');
            $newGrade = $request->input('grade');

            // Validate the grade is between 0 and 5
            if ($newGrade < 0 || $newGrade > 5) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Grade must be between 0 and 5'
                ]);
            }

            // Verify this grade belongs to the current assessor
            $gradeExists = DB::table('qualification_enrollee_assessor_grades as a')
                ->join('qualification_enrollee_assessor as b', 'b.id', '=', 'a.qual_enrollee_assessor_id')
                ->where('a.id', $gradeId)
                ->where('b.assessor_id', Auth::id())
                ->exists();

            if (!$gradeExists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Grade not found or unauthorized'
                ]);
            }

            // Update the grade
            DB::table('qualification_enrollee_assessor_grades')
                ->where('id', $gradeId)
                ->update([
                    'grades' => $newGrade,
                    'updated_at' => now()
                ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Grade updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update grade'
            ]);
        }
    }

    /**
     * Update the assessor's profile information.
     */
    public function update_assessor_profile(Request $request)
    {
        try {
            DB::beginTransaction();

            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'mname' => 'nullable|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'contact_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'profile_photo' => 'nullable|image|max:2048', // Max 2MB
            ]);

            $user = User::find(auth()->user()->id);

            if (!$user) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            // Check if email is already taken by another user
            $emailExists = User::where('email', $request->email)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($emailExists) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Email is already taken by another user',
                ], 422);
            }

            // Update user data
            $user->update([
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'email' => $request->email,
            ]);

            $profile = DB::table('user_profile')->where('user_id', $user->id)->first();

            if ($profile) {
                $profileData = [
                    'mobile' => $request->contact_no,
                    'full_address' => $request->address,
                ];

                // Handle profile photo upload
                if ($request->hasFile('profile_photo')) {
                    $image = $request->file('profile_photo');
                    if ($image->isValid()) {
                        $profileData['photo'] = file_get_contents($image->getRealPath());
                    }
                }

                // Update the profile
                DB::table('user_profile')
                    ->where('user_id', $user->id)
                    ->update($profileData);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                ], 200);
            } else {
                // Create new profile if it doesn't exist
                $profileData = [
                    'user_id' => $user->id,
                    'mobile' => $request->contact_no,
                    'full_address' => $request->address,
                ];

                // Handle profile photo upload
                if ($request->hasFile('profile_photo')) {
                    $image = $request->file('profile_photo');
                    if ($image->isValid()) {
                        $profileData['photo'] = file_get_contents($image->getRealPath());
                    }
                }

                // Insert new profile
                DB::table('user_profile')->insert($profileData);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Profile created successfully',
                ], 200);
            }

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Profile update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update the assessor's password.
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

    public function analyticsData(Request $request)
    {
        $semester = $request->input('semester');
        $schoolYear = $request->input('school_year');
        $reportType = $request->input('report_type', 'overview');

        // Get assessor ID from authenticated user
        $assessorId = auth()->user()->id;

        // Base query for assessments
        $query = DB::table('qualification_enrollee as a')
            ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
            ->join('trainer_qualifications as c', 'c.id', '=', 'a.trainer_qualID')
            ->where('b.assessor_id', $assessorId);

        // Apply filters if provided
        if ($semester) {
            $query->where('c.semester', $semester);
        }
        if ($schoolYear) {
            $query->where('c.sy', $schoolYear);
        }

        // Get monthly trend data for the last 6 months
        $monthlyTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthData = clone $query;

            $monthStats = $monthData->whereYear('a.created_at', $date->year)
                ->whereMonth('a.created_at', $date->month)
                ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
                ->select(
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN d.grades >= 1 AND d.grades <= 3 THEN 1 ELSE 0 END) as competent'),
                    DB::raw('SUM(CASE WHEN d.grades >= 4 OR d.grades <= 0 THEN 1 ELSE 0 END) as not_competent')
                )
                ->first();

            $monthlyTrend->push([
                'month' => $date->format('M'),
                'competent' => $monthStats->competent ?? 0,
                'not_competent' => $monthStats->not_competent ?? 0
            ]);
        }

        // Format data for performance trend
        $performanceTrend = [
            [
                'name' => 'Competent',
                'data' => $monthlyTrend->pluck('competent')->toArray()
            ],
            [
                'name' => 'Not Yet Competent',
                'data' => $monthlyTrend->pluck('not_competent')->toArray()
            ]
        ];

        // Get overall statistics
        $stats = $query->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN d.grades >= 1 AND d.grades <= 3 THEN 1 ELSE 0 END) as competent'),
                DB::raw('SUM(CASE WHEN d.grades >= 4 OR d.grades <= 0 THEN 1 ELSE 0 END) as not_competent'),
                DB::raw('COUNT(DISTINCT a.user_id) as total_students')
            )->first();

        // Calculate completion rate
        $totalAssessments = $stats->total;
        $completedAssessments = $stats->competent + $stats->not_competent;
        $completionRate = $totalAssessments > 0 ? round(($completedAssessments / $totalAssessments) * 100, 1) : 0;

        // Calculate competency rate
        $competencyRate = $completedAssessments > 0 ? round(($stats->competent / $completedAssessments) * 100, 1) : 0;

        // Calculate average completion time
        $avgCompletionTime = $query->whereNotNull('a.updated_at')
            ->where('a.qe_status', 2) // Completed
            ->selectRaw('ROUND(AVG(DATEDIFF(a.updated_at, a.created_at)), 1) as avg_days')
            ->first();

        // Get active qualifications count
        $activeQualifications = DB::table('assess_qualifications')
            ->where('assessorID', $assessorId)
            ->where('aq_status', 1)
            ->count();

        // Student statistics
        $studentStats = [
            'total' => $stats->total_students,
            'competent' => DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
                ->where('b.assessor_id', $assessorId)
                ->where('d.grades', '>=', 1)
                ->where('d.grades', '<=', 3)
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'not_competent' => DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->join('qualification_enrollee_assessor_grades as d', 'd.qual_enrollee_assessor_id', '=', 'b.id')
                ->where('b.assessor_id', $assessorId)
                ->where(function($q) {
                    $q->where('d.grades', '>=', 4)
                      ->orWhere('d.grades', '<=', 0);
                })
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'pending' => DB::table('qualification_enrollee as a')
                ->join('qualification_enrollee_assessor as b', 'b.qual_enrollee_id', '=', 'a.id')
                ->where('b.assessor_id', $assessorId)
                ->where('a.qe_status', 1) // Pending
                ->distinct('a.user_id')
                ->count('a.user_id')
        ];

        return response()->json([
            'performance_trend' => $performanceTrend,
            'status_distribution' => [$stats->competent, $stats->not_competent],
            'monthly_volume' => $monthlyTrend->pluck('total')->toArray(),
            'student_success' => [$studentStats['competent'], $studentStats['not_competent']],
            'kpis' => [
                'completion_rate' => $completionRate,
                'competency_rate' => $competencyRate,
                'avg_completion_time' => $avgCompletionTime->avg_days ?? 0,
                'active_qualifications' => $activeQualifications
            ],
            'student_stats' => $studentStats,
            'months' => $monthlyTrend->pluck('month')->toArray()
        ]);
    }

    public function get_profile_photo()
    {
        $user = User::with('profile')->find(auth()->user()->id);

        if (!$user || !$user->profile || !$user->profile->photo) {
            // Return a default image if no profile photo exists
            return response()->file(public_path('assets/media/users/blank.png'));
        }

        // Return the profile photo with proper content type
        return response($user->profile->photo)
            ->header('Content-Type', 'image/jpeg');
    }

    public function getRecentAssessments()
    {
        try {
            $assessorId = Auth::id();

            $recentAssessments = DB::table('qualification_enrollee_assessor as qea')
                ->join('qualification_enrollee as qe', 'qe.id', '=', 'qea.qual_enrollee_id')
                ->join('users as u', 'u.id', '=', 'qe.user_id')
                ->join('trainer_qualifications as tq', 'tq.id', '=', 'qe.trainer_qualID')
                ->join('qualification as q', 'q.id', '=', 'tq.qualificationID')
                ->where('qea.assessor_id', $assessorId)
                ->select(
                    'u.id',
                    DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                    'q.qual_code',
                    'q.qual_description',
                    'qe.qe_status',
                    'qe.created_at as date',
                    'qea.id as enrollment_id'
                )
                ->orderBy('qe.created_at', 'desc')
                ->limit(10)
                ->get();

            return DataTables::of($recentAssessments)
                ->addColumn('qualification', function ($row) {
                    return '<span class="font-weight-bold">' . $row->qual_code . '</span><br><small>' . $row->qual_description . '</small>';
                })
                ->addColumn('status', function ($row) {
                    $grades = DB::table('qualification_enrollee_assessor_grades')
                        ->where('qual_enrollee_assessor_id', $row->enrollment_id)
                        ->avg('grades');

                    if ($grades === null) {
                        return '<span class="label label-lg font-weight-bold label-light-warning label-inline">Pending</span>';
                    }

                    if ($grades >= 1 && $grades <= 3) {
                        return '<span class="label label-lg font-weight-bold label-light-success label-inline">Competent</span>';
                    } else {
                        return '<span class="label label-lg font-weight-bold label-light-danger label-inline">Not Yet Competent</span>';
                    }
                })
                ->addColumn('actions', function ($row) {
                    return '<a href="/assessor/students/' . $row->enrollment_id . '/grades" class="btn btn-sm btn-clean btn-icon" title="View/Input Grades">
                                <i class="la la-eye"></i>
                            </a>';
                })
                ->editColumn('date', function ($row) {
                    return date('M d, Y', strtotime($row->date));
                })
                ->rawColumns(['actions', 'status', 'qualification'])
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('Error in getRecentAssessments: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Error loading recent assessments. Please try again.'
            ], 500);
        }
    }
}
