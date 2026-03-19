<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Laboratory\MasterLaboratoryController;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;



use App\Models\Laboratory\Lab_main_group_master;
#############################################
use App\Models\OPD\OPD_Service_cart;
use App\Models\OPD\OPD_Service;
use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_service_cart;
use App\Models\Request_sample_collection;
use App\Models\Laboratory\Lab_sample_type;
use App\Models\Laboratory\Lab_cancellation_reason;
use App\Models\Laboratory\Lab_sample_collection;
use App\Models\Laboratory\Lab_sample_collection_cart;
use App\Models\Laboratory\Lab_sample_verify;
use App\Models\Laboratory\Lab_sample_verify_cart;
use App\Models\Laboratory\Lab_test_master;

use App\Models\Laboratory\Lab_sub_group_master;
use App\Models\Laboratory\Lab_report;
use App\Models\Laboratory\Lab_report_test;
use App\Models\Laboratory\Lab_report_authorized;
use App\Models\Laboratory\Lab_report_authorized_test;
use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;
error_reporting(0);
class ReportsController extends MasterLaboratoryController
{
    
    
    function lab_test_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        if($post_data=$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Lab_report_authorized_test::query();
            // if($post_data['main_group_id']!=null)
            // {
            //     $search_qry->where(['main_group_id'=>$post_data['main_group_id']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            
        }
        return view('laboratory/lab_test_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'post_data'=>$post_data]);
    }  
    function lab_dept_wise_test_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/lab_dept_wise_test_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function lab_patient_search(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/lab_patient_search',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
     
    function lab_status_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/lab_status_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function lab_sample_collection_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Lab_sample_collection_cart::query();
            if($post_data['service_head_id']!=null)
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id']!=null)
            {
                $query->where(['service_id'=>$post_data['service_master_id']]);
            }
            if($post_data['department_id']!=null)
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['opd_ipd_module']!=null)
            {
                $query->where(['service_type'=>$post_data['opd_ipd_module']]);
            }
            if($post_data['source_type']!=null)
            {
                $query->where(['sample_source'=>$post_data['source_type']]);
            }
            if($post_data['status']!=null)
            {
                $query->where(['sample_source'=>$post_data['status']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
        }   
        return view('laboratory/lab_sample_collection_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function patient_registration_detail(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/patient_registration_detail',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function lab_outsourced_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/lab_outsourced_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function patient_file(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $post_data = [];    
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->get();
        return view('laboratory/patient_file',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }  
    function lab_dept_summary_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Lab_sample_collection_cart::query();
            if($post_data['patient_type']!=null)
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
                $cart_where = ['patient_type'=>$post_data['patient_type']];
                $loop_patient_type_where =  ['lab_sample_collection_carts.patient_type'=>$post_data['patient_type']];
            }
            else
            {
                $cart_where = [];;
            }
            if($post_data['service_head_id']!=null)
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            $results = $query->select('id','service_head_id')->whereBetween('created_at',[$from_date,$to_date])->groupBy('service_head_id')->get();
            $response_data = [];$total_opd_patient = [];
            foreach($results as $result)
            {
                ##########  query for opd module  ##########
                $total_opd_patient = DB::table('lab_sample_collection_carts as lscc')->select('id')
                    ->groupBy('ipid_opid')
                    ->where(['service_head_id'=>$result->service_head_id,'service_type'=>"OPD"])
                    ->where('department_id','!=',3)
                    ->whereBetween('lscc.created_at',[$from_date,$to_date])
                    ->where($cart_where)
                    ->get();
                $total_opd_services = DB::table('lab_sample_collection_carts')->select('id')
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'service_type'=>"OPD"])
                    ->where('department_id','!=',3)
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();   
                    
                $total_opd_service_with_test = DB::table('lab_sample_collection_carts')
                    ->select('lab_test_masters.id','lab_sample_collection_carts.ipid_opid as cart_ipid_opid','lab_sample_collection_carts.service_id as cart_service_id','lab_sample_collection_carts.id as cart_id')
                    ->join('lab_test_masters','lab_sample_collection_carts.service_id','=','lab_test_masters.service_master_code')
                    ->where(['lab_test_masters.status'=>1])
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'service_type'=>"OPD"])
                    ->where('lab_sample_collection_carts.department_id','!=',3)
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();   
                ##########  query for ipd module  ##########
                $total_ipd_patient = DB::table('lab_sample_collection_carts as lscc')->select('id')
                    ->groupBy('ipid_opid')
                    ->where(['service_head_id'=>$result->service_head_id,'service_type'=>"IPD"])
                    ->where('department_id','!=',3)
                    ->whereBetween('lscc.created_at',[$from_date,$to_date])
                    ->where($cart_where)
                    ->get();
                $total_ipd_services = DB::table('lab_sample_collection_carts')->select('id')
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'service_type'=>"IPD"])
                    ->where('department_id','!=',3)
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();  
                $total_ipd_service_with_test = DB::table('lab_sample_collection_carts')
                    ->select('lab_test_masters.id','lab_sample_collection_carts.ipid_opid as cart_ipid_opid','lab_sample_collection_carts.service_id as cart_service_id','lab_sample_collection_carts.id as cart_id')
                    ->join('lab_test_masters','lab_sample_collection_carts.service_id','=','lab_test_masters.service_master_code')
                    ->where(['lab_test_masters.status'=>1])
                    ->where('lab_sample_collection_carts.department_id','!=',3)
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'service_type'=>"IPD"])
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();  
                ##########  query for ipd module  ##########
                $total_emr_patient = DB::table('lab_sample_collection_carts as lscc')->select('id')
                    ->groupBy('ipid_opid')
                    ->where(['service_head_id'=>$result->service_head_id,'department_id'=>3])
                    ->whereBetween('lscc.created_at',[$from_date,$to_date])
                    ->where($cart_where)
                    ->get();
                $total_emr_services = DB::table('lab_sample_collection_carts')->select('id')
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'department_id'=>3])
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();  
                $total_emr_service_with_test = DB::table('lab_sample_collection_carts')
                    ->select('lab_test_masters.id','lab_sample_collection_carts.ipid_opid as cart_ipid_opid','lab_sample_collection_carts.service_id as cart_service_id','lab_sample_collection_carts.id as cart_id')
                    ->join('lab_test_masters','lab_sample_collection_carts.service_id','=','lab_test_masters.service_master_code')
                    ->where(['lab_test_masters.status'=>1])
                    ->where(['lab_sample_collection_carts.service_head_id'=>$result->service_head_id,'department_id'=>3])
                    ->whereBetween('lab_sample_collection_carts.created_at',[$from_date,$to_date])
                    ->where($loop_patient_type_where)
                    ->get()->toArray();  
                $response_data[] = array(
                    'department'=>get_service_head($result->service_head_id)->name,
                    'total_opd_patient'=>count($total_opd_patient),
                    'total_opd_services'=>count($total_opd_services),
                    'total_opd_service_with_test'=>count($total_opd_service_with_test),
                    'total_ipd_patient'=>count($total_ipd_patient),
                    'total_ipd_services'=>count($total_ipd_services),
                    'total_ipd_service_with_test' => count($total_ipd_service_with_test),
                    'total_emr_patient' =>count($total_emr_patient),
                    'total_emr_services' =>count($total_emr_services),
                    'total_emr_service_with_test' =>count($total_emr_service_with_test),
                );
            }
        }   
        return view('laboratory/lab_dept_summary_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'response_data'=>$response_data]);
    }    
    function lab_report_authorized(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('lab_report_authorized as lra');
            if($post_data['department_id']!=null)
            {
                $query->where(['lra.department_id'=>$post_data['department_id']]);
            }
            if($post_data['ipid_opid']!=null)
            {
                $query->where(['lra.ipid_opid'=>$post_data['ipid_opid']]);
                $data = $query
                    ->select('lra.id as lra_id','lra.request_id as lra_request_id','lra.timestamp as lra_timestamp','lra.uhid as lra_uhid','lra.ipid_opid as lra_ipid_opid','lra.service_type as lra_service_type','lra.patient_name as lra_patient_name','lra.doctor_name as lra_doctor_name','lra.department_name as lra_department_name','lra.unit_name as lra_unit_name','lra.company_name as lra_company_name','lra.word_name as lra_word_name','lra.service_name as lra_service_name','lra.technician_name as lra_technician_name','lra.level_first_name as lra_level_first_name','lra.level_second_name as lra_level_second_name','lra.level_third_name as lra_level_third_name','lra.user_name as lra_user_name','lra.created_at as lra_created_at')
                    ->get();
            }
            else
            {
                $data = $query
                    ->select('lra.id as lra_id','lra.request_id as lra_request_id','lra.timestamp as lra_timestamp','lra.uhid as lra_uhid','lra.ipid_opid as lra_ipid_opid','lra.service_type as lra_service_type','lra.patient_name as lra_patient_name','lra.doctor_name as lra_doctor_name','lra.department_name as lra_department_name','lra.unit_name as lra_unit_name','lra.company_name as lra_company_name','lra.word_name as lra_word_name','lra.service_name as lra_service_name','lra.technician_name as lra_technician_name','lra.level_first_name as lra_level_first_name','lra.level_second_name as lra_level_second_name','lra.level_third_name as lra_level_third_name','lra.user_name as lra_user_name','lra.created_at as lra_created_at')
                    ->whereBetween('lra.created_at',[$from_date,$to_date])->get();
            }
        }
        $currentResults= [];
        foreach($data as $value)
        {
            $currentResults[] = [
                'id'=>$value->lra_id,
                'request_id'=>$value->lra_request_id,
                'timestamp'=>$value->lra_timestamp,
                'uhid'=>$value->lra_uhid,
                'ipid_opid'=>$value->lra_ipid_opid,
                'type'=>$value->lra_service_type,
                'patient_name'=>$value->lra_patient_name,
                'doctor_name'=>$value->lra_doctor_name,
                'department_name'=>$value->lra_department_name,
                'unit_name'=>$value->lra_unit_name,
                'company_name'=>$value->lra_company_name,
                'word_name'=>$value->lra_word_name,
                'service_name'=>$value->lra_service_name,
                'technician_name'=>$value->lra_technician_name,
                'level_first_name'=>$value->lra_level_first_name,
                'level_second_name'=>$value->lra_level_second_name,
                'level_third_name'=>$value->lra_level_third_name,
                'user_name'=>$value->lra_user_name,
                'created_at'=>$value->lra_created_at,
            ];
        }
       
        ##########  get data from archive 
        if($this->check_lab_search_date($from_date,$to_date)=='success')
        {
            $archiveResults = $this->get_lab_archive_data($post_data,'reports/lab-report-authorized');
            if($archiveResults)
            {
                $archiveResults = $archiveResults;
            }
            else
            {
                $archiveResults = [];
            }
        }
        else
        {
            $archiveResults = [];
        }
        $results = array_merge($archiveResults,$currentResults);
        return view('laboratory/reports/lab_report_authorized',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
}

