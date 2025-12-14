<?php

namespace App\Http\Controllers;
use App\Models\TrainerQualification;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Diploma;
use Carbon\Carbon;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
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

    public function dashboard () {
        // Determine if current user is admin
        $currentUser = auth()->user();
        $isAdmin = $currentUser && $currentUser->roles_id == 1;

        // Get selected semester and school year
        if ($isAdmin) {
            // For admin, get the admin's working_sem_sy record (user_id = admin's id)
            $selectedSemSy = DB::table('working_sem_sy')->where('user_id', $currentUser->id)->first();
            // If admin doesn't have a record, fallback to first available
            if (!$selectedSemSy) {
                $selectedSemSy = DB::table('working_sem_sy')->first();
            }
        } else {
            // For other users, get their own working_sem_sy
            $selectedSemSy = DB::table('working_sem_sy')->where('user_id', $currentUser->id)->first();
        }
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        // Total Students: Filtered by selected sem/sy
        $total_users = DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
            INNER JOIN users u ON u.id = a.user_id
            WHERE a.adv_semester = ? AND a.adv_sy = ? AND u.roles_id = 4 AND u.status = 1",
            [$w_semester, $w_sy])[0]->total ?? 0;

        // Recent registrations this month
        $recent_registrations = DB::select("SELECT COUNT(DISTINCT user_id) as total FROM advising
            WHERE adv_semester = ? AND adv_sy = ?
            AND MONTH(created_at) = ? AND YEAR(created_at) = ?",
            [$w_semester, $w_sy, now()->month, now()->year])[0]->total ?? 0;

        // Active Trainers: All-time (role ID 5 is trainer based on seeder)
        $active_trainers = DB::table('users')
            ->where('roles_id', 5)
            ->where('status', 1)
            ->count();

        // Active qualifications
        $active_qualifications = DB::table('trainer_qualifications')
            ->where('sy', $w_sy)
            ->where('tq_status', 1)
            ->count();

        // Active Assessors: All-time
        $active_assessors = DB::table('users')
            ->where('roles_id', 3)
            ->where('status', 1)
            ->count();

        // Upcoming assessments
        $upcoming_assessments = DB::table('trainer_qualifications')
            ->where('sy', $w_sy)
            ->where('date_assessment', '>=', now()->toDateString())
            ->where('date_assessment', '<=', now()->addDays(7)->toDateString())
            ->count();

        // Courses Offered: Only those for selected sem/sy
        $course_offered = DB::select("SELECT COUNT(DISTINCT diplomaCurriculumID) as total FROM curriculum_subject_offering
            WHERE semester = ? AND sy = ? AND status = 1",
            [$w_semester, $w_sy])[0]->total ?? 0;

        // Current enrollments
        $current_enrollments = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('aes.status', 1)
            ->count();

        // Pending Registrations: Students with status = 0 and advising for selected sem/sy
        $pending_registrations = DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
            INNER JOIN users u ON u.id = a.user_id
            WHERE a.adv_semester = ? AND a.adv_sy = ? AND u.roles_id = 4 AND u.status = 0",
            [$w_semester, $w_sy])[0]->total ?? 0;

        // Completion Rate: Only for selected sem/sy
        $completedCourses = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('aes.status', 1)
            ->whereNotNull('aes.grade')
            ->where('aes.grade', '>=', 75)
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->count();
        $totalEnrollments = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('aes.status', 1)
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->count();
        $completion_rate = $totalEnrollments > 0 ? round(($completedCourses / $totalEnrollments) * 100, 1) : 0;

        // Monthly registrations for the last 6 months (overall, not dependent on sem/sy)
        $monthly_registrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = DB::table('users')
                ->where('roles_id', 4) // Students only
                ->where('status', 1) // Active users only
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $monthly_registrations[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }

        // Recent activities (last 10 activities)
        $recent_activities = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->join('users as u', 'a.user_id', '=', 'u.id')
            ->join('curriculum_subject_offering as cso', 'aes.subjectOfferingID', '=', 'cso.id')
            ->join('subjects as s', 'cso.subjectID', '=', 's.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->whereNotNull('aes.grade')
            ->select(
                'aes.grade',
                'aes.updated_at',
                DB::raw("CONCAT(u.fname, ' ', u.lname) as student_name"),
                's.subj_description as subject',
                'aes.status'
            )
            ->orderBy('aes.updated_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'grade_update',
                    'color' => 'success',
                    'icon' => 'fa-star',
                    'system_type' => 'TESDA',
                    'student_name' => $item->student_name,
                    'subject' => $item->subject,
                    'grade' => $item->grade,
                    'status' => $item->status == 1 ? 'Completed' : 'In Progress',
                    'time' => \Carbon\Carbon::parse($item->updated_at)->diffForHumans()
                ];
            })
            ->toArray();

        // Gender data (filtered by selected sem/sy)
        // Use the same exact match pattern as total_users query above
        if ($w_semester && $w_sy) {
            $gender_data = [
                'Male' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total
                    FROM advising a
                    INNER JOIN users u ON a.user_id = u.id
                    INNER JOIN user_profile up ON a.user_id = up.user_id
                    WHERE a.adv_semester = ?
                    AND a.adv_sy = ?
                    AND u.roles_id = 4
                    AND u.status = 1
                    AND up.gender = 'Male'",
                    [$w_semester, $w_sy])[0]->total ?? 0,
                'Female' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total
                    FROM advising a
                    INNER JOIN users u ON a.user_id = u.id
                    INNER JOIN user_profile up ON a.user_id = up.user_id
                    WHERE a.adv_semester = ?
                    AND a.adv_sy = ?
                    AND u.roles_id = 4
                    AND u.status = 1
                    AND up.gender = 'Female'",
                    [$w_semester, $w_sy])[0]->total ?? 0
            ];
        } else {
            // Fallback: if no sem/sy is set, get all active students with profiles
            $gender_data = [
                'Male' => DB::table('user_profile')
                    ->join('users', 'user_profile.user_id', '=', 'users.id')
                    ->where('users.roles_id', 4)
                    ->where('users.status', 1)
                    ->where('user_profile.gender', 'Male')
                    ->whereNotNull('user_profile.gender')
                    ->where('user_profile.gender', '!=', '')
                    ->count(),
                'Female' => DB::table('user_profile')
                    ->join('users', 'user_profile.user_id', '=', 'users.id')
                    ->where('users.roles_id', 4)
                    ->where('users.status', 1)
                    ->where('user_profile.gender', 'Female')
                    ->whereNotNull('user_profile.gender')
                    ->where('user_profile.gender', '!=', '')
                    ->count()
            ];
        }

        // Age data (filtered by selected sem/sy)
        $age_data = [];
        for ($age = 18; $age <= 65; $age += 5) {
            $result = DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ?
                AND up.birthdate IS NOT NULL
                AND TIMESTAMPDIFF(YEAR, up.birthdate, CURDATE()) BETWEEN ? AND ?",
                [$w_semester, $w_sy, $age, $age + 4]);
            $count = $result[0]->total ?? 0;
            if ($count > 0) {
                $age_data["$age-" . ($age + 4)] = $count;
            }
        }

        // Education data (filtered by selected sem/sy)
        $education_data = [
            'Elementary' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.educational_att = 'Elementary'",
                [$w_semester, $w_sy])[0]->total ?? 0,
            'High School' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.educational_att IN ('High School', 'Highschool')",
                [$w_semester, $w_sy])[0]->total ?? 0,
            'College' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.educational_att = 'College'",
                [$w_semester, $w_sy])[0]->total ?? 0
        ];

        // Civil status data (filtered by selected sem/sy)
        $civil_status_data = [
            'Single' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.civil_status = 'Single'",
                [$w_semester, $w_sy])[0]->total ?? 0,
            'Married' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.civil_status = 'Married'",
                [$w_semester, $w_sy])[0]->total ?? 0,
            'Divorced' => DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
                LEFT JOIN user_profile up ON a.user_id = up.user_id
                WHERE a.adv_semester = ? AND a.adv_sy = ? AND up.civil_status = 'Divorced'",
                [$w_semester, $w_sy])[0]->total ?? 0
        ];

        // Popular qualifications
        $popular_qualifications = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->join('curriculum_subject_offering as cso', 'aes.subjectOfferingID', '=', 'cso.id')
            ->join('diploma_curriculum as dc', 'cso.diplomaCurriculumID', '=', 'dc.id')
            ->join('diploma as d', 'dc.diplomaID', '=', 'd.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('aes.status', 1)
            ->select('d.name as qual_description', DB::raw('COUNT(DISTINCT a.user_id) as enrollment_count'))
            ->groupBy('d.id', 'd.name')
            ->orderBy('enrollment_count', 'desc')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'total_users',
            'recent_registrations',
            'active_trainers',
            'active_qualifications',
            'active_assessors',
            'upcoming_assessments',
            'course_offered',
            'current_enrollments',
            'completion_rate',
            'pending_registrations',
            'monthly_registrations',
            'recent_activities',
            'gender_data',
            'age_data',
            'education_data',
            'popular_qualifications',
            'civil_status_data'
        ));
    }

    // Reports Methods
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
                DB::raw('CONCAT(u.fname, " ", u.mname, " ", u.lname) as student_name'),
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
            ->where('u.roles_id', 2)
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
                DB::raw('CONCAT(u.fname, " ", u.mname, " ", u.lname) as trainer_name'),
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

        $active_trainers = DB::table('users')->where('roles_id', 2)->where('status', 1)->count();
        $active_assessors = DB::table('users')->where('roles_id', 3)->where('status', 1)->count();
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
                DB::raw('SUM(CASE WHEN aes.grade IS NOT NULL AND aes.grade > 0 AND aes.grade < 75 THEN 1 ELSE 0 END) as completed'),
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
}
