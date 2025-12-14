<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use App\Models\User;
use App\Models\Profile;
use App\Models\Qualification;
use App\Models\WorkingSemSy;
use App\SchoolYearHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AssessmentOfficeController extends Controller
{
    /**
     * Display the assessment office dashboard
     */
    public function index()
    {
        $schoolYear = SchoolYearHelper::getSchoolYear();

        // Get current semester and school year
        $currentSemSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();

        $semester = $currentSemSy ? $currentSemSy->w_semester : 'Not Set';
        $sy = $currentSemSy ? $currentSemSy->w_sy : $schoolYear;

        // Get dashboard statistics
        $stats = $this->getDashboardStats($semester, $sy);

        return view('assessment-office.dashboard', [
            'page_title' => 'Assessment Office Dashboard',
            'sy' => $sy,
            'semester' => $semester,
            'stats' => $stats,
            'user' => Auth::user()
        ]);
    }

    /**
     * Get dashboard statistics
     */
    private function getDashboardStats($semester, $schoolYear)
    {
        // Get total assessments
        $totalAssessments = DB::table('qualification_enrollee')
            ->count();

        // Get pending assessments
        $pendingAssessments = DB::table('qualification_enrollee')
            ->where('qe_status', 1)
            ->count();

        // Get completed assessments
        $completedAssessments = DB::table('qualification_enrollee')
            ->where('qe_status', 2)
            ->count();

        // Active qualifications
        $activeQualifications = Qualification::where('qual_status', 1)->count();

        return [
            'total_assessments' => $totalAssessments,
            'pending_assessments' => $pendingAssessments,
            'completed_assessments' => $completedAssessments,
            'active_qualifications' => $activeQualifications
        ];
    }

    /**
     * Display profile page
     */
    public function profile()
    {
        $user = Auth::user();

        // Get or create profile
        if (!$user->profile) {
            $user->profile = new Profile([
                'user_id' => $user->id,
                'mobile' => null,
                'full_address' => null,
                'photo' => null
            ]);
        }

        return view('assessment-office.profile', [
            'page_title' => 'Profile',
            'user' => $user
        ]);
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'contact_no' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'photo' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();

            // Update user details
            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->mname = $request->mname;
            $user->email = $request->email;
            $user->save();

            // Handle profile update or creation
            if ($user->profile) {
                $user->profile->mobile = $request->contact_no;
                $user->profile->full_address = $request->address;

                // Handle photo if provided
                if ($request->has('photo') && !empty($request->photo)) {
                    $user->profile->photo = $request->photo;
                }

                $user->profile->save();
            } else {
                Profile::create([
                    'user_id' => $user->id,
                    'mobile' => $request->contact_no,
                    'full_address' => $request->address,
                    'photo' => $request->photo
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Profile updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Current password is incorrect!'
            ], 422);
        }

        try {
            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'success' => true,
                'status' => 'success',
                'message' => 'Password updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => 'Failed to update password: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display assessments page (trainer list)
     */
    public function assessments()
    {
        $trainer = User::whereHas('roles', function ($query) {
            $query->where('id', 5); // Trainer role ID
        })->get();

        return view('assessment-office.assessments', [
            'trainer' => $trainer,
            'page_title' => 'Assessments - Trainer List'
        ]);
    }

    /**
     * Get trainer list for datatable
     */
    public function getTrainerList()
    {
        $trainer = User::whereHas('roles', function ($query) {
            $query->where('id', 5); // Trainer role ID
        })->orderBy('id', 'desc')->get();

        return DataTables::of($trainer)->make(true);
    }

    /**
     * View trainer schedules
     */
    public function viewTrainerSchedules($id)
    {
        $selectedSemSy = $this->getSemSyUserlogged2();
        $w_sy = $selectedSemSy ? optional($selectedSemSy)->w_sy : null;

        $query = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $id)
            ->where('trainer_qualifications.tq_type', 1);

        // Only filter by school year if one is selected
        if ($w_sy) {
            $query->where('trainer_qualifications.sy', $w_sy);
        }

        $trainerqualificationschedule = $query->select(
                'qualification.*',
                DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                'trainer_qualifications.*',
                'trainer_qualifications.id as trainqualID'
            )
            ->get();

        return view('assessment-office.trainer-schedules', [
            'trainerqualificationschedule' => $trainerqualificationschedule,
            'page_title' => $this->show_trainer_name($id),
            'trainer_id' => $id
        ]);
    }

    /**
     * Get trainer qualification schedules for datatable
     */
    public function getTrainerQualificationSchedules($id)
    {
        try {
            $selectedSemSy = $this->getSemSyUserlogged2();
            $w_sy = $selectedSemSy ? optional($selectedSemSy)->w_sy : null;

            $query = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type', 1);

            // Only filter by school year if one is selected
            if ($w_sy) {
                $query->where('trainer_qualifications.sy', $w_sy);
            }

            $trainerqualificationschedule = $query->select(
                    'qualification.*',
                    DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                    'trainer_qualifications.*',
                    'trainer_qualifications.id as trainqualID'
                )
                ->orderBy('trainer_qualifications.date_assessment', 'desc')
                ->get();

            return DataTables::of($trainerqualificationschedule)->make(true);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper function to get semester/school year for logged user
     */
    private function getSemSyUserlogged2()
    {
        return DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->first();
    }

    /**
     * Helper function to show trainer name
     */
    private function show_trainer_name($id)
    {
        $trainer = User::find($id);
        if ($trainer) {
            return $trainer->fname . ' ' . $trainer->mname . ' ' . $trainer->lname;
        }
        return 'Trainer';
    }

    /**
     * Get semester and school year
     */
    public function getSemSyUserlogged(Request $request)
    {
        $semSy = DB::table('working_sem_sy')
            ->where('user_id', Auth::id())
            ->get();

        return response()->json($semSy);
    }

    /**
     * Set semester and school year
     */
    public function setSemesterSy(Request $request)
    {
        try {
            $existingSemSy = WorkingSemSy::where('user_id', Auth::id())->first();

            if ($existingSemSy) {
                $existingSemSy->update([
                    'w_semester' => $request->w_semester,
                    'w_sy' => $request->w_sy
                ]);
            } else {
                WorkingSemSy::create([
                    'user_id' => Auth::id(),
                    'w_semester' => $request->w_semester,
                    'w_sy' => $request->w_sy
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Semester and school year updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update semester and school year: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View trainer qualification schedule enrollees
     */
    public function viewTrainerSchedulesEnrollee($id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
            ->where('trainer_qualID', $trainerSchedId)
            ->get();

        return view('assessment-office.trainer-schedules-enrollee', [
            'trainerqualificationscheduleEnrollee' => $trainerqualificationscheduleEnrollee,
            'page_title' => $this->show_qualificationfromschedule_name($trainerSchedId),
            'trainer_qual_id' => $trainerSchedId
        ]);
    }

    /**
     * Get trainer qualification schedule enrollees for datatable
     */
    public function getTrainerQualificationScheduleEnrollees($id)
    {
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
            ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
            ->where('qualification_enrollee.trainer_qualID', $id)
            ->whereRaw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) > 0')
            ->orderBy('qualification_enrollee.id', 'desc')
            ->select(
                'users.*',
                'qualification_enrollee.*',
                'qualification_enrollee.id as enrollID',
                DB::raw("(SELECT a.id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as enroll_assessor_id"),
                DB::raw("(SELECT assessor_id FROM qualification_enrollee_assessor a, users b WHERE a.assessor_id = b.id and a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) as assessor_id"),
                DB::raw("(SELECT CONCAT(b.lname, ', ', COALESCE(b.fname, ''), ' ', COALESCE(b.mname, '')) FROM qualification_enrollee_assessor a JOIN users b ON a.assessor_id = b.id WHERE a.qual_enrollee_id = qualification_enrollee.id LIMIT 1) AS assessor_name"),
                DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
                DB::raw('(SELECT CASE
                                WHEN AVG(grades) > 0 AND AVG(grades) < 4 THEN "Competent"
                                ELSE "Not Yet Competent"
                            END AS remarks FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as remarks'),
                DB::raw('(SELECT CASE WHEN MAX(grades >=5 ) THEN TRUE ELSE FALSE END AS result FROM enrollee_grade WHERE enrollee_grade.qual_enrollee_id = qualification_enrollee.id ) as resultss'),
                DB::raw('CASE
                            WHEN (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) IS NULL OR (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) = 0.00
                            THEN ""
                            WHEN (SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) < 4
                            THEN "Competent"
                            ELSE "Not Competent"
                        END AS remarks_trainor')
            )
            ->get();

        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
    }

    /**
     * Get qualification name from schedule ID
     */
    public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.id', $id)
            ->first();

        return $trainerqualification ? $trainerqualification->qual_code : 'N/A';
    }

    /**
     * Get list of active assessors for dropdown
     */
    public function dropdown_assessor_list(Request $request)
    {
        $data = DB::table('users')
            ->where('roles_id', 6)
            ->where('status', 1)
            ->get();

        return $data;
    }

    /**
     * Get list of qualifications for dropdown
     */
    public function dropdownsubject(Request $request)
    {
        $data = DB::table('qualification')->get();
        return $data;
    }

    /**
     * Assign assessor to enrollee
     */
    public function assignAssessor(Request $request)
    {
        try {
            DB::beginTransaction();

            $validatedEnrollee = $request->validate([
                'assessor_id' => 'required',
                'qual_enrollee_id' => 'required',
                'qual_enrollee_status' => 'required'
            ]);

            $newEnrollee = DB::table('qualification_enrollee_assessor')->insertGetId([
                'assessor_id' => $request->assessor_id,
                'qual_enrollee_id' => $request->qual_enrollee_id,
                'qual_enrollee_status' => $request->qual_enrollee_status,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $result = DB::table('qualification_competencies as a')
                ->join('trainer_qualifications as b', 'a.qual_id', '=', 'b.qualificationID')
                ->join('qualification_enrollee as c', 'b.id', '=', 'c.trainer_qualID')
                ->where('c.id', $request->input('qual_enrollee_id'))
                ->select('a.id as qual_comp_id', 'a.comp_category', 'a.comp_desc')
                ->get();

            if($result->isEmpty()){
                DB::rollback();
                return response()->json(['status' => 'failed', 'message' => 'Qualification has no competencies yet!'], 422);
            }

            $proceed = true;

            foreach ($result as $row) {
                $query = DB::table('qualification_enrollee_assessor_grades')->insert([
                    'qual_comp_id' => $row->qual_comp_id,
                    'qual_enrollee_assessor_id' => $newEnrollee,
                    'remarks' => 'No Grade',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                if(!$query){
                    $proceed = false;
                    break;
                }
            }

            if($result && $proceed == true){
                DB::commit();
                return response()->json(['status' => 'success', 'message' => 'Assessor Successfully Assigned!']);
            }

            DB::rollback();
            return response()->json(['status' => 'failed', 'message' => 'Failed to create grade entries'], 422);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => 'Failed to assign assessor: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Add new trainer qualification schedule
     */
    public function addNewTrainerQualScheduleDetails(Request $request)
    {
        try {
            DB::beginTransaction();

            $validatedTrainerQualSchedule = $request->validate([
                'trainerID' => 'required',
                'qualificationID' => 'required',
                'tq_status' => 'required',
                'tq_type' => 'required',
                'date_started' => 'required|date',
                'date_finished' => 'required|date|after_or_equal:date_started',
                'date_assessment' => 'required|date',
                'area_conducted' => 'required|string',
                'learning_delivery' => 'required|string',
                'category' => 'required|string',
                'sy' => 'required'
            ],
            [
                'date_started.required' => 'The date started is required.',
                'date_finished.required' => 'The date finished is required.',
                'date_assessment.required' => 'The date assessment is required.',
                'date_finished.after_or_equal' => 'The date finished must be equal to or later than the date started.',
                'area_conducted.required' => 'The area conducted is required.',
                'area_conducted.string' => 'The area conducted must be a string.',
                'sy.required' => 'The school year is required.',
            ]);

            $trainerQualSchedule = DB::table('trainer_qualifications')->insert([
                'trainerID' => $request->trainerID,
                'qualificationID' => $request->qualificationID,
                'tq_status' => $request->tq_status,
                'tq_type' => $request->tq_type,
                'date_started' => $request->date_started,
                'date_finished' => $request->date_finished,
                'date_assessment' => $request->date_assessment,
                'area_conducted' => $request->area_conducted,
                'learning_delivery' => $request->learning_delivery,
                'category' => $request->category,
                'sy' => $request->sy,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            if($trainerQualSchedule){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Trainer Qualification Schedule Successfully Added!'], 200);
            }

            DB::rollback();
            return response()->json(['status'=> 'failed', 'message' => 'Failed to add qualification schedule'], 422);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }
    }
}
