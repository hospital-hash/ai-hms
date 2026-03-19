<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;

use App\Models\IPD\{
    IPD_Consultation,
    IPD_service_cart,
    IPD_transaction,
};
use App\Models\{
    User,
    Role_module,
    Role,
    User_role_management,
    Hospital_discount_approval,
    HospitalReceiptCancel
    
};
use App\Models\OPD\OPD_Service;
use App\Models\OPD\OPD_Service_cart;
use DB;

class ReOpenController extends Controller
{
    public $response = array();
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->parameters = array('id'=>'','timestamp'=>'');
        $this->hospital_controller = new HospitalController;
    }
    function hospital_receipt_cancel(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            if($postData['receipt_type']=='opd')
            {
                $page_data['result'] = OPD_Service::where(['receipt_no'=>$postData['receipt_no'],'cancellation_status'=>0])->first();
            }
            if($postData['receipt_type']=='ipd')
            {
                $page_data['result'] = IPD_transaction::where(['receipt_no'=>$postData['receipt_no'],'status'=>1,'remarks'=>'Add Balance'])->first();
            }
            return view('admin/transaction/hospital_receipt_cancel',['page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            return view('admin/transaction/hospital_receipt_cancel',['page_data'=>$page_data]);
        }
    }
    function cancel_hospital_receipt(Request $request)
    {
        if($postData = $request->post())
        {
            $transaction_qry = DB::transaction(function () use ($request, $postData) {
                $cancellation_receipt_no = strtoupper(@$postData['const_type']).'/CAN/REC/NO'.time();
                #########   if receipt type is opd then
                if($postData['const_type']=='opd')
                {
                    ##########  get opd service row & opd service cart results
                    $result = OPD_Service::where(['receipt_no'=>$postData['receipt_no'],'cancellation_status'=>0])->first();
                    $results = OPD_Service_cart::where(['receipt_no'=>$postData['receipt_no']])->get();
                    ##########  variable for store data in cancel hospital receipt
                    $uhid = $result->uhid;
                    $opid = $result->opid;
                    $opid_ipid = $result->opid;
                    $total_amount = $result->total_amt;
                    $discount_amt = $result->net_discount_amount;
                    $paid_amount = $result->paid_amt;
                    $due_amount = 0;
                    $payment_mode = $result->payment_mode;
                    if($result==true)
                    {
                        ########## if service data is valid then update service cancel status
                        $dbUp['cancellation_status'] = 1;
                        $dbUp['cancellation_date'] = time();
                        $dbUp['cancellation_remarks'] = $postData['remarks'];
                        $dbUp['cancellation_receipt_no']= $cancellation_receipt_no;
                        $dbUp['cancellation_by_user_id'] = Auth()->User()->id;
                        $dbUp['cancellation_by_user_name'] = Auth()->User()->name;
                        OPD_Service::where(['opid'=>$opid,'uhid'=>$uhid])->update($dbUp);
                        $i=1;
                        foreach($results as $cart_service)
                        // for($i=0; $i<count($results); $i++)
                        {
                            ##########  update all service cart row as per receipt no
                            $cancellation_order_id = 'C'.date('Y').time().$i++;
                            $service_cart_order_id = $cart_service->order_id;
                            $up['status'] = 3;
                            $up['cancellation_receipt_no'] = $cancellation_receipt_no;
                            $up['cancellation_order_id'] = $cancellation_order_id;
                            $up['cancellation_remarks'] = $postData['remarks'];
                            $up['cancellation_date'] = time();
                            $up['cancellation_by_user_id'] = Auth()->User()->id;
                            $up['cancellation_by_user_name'] = Auth()->User()->name;
                            OPD_Service_cart::where(['order_id'=>$service_cart_order_id])->update($up);
                            #########   after cancel cart service debit amount in doctor share commission
                            ##########  check order id is valid in doctor transaction table
                            $order_mode = $postData['const_type'];
                            $cart_order_id = $cancellation_order_id;
                            $order_type = 'OPD Service cancellation Comission';
                            $transacton_type = 'debit';
                            $doctor_transaction = $this->hospital_controller::get_doctor_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
                            if($doctor_transaction==true)
                            {
                                ##########  if  condition is true then debit transaction in doctor transaction table
                                $doctor_code = $doctor_transaction->member_code;
                                $doctor_credit = 0;
                                $doctor_debit = $doctor_transaction->credit;
                                $doctor_remarks = 'Deduct amount in doctor Account.';
                                $this->hospital_controller::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
                            }
                            #########   after cancel cart service debit amount in referral share commission
                            ##########  check order id is valid in referral_transactions table 
                            $referral_transaction = $this->hospital_controller::get_referal_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
                            if($referral_transaction==true)
                            {
                                ########## if condition is true then debit transaction in referral_transation table
                                $referral_code = $referral_code->referral_member_code;
                                $referral_credit = 0;
                                $referral_debit = $referral_transaction->credit;
                                $referral_remarks = 'Deduct amount in referral Account.';
                                $this->hospital_controller::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
                            }
                            ##########  after service cart cancellation refund share distribution insert data in opd transaction 
                            $order_receipt_no = $cart_order_id;
                            $transaction_type = 'credit';
                            $reason = 'Service Cancelled';
                            $credit_amount = $cart_service->opd_service_charge;
                            $debit_amount = 0;
                            $remarks = $postData['remarks'];
                            $payment_mode = '';
                            $this->hospital_controller::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount,  $remarks, $payment_mode);
                        }
                    }
                    else
                    {
                        return redirect()->back()->with('error','invalid receipt no.');
                    }
                }
                if($postData['const_type']=='ipd')
                {
                    $result = IPD_transaction::where(['receipt_no'=>$postData['receipt_no'],'status'=>1,'remarks'=>'Add Balance'])->first();

                    if($result)
                    {
                        $ipid = $result->ipid;
                        $uhid = $result->uhid;
                        $opid_ipid = $result->ipid;
                        $total_amount = $result->credit_amount;
                        $discount_amt = $result->discount_amt;
                        $paid_amount = $result->credit_amount;
                        $due_amount = 0;
                        $billNo = $result->appointment_number;
                        $user_hosp_wallet = get_user_by_id($result->user_id)->hospital_wallet_balance;
                        ##########   get ipd consulation from hospital controller
                        $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                        $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                        ##########   payment refund for cancel payment receipt
                        $balance_amt = $ipd_wallet_balance - $result->credit_amount;
                        $credit_amount = 0;
                        $debit_amount  = $result->credit_amount;
                        // $hospital_balance = $user_hosp_wallet + $result->credit_amount;
                        $transaction_type = 'Debit';
                        $reason = 'Receipt Cancellation';
                        $remarks = 'Debit transaction for Receipt Cancelled: '.$result->receipt_no;
                        $status = 0;
                        
                        ##########  insert data in ipd transaction table
                        $receipt_no = $cancellation_receipt_no;
                        $payment_mode = $result->payment_mode;
                        HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$status, $billNo);
                        ########## update ipd wallet balance
                        $up_ipd['ipd_wallet_balance'] = $balance_amt;
                        HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                        ##########  insert data in hospital transactions ##########
                        ########## variable for hospital transactions
                        
                        $order_receipt_no = $receipt_no;
                        $department_id = $ipd_consultation->department_id;
                        $order_mode = 'IPD';
                        $order_type = 'IPD Payment';
                        $credit = $credit_amount;
                        $debit = $debit_amount;
                        $balance = $user_hosp_wallet + $result->credit_amount;
                        $remarks = 'Receipt Cancelled: '.$result->receipt_no;
                        $hospital_controller = new HospitalController;
                        $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$remarks);
                        ########## update user hospital wallet
                        DB::table('users')->where(['id'=>$result->user_id])->update(['hospital_wallet_balance'=>$balance]);
                        ##########  update receipt status
                        IPD_transaction::where(['receipt_no'=>$postData['receipt_no'],'status'=>1])->update(['status'=>0]);
                    }
                }
                $dbIns = new HospitalReceiptCancel;
                $dbIns->receipt_no = $postData['receipt_no'];
                $dbIns->cancelation_no = $cancellation_receipt_no;
                $dbIns->service_type = strtoupper(@$postData['const_type']);
                $dbIns->uhid = $uhid;
                $dbIns->ipid_opid_other_id = $opid_ipid;
                $dbIns->total_amount = $total_amount;
                $dbIns->discount_amt = $discount_amt;
                $dbIns->paid_amount = $paid_amount;
                $dbIns->due_amount = $due_amount;
                $dbIns->payment_mode = $payment_mode;
                $dbIns->remarks = $postData['remarks'];
                $dbIns->created_by_id = Auth()->User()->id;
                $dbIns->created_by_name = Auth()->User()->name;
                $dbIns->timestamp = time();
                $dbIns->save();
                return $response = [
                    'status'=>'200',
                    'response'=>'success'
                ];
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with('success','Receipt Cancelled Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','Invalid Data');    
            }
        }
    }
}
