<?php

namespace App\Http\Controllers\Reports\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use DateInterval;
use DatePeriod;

use App\Models\Hospital_counter_collection;
use App\Models\Hospital_transaction;
use App\Models\User;
use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Admin\Service_head;
use App\Models\Admin\Service_master;
use App\Models\Hospital_discount_approval;
use App\Models\OT\Ot_charge_post;

use App\Models\IPD\{
    IPD_service_cart,
    IPD_service,
    IPD_transaction,
    IPD_Payment,
    IPD_Consultation,
    Bed_master,
    IPD_bed_transfer
};
use App\Models\OPD\{
    OPD_Consultation,
    OPD_cart,
    OPD_Service_cart,
    OPD_Service,
};
use App\Models\Pharmacy\{
    Ph_sale,
    Ph_sales_cart,
    Ph_sale_return,
    Ph_sale_return_cart,
    Ph_grn_purchase_cart,
    Ph_grn_purchase,
    Ph_grn_batches,
    Ph_batch_transaction,
    Ph_department_wise_stock,
    Ph_intra_store_requisition,
    Ph_intra_store_requisition_cart,
    Ph_intra_store_request_against_issue,
    Ph_intra_store_request_against_issue_cart,
    Ph_intra_store_issue_to_patient_session_cart,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient,
    Ph_intra_store_user_wise,
    Ph_daily_stock,
};


