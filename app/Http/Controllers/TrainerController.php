<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;
use App\SchoolYearHelper;

class TrainerController extends Controller
{
    public function index() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('trainer.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'user' => Auth::id()
        ]);
    }

    public function qualification() {
        $trainerqualification = DB::table('trainer_qualifications')
        ->join('qualification', 'qualification.id', '=', 'trainer_qualifications.qualificationID')
        ->where('trainer_qualifications.trainerID', Auth::id())
        ->where('trainer_qualifications.tq_type',2)
        ->orderBy('trainer_qualifications.id', 'desc')
        ->select(
            'qualification.*',
            'trainer_qualifications.*',
            'trainer_qualifications.id as trainqualID'
        )
        ->get();

    return view('trainer.qualification', [
        'trainerqualification' =>  $trainerqualification,
        'page_title' => 'Qualifications'
    ]);
    }
}
