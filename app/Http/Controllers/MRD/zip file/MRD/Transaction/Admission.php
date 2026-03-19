<?php

namespace App\Http\Controllers\MRD\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Admission extends Controller
{
    function admission_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/admission_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
     function admission_progress_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/admission_progress_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
    function mrd_checklist(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/mrd_checklist',['results'=>$results,'page_data'=>$page_data]);
    }
    function nursing_admission_assessment(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/nursing_admission_assessment',['results'=>$results,'page_data'=>$page_data]);
    }
    function initial_assessment_sheet(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/initial_assessment_sheet',['results'=>$results,'page_data'=>$page_data]);
    }
}
