<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function view()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('id', 4); 
        })->get();
        return view('student.list', [
            'students' =>  $users,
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

    public function addNewStudentDetails(Request $request){

       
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
            if(sizeof($errors)==0){
                
                $password = Hash::make($data['lname']);
                $query = DB::table('users')->insert(
                    [
                        'fname'=>$data['fname'],
                        'lname'=>$data['lname'],
                        'mname'=>$data['mname'],
                        'email'=>$data['email'],
                        'address'=>$data['address'],
                        'contact_no'=>$data['mobile'],
                        'gender'=>$data['gender'],
                        'birthdate'=>$data['bday'],
                        'password'=>$password,
                        'roles_id'=>"4", 
                        'status'=>'1'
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

   
}
