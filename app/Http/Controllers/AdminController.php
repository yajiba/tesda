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
}
