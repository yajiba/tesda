<?php

namespace App\Http\Controllers;
use App\Models\TrainerQualification;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Diploma;

class DashboardController extends Controller
{
    public function get_assestment() {
        $results = TrainerQualification::select(
                'date_assessment',
                DB::raw("CONCAT(t.fname, ' ', t.mname, ' ', t.lname) as trainer_full_name"),
                'q.qual_code',
                'q.qual_description',
                'q.nc_type',
                'trainer_qualifications.id as trainer_qualID'
            )
            ->join('qualification as q', 'qualificationID', '=', 'q.id')
            ->join('users as t', 'trainerID', '=', 't.id')
            ->where('date_assessment', '>=', now()->toDateString())
            ->orderBy('date_assessment', 'asc')
            ->get();
        return DataTables::of($results)->make(true);
    }

    public function dashboard () {
        $totalUsers = User::where('roles_id', 4)->count();
        $courseOffered = Diploma::where('status', 1)->count();
        $activeTrainers =  User::where('roles_id', 5)->where('status', 1)->count();
        $activeAssessors =  User::where('roles_id', 6)->where('status', 1)->count();
        return view('admin.dashboard',[
            'total_users' =>  $totalUsers,
            'active_trainers' => $activeTrainers,
            'active_assessors' => $activeAssessors,
            'course_offered' => $courseOffered

        ]);
    }
}
