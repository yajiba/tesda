<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\Mailer;
use App\Models\Classification;
use App\Models\Document;
use App\Rules\CheckAge;
use Illuminate\Support\Facades\Mail;
class AdminController extends Controller
{
    public function view()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('id', 4); 
        })->get();
        $classifications = Classification::all();
        $documents = Document::all();
        return view('student.list', [
            'students' => $users,
            'classifications' => $classifications,
            'documents' => $documents,
            'page_title' => 'Students'
        ]);
        
    }
    public function show_student_update($id)
    {
        $student = User::find($id);
        return view('student.update', [
            'student' =>  $student,
            'page_title' => $student->fname." ".$student->lname
        ]);
        
    }
    public function checkUserExistence($fname, $lname,$mname,$id =null)
    {
       if($id == null) {
        $user = User::where('fname', $fname)
        ->where('lname', $lname)
        ->where('mname', $mname)
        ->first();
       }else{
        $user = User::where('fname', $fname)
        ->where('lname', $lname)
        ->where('mname', $mname)
        ->where('id', '!=',$id)
        ->first();
       }
       

        return $user !== null;
    }

    public function if_exist($table,$field,$data,$id=null){
        $found = false;
        if($id == null) {
            $quer = DB::table($table)
            ->where($field, $data);
        }else{
            $quer = DB::table($table)
            ->where($field, $data)
            ->where('id', '!=',$id);
        }
       

        if($quer->count()){ $found = true; }
        return $found;
    }
    public function addNewStudentDetails(Request $request){
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'));
        $uli_exist = $this->if_exist('users','uli',$request->input('uli'));
        $email_exist = $this->if_exist('users','email',$request->input('email'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else if($uli_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'ULI already existed'
            ],422);
        }else if($email_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Email already existed'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedUser = $request->validate([
                    'uli' => 'required|string',
                    'fname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'mname' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'lname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'ext' => 'nullable|string|max:255',
                    'roles_id' => 'required|numeric',
                    'status' => 'required|numeric',
                    'email' => 'required|email|unique:users,email',
                ]);
                $validatedUser['password'] = Hash::make(Hash::make($request->input('lname')));
                $user = User::create($validatedUser);
               
              
                $validatedProfile = $request->validate([
                    'mobile' => 'required|numeric|min:10',
                    'tel'=> 'nullable|string',
                    'gender'=> 'required|string',
                    'civil_status'=> 'required|string',
                    'nationality'=> 'required|string',
                    'photo'=> 'nullable|string',
                    'birthdate'=> 'required|string',
                    'birth_region'=> 'required|string',
                    'birth_province'=> 'required|string',
                    'birth_city'=> 'required|string',
                    'birth_postal'=> 'required|string',
                    'street'=> 'required|string',
                    'barangay'=> 'required|string',
                    'region'=> 'required|string',
                    'province'=> 'required|string',
                    'city'=> 'required|string',
                    'postal'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                 
                ]);
                $validatedProfile['user_id'] = $user->id;
                
                
                $profile = Profile::create($validatedProfile);
                if($user && $profile){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Successfully Added Student!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
               
            }
        }
    }
   
    public function sendEmail($email,$data){
       if(Mail::to($email)->queue(new Mailer($data))){
            return true;
       }
    }

    public function editStudentDetails(Request $request){
        $user = User::find($request->input('id'));
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'),$request->input('id'));
        $uli_exist = $this->if_exist('users','uli',$request->input('uli'),$request->input('id'));
        $email_exist = $this->if_exist('users','email',$request->input('email'),$request->input('id'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else if($uli_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'ULI already existed'
            ],422);
        }else if($email_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Email already existed'
            ],422);
        }else if(!$user){
            return response()->json([
                'status' => 'failed',
                'message' => 'User not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedUser = $request->validate([
                    'uli' => 'required|string',
                    'fname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'mname' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'lname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'ext' => 'nullable|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $user->id,
                ]);
                $user_update = $user->update($validatedUser);
               
              
                $validatedProfile = $request->validate([
                    'mobile' => 'required|numeric|min:10',
                    'tel'=> 'nullable|string',
                    'gender'=> 'required|string',
                    'civil_status'=> 'required|string',
                    'nationality'=> 'required|string',
                    'photo'=> 'nullable|string',
                    'birthdate'=> 'required|string',
                    'birth_region'=> 'required|string',
                    'birth_province'=> 'required|string',
                    'birth_city'=> 'required|string',
                    'birth_postal'=> 'required|string',
                    'street'=> 'required|string',
                    'barangay'=> 'required|string',
                    'region'=> 'required|string',
                    'province'=> 'required|string',
                    'city'=> 'required|string',
                    'postal'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                 
                ]);
                
                $profile =  $user->profile;
                
                $profile->update($validatedProfile);

                if($user_update && $profile){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Successfully Updated Student!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
               
            }
        }
    }

    public function updateStatus(Request $request,$id,$status){
        $s = 1;
        if ($status == 1) {
            $s = 0;
        }
    
        $user = $request->user()->find($id);
        if (!$user) {
            return response()->json(['status'=> 'failed', 'message' => 'User not found '.$id], 404);
        }
    
        $user->status = $s;
        if ($user->save()) {
            return response()->json(['status'=> 'success', 'message' => 'Status updated successfully'], 200);
        } else {
            return response()->json(['status'=> 'failed','message' => 'Failed to update status'], 500);
        }

       
    }

   
}
