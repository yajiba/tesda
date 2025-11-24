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
            // For admin, get the first (or default) working_sem_sy record (not filtered by user_id)
            $selectedSemSy = DB::table('working_sem_sy')->first();
        } else {
            // For other users, get their own working_sem_sy
            $selectedSemSy = DB::table('working_sem_sy')->where('user_id', $currentUser->id)->first();
        }
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        // Total Students: Filtered by selected sem/sy
        $total_users = DB::table('advising as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->distinct('u.id')
            ->count('u.id');

        // Recent registrations this month
        $recent_registrations = DB::table('advising')
            ->where('adv_semester', $w_semester)
            ->where('adv_sy', $w_sy)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->distinct('user_id')
            ->count('user_id');

        // Active Trainers: All-time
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
        $course_offered = DB::table('curriculum_subject_offering')
            ->where('semester', $w_semester)
            ->where('sy', $w_sy)
            ->where('status', 1)
            ->distinct('diplomaCurriculumID')
            ->count('diplomaCurriculumID');

        // Current enrollments
        $current_enrollments = DB::table('advising_enrolled_subjects as aes')
            ->join('advising as a', 'aes.advisingID', '=', 'a.id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('aes.status', 1)
            ->count();

        // Pending Registrations: Students with status = 0 and advising for selected sem/sy
        $pending_registrations = DB::table('advising as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('a.adv_semester', $w_semester)
            ->where('a.adv_sy', $w_sy)
            ->where('u.roles_id', 4)
            ->where('u.status', 0)
            ->distinct('u.id')
            ->count('u.id');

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
        $gender_data = [
            'Male' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.gender', 'Male')
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'Female' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.gender', 'Female')
                ->distinct('a.user_id')
                ->count('a.user_id')
        ];

        // Age data (filtered by selected sem/sy)
        $age_data = [];
        for ($age = 18; $age <= 65; $age += 5) {
            $count = DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->whereRaw("TIMESTAMPDIFF(YEAR, up.birthdate, CURDATE()) BETWEEN ? AND ?", [$age, $age + 4])
                ->distinct('a.user_id')
                ->count('a.user_id');
            if ($count > 0) {
                $age_data["$age-" . ($age + 4)] = $count;
            }
        }

        // Education data (filtered by selected sem/sy)
        $education_data = [
            'Elementary' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.educational_att', 'Elementary')
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'High School' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->whereIn('up.educational_att', ['High School', 'Highschool'])
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'College' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.educational_att', 'College')
                ->distinct('a.user_id')
                ->count('a.user_id')
        ];

        // Civil status data (filtered by selected sem/sy)
        $civil_status_data = [
            'Single' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.civil_status', 'Single')
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'Married' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.civil_status', 'Married')
                ->distinct('a.user_id')
                ->count('a.user_id'),
            'Divorced' => DB::table('advising as a')
                ->join('user_profile as up', 'a.user_id', '=', 'up.user_id')
                ->where('a.adv_semester', $w_semester)
                ->where('a.adv_sy', $w_sy)
                ->where('up.civil_status', 'Divorced')
                ->distinct('a.user_id')
                ->count('a.user_id')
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
}
