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

    /*     // Total Students: Filtered by selected sem/sy
        $total_users = DB::select("SELECT COUNT(DISTINCT a.user_id) as total FROM advising a
            INNER JOIN users u ON u.id = a.user_id
            WHERE a.adv_semester = ? AND a.adv_sy = ? AND u.roles_id = 4 AND u.status = 1",
            [$w_semester, $w_sy])[0]->total ?? 0; */
         $total_users = DB::select("SELECT COUNT(u.id) as total FROM users u
            LEFT JOIN user_profile up ON u.id = up.user_id
            WHERE u.roles_id = 4 AND u.status = 1")[0]->total ?? 0;
      // Recent registrations this month
        $recent_registrations = DB::select("SELECT COUNT(u.id) as total FROM users u
            LEFT JOIN user_profile up ON u.id = up.user_id
            WHERE u.roles_id = 4 AND u.status = 1
            AND MONTH(u.created_at) = ? AND YEAR(u.created_at) = ?",
            [now()->month, now()->year])[0]->total ?? 0; 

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

        // Active Assessments: qualification_enrollee with status = 1 (active/pending)
        $active_assessments = DB::table('qualification_enrollee')
            ->where('qe_status', 1)
            ->count();

        // Incoming Assessments: trainer_qualifications with future assessment dates
        $incoming_assessments = DB::table('trainer_qualifications')
            ->where('sy', $w_sy)
            ->where('date_assessment', '>=', now()->toDateString())
            ->whereNotNull('date_assessment')
            ->count();

        // Courses Offered: Count distinct diplomas that have active curriculum offerings for selected sem/sy
        $course_offered = DB::table('curriculum_subject_offering as cso')
            ->join('diploma_curriculum as dc', 'cso.diplomaCurriculumID', '=', 'dc.id')
            ->join('diploma as d', 'dc.diplomaID', '=', 'd.id')
            ->where('cso.semester', $w_semester)
            ->where('cso.sy', $w_sy)
            ->where('cso.status', 1)
            ->where('d.status', 1)
            ->select('d.id')
            ->distinct()
            ->count();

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

        // Education data from student profiles
        $education_data = [
            'Elementary' => DB::table('users as u')
                ->join('user_profile as up', 'u.id', '=', 'up.user_id')
                ->where('u.roles_id', 4)
                ->where('u.status', 1)
                ->whereNotNull('up.educational_att')
                ->where('up.educational_att', '!=', '')
                ->where(function ($query) {
                    $query->whereRaw('LOWER(up.educational_att) LIKE ?', ['%elementary%']);
                })
                ->distinct()
                ->count('u.id'),
            'High School' => DB::table('users as u')
                ->join('user_profile as up', 'u.id', '=', 'up.user_id')
                ->where('u.roles_id', 4)
                ->where('u.status', 1)
                ->whereNotNull('up.educational_att')
                ->where('up.educational_att', '!=', '')
                ->where(function ($query) {
                    $query->whereRaw('LOWER(up.educational_att) LIKE ?', ['%high school%'])
                        ->orWhereRaw('LOWER(up.educational_att) LIKE ?', ['%highschool%']);
                })
                ->distinct()
                ->count('u.id'),
            'College' => DB::table('users as u')
                ->join('user_profile as up', 'u.id', '=', 'up.user_id')
                ->where('u.roles_id', 4)
                ->where('u.status', 1)
                ->whereNotNull('up.educational_att')
                ->where('up.educational_att', '!=', '')
                ->where(function ($query) {
                    $query->whereRaw('LOWER(up.educational_att) LIKE ?', ['%college%']);
                })
                ->distinct()
                ->count('u.id')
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
        $popular_qualifications = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('tq.sy', $w_sy)
            ->where('qe.qe_status', 1)
            ->where('tq.tq_status', 1)
            ->select('q.qual_description', DB::raw('COUNT(DISTINCT qe.user_id) as enrollment_count'))
            ->groupBy('q.id', 'q.qual_description')
            ->orderBy('enrollment_count', 'desc')
            ->limit(5)
            ->get();

        // Get report data for dashboard (current year)
        $reportFromDate = now()->startOfYear()->toDateString();
        $reportToDate = now()->toDateString();

        // Requested Documents Data
        $requestedDocuments = DB::table('requested_documents as rd')
            ->join('users as u', 'rd.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('rd.created_at', [$reportFromDate, $reportToDate])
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

        $requestedDocumentsData = [
            'male' => [
                'released' => $requestedDocuments->where('gender', 'Male')->where('status', 3)->count(),
                'unreleased' => $requestedDocuments->where('gender', 'Male')->where('status', 2)->count(),
                'pending' => $requestedDocuments->where('gender', 'Male')->where('status', 1)->count(),
                'disapproved' => $requestedDocuments->where('gender', 'Male')->where('status', 0)->count(),
                'total' => $requestedDocuments->where('gender', 'Male')->count(),
                'details' => $requestedDocuments->where('gender', 'Male')->values()
            ],
            'female' => [
                'released' => $requestedDocuments->where('gender', 'Female')->where('status', 3)->count(),
                'unreleased' => $requestedDocuments->where('gender', 'Female')->where('status', 2)->count(),
                'pending' => $requestedDocuments->where('gender', 'Female')->where('status', 1)->count(),
                'disapproved' => $requestedDocuments->where('gender', 'Female')->where('status', 0)->count(),
                'total' => $requestedDocuments->where('gender', 'Female')->count(),
                'details' => $requestedDocuments->where('gender', 'Female')->values()
            ],
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate
        ];

        // Classification Data
        $classificationStudents = DB::table('users as u')
            ->join('user_profile as up', 'u.id', '=', 'up.user_id')
            ->join('roles as r', 'u.roles_id', '=', 'r.id')
            ->where('r.name', 'student')
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->whereBetween('u.created_at', [$reportFromDate, $reportToDate])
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

        $allClassifications = DB::table('classifications')->get()->keyBy('id');
        $classifications = $allClassifications->pluck('name')->toArray();

        $classificationData = [
            'male' => [],
            'female' => [],
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate,
            'classifications' => $classifications
        ];

        foreach ($allClassifications as $classificationId => $classification) {
            $classificationName = $classification->name;

            $maleCount = $classificationStudents->where('gender', 'Male')
                ->filter(function($student) use ($classificationId) {
                    $studentClassificationIds = json_decode($student->classifications, true) ?? [];
                    return is_array($studentClassificationIds) && in_array($classificationId, $studentClassificationIds);
                })->count();

            $femaleCount = $classificationStudents->where('gender', 'Female')
                ->filter(function($student) use ($classificationId) {
                    $studentClassificationIds = json_decode($student->classifications, true) ?? [];
                    return is_array($studentClassificationIds) && in_array($classificationId, $studentClassificationIds);
                })->count();

            $classificationData['male'][$classificationName] = $maleCount;
            $classificationData['female'][$classificationName] = $femaleCount;
        }

        $sortedClassifications = collect($classificationData['classifications'])->sortByDesc(function($classificationName) use ($classificationData) {
            $maleCount = $classificationData['male'][$classificationName] ?? 0;
            $femaleCount = $classificationData['female'][$classificationName] ?? 0;
            return $maleCount + $femaleCount;
        })->values()->toArray();
        $classificationData['classifications'] = $sortedClassifications;

        // Assessed Students Data
        $assessedStudents = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$reportFromDate, $reportToDate])
            ->select(
                'u.id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'up.gender',
                'q.qual_description',
                'qea.created_at as assessment_date'
            )
            ->get();

        $assessedStudentsData = [
            'male' => $assessedStudents->where('gender', 'Male')->count(),
            'female' => $assessedStudents->where('gender', 'Female')->count(),
            'total' => $assessedStudents->count(),
            'details' => $assessedStudents->values(),
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate
        ];

        // Enrollee by Qualification Type Data
        $enrolleesByType = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$reportFromDate, $reportToDate])
            ->where('qe.qe_status', 1)
            ->select(
                'tq.category',
                'q.qual_description',
                'up.gender',
                'qe.user_id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name")
            )
            ->get();

        $standardCategories = $this->getStandardCategories();
        $enrolleeQualTypeData = [
            'categories' => [],
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate
        ];

        // Ensure all standard categories are included, even if they have no enrollees
        foreach ($standardCategories as $category) {
            $categoryEnrollees = $enrolleesByType->where('category', $category);
            $enrolleeQualTypeData['categories'][$category] = [
                'male' => $categoryEnrollees->where('gender', 'Male')->unique('user_id')->count(),
                'female' => $categoryEnrollees->where('gender', 'Female')->unique('user_id')->count(),
                'total' => $categoryEnrollees->unique('user_id')->count(),
                'details' => $categoryEnrollees->unique('user_id')->values()
            ];
        }

        // Scholarship Data
        $scholarshipEnrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$reportFromDate, $reportToDate])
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
        $scholarshipTypes = $scholarshipEnrollees->pluck('scholarship')->unique()->filter()->sort()->values()->toArray();
        
        $scholarshipData = [
            'scholarships' => [],
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate
        ];

        // Group by scholarship type and gender
        foreach ($scholarshipTypes as $scholarship) {
            $scholarshipEnrolleesGroup = $scholarshipEnrollees->where('scholarship', $scholarship);
            $scholarshipData['scholarships'][$scholarship] = [
                'male' => $scholarshipEnrolleesGroup->where('gender', 'Male')->unique('user_id')->count(),
                'female' => $scholarshipEnrolleesGroup->where('gender', 'Female')->unique('user_id')->count(),
                'total' => $scholarshipEnrolleesGroup->unique('user_id')->count(),
                'details' => $scholarshipEnrolleesGroup->unique('user_id')->values()
            ];
        }

        // Assessment Status Data
        $allEnrolleesForStatus = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$reportFromDate, $reportToDate])
            ->select(
                'qe.id as enrollee_id',
                'qe.user_id',
                'qe.qe_status',
                'q.qual_description',
                'up.gender',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'qea.id as assessor_record_id'
            )
            ->get();

        // Categorize enrollees by assessment status
        $assessedStatus = collect();
        $ongoingStatus = collect();
        $completedStatus = collect();

        foreach ($allEnrolleesForStatus as $enrollee) {
            // All enrollees in this list already have assessors (from the join)

            // Get qualification ID from trainer_qualifications
            $qualificationId = DB::table('qualification_enrollee as qe')
                ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
                ->where('qe.id', $enrollee->enrollee_id)
                ->value('tq.qualificationID');
            
            $totalCompetencies = DB::table('qualification_competencies')
                ->where('qual_id', $qualificationId)
                ->where('comp_status', 1)
                ->count();

            // Check trainer grades (enrollee_grade table)
            $trainerGradesCount = DB::table('enrollee_grade')
                ->where('qual_enrollee_id', $enrollee->enrollee_id)
                ->whereNotNull('grades')
                ->count();

            // Check assessor grades (qualification_enrollee_assessor_grades table)
            $assessorGradesCount = DB::table('qualification_enrollee_assessor_grades')
                ->where('qual_enrollee_assessor_id', $enrollee->assessor_record_id)
                ->whereNotNull('remarks')
                ->where('remarks', '!=', '')
                ->where('remarks', '!=', 'No Grade')
                ->count();

            // Check if assessor has "Not Yet Competent" remarks
            $hasNotYetCompetent = DB::table('qualification_enrollee_assessor_grades')
                ->where('qual_enrollee_assessor_id', $enrollee->assessor_record_id)
                ->where('remarks', 'Not Yet Competent')
                ->exists();

            // Completed: Both Trainer AND Assessor have all grades
            if ($totalCompetencies > 0 && 
                $trainerGradesCount == $totalCompetencies && 
                $assessorGradesCount == $totalCompetencies) {
                $completedStatus->push($enrollee);
            }
            // Assessed: Assessor has graded but not yet competent
            else if ($assessorGradesCount > 0 && $hasNotYetCompetent) {
                $assessedStatus->push($enrollee);
            }
            // Ongoing: Has assessor assigned but assessment not complete
            else {
                $ongoingStatus->push($enrollee);
            }
        }

        $assessmentStatusData = [
            'assessed' => [
                'male' => $assessedStatus->where('gender', 'Male')->count(),
                'female' => $assessedStatus->where('gender', 'Female')->count(),
                'total' => $assessedStatus->count()
            ],
            'ongoing' => [
                'male' => $ongoingStatus->where('gender', 'Male')->count(),
                'female' => $ongoingStatus->where('gender', 'Female')->count(),
                'total' => $ongoingStatus->count()
            ],
            'completed' => [
                'male' => $completedStatus->where('gender', 'Male')->count(),
                'female' => $completedStatus->where('gender', 'Female')->count(),
                'total' => $completedStatus->count()
            ],
            'from_date' => $reportFromDate,
            'to_date' => $reportToDate
        ];

        return view('admin.dashboard', compact(
            'total_users',
            'recent_registrations',
            'active_trainers',
            'active_qualifications',
            'active_assessments',
            'incoming_assessments',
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
            'civil_status_data',
            'requestedDocumentsData',
            'classificationData',
            'assessedStudentsData',
            'enrolleeQualTypeData',
            'scholarshipData',
            'assessmentStatusData'
        ));
    }

    // Reports Page
    public function reports()
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_semester = optional($selectedSemSy)->w_semester;
        $w_sy = optional($selectedSemSy)->w_sy;

        return view('admin.reports.index', compact('w_semester', 'w_sy'));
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

    // New Report View Methods (Display in Table)
    public function viewRequestedDocuments(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $documents = DB::table('requested_documents as rd')
            ->join('users as u', 'rd.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('rd.created_at', [$fromDate, $toDate])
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

        return view('admin.reports.requested-documents', compact('data'));
    }

    public function viewClassification(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $students = DB::table('users as u')
            ->join('user_profile as up', 'u.id', '=', 'up.user_id')
            ->join('roles as r', 'u.roles_id', '=', 'r.id')
            ->where('r.name', 'student')
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->whereBetween('u.created_at', [$fromDate, $toDate])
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

        return view('admin.reports.classification', compact('data'));
    }

    public function viewAssessedStudents(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $assessed = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$fromDate, $toDate])
            ->select(
                'u.id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'up.gender',
                'q.qual_description',
                'qea.created_at as assessment_date'
            )
            ->get();

        $data = [
            'male' => $assessed->where('gender', 'Male')->count(),
            'female' => $assessed->where('gender', 'Female')->count(),
            'total' => $assessed->count(),
            'details' => $assessed->values(),
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        return view('admin.reports.assessed-students', compact('data'));
    }

    public function viewEnrolleeByQualificationType(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$fromDate, $toDate])
            ->where('qe.qe_status', 1)
            ->select(
                'tq.category',
                'q.qual_description',
                'up.gender',
                'qe.user_id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name")
            )
            ->get();

        $standardCategories = $this->getStandardCategories();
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

        return view('admin.reports.enrollee-qualification-type', compact('data'));
    }

    // New Report Methods (Export)
    public function reportRequestedDocuments(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $documents = DB::table('requested_documents as rd')
            ->join('users as u', 'rd.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('rd.created_at', [$fromDate, $toDate])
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
        // Status: 1=Pending, 2=Approved (unreleased), 3=Claimed (released), 0=Disapproved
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

        if ($format === 'excel') {
            return $this->exportRequestedDocumentsExcel($data);
        } else {
            return $this->exportRequestedDocumentsPDF($data);
        }
    }

    public function reportClassification(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $students = DB::table('users as u')
            ->join('user_profile as up', 'u.id', '=', 'up.user_id')
            ->join('roles as r', 'u.roles_id', '=', 'r.id')
            ->where('r.name', 'student')
            ->where('u.roles_id', 4)
            ->where('u.status', 1)
            ->whereBetween('u.created_at', [$fromDate, $toDate])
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

        if ($format === 'excel') {
            return $this->exportClassificationExcel($data);
        } else {
            return $this->exportClassificationPDF($data);
        }
    }

    public function reportAssessedStudents(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $assessed = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$fromDate, $toDate])
            ->select(
                'u.id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'up.gender',
                'q.qual_description',
                'qea.created_at as assessment_date'
            )
            ->get();

        $data = [
            'male' => $assessed->where('gender', 'Male')->count(),
            'female' => $assessed->where('gender', 'Female')->count(),
            'total' => $assessed->count(),
            'details' => $assessed->values(),
            'from_date' => $fromDate,
            'to_date' => $toDate
        ];

        if ($format === 'excel') {
            return $this->exportAssessedStudentsExcel($data);
        } else {
            return $this->exportAssessedStudentsPDF($data);
        }
    }

    public function reportEnrolleeByQualificationType(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$fromDate, $toDate])
            ->where('qe.qe_status', 1)
            ->select(
                'tq.category',
                'q.qual_description',
                'up.gender',
                'qe.user_id',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name")
            )
            ->get();

        // Group by category and gender - ensure all standard categories are included
        $standardCategories = $this->getStandardCategories();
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

        if ($format === 'excel') {
            return $this->exportEnrolleeByQualificationTypeExcel($data);
        } else {
            return $this->exportEnrolleeByQualificationTypePDF($data);
        }
    }

    // PDF Export Methods for New Reports
    private function exportRequestedDocumentsPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.requested-documents-pdf', compact('data'));
        return $pdf->download('requested_documents_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportClassificationPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.classification-pdf', compact('data'));
        return $pdf->download('classification_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportAssessedStudentsPDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.assessed-students-pdf', compact('data'));
        return $pdf->download('assessed_students_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    private function exportEnrolleeByQualificationTypePDF($data)
    {
        $pdf = Pdf::loadView('admin.reports.enrollee-qualification-type-pdf', compact('data'));
        return $pdf->download('enrollee_qualification_type_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.pdf');
    }

    // Excel Export Methods for New Reports
    private function exportRequestedDocumentsExcel($data)
    {
        return Excel::download(new \App\Exports\RequestedDocumentsExport($data), 'requested_documents_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportClassificationExcel($data)
    {
        return Excel::download(new \App\Exports\ClassificationExport($data), 'classification_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportAssessedStudentsExcel($data)
    {
        return Excel::download(new \App\Exports\AssessedStudentsExport($data), 'assessed_students_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    private function exportEnrolleeByQualificationTypeExcel($data)
    {
        return Excel::download(new \App\Exports\EnrolleeQualificationTypeExport($data), 'enrollee_qualification_type_report_' . $data['from_date'] . '_to_' . $data['to_date'] . '.xlsx');
    }

    public function viewScholarship(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$fromDate, $toDate])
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

        return view('admin.reports.scholarship', compact('data'));
    }

    public function reportScholarship(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $enrollees = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qe.created_at', [$fromDate, $toDate])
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

        if ($format === 'excel') {
            return $this->exportScholarshipExcel($data);
        } else {
            return $this->exportScholarshipPDF($data);
        }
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

    public function viewAssessmentStatus(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        // Get all enrollees with assessors assigned in the date range (matching Assessed Students Report logic)
        $allEnrollees = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$fromDate, $toDate])
            ->select(
                'qe.id as enrollee_id',
                'qe.user_id',
                'qe.qe_status',
                'q.qual_description',
                'up.gender',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'qea.id as assessor_record_id'
            )
            ->get();

        // Categorize enrollees by assessment status
        $assessed = collect();
        $ongoing = collect();
        $completed = collect();

        foreach ($allEnrollees as $enrollee) {
            // All enrollees in this list already have assessors (from the join)

            // Get qualification ID from trainer_qualifications
            $qualificationId = DB::table('qualification_enrollee as qe')
                ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
                ->where('qe.id', $enrollee->enrollee_id)
                ->value('tq.qualificationID');
            
            $totalCompetencies = DB::table('qualification_competencies')
                ->where('qual_id', $qualificationId)
                ->where('comp_status', 1)
                ->count();

            // Check trainer grades (enrollee_grade table)
            $trainerGradesCount = DB::table('enrollee_grade')
                ->where('qual_enrollee_id', $enrollee->enrollee_id)
                ->whereNotNull('grades')
                ->count();

            // Check assessor grades (qualification_enrollee_assessor_grades table)
            $assessorGradesCount = DB::table('qualification_enrollee_assessor_grades')
                ->where('qual_enrollee_assessor_id', $enrollee->assessor_record_id)
                ->whereNotNull('remarks')
                ->where('remarks', '!=', '')
                ->where('remarks', '!=', 'No Grade')
                ->count();

            // Check if assessor has "Not Yet Competent" remarks
            $hasNotYetCompetent = DB::table('qualification_enrollee_assessor_grades')
                ->where('qual_enrollee_assessor_id', $enrollee->assessor_record_id)
                ->where('remarks', 'Not Yet Competent')
                ->exists();

            // Completed: Both Trainer AND Assessor have all grades
            if ($totalCompetencies > 0 && 
                $trainerGradesCount == $totalCompetencies && 
                $assessorGradesCount == $totalCompetencies) {
                $completed->push($enrollee);
            }
            // Assessed: Assessor has graded but not yet competent
            else if ($assessorGradesCount > 0 && $hasNotYetCompetent) {
                $assessed->push($enrollee);
            }
            // Ongoing: Has assessor assigned but assessment not complete
            else {
                $ongoing->push($enrollee);
            }
        }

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

        return view('admin.reports.assessment-status', compact('data'));
    }

    public function reportAssessmentStatus(Request $request, $format = 'pdf')
    {
        $fromDate = $request->input('from_date', now()->startOfYear()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        // Get all enrollees with assessors assigned in the date range (matching Assessed Students Report logic)
        $allEnrollees = DB::table('qualification_enrollee_assessor as qea')
            ->join('qualification_enrollee as qe', 'qea.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->join('users as u', 'qe.user_id', '=', 'u.id')
            ->leftJoin('user_profile as up', 'u.id', '=', 'up.user_id')
            ->whereBetween('qea.created_at', [$fromDate, $toDate])
            ->select(
                'qe.id as enrollee_id',
                'qe.user_id',
                'qe.qe_status',
                'q.qual_description',
                'up.gender',
                DB::raw("CONCAT(u.fname, ' ', COALESCE(u.mname, ''), ' ', u.lname) as student_name"),
                'qea.id as assessor_record_id'
            )
            ->get();

        // Categorize enrollees by assessment status
        $assessed = collect();
        $ongoing = collect();
        $completed = collect();

        foreach ($allEnrollees as $enrollee) {
            // All enrollees in this list already have assessors (from the join)

            // Check if completed (status = 2)
            if ($enrollee->qe_status == 2) {
                $completed->push($enrollee);
                continue;
            }

            // Check if all competencies are assessed
            // Use the assessor_record_id we already have from the query
            if ($enrollee->assessor_record_id) {
                // Get qualification ID from trainer_qualifications
                $qualificationId = DB::table('qualification_enrollee as qe')
                    ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
                    ->where('qe.id', $enrollee->enrollee_id)
                    ->value('tq.qualificationID');
                
                $totalCompetencies = DB::table('qualification_competencies')
                    ->where('qual_id', $qualificationId)
                    ->where('comp_status', 1)
                    ->count();

                $assessedCompetencies = DB::table('qualification_enrollee_assessor_grades')
                    ->where('qual_enrollee_assessor_id', $enrollee->assessor_record_id)
                    ->whereNotNull('remarks')
                    ->where('remarks', '!=', '')
                    ->where('remarks', '!=', 'No Grade')
                    ->count();

                if ($totalCompetencies > 0 && $assessedCompetencies == $totalCompetencies) {
                    $completed->push($enrollee);
                } else if ($assessedCompetencies > 0) {
                    $ongoing->push($enrollee);
                } else {
                    $assessed->push($enrollee);
                }
            } else {
                $assessed->push($enrollee);
            }
        }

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

        if ($format === 'excel') {
            return $this->exportAssessmentStatusExcel($data);
        } else {
            return $this->exportAssessmentStatusPDF($data);
        }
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