class WardRegisterController extends Controller
{
    function ward_admission(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('reports/mrd/ward_register/daily_admission_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('reports/mrd/ward_register/daily_admission_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ward_discharge(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
            if($post_data['discharge_type_code'] != '')
            {
                $query->where(['discharge_type_id'=>$post_data['discharge_type_code']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('update_timestamp',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            
            return view('reports/mrd/ward_register/ward_discharge_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ward_register/ward_discharge_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function pharmacy_register(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['batch_item'] = DB::table('ph_grn_batches')->select('item_id','item_name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_issue_to_patient_cart::query();
            if($post_data['item_id'] != '')
            {
                $query->where(['item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['intra_store_id'=>$post_data['store_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('reports/mrd/ward_register/pharmacy_register',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]);
        }
        else
        {
            return view('reports/mrd/ward_register/pharmacy_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function transfer_register(Request $request)
    {
        $page_data = get_current_page_data();
         if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_bed_transfer::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            if($post_data['uhid'] != '')
            {
                $query->where(['uhid'=>$post_data['uhid']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('reports/mrd/ward_register/transfer_register',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ward_register/transfer_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function patient_wise_service(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = array_sub_department();
        $page_data['users'] = User::get();
        $page_data['company'] = TPA_Master::where('status',1)->get();
        $page_data['billing_head'] = Billing_head_master::get();
        $page_data['service_head'] = Service_head::get();
        $page_data['service_master'] = Service_master::get();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $ipd_qry = IPD_service_cart::query();
            $opd_qry = OPD_Service_cart::query();
            // $ipd_qry = DB::table(ipd_service_carts);
            // $opd_qry = DB::table(opd_service_carts);
            if($post_data['company_id']!=null)
            {
                $ipd_qry->where(['company_id'=>$post_data['company_id']]);
                $opd_qry->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['billing_head_id']!=null)
            {
                $ipd_qry->where(['billing_head_id'=>$post_data['billing_head_id']]);
                $opd_qry->where(['billing_head_id'=>$post_data['billing_head_id']]);
            }
            if($post_data['service_head_id']!=null)
            {
                $ipd_qry->where(['service_head_id'=>$post_data['service_head_id']]);
                $opd_qry->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id']!=null)
            {
                $ipd_qry->where(['service_master_id'=>$post_data['service_master_id']]);
                $opd_qry->where(['service_master_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_type']!=null)
            {
                $ipd_qry->where(['service_type'=>$post_data['patient_type']]);
                $opd_qry->where(['service_type'=>$post_data['patient_type']]);
            }
            if($post_data['user_id']!=null)
            {
                $ipd_qry->where(['user_id'=>$post_data['user_id']]);
                $opd_qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['module_type']=='')
            {
                $ipd_results = $ipd_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $opd_results = $opd_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $results = array_merge(@$ipd_results->toArray(),@$opd_results->toArray());
            }
            if($post_data['module_type']=='OPD')
            {
                $results = $opd_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            if($post_data['module_type']=='IPD')
            {
                $results = $ipd_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            
            return view('reports/mrd/ward_register/patient_wise_service',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('reports/mrd/ward_register/patient_wise_service',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ot_register(Request $request)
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
            return view('reports/mrd/ward_register/ot_register',['results'=>$results,'page_data'=>$page_data, 'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ward_register/ot_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function birth_summary_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $to_date = date('Y-m-d',strtotime(date('Y-m-d',strtotime($post_data['to_date'])) . ' +1 day'));
            if($post_data['patient_type'] != '')
            {
                // $querys = DB::table('ot_request_ot_booking_ot_types')
                //         ->select('ot_request_ot_booking_ot_types.id','delivery_type_id','ot_request_ot_booking_ot_types.created_at as type_created_at')
                //         ->join('ot_request_ot_bookings','ot_request_ot_booking_ot_types.ot_request_booking_id','=','ot_request_ot_bookings.id')
                //         ->where(['ot_request_ot_bookings.request_booking_type'=>$post_data['patient_type']])
                //         ->whereBetween('ot_request_ot_booking_ot_types.created_at',[$from_date,$to_date])->orderBy('ot_request_ot_booking_ot_types.id','DESC')->get();
                $querys = DB::table('ot_request_ot_bookings')
                ->select('ot_request_ot_bookings.id as booking_id','delivery_type_id','ot_request_ot_booking_ot_types.created_at as booking_created_at')
                ->join('ot_request_ot_booking_ot_types','ot_request_ot_bookings.id','=','ot_request_ot_booking_ot_types.ot_request_booking_id')
                ->whereBetween('ot_request_ot_bookings.created_at',[$from_date,$to_date])
                ->where(['ot_request_ot_bookings.request_booking_type'=>$post_data['patient_type']])
                ->whereIn('ot_request_ot_bookings.ot_type',['4','7'])
                ->orderBy('ot_request_ot_bookings.id','DESC')->get();
            }
            else
            {
                // $querys = DB::table('ot_request_ot_booking_ot_types')->select('id','delivery_type_id','created_at as type_created_at')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $querys = DB::table('ot_request_ot_bookings')
                ->select('ot_request_ot_bookings.id as booking_id','delivery_type_id','ot_request_ot_booking_ot_types.created_at as booking_created_at')
                ->join('ot_request_ot_booking_ot_types','ot_request_ot_bookings.id','=','ot_request_ot_booking_ot_types.ot_request_booking_id')
                ->whereBetween('ot_request_ot_bookings.created_at',[$from_date,$to_date])
                ->whereIn('ot_request_ot_bookings.ot_type',['4','7'])
                ->orderBy('ot_request_ot_bookings.id','DESC')->get();
            }
            // Step 1: Setting the Start and End Dates
            $start_date = date_create(date("Y-m-d", strtotime($post_data['from_date'])));
            
            $end_date = date_create(date("Y-m-d", strtotime($to_date)));
            // Step 2: Defining the Date Interval
            $interval = new DateInterval('P1D');
            // Step 3: Creating the Date Range
            $date_range = new DatePeriod($start_date, $interval, $end_date);
            // echo "<pre>";print_r($date_range); die();
            // Step 4: Looping Through the Date Range
            $results=[];
            foreach ($date_range as $date) {
                $normal_count=0;$lscs_count=0;$other_count=0;
                foreach($querys as $value)
                {
                    if($date->format('Y-m-d')==substr($value->booking_created_at,0,10))
                    {
                        if($value->delivery_type_id==1)
                        {
                            $normal_count++;
                        }
                        if($value->delivery_type_id==2)
                        {
                            $other_count++;
                        }
                        if($value->delivery_type_id==3)
                        {
                            $lscs_count++;
                        }
                    }
                }
                $results[] = array(
                    'date'=>$date->format('Y-m-d'),
                    'normal_count'=>$normal_count,
                    'lscs_count'=>$lscs_count,
                    'other_count'=>$other_count,
                );
            }
            return view('reports/mrd/ward_register/birth_summary_report',['results'=>$results,'page_data'=>$page_data, 'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ward_register/birth_summary_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
