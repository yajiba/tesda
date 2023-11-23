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
            'sy' => $schoolYear
        ]);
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
        ->join('trainer_qualifications as tq', 'qe.trainer_qualID', '=', 'tq.id')
        ->join('qualification as q', 'tq.qualificationID', '=', 'q.id')
        ->where('qe.user_id', '=',$currentUserId)
        ->where('tq.sy', '=',$schoolYear)
        ->select('q.qual_description', 'tq.date_started', 'tq.date_finished', 'qe.id')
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
            $validateRequest['user_id'] = $currentUserId;
            $request = RequestedDocument::create($validateRequest);
            if($request){
                return response()->json(['status'=> 'success', 'message' => 'Successfully Requested Document!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
        }
    }
}
