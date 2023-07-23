<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Yajra\DataTables\DataTables;

class StudentController extends Controller
{
    public function index() {
        
        $currentURL = request()->url();
        $page = explode("/", $currentURL);
        $students = User::all();
        return view('student.dashboard', [
            'students' =>  $students,
            'page_title' => 'Students',
            'page' => $page[4]
        ]);
    }
    public function list(Request $request)
    {   
        $users = User::whereHas('roles', function ($query) {
            $query->where('id', 4); 
        })->get();
    
        return DataTables::of($users)->make(true);
        
    }
}
