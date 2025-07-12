<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RequestedDocument;
use App\Models\Classification;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Auth;
use App\SchoolYearHelper;
class StudentController extends Controller
{
    public function index() {
        $studentId = Auth::id();
        $selectedSemSy = DB::table('working_sem_sy')->where('user_id', $studentId)->first();
        $schoolYear = $selectedSemSy ? $selectedSemSy->w_sy : SchoolYearHelper::getSchoolYear();
        $semester = $selectedSemSy ? $selectedSemSy->w_semester : null;

        // Calculate student statistics
        $stats = $this->calculateStudentStats($studentId, $schoolYear);

        // Get enrolled qualifications
        $enrolledQualifications = $this->getEnrolledQualifications($studentId, $schoolYear);

        // Get recent grades
        $recentGrades = $this->getRecentGrades($studentId, $schoolYear);

        // Get upcoming assessments
        $upcomingAssessments = $this->getUpcomingAssessments($studentId, $schoolYear);

        // Get academic progress
        $academicProgress = $this->getAcademicProgress($studentId, $schoolYear);

        return view('student.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'semester' => $semester,
            'user' => $studentId,
            'stats' => $stats,
            'enrolledQualifications' => $enrolledQualifications,
            'recentGrades' => $recentGrades,
            'upcomingAssessments' => $upcomingAssessments,
            'academicProgress' => $academicProgress
        ]);
    }

    private function calculateStudentStats($studentId, $schoolYear)
    {
        // Total enrolled qualifications
        $totalEnrolled = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->count();

        // Completed qualifications
        $completedQualifications = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->where('tq.tq_status', 0) // Completed
            ->count();

        // Average grade
        $avgGrade = DB::table('enrollee_grade as eg')
            ->join('qualification_enrollee as qe', 'eg.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->avg('eg.grades') ?? 0;

        // Competent qualifications (grade < 4.0)
        $competentQualifications = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->whereRaw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) < 4.0 AND (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) > 0')
            ->count();

        // Pass rate
        $passRate = $totalEnrolled > 0 ? ($competentQualifications / $totalEnrolled) * 100 : 0;

        return [
            'totalEnrolled' => $totalEnrolled,
            'completedQualifications' => $completedQualifications,
            'avgGrade' => round($avgGrade, 2),
            'competentQualifications' => $competentQualifications,
            'passRate' => round($passRate, 1)
        ];
    }

    private function getEnrolledQualifications($studentId, $schoolYear)
    {
        return DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->select(
                'q.qual_code',
                'q.qual_description',
                'tq.date_started',
                'tq.date_assessment',
                'tq.tq_status',
                'qe.id as enrollment_id',
                DB::raw('(SELECT ROUND(AVG(grades), 2) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) as average_grade'),
                DB::raw('(SELECT COUNT(*) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) as total_grades')
            )
            ->orderBy('tq.date_assessment', 'desc')
            ->take(5)
            ->get();
    }

    private function getRecentGrades($studentId, $schoolYear)
    {
        return DB::table('enrollee_grade as eg')
            ->join('qualification_enrollee as qe', 'eg.qual_enrollee_id', '=', 'qe.id')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification_competencies as qc', 'eg.qual_comp_id', '=', 'qc.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->select(
                'eg.grades',
                'eg.updated_at',
                'qc.comp_desc',
                'q.qual_code',
                'q.qual_description'
            )
            ->orderBy('eg.updated_at', 'desc')
            ->take(10)
            ->get();
    }

    private function getUpcomingAssessments($studentId, $schoolYear)
    {
        return DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->where('tq.tq_status', 1) // Active
            ->where('tq.date_assessment', '>=', now())
            ->select(
                'q.qual_code',
                'q.qual_description',
                'tq.date_assessment',
                'tq.date_started',
                'tq.date_finished'
            )
            ->orderBy('tq.date_assessment', 'asc')
            ->take(5)
            ->get();
    }

    private function getAcademicProgress($studentId, $schoolYear)
    {
        // Get progress by qualification
        $progress = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', $studentId)
            ->where('tq.sy', $schoolYear)
            ->select(
                'q.qual_code',
                'q.qual_description',
                DB::raw('(SELECT ROUND(AVG(grades), 2) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) as average_grade'),
                DB::raw('(SELECT COUNT(*) FROM enrollee_grade WHERE qual_enrollee_id = qe.id) as completed_competencies'),
                DB::raw('(SELECT COUNT(*) FROM qualification_competencies WHERE qualificationID = q.id) as total_competencies')
            )
            ->get()
            ->map(function ($item) {
                $item->progress_percentage = $item->total_competencies > 0
                    ? round(($item->completed_competencies / $item->total_competencies) * 100, 1)
                    : 0;
                return $item;
            });

        return $progress;
    }

    public function profile() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        $studentId = Auth::id();
        $student = User::with('profile')->find($studentId);

        // If student doesn't have a profile, create a basic one
        if (!$student->profile) {
            $student->profile = new \App\Models\Profile([
                'user_id' => $studentId,
                'mobile' => null,
                'full_address' => null,
                'photo' => null
            ]);
        }

        return view('student.profile', [
            'page_title' => 'My Profile',
            'sy' => $schoolYear,
            'user' => Auth::id(),
            'student' => $student
        ]);
    }

    public function requested_docs() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('student.requested-docs', [
            'page_title' => 'Requested Documents',
            'sy' => $schoolYear,
            'user' => Auth::id()
        ]);
    }
    public function transcript() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('student.transcript', [
            'page_title' => 'Transcript of Records',
            'sy' => $schoolYear,
            'user' => Auth::id()
        ]);
    }

    public function datatable_studentenrolledsubjects_list($id)
    {
        try {
            $trainerqualificationschedule = DB::table('advising as a')
                ->join('advising_enrolled_subjects as b', 'b.advisingID', '=', 'a.id')
                ->join('curriculum_subject_offering as c', 'c.id', '=', 'b.subjectOfferingID')
                ->join('subjects as d', 'd.id', '=', 'c.subjectID')
                ->join('users as e', 'e.id', '=', 'c.trainerID')
                ->where('a.user_id', $id)
                ->where('b.status',1)
                ->select(
                    'a.*','b.*','c.*','d.*',
                    DB::raw('CONCAT(e.fname, " ", e.mname, " ", e.lname) as fullname'),
                    DB::raw('(SELECT y.name
                            FROM diploma_curriculum x
                            JOIN diploma y ON x.diplomaID = y.id
                            WHERE x.id = c.diplomaCurriculumID
                            LIMIT 1) as DipName')
                    )
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return DataTables::of($trainerqualificationschedule)->make(true);
    }
    public function datatable_list($status = null)
    {
         $users = User::with('profile')
            ->whereHas('roles', function ($query) {
                $query->where('id', 4);
            });

        if ($status !== null) {
            $users->where('status', $status);
        }

        $users = $users->get()->map(function ($user) {
            $user->roles = Auth::user()->roles->name; // Add custom field
            return $user;
        });

        return DataTables::of($users)->make(true);


    }
    public function enrolled()
    {
        $currentUserId = Auth::id();
        $selectedSemSy = DB::table('working_sem_sy')->where('user_id', $currentUserId)->first();
        $schoolYear = $selectedSemSy ? $selectedSemSy->w_sy : SchoolYearHelper::getSchoolYear();
        $result = DB::table('qualification_enrollee as qe')
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', '=', $currentUserId)
            ->where('tq.sy', $schoolYear)
            ->select(
                'q.qual_description',
                'tq.date_started',
                'tq.date_finished',
                'qe.id',
                'tq.sy',

                // Compute average trainor grade
                DB::raw('(SELECT ROUND(AVG(y.grades), 2) FROM enrollee_grade y WHERE y.qual_enrollee_id = qe.id) AS average'),

                // Compute average assessor grade
                DB::raw('(SELECT ROUND(AVG(a.grades), 2)
                        FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                        ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qe.id) AS average_ass'),

                // Remarks: Blank if average is 0.00, otherwise Competent or Not Yet Competent
                DB::raw('(SELECT
                            CASE
                                WHEN (SELECT AVG(y.grades) FROM enrollee_grade y WHERE y.qual_enrollee_id = qe.id) = 0.00
                                THEN ""
                                WHEN (SELECT AVG(y.grades) FROM enrollee_grade y WHERE y.qual_enrollee_id = qe.id) >= 4.0
                                THEN "Not Yet Competent"
                                ELSE "Competent"
                            END
                        FROM enrollee_grade y
                        WHERE y.qual_enrollee_id = qe.id
                        LIMIT 1) AS remarks'),

                // Remarks2: Blank if average_ass is 0.00, otherwise Competent or Not Yet Competent
                DB::raw('(SELECT
                            CASE
                                WHEN (SELECT AVG(a.grades)
                                    FROM qualification_enrollee_assessor_grades a
                                    JOIN qualification_enrollee_assessor b
                                    ON a.qual_enrollee_assessor_id = b.id
                                    WHERE b.qual_enrollee_id = qe.id) = 0.00
                                THEN ""
                                WHEN (SELECT AVG(a.grades)
                                    FROM qualification_enrollee_assessor_grades a
                                    JOIN qualification_enrollee_assessor b
                                    ON a.qual_enrollee_assessor_id = b.id
                                    WHERE b.qual_enrollee_id = qe.id) >= 4.0
                                THEN "Not Yet Competent"
                                ELSE "Competent"
                            END
                        FROM qualification_enrollee_assessor_grades a
                        JOIN qualification_enrollee_assessor b
                        ON a.qual_enrollee_assessor_id = b.id
                        WHERE b.qual_enrollee_id = qe.id
                        LIMIT 1) AS remarks2')
            )
            ->get();
        return DataTables::of($result)->make(true);
    }

    public function list($status = null)
    {
        if($status == null) {
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4);
            })->get();
        }else {
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4);
            })
            ->where('status', $status)
            ->get();
        }

        if($users->count() > 0) {
            return response()->json([
                'status' => 'success',
                'count' => $users->count(),
                'data' =>  $users,
                'type' => $status
            ],200);
        }else {
            return response()->json([
                'status' => 'failed',
                'data' =>  'No records found'
            ],404);
        }

    }
    public function viewgrades_list($id)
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

    public function request_document(Request $request) {
        try {
            $validateRequest = $request->validate([
                'doc_type' => 'required|string',
                'purpose' => 'required|string',

            ]);
            $currentUserId = Auth::id();
            $validateRequest['status'] = 1;
            $validateRequest['date_claim'] = "0000-00-00";
            $validateRequest['user_id'] = $currentUserId;

            $request = RequestedDocument::create($validateRequest);
            if($request){
                return response()->json(['status'=> 'success', 'message' => 'Successfully Requested Document!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }
    }
    public function datatable_requested_docs_list($id)
    {
        $qualificationcompetencies = DB::table('requested_documents')
                ->where('user_id', $id)
                ->where('status', '!=' , "4")
                ->get();
        return DataTables::of($qualificationcompetencies)->make(true);
    }
    public function saveChangesRequestedDocumentsDetails(Request $request){
        $subject = RequestedDocument::find($request->input('id'));
        if(!$subject){
            return response()->json([
                'status' => 'failed',
                'message' => 'Request not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();

                $validatedSubject = $request->validate([
                    'doc_type' => 'required|string',
                    'purpose' => 'required|string'
                ]);

                $subject_update = $subject->update($validatedSubject);

                if($subject_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Request Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);

                DB::rollback();
            }
        }
    }

    public function updateProfile(Request $request) {
        try {
            $studentId = Auth::id();

            $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $studentId,
                'contact_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'photo' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Update user basic information (only columns that exist in users table)
            DB::table('users')
                ->where('id', $studentId)
                ->update([
                    'fname' => $request->fname,
                    'mname' => $request->mname,
                    'lname' => $request->lname,
                    'email' => $request->email,
                    'updated_at' => now()
                ]);

            // Handle profile creation/update for contact, address, and photo
            $user = User::find($studentId);
            $profile = $user->profile;

            if (!$profile) {
                // Create new profile if it doesn't exist
                $profile = new \App\Models\Profile([
                    'user_id' => $studentId,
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

    public function updatePassword(Request $request) {
        try {
            $request->validate([
                'current_password' => 'required|current_password',
                'password' => 'required|min:8|confirmed',
            ]);

            $user = Auth::user();
            $user->password = bcrypt($request->input('password'));
            $user->save();

            return response()->json(['status' => 'success', 'message' => 'Password updated successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'failed', 'message' => $e->getMessage()], 422);
        }
    }

    public function datatable_enrolled_subjects(Request $request)
    {
        $user_id = Auth::id();

        $query = DB::table('advising_enrolled_subjects as aes')
            ->join('subjects as s', 'aes.subject_id', '=', 's.id')
            ->join('advising as a', 'aes.advising_id', '=', 'a.id')
            ->where('a.user_id', $user_id)
            ->select(
                's.id',
                's.subj_code',
                's.subj_description',
                's.units',
                'a.semester',
                'a.school_year',
                'aes.status',
                'aes.grade'
            );

        return DataTables::of($query)
            ->addColumn('status_label', function($row) {
                if ($row->status == 1) {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Enrolled</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-danger label-inline">Dropped</span>';
                }
            })
            ->addColumn('grade_label', function($row) {
                if ($row->grade) {
                    if ($row->grade < 4.0) {
                        return '<span class="label label-lg font-weight-bold label-light-success label-inline">' . $row->grade . '</span>';
                    } else {
                        return '<span class="label label-lg font-weight-bold label-light-danger label-inline">' . $row->grade . '</span>';
                    }
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-warning label-inline">No Grade</span>';
                }
            })
            ->rawColumns(['status_label', 'grade_label'])
            ->make(true);
    }

    public function getSemSyUserlogged(){
        $currentUser = auth()->user()->id;
        $quer2 = DB::table('working_sem_sy as a')
                    ->where('a.user_id', $currentUser)
                    ->get();
        return $quer2;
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
}
