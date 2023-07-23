<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Yajra\DataTables\DataTables;

class StudentController extends Controller
{
    public function index() {
        return view('student.dashboard', [
            'page_title' => 'Dashboard',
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
