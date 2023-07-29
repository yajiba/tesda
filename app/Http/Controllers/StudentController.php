<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Yajra\DataTables\DataTables;
use Auth;
class StudentController extends Controller
{
    public function index() {
        return view('student.dashboard', [
            'page_title' => 'Dashboard',
        ]);
    }
    public function profile() {
        $user = User::find(Auth::user()->id);
        return view('student.profile', [
            'page_title' => 'Profile',
            'user' => $user,
        ]);
    }
    public function datatable_list($status = null)
    {   
        if($status == null) {
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4); 
            })->get();
        }else{
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4); 
            })
            ->where('status', $status) 
            ->get();
        }
    
        return DataTables::of($users)->make(true);
        
    }

    public function list($status = null)
    {   
        if($status == null) {
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4); 
            })->get();
        }else {
            $users = User::whereHas('roles', function ($query) {
                $query->where('id', 4);
            })
            ->where('status', $status) 
            ->get();
        }
       
        if($users->count() > 0) {
            return response()->json([
                'status' => 'success',
                'count' => $users->count(),
                'data' =>  $users,
                'type' => $status
            ],200);
        }else {
            return response()->json([
                'status' => 'failed',
                'data' =>  'No records found'
            ],404);
        }
       
        
    } 
}
