<?php

namespace App\Http\Controllers\HelpDesk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    function patient_search(Request $request)
    {
        $results = [];
        $rows = '';
        return view('helpdesk/patient_search',['results'=>$results,'rows'=>$rows]);
    }
}
