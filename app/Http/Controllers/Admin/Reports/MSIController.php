<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MSIController extends Controller
{
    function at_a_glance_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            if($postData['from_date']!=null)
            {
                $other_url = 'at-a-glance-report-invoice/'.$postData['from_date'];
                return redirect()->back()->with(['other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('error','Please Select Date');
            }
        }
        else
        {
            return view('admin/reports/msi/at_a_glance_report',['page_data'=>$page_data]);
        }
    }
    function at_a_glance_report_invoice($currentDate)
    {
        $page_data = get_current_page_data();
        return view('admin/reports/msi/at_a_glance_report_invoice',['page_data'=>$page_data,'currentDate'=>$currentDate]);
    }
}
