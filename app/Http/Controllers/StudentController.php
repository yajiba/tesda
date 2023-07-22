<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

use Yajra\DataTables\DataTables;

class StudentController extends Controller
{
    public function list(Request $request)
    {   
        return DataTables::of(Student::query())->make(true);
        
    }
}
