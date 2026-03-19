<?php

namespace App\Http\Controllers\Diagnostics;

use App\Http\Controllers\Diagnostics\DiagnosticMasterController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Diagnostic\{
    Diagnostic_radiology_reception,
    Diagnostic_radiology_reception_cart,
    Diagnostic_radiology_rights_master,
    Diagnostic_template_master,
    Diagnostic_reporting,
    Diagnostic_reporting_cart,
};

class ReportController extends DiagnosticMasterController
{
    function print_authorized_report($order_id, $service_order_id, $request_id, $reporting_id)
    {
        $new_req_id = str_replace('_','/',$request_id);
        $result = Diagnostic_reporting_cart::where(['order_id'=>$order_id,'service_order_id'=>$service_order_id,'request_id'=>$new_req_id])->first();
        $result_row = Diagnostic_reporting::where(['reporting_id'=>$reporting_id])->first();
        return view('diagnostics/print_authorized_report',['result'=>$result,'result_row'=>$result_row]);
    }
    function radiology_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Diagnostic_reporting_cart::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['service_head_id'] != '')
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $query->where(['service_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_module'] != '')
            {
                $query->where(['service_type'=>$post_data['patient_module']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('diagnostics/radiology_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('diagnostics/radiology_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function radio_test_wise_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Diagnostic_reporting_cart::query();
            if($post_data['service_head_id'] != '')
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $query->where(['service_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->groupBy('service_id')->orderBy('id','DESC')->get();
            return view('diagnostics/radio_test_wise_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        return view('diagnostics/radio_test_wise_summary',['results'=>$results,'page_data'=>$page_data]);
    }
    function radio_dept_wise_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Diagnostic_reporting_cart::query();
            if($post_data['service_head_id'] != '')
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $query->where(['service_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->groupBy('service_head_id')->orderBy('id','DESC')->get();
            return view('diagnostics/radio_dept_wise_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        return view('diagnostics/radio_dept_wise_summary',['results'=>$results,'page_data'=>$page_data]);
    }
    function consumption_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('diagnostics/consumption_report',['results'=>$results,'page_data'=>$page_data]);
    }
    function ecg_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('diagnostics/ecg_report',['results'=>$results,'page_data'=>$page_data]);
    }
    function report_authorization(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Diagnostic_reporting_cart::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['service_head_id'] != '')
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $query->where(['service_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_module'] != '')
            {
                $query->where(['service_type'=>$post_data['patient_module']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('diagnostics/report_authorization',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('diagnostics/report_authorization',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
