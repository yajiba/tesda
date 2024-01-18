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
use App\Models\QualificationCompetency;
use App\Models\TrainerQualification;
use App\Models\Enrollee;
use App\Models\Enrollee_Grade;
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
    public function show_qualification($id)
    {
        $qualification = Qualification::find($id);
        return $qualification->qual_description;         
    }
    public function view_qualification_competencies(Request $request, $id)
    {
        $qualifications = DB::table('qualification_competencies')->get();

        $page_title = $this->show_qualification($id).' Competencies';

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
    public function show_student_name($id)
    {
        $trainer = User::find($id);
        return $trainer->fname." ".$trainer->lname;         
    }
    public function view_trainerProfile(Request $request, $id)
    {

        $trainerqualification = DB::table('trainer_qualifications')
            ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
            ->where('trainer_qualifications.trainerID', $id)
            ->where('trainer_qualifications.tq_type',2)
            ->orderBy('trainer_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'trainer_qualifications.*', 
                'trainer_qualifications.id as trainqualID' 
            )
            ->get();

        return view('admin.trainerqualification_list', [
            'trainerqualification' =>  $trainerqualification,
            'page_title' => $this->show_trainer_name($id)
        ]);  
    }
    public function dropdownsubject(Request $request){ 
        $htmldata = $request->all();

        $data = DB::table('qualification')->get(); 
        return $data; 
    }
    public function datatable_studentqualificationschedule_list($id)
    {  
        $studentqualificationschedule = DB::table('qualification_enrollee')
        ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->join('trainer', 'trainer.id', '=', 'trainer_qualifications.trainerID')
        ->where('qualification_enrollee.user_id', $id)
        ->where('trainer_qualifications.tq_type',1)
        ->select(
            'qualification_enrollee.*',
            'qualification_enrollee.id as enrollID',
             DB::raw('CONCAT(t_fname, " ", t_mname, " ", t_lname) as fullname'),
            'qualification.*',
            'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
            'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
        )
        ->get();

        return DataTables::of($studentqualificationschedule)->make(true);
    }
    public function view_student_gradesfor_qualification(Request $request, $id)
    {
       
        return view('admin.studentgradesforqualification_list', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => "Sample name",
            'stud_id' => $id
        ]);  
    }
    public function student_hd(Request $request, $id)
    {
        return view('admin.student_hd', [
            'trainerqualificationschedule' =>  "Sample Page Display",
            'page_title' => "Sample name",
            'stud_id' => $id
        ]);  
    }
    public function view_studentSchedules(Request $request, $id)
    {
        $trainerId = $id;

        $trainerqualificationschedule = DB::table('qualification_enrollee')
        ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('qualification_enrollee.user_id', $id)
        ->where('trainer_qualifications.tq_type',1)
        ->select(
            'qualification_enrollee.*',
            'qualification.*',
            'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
            'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
        )
        ->get();

        return view('admin.studentqualificationschedule_list', [
            'trainerqualificationschedule' =>  $trainerqualificationschedule,
            'page_title' => $this->show_student_name($trainerId),
            'stud_id' => $id
        ]);  
    }
    public function view_trainerSchedules(Request $request, $id)
    {
        $trainerId = $id;

        $trainerqualificationschedule = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.trainerID', $trainerId)
        ->where('trainer_qualifications.tq_type',1)
        ->select(
            'qualification.*',
             DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
            'trainer_qualifications.*', 
            'trainer_qualifications.id as trainqualID' 
        )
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
    public function dropdown_student_list(Request $request)
    {   
        $htmldata = $request->all();

        $data = DB::table('users')->where('roles_id',4)->get(); 
        return $data; 
    }
    public function datatable_viewgrades_list2(Request $request)
    {   
        $htmldata = $request->all();

        $enrolleegrade = DB::table('enrollee_grade')
                ->join('qualification_competencies', 'qualification_competencies.id', '=', 'enrollee_grade.qual_comp_id')
                ->where('enrollee_grade.qual_enrollee_id', $htmldata['id'])
                ->select(
                    'enrollee_grade.*',
                    'qualification_competencies.*', 
                    'enrollee_grade.id as enrollID'
                )
                ->get();
        return $enrolleegrade;
        
    }
    public function datatable_viewgrades_list($id)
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
    //datatable_studentqualificationschedule_list mao ne ginagamit sa ajax table | without s
    public function datatables_studentqualificationschedule_list($id)
    {   
        try {
        $trainerqualificationschedule = DB::table('qualification_enrollee')
                ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                ->join('trainer', 'trainer.id', '=', 'trainer_qualifications.trainerID')
                ->where('qualification_enrollee.user_id', $id)
                ->where('trainer_qualifications.tq_type',1)
                ->select(
                    'qualification_enrollee.*',
                    'qualification.*',
                     DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                     DB::raw('CONCAT(t_fname, " ", t_mname, " ", t_lname) as fullname'),
                    'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_qualifications.id as trainqualID' // Select the 'name' column from 'qualification' table with an alias
                )
                ->get();
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
        return DataTables::of($trainerqualificationschedule)->make(true);
    }
    public function datatable_trainerqualificationschedule_list($id)
    {   
        $trainerqualificationschedule = DB::table('trainer_qualifications')
                ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                //->join('qualification_enrollee', 'qualification_enrollee.trainer_qualID', '=', 'trainer_qualifications.id')
                ->where('trainer_qualifications.trainerID', $id)
                ->where('trainer_qualifications.tq_type',1)
                ->select(
                    'qualification.*',
                     DB::raw('(SELECT COUNT(user_id) FROM qualification_enrollee WHERE trainer_qualID = trainer_qualifications.id) as userCount'),
                    'trainer_qualifications.*', // Select all columns from 'trainer_qualifications' table
                    'trainer_qualifications.id as trainqualID', // Select the 'name' column from 'qualification' table with an alias
                    
                    )
                ->get();
        return DataTables::of($trainerqualificationschedule)->make(true);
    }
    public function datatable_trainerqualificationscheduleenrollee_list($id)
    {   
        $trainerqualificationscheduleenrollee = DB::table('qualification_enrollee')
                ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                //->join('enrollee_grade', 'enrollee_grade.qual_enrollee_id', '=', 'qualification_enrollee.id')
                ->where('qualification_enrollee.trainer_qualID', $id)
                ->orderBy('qualification_enrollee.id', 'desc')
                ->select(
                    'users.*',
                    'qualification_enrollee.*', // Select all columns from 'trainer_qualifications' table
                    'qualification_enrollee.id as enrollID', // Select the 'name' column from 'qualification' table with an alias
                    DB::raw('(SELECT AVG(grades) FROM enrollee_grade WHERE qual_enrollee_id = qualification_enrollee.id) as average'),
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
        $uli_exist = $this->if_exist('user_profile','uli',$request->input('uli'));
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
                    'fname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'mname' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'lname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'ext' => 'nullable|string|max:255',
                    'roles_id' => 'required|numeric',
                    'status' => 'required|numeric',
                    'email' => 'required|email|unique:users,email',
                ]);
                $validatedUser['password'] = Hash::make(Hash::make($request->input('lname')));
                $address = $request->input('street').", ".$request->input('add_barangay').", ".$request->input('add_city').", ".$request->input('add_province').", ".$request->input('add_region').", ".$request->input('postal');
                $user = User::create($validatedUser);
               
              
                $validatedProfile = $request->validate([
                    'uli' => 'required|string',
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
                    'add_region'=> 'required|string',
                    'add_province'=> 'required|string',
                    'add_city'=> 'required|string',
                    'add_barangay'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'last_school_att'=> 'nullable|string',
                    'last_school_att_year'=> 'nullable|string',
                    'highschool'=> 'required|string',
                    'high_year_graduated'=> 'required|string',
                    'elementary'=> 'required|string',
                    'elem_year_graduated'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                 
                ]);
                $validatedProfile['user_id'] = $user->id;
                $validatedProfile['address'] = $address;
                
                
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
    public function addNewCompetencyDetails(Request $request){
        
        $quer = DB::table('qualification_competencies')
            ->where('qual_id', $request->input('qual_id'))
            ->where('comp_category', $request->input('comp_category'))
            ->where('comp_desc', $request->input('comp_desc'))
            ->where('comp_status', 1)
            ->get();

        if($quer->count() > 0){
            return response()->json([
                'status' => 'failed',
                'message' => 'Competency already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedCompetency = $request->validate([
                    'qual_id' => 'required',
                    'comp_category' => 'required|string',
                    'comp_desc' => 'required|string',
                    'comp_status' => 'required|numeric',
                ]);
                $competency = QualificationCompetency::create($validatedCompetency);
 
                if($competency){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Competency Successfully Added!'], 200);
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
                    'units' => 'required|numeric|max:10|gte:0|not_in:0',
                ],[
                    'subj_code.required' => 'The subject code is required.',
                    'subj_description.required' => 'The subject description is required.',
                    'units.required' => 'The units field is required.',
                    'units.max' => 'The units must not exceed 10.',
                    'units.gte' => 'The units must not below 1 .',
                    'units.not_in' => 'The units must not below 1 .',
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
                    'hours' => 'required|integer',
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
                ],
                [
                    't_fname.required' => 'The first name is required.',
                    't_fname.string' => 'The first name must be a string.',
                    't_mname.required' => 'The middle name is required.',
                    't_mname.string' => 'The middle name must be a string.',
                    't_lname.required' => 'The last name is required.',
                    't_lname.string' => 'The last name must be a string.',
                    't_password.required' => 'The password is required.',
                    't_password.string' => 'The password must be a string.',
                    't_email.required' => 'The email is required.',
                    't_email.email' => 'Invalid email format.',
                    't_email.unique' => 'This email is already taken.',
                ]
                );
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
    public function addNewEnrollee(Request $request){

        $quer = DB::table('qualification_enrollee')
            ->where('trainer_qualID', $request->input('trainer_qualID'))
            ->where('user_id', $request->input('user_id'))
            ->where('qe_status', 1)
            ->get();

        if( $quer->count() > 0 ){
            return response()->json([
                'status' => 'failed',
                'message' => 'Enrollee already exist!'
            ],422);
        }else {
            try {
                DB::beginTransaction();
                $validatedEnrollee = $request->validate([
                    'trainer_qualID' => 'required',
                    'user_id' => 'required',
                    'qe_status' => 'required',
                    'scholarship' => 'required',
                ]);
                $newEnrollee = Enrollee::create($validatedEnrollee);
                $insertedId = $newEnrollee->id;

                $quer2 = DB::table('trainer_qualifications')
                    ->join('qualification_competencies', 'qualification_competencies.qual_ID', '=', 'trainer_qualifications.qualificationID')
                    ->where('trainer_qualifications.id', $request->input('trainer_qualID'))
                    ->where('trainer_qualifications.tq_status', 1)
                    ->get();

                $proceed = true;
                foreach ($quer2 as $row) {
                   /*  $qualID = $row->qual_ID;
                    $otherField = $row->otherField; */
                    
                    $query = DB::table('enrollee_grade')->insert(
                        [
                            'qual_comp_id'=>$row->id,
                            'qual_enrollee_id'=>$insertedId,
                            'grades'=> 0.00,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    if(!$query){
                        $proceed = false;
                        break;
                    }
                }

                if($newEnrollee && $proceed==true){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Student Successfully Enrolled!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            }
        }
    }

    public function addNewTrainerQualificationDetails(Request $request){
        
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
                    'sy' => 'required',
                ],
                [
                    'date_started.required' => 'The date started is required.',
                    'date_finished.required' => 'The date finished is required.',
                    'area_conducted.required' => 'The area conducted is required.',
                    'area_conducted.string' => 'The area conducted must be a string.',
                    'sy.required' => 'The school year is required.',
                ]
                );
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
        $uli_exist = $this->if_exist('user_profile','uli',$request->input('uli'),$request->input('id'));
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
                    'fname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'mname' => 'nullable|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'lname' => 'required|string|max:255|regex:/^[A-Za-z0-9\s]+$/',
                    'ext' => 'nullable|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $user->id,
                ]);
                $user_update = $user->update($validatedUser);
                $address = $request->input('street').", ".$request->input('add_barangay').", ".$request->input('add_city').", ".$request->input('add_province').", ".$request->input('add_region').", ".$request->input('postal');
                
              
                $validatedProfile = $request->validate([
                    'uli' => 'required|string',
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
                    'add_region'=> 'required|string',
                    'add_province'=> 'required|string',
                    'add_city'=> 'required|string',
                    'add_barangay'=> 'required|string',
                    'guardian_name'=> 'required|string',
                    'guardian_address'=> 'required|string',
                    'educational_att'=> 'required|string',
                    'last_school_att'=> 'nullable|string',
                    'last_school_att_year'=> 'nullable|string',
                    'highschool'=> 'required|string',
                    'high_year_graduated'=> 'required|string',
                    'elementary'=> 'required|string',
                    'elem_year_graduated'=> 'required|string',
                    'classifications'=> 'required|string',
                    'submitted_documents'=> 'required|string',
                    'other_class_desc'=> 'nullable|string',
                    'other_doc_desc'=> 'nullable|string',
                    'doc_tor_desc'=> 'nullable|string',
                    'doc_note_desc'=> 'nullable|string',
                    'remarks'=> 'nullable|string',
                 
                ]);
                $validatedProfile['address'] = $address;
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
    public function inputGrade(Request $request){
        $jsonData = $request->getContent();
        $data = json_decode($jsonData, true);
        $allEnrollmentID;
        $allGrades;
    
        if (isset($data['allEnrollmentID'])) {
            $allEnrollmentID = $data['allEnrollmentID'];
        }
    
        if (isset($data['allGrades'])) {
            $allGrades = $data['allGrades'];
        }
        
        $naayError = false;
        
        for($a=0; $a < sizeof($allEnrollmentID)-1; $a++ ){
            DB::beginTransaction();
            $enrolleegrade = Enrollee_Grade::find($allEnrollmentID[$a]);
            if(!$enrolleegrade){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Enrollee ID not found! '.$a
                ],404);
            }else {
                try {
                    $inputGrade = Enrollee_Grade::where('id', $allEnrollmentID[$a])->update( ['grades'=>$allGrades[$a]] );
                    DB::commit();
                } catch (\Exception $e) {
                    $naayError = true;
                    break;  
                }
            }
        }

        if($naayError==false){
            return response()->json(['status'=> 'success', 'message' => 'Grades Successfully Saved!'], 200);
            
        }else{
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        }
        
    }
    public function saveChangesDiplomaDetails(Request $request){
        $diploma = Diploma::find($request->input('id'));
        if(!$diploma){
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
    
    public function saveChangesIndividualGrade(Request $request){
       
        $individualGrade = Enrollee_Grade::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedIndividualGrade = $request->validate([
                'id' => 'required',
                'grades' => 'required|integer|gt:0',
            ],[
                'grades.required' => "Grade is required.",
                'grades.integer' => "Provided grade is invalid.",
                'grades.gt' => 'The grade field must be greater than 0.',
            ]);
            $individualGrade_update = $individualGrade->update($validatedIndividualGrade);
            
            if($individualGrade_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Grade was Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }
    
    public function activateDeactivateQualSchedEnrollee(Request $request){
       
        $enrollee = Enrollee::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedEnrollee = $request->validate([
                'id' => 'required',
                'qe_status' => 'required',
            ]);
            $enrollee_update = $enrollee->update($validatedEnrollee);
            
            if($enrollee_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Enrollee Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }
    public function activateDeactivateSubject(Request $request){
       
        $subject = Subjects::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedSubject = $request->validate([
                'id' => 'required',
                'subj_status' => 'required',
            ]);
            $subject_update = $subject->update($validatedSubject);
            
            if($subject_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Subject Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }
    public function activateDeactivateDiploma(Request $request){
       
        $diploma = Diploma::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedDiploma = $request->validate([
                'id' => 'required',
                'status' => 'required',
            ]);
            $diploma_update = $diploma->update($validatedDiploma);
            
            if($diploma_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Diploma Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }
    public function activateDeactivateTrainer(Request $request){
       
        $trainer = Trainer::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedTrainer = $request->validate([
                'id' => 'required',
                't_status' => 'required',
            ]);
            $trainer_update = $trainer->update($validatedTrainer);
            
            if($trainer_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Trainer Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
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
    public function activateDeactivateQualCompetency(Request $request){
       
        $qualcomp = QualificationCompetency::find($request->input('id'));
        
        try {
            DB::beginTransaction();
            
            $validatedQualComp = $request->validate([
                'id' => 'required',
                'comp_status' => 'required',
            ]);
            $qualcomp_update = $qualcomp->update($validatedQualComp);
            
            if($qualcomp_update){
                DB::commit();
                return response()->json(['status'=> 'success', 'message' => 'Competency Status Successfully Updated!'], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
            DB::rollback();
        } 
    }

    public function saveChangesSubjectDetails(Request $request){
        $subject = Subjects::find($request->input('subj_id'));
        if(!$subject){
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
                    'units' => 'required|numeric|max:10|gte:0|not_in:0',
                ],[
                    'subj_code.required' => 'The subject code is required.',
                    'subj_description.required' => 'The subject description is required.',
                    'units.required' => 'The units field is required.',
                    'units.max' => 'The units must not exceed 10.',
                    'units.gte' => 'The units must not below 1.',
                    'units.not_in' => 'The units must not below 1.',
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
    public function saveChangesQualificationCompetencyDetails(Request $request){
        $qualificationCompetency = QualificationCompetency::find($request->input('id'));

        if(!$qualificationCompetency){
            return response()->json([
                'status' => 'failed',
                'message' => 'Qualification Competency not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedQualification = $request->validate([
                    'comp_category' => 'required|string',
                    'comp_desc' => 'required|string'
                ]);
                $validatedQualification['updated_at'] = now();
                $qualification_update = $qualificationCompetency->update($validatedQualification);
               
                if($qualification_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Qualification Competency Successfully Updated!'], 200);
                }
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
               
                DB::rollback();
            }
        }
    }
    public function saveChangesQualificationDetails(Request $request){
        $qualification = Qualification::find($request->input('qual_id'));
        if(!$qualification){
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
                    'hours' => 'required|integer',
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

    
    public function saveChangesEnrollee(Request $request){
        $enrollee = Enrollee::find($request->input('id'));
        if(!$enrollee){
            return response()->json([
                'status' => 'failed',
                'message' => 'Enrollee id not found!'
            ],404);
        }else {
            try {
                DB::beginTransaction();
              
                $validatedEnrollee = $request->validate([
                    'id' => 'required|integer',
                    'scholarship' => 'required|string',
                ], [
                    'scholarship.required' => "Scholarship Field is required.",
                    'scholarship.string' => "Scholarship Field is invalid.",
                ]);
                $enrollee_update = $enrollee->update($validatedEnrollee);
               
                if($enrollee_update){
                    DB::commit();
                    return response()->json(['status'=> 'success', 'message' => 'Enrollee Successfully Updated!'], 200);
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
                ], [
                    't_fname.required' => "First name is required.",
                    't_mname.required' => "Middle name is required.",
                    't_lname.required' => "Last name is required.",
                    't_email.required' => "Email address is required.",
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
                    'qualificationID' => 'required|integer',
                    'date_started' => 'required|date',
                    'date_finished' => 'required|date',
                    'area_conducted' => 'required|string',
                    'learning_delivery' => 'required|string',
                    'sy' => 'required'
                ], [
                    'date_started.required' => 'The start date is required.',
                    'date_started.date' => 'The start date must be a valid date.',
                    'date_finished.required' => 'The finish date is required.',
                    'date_finished.date' => 'The finish date must be a valid date.',
                    'area_conducted.required' => 'The area conducted is required.',
                    'area_conducted.string' => 'The area conducted must be a string.',
                ]
                );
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

    public function studentInfoTor(Request $request){ 
        $data = $request->all();

        $quer2 = DB::table('qualification_enrollee')
                    ->join('users', 'users.id', '=', 'qualification_enrollee.user_id')
                    ->join('user_profile', 'user_profile.user_id', '=', 'qualification_enrollee.user_id')
                    ->where('qualification_enrollee.id', $data['id'])
                    ->get();
        return $quer2;
    }

    public function qualificationInfoTor(Request $request){ 
        $data = $request->all();
        
        $quer2 = DB::table('qualification_enrollee')
                    ->join('trainer_qualifications', 'trainer_qualifications.id', '=', 'qualification_enrollee.trainer_qualID')
                    ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
                    ->where('qualification_enrollee.id', $data['id'])
                    ->get();
        return $quer2;
    }

}
