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
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('student.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'user' => Auth::id()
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
                ->join('trainer as e', 'e.id', '=', 'c.trainerID')
                ->where('a.user_id', $id)
                ->where('b.status',1)
                ->select(
                    'a.*','b.*','c.*','d.*',
                    DB::raw('CONCAT(e.t_fname, " ", e.t_mname, " ", e.t_lname) as fullname'),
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
        if($status == null) {
            $users = User::with('profile')  // Eager load user_profile data
                ->whereHas('roles', function ($query) {
                    $query->where('id', 4);
                })
                ->get();
        } else {
            $users = User::with('profile')  // Eager load user_profile data
                ->whereHas('roles', function ($query) {
                    $query->where('id', 4);
                })
                ->where('status', $status)
                ->get();
        }

        return DataTables::of($users)->make(true);

    }
    public function enrolled()
    {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        $currentUserId = Auth::id();
        $result = DB::table('qualification_enrollee as qe')
<<<<<<< HEAD
        ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
        ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
        ->where('qe.user_id', '=',$currentUserId)
        ->select(
            'q.qual_description',
            'tq.date_started',
            'tq.date_finished',
            'qe.id',
            'tq.sy',
             DB::raw('(SELECT CASE WHEN MAX(a.grades >=4 OR a.grades <=0 ) THEN "Not Yet Competent" ELSE "Competent" END AS result FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qe.id ) as remarks'),
             DB::raw('(SELECT CASE WHEN AVG(x.grades) > 0 AND AVG(x.grades) < 4 THEN "Competent" ELSE "Not Yet Competent"  END AS remarks1 FROM enrollee_grade x WHERE x.qual_enrollee_id = qe.id) as remarks2'),
             DB::raw('(SELECT AVG(y.grades) FROM enrollee_grade y WHERE y.qual_enrollee_id = qe.id) as average'),
             DB::raw('(SELECT AVG(a.grades) FROM qualification_enrollee_assessor_grades a, qualification_enrollee_assessor b WHERE a.qual_enrollee_assessor_id = b.id and b.qual_enrollee_id = qe.id) as average_ass'),
             )
        ->get();
        return DataTables::of($result)->make(true);

=======
            ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
            ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
            ->where('qe.user_id', '=', $currentUserId)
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
>>>>>>> neil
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
<<<<<<< HEAD


    }
=======
        
    } 
>>>>>>> neil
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
}
