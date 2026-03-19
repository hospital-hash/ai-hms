<?php

namespace App\Http\Controllers\Reports\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use App\Models\Hospital_counter_collection;
use App\Models\Hospital_transaction;
use App\Models\IPD\{
    IPD_service_cart,
    IPD_service,
    IPD_transaction,
    IPD_Payment,
    IPD_Consultation,
    Bed_master,
    IPD_bed_transfer,
};
use App\Models\OPD\{
    OPD_Consultation,
    OPD_Service,
    OPD_transaction,
    OPD_Service_cart,
    OPD_cart,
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

use App\Models\Patient;
use App\Models\User;
use App\Models\Admin\Expense;


use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Admin\Service_head;
use App\Models\Admin\Service_master;
use App\Models\Hospital_discount_approval;


class EntOpdRegisterController extends Controller
{
    function opd_register(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = OPD_Consultation::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['opid'] != '')
            {
                $query->where(['op_id'=>$post_data['opid']]);
            }
            if($post_data['uhid'] != '')
            {
                $query->where(['member_code'=>$post_data['uhid']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['consultation_type_id'] != '')
            {
                $query->where(['consultation_id'=>$post_data['consultation_type_id']]);
            }
            if($post_data['chief_complain_id'] != '')
            {
                $query->where(['chief_complain_id'=>$post_data['chief_complain_id']]);
            }
            if($post_data['unit_id'] != '')
            {
                $query->where(['doctor_unit_id'=>$post_data['unit_id']]);
            }
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            // dd($post_data);
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('reports/mrd/ent_opd/opd_register',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ent_opd/opd_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function histo_cyto_register(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $ipd_service = IPD_service_cart::query();
            $opd_service = OPD_Service_cart::query();
            if($post_data['company_id'] != '')
            {
                $ipd_service->where(['company_id'=>$post_data['company_id']]);
                $opd_service->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['billing_head_id'] != '')
            {
                $ipd_service->where(['billing_head_id'=>$post_data['billing_head_id']]);
                $opd_service->where(['billing_head_id'=>$post_data['billing_head_id']]);
            }
            if($post_data['service_head_id'] != '')
            {
                $ipd_service->where(['service_head_id'=>$post_data['service_head_id']]);
                $opd_service->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id'] != '')
            {
                $ipd_service->where(['service_master_id'=>$post_data['service_master_id']]);
                $opd_service->where(['service_master_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $ipd_service->where(['service_type'=>$post_data['patient_type']]);
                $opd_service->where(['service_type'=>$post_data['patient_type']]);
            }
            if($post_data['opd_ipd_module'] == 'opd')
            {
                $opd_service_qry = $opd_service->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray(); 
                $ipd_service_qry = array();
            }
            if($post_data['opd_ipd_module'] == 'ipd')
            {
                $ipd_service_qry = $ipd_service->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
                $opd_service_qry = array();
            }
            if($post_data['opd_ipd_module'] == null)
            {
                $ipd_service_qry = $ipd_service->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
                $opd_service_qry = $opd_service->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray(); 
            }
            // dd($opd_service_qry);
            $results = array_merge(@$ipd_service_qry,@$opd_service_qry);
            // dd($post_data);
            return view('reports/mrd/ent_opd/histo_cyto_register',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ent_opd/histo_cyto_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function oncology_clinic(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = OPD_Consultation::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['opid'] != '')
            {
                $query->where(['op_id'=>$post_data['opid']]);
            }
            if($post_data['uhid'] != '')
            {
                $query->where(['member_code'=>$post_data['uhid']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('reports/mrd/ent_opd/opd_register',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ent_opd/opd_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function Speech_language_therapy(Request $request)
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
            
            return view('reports/mrd/ent_opd/Speech_language_therapy',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('reports/mrd/ent_opd/Speech_language_therapy',['results'=>$results,'page_data'=>$page_data]);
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
            return view('ot/surgery_report',['results'=>$results,'page_data'=>$page_data, 'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('reports/mrd/ent_opd/minor_ot_register',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function audiometry_register(Request $request)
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
            
            return view('reports/mrd/ent_opd/Speech_language_therapy',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('reports/mrd/ent_opd/Speech_language_therapy',['results'=>$results,'page_data'=>$page_data]);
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
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_request_against_issue_cart::query();
            if($post_data['item_id'] != '')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            if($post_data['intra_store_id'] != '')
            {
                $query->where(['intra_store_id'=>$post_data['intra_store_id']]);
            }
            $results = $query->whereDate('created_at','>=',$from_date)->whereDate('created_at','<=',$to_date)->orderBy('id','ASC')->get();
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
}
