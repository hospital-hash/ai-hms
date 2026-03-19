<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\HospitalController as HospiController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{
    HospitalReceiptCancel
};
use App\Models\Hospital\Hospital_opd_ipd_write_off;
use DB;

class HospitalController extends Controller
{
    function receipt_cancel_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($postData['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($postData['to_date']));
          
            $query = HospitalReceiptCancel::query();
            if($postData['receipt_type'] != '')
            {
                $query->where(['service_type'=>$postData['receipt_type']]);
            }
            if($postData['cancel_receipt_no'] != '')
            {
                $query->where(['cancelation_no'=>$postData['cancel_receipt_no']]);
            }
            $page_data['results'] = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('admin/reports/hospital/receipt_cancel_report',['page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            return view('admin/reports/hospital/receipt_cancel_report',['page_data'=>$page_data]);
        }
    }
    function bill_clearance_transaction(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($postData['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($postData['to_date']));
          
            $query = DB::table('hospital_opd_ipd_write_offs as wo')
            ->select([
                'wo.id',
                'wo.module',
                'wo.uhid',
                'wo.opid_ipid',
                'wo.company_id',
                'wo.write_off_amt',
                'wo.out_standing_amount',              
                'wo.payment_receive',
                'wo.tds_percent',
                'wo.tds_amount',
                'wo.created_by_name',

                // TPA Tracker fields (only active record)
                'tpa.caseId',
                'tpa.claimId',
            ])
            ->leftJoin('mediclaim_tpa_trackers as tpa', function ($join) {
                $join->on('tpa.ipid', '=', 'wo.opid_ipid')
                     ->where('tpa.cancel_status', '=', 0); // Only active TPA record
            })->whereBetween('wo.created_at',[$from_date,$to_date]);
            $page_data['results'] = $query->orderBy('id','DESC')->get();
            return view('admin/reports/hospital/bill_clearance_transaction',['page_data'=>$page_data,'post_data'=>$postData]);
        }
        else
        {
            return view('admin/reports/hospital/bill_clearance_transaction',['page_data'=>$page_data]);
        }
    }
    function opd_ipd_department_wise_billing_head(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($postData['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($postData['to_date']));
            
            $departments = DB::table('hospital_sub_departments');
            if($postData['department_id'] != '')
            {
                $departments->where(['id'=>$postData['department_id']]);
            }
            $departments = $departments->where(['status'=>1])->get();
            $billing_heads = DB::table('billing_head_masters')->where('status',1)->get();
            $opd_results = [];
            foreach($departments as $opd_department)
            {
                ########## opd calculation goes here ##########
                #####  get opd patients
                $opd_cunsults = DB::table('opd_consultations')->select('id','department_id')->where(['department_id'=>$opd_department->id])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $total_opd_patient=0;
                foreach($opd_cunsults as $opd_cunsult)
                {
                    $total_opd_patient++;
                }
                #####  get opd services
                $opd_services_results = [];
                foreach($billing_heads as $opd_billing_head)
                {
                    $opd_services = DB::table('opd_service_carts')
                                ->select('opd_service_carts.billing_head_id as cart_billing_head_id','opd_service_charge',
                                
                                'opd_consultations.department_id as conslt_department_id')
                                ->join('opd_consultations','opd_service_carts.opid','=','opd_consultations.op_id')
                                ->where(['opd_consultations.department_id'=>$opd_department->id])
                                ->where(['opd_service_carts.billing_head_id'=>$opd_billing_head->id])
                                ->whereBetween('opd_service_carts.created_at',[$from_date,$to_date])
                                ->get();
                    $opd_service_amount=0;
                    foreach($opd_services as $opd_service)
                    {
                        $opd_service_amount += @$opd_service->opd_service_charge;
                    }
                    $opd_services_results[] = [
                        'billing_head_id' => $opd_billing_head->id,
                        'billing_head_name' => $opd_billing_head->name,
                        'total_service_amount' => $opd_service_amount,

                    ];
                }
                if($total_opd_patient>0)
                {
                    $opd_results[] = [
                    'department_id'=>$opd_department->id,
                    'department_name'=>$opd_department->name,
                    'total_patient_count'=> $total_opd_patient,
                    'service_cart_details' => $opd_services_results,
                    ];
                }
                

            }
            foreach($departments as $ipd_department)
            {
                ########## ipd calculation goes here ##########
                #####  get ipd patients
                $ipd_cunsults = DB::table('ipd_consultations')->select('id','department_id')->where(['department_id'=>$ipd_department->id])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $total_ipd_patient=0;
                foreach($ipd_cunsults as $ipd_cunsult)
                {
                    $total_ipd_patient++;
                }
                #####  get ipd services
                $ipd_services_results = [];
                foreach($billing_heads as $ipd_billing_head)
                {
                    $ipd_services = DB::table('ipd_service_carts')
                                ->select('ipd_service_carts.billing_head_id as cart_billing_head_id','ipd_service_charge',
                                
                                'ipd_consultations.department_id as conslt_department_id')
                                ->join('ipd_consultations','ipd_service_carts.ipid','=','ipd_consultations.ip_id')
                                ->where(['ipd_consultations.department_id'=>$ipd_department->id])
                                ->where(['ipd_service_carts.billing_head_id'=>$ipd_billing_head->id])
                                ->whereBetween('ipd_service_carts.created_at',[$from_date,$to_date])
                                ->get();
                    $ipd_service_amount=0;
                    foreach($ipd_services as $ipd_service)
                    {
                        $ipd_service_amount += @$ipd_service->ipd_service_charge;
                    }
                    $ipd_services_results[] = [
                        'billing_head_id' => $ipd_billing_head->id,
                        'billing_head_name' => $ipd_billing_head->name,
                        'total_service_amount' => $ipd_service_amount,

                    ];
                }
                ##### get ipd pharmacy
                $ipd_ph_carts = DB::table('ph_intra_store_issue_to_patient_carts')
                                ->select('sale_item_amount','discount_type','sale_item_amount','discount_type_amt','item_type_id')
                                ->join('ipd_consultations','ph_intra_store_issue_to_patient_carts.ip_id','=','ipd_consultations.ip_id')
                                ->where(['ipd_consultations.department_id'=>$ipd_department->id])
                                ->whereBetween('ph_intra_store_issue_to_patient_carts.created_at',[$from_date,$to_date])
                                ->get();
                $totalIpdPhAmt = 0; $totalIpdPharamcyDiscount = 0; $total_ipd_pharmacy_implant_charge=0;
                $total_pharmacy_implant_discount_amt = 0;
                foreach($ipd_ph_carts as $ph_intra_store_issue_to_patient_cart)
                {
                    //////////  calculate total pharmacy bill amount
                    $totalIpdPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                    {
                        $ipdPhdiscountAmt = 0;//($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                        $totalIpdPharamcyDiscount += $ipdPhdiscountAmt;
                    }
                    ///////////  calculate pharmacy implant charges
                    if($ph_intra_store_issue_to_patient_cart->item_type_id==6)
                    {   
                        $total_ipd_pharmacy_implant_charge += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                        if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                        {
                            $pharmacy_implant_discount_amt = 0;//($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                            $total_pharmacy_implant_discount_amt += $pharmacy_implant_discount_amt;
                        }
                    }
                }
                if($total_ipd_patient>0)
                {
                    $ipd_results[] = [
                        'department_id'=>$ipd_department->id,
                        'department_name'=>$ipd_department->name,
                        'total_patient_count'=> $total_ipd_patient,
                        'service_cart_details' => $ipd_services_results,
                        'total_pharmacy_amount' => $totalIpdPhAmt - $total_ipd_pharmacy_implant_charge,
                        'total_pharmacy_implant_amount' => $total_ipd_pharmacy_implant_charge,
                    ];
                }
                
            }
            return view('admin/reports/hospital/opd_ipd_department_wise_billing_head',['page_data'=>$page_data,'post_data'=>$postData,'opd_results'=>$opd_results,'ipd_results'=>$ipd_results]);
        }
        else
        {
            return view('admin/reports/hospital/opd_ipd_department_wise_billing_head',['page_data'=>$page_data]);
        }
    }
}
