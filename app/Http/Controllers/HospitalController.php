<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Hospital_transaction;
use App\Models\IPD\IPD_transaction;
use App\Models\OPD\OPD_Consultation;
use App\Models\OPD\OPD_transaction;
use App\Models\OPD\OPD_Service;
use App\Models\OPD\OPD_Service_cart;
use App\Models\IPD\IPD_Consultation;
use App\Models\IPD\IPD_pharmacy_transaction;
use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_service_cart;
use App\Models\Doctor_transaction;
use App\Models\Referral_transaction;
use App\Models\Request_sample_collection;
use App\Models\HospitalServiceTransaction;
use App\Models\Hospital\Hospital_opd_ipd_write_off;
use App\Models\Hospital_discount_approval;
use App\Models\Admin\Hospital_pharmacy_discount_approval;
use Mail;

use App\Models\Diagnostic\{
    Diagnostic_reporting,
    Diagnostic_reporting_cart,
};
use App\Models\Laboratory\{
    Lab_sample_collection,
    Lab_sample_collection_cart,
};
use App\Models\Hospital\{
    HospitalReceipt
};


use QRCode;
use DB;
use Illuminate\Support\Str;
error_reporting(0);
class HospitalController extends Controller
{
    private $uuid;
    function __construct()
    {
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    function hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid_opid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks, $billNo='')
    {
        $ins_db = new Hospital_transaction;
        $ins_db->user_id = Auth()->User()->id;
        $ins_db->user_name = Auth()->User()->name;
        $ins_db->order_id = time().Auth()->User()->id;
        $ins_db->order_receipt_no = $order_receipt_no;
        $ins_db->department_id = $department_id;
        $ins_db->uhid = $uhid;
        $ins_db->ipid_opid = $ipid_opid;
        $ins_db->order_mode = $order_mode;
        $ins_db->order_type = $order_type;
        $ins_db->transacton_type = $transaction_type;
        $ins_db->credit = $credit;
        $ins_db->debit = $debit;
        $ins_db->balance = $balance;
        $ins_db->payment_mode = $payment_mode;
        $ins_db->bank_id = $bank_id;
        $ins_db->cheque_date = $cheque_date;
        $ins_db->check_number = $check_number;
        $ins_db->online_payment_type_id = $online_payment_type_id;
        $ins_db->online_card_number = $online_card_number;
        $ins_db->online_bank_id = $online_bank_id;
        $ins_db->online_reference_no = $online_reference_no;
        $ins_db->remarks = $remarks;
        $ins_db->timestamp = ($billNo) ? $billNo : time();
        $ins_db->save();
    }
    function user_hospital_wallet($balance)
    {
        DB::table('users')->where(['id'=>Auth()->User()->id])->update(['hospital_wallet_balance'=>$balance]);
    }
    function get_user_list_by_name(Request $request)
    {
        $results = DB::table('users')->where(['status'=>1])->where("name","like","%".$request->username."%")->orderBy('name','asc')->get();
        $output .= '
        <div style="height:300px;width: 317px;position: absolute; z-index: 2; background: #fff; overflow: scroll; ">';
        foreach($results as $result)
        {
            if($request->source=='scrubNurse')
            {
                $dataUrl = url('ot/ot-surub-nurse-user-id-session-data');
                $output .= '
                <div class="search_suggestion" style="margin:10px;">
                    <a href="javascript:void(0)" id="surub_nurse_user_id" data-url="'.$dataUrl.'" data-send_type="add"
                    data-id="'.$result->id.'" 
                    data-name="'.$result->name.'"
                > '.$result->name.'</a>
                </div>';
            }
            else if($request->source=='circulatory')
            {
                $dataUrl = url('ot/ot-circulatory-user-id-session-data');
                $output .= '
                <div class="search_suggestion" style="margin:10px;">
                    <a href="javascript:void(0)" id="circulatory_user_id" data-url="'.$dataUrl.'" data-send_type="add"
                    data-id="'.$result->id.'" 
                    data-name="'.$result->name.'"
                > '.$result->name.'</a>
                </div>';
            }
            else if($request->source=='ottechnician')
            {
                $dataUrl = url('ot/ot-technical-user-id-session-data');
                $output .= '
                <div class="search_suggestion" style="margin:10px;">
                    <a href="javascript:void(0)" id="technical_user_id" data-url="'.$dataUrl.'" data-send_type="add"
                    data-id="'.$result->id.'" 
                    data-name="'.$result->name.'"
                > '.$result->name.'</a>
                </div>';
            }
            else
            {
                $output .= '
                <div class="search_suggestion" style="margin:10px;">
                    <a href="javascript:void(0)" id="user_details_by_name" class="user_details_by_name" 
                    data-id="'.$result->id.'" 
                    data-name="'.$result->name.'"
                > '.$result->name.'</a>
                </div>';
            }
        }
        
        $output .= '</div>';
        echo $output;
    }
    function user_hospital_balance($payment_mode, $transaction_type, $paid_amount)
    {
        
        if($transaction_type=='credit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance + $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash + $paid_amount;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total + $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash + $paid_amount;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection + $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance + $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque + $paid_amount;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total + $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque + $paid_amount;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection + $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance + $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online + $paid_amount;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total + $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online + $paid_amount;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection + $paid_amount;
            }
            if($payment_mode == 'UPI')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance + $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_upi'] = Auth()->User()->hospital_upi + $paid_amount;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total + $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_upi'] = Auth()->User()->hospital_total_upi + $paid_amount;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection + $paid_amount;
            }
        }
        if($transaction_type=='debit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance - $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash - $paid_amount;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total - $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash - $paid_amount;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection - $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance - $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque - $paid_amount;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total - $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque - $paid_amount;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection - $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance - $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online - $paid_amount;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total - $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online - $paid_amount;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection - $paid_amount;
            }
            if($payment_mode == 'UPI')
            {
                $dbUp['hospital_wallet_balance'] = Auth()->User()->hospital_wallet_balance - $paid_amount;
                $dbUp['hospital_cash'] = Auth()->User()->hospital_cash;
                $dbUp['hospital_cheque'] = Auth()->User()->hospital_cheque;
                $dbUp['hospital_online'] = Auth()->User()->hospital_online;
                $dbUp['hospital_upi'] = Auth()->User()->hospital_upi - $paid_amount;
                $dbUp['hospital_total'] = Auth()->User()->hospital_total - $paid_amount;
                $dbUp['hospital_total_cash'] = Auth()->User()->hospital_total_cash ;
                $dbUp['hospital_total_cheque'] = Auth()->User()->hospital_total_cheque;
                $dbUp['hospital_total_online'] = Auth()->User()->hospital_total_online;
                $dbUp['hospital_total_upi'] = Auth()->User()->hospital_total_upi - $paid_amount;
                $dbUp['hospital_total_collection'] = Auth()->User()->hospital_total_collection - $paid_amount;
            }
        }
        DB::table('users')->where(['id'=>Auth()->User()->id])->update($dbUp);
    }
    static function get_ipd_consultation($ipid,$uhid)
    {
        return IPD_Consultation::select('member_code','ip_id','ipd_wallet_balance','department_id','ipd_pharmacy_wallet_balance','ipd_discount_percent','ipd_discount_amount','total_ipd_payment','total_ipd_refund','appointment_number','company_id')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
    }
    static function get_ipd_packages_by_uhid_ipid($ipid,$uhid)
    {
        $packages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->orderBy('billing_head_master_name')->where('status','!=',2)->get()->toArray();
        $response = [
            'packages' => $packages,
        ];
        return $response;
    }
    static function get_ipd_ot_charge_post_by_uhid_ipid($ipid,$uhid)
    {
        $data = DB::table('ot_charge_posts')->where(['uhid'=>$uhid, 'ipid_opid'=>$ipid])->where('status','!=',2)->get()->toArray();
        $response = [
            'data' => $data,
        ];
        return $response;
    }

    static function get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid)
    {
        $result = DB::table('ipd_consultations')->select('id','member_code','ip_id','ipd_discount_amount','write_of_amount')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $manualServices = \App\Models\IPD\IpdManualService::getCartitemByipid($result->id);
        // get ipd service cart transactions
        $service_carts = DB::table('ipd_service_carts')->select('uhid','ipid','service_charge','ipd_service_charge','discount_percent')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
        ##########  list of ipd package bookings
        $packages = DB::table('ipd_tpa_pacakage_carts')->select('package_price','uhid','ipid','discount_amount')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->orderBy('billing_head_master_name')->where('status','!=',2)->get();
        // get ipd ot charge transactions
        $otCharges = DB::table('ot_charge_posts')->select('ot_post_id','uhid','ipid_opid','status','service_master_name','discount_amount')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
        $otReqBooking = DB::table('ot_request_ot_bookings')->select('surgon_doctor_code','members.first_name','members.middle_name','members.last_name')->join('members','ot_request_ot_bookings.surgon_doctor_code','=','members.member_code')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid])->whereIn('ot_request_ot_bookings.status',[1,2])->first();
        // get ipd pharmacy bill amount 
        $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','sale_item_amount','discount_type_amt','item_type_id')->where(['ip_id'=>$ipid,'uh_id'=>$uhid])->get();
        // get ipd transaction credit amount
        $ipdTransaction_credit = DB::table('ipd_transactions')->select('credit_amount','uhid','ipid','transaction_type')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
        // get ipd transaction debit amount
        $ipdTransaction_debit = DB::table('ipd_transactions')->select('debit_amount','uhid','ipid')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
        // get ipd transaction details
        $ipd_trxns= DB::table('ipd_transactions')->select('reason','debit_amount','tds_percnet','credit_amount','payment_mode')->where(['ipid'=>$ipid,'uhid'=>$uhid,'status'=>1])->get();
        ########## get package exclution results
        // tpa bill service cart
        $tpa_tracker_service_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$result->ip_id,'service_type'=>'service','service_by'=>'ipd'])->get();
        // tpa bill pharmacy cart
        $tpa_tracker_pharmacy_carts = DB::table('mediclaim_tpa_tracker_phamacy_carts')->select('sale_item_amount')->where(['ipid'=>$result->ip_id,'service_by'=>'ipd'])->get();

        $tpa_tracker_ot_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$result->ip_id,'service_type'=>'ot','service_by'=>'ipd'])->get();

        $phSale = DB::table('ph_sales')
                    ->where('opid_ipid', $result->ip_id)
                    ->selectRaw('
                        SUM(COALESCE(discount_amt,0))   AS total_discount,
                        SUM(COALESCE(base_price,0))     AS total_base_price,
                        SUM(COALESCE(tax_amount,0))     AS total_tax,
                        SUM(COALESCE(payable_amount,0)) AS total_payable,
                        SUM(COALESCE(collect_amt,0))    AS total_collect,
                        SUM(COALESCE(paid_amt,0))       AS total_paid,
                        SUM(COALESCE(round_of,0))       AS total_round_off
                    ')
                    ->first();

        $tpa_tracker_cart_total_amount = 0;
        foreach($tpa_tracker_service_carts as $tpa_tracker_service_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_service_cart->ipd_service_charge;
        }
        foreach($tpa_tracker_pharmacy_carts as $tpa_tracker_pharmacy_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_pharmacy_cart->sale_item_amount;
        }
        foreach($tpa_tracker_ot_carts as $tpa_tracker_ot_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_ot_cart->ipd_service_charge;
        }
        // loop for ipd transactions
        $total_refund_amt = 0; $totalCashAmount = 0;
        foreach($ipd_trxns as $ipd_trxn)
        {
            if($ipd_trxn->payment_mode=='Cash')
            {
                $totalCashAmount += $ipd_trxn->credit_amount;
            }
            $refund_amt = ($ipd_trxn->reason=='Refund Balance') ?  $ipd_trxn->debit_amount : 0;
            $tds_credit_amount = ($ipd_trxn->credit_amount * $ipd_trxn->tds_percnet)/100;
             
             $total_refund_amt += (float) $refund_amt;
             $total_tds_credit_amount += (float) $tds_credit_amount;
            #$total_refund_amt += $refund_amt;
            #$total_tds_credit_amount += $tds_credit_amount;            
        }
        // loop for ipd pharmacy transaction
        $totalPhAmt = 0; $totalPharamcyDiscount = 0; $total_pharmacy_implant_charge=0;
        foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
        {
            //////////  calculate total pharmacy bill amount
            $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
            if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
            {
                $ipdPhdiscountAmt = ((float) $ph_intra_store_issue_to_patient_cart->sale_item_amount * (float) $ph_intra_store_issue_to_patient_cart->discount_type_amt) / 100;

                #$ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                $totalPharamcyDiscount += $ipdPhdiscountAmt;
            }
            ///////////  calculate pharmacy implant charges
            if($ph_intra_store_issue_to_patient_cart->item_type_id==6)
            {   
                $total_pharmacy_implant_charge += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                {
                    $pharmacy_implant_discount_amt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                    $total_pharmacy_implant_discount_amt += $pharmacy_implant_discount_amt;
                }
            }
        }
        // loop for ipd service transactions
        $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0; $total_ipd_service_charge = 0;
        foreach($service_carts as $service_cart)
        {
            $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
            $totalSchemeDiscount += $schemeDiscountAmt;
            $total_charge += $service_cart->service_charge;
            $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
            $total_service_discount += $service_discount_amt;
            $total_ipd_service_charge  += $service_cart->service_charge;
        }
        // loop for ipd package transactions
        $totalPackageCharge = 0; $total_group_package_charge = 0;
        foreach($packages as $package)
        {
            $totalPackageCharge += $package->package_price;
            $totalPackageDiscount += $package->discount_amount;
            $total_group_package_charge  += $package->package_price;
        }
        // loop for ipd ot transactions
        $totalOtCharge = 0; $totalOtDiscount = 0;
        foreach($otCharges as $otCharge)
        {
            $totalOtDiscount += $otCharge->discount_amount;
            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount','ot_service_name')->where(['ot_post_id'=>$otCharge->ot_post_id,'uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
            foreach($otChargeCarts as $otChargeCart)
            {
                $totalOtCharge += $otChargeCart->ot_service_charge_amount;
            }
        }
        $tpa_tracker = DB::table('mediclaim_tpa_trackers')->select('approved_amount')->where(['ipid'=>$ipid,'final_submit'=>'final_submit','cancel_status'=>0])->first();        
        if($tpa_tracker==true)
        {
            $tpa_tracker_approved_amount = $tpa_tracker->approved_amount;
        }
        else
        {
            $tpa_tracker_approved_amount = 0;
        }
        foreach($manualServices as $mCart)
        {
            $totalManualServiceCharge += $mCart->service_charge*$mCart->quantity;
        }
        ################  final ipd billing information ###############
        $tpa_tracker_approved_amount = preg_replace('/[^0-9]/', '',$tpa_tracker_approved_amount);

        $total_tds_credit_amount = $total_tds_credit_amount;
        $totalWriteOfAmount = $result->write_of_amount;
        $totalPackageCharge = $totalPackageCharge;
        $totalPackageDiscount = $totalPackageDiscount;
        $totalPackageChargeAfterDiscount = $totalPackageCharge - $totalPackageDiscount;
        $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
        $totalHospitalServiceCharge = $total_charge + $totalOtCharge + $totalManualServiceCharge;
        $totalHospitalDiscount = $result->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
        $totalPharmacyCharge = $totalPhAmt;
        $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
        $totalHospitalChargeAfterDiscount = round($totalHospitalServiceCharge) - round($totalHospitalDiscount);
        $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
        $totalImplantChargeAfterDiscount = $total_pharmacy_implant_charge - $total_pharmacy_implant_discount_amt;
        $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
        $finalAmountForTpa = $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
        // 30/04/2024: as per sandeep sir, agar approval amount jada hai to phir uspe discount, refund, payment allow nahi hoga. jo approval amount hai vahi bill amount rahega.
        if($tpa_tracker==true)
        {
            // if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
            // {
            //     $totalNetCharge = $tpa_tracker_approved_amount;
            // }
            // else
            // {
            //     $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
            // }
            // $total_tds_credit_amount = $total_tds_credit_amount;;
            // $totalPaidAmount = $ipdTransaction_credit;
            // $totalRefundAmount = $ipdTransaction_debit;
            // // $patientBalanceAMount = $totalNetCharge;
            // // $totalDueAmount = round($totalNetCharge);
            // // 01/06/2024 as per sandeep sir paid amount discount amount will be added in tpa bill amount
            // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            ##########  as per sandeep sir new condition are applied from 17/06/2024 ########## old condition
            // $totalPaidAmount = $ipdTransaction_credit;
            // $totalRefundAmount = $ipdTransaction_debit;
            // if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
            // {
            //     $totalNetCharge = $tpa_tracker_approved_amount + $totalRefundAmount - $totalPaidAmount;
            // }
            // else
            // {
            //     $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount + $totalRefundAmount - $totalPaidAmount;
            // }
            // $total_tds_credit_amount = $total_tds_credit_amount;;
            // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // if($totalNetCharge > $tpa_tracker_approved_amount)
            // {
            //     $totalDueAmount = $totalNetCharge;
            // }
            // else
            // {
            //     $totalDueAmount = $tpa_tracker_approved_amount;
            // }
            ###################### 12/07/2024 new condition ##################
            ##########  as per sandeep sir new condition are applied from 12/07/2024 ##########
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            if(round($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount) >= $tpa_tracker_approved_amount)
            {
                //$totalNetCharge = $tpa_tracker_approved_amount + $totalRefundAmount - $totalPaidAmount;
                //$totalNetCharge = $tpa_tracker_approved_amount;
                $totalNetCharge = $finalAmountForTpa;
            }
            else
            {
                //$totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount + $totalRefundAmount - $totalPaidAmount;
                //$totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
                $totalNetCharge = $totalNetCharge;
            }
            $total_tds_credit_amount = $total_tds_credit_amount;;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = $totalNetCharge  + $totalRefundAmount - $totalPaidAmount - $totalWriteOfAmount;
            // if($totalNetCharge > $tpa_tracker_approved_amount)
            // {
            //     $totalDueAmount = $totalNetCharge  + $totalRefundAmount - $totalPaidAmount;
            // }
            // else
            // {
            //     $totalDueAmount = $tpa_tracker_approved_amount;
            // }
        }
        else
        {
            // new condition added by sandeep sir 01/22/2025 for hospital this condition will be not added in tpa
            if($finalAmountForTpa > $totalNetCharge)
            {
                $totalNetCharge = $finalAmountForTpa;
             }
            else
            {
                $totalNetCharge =  $totalNetCharge;
            }
            //$totalNetCharge = $totalNetCharge;
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        }
        // 11/02/2023/ new condition add as per sandeep sir as per requirement 2023 patient excel list: KAN-13
        if ($totalDueAmount >= -5 && $totalDueAmount < 0) {
            $totalDueAmount = 0;
        } else {
            $totalDueAmount = $totalDueAmount;
        }
        // if($totalNetCharge > ($totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount))
        // {
        //     $totalNetCharge = $totalNetCharge + $tpa_tracker_cart_total_amount;
        // }
        // else
        // {
        //     $totalNetCharge = $totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount;
        // }
        #####################################################################################################
        // $totalPaidAmount = $ipdTransaction_credit;
        // $totalRefundAmount = $ipdTransaction_debit;
        // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
        // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        
        $response = [
            'totalTpaTrackerApproveAmount' => round($totalTpaTrackerApproveAmount),
            'totalHospitalServiceCharge' => round($totalHospitalServiceCharge),
            'totalHospitalDiscount' => round($totalHospitalDiscount),
            'totalPharmacyCharge' => round($totalPharmacyCharge),
            'totalPharmacyDiscountAmt' => round($totalPharmacyDiscountAmt),
            'total_pharmacy_implant_charge'=>round($total_pharmacy_implant_charge),
            'total_pharmacy_implant_discount_amt'=>round($total_pharmacy_implant_discount_amt),
            'totalHospitalChargeAfterDiscount' => round($totalHospitalChargeAfterDiscount),
            'totalPharmacyChargeAfterDiscount' => $totalPharmacyChargeAfterDiscount,
            'totalImplantChargeAfterDiscount' => round($totalImplantChargeAfterDiscount),
            'totalNetCharge' => round($totalNetCharge),
            'totalPaidAmount' => round($totalPaidAmount - $total_tds_credit_amount),
            'totalTdsAmount' => round($total_tds_credit_amount),
            'totalRefundAmount' => round($totalRefundAmount),
            'patientBalanceAMount' => round($patientBalanceAMount),
            'totalDueAmount' => round($totalDueAmount),
            'totalPackageCharge' => round($totalPackageCharge),
            'totalPackageDiscount' => round($totalPackageDiscount),
            'totalPackageChargeAfterDiscount' => round($totalPackageChargeAfterDiscount),
            'write_of_amount'=> round($totalWriteOfAmount),
            'totaltdsamount' => round($total_tds_credit_amount),
            'totalCashAmount' => round($totalCashAmount),
            'ot_status' => count($otCharges),
            'otReqBooking' => $otReqBooking,
            'phSaleTransactions' => [
                'total_discount' => $phSale->total_discount ?? 0,
                'total_base_price' => $phSale->total_base_price ?? 0,
                'total_tax' => $phSale->total_tax ?? 0,
                'total_payable' => $phSale->total_payable ?? 0,
                'total_collect' => $phSale->total_collect ?? 0,
                'total_paid' => $phSale->total_paid ?? 0,
                'total_round_off' => $phSale->total_round_off ?? 0,    
            ],
        ];
        return $response;
    }
    static function modified_get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid)
    {
        $result = DB::table('ipd_consultations')->select('member_code','ip_id','ipd_discount_amount','write_of_amount')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        // get ipd service cart transactions
        $service_carts = DB::table('ipd_service_carts')->select('uhid','ipid','service_charge','ipd_service_charge','discount_percent')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
        ##########  list of ipd package bookings
        $packages = DB::table('ipd_tpa_pacakage_carts')->select('package_price','uhid','ipid','discount_amount')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->orderBy('billing_head_master_name')->where('status','!=',2)->get();
        // get ipd ot charge transactions
        $otCharges = DB::table('ot_charge_posts')->select('ot_post_id','uhid','ipid_opid','status','service_master_name','discount_amount')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
        // get ipd pharmacy bill amount 
        $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','sale_item_amount','discount_type_amt','item_type_id')->where(['ip_id'=>$ipid,'uh_id'=>$uhid])->get();
        // get ipd transaction credit amount
        $ipdTransaction_credit = DB::table('ipd_transactions')->select('credit_amount','uhid','ipid','transaction_type')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
        // get ipd transaction debit amount
        $ipdTransaction_debit = DB::table('ipd_transactions')->select('debit_amount','uhid','ipid')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
        // get ipd transaction details
        $ipd_trxns= DB::table('ipd_transactions')->select('reason','debit_amount','tds_percnet','credit_amount')->where(['ipid'=>$ipid,'uhid'=>$uhid,'status'=>1])->get();
        ########## get package exclution results
        // tpa bill service cart
        $tpa_tracker_service_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$result->ip_id,'service_type'=>'service','service_by'=>'ipd'])->get();
        // tpa bill pharmacy cart
        $tpa_tracker_pharmacy_carts = DB::table('mediclaim_tpa_tracker_phamacy_carts')->select('sale_item_amount')->where(['ipid'=>$result->ip_id,'service_by'=>'ipd'])->get();

        $tpa_tracker_cart_total_amount = 0;
        foreach($tpa_tracker_service_carts as $tpa_tracker_service_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_service_cart->ipd_service_charge;
        }
        foreach($tpa_tracker_pharmacy_carts as $tpa_tracker_pharmacy_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_pharmacy_cart->sale_item_amount;
        }
        // loop for ipd transactions
        $total_refund_amt = 0;
        foreach($ipd_trxns as $ipd_trxn)
        {
            $refund_amt = ($ipd_trxn->reason=='Refund Balance') ?  $ipd_trxn->debit_amount : 0;
            $tds_credit_amount = ($ipd_trxn->credit_amount * $ipd_trxn->tds_percnet)/100;

            $total_refund_amt += $refund_amt;
            $total_tds_credit_amount += $tds_credit_amount;            
        }
        // loop for ipd pharmacy transaction
        $totalPhAmt = 0; $totalPharamcyDiscount = 0; $total_pharmacy_implant_charge=0;
        foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
        {
            //////////  calculate total pharmacy bill amount
            $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
            if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
            {
                $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                $totalPharamcyDiscount += $ipdPhdiscountAmt;
            }
            ///////////  calculate pharmacy implant charges
            if($ph_intra_store_issue_to_patient_cart->item_type_id==6)
            {   
                $total_pharmacy_implant_charge += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                {
                    $pharmacy_implant_discount_amt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                    $total_pharmacy_implant_discount_amt += $pharmacy_implant_discount_amt;
                }
            }
        }
        // loop for ipd service transactions
        $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0; $total_ipd_service_charge = 0;
        foreach($service_carts as $service_cart)
        {
            $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
            $totalSchemeDiscount += $schemeDiscountAmt;
            $total_charge += $service_cart->service_charge;
            $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
            $total_service_discount += $service_discount_amt;
            $total_ipd_service_charge  += $service_cart->service_charge;
        }
        // loop for ipd package transactions
        $totalPackageCharge = 0; $total_group_package_charge = 0;
        foreach($packages as $package)
        {
            $totalPackageCharge += $package->package_price;
            $totalPackageDiscount += $package->discount_amount;
            $total_group_package_charge  += $package->package_price;
        }
        // loop for ipd ot transactions
        $totalOtCharge = 0; $totalOtDiscount = 0;
        foreach($otCharges as $otCharge)
        {
            $totalOtDiscount += $otCharge->discount_amount;
            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount','ot_service_name')->where(['ot_post_id'=>$otCharge->ot_post_id,'uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
            foreach($otChargeCarts as $otChargeCart)
            {
                $totalOtCharge += $otChargeCart->ot_service_charge_amount;
            }
        }
        $tpa_tracker = DB::table('mediclaim_tpa_trackers')->select('approved_amount')->where(['ipid'=>$ipid,'final_submit'=>'final_submit','cancel_status'=>0])->first();        
        if($tpa_tracker==true)
        {
            $tpa_tracker_approved_amount = $tpa_tracker->approved_amount;
        }
        else
        {
            $tpa_tracker_approved_amount = 0;
        }
        
        ################  final ipd billing information ###############
        $total_tds_credit_amount = $total_tds_credit_amount;
        $totalWriteOfAmount = $result->write_of_amount;
        $totalPackageCharge = $totalPackageCharge;
        $totalPackageDiscount = $totalPackageDiscount;
        $totalPackageChargeAfterDiscount = $totalPackageCharge - $totalPackageDiscount;
        $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
        $totalHospitalServiceCharge = $total_charge + $totalOtCharge;
        $totalHospitalDiscount = $result->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
        $totalPharmacyCharge = $totalPhAmt;
        $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
        $totalHospitalChargeAfterDiscount = round($totalHospitalServiceCharge) - round($totalHospitalDiscount);
        $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
        $totalImplantChargeAfterDiscount = $total_pharmacy_implant_charge - $total_pharmacy_implant_discount_amt;
        $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
        $finalAmountForTpa = $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
        // 30/04/2024: as per sandeep sir, agar approval amount jada hai to phir uspe discount, refund, payment allow nahi hoga. jo approval amount hai vahi bill amount rahega.
        if($tpa_tracker==true)
        {
            // if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
            // {
            //     $totalNetCharge = $tpa_tracker_approved_amount;
            // }
            // else
            // {
            //     $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
            // }
            // $total_tds_credit_amount = $total_tds_credit_amount;;
            // $totalPaidAmount = $ipdTransaction_credit;
            // $totalRefundAmount = $ipdTransaction_debit;
            // // $patientBalanceAMount = $totalNetCharge;
            // // $totalDueAmount = round($totalNetCharge);
            // // 01/06/2024 as per sandeep sir paid amount discount amount will be added in tpa bill amount
            // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            ##########  as per sandeep sir new condition are applied from 17/06/2024 ########## old condition
            // $totalPaidAmount = $ipdTransaction_credit;
            // $totalRefundAmount = $ipdTransaction_debit;
            // if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
            // {
            //     $totalNetCharge = $tpa_tracker_approved_amount + $totalRefundAmount - $totalPaidAmount;
            // }
            // else
            // {
            //     $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount + $totalRefundAmount - $totalPaidAmount;
            // }
            // $total_tds_credit_amount = $total_tds_credit_amount;;
            // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // if($totalNetCharge > $tpa_tracker_approved_amount)
            // {
            //     $totalDueAmount = $totalNetCharge;
            // }
            // else
            // {
            //     $totalDueAmount = $tpa_tracker_approved_amount;
            // }
            ###################### 12/07/2024 new condition ##################
            ##########  as per sandeep sir new condition are applied from 12/07/2024 ##########
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            if(round($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount) >= $tpa_tracker_approved_amount)
            {
                //$totalNetCharge = $tpa_tracker_approved_amount + $totalRefundAmount - $totalPaidAmount;
                //$totalNetCharge = $tpa_tracker_approved_amount;
                $totalNetCharge = $finalAmountForTpa;
            }
            else
            {
                //$totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount + $totalRefundAmount - $totalPaidAmount;
                //$totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
                $totalNetCharge = $totalNetCharge;
            }
            $total_tds_credit_amount = $total_tds_credit_amount;;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = $totalNetCharge  + $totalRefundAmount - $totalPaidAmount;
            // if($totalNetCharge > $tpa_tracker_approved_amount)
            // {
            //     $totalDueAmount = $totalNetCharge  + $totalRefundAmount - $totalPaidAmount;
            // }
            // else
            // {
            //     $totalDueAmount = $tpa_tracker_approved_amount;
            // }
        }
        else
        {
            $totalNetCharge = $totalNetCharge;
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        }
        // if($totalNetCharge > ($totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount))
        // {
        //     $totalNetCharge = $totalNetCharge + $tpa_tracker_cart_total_amount;
        // }
        // else
        // {
        //     $totalNetCharge = $totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount;
        // }
        #####################################################################################################
        // $totalPaidAmount = $ipdTransaction_credit;
        // $totalRefundAmount = $ipdTransaction_debit;
        // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
        // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        
        $response = [
            'totalTpaTrackerApproveAmount' => round($totalTpaTrackerApproveAmount),
            'totalHospitalServiceCharge' => round($totalHospitalServiceCharge),
            'totalHospitalDiscount' => round($totalHospitalDiscount),
            'totalPharmacyCharge' => round($totalPharmacyCharge),
            'totalPharmacyDiscountAmt' => round($totalPharmacyDiscountAmt),
            'total_pharmacy_implant_charge'=>round($total_pharmacy_implant_charge),
            'total_pharmacy_implant_discount_amt'=>round($total_pharmacy_implant_discount_amt),
            'totalHospitalChargeAfterDiscount' => round($totalHospitalChargeAfterDiscount),
            'totalPharmacyChargeAfterDiscount' => $totalPharmacyChargeAfterDiscount,
            'totalImplantChargeAfterDiscount' => round($totalImplantChargeAfterDiscount),
            'totalNetCharge' => round($totalNetCharge),
            'totalPaidAmount' => round($totalPaidAmount - $total_tds_credit_amount),
            'totalTdsAmount' => round($total_tds_credit_amount),
            'totalRefundAmount' => round($totalRefundAmount),
            'patientBalanceAMount' => round($patientBalanceAMount),
            'totalDueAmount' => round($totalDueAmount),
            'totalPackageCharge' => round($totalPackageCharge),
            'totalPackageDiscount' => round($totalPackageDiscount),
            'totalPackageChargeAfterDiscount' => round($totalPackageChargeAfterDiscount),
            'write_of_amount'=> round($totalWriteOfAmount),
            'totaltdsamount' => round($total_tds_credit_amount),
        ];
        return $response;
    }
    static function get_ipd_current_ipd_bill_by_ipid_uhid($ipid,$uhid)
    {
        // $result = DB::table('ipd_consultations')->select('member_code','ip_id','ipd_discount_amount','write_of_amount')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $ipdConsultation = get_ipd_consultations_selected_row_by_ipid($ipid);
        $manualServices = \App\Models\IPD\IpdManualService::with(['carts'])->where([ 'ipd_consult_id' => $ipdConsultation->id, 'status' => 1])->first();
        // get ipd service cart transactions
        $service_carts = DB::table('ipd_service_carts')->select('uhid','ipid','service_charge','ipd_service_charge','discount_percent')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
        // get ipd ot charge transactions
        $otCharges = DB::table('ot_charge_posts')->select('ot_post_id','uhid','ipid_opid','status','service_master_name','discount_amount')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
        // get ipd pharmacy bill amount 
        $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','sale_item_amount','discount_type_amt','item_type_id')->where(['ip_id'=>$ipid,'uh_id'=>$uhid])->get();
        // loop for ipd pharmacy transaction
        $totalPhAmt = 0; $totalPharamcyDiscount = 0; $total_pharmacy_implant_charge=0;
        foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
        {
            //////////  calculate total pharmacy bill amount
            $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
            if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
            {
                $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                $totalPharamcyDiscount += $ipdPhdiscountAmt;
            }
            ///////////  calculate pharmacy implant charges
            if($ph_intra_store_issue_to_patient_cart->item_type_id==6)
            {   
                $total_pharmacy_implant_charge += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                {
                    $pharmacy_implant_discount_amt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                    $total_pharmacy_implant_discount_amt += $pharmacy_implant_discount_amt;
                }
            }
        }
        // loop for ipd service transactions
        $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0; $total_ipd_service_charge = 0;
        foreach($service_carts as $service_cart)
        {
            $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
            $totalSchemeDiscount += $schemeDiscountAmt;
            $total_charge += $service_cart->service_charge;
            $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
            $total_service_discount += $service_discount_amt;
            $total_ipd_service_charge  += $service_cart->service_charge;
        }
        // loop for ipd ot transactions
        $totalOtCharge = 0; $totalOtDiscount = 0;
        foreach($otCharges as $otCharge)
        {
            $totalOtDiscount += $otCharge->discount_amount;
            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount','ot_service_name')->where(['ot_post_id'=>$otCharge->ot_post_id,'uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
            foreach($otChargeCarts as $otChargeCart)
            {
                $totalOtCharge += $otChargeCart->ot_service_charge_amount;
            }
        }
        foreach($manualServices->carts as $mCart)
        {
            $totalManualServiceCharge = $mCart->service_charge*$mCart->quantity;
        }
        ################  final ipd billing information ###############
        $total_tds_credit_amount = $total_tds_credit_amount;
        $totalWriteOfAmount = $result->write_of_amount;
        $totalPackageCharge = $totalPackageCharge;
        $totalPackageDiscount = $totalPackageDiscount;
        $totalPackageChargeAfterDiscount = $totalPackageCharge - $totalPackageDiscount;
        $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
        $totalHospitalServiceCharge = $total_charge + $totalOtCharge + $totalManualServiceCharge;
        $totalHospitalDiscount = $result->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
        $totalPharmacyCharge = $totalPhAmt;
        $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
        $totalHospitalChargeAfterDiscount = round($totalHospitalServiceCharge) - round($totalHospitalDiscount);
        $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
        $totalImplantChargeAfterDiscount = $total_pharmacy_implant_charge - $total_pharmacy_implant_discount_amt;
        $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
        // 30/04/2024: as per sandeep sir, agar approval amount jada hai to phir uspe discount, refund, payment allow nahi hoga. jo approval amount hai vahi bill amount rahega.
        if($tpa_tracker==true)
        {
            if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
            {
                $totalNetCharge = 0;//$tpa_tracker_approved_amount;
            }
            else
            {
                $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
            }
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            $patientBalanceAMount = $totalNetCharge;
            $totalDueAmount = round($totalNetCharge);
        }
        else
        {
            $totalNetCharge = $totalNetCharge;
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        }
        // if($totalNetCharge > ($totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount))
        // {
        //     $totalNetCharge = $totalNetCharge + $tpa_tracker_cart_total_amount;
        // }
        // else
        // {
        //     $totalNetCharge = $totalPackageChargeAfterDiscount + $tpa_tracker_cart_total_amount;
        // }
        #####################################################################################################
        // $totalPaidAmount = $ipdTransaction_credit;
        // $totalRefundAmount = $ipdTransaction_debit;
        // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
        // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        
        $response = [
            'totalTpaTrackerApproveAmount' => round($totalTpaTrackerApproveAmount),
            'totalHospitalServiceCharge' => round($totalHospitalServiceCharge),
            'totalHospitalDiscount' => round($totalHospitalDiscount),
            'totalPharmacyCharge' => round($totalPharmacyCharge),
            'totalPharmacyDiscountAmt' => round($totalPharmacyDiscountAmt),
            'total_pharmacy_implant_charge'=>round($total_pharmacy_implant_charge),
            'total_pharmacy_implant_discount_amt'=>round($total_pharmacy_implant_discount_amt),
            'totalHospitalChargeAfterDiscount' => round($totalHospitalChargeAfterDiscount),
            'totalPharmacyChargeAfterDiscount' => $totalPharmacyChargeAfterDiscount,
            'totalImplantChargeAfterDiscount' => round($totalImplantChargeAfterDiscount),
            'totalNetCharge' => round($totalNetCharge),
            'totalPaidAmount' => round($totalPaidAmount - $total_tds_credit_amount),
            'totalTdsAmount' => round($total_tds_credit_amount),
            'totalRefundAmount' => round($totalRefundAmount),
            'patientBalanceAMount' => round($patientBalanceAMount),
            'totalDueAmount' => round($totalDueAmount),
            'totalPackageCharge' => round($totalPackageCharge),
            'totalPackageDiscount' => round($totalPackageDiscount),
            'totalPackageChargeAfterDiscount' => round($totalPackageChargeAfterDiscount),
            'write_of_amount'=> round($totalWriteOfAmount),
            'totaltdsamount' => round($total_tds_credit_amount),
        ];
        return $response;
    }
    static function old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid)
    {
        $result = DB::table('ipd_consultations')->select('member_code','ip_id','ipd_discount_amount','write_of_amount','ipd_pharmacy_discount_amount')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();

        $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();
        $ipd_transaction_credit = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(credit_amount) as total_credit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Add Balance','status'=>1])->get()->toArray();
        $ipd_transaction_debit = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(debit_amount) as total_debit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Refund Balance','status'=>1])->get()->toArray();
        $ipd_trxns= DB::table('ipd_transactions')->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'status'=>1])->get();

        $total_refund_amt = 0;
        foreach($ipd_trxns as $ipd_trxn)
        {
            // $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
            // $total_refund_amt += $refund_amt;
            $refund_amt = ($ipd_trxn->reason=='Refund Balance') ?  $ipd_trxn->debit_amount : 0;
            $tds_credit_amount = ($ipd_trxn->credit_amount * $ipd_trxn->tds_percnet)/100;
            
            $total_refund_amt += $refund_amt;
            $total_tds_credit_amount += $tds_credit_amount;
        }
        $ipd_services = IPD_service_cart::where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_id')->get();
        foreach($ipd_services as $service)
        {
            $service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_id'=>$service->billing_head_id])->where('status','!=',6)->get();
            foreach($service_carts as $service_cart)
            {
                $total_charge += $service_cart->ipd_service_charge;
                // $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                $service_discount_amt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                $total_discount_amt += $service_discount_amt;//$service_cart->discount_amount;
                if($j==1)
                {
                    $total_ipd_service_charge = 0;
                }
                $total_ipd_service_charge  += $service_cart->ipd_service_charge;
            }
        }
        $packages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_master_id')->orderBy('billing_head_master_name')->where('status','!=',2)->get();
        $totalPackageCharge = 0;
        foreach($packages as $package)
        {
            $childPackages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_master_id'=>$package->billing_head_master_id])->orderBy('mediclaim_surgical_package_name')->where('status','!=',2)->get();
            foreach($childPackages as $childPackage)
            {
                $totalPackageCharge += $childPackage->package_price;
                if($k==1)
                {
                    $total_group_package_charge = 0;
                }
                $total_group_package_charge  += $childPackage->package_price;
            }
        }


        // $total_discount_amt = ($total_discount_amt>0) ? ($total_discount_amt - $ipd_transaction_credit[0]->total_credit_amount) : 0;
        $total_discount_amt = $total_discount_amt + $result->ipd_discount_amount;
        $total_bll_amt = $total_charge + $total_pharmacy_bill[0]->total_net_amount;
        $total_bll_discount = $total_discount_amt + $result->ipd_pharmacy_discount_amount;
        $totalWriteOfAmount = $result->write_of_amount;

        $hospital_due_amount = $total_charge - ($total_discount_amt + ($ipd_transaction_credit[0]->total_credit_amount - $ipd_transaction_debit[0]->total_debit_amount) - $total_tds_credit_amount);
        $pharmacy_due_amount = $total_pharmacy_bill[0]->total_net_amount - $result->ipd_pharmacy_discount_amount;
        // $totalDueAmount = $net_due_amount - $totalWriteOfAmount;
        $net_due_amount = $hospital_due_amount + $pharmacy_due_amount - $totalWriteOfAmount;
        if($net_due_amount>0)
        {
            $net_due_amount = $net_due_amount;
        }
        else
        {
            $net_due_amount = '0.00';
        } 
        $totalDueAmount = $net_due_amount - $totalWriteOfAmount;
        if($totalDueAmount>0)
        {
            $totalDueAmount = $totalDueAmount;
        }
        else
        {
            $totalDueAmount = '0.00';
        }
        
        ################  final ipd billing information ###############
        $total_tds_credit_amount = $total_tds_credit_amount;
        $totalWriteOfAmount = ($totalWriteOfAmount!=0) ? $totalWriteOfAmount : 0;
        $totalPackageCharge = $totalPackageCharge;
        $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
        $totalHospitalServiceCharge = $total_charge + $totalOtCharge;
        $totalHospitalDiscount = $total_discount_amt;
        $totalPharmacyCharge = $total_pharmacy_bill[0]->total_net_amount;
        $totalPharmacyDiscountAmt = $result->ipd_pharmacy_discount_amount;
        $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
        $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
        $totalNetCharge = $total_bll_amt - $total_bll_discount;
        if($totalNetCharge > $totalPackageCharge)
        {
            $totalNetCharge = $totalNetCharge;
        }
        else
        {
            $totalNetCharge = $totalPackageCharge;
        }
        $totalPaidAmount = $ipd_transaction_credit[0]->total_credit_amount - $total_tds_credit_amount;
        $totalRefundAmount = $total_refund_amt;
        $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
        $totalDueAmount = $net_due_amount;
        
        $response = [
            'totalTpaTrackerApproveAmount' => round($totalTpaTrackerApproveAmount),
            'totalHospitalServiceCharge' => round($totalHospitalServiceCharge),
            'totalHospitalDiscount' => round($totalHospitalDiscount),
            'totalPharmacyCharge' => round($totalPharmacyCharge),
            'totalPharmacyDiscountAmt' => round($totalPharmacyDiscountAmt),
            'totalHospitalChargeAfterDiscount' => round($totalHospitalChargeAfterDiscount),
            'totalPharmacyChargeAfterDiscount' => round($totalPharmacyChargeAfterDiscount),
            'totalNetCharge' => round($totalNetCharge),
            'totalPaidAmount' => round($totalPaidAmount - $total_tds_credit_amount),
            'totalRefundAmount' => round($totalRefundAmount),
            'patientBalanceAMount' => round($patientBalanceAMount),
            'totalDueAmount' => ($totalDueAmount=='-0') ? '0' : round($totalDueAmount),
            // 'totalDueAmount' => $totalDueAmount,
            'totalPackageCharge' => round($totalPackageCharge),
            'write_of_amount'=> round($totalWriteOfAmount),
            'totaltdsamount' => round($total_tds_credit_amount),
        ];
        // echo "<pre>";print_r($response); die();
        return $response;
    }
    static function get_opd_bill_details_by_opid_uhid($opid, $uhid)
    {
        $output = '';
        $results = DB::table('opd_services')->select('id','receipt_no','uhid','opid','write_off_amount','tds','refund_amount','paid_amt','timestamp')->where(['opid'=>$opid])->get();
        $opd_packages = DB::table('opd_packages')->select('id','bill_no','total_amt','discount_amount','paid_amount','refund_amount','write_off_amount','tds')->where(['opid'=>$opid,'uhid'=>$uhid,'status'=>1])->get();
        $opd_conslt = get_opd_consultations_selected_row_by_opid($opid);
        $consultOutstandAmt = $opd_conslt->payable_amt - $opd_conslt->discount_amount - $opd_conslt->paid_amount;
        // if(count($results)>0)
        // {
            $output .= '
                <span>Service Details</span>
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Bill No	 </th>
                        <th> Total Amount </th>
                        <th> Scheme Discount </th>  
                        <th> Discount Amount </th>
                        <th> Write of Amount </th>
                        <th> TDS Amount </th>
                        <th> Total Charge </th>
                        <th> Paid Amount </th>
                        <th> Refund Amount </th>
                        <th> Balance Amount </th>
                    </tr>
                </thead>
                <tbody>
                <tr class="odd gradeX">
                        <td>1</td>
                        <td>'.$opd_conslt->bill_no.'</td>
                        <td>'.round($opd_conslt->consultation_fee).'.00</td>
                        <td>0.00</td>
                        <td>'.round($opd_conslt->fee_discount).'.00</td>
                        <td>0.00</td>
                        <td>0.00</td>
                        <td>'.round($opd_conslt->consultation_fee).'.00</td>
                        <td>'.round($opd_conslt->paid_amount).'.00</td>
                        <td>0.00</td>
                        <td>'.round($consultOutstandAmt).'.00</td>
                    </tr>';
                $i=1;
                
                $service_total_amount = 0; $total_service_discount = 0; $total_paid_amount = 0; $total_refund_amount = 0; $total_outstanding_amount = 0;
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no','scheme_discount')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$result->uhid,'opid'=>$result->opid])->get();
                    $totalCartServiceCharge=0; $total_service_discount = 0; $service_refund_amount=0;
                    foreach($serviceCarts as $serviceCart)
                    {
                        $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                        $total_service_discount +=  $serviceCart->net_discount_amount;
                        $total_scheme_discount +=  $serviceCart->scheme_discount;
                        if($serviceCart->cancellation_receipt_no==true)
                        {
                            $service_refund_amount += $serviceCart->opd_service_charge;
                        }
                    }
                    
                    $total_bill_amount_after_write_off = $totalCartServiceCharge - $result->write_off_amount - $total_service_discount;
                    $total_bill_tds_amount = ($total_bill_amount_after_write_off * $result->tds) /100;
                    $total_bill_amount_after_tds = $total_bill_amount_after_write_off - $total_bill_tds_amount;

                    $refundAmount = $result->refund_amount;
                    $paidAmount = $result->paid_amt -$total_service_discount - $refundAmount - $result->write_off_amount - $total_bill_tds_amount;
                    $serviceOutstandAmt = $totalCartServiceCharge - $total_service_discount - $paidAmount - $refundAmount - $result->write_off_amount - $total_bill_tds_amount;
                    
                    $totalServiceBillAmt += $totalCartServiceCharge;
                    $totalServiceSchemeDiscountAmt += $total_scheme_discount;
                    $totalServicedistAmt += $total_service_discount;
                    $totalServiceWriteOffAmt += $result->write_off_amount;
                    $totalServiceTDSAmt += $total_bill_tds_amount;
                    $totalServiceBillAfterTds += $total_bill_amount_after_tds;
                    $totalServiceRecAmt += $paidAmount;
                    $totalServiceRefAmt += $refundAmount;
                    $totalServiceOutStandAmt += $serviceOutstandAmt;
                    
                    
                    
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->timestamp.'</td>
                        <td>'.round($totalCartServiceCharge + $total_scheme_discount).'.00</td>
                        <td>'.round($total_scheme_discount).'.00</td>
                        <td>'.round($totalServicedistAmt).'.00</td>
                        <td>'.round($result->write_off_amount).'.00</td>
                        <td>'.round($total_bill_tds_amount).'.00</td>
                        <td>'.round($total_bill_amount_after_tds).'.00</td>
                        <td>'.round($paidAmount).'.00</td>
                        <td>'.round($totalServiceRefAmt).'.00</td>
                        <td>'.round($totalServiceOutStandAmt).'.00</td>
                    </tr>';
                }
            }
            foreach($opd_packages as $opd_package)
            {
                $package_outstanding_amount = $opd_package->total_amt - $opd_package->discount_amount - $opd_package->paid_amount - $opd_package->refund_amount;
                $opd_package_bill_amount_after_write_off = $opd_package->total_amt - $opd_package->write_off_amount;
                $opd_package_tds_amount = ($opd_package_bill_amount_after_write_off * $opd_package->tds)/100;
                $opd_package_after_tds = $opd_package_bill_amount_after_write_off - $opd_package_tds_amount;

                $total_package_amount += $opd_package->total_amt;
                $total_package_discount_amount += $opd_package->discount_amount;
                $total_package_write_of_amt += $opd_package->write_off_amount;
                $total_package_tds_amount += $opd_package_tds_amount;
                $total_package_after_tds_amount += $opd_package_after_tds;
                $total_package_paid_amount += $opd_package->paid_amount;
                $total_package_refund_amount += $opd_package->refund_amount;
                $total_package_outstanding_amount += $package_outstanding_amount;

                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$opd_package->bill_no.'</td>
                        <td>'.round($opd_package->total_amt).'.00</td>
                        <td>0.00</td>
                        <td>'.round($opd_package->discount_amount).'.00</td>
                        <td>'.round($opd_package->write_off_amount).'.00</td>
                        <td>'.round($opd_package_tds_amount).'.00</td>
                        <td>'.round($opd_package_after_tds).'.00</td>
                        <td>'.round($opd_package->paid_amount).'.00</td>
                        <td>'.round($opd_package->refund_amount).'.00</td>
                        <td>'.round($package_outstanding_amount).'.00</td>
                    </tr>
                ';
            }
            
            $output .= '
                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                    <td></td>
                    <td>Total</td>
                    <td>'.round($totalServiceBillAmt + $opd_conslt->consultation_fee + $total_package_amount).'.00</td>
                    <td>'.round($totalServiceSchemeDiscountAmt).'.00</td>
                    <td>'.round($totalServicedistAmt + $opd_conslt->fee_discount + $total_package_discount_amount).'.00</td>
                    <td>'.round($totalServiceWriteOffAmt + $total_package_write_of_amt).'.00</td>
                    <td>'.round($totalServiceTDSAmt + $total_package_tds_amount).'.00</td>
                    <td>'.round($totalServiceBillAfterTds + $total_package_after_tds_amount).'.00</td>
                    <td>'.round($totalServiceRecAmt + $opd_conslt->paid_amount + $total_package_paid_amount).'.00</td>
                    
                    <td>'.round($totalServiceRefAmt + $total_package_refund_amount).'.00</td>
                    <td>'.round($totalServiceOutStandAmt + $consultOutstandAmt + $total_package_outstanding_amount).'.00</td>
                </tr>'

                ;
            $output .= '
            </tbody>
        </table>';
        ##########  get only due amount and bll number
        $opd_bill_number_for_due_amount = array();
        $due_output = '
            <table class="table table-striped table-hover full-width"
        id="example4">
            <tbody>
                <tr class="theade_tr_style">
                    <th style="color:white;">Bill Number</th>
                    <th style="color:white;">Due Amount</th>
                </tr>
        ';
        if($opd_conslt->pending_amount!=0){
        $due_output .= '
        
            <tr>
                <input type="hidden" name="opd_due_bill_type_'.$opd_conslt->id.'" id="opd_due_bill_type_'.$opd_conslt->id.'" value="" />
                <td><input type="radio" class="opd_checkbox_due_amount" name="opd_due_bill_id[]" value="'.$opd_conslt->id.'" data-due_amount="'.$opd_conslt->pending_amount.'" data-opd_due_bill_type="opd_consultation"> '.$opd_conslt->bill_no.'</td>
                <td align="right">'.number_format($opd_conslt->pending_amount).'.00</td>
            </tr>
        ';
        }
        foreach($results as $due_result)
        {
            $service_bill_detail_for_due_amt = HospitalController::get_opd_service_bill_receipt_detail($due_result->id, $due_result->timestamp);
            if($service_bill_detail_for_due_amt['all_total_outstanding_amount']!=0)
            {
                if($service_bill_detail_for_due_amt['discount_status']==1)
                {
                    $desable_status = 'disabled';
                    $desable_msg = "<span style='color:#007d9e'>Discount go for Approval</span>";
                }
                else
                {
                    $desable_status = '';
                    $desable_msg = '';
                }
                $due_output .= '
                    <tr>
                        <input type="hidden" name="opd_due_bill_type_'.$due_result->id.'" id="opd_due_bill_type_'.$due_result->id.'" value="" />
                        <td>
                            <input type="radio" '.$desable_status.'
                            class="opd_checkbox_due_amount" 
                            name="opd_due_bill_id[]" 
                            value="'.$due_result->id.'" 
                            data-opd_due_bill_type="opd_service" 
                            data-due_amount="'.($service_bill_detail_for_due_amt['all_total_outstanding_amount'] - $service_bill_detail_for_due_amt['all_total_discount']).'" 
                            > '.$due_result->timestamp.'</td>
                        <td align="right">'.number_format($service_bill_detail_for_due_amt['all_total_outstanding_amount'] - $service_bill_detail_for_due_amt['all_total_discount']).'.00<br>'.$desable_msg.'</td>
                    </tr>
                ';
            }
        }
        foreach($opd_packages as $due_package)
        {
            $package_outstanding_amount = $due_package->total_amt - $due_package->discount_amount - $due_package->paid_amount - $due_package->refund_amount;
            if($package_outstanding_amount!=0)
            {
                $due_output .= '
                    <tr>
                        <input type="hidden" name="opd_due_bill_type_'.$due_package->id.'" id="opd_due_bill_type_'.$due_package->id.'" value="" />
                        <td><input type="radio" class="opd_checkbox_due_amount" name="opd_due_bill_id[]" value="'.$due_package->id.'" data-due_amount="'.$package_outstanding_amount.'" data-opd_due_bill_type="opd_package"> '.$opd_package->bill_no.'</td>
                        <td align="right">'.number_format($package_outstanding_amount).'.00</td>
                    </tr>
                ';
            }
        }
        $due_output .= '
            </tbody>
        </table>
        ';
        
        $response = [
            'data' => $output,
            'due_output' =>$due_output,
            'package' =>$package_data,
            'all_total_charge'=>round($totalServiceBillAmt + $opd_conslt->consultation_fee + $total_package_amount,2),
            'all_total_paid_amt'=>round($totalServiceRecAmt + $opd_conslt->paid_amount + $total_package_paid_amount,2),
            'all_total_outstanding_amount'=>round($totalServiceOutStandAmt + $consultOutstandAmt + $total_package_outstanding_amount,2),
            'all_total_discount'=>round($totalServicedistAmt + $opd_conslt->fee_discount + $total_package_discount_amount,2),
            'all_total_refund'=>round($refundAmount + $total_package_outstanding_amount),
            
        ];
        return $response;
    }
    static function get_opd_service_bill_receipt_detail($service_id, $bill_no)
    {
        $response = [];
        ##########  get opd service by id & bill number
        $result = DB::table('opd_services')->select('id','receipt_no','uhid','opid','write_off_amount','tds','refund_amount','paid_amt')->where(['id'=>$service_id,'timestamp'=>$bill_no])->first();
        if($result)
        {
            $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no','cancellation_receipt_no','scheme_discount')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$result->uhid,'opid'=>$result->opid])->get();
            $totalCartServiceCharge=0; $total_service_discount = 0; $service_refund_amount=0;
            foreach($serviceCarts as $serviceCart)
            {
                $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                $total_service_discount +=  $serviceCart->net_discount_amount;
                $total_scheme_discount +=  $serviceCart->scheme_discount;
                if($serviceCart->cancellation_receipt_no==true)
                {
                    $service_refund_amount += $serviceCart->opd_service_charge;
                }
            }

            $total_bill_amount_after_write_off = $totalCartServiceCharge - $result->write_off_amount - $total_service_discount;
            $total_bill_tds_amount = ($total_bill_amount_after_write_off * $result->tds) /100;
            $total_bill_amount_after_tds = $total_bill_amount_after_write_off - $total_bill_tds_amount;
            
            $refundAmount = $result->refund_amount;
            $paidAmount = $result->paid_amt - $total_service_discount - $refundAmount - $result->write_off_amount - $total_bill_tds_amount;
            $serviceOutstandAmt = $totalCartServiceCharge - $total_service_discount - $paidAmount - $refundAmount - $result->write_off_amount - $total_bill_tds_amount;
            $response = [
                'bill_id'=>$result->id,
                'discount_status'=>$result->discount_status,
                'all_total_charge'=>round($totalCartServiceCharge),
                'all_total_paid_amt'=>round($paidAmount),
                'all_total_outstanding_amount'=>round($serviceOutstandAmt),
                'total_scheme_discount'=>round($total_scheme_discount),
                'total_bill_amount_after_tds' => round($total_bill_amount_after_tds),
                'all_total_discount'=>round($total_service_discount),
                'write_off_amount'=>round($result->write_off_amount),
                'total_bill_tds_amount'=>round($total_bill_tds_amount),
                'all_total_refund'=>round($refundAmount),
                'service_refund_amount'=>round($service_refund_amount),

            ];
        }
        return $response;
    }
    static function get_opd_package_bill_details($id)
    {
        $opd_package = DB::table('opd_packages')->where(['id'=>$id])->first();
        $opd_package_carts = DB::table('opd_package_carts')->where(['bill_no'=>$opd_package->bill_no,'receipt_no'=>$opd_package->receipt_no])->get()->toArray();
        $sample_collection_status=0;
        foreach($opd_package_carts as $opd_package_cart)
        {
            if($opd_package_cart->status==2)
            {
                $sample_collection_status=1;
            }
        }
        $package_outstanding_amount = $opd_package->total_amt - $opd_package->discount_amount - $opd_package->paid_amount - $opd_package->refund_amount;
        $response = [
            'bill_id'=>$opd_package->id,
            'bill_no'=>$opd_package->bill_no,
            'receipt_no'=>$opd_package->receipt_no,
            'all_total_charge'=>round($opd_package->total_amt),
            'all_total_paid_amt'=>round($opd_package->paid_amount),
            'all_total_outstanding_amount'=>round($package_outstanding_amount),
            'all_total_discount'=>round($opd_package->discount_amount),
            'all_total_refund'=>round($opd_package->refund_amount),
            'status'=>$opd_package->status,
            'cancellation_status'=>$opd_package->cancellation_status,
            'package_group_code'=>$opd_package->package_group_code,
            'package_head_id'=>$opd_package->package_head_id,
            'define_package_id'=>$opd_package->define_package_id,
            'sample_collection_status'=>$sample_collection_status,
            'opd_package_carts'=>$opd_package_carts
        ];
        return $response;
    }
    static function get_opd_package_bill_receipt_detail($package_id, $bill_no)
    {

    }
    static function old_get_opd_bill_details_by_opid_uhid($opid, $uhid)
    {
        $output = '';
        $results = DB::table('opd_services')->where(['opid'=>$opid])->get();
        $opd_conslt = get_opd_consultations_selected_row_by_opid($opid);
        // if(count($results)>0)
        // {
            $output .= '
                <span>Service Details</span>
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Receipt No	 </th>
                        <th> Total Charge </th>
                        <th> Paid Amount </th>
                        <th> Discount Amount </th>
                        <th> Refund Amount </th>
                        <th> Due Amount </th>
                        <th> Write Off </th>
                    </tr>
                </thead>
                <tbody>
                <tr class="odd gradeX">
                        <td>1</td>
                        <td>'.$opd_conslt->receipt_no.'</td>
                        <td>'.round($opd_conslt->consultation_fee).'</td>
                        <td>'.round($opd_conslt->paid_amount).'</td>
                        <td>0</td>
                        <td>'.$opd_conslt->fee_discount.'</td>
                        <td>'.round($opd_conslt->pending_amount).'</td>
                        <td>0</td>
                    </tr>';
                $i=1;
                
                $service_total_amount = 0; $total_service_discount = 0; $total_paid_amount = 0; $total_refund_amount = 0; $total_outstanding_amount = 0;
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    // service wise amount
                    $service_amount = $result->total_charge;
                    $service_discount_amount = $result->discount_amount;
                    $service_refund_amount = $result->refund_amount;
                    $service_paid_amount = $result->paid_amt;
                    $service_out_standing_amount = $service_amount - $service_discount_amount - $service_paid_amount - $service_refund_amount;

                    // total amount
                    $service_total_amount += $service_amount;
                    $total_service_discount += $service_discount_amount;
                    $total_refund_amount += $service_refund_amount;
                    $total_paid_amount += $service_paid_amount;
                    $total_outstanding_amount += $service_out_standing_amount;
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->receipt_no.'</td>
                        <td>'.number_format($service_amount,2).'</td>
                        <td>'.number_format($service_paid_amount,2).'</td>
                        <td>'.number_format($service_discount_amount,2).'</td>
                        <td>'.number_format($service_refund_amount,2).'</td>
                        <td>'.number_format($service_out_standing_amount,2).'</td>
                        <td>0</td>
                    </tr>';
                }
            }
            $output .= '
                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                    <td></td>
                    <td>Total</td>
                    <td>'.number_format($service_total_amount + $opd_conslt->consultation_fee,2).'</td>
                    <td>'.number_format($total_paid_amount + $opd_conslt->paid_amount,2).'</td>
                    <td>'.number_format($total_service_discount + $opd_conslt->fee_discount,2).'</td>
                    <td>'.number_format($service_refund_amount,2).'</td>
                    <td>'.number_format($total_outstanding_amount,2).'</td>
                    <td>0.00</td>
                </tr>'

                ;
            $output .= '
            </tbody>
        </table>';
        $response = [
            'data' => $output,
            'all_total_charge'=>number_format($service_total_amount + $opd_conslt->consultation_fee,2),
            'all_total_paid_amt'=>number_format($total_paid_amount + $opd_conslt->paid_amount,2),
            'all_total_outstanding_amount'=>number_format($total_outstanding_amount,2),
            'all_total_discount'=>number_format($total_service_discount + $opd_conslt->fee_discount,2),
        ];
        return $response;
    }
    static function update_ipd_consultation($ipid,$uhid,$up_ipd)
    {
        IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->update($up_ipd);
    }
    static function insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$transaction_id="")
    {
        $opd_wallet_balance = self::get_opd_consultation_row($op_id)->opd_wallet_balance;
        if($transaction_type=='credit')
        {
            $balance_amt = $opd_wallet_balance + $credit_amount;
        }
        if($transaction_type=='debit')
        {
            $balance_amt = $opd_wallet_balance - $debit_amount;
        }
        $db = new OPD_Transaction;
        $db->transaction_id = ($transaction_id) ? $transaction_id : global_hospital_bill_no();
        $db->receipt_no = $order_receipt_no;
        $db->uhid = $uhid;
        $db->opid = $op_id;
        $db->transaction_type = $transaction_type;
        $db->reason = $reason;
        $db->credit_amount = $credit_amount;
        $db->debit_amount = $debit_amount;
        $db->balance_amt = $balance_amt;
        $db->remarks = $remarks;
        $db->payment_mode = $payment_mode;
        $db->bank_id = $bank_id;
        $db->cheque_date = $cheque_date;
        $db->check_number = $check_number;
        $db->online_payment_type_id = $online_payment_type_id;
        $db->online_card_number = $online_card_number;
        $db->online_bank_id = $online_bank_id;
        $db->online_reference_no = $online_reference_no;
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->timestamp = time();
        $db->save();
        OPD_Consultation::where(['op_id'=>$op_id])->update(['opd_wallet_balance'=>$balance_amt]);
        ########## update hospital bill no
        // update_hospital_bill_no();
    }
    static function store_hospital_write_off($data)
    {
        $InsData = new Hospital_opd_ipd_write_off;
        $InsData->uid = Str::uuid()->toString();
        $InsData->module = $data['module'];
        $InsData->uhid = $data['uhid'];
        $InsData->opid_ipid = $data['opid_ipid'];
        $InsData->company_id = $data['company_id'];
        $InsData->write_off_amt = $data['write_off_amt'];
        $InsData->out_standing_amount = $data['out_standing_amount'];
        $InsData->payment_receive = $data['payment_receive'];
        $InsData->tds_percent = $data['tds_percent'];
        $InsData->tds_amount = $data['tds_amount'];
        $InsData->bill_clearance_status = $data['bill_clarance_status'];
        $InsData->created_by_id = Auth()->User()->id;
        $InsData->created_by_name =  Auth()->User()->name;
        $InsData->center_code =  Auth()->User()->code;
        $InsData->time_stamps = time();
        $InsData->status = 1;
        $InsData->save();
    }
    static function insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode, $bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo,$ipd_payment_tds_percent='')
    {
        ##########  qr code for ipd transaction
        $qr_code_name = time().mt_rand(00,99);
        $qrcode=$qr_code_name.'.png';
        $path= website_setting()->assets.'/qr_code/ipd_transactions/'.$qr_code_name.'.png';
        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

        $db = new IPD_transaction;
        $db->transaction_id = global_hospital_bill_no();//'TXN'.time().Auth()->User()->id;
        $db->receipt_no = $receipt_no;
        $db->qr_code = $qrcode;
        $db->uhid = $uhid;
        $db->ipid = $ipid;
        $db->transaction_type = $transaction_type;
        $db->reason = $reason;
        $db->credit_amount = $credit_amount;
        $db->debit_amount = $debit_amount;
        $db->balance_amt = $balance_amt;
        $db->tds_percnet = $ipd_payment_tds_percent;
        $db->remarks = $remarks;
        $db->payment_mode = $payment_mode;
        $db->bank_id = $bank_id;
        $db->cheque_date = $cheque_date;
        $db->check_number = $check_number;
        $db->online_payment_type_id = $online_payment_type_id;
        $db->online_card_number = $online_card_number;
        $db->online_bank_id = $online_bank_id;
        $db->online_reference_no = $online_reference_no;
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->timestamp = $billNo;
        $db->status = $status;
        $db->save();
        ########## update hospital receipt no & bill no
        // update_hospital_bill_no();
    }
    static function store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks)
    {
        if($transacton_type=='debit')
        {
            $balance_amt = get_member_by_code($doctor_code)->member_wallet - $doctor_debit;
        }
        if($transacton_type=='credit')
        {
            $balance_amt = get_member_by_code($doctor_code)->member_wallet + $doctor_credit;
        }
        $db = new Doctor_transaction;
        $db->member_code = $doctor_code;
        $db->member_name = get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name;
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->center_code = Auth()->User()->center_code;
        $db->order_id = time().$doctor_code;
        $db->order_receipt_no = $cart_order_id;
        $db->order_mode = $order_mode;
        $db->order_type = $order_type;
        $db->transacton_type = $transacton_type;
        $db->credit = $doctor_credit;
        $db->debit = $doctor_debit;
        $db->balance = $balance_amt;
        $db->remarks = $doctor_remarks;
        $db->timestamp = time();
        $db->save();
        ########## update doctor wallet balance
        DB::table('members')->where(['member_code'=>$doctor_code])->update(['member_wallet'=>$balance_amt]);
    }
    static function store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks)
    {
        if($transacton_type=='credit')
        {
            $balance_amt = @get_referral_by_masters_by_code($referral_code)->member_wallet + $referral_credit;
        }
        if($transacton_type=='debit')
        {
            $balance_amt = @get_referral_by_masters_by_code($referral_code)->member_wallet - $referral_debit;
        }
        $db = new Referral_transaction;
        $db->referral_member_code = $referral_code;
        $db->referral_member_name = @get_referral_by_masters_by_code($referral_code)->name;
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->center_code = Auth()->User()->center_code;
        $db->order_id = time().$referral_code;
        $db->order_receipt_no = $cart_order_id;
        $db->order_mode = $order_mode;
        $db->order_type = $order_type;
        $db->transacton_type = $transacton_type;
        $db->credit = $referral_credit;
        $db->debit = $referral_debit;
        $db->balance = $balance_amt;
        $db->remarks = $referral_remarks;
        $db->timestamp = time();
        $db->save();
        ########## update doctor wallet balance
        DB::table('referral_by_masters')->where(['member_code'=>$referral_code])->update(['member_wallet'=>$balance_amt]);
    }
    static function store_request_sample_collections($recpt_no, $request_id, $link_module_id, $link_module_name, $uhid, $ipid_opid, $service_type,$patient_type,$service_mode="service")
    {
        $db = new Request_sample_collection;
        $db->receipt_no = $recpt_no;
        $db->request_id = $request_id;
        $db->service_type = $service_type;
        $db->service_mode = $service_mode;
        $db->link_module_id = $link_module_id;
        $db->link_module_name = $link_module_name;
        $db->uhid = $uhid;
        $db->ipid_opid = $ipid_opid;
        $db->patient_name = get_patient_by_patient_code($uhid)->first_name.' '.get_patient_by_patient_code($uhid)->middle_name.' '.get_patient_by_patient_code($uhid)->last_name;
        $db->request_type = $patient_type;
        $db->center_code = Auth()->User()->center_code;
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->timestamp = time();
        $db->save();
    }
    static function store_ipd_pharmacy_transaction($ins_txn)
    {
        $db = new IPD_pharmacy_transaction;
        $db->transaction_id = 'TXN'.time().Auth()->User()->id;
        $db->receipt_no = $ins_txn['receipt_no'];
        $db->uhid = $ins_txn['uhid'];
        $db->ipid = $ins_txn['ipid'];
        $db->reason = $ins_txn['reason'];
        $db->transaction_type = $ins_txn['transaction_type'];
        $db->credit_amount = $ins_txn['credit_amount'];
        $db->debit_amount = $ins_txn['debit_amount'];
        $db->balance_amt = $ins_txn['balance_amt'];
        $db->remarks = $ins_txn['remarks'];
        $db->user_id = Auth()->User()->id;
        $db->user_name =  Auth()->User()->name;
        $db->timestamp = time();
        $db->save();
    }
    static function get_opd_consultation_row($opid)
    {
        return OPD_Consultation::where(['op_id'=>$opid])->first();
    }
    static function get_opd_service_row($receipt_no)
    {
       return OPD_service::where(['receipt_no'=>$receipt_no])->first();
    }
    static function get_opd_package_row($receipt_no)
    {
       return DB::table('opd_packages')->where(['receipt_no'=>$receipt_no])->first();
    }
    static function get_opd_service_cart_result($receipt_no)
    {
       return OPD_Service_cart::where(['receipt_no'=>$receipt_no])->get();
    }
    static function get_ipd_consultation_row($ipid)
    {
        return IPD_Consultation::where(['ip_id'=>$ipid])->first();
    }
    static function get_ipd_service_row($receipt_no)
    {
        return IPD_service::where(['receipt_no'=>$receipt_no])->first();
    }
    static function get_ipd_service_cart_result($receipt_no)
    {
        return IPD_service_cart::where(['receipt_no'=>$receipt_no])->get();
    }
    static function get_service_row_by_opid_uhid($uhid,$opid)
    {
        return OPD_Service::where(['opid'=>$opid,'uhid'=>$uhid])->first();
    }
    static function get_service_cart_row_by_order_id($service_cart_order_id)
    {
        return OPD_Service_cart::where(['order_id'=>$service_cart_order_id])->first();
    }
    static function get_doctor_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode)
    {
        return Doctor_transaction::where(['order_receipt_no'=>$service_cart_order_id,'order_mode'=>$order_mode])->first();
    }
    static function get_referal_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode)
    {
        return Referral_transaction::where(['order_receipt_no'=>$service_cart_order_id,'order_mode'=>$order_mode])->first();
    }
    static function getIpdTotalCreditAmountByIpidUhid($ipid,$member_code)
    {
        return DB::table('ipd_transactions')->where(['uhid'=>$member_code,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
    }
    static function getIpdTotalDebitAmountByIpidUhid($ipid,$member_code)
    {
        return DB::table('ipd_transactions')->where(['uhid'=>$member_code,'ipid'=>$ipid,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
    }
    static function getIpdActiveIpdServiceCarts($ipid,$member_code)
    {
        return DB::table('ipd_service_carts')->where(['uhid'=>$member_code,'ipid'=>$ipid])->where('status','!=',6)->groupBy('billing_head_id')->get();
    }
    static function getIpdActiveIpdPharmacyCarts($ipid,$member_code)
    {
        return DB::table('ph_intra_store_issue_to_patient_carts')->where(['uh_id'=>$member_code,'ip_id'=>$ipid,'status'=>1])->get();
    }
    function search_with_uhid_ipid(Request $request)
    {
        $post_data = $request->all();
        $result = '';
        $response = [];
        if(substr(strtoupper($post_data['uhid_ipid']), 0, 4)=='IPID')
        {
            $result = IPD_Consultation::where(['ip_id'=>$post_data['uhid_ipid']])->first();
            // check scheme discount for ipd
            $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'IPD','company_id'=>$result->company_id,'sub_ward_id'=>$result->sub_ward_id])->first();
        }
        if(substr(strtoupper($post_data['uhid_ipid']), 0, 4)=='OPID')
        {
            $result = OPD_Consultation::where(['op_id'=>$post_data['uhid_ipid']])->first();
            // check scheme discount for opd
            $schemeDiscount = DB::table('pharmacy_discount_schemes')->where(['discount_for'=>'OPD','company_id'=>$result->company_id])->first();
        }

        ########## get pharmacy cart discount
        // current session data
        $sale_session_cart_data = $request->session()->get('sale_session_cart');
        // ph sale session cart data from table
        $sale_session_carts = DB::table('ph_sales_session_carts')->where(['session_id'=>$sale_session_cart_data,'status'=>0])->get();
        $item_amt_with_tax_amt = 0; $total_discount_amt=0;
        $total_amount = 0;
        foreach($sale_session_carts as $sale_session_cart)
        {
            $start_date = strtotime($schemeDiscount->start_date.' 00:00:00');
            $end_date = strtotime($schemeDiscount->end_date.' 00:00:00');
            $current_date = time();
            if($start_date <= $current_date && $end_date >= $current_date)
            {
                ##########  calculate discount item wise
                $item_amt_with_tax_amt = $sale_session_cart->sale_item_amount; 

                ##########  check discount status is true
                if($schemeDiscount->discount_for_pharmacy_sale=='true')
                {
                    if($schemeDiscount->discount_type=='percent')
                    {
                        $discount_amt = (@$item_amt_with_tax_amt * $schemeDiscount->discount_type_amount) /100;
                    }
                    if($schemeDiscount->discount_type=='fixed')
                    {
                        $discount_amt = $schemeDiscount->discount_type_amount;
                    }
                }
            }
            $total_discount_amt += $discount_amt;
            $total_amount += $sale_session_cart->sale_item_amount;
        }
        $first_name = (@$result->first_name!=null) ? @$result->first_name.' ' : '';
        $middle_name = (@$result->middle_name!=null) ? @$result->middle_name.' ' : '';
        $last_name = (@$result->last_name!=null) ? @$result->last_name.' ' : '';
        $response = [
            'uhid' => @$result->member_code,
            'patient_name' =>$first_name.$middle_name.$last_name,
            'patient_addr' => @$result->local_address,
            'mobile' => @$result->mobile,
            'company_name' => get_company_by_id($result->company_id)->credit_compay,
            'discount_amount' => round($total_discount_amt),
            'balance_amount' => round($total_amount - $total_discount_amt)
        ];
        return json_encode($response);
    }
    function store_data_in_hospital_service_transactions($data)
    {
        $data['transaction_id'] = mt_rand(00,99).time().mt_rand(00,99);
        $data['center_code'] = Auth()->User()->center_code;
        $data['created_by_id'] = Auth()->User()->id;
        $data['created_by_name'] = Auth()->User()->name;
        $data['timestamp'] = time();
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        HospitalServiceTransaction::insert($data);
    }
    static function storeDianosticDataforExternalPatient($data)
    {
        ##########  if template session data exist then check reporting data is exist or not
        // $where_condition['request_id'] = $data['request_id'];
        // $result_row = get_row_with_where_condition('diagnostic_reportings',$where_condition);
        // if($result_row)
        // {
        //     $reporting_id = $result_row->reporting_id;
        // }
        // else
        // {
        //     $reporting_id = time().mt_rand(00,99);
        //     ##########  insert data Diagnostic_reporting table
        //     $ins = new Diagnostic_reporting;
        //     $ins->reporting_id = $reporting_id;
        //     $ins->request_id = $data['request_id'];
        //     $ins->service_type = $data['service_type'];
        //     $ins->uhid = $data['uhid'];
        //     $ins->ipid_opid = $data['ipid_opid'];
        //     $ins->patient_name = $data['patient_name'];
        //     $ins->doctor_code = $data['doctor_code'];
        //     $ins->doctor_name = $data['doctor_name'];
        //     $ins->department_id = $data['department_id'];
        //     $ins->department_name = $data['department_name'];
        //     $ins->company_id = $data['company_id'];
        //     $ins->company_name = $data['company_name'];
        //     $ins->ward_id = $post_data['ward_id'];
        //     $ins->ward_name = $post_data['ward_name'];
        //     $ins->film_no = 'N/A';
        //     $ins->case_paper_no = 'N/A';
        //     $ins->patient_type = $post_data['patient_type'];
        //     $ins->created_by_id = Auth()->User()->id;
        //     $ins->created_by_name =  Auth()->User()->name;
        //     $ins->center_code = Auth()->User()->center_code;
        //     $ins->status = 1;
        //     $ins->save();
        // }
        // ##########  check diagnostic_reporting_carts row is exist or not
        // $rep_cart_condition['service_order_id'] = $data['cart_request_id'];
        // $diag_rep_cart_row = get_row_with_where_condition('diagnostic_reporting_carts',$rep_cart_condition);
        // if($diag_rep_cart_row)
        // {
        // }
        // else
        // {
        //     ##########  insert data Diagnostic_reporting_cart table
        //     $ins = new Diagnostic_reporting_cart;
        //     $ins->reporting_id = $reporting_id;
        //     $ins->service_order_id = $data['cart_request_id'];
        //     $ins->request_id = $data['request_id'];
        //     $ins->order_id = mt_rand(000,999).time();
        //     $ins->service_type = $data['service_type'];
        //     $ins->uhid = $data['uhid'];
        //     $ins->ipid_opid = $data['ipid_opid'];
        //     $ins->patient_name = $data['patient_name'];
        //     $ins->doctor_code = $data['doctor_code'];
        //     $ins->doctor_name = $data['doctor_name'];
        //     $ins->department_id = $data['department_id'];
        //     $ins->department_name = $data['department_name'];
        //     $ins->company_id = $data['company_id'];
        //     $ins->company_name = $data['company_name'];
        //     $ins->ward_id = $data['ward_id'];
        //     $ins->ward_name = $data['ward_name'];
        //     $ins->film_no = 'N/A';
        //     $ins->case_paper_no = 'N/A';
        //     $ins->service_head_id = $data['service_head_id'];
        //     $ins->service_id = $data['service_id'];
        //     $ins->service_name = $data['service_name'];
        //     $ins->sample_source = 'N/A';
        //     $ins->template_id = 'N/A';
        //     $ins->template_title = 'N/A';
        //     $ins->template_details = 'N/A';
        //     $ins->patient_type = $data['patient_type'];
        //     $ins->created_by_id = Auth()->User()->id;
        //     $ins->created_by_name =  Auth()->User()->name;
        //     $ins->center_code = Auth()->User()->center_code;
        //     $ins->timestamps = time();
        //     $ins->status = 1;
        //     $ins->save();
        // }
    }
    static function storeLabDataforExternalPatient($data)
    {
        // $service_receipt_no = $data['recpt_no'];
        // $sample_id = '';
        // ########## get lab sample colleaction data 
        // $lab_row = DB::table('lab_sample_collections')->where(['request_id'=>$data['request_id']])->first();
        // if($lab_row == null)
        // {
        //     $sample_id = get_today_order_id('LAB/COLL', 'lab_sample_collections');
        //     $request_number = $data['request_id'];
        //     ########## if response null then insert data in lab sample collection
        //     $dbSample = new Lab_sample_collection;
        //     $dbSample->receipt_no = $service_receipt_no;
        //     $dbSample->collection_sample_id = $sample_id;
        //     $dbSample->request_id = $request_number;
        //     $dbSample->service_type = $data['service_type'];
        //     $dbSample->uhid = $data['uhid'];
        //     $dbSample->ipid_opid = $data['ipid_opid'];
        //     $dbSample->order_date = date('d-m-Y');
        //     $dbSample->patient_name = @$data['patient_name'];
        //     $dbSample->doctor_code = @$data['doctor_code'];
        //     $dbSample->doctor_name = @$data['doctor_name'];
        //     $dbSample->department_id = @$data['department_id'];
        //     $dbSample->department_name = @$data['department_name'];
        //     $dbSample->unit_id = @$data['unit_id'];
        //     $dbSample->unit_name = @$data['unit_name'];
        //     $dbSample->company_id = @$data['company_id'];
        //     $dbSample->company_name = @$data['company_name'];
        //     $dbSample->word_id = @$data['word_id'];
        //     $dbSample->word_name = @$data['ward_name'];
        //     $dbSample->bed_id = @$data['bed_id'];
        //     $dbSample->bed_name = @$data['bed_name'];
        //     $dbSample->patient_type = @$data['patient_type'];
        //     $dbSample->center_code = Auth()->User()->center_code;
        //     $dbSample->user_id = Auth()->User()->id;
        //     $dbSample->user_name =  Auth()->User()->name;
        //     $dbSample->timestamp = time();
        //     $dbSample->status = 1;
        //     $dbSample->save();
        // }
        // else
        // {
        //     $sample_id = $lab_row->collection_sample_id;
        //     $request_number = $lab_row->request_id;
        // }
        // ########## insert data in lab sample collection cart table
        // $cart_db = new Lab_sample_collection_cart;
        // $cart_db->receipt_no = $service_receipt_no;
        // $cart_db->request_id = $data['request_id'];
        // $cart_db->service_order_id = $data['cart_order_id'];
        // $cart_db->service_type = $data['service_type'];;
        // $cart_db->collection_order_id = time().mt_rand(00,99);
        // $cart_db->collection_sample_id = $sample_id;
        // $cart_db->uhid = $data['uhid'];
        // $cart_db->patient_name = @$data['patient_name'];
        // $cart_db->age = @$data['patient_age'];
        // $cart_db->gender = @$data['patient_gender'];
        // $cart_db->ipid_opid = $data['ipid_opid'];
        // $cart_db->department_id = @$data['department_id'];
        // $cart_db->department_name = @$data['department_name'];
        // $cart_db->company_id = @$data['company_id'];
        // $cart_db->company_name = @$data['company_name'];
        // $cart_db->service_head_id = $data['service_head_id'];
        // $cart_db->service_id = $data['service_id'];
        // $cart_db->service_name = $data['service_name'];
        // $cart_db->sample_type_id = 1;
        // $cart_db->sample_type_name = 'AMYLASE';
        // $cart_db->sample_source = 'InHouse';
        // $cart_db->lab_laboratory_code = 1;
        // $cart_db->lab_laboratory_name = 'Lab 1';
        // $cart_db->remarks = 'Sample Collected Successfully';
        // $cart_db->status = 1;
        // $cart_db->patient_type = @$data['patient_type'];
        // $cart_db->center_code = Auth()->User()->center_code;
        // $cart_db->user_id = Auth()->User()->id;
        // $cart_db->user_name =  Auth()->User()->name;
        // $cart_db->timestamp = time();
        // $cart_db->save();
    }
    static function send_email()
    {
        $data = ['name'=>'kardadddy','data'=>'website is under construction'];
        $user['to'] = 'karansahani98@gmail.com';
        Mail::send('mail',$data, function($message) use ($user){
            $message->to($user['to']);
            $message->subject('hello kartdaddy this is mail function ');
        });
        echo "this is test email";
        die();
    }
    static function get_opd_ipd_discount_status_by_id($type, $opid_ipid)
    {
        if($type=='IPD')
        {
            ##########  check hospital discount
            $hosital_discount = Hospital_discount_approval::select('id')->where(['opid_ipid'=>$opid_ipid])->whereIn('status',[0,1])->first();
            ##########  check pharmacy discount
            $pharmacy_discount = Hospital_pharmacy_discount_approval::select('id')->where(['ipid'=>$opid_ipid])->whereIn('status',[0,1])->first();

        }
        $return_data = [
            'hosital_discount'=>$hosital_discount,
            'pharmacy_discount'=>$pharmacy_discount
        ];
        return $return_data;
    }
    static function insertDataHospitalReceipt($type,$typefor)
    {
        $ins = new HospitalReceipt;
        $ins->uid = Str::uuid()->toString();
        $ins->type = $type;
        $ins->type_for = $typefor;
        $ins->created_by_id = Auth()->User()->id;
        $ins->created_by_name = Auth()->User()->name;
        $ins->status = 1;
        $ins->save();

        $receiptNumber = "UMHMR".str_pad($ins->id,4,"0",STR_PAD_LEFT);

        $return_data = [
            'insertData'=>$ins,
            'id'=>$ins->id,
            'uuid'=>$ins->uid,
            'receiptNumber'=>$receiptNumber,
        ];
        return $return_data;
    }
    static function updateDataHospitalReceipt($id, $uuid, $receipt_no)
    {
        HospitalReceipt::where(['id'=>$id,'uid'=>$uuid])->update(['receipt_no'=>$receipt_no]);
    }
}

