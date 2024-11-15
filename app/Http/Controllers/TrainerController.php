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
}
