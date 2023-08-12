<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\Mailer;
use App\Models\Classification;
use App\Models\Document;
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
    public function if_exist($table,$field,$data){
        $found = false;
        $quer = DB::table($table)
        ->where($field, $data);

        if($quer->count()){ $found = true; }
        return $found;
    }

    public function addNewStudentDetails(Request $request){
        $updated = Carbon::now();
        if( $request->isMethod('post') ){
            $data = $request->all();

            $errors=array();
            if (!filter_var($data['email'] , FILTER_VALIDATE_EMAIL)) {
                array_push($errors,"Not a valid email address!");
            }
            if (empty($data['email']) || empty($data['fname']) || empty($data['lname']) || empty($data['address']) ) {
                array_push($errors,"There is an empty field!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['fname']) && !empty($data['fname']) ){
                array_push($errors,"Invalid first name given!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['mname']) && !empty($data['mname']) ){
                array_push($errors,"Invalid middle name given!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['lname'])  && !empty($data['lname']) ){
                array_push($errors,"Invalid last name given!");
            }
            if($this->if_exist("users","email", $data['email'])){
                array_push($errors, $data['email']." has been used already by different user!");
            }

            if(sizeof($errors)==0){
                
                $password = Hash::make($data['lname']);
                $query = DB::table('users')->insertGetId(
                    [
                        'fname'=>$data['fname'],
                        'lname'=>$data['lname'],
                        'mname'=>$data['mname'],
                        'email'=>$data['email'],
                        'address'=>$data['address'],
                        'contact_no'=>$data['mobile'],
                        'gender'=>$data['gender'],
                        'civil_status'=>$data['civil_status'],
                        'birthdate'=>$data['bday'],
                        'password'=>$password,
                        'roles_id'=>"4", 
                        'status'=>'4',
                        'created_at'=>NOW(),
                        'updated_at'=>NOW()
                    ]);

                    if($query != 0 || $query != null){
                       
                       $email = $data['email'];
                        $maildata = [
                            'id' => $query,
                            'name' => $data['lname'].", ".$data['fname']." ".$data['mname'],
                            'password' =>$data['lname'],
                            'subject' => 'Welcome to DOPI Student Management System',
                            'template' =>'emails.welcome'
                            
                        ];
                         $this->sendEmail($email,$maildata);
                        return "true";
                       
                    }else{
                        return "false";
                    } 
            }else{
                return $errors;
            }
               
        }
        return view('student.list'); 
    }

    public function sendEmail($email,$data){
       if(Mail::to($email)->queue(new Mailer($data))){
            return true;
       }
    }

    public function editStudentDetails(Request $request){
        $updated = Carbon::now();
        if( $request->isMethod('post') ){
            $data = $request->all();

            $errors=array();
            if ( empty($data['fname']) || empty($data['lname']) || empty($data['address']) || empty($data['mobile']) ) {
                array_push($errors,"There is an empty field!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['fname']) && !empty($data['fname']) ){
                array_push($errors,"Invalid first name given!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['mname']) && !empty($data['mname']) ){
                array_push($errors,"Invalid middle name given!");
            }
            if(!preg_match("/^([a-zA-Z' ]+)$/",$data['lname'])  && !empty($data['lname']) ){
                array_push($errors,"Invalid last name given!");
            }
            if(!preg_match('/^[0-9]{10}+$/', $data['mobile'])) {
                array_push($errors,"Invalid phone number!");
            }

            if(sizeof($errors)==0){

                $query = DB::table('users')->where('id',$data['sid'])->update(
                    [
                        'fname'=>$data['fname'],
                        'lname'=>$data['lname'],
                        'mname'=>$data['mname'],
                        'address'=>$data['address'],
                        'contact_no'=>$data['mobile'],
                        'gender'=>$data['gender'],
                        'civil_status'=>$data['civil_status'],
                        'birthdate'=>$data['bday'],
                        'updated_at'=>NOW()
                    ]);

                    if($query){
                        return "true";
                    }else{
                        return "false";
                    } 
            }else{
                return $errors;
            }
               
        }
        return view('student.list'); 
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
