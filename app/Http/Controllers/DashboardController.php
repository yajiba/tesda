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
            \Log::error('Diploma courses DataTable error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch diploma courses'], 500);
        }
    }

    public function dashboard () {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;



        // Statistics with fallback logic
        $totalStudentsQuery = User::where('roles_id', 4); // Students have roles_id = 4
        $totalTrainersQuery = User::where('roles_id', 5);  // Trainers have roles_id = 5
        $totalAssessorsQuery = User::where('roles_id', 3); // Instructors have roles_id = 3

                // For current enrollments, get from advising table with proper filtering
        $currentEnrollmentsQuery = DB::table('advising');

        if ($w_semester && $w_sy) {
            $currentEnrollmentsQuery->where('adv_semester', $w_semester)->where('adv_sy', $w_sy);
        }
        $currentEnrollments = $currentEnrollmentsQuery->count();

        // If no enrollments found for selected period, show total for context
        if ($currentEnrollments == 0) {
            $currentEnrollments = DB::table('advising')->count();
        }

                // Pending registrations with fallback
        $pendingRegistrationsQuery = User::where('roles_id', 4)->where('status', 0); // Students with status = 0 are pending
        if ($w_sy) {
            $pendingRegistrationsQuery->whereYear('created_at', '=', substr($w_sy, 0, 4));
        }
        $pendingRegistrations = $pendingRegistrationsQuery->count();

        if ($pendingRegistrations == 0) {
            $pendingRegistrations = User::where('roles_id', 4)->where('status', 0)->count();
        }

        // Upcoming assessments with fallback
        $upcomingQuery = TrainerQualification::where('date_assessment', '>=', now()->toDateString())
            ->where('date_assessment', '<=', now()->addDays(7)->toDateString());

        if ($w_sy) {
            $upcomingQuery->where('sy', $w_sy);
        }
        $upcomingAssessments = $upcomingQuery->count();

        if ($upcomingAssessments == 0) {
            $upcomingAssessments = TrainerQualification::where('date_assessment', '>=', now()->toDateString())
                ->where('date_assessment', '<=', now()->addDays(7)->toDateString())->count();
        }

        // Get 6-month registration trend with fallback
        $registrationTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthName = $month->format('M Y');

            // Try to get registrations for the selected school year first
            $count = User::where('roles_id', 4) // Students
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month);

            if ($w_sy) {
                $syStartYear = substr($w_sy, 0, 4);
                $syEndYear = substr($w_sy, 5, 4);
                $count->where(function($query) use ($syStartYear, $syEndYear) {
                    $query->whereYear('created_at', $syStartYear)
                          ->orWhereYear('created_at', $syEndYear);
                });
            }

            $registrationTrend[] = [
                'month' => $monthName,
                'count' => $count->count()
            ];
        }

        // If all months are 0, show actual data without filtering
        $totalTrendCount = array_sum(array_column($registrationTrend, 'count'));
        if ($totalTrendCount == 0) {
            $registrationTrend = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i);
                $monthName = $month->format('M Y');
                $count = User::where('roles_id', 4) // Students
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();

                $registrationTrend[] = [
                    'month' => $monthName,
                    'count' => $count
                ];
            }
        }

        // Basic counts - use same logic as gender distribution for consistency
        // Count students who have profiles (same as other analytics)
        $totalUsersQuery = DB::table('users')
            ->join('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->where('users.roles_id', 4)
            ->where('users.status', 1);

        // Try with semester/year filtering first
        if ($w_semester && $w_sy) {
            $filteredTotalQuery = clone $totalUsersQuery;
            $filteredTotalQuery->join('advising', 'users.id', '=', 'advising.user_id')
                       ->where('advising.adv_semester', $w_semester)
                       ->where('advising.adv_sy', $w_sy);

            $totalUsers = $filteredTotalQuery->distinct()->count('users.id');

            // If no data with filtering, use all active students with profiles
            if ($totalUsers == 0) {
                $totalUsers = $totalUsersQuery->distinct()->count('users.id');
            }
        } else {
            // No filtering - get all active students with profiles
            $totalUsers = $totalUsersQuery->distinct()->count('users.id');
        }
        $courseOffered = Diploma::where('status', 1)->count();
        $activeTrainers = User::where('roles_id', 5)->where('status', 1)->count(); // Trainers
        $activeAssessors = User::where('roles_id', 3)->where('status', 1)->count(); // Instructors

        // Additional enhanced statistics
        $totalRegistrations = User::where('roles_id', 4)->where('status', 1)->count();
        $recentRegistrations = User::where('roles_id', 4)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();

        // Monthly registration trend (last 6 months)
        $monthlyRegistrations = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = User::where('roles_id', 4)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $monthlyRegistrations[] = [
                'month' => $month->format('M Y'),
                'count' => $count
            ];
        }

        // Active qualifications count
        $activeQualifications = DB::table('qualification')->where('qual_status', 1)->count();

        // Completion rates (filtered by selected semester/year)
        $completedCoursesQuery = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('aes.status', 1)
            ->whereNotNull('aes.grade')
            ->where('aes.grade', '>=', 75);

        $totalEnrollmentsQuery = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('aes.status', 1);

        if ($w_semester && $w_sy) {
            $completedCoursesQuery->where('a.adv_semester', $w_semester)->where('a.adv_sy', $w_sy);
            $totalEnrollmentsQuery->where('a.adv_semester', $w_semester)->where('a.adv_sy', $w_sy);
        }

        $completedCourses = $completedCoursesQuery->count();
        $totalEnrollments = $totalEnrollmentsQuery->count();

        $completionRate = $totalEnrollments > 0 ? round(($completedCourses / $totalEnrollments) * 100, 1) : 0;

        // Recent activities (comprehensive tracking) - filtered by semester/year
        $recentActivities = [];

        // Recent grade updates - TESDA Qualification System (Primary) - filtered by semester/year
        $recentTesdaQuery = DB::table('enrollee_grade as eg')
            ->join('qualification_enrollee as qe', 'eg.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('users as student', 'qe.user_id', '=', 'student.id')
            ->join('users as trainer', 'tq.trainerID', '=', 'trainer.id')
            ->join('qualification_competencies as qc', 'eg.qual_comp_id', '=', 'qc.id')
            ->whereNotNull('eg.grades')
            ->where('eg.grades', '>', 0) // Only grades that have been set
            ->where('eg.updated_at', '>=', Carbon::now()->subDays(7)) // Last 7 days
            ->orderBy('eg.updated_at', 'desc')
            ->limit(4);

        if ($w_sy) {
            $recentTesdaQuery->where('tq.sy', $w_sy);
        }

        $recentTesdaGrades = $recentTesdaQuery->get([
            'student.fname as student_fname',
            'student.lname as student_lname',
            'trainer.fname as trainer_fname',
            'trainer.lname as trainer_lname',
            'qc.comp_desc as subject_name',
            'eg.grades as grade',
            'eg.updated_at',
            DB::raw("'tesda' as grade_type")
        ]);

        // Recent grade updates - Academic/Diploma System (Secondary) - filtered by semester/year
        $recentAcademicQuery = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->join('users as student', 'a.user_id', '=', 'student.id')
            ->join('curriculum_subject_offering as cso', 'aes.subjectOfferingID', '=', 'cso.id')
            ->join('users as trainer', 'cso.trainerID', '=', 'trainer.id')
            ->join('subjects', 'cso.subjectID', '=', 'subjects.id')
            ->whereNotNull('aes.grade')
            ->where('aes.grade', '>', 0) // Only grades that have been set
            ->where('aes.updated_at', '>=', Carbon::now()->subDays(7)) // Last 7 days
            ->orderBy('aes.updated_at', 'desc')
            ->limit(2);

        if ($w_semester && $w_sy) {
            $recentAcademicQuery->where('a.adv_semester', $w_semester)->where('a.adv_sy', $w_sy)
                              ->where('cso.semester', $w_semester)->where('cso.sy', $w_sy);
        }

        $recentAcademicGrades = $recentAcademicQuery->get([
            'student.fname as student_fname',
            'student.lname as student_lname',
            'trainer.fname as trainer_fname',
            'trainer.lname as trainer_lname',
            'subjects.subj_description as subject_name',
            'aes.grade',
            'aes.updated_at',
            DB::raw("'academic' as grade_type")
        ]);

        // Combine both grade systems
        $recentGrades = $recentTesdaGrades->concat($recentAcademicGrades)->sortByDesc('updated_at')->take(6);

        foreach ($recentGrades as $gradeUpdate) {
            $gradeStatus = '';
            $statusColor = 'primary';
            $systemType = '';

            // Shorten long competency descriptions (TESDA data)
            $subjectDisplay = $gradeUpdate->subject_name;
            if (strlen($subjectDisplay) > 40) {
                $subjectDisplay = substr($subjectDisplay, 0, 37) . '...';
            }

            // Determine grade status based on system type and grade value
            if ($gradeUpdate->grade_type === 'tesda') {
                // TESDA System: 1.0-3.99 = Competent, 4.0+ = Not Yet Competent
                $systemType = 'TESDA';
                if ($gradeUpdate->grade >= 1 && $gradeUpdate->grade < 4) {
                    $gradeStatus = 'Competent';
                    $statusColor = 'success';
                } elseif ($gradeUpdate->grade >= 4) {
                    $gradeStatus = 'Not Yet Competent';
                    $statusColor = 'warning';
                } else {
                    $gradeStatus = 'Invalid Grade';
                    $statusColor = 'danger';
                }
            } else {
                // Academic System: 75+ = Passing, <75 = Needs improvement
                $systemType = 'Academic';
                if ($gradeUpdate->grade >= 75) {
                    $gradeStatus = 'Passing';
                    $statusColor = 'success';
                } elseif ($gradeUpdate->grade > 0 && $gradeUpdate->grade < 75) {
                    $gradeStatus = 'Needs Work';
                    $statusColor = 'warning';
                } else {
                    $gradeStatus = 'No Grade';
                    $statusColor = 'danger';
                }
            }

            $recentActivities[] = [
                'type' => 'grade_update',
                'student_name' => "{$gradeUpdate->student_fname} {$gradeUpdate->student_lname}",
                'trainer_name' => "{$gradeUpdate->trainer_fname} {$gradeUpdate->trainer_lname}",
                'subject' => $subjectDisplay,
                'grade' => $gradeUpdate->grade,
                'status' => $gradeStatus,
                'system_type' => $systemType,
                'time' => Carbon::parse($gradeUpdate->updated_at)->diffForHumans(),
                'icon' => 'fa-chart-line',
                'color' => $statusColor
            ];
        }

        // Recent student registrations
        $recentStudents = User::where('roles_id', 4)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get(['id', 'fname', 'lname', 'created_at']);

        foreach ($recentStudents as $student) {
            $recentActivities[] = [
                'type' => 'registration',
                'description' => "New student registered: {$student->fname} {$student->lname}",
                'time' => $student->created_at->diffForHumans(),
                'icon' => 'fa-user-plus',
                'color' => 'info'
            ];
        }

        // Recent trainer qualifications (filtered by semester/year if available)
        $recentQualsQuery = TrainerQualification::join('users', 'trainer_qualifications.trainerID', '=', 'users.id')
            ->join('qualification', 'trainer_qualifications.qualificationID', '=', 'qualification.id')
            ->orderBy('trainer_qualifications.created_at', 'desc')
            ->limit(3);

        if ($w_sy) {
            $recentQualsQuery->where('trainer_qualifications.sy', $w_sy);
        }

        $recentQuals = $recentQualsQuery->get(['users.fname', 'users.lname', 'qualification.qual_code', 'trainer_qualifications.created_at']);

        foreach ($recentQuals as $qual) {
            $recentActivities[] = [
                'type' => 'qualification',
                'description' => "Trainer {$qual->fname} {$qual->lname} qualified for {$qual->qual_code}",
                'time' => $qual->created_at->diffForHumans(),
                'icon' => 'fa-certificate',
                'color' => 'warning'
            ];
        }

        // Recent advising/enrollments (filtered by semester/year)
        $recentEnrollmentsQuery = DB::table('advising as a')
            ->join('users as student', 'a.user_id', '=', 'student.id')
            ->join('diploma', 'a.diplomaID', '=', 'diploma.id')
            ->where('a.created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('a.created_at', 'desc')
            ->limit(2);

        if ($w_semester && $w_sy) {
            $recentEnrollmentsQuery->where('a.adv_semester', $w_semester)->where('a.adv_sy', $w_sy);
        }

        $recentEnrollments = $recentEnrollmentsQuery->get([
            'student.fname as student_fname',
            'student.lname as student_lname',
            'diploma.name as diploma_name',
            'a.created_at'
        ]);

        foreach ($recentEnrollments as $enrollment) {
            $recentActivities[] = [
                'type' => 'enrollment',
                'description' => "Student enrolled: {$enrollment->student_fname} {$enrollment->student_lname} in {$enrollment->diploma_name}",
                'time' => Carbon::parse($enrollment->created_at)->diffForHumans(),
                'icon' => 'fa-book-open',
                'color' => 'primary'
            ];
        }

        // Sort all activities by creation time (most recent first)
        usort($recentActivities, function($a, $b) {
            $timeA = Carbon::parse($a['time'])->timestamp ?? 0;
            $timeB = Carbon::parse($b['time'])->timestamp ?? 0;
            return $timeB - $timeA;
        });

        // Take only the 10 most recent activities
        $recentActivities = array_slice($recentActivities, 0, 10);

        // Gender distribution for students (roles_id = 4) - with fallback logic
        $genderQuery = DB::table('users')
            ->join('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->where('users.roles_id', 4)
            ->where('users.status', 1);

        // Try with semester/year filtering first
        if ($w_semester && $w_sy) {
            $filteredGenderQuery = clone $genderQuery;
            $filteredGenderQuery->join('advising', 'users.id', '=', 'advising.user_id')
                       ->where('advising.adv_semester', $w_semester)
                       ->where('advising.adv_sy', $w_sy);

            $genderDistribution = $filteredGenderQuery->select('user_profile.gender', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.gender')
                ->get();

            // If no data with filtering, use all students
            if ($genderDistribution->isEmpty()) {
                $genderDistribution = $genderQuery->select('user_profile.gender', DB::raw('count(distinct users.id) as count'))
                    ->groupBy('user_profile.gender')
                    ->get();
            }
        } else {
            // No filtering - get all students
            $genderDistribution = $genderQuery->select('user_profile.gender', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.gender')
                ->get();
        }

        $genderData = [
            'Male' => 0,
            'Female' => 0
        ];

        foreach ($genderDistribution as $gender) {
            $genderData[$gender->gender] = $gender->count;
        }

        // Age distribution (students only) - with fallback logic
        $ageQuery = DB::table('users')
            ->join('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->where('users.roles_id', 4)
            ->where('users.status', 1);

        if ($w_semester && $w_sy) {
            $filteredAgeQuery = clone $ageQuery;
            $filteredAgeQuery->join('advising', 'users.id', '=', 'advising.user_id')
                    ->where('advising.adv_semester', $w_semester)
                    ->where('advising.adv_sy', $w_sy);

            $ageGroups = $filteredAgeQuery->select(
                    DB::raw('CASE
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 18 AND 25 THEN "18-25"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 26 AND 35 THEN "26-35"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 36 AND 45 THEN "36-45"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) > 45 THEN "46+"
                        ELSE "Under 18"
                    END as age_group'),
                    DB::raw('count(distinct users.id) as count')
                )
                ->groupBy('age_group')
                ->get();

            // If no data with filtering, use all students
            if ($ageGroups->isEmpty()) {
                $ageGroups = $ageQuery->select(
                        DB::raw('CASE
                            WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 18 AND 25 THEN "18-25"
                            WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 26 AND 35 THEN "26-35"
                            WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 36 AND 45 THEN "36-45"
                            WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) > 45 THEN "46+"
                            ELSE "Under 18"
                        END as age_group'),
                        DB::raw('count(distinct users.id) as count')
                    )
                    ->groupBy('age_group')
                    ->get();
            }
        } else {
            $ageGroups = $ageQuery->select(
                    DB::raw('CASE
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 18 AND 25 THEN "18-25"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 26 AND 35 THEN "26-35"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) BETWEEN 36 AND 45 THEN "36-45"
                        WHEN TIMESTAMPDIFF(YEAR, user_profile.birthdate, CURDATE()) > 45 THEN "46+"
                        ELSE "Under 18"
                    END as age_group'),
                    DB::raw('count(distinct users.id) as count')
                )
                ->groupBy('age_group')
                ->get();
        }

        $ageData = [
            'Under 18' => 0,
            '18-25' => 0,
            '26-35' => 0,
            '36-45' => 0,
            '46+' => 0
        ];

        foreach ($ageGroups as $group) {
            $ageData[$group->age_group] = $group->count;
        }

        // Educational attainment distribution - with fallback logic
        $educationQuery = DB::table('users')
            ->join('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->where('users.roles_id', 4)
            ->where('users.status', 1);

        if ($w_semester && $w_sy) {
            $filteredEducationQuery = clone $educationQuery;
            $filteredEducationQuery->join('advising', 'users.id', '=', 'advising.user_id')
                          ->where('advising.adv_semester', $w_semester)
                          ->where('advising.adv_sy', $w_sy);

            $educationLevels = $filteredEducationQuery->select('user_profile.educational_att', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.educational_att')
                ->get();

            // If no data with filtering, use all students
            if ($educationLevels->isEmpty()) {
                $educationLevels = $educationQuery->select('user_profile.educational_att', DB::raw('count(distinct users.id) as count'))
                    ->groupBy('user_profile.educational_att')
                    ->get();
            }
        } else {
            $educationLevels = $educationQuery->select('user_profile.educational_att', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.educational_att')
                ->get();
        }

        $educationData = [];
        foreach ($educationLevels as $level) {
            $educationData[$level->educational_att] = $level->count;
        }

        // Top 5 most popular qualifications (by enrollment) - filtered by semester/year
        $popularQualsQuery = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id');

        if ($w_sy) {
            $popularQualsQuery->where('tq.sy', $w_sy);
        }

        $popularQualifications = $popularQualsQuery->select('q.qual_description', 'q.qual_code', DB::raw('count(qe.id) as enrollment_count'))
            ->groupBy('q.id', 'q.qual_description', 'q.qual_code')
            ->orderBy('enrollment_count', 'desc')
            ->limit(5)
            ->get();

        // Civil status distribution - with fallback logic
        $civilStatusQuery = DB::table('users')
            ->join('user_profile', 'users.id', '=', 'user_profile.user_id')
            ->where('users.roles_id', 4)
            ->where('users.status', 1);

        if ($w_semester && $w_sy) {
            $filteredCivilStatusQuery = clone $civilStatusQuery;
            $filteredCivilStatusQuery->join('advising', 'users.id', '=', 'advising.user_id')
                            ->where('advising.adv_semester', $w_semester)
                            ->where('advising.adv_sy', $w_sy);

            $civilStatusData = $filteredCivilStatusQuery->select('user_profile.civil_status', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.civil_status')
                ->get();

            // If no data with filtering, use all students
            if ($civilStatusData->isEmpty()) {
                $civilStatusData = $civilStatusQuery->select('user_profile.civil_status', DB::raw('count(distinct users.id) as count'))
                    ->groupBy('user_profile.civil_status')
                    ->get();
            }
        } else {
            $civilStatusData = $civilStatusQuery->select('user_profile.civil_status', DB::raw('count(distinct users.id) as count'))
                ->groupBy('user_profile.civil_status')
                ->get();
        }

        $civilData = [];
        foreach ($civilStatusData as $status) {
            $civilData[$status->civil_status] = $status->count;
        }

        return view('admin.dashboard',[
            'total_users' => $totalUsers,
            'active_trainers' => $activeTrainers,
            'active_assessors' => $activeAssessors,
            'course_offered' => $courseOffered,
            'total_registrations' => $totalRegistrations,
            'pending_registrations' => $pendingRegistrations,
            'recent_registrations' => $recentRegistrations,
            'upcoming_assessments' => $upcomingAssessments,
            'monthly_registrations' => $registrationTrend,
            'active_qualifications' => $activeQualifications,
            'current_enrollments' => $currentEnrollments,
            'completion_rate' => $completionRate,
            'recent_activities' => $recentActivities,
            'gender_data' => $genderData,
            'age_data' => $ageData,
            'education_data' => $educationData,
            'popular_qualifications' => $popularQualifications,
            'civil_status_data' => $civilData,
            'selected_semester' => $w_semester,
            'selected_sy' => $w_sy
        ]);
    }
}
