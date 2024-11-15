<?php

namespace App\Http\Controllers;
use App\Models\TrainerQualification;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function get_assestment() {
        $results = TrainerQualification::select('date_assessment', 't.t_fname', 't.t_mname', 't.t_lname', 'q.qual_code', 'q.qual_description', 'q.nc_type')
        ->join('qualification as q', 'qualificationID', '=', 'q.id')
        ->join('trainer as t', 'trainerID', '=', 't.id')
        ->where('date_assessment', '>=', now()->toDateString())
        ->orderBy('date_assessment', 'asc')
        ->get();
        return DataTables::of($results)->make(true);
    }

    public function dashboard () {

    }
}
