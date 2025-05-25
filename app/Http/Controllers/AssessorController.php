<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Auth;
use App\SchoolYearHelper;

class AssessorController extends Controller
{
    public function index() {
        $schoolYear = SchoolYearHelper::getSchoolYear();
        return view('assessor.dashboard', [
            'page_title' => 'Dashboard',
            'sy' => $schoolYear,
            'user' => Auth::id()
        ]);
    }
    public function qualification()
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID',Auth::id())
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();

        return view('assessor.qualification', [
            'assessqualification' =>  $assessqualification,
            'page_title' => 'Qualifications'
        ]);
    }
    public function datatable_assessorqualification_list($id)
    {
        $assessqualification = DB::table('assess_qualifications')
            ->join('qualification', 'qualification.id', '=', 'assess_qualifications.qualificationID')
            ->where('assess_qualifications.assessorID', $id)
            ->orderBy('assess_qualifications.id', 'desc')
            ->select(
                'qualification.*',
                'assess_qualifications.*',
                'assess_qualifications.id as assessqualID'
            )
            ->get();
        return DataTables::of($assessqualification)->make(true);

    }
}
