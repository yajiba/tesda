<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Diploma;
use App\Models\Subjects;
use App\Models\Profile;
use App\Models\Qualification;
use App\Models\Trainer;
use App\Models\TrainerQualification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\Mailer;
use App\Models\Classification;
use App\Models\Document;
use App\Rules\CheckAge;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\DataTables;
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
    public function view_diploma()
    {
        $diploma = DB::table('diploma')->get();

        return view('admin.diploma_list', [
            'diploma' =>  $diploma,
            'page_title' => 'Diploma'
        ]);
        
    }
    public function view_subjects()
    {
        $subject = DB::table('subjects')->get();

        return view('admin.subject_list', [
            'subject' =>  $subject,
            'page_title' => 'Subject'
        ]);
    }
    public function view_qualification()
    {
        
        $qualifications = DB::table('qualification')->get();

        $page_title = 'Qualifications';

        return view('admin.qualification_list', [
            'qualification' =>  $qualifications,
            'page_title' =>  $page_title
        ]);  
    }
    public function view_qualification_competencies()
    {
        $qualifications = DB::table('qualification_competencies')->get();

        $page_title = 'Qualifications Competencies';

        return view('admin.qualification_competencies_list', [
            'qualification' =>  $qualifications,
            'page_title' =>  $page_title
        ]);  
    }
    public function show_trainer_name($id)
    {
        $trainer = Trainer::find($id);
        return $trainer->t_fname." ".$trainer->t_lname;         
    }
    public function view_trainerProfile(Request $request, $id)
    {
        $trainerId = $id;
        $trainerqualification = DB::table('trainer_qualifications')
        ->where('id', $trainerId)
        ->where('tq_type',2)
        ->get();

        return view('admin.trainerqualification_list', [
            'trainerqualification' =>  $trainerqualification,
            'page_title' => $this->show_trainer_name($trainerId)
        ]);  
    }
    public function dropdownsubject(Request $request){ 
        $htmldata = $request->all();

        $data = DB::table('qualification')->get(); 
        return $data; 
    }
    public function view_trainerSchedules(Request $request, $id)
    {
        $trainerId = $id;
        $trainerqualificationschedule = DB::table('trainer_qualifications')
        ->where('id', $trainerId)
        ->where('tq_type',1)
        ->get();

        return view('admin.trainerqualificationschedule_list', [
            'trainerqualificationschedule' =>  $trainerqualificationschedule,
            'page_title' => $this->show_trainer_name($trainerId)
        ]);  
    }
    public function view_trainerSchedules_enrollee(Request $request, $id)
    {
        $trainerSchedId = $id;
        $trainerqualificationscheduleEnrollee = DB::table('qualification_enrollee')
        ->where('trainer_qualID', $trainerSchedId)
        ->get();

        return view('admin.trainerqualificationscheduleenrollee_list', [
            'trainerqualificationscheduleEnrollee' =>  $trainerqualificationscheduleEnrollee,
            'page_title' =>  $this->show_qualificationfromschedule_name($trainerSchedId),
        ]);  
    }
    public function show_qualificationfromschedule_name($id)
    {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.id', $id)
        ->first();

        return $trainerqualification->qual_code;         
    }
    public function view_trainer() 
    {
        $trainer = DB::table('trainer')->get();

        return view('admin.trainer_list', [
            'trainer' =>  $trainer,
            'page_title' => 'Trainer'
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
    public function datatable_diploma_list($status = null)
    {   
        $diploma = DB::table('diploma')->orderBy('id', 'desc')->get();
        return DataTables::of($diploma)->make(true);
        
    }
    public function datatable_subject_list($status = null)
    {   
        $subject = DB::table('subjects')->orderBy('id', 'desc')->get();
        return DataTables::of($subject)->make(true);
        
    }
    public function datatable_qualification_list($status = null)
    {   
        $qualification = DB::table('qualification')->orderBy('id', 'desc')->get();
        return DataTables::of($qualification)->make(true);
        
    }
    public function datatable_qualification_competencies_list($id)
    {   
        $qualificationcompetencies = DB::table('qualification_competencies')
                ->where('qual_id', $id)
                ->get();
        return DataTables::of($qualificationcompetencies)->make(true);
    }
    public function datatable_schedule_list($status = null)
    {   
        $qualification = DB::table('qualification')->orderBy('id', 'desc')->get();
        return DataTables::of($qualification)->make(true);
    }
    public function datatable_trainer_list($status = null)
    {   
        $trainer = DB::table('trainer')->orderBy('id', 'desc')->get();
        return DataTables::of($trainer)->make(true);
        
    }
    public function datatable_trainerqualification_list($id)
    {   
 
        $trainerqualification = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type',2)
                ->orderBy('trainer_qualifications.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerqualification)->make(true);
        
    }
    public function datatable_trainerqualificationschedule_list($id)
    {   
        $trainerqualificationschedule = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type',1)
                ->orderBy('trainer_qualifications.id', 'desc')
                ->select(
                    'qualification.*',
                    'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerqualificationschedule)->make(true);
    }
    public function datatable_trainerqualificationscheduleenrollee_list($id)
    {   
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                    'qualification_enrollee.id as enrollID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        return DataTables::of($trainerqualificationscheduleenrollee)->make(true);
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

    public function addNewDiplomaDetails(Request $request){
        
        $diploma_exist = $this->if_exist('diploma','name',$request->input('dipname'));

        if($diploma_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma already existed'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedDiploma = $request->validate([
                    'description' => 'required|string',
                    'name' => 'required|string',
                    'status' => 'required|numeric',
                ]);
                $diploma = Diploma::create($validatedDiploma);
 
                if($diploma){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewSubjectDetails(Request $request){
        
        $subject_exist = $this->if_exist('subjects','subj_code',$request->input('subj_code'));

        if($subject_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject Code already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedSubject = $request->validate([
                    'subj_code' => 'required|string',
                    'subj_description' => 'required|string',
                    'units' => 'required|numeric',
                ]);
                $subject = Subjects::create($validatedSubject);
 
                if($subject){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewQualificationDetails(Request $request){
        
        $qualification_exist = $this->if_exist('qualification','qual_description',$request->input('qual_description'));

        if($qualification_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedQualification = $request->validate([
                    'qual_description' => 'required|string',
                    'qual_code' => 'required|string',
                    'nc_type' => 'required|string',
                ]);
                $qualification = Qualification::create($validatedQualification);
 
                if($qualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerDetails(Request $request){
        
        $trainer_exist = $this->if_exist('trainer','t_fname',$request->input('fname'));

        if($trainer_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedTrainer = $request->validate([
                    't_fname' => 'required|string',
                    't_mname' => 'required|string',
                    't_lname' => 'required|string',
                    't_password' => 'required|string',
                    't_email' => 'required|email|unique:users,email',
                ]);
                $trainer = Trainer::create($validatedTrainer);
 
                if($trainer){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerQualificationDetails(Request $request){
        
        //$trainer_exist = $this->if_exist('trainer','t_fname',$request->input('fname'));
        $quer = DB::table('trainer_qualifications')
            ->where('trainerID', $request->input('trainerID'))
            ->where('qualificationID', $request->input('qualificationID'))
            ->where('tq_type', $request->input('tq_type'))
            ->where('tq_status', 1)
            ->get();

        if( $quer->count() > 0 ){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer Qualification already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedTrainerQualification = $request->validate([
                    'trainerID' => 'required',
                    'qualificationID' => 'required',
                    'tq_status' => 'required',
                    'tq_type' => 'required',
                    'date_started' => 'required',
                    'date_finished' => 'required',
                    'area_conducted' => 'required|string',
                    'learning_delivery' => 'required|string',
                ]);
                $trainerQualification = TrainerQualification::create($validatedTrainerQualification);
 
                if($trainerQualification){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Qualification Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerQualScheduleDetails(Request $request){
        
       
            try {
                DB::beginTransaction();
                $validatedTrainerQualSchedule = $request->validate([
                    'trainerID' => 'required',
                    'qualificationID' => 'required',
                    'tq_status' => 'required',
                    'tq_type' => 'required',
                    'date_started' => 'required',
                    'date_finished' => 'required',
                    'area_conducted' => 'required|string',
                    'learning_delivery' => 'required|string',
                ]);
                $trainerQualSchedule = TrainerQualification::create($validatedTrainerQualSchedule);
 
                if($trainerQualSchedule){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Qualification Schedule Successfully Added!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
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

    public function saveChangesDiplomaDetails(Request $request){
        $diploma = Diploma::find($request->input('id'));
        //$user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'),$request->input('id'));

        /*if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma already exist!'
            ],422);
        }else */ if(!$diploma){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedDiploma = $request->validate([
                    'name' => 'required|string',
                    'description' => 'required|string',
                ]);
                $diploma_update = $diploma->update($validatedDiploma);
               
                if($diploma_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Diploma Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
               
            }
        }
    }
    public function activateDeactivateTrainerQual(Request $request){
       
        $trainerqual = TrainerQualification::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedTrainerQual = $request->validate([
                'id' => 'required',
                'tq_status' => 'required',
            ]);
            $trainerqual_update = $trainerqual->update($validatedTrainerQual);
            
            if($trainerqual_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Qualification Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }

    public function saveChangesSubjectDetails(Request $request){
        $subject = Subjects::find($request->input('subj_id'));
        //$user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'),$request->input('id'));

        /*if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma already exist!'
            ],422);
        }else */ if(!$subject){
            return response()->json([
                'status' => 'failed',
                'message' => 'Subject not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedSubject = $request->validate([
                    'subj_code' => 'required|string',
                    'subj_description' => 'required|string',
                    'units' => 'required|numeric|max:10',
                ]);
                $subject_update = $subject->update($validatedSubject);
               
                if($subject_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Subject Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
            }
        }
    }

    public function saveChangesQualificationDetails(Request $request){
        $qualification = Qualification::find($request->input('qual_id'));
        //$user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'),$request->input('id'));

        /*if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'Diploma already exist!'
            ],422);
        }else */ if(!$qualification){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedQualification = $request->validate([
                    'qual_description' => 'required|string',
                    'qual_code' => 'required|string',
                    'nc_type' => 'required|string',
                ]);
                $validatedQualification['updated_at'] = now();
                $qualification_update = $qualification->update($validatedQualification);
               
                if($qualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
            }
        }
    }
    public function saveChangesTrainerDetails(Request $request){
        $trainer = Trainer::find($request->input('trainerid'));
        if(!$trainer){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedTrainer = $request->validate([
                    't_fname' => 'required|string',
                    't_mname' => 'required|string',
                    't_lname' => 'required|string',
                    't_email' => 'required|email|unique:users,email',
                ]);
                $trainer_update = $trainer->update($validatedTrainer);
               
                if($trainer_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Trainer Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
            }
        }
    }

    public function saveChangesTrainerQualificationDetails(Request $request){
        $trainerqualification = TrainerQualification::find($request->input('trainerqualid'));
      
        if(!$trainerqualification){
            return response()->json([
                'status' => 'failed',
                'message' => 'Trainer Qualification not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedTrainerQualification = $request->validate([
                    'qualificationID' => 'required',
                    'date_started' => 'required',
                    'date_finished' => 'required',
                    'area_conducted' => 'required',
                    'learning_delivery' => 'required',
                ]);
                $trainerqualification_update = $trainerqualification->update($validatedTrainerQualification);
               
                if($trainerqualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
            }
        }
    }

}
