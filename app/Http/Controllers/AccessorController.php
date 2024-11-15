<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\SchoolYearHelper;

class AccessorController extends Controller
{
    public function index() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('accessor.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'user' => Auth::id()
        ]);
    }
}
