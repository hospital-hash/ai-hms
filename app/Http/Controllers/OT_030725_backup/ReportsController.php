<?php

namespace App\Http\Controllers\OT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OT\{
    Ot_master,
    Ot_service,
    Ot_equipment,
    Ot_charge_master,
    Ot_charge_master_cart,
    Ot_service_charge_session_cart,
    Ot_request_ot_booking, 
    Ot_request_ot_surgery_type,
    Ot_charge_post,
    Ot_charge_post_cart,
    OtBirthType,
    OtDeliveryType,
    OtRequestOtBookingOtType,
    OtChargeGrade,
    OtChargeType,
};

class ReportsController extends Controller
{
    function ot_booking_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Ot_request_ot_booking::query();
            if($post_data['patient_type'] != '')
            {
                $query->where(['request_booking_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
            return view('ot/ot_booking_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ot/ot_booking_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function surgery_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("d-m-Y", strtotime($post_data['from_date']));
            $to_date = date("d-m-Y", strtotime($post_data['to_date']));
          
            $query = Ot_charge_post::query();
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_code'=>$post_data['doctor_id']]);
            }
            if($post_data['opd_ipd_module'] != '')
            {
                $query->where(['patient_type'=>$post_data['opd_ipd_module']]);
            }
            if($post_data['service_head_id'] != '')
            {
                $query->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $query->where(['service_master_code'=>$post_data['service_master_id']]);
            }
            if($post_data['ot_type'] != '')
            {
                $query->where(['surgery'=>$post_data['ot_type']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['charge_post_type'=>$post_data['patient_type']]);
            }
            // $results = $query->whereBetween('date_of_operation',[$from_date,$to_date])->orderBy('date_of_operation','DESC')->get();
            $results = $query->orderBy('date_of_operation','ASC')->get();
            return view('ot/surgery_report',['results'=>$results,'page_data'=>$page_data, 'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ot/surgery_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function implant_use_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            dd($post_data);
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Ot_charge_post::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['cancellation_by_user_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('ot/implant_use_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ot/implant_use_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ot_summary_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Ot_charge_post::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['charge_post_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->groupBy('department_id')->orderBy('id','DESC')->get();
            return view('ot/ot_summary_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ot/ot_summary_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ot_charge_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Ot_charge_post::query();
            if($post_data['patient_type'] != '')
            {
                $query->where(['charge_post_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
            return view('ot/ot_charge_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ot/ot_charge_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
