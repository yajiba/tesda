<?php

namespace App\Http\Controllers;
use App\Models\TrainerQualification;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Services\Reporting\Records;
use App\Services\Reporting\ReportScope;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function __construct()
    {
        config(['excel.value_binder.default' => \App\Exports\ReportValueBinder::class]);
    }

    // Standard training program categories
    private function getStandardCategories()
    {
        return [
            'Mobile Training Program',
            'Institution-based Training',
            'Community-based Training',
            'Enterprise-based Training'
        ];
    }

    // Helper method to get selected semester and school year for current user
    public function getSemSyUserlogged2(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->first();
        return $quer2;
    }

    public function get_assestment() {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $query = TrainerQualification::select(
                'date_assessment',
                DB::raw("CONCAT(t.fname, ' ', t.mname, ' ', t.lname) as trainer_full_name"),
                'q.qual_code',
                'q.qual_description',
                'q.nc_type',
                'trainer_qualifications.id as trainer_qualID'
            )
            ->join('qualification as q', 'qualificationID', '=', 'q.id')
            ->join('users as t', 'trainerID', '=', 't.id')
            ->where('date_assessment', '>=', now()->toDateString())
            ->orderBy('date_assessment', 'asc');

        // Apply school year filtering if available (trainer_qualifications table only has 'sy' column, no 'semester')
        if ($w_sy) {
            $query->where('trainer_qualifications.sy', $w_sy);
        }

        $results = $query->get();
        return DataTables::of($results)->make(true);
    }

    public function get_active_diploma_courses() {
        try {
            $results = DB::table('diploma')
                ->select(
                    'diploma.id',
                    'diploma.name',
                    'diploma.description',
                    'diploma.pqf_level',
                    'diploma.status',
                    'diploma.created_at'
                )
                ->where('diploma.status', 1)
                ->orderBy('diploma.name', 'asc')
                ->get();

            return DataTables::of($results)->make(true);
        } catch (\Exception $e) {
            //Log::error('Diploma courses DataTable error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch diploma courses'], 500);
        }
    }

    public function reportStudents($format = 'pdf')
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        // Get unique student IDs first
        $studentIds = DB::table('advising as a')
            ->join('users as u', 'a.user_id', '=', 'u.id')
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->distinct()
            ->pluck('u.id');

        // Then get full student details
        $students = DB::table('users as u')
            ->leftJoin('user_profile as p', 'p.user_id', '=', 'u.id')
            ->leftJoin('advising as a', function($join) use ($w_semester, $w_sy) {
                $join->on('a.user_id', '=', 'u.id')
                     ->where('a.adv_semester', '=', $w_semester)
                     ->where('a.adv_sy', '=', $w_sy);
            })
            ->whereIn('u.id', $studentIds)
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->select(
                'u.id',
                'p.uli',
                'u.fname',
                'u.mname',
                'u.lname',
                'u.email',
                'p.mobile as contact',
                'p.full_address as address',
                DB::raw("'{$w_semester}' as semester"),
                DB::raw("'{$w_sy}' as school_year")
            )
            ->get();

        if ($format === 'excel') {
            return $this->exportStudentsExcel($students, $w_semester, $w_sy);
        } else {
            return $this->exportStudentsPDF($students, $w_semester, $w_sy);
        }
    }

    public function reportEnrollments($format = 'pdf')
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $enrollments = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->join('users as u', 'a.user_id', '=', 'u.id')
            ->join('curriculum_subject_offering as cso', 'aes.subjectOfferingID', '=', 'cso.id')
            ->join('subjects as s', 'cso.subjectID', '=', 's.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->select(
                DB::raw('CONCAT_WS(" ", u.fname, u.mname, u.lname) as student_name'),
                's.subj_code',
                's.subj_description',
                'aes.grade',
                'aes.status',
                'a.adv_semester as semester',
                'a.adv_sy as school_year'
            )
            ->get();

        if ($format === 'excel') {
            return $this->exportEnrollmentsExcel($enrollments, $w_semester, $w_sy);
        } else {
            return $this->exportEnrollmentsPDF($enrollments, $w_semester, $w_sy);
        }
    }

    public function reportTrainers($format = 'pdf')
    {
        $trainers = DB::table('users as u')
            ->where('u.roles_id', 5)
            ->where('u.status', 1)
            ->leftJoin('user_profile as p', 'p.user_id', '=', 'u.id')
            ->select(
                'u.id',
                'u.fname',
                'u.mname',
                'u.lname',
                'u.email',
                'p.mobile as contact'
            )
            ->get();

        if ($format === 'excel') {
            return $this->exportTrainersExcel($trainers);
        } else {
            return $this->exportTrainersPDF($trainers);
        }
    }

    public function reportTrainerSchedules($format = 'pdf')
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $schedules = DB::table('curriculum_subject_offering as cso')
            ->join('subjects as s', 'cso.subjectID', '=', 's.id')
            ->join('users as u', 'cso.trainerID', '=', 'u.id')
            ->where('cso.semester', $w_semester)
            ->where('cso.sy', $w_sy)
            ->where('cso.status', 1)
            ->select(
                DB::raw('CONCAT_WS(" ", u.fname, u.mname, u.lname) as trainer_name'),
                's.subj_code',
                's.subj_description',
                'cso.section',
                'cso.semester',
                'cso.sy'
            )
            ->get();

        if ($format === 'excel') {
            return $this->exportTrainerSchedulesExcel($schedules, $w_semester, $w_sy);
        } else {
            return $this->exportTrainerSchedulesPDF($schedules, $w_semester, $w_sy);
        }
    }

    public function reportStatistics($format = 'pdf')
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        // Get dashboard statistics
        $total_users = DB::table('advising as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->distinct('u.id')
            ->count('u.id');

        $active_trainers = DB::table('users')->where('roles_id', 5)->where('status', 1)->count();
        $active_assessors = DB::table('users')->where('roles_id', 6)->where('status', 1)->count();
        $current_enrollments = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('aes.status', 1)
            ->count();

        $stats = [
            'total_students' => $total_users,
            'active_trainers' => $active_trainers,
            'active_assessors' => $active_assessors,
            'current_enrollments' => $current_enrollments,
            'semester' => $w_semester,
            'school_year' => $w_sy
        ];

        if ($format === 'excel') {
            return $this->exportStatisticsExcel($stats);
        } else {
            return $this->exportStatisticsPDF($stats);
        }
    }

    public function reportCompletion($format = 'pdf')
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        $completion = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN aes.grade IS NOT NULL AND aes.grade > 0 AND aes.grade <= 100 THEN 1 ELSE 0 END) as completed'),
                DB::raw('SUM(CASE WHEN aes.grade IS NULL OR aes.grade = 0 THEN 1 ELSE 0 END) as pending')
            )
            ->first();

        $completion_rate = $completion->total > 0
            ? round(($completion->completed / $completion->total) * 100, 2)
            : 0;

        $data = [
            'total' => $completion->total,
            'completed' => $completion->completed,
            'pending' => $completion->pending,
            'completion_rate' => $completion_rate,
            'semester' => $w_semester,
            'school_year' => $w_sy
        ];

        if ($format === 'excel') {
            return $this->exportCompletionExcel($data);
        } else {
            return $this->exportCompletionPDF($data);
        }
    }

    // PDF Export Methods
    private function exportStudentsPDF($students, $semester, $sy)
    {
        $pdf = Pdf::loadView('admin.reports.students-pdf', compact('students', 'semester', 'sy'));
        return $pdf->download('students_report_' . $semester . '_' . $sy . '.pdf');
    }

    private function exportEnrollmentsPDF($enrollments, $semester, $sy)
    {
        $pdf = Pdf::loadView('admin.reports.enrollments-pdf', compact('enrollments', 'semester', 'sy'));
        return $pdf->download('enrollments_report_' . $semester . '_' . $sy . '.pdf');
    }

    private function exportTrainersPDF($trainers)
    {
        $pdf = Pdf::loadView('admin.reports.trainers-pdf', compact('trainers'));
        return $pdf->download('trainers_report.pdf');
    }

    private function exportTrainerSchedulesPDF($schedules, $semester, $sy)
    {
        $pdf = Pdf::loadView('admin.reports.trainer-schedules-pdf', compact('schedules', 'semester', 'sy'));
        return $pdf->download('trainer_schedules_' . $semester . '_' . $sy . '.pdf');
    }

    private function exportStatisticsPDF($stats)
    {
        $pdf = Pdf::loadView('admin.reports.statistics-pdf', compact('stats'));
        return $pdf->download('dashboard_statistics.pdf');
    }

    private function exportCompletionPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.completion-pdf', compact('data'));
        return $pdf->download('completion_rate_report.pdf');
    }

    // Excel Export Methods
    private function exportStudentsExcel($students, $semester, $sy)
    {
        return Excel::download(new \App\Exports\StudentsExport($students), 'students_report_' . $semester . '_' . $sy . '.xlsx');
    }

    private function exportEnrollmentsExcel($enrollments, $semester, $sy)
    {
        return Excel::download(new \App\Exports\EnrollmentsExport($enrollments), 'enrollments_report_' . $semester . '_' . $sy . '.xlsx');
    }

    private function exportTrainersExcel($trainers)
    {
        return Excel::download(new \App\Exports\TrainersExport($trainers), 'trainers_report.xlsx');
    }

    private function exportTrainerSchedulesExcel($schedules, $semester, $sy)
    {
        return Excel::download(new \App\Exports\TrainerSchedulesExport($schedules), 'trainer_schedules_' . $semester . '_' . $sy . '.xlsx');
    }

    private function exportStatisticsExcel($stats)
    {
        return Excel::download(new \App\Exports\StatisticsExport($stats), 'dashboard_statistics.xlsx');
    }

    private function exportCompletionExcel($data)
    {
        return Excel::download(new \App\Exports\CompletionExport($data), 'completion_rate_report.xlsx');
    }

    // New Report View Methods (Display in Table)
    private function reportingDates(Request $request): array
    {
        $filters = ReportScope::validate($request, []);
        $to = $filters['to_date'] ?? today()->toDateString();
        $from = $filters['from_date'] ?? Carbon::parse($to)->startOfYear()->toDateString();
        abort_if($from > $to, 422, 'Invalid date range.');
        return [$from, $to];
    }

    private function dataRequestedDocuments(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $documents = DB::table('requested_documents as rd')
            ->join('users as u', 'rd.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->where('rd.created_at', '>=', $fromDate)->where('rd.created_at', '<', Carbon::parse($toDate)->addDay())
            ->whereIn('rd.doc_type', ['Diploma', 'TOR', 'Dismissal'])
            ->select(
                'rd.id',
                'rd.doc_type',
                'rd.purpose',
                'rd.status',
                'rd.date_claim',
                'rd.created_at',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'up.gender'
            )
            ->get();

        // Separate by gender and status
        $data = [
            'male' => [
                'released' => $documents->where('gender', 'Male')->where('status', 3)->count(),
                'unreleased' => $documents->where('gender', 'Male')->where('status', 2)->count(),
                'pending' => $documents->where('gender', 'Male')->where('status', 1)->count(),
                'disapproved' => $documents->where('gender', 'Male')->where('status', 0)->count(),
                'total' => $documents->where('gender', 'Male')->count(),
                'details' => $documents->where('gender', 'Male')->values()
            ],
            'female' => [
                'released' => $documents->where('gender', 'Female')->where('status', 3)->count(),
                'unreleased' => $documents->where('gender', 'Female')->where('status', 2)->count(),
                'pending' => $documents->where('gender', 'Female')->where('status', 1)->count(),
                'disapproved' => $documents->where('gender', 'Female')->where('status', 0)->count(),
                'total' => $documents->where('gender', 'Female')->count(),
                'details' => $documents->where('gender', 'Female')->values()
            ],
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        return $data;
    }

    public function viewRequestedDocuments(Request $request)
    {
        return view('admin.reports.requested-documents', ['data' => $this->dataRequestedDocuments($request)]);
    }

    public function reportRequestedDocuments(Request $request, $format = 'pdf')
    {
        $data = $this->dataRequestedDocuments($request);
        return $format === 'excel' ? $this->exportRequestedDocumentsExcel($data) : $this->exportRequestedDocumentsPDF($data);
    }

    private function dataClassification(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $students = DB::table('users as u')
            ->join('user_profile as up', 'u.id', '=', 'up.user_id')
            ->join('roles as r', 'u.roles_id', '=', 'r.id')
            ->where('r.name', 'student')
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->where('u.created_at', '>=', $fromDate)->where('u.created_at', '<', Carbon::parse($toDate)->addDay())
            ->whereNotNull('up.classifications')
            ->where('up.classifications', '!=', '')
            ->where('up.classifications', '!=', '[]')
            ->select(
                'u.id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'up.gender',
                'up.classifications'
            )
            ->get();

        // Get all classifications with their IDs
        $allClassifications = DB::table('classifications')->get()->keyBy('id');
        $classifications = $allClassifications->pluck('name')->toArray();

        $data = [
            'male' => [],
            'female' => [],
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'classifications' => $classifications
        ];

        foreach ($allClassifications as $classificationId => $classification) {
            $classificationName = $classification->name;

            $maleCount = $students->where('gender', 'Male')
                ->filter(function($student) use ($classificationId) {
                    $studentClassificationIds = json_decode($student->classifications, true) ?? [];
                    return is_array($studentClassificationIds) && in_array($classificationId, $studentClassificationIds);
                })->count();

            $femaleCount = $students->where('gender', 'Female')
                ->filter(function($student) use ($classificationId) {
                    $studentClassificationIds = json_decode($student->classifications, true) ?? [];
                    return is_array($studentClassificationIds) && in_array($classificationId, $studentClassificationIds);
                })->count();

            $data['male'][$classificationName] = $maleCount;
            $data['female'][$classificationName] = $femaleCount;
        }

        // Sort classifications by total count (highest first)
        $sortedClassifications = collect($data['classifications'])->sortByDesc(function($classificationName) use ($data) {
            $maleCount = $data['male'][$classificationName] ?? 0;
            $femaleCount = $data['female'][$classificationName] ?? 0;
            return $maleCount + $femaleCount;
        })->values()->toArray();

        $data['classifications'] = $sortedClassifications;

        // Calculate total unique students
        $data['total_unique_students'] = $students->count();
        $data['total_male_students'] = $students->where('gender', 'Male')->count();
        $data['total_female_students'] = $students->where('gender', 'Female')->count();

        return $data;
    }

    public function viewClassification(Request $request)
    {
        return view('admin.reports.classification', ['data' => $this->dataClassification($request)]);
    }

    public function reportClassification(Request $request, $format = 'pdf')
    {
        $data = $this->dataClassification($request);
        return $format === 'excel' ? $this->exportClassificationExcel($data) : $this->exportClassificationPDF($data);
    }

    private function dataAssessedStudents(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $assessed = app(Records::class)->query('finalized', ['from_date'=>$fromDate,'to_date'=>$toDate])
            ->get(['learner_id as id','learner as student_name','gender','qualification as qual_description','assigned as assessment_date']);

        $data = [
            'male' => $assessed->where('gender', 'Male')->count(),
            'female' => $assessed->where('gender', 'Female')->count(),
            'total' => $assessed->count(),
            'details' => $assessed->values(),
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        return $data;
    }

    public function viewAssessedStudents(Request $request)
    {
        return view('admin.reports.assessed-students', ['data' => $this->dataAssessedStudents($request)]);
    }

    public function reportAssessedStudents(Request $request, $format = 'pdf')
    {
        $data = $this->dataAssessedStudents($request);
        return $format === 'excel' ? $this->exportAssessedStudentsExcel($data) : $this->exportAssessedStudentsPDF($data);
    }

    private function dataEnrolleeByQualificationType(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->where('qe.created_at', '>=', $fromDate)->where('qe.created_at', '<', Carbon::parse($toDate)->addDay())
            ->where('qe.qe_status', 1)
            ->select(
                'tq.category',
                'q.qual_description',
                'up.gender',
                'qe.user_id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name")
            )
            ->get();

        $standardCategories = array_unique(array_merge($this->getStandardCategories(), $enrollees->pluck('category')->filter()->all()));
        $data = [
            'categories' => [],
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        // Ensure all standard categories are included, even if they have no enrollees
        foreach ($standardCategories as $category) {
            $categoryEnrollees = $enrollees->where('category', $category);
            $data['categories'][$category] = [
                'male' => $categoryEnrollees->where('gender', 'Male')->unique('user_id')->count(),
                'female' => $categoryEnrollees->where('gender', 'Female')->unique('user_id')->count(),
                'total' => $categoryEnrollees->unique('user_id')->count(),
                'details' => $categoryEnrollees->unique('user_id')->values()
            ];
        }

        return $data;
    }

    public function viewEnrolleeByQualificationType(Request $request)
    {
        return view('admin.reports.enrollee-qualification-type', ['data' => $this->dataEnrolleeByQualificationType($request)]);
    }

    public function reportEnrolleeByQualificationType(Request $request, $format = 'pdf')
    {
        $data = $this->dataEnrolleeByQualificationType($request);
        return $format === 'excel' ? $this->exportEnrolleeQualificationTypeExcel($data) : $this->exportEnrolleeQualificationTypePDF($data);
    }

    private function dataScholarship(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->where('qe.created_at', '>=', $fromDate)->where('qe.created_at', '<', Carbon::parse($toDate)->addDay())
            ->where('qe.qe_status', 1)
            ->whereNotNull('qe.scholarship')
            ->where('qe.scholarship', '!=', '')
            ->select(
                'qe.scholarship',
                'q.qual_description',
                'up.gender',
                'qe.user_id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name")
            )
            ->get();

        // Get all unique scholarship types
        $scholarshipTypes = $enrollees->pluck('scholarship')->unique()->filter()->sort()->values()->toArray();

        $data = [
            'scholarships' => [],
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        // Group by scholarship type and gender
        foreach ($scholarshipTypes as $scholarship) {
            $scholarshipEnrollees = $enrollees->where('scholarship', $scholarship);
            $data['scholarships'][$scholarship] = [
                'male' => $scholarshipEnrollees->where('gender', 'Male')->unique('user_id')->count(),
                'female' => $scholarshipEnrollees->where('gender', 'Female')->unique('user_id')->count(),
                'total' => $scholarshipEnrollees->unique('user_id')->count(),
                'details' => $scholarshipEnrollees->unique('user_id')->values()
            ];
        }

        return $data;
    }

    public function viewScholarship(Request $request)
    {
        return view('admin.reports.scholarship', ['data' => $this->dataScholarship($request)]);
    }

    public function reportScholarship(Request $request, $format = 'pdf')
    {
        $data = $this->dataScholarship($request);
        return $format === 'excel' ? $this->exportScholarshipExcel($data) : $this->exportScholarshipPDF($data);
    }

    private function dataAssessmentStatus(Request $request)
    {
        [$fromDate, $toDate] = $this->reportingDates($request);

        $rows = app(Records::class)->query('assessments', ['from_date'=>$fromDate,'to_date'=>$toDate])
            ->get(['learner as student_name','gender','qualification as qual_description','graded','result']);
        // Keep the historical template headings for assigned, partially graded and fully graded attempts.
        $completed = $rows->whereIn('result', Records::FINAL_RESULTS);
        $open = $rows->whereNotIn('result', Records::FINAL_RESULTS);
        $ongoing = $open->where('graded','>',0);
        $assessed = $open->where('graded',0);

        $data = [
            'assessed' => [
                'male' => $assessed->where('gender', 'Male')->count(),
                'female' => $assessed->where('gender', 'Female')->count(),
                'total' => $assessed->count(),
                'details' => $assessed->values()
            ],
            'ongoing' => [
                'male' => $ongoing->where('gender', 'Male')->count(),
                'female' => $ongoing->where('gender', 'Female')->count(),
                'total' => $ongoing->count(),
                'details' => $ongoing->values()
            ],
            'completed' => [
                'male' => $completed->where('gender', 'Male')->count(),
                'female' => $completed->where('gender', 'Female')->count(),
                'total' => $completed->count(),
                'details' => $completed->values()
            ],
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        return $data;
    }

    public function viewAssessmentStatus(Request $request)
    {
        return view('admin.reports.assessment-status', ['data' => $this->dataAssessmentStatus($request)]);
    }

    public function reportAssessmentStatus(Request $request, $format = 'pdf')
    {
        $data = $this->dataAssessmentStatus($request);
        return $format === 'excel' ? $this->exportAssessmentStatusExcel($data) : $this->exportAssessmentStatusPDF($data);
    }

    private function exportRequestedDocumentsPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.requested-documents-pdf', compact('data'));
        return $pdf->download('requested_documents_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportRequestedDocumentsExcel($data)
    {
        return Excel::download(new \App\Exports\RequestedDocumentsExport($data), 'requested_documents_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportClassificationPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.classification-pdf', compact('data'));
        return $pdf->download('classification_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportClassificationExcel($data)
    {
        return Excel::download(new \App\Exports\ClassificationExport($data), 'classification_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportAssessedStudentsPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.assessed-students-pdf', compact('data'));
        return $pdf->download('assessed_students_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportAssessedStudentsExcel($data)
    {
        return Excel::download(new \App\Exports\AssessedStudentsExport($data), 'assessed_students_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }





    private function exportScholarshipPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.scholarship-pdf', compact('data'));
        return $pdf->download('scholarship_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportScholarshipExcel($data)
    {
        return Excel::download(new \App\Exports\ScholarshipExport($data), 'scholarship_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportAssessmentStatusPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.assessment-status-pdf', compact('data'));
        return $pdf->download('assessment_status_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportAssessmentStatusExcel($data)
    {
        return Excel::download(new \App\Exports\AssessmentStatusExport($data), 'assessment_status_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }
}
