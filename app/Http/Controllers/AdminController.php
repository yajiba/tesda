<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class AdminController extends Controller
{
    public function students()
    {
        $students = Student::all();
        return view('student.list', [
            'students' =>  $students,
            'page_title' => 'Students'
        ]);
        
    }
    public function show_student_update($id)
    {
        $student = Student::find($id);
        $data = 'Your data goes here';
        return view('student.update', [
            'student' =>  $student,
            'page_title' => $student->fname." ".$student->lname
        ]);
        
    }
}
