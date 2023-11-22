<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Classification;

use Yajra\DataTables\DataTables;
use Auth;
class StudentController extends Controller
{
    public function index() {
        return view('student.dashboard', [
            'page_title' => 'Dashboard',
        ]);
    }
   
   
    public function datatable_list($status = null)
    {   
        if($status == null) {
            $users = User::with('profile')  // Eager load user_profile data
                ->whereHas('roles', function ($query) {
                    $query->where('id', 4); 
                })
                ->get();
        } else {
            $users = User::with('profile')  // Eager load user_profile data
                ->whereHas('roles', function ($query) {
                    $query->where('id', 4); 
                })
                ->where('status', $status) 
                ->get();
        }
    
        return DataTables::of($users)->make(true);
        
    }
    public function enrolled()
    {   
        $users = User::with('profile') 
                ->whereHas('roles', function ($query) {
                    $query->where('id', 4); 
                })
                ->where('status', $status) 
                ->get();
       
    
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
