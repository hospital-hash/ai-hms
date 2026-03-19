<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IPD\IPD_Consultation;
use App\Models\Marketing\{
    MarketingProMaster,
    MarketingOpdIpdReferralCommission
};
use App\Models\Account\{
    AccountReferralDoctorPayment,
    AccountReferralDoctorPaymentCart,
    Account_counter_verify,
    AccountIncentiveDoctorPayment
};
use App\Models\Referral_by_master; 
use App\Models\Hospital\Hospital_payment_cancellation;
use DB;
use Illuminate\Support\Str;
use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
};
use App\Http\Controllers\Account\MasterAccountController;
use App\Models\Incentive\Incentive_incentive_master;


error_reporting(0);
class TransactonController extends Controller
{
    public $qr_code_name = '';
    public $currentTimeStamp = '';
    function __construct()
    {
        $this->currentTimeStamp = time();
        $this->qr_code_name = time().mt_rand(00,99);
    
    }
    function referralDoctorPayment(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['pro_master_id']]);
            }
            if($post_data['referral_master_id'] != '')
            {
                $consult->where(['referral_master_id'=>$post_data['referral_master_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $consult->where(['level_four_user_id'=>$post_data['user_id']]);
            }
            if($post_data['status'] != '')
            {
                $consult->where(['level_four_status'=>$post_data['status']]);
            }
            // $results = $consult->whereBetween('level_four_created_at',[$from_date,$to_date])->where('level_one_status','!=',null)->where('level_two_status','!=',null)->where('level_three_status','!=',null)->where('level_four_status','!=',null)->get();
            $results = $consult->whereBetween('created_at',[$from_date,$to_date])->where(['level_four_status'=>'accept'])->get();
            return view('account/transactions/referralDoctorPayment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();$services = array();
            return view('account/transactions/referralDoctorPayment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function store_referral_doctor_payment(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $post_data) 
            {
                $billNo = get_today_order_id('COMMB', 'account_referral_doctor_payments');
                // $receipt_no = get_today_order_id('COMMR', 'account_referral_doctor_payments');
                // $receipt_no = global_hospital_receipt_no();
                $flag=0;
                $currentTimeStamp = $this->currentTimeStamp;
                #########  make loop for commission data
                
                if($post_data['marketing_opd_ipd_referral_commission_id'])
                {
                    $commissionId = $post_data['marketing_opd_ipd_referral_commission_id'];
                    for($i=0; $i<count($post_data['marketing_opd_ipd_referral_commission_id']); $i++)
                    {
                        ##########   get marketing comission row
                        $markCommqry = MarketingOpdIpdReferralCommission::select('id','receipt_no','uhid','ipid_opid','service_type','total_amount','paid_amount','refund_amount','discount_amount','referral_master_id','marketing_pro_id','net_commission_amount')->where(['id'=>$commissionId[$i],'level_four_status'=>'accept'])->first();
                        
                        ##########  check account cart row are inserted or not
                        //$qry = AccountReferralDoctorPaymentCart::where(['mark_opd_ipd_ref_comm_id'=>$markCommqry->id])->first();
                        $qry = AccountReferralDoctorPaymentCart::where([
    'mark_opd_ipd_ref_comm_id' => $markCommqry->id,
    'ipid_opid' => $markCommqry->ipid_opid
           ])->first();

                         if($qry==false)
                        {
                            $flag=1;
                            $dbIns = new AccountReferralDoctorPaymentCart;
                            $dbIns->bill_no = $billNo;
                            $dbIns->receipt_no = $receipt_no;
                            $dbIns->mark_opd_ipd_ref_comm_id = $markCommqry->id;
                            $dbIns->uhid = $markCommqry->uhid;
                            $dbIns->ipid_opid = $markCommqry->ipid_opid;
                            $dbIns->service_type = $markCommqry->service_type;
                            $dbIns->total_bill_amt = $markCommqry->total_amount;
                            $dbIns->total_paid_amt = $markCommqry->paid_amount;
                            $dbIns->total_discount_amt = $markCommqry->discount_amount;
                            $dbIns->total_refund_amt = $markCommqry->refund_amount;
                            $dbIns->total_commission_amt = $markCommqry->net_commission_amount;
                            $dbIns->pro_member_id = $markCommqry->marketing_pro_id;
                            $dbIns->referral_master_id = $markCommqry->referral_master_id;
                            $dbIns->remarks = $post_data['remarks'];
                            $dbIns->center_code = Auth()->User()->center_code;
                            $dbIns->created_by_id = Auth()->User()->id;
                            $dbIns->created_by_name = Auth()->User()->name;
                            $dbIns->status = 1;
                            $dbIns->time_stamp = $currentTimeStamp;
                            $dbIns->save();
                        }
                    }
                    if($flag==1)
                    {
                        $receipt_no = global_hospital_receipt_no();
                        #########  insert data into referral doctor payment
                        $db = new AccountReferralDoctorPayment;
                        $db->bill_no = $billNo;
                        $db->receipt_no = $receipt_no;
                        $db->remarks = $post_data['remarks'];
                        $db->payment_mode = $post_data['payment_mode'];
                        $db->bank_id = $post_data['bank_id'];
                        $db->cheque_date = $post_data['cheque_date'];
                        $db->check_number = $post_data['check_number'];
                        $db->online_payment_type_id = $post_data['online_payment_type_id'];
                        $db->online_card_number = $post_data['online_card_number'];
                        $db->online_bank_id = $post_data['online_bank_id'];
                        $db->online_reference_no = $post_data['online_reference_no'];
                        $db->upi_number = $post_data['upi_number'];
                        $db->ifsc_code = $post_data['ifsc_code'];
                        $db->center_code = Auth()->User()->center_code;
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->status = 1;
                        $db->pro_member_id = $markCommqry->pro_member_id;
                        $db->referral_master_id = $markCommqry->referral_master_id;
                        $db->time_stamp = $currentTimeStamp;
                        $db->save();
                        update_hospital_receipt_no();
                        $lastInsId = $db->id;
                        $otherUrl = '/account/transaction/'.$currentTimeStamp.'/referral-doctor-payment-invoice/'.str_replace('/', '_', $billNo);
                        return $response = [
                            'status' => 200,
                            'msg'=> 'Data Submitted Successfully',
                            'other_url' => $otherUrl,
                        ];
                        
                    }
                    else
                    {
                        return $response = [
                            'status' => 201,
                            'msg'=> 'Invalid Data.',
                            'other_url' => '',
                        ];
                    }
                }
                else
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'No Item Selected.',
                        'other_url' => '',
                    ];
                }

                
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>$transaction_qry['msg']]);
            }
        }
    }
    function referralDoctorPaymentInvoice($time_stmp, $billNo)
    {
        $page_data = get_current_page_data();
        $result = AccountReferralDoctorPayment::where(['time_stamp'=>$time_stmp,'bill_no'=>str_replace('_','/',$billNo)])->first();
        $carts = AccountReferralDoctorPaymentCart::where(['bill_no'=>str_replace('_','/',$billNo)])->get();
        return view('account/transactions/referralDoctorPaymentInvoice',['result'=>$result,'carts'=>$carts,'page_data'=>$page_data]);
    }
    function counter_verify(Request $request,$type,$id='',$timestmp='')
    {
        if($type=='pharmacy' || $type=='hospital')
        {
            $page_data = get_current_page_data();
            if($type=='pharmacy')
            {
                $counters = DB::table('ph_counter_collections')->get();
            }
            if($type=='hospital')
            {
                $counters = DB::table('hospital_counter_collections')->get();
            }
            $row = '';
            if($id || $timestmp)
            {
                if($type=='pharmacy')
                {
                    $row = DB::table('ph_counter_collections')->where(['id'=>$id, 'timestamp'=>$timestmp])->first();
                }
                if($type=='hospital')
                {
                    $row = DB::table('hospital_counter_collections')->where(['id'=>$id, 'timestamp'=>$timestmp])->first();
                }
            }
            return view('account/transactions/counter_verify',['counters'=>$counters,'page_data'=>$page_data,'type'=>$type,'row'=>$row,'id'=>$id,'timestamp'=>$timestmp]);
        }
    }
    function store_counter_verify(Request $request,$type,$id='',$timestmp='')
    {
        $post_data = $request->post();
        if(($type=='pharmacy' || $type=='hospital') && $post_data)
        {
            if($id || $timestmp)
            {
                if($type=='pharmacy')
                {
                    $row = DB::table('ph_counter_collections')->where(['id'=>$id, 'timestamp'=>$timestmp])->first();
                }
                if($type=='hospital')
                {
                    $row = DB::table('hospital_counter_collections')->where(['id'=>$id, 'timestamp'=>$timestmp])->first();
                }
            }
            $checkQry = Account_counter_verify::where(['type'=>$type,'statment_id'=>$id,'statemnt_no'=>$row->statment_no])->first();
            if($checkQry)
            {
                return redirect('account/transaction/'.$type.'-counter-verify')->with(['error'=>'Data Already Added']);
            }
            else
            {
               $data = new Account_counter_verify;
                $data->type = $type;
                $data->statment_id = $id;
                $data->statemnt_no = $row->statment_no;
                $data->remarks = $post_data['remarks'];
                $data->center_code = Auth()->User()->center_code;
                $data->created_by_id = Auth()->User()->id;
                $data->created_by_name = Auth()->User()->name;
                $data->status = 1;
                $data->timestamp = $this->currentTimeStamp;
                $data->save();
                return redirect('account/transaction/'.$type.'-counter-verify')->with(['success'=>'Counter Verify Successfully']);
            }
        }
    }
    
    function payment_cancellation(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'ipid' => 'required',
                'receipt_number' => 'required',
                'submit_button' => 'required',
            ]);
            $ipdQry = get_ipd_consultations_by_id($post_data['ipid']);
            if($ipdQry)
            {
                $uhid = $ipdQry->member_code;
                $ipid = $ipdQry->ip_id;
                $row = DB::table('ipd_transactions')->where(['receipt_no'=>$post_data['receipt_number'],'ipid'=>$post_data['ipid']])->first();
                $cancellation = Hospital_payment_cancellation::where(['receipt_no'=>$post_data['receipt_number'],'opid_ipid'=>$post_data['ipid']])->whereIn('status',[0,1])->first();
                if($row==true && $cancellation==false)
                {
                    if($post_data['submit_button']=='find_receipt')
                    {
                        return view('account/transactions/payment_cancellation',['post_data'=>$post_data,'row'=>$row]);
                    }
                    
                    if($post_data['submit_button']=='cancel_payment')
                    {
                        $validated = $request->validate([
                            'remarks' => 'required',
                         ]);
                        $ins = new Hospital_payment_cancellation;
                        $ins->uid = Str::uuid()->toString();
                        $ins->module = 'IPD';
                        $ins->opid_ipid = $ipid;
                        $ins->uhid = $uhid;
                        $ins->receipt_no = $row->receipt_no;
                        $ins->amount = $row->credit_amount;
                        $ins->request_by_id = Auth()->User()->id;
                        $ins->request_by_name = Auth()->User()->name;
                        $ins->center_code = Auth()->User()->code;
                        $ins->time_stamps = time();
                        $ins->request_remarks = $post_data['remarks'];
                        $ins->status = 0;
                        $ins->save();
                        return redirect()->back()->with('success','Payment Cancelled Request Send Successfully');
                        






                        dd($post_data);
                        // ##########  update ipd wallet balance #########
                        // $balance_amt = $ipdQry->ipd_wallet_balance + $row->credit_amount;
                        // $up_ipd['ipd_wallet_balance'] = $balance_amt;
                        // $up_ipd['total_ipd_refund'] = $ipdQry->total_ipd_refund + $debit_amt;
                        // HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                        // ##########  insert data in hospital transactions ##########
                        // ########## variable for hospital transactions
                        // $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                        // $hospital_balance = $user_hosp_wallet - $row->credit_amount;
                        // $order_receipt_no = $row->receipt_no;
                        // $department_id = $ipdQry->department_id;
                        // $order_mode = 'IPD';
                        // $order_type = 'IPD Payment Cancellation';
                        // $transaction_type = 'debit';
                        // $credit = 0;
                        // $debit = $row->credit_amount;
                        // $balance = $hospital_balance;
                        // $remarks = $post_data['remarks'];
                        // $payment_mode = $row->payment_mode;
                        // $bank_id = $row->bank_id;
                        // $cheque_date = $row->cheque_date;
                        // $check_number = $row->check_number;
                        // $online_payment_type_id = $row->online_payment_type_id;
                        // $online_card_number = $row->online_card_number;
                        // $online_bank_id = $row->online_bank_id;
                        // $online_reference_no = $row->online_reference_no;
                        // $billNo = $ipdQry->appointment_number;
                        // $hospital_controller = new HospitalController;
                        // $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks,$billNo);
                        // ########## update user hospital wallet
                        // $paid_amount = $row->credit_amount;
                        // $hospital_controller->user_hospital_balance($payment_mode, $transaction_type, $paid_amount);
                        // ########## update ipd transaction row
                        // $upTxn['cancellation_by_id'] = Auth()->User()->id;
                        // $upTxn['cancellation_by_name'] = Auth()->User()->name;
                        // $upTxn['cancellation_date'] = time();
                        // $upTxn['status'] = 0;
                        // $upTxn['cancellation_remarks'] = $post_data['remarks'];
                        // DB::table('ipd_transactions')->where(['receipt_no'=>$post_data['receipt_number'],'ipid'=>$post_data['ipid'],'id'=>$row->id,'status'=>1])->update($upTxn);
                        // return redirect()->back()->with('success','Payment Cancelled Successfully');
                    }
                } 
                else
                {
                    if($row==false)
                    {
                        $message = "Invalid Receipt Number for IPID: ".$post_data['ipid'];
                    }
                    if($cancellation->status==1)
                    {
                        $message = "This Receipt Alrady Cancelled Successfully";
                    }
                    if($cancellation->status==0)
                    {
                        $message = "This Receipt Alrady Request for Cancellation, Waiting for Approval.";
                    }
                    return redirect()->back()->with('error',$message);
                }
            }
            else
            {
                return redirect()->back()->with('error','Invalid IPID.');
            }  
        }
        else
        {
            return view('account/transactions/payment_cancellation');
        }
    }
    function incentive_payments(Request $request, MasterAccountController $masterAccountController, string $uid = '', string $timestmp = '')
    // : \Illuminate\View\View
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Incentive_doctor_incentive::with('incentiveCart')
            ->whereHas('incentiveCart', function($query) {
                $query->where('status', 1);
            })
            ->get();
        
        if($uid==true && $timestmp==true)
        {
            $page_data['row'] = Incentive_doctor_incentive::where(['status'=>1,'uid'=>$uid])
            ->with(['incentiveCart'=>function($query){
                $query->select('uid','receipt_no', 'order_id','module','uhid','ipid_opid','company_id','request_type','doctor_id','patient_name','company_name','department_name','total_paid_amount_for_patient','total_due_amount_for_patient','patient_total_charge_for_incentive','doctor_incentive_amount_for_patient','patient_percent','patient_share','settle_patient_share','patient_settlement_status')
                      ->where(['status'=> 1,'module'=>'ipd']);
            }])
            ->first();
            foreach($page_data['row']->incentiveCart as $cart)
            {
                $cartData = [
                    'module' =>$cart->module,
                    'uid' =>$cart->uid,
                    'uhid' =>$cart->uhid,
                    'ipid_opid' =>$cart->ipid_opid,
                    'company_id' => $cart->company_id,
                    'request_type' => $cart->request_type,
                    'doctor_id'=>$cart->doctor_id,
                    'patient_name' => $cart->patient_name,
                    'company_name' => $cart->company_name,
                    'department_name' => $cart->department_name,
                    'total_paid_amount_for_patient' =>$cart->total_paid_amount_for_patient,
                    'total_due_amount_for_patient' => $cart->total_due_amount_for_patient,
                    'patient_total_charge_for_incentive' => $cart->patient_total_charge_for_incentive,
                    'doctor_incentive_amount_for_patient'=>$cart->doctor_incentive_amount_for_patient,
                    'patient_percent' => $cart->patient_percent,
                    'patient_share' => $cart->patient_share,
                    'settle_patient_share' => $cart->settle_patient_share,
                    'patient_settlement_status' => $cart->patient_settlement_status,
                ];
                $page_data['patientIncentive'][] = $masterAccountController->calculateIpdIncentiveCommission($cartData);
            }
        }
        // dd($page_data['patientIncentive']);
        return view('account/transactions/incentive_payment',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestmp]);
    }
    function store_incentive_payment(Request $request,MasterAccountController $masterAccountController,$uid='',$timestmp='')
    {
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'payment_mode' => 'required',
                'remarks' => 'required',
                'incentive_tds_percent' => 'required',
            ]);
            $row = Incentive_doctor_incentive::where(['status'=>1,'uid'=>$uid])
            ->with(['incentiveCart'=>function($query) use ($post_data){
                $query->select('uid','receipt_no', 'order_id','module','uhid','ipid_opid','company_id','request_type','doctor_id','patient_name','company_name','department_name','total_paid_amount_for_patient','total_due_amount_for_patient','patient_total_charge_for_incentive','doctor_incentive_amount_for_patient','patient_percent','patient_share','settle_patient_share','patient_settlement_status')
                    ->whereIn('uid',$post_data['cartUuid'])
                    ->where(['status'=> 1]);
            }])
            ->first();
            $settleUuId = [];
            if($row==true && count($row->incentiveCart)>0)
            {
                if($request->incentive_tds_percent>100)
                {
                    return redirect()->back()->with(['error'=>"Invalid TDS Amount."]);
                }
                $flag = 0;
                foreach($row->incentiveCart as $cart)
                {
                    $cartData = [
                        'module' =>$cart->module,
                        'uid' =>$cart->uid,
                        'uhid' =>$cart->uhid,
                        'ipid_opid' =>$cart->ipid_opid,
                        'company_id' => $cart->company_id,
                        'request_type' => $cart->request_type,
                        'doctor_id'=>$cart->doctor_id,
                        'patient_name' => $cart->patient_name,
                        'company_name' => $cart->company_name,
                        'department_name' => $cart->department_name,
                        'total_paid_amount_for_patient' =>$cart->total_paid_amount_for_patient,
                        'total_due_amount_for_patient' => $cart->total_due_amount_for_patient,
                        'patient_total_charge_for_incentive' => $cart->patient_total_charge_for_incentive,
                        'doctor_incentive_amount_for_patient'=>$cart->doctor_incentive_amount_for_patient,
                        'patient_percent' => $cart->patient_percent,
                        'patient_share' => $cart->patient_share,
                        'settle_patient_share' => $cart->settle_patient_share,
                        'patient_settlement_status' => $cart->patient_settlement_status,
                    ];
                    $page_data['patientIncentive'][] = $masterAccountController->calculateIpdIncentiveCommission($cartData);
                }
                foreach(@$page_data['patientIncentive'] as $consult)
                {
                    if($consult['request_type']=='admitted' && $consult['incentive_status']=='Paid')
                    {
                            $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                            $total_paid_amount_for_patient += $consult['totalPatientPaid'];
                            $total_due_amount_for_patient += $consult['totalOutStanding'];
                            $patient_total_charge_for_incentive += $patient_charge_for_incentive;
                    }
                }

                $doctor = get_member_selected_rows_by_member_code($row->doctor_id);
                $doctor_incentive_amount_for_patient = (($patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $doctor_incentive_amount_for_patient = ($doctor_incentive_amount_for_patient>0) ? $doctor_incentive_amount_for_patient : 0;
                #################################################################################
                foreach(@$page_data['patientIncentive'] as $consult)
                {
                    $patient_total_charge_for_incentive = 0;$settlePatientShare = $settlePatientPercent = 0;
                    $patientPercent = $patientShare = $settlePatientShare = $settlePatientPercent = 0;
                    if($consult['request_type']=='admitted')
                    {
                        $total_hosptal_charge_after_discount += $consult['hospitalCharge'];
                        $total_pharmacy_charge_after_discount += $consult['totalPharmacyChargeAfterDiscount'];
                        $total_implant_charge_after_discount += $consult['implantChargeAfterDiscount'];
                        $total_patient_bill_amt += $consult['totalPatientBill'];
                        $total_paid_amount += $consult['totalPatientPaid'];
                        $total_tds_amount += $consult['totalTds'];
                        $total_refund_amount += $consult['totalRefund'];
                        $total_due_amount += $consult['totalOutStanding'];
                        $consult['patient_total_charge_for_incentive'];
                        $total_patient_total_charge_for_incentive += $consult['patient_total_charge_for_incentive'];
                        $total_free_patient_total_charge_for_incentive += $consult['free_patient_total_charge_for_incentive'];

                        
                        $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                        $patient_total_charge_for_incentive += $patient_charge_for_incentive;

                        $patientPercent = $consult['patient_percent'];//($consult['totalPatientPaid'] + $consult['totalOutStanding'])/($total_paid_amount_for_patient+$total_due_amount_for_patient);
                            // $patientPercent = floor($patientPercent * 100) / 100;
                        $patientShare = $consult['patient_share'];//$patientPercent*$doctor_incentive_amount_for_patient;
                    }
                    $settle_total_patient_total_charge_for_incentive += $consult['settle_patient_total_charge_for_incentive'];
                    $settle_total_free_patient_total_charge_for_incentive += $consult['settle_free_patient_total_charge_for_incentive'];
                    if($consult['settlementStatus']==1 && $consult['settle_incentive_status']=='Paid')
                    {
                        $settlePatientPercent = $consult['patient_percent'];//($consult['totalPatientPaid'] + $consult['totalOutStanding'])/($total_paid_amount_for_patient+$total_due_amount_for_patient);
                        // $settlePatientPercent = floor($settlePatientPercent * 100) / 100;
                        $settlePatientShare = $consult['patient_share'];//$settlePatientPercent*$doctor_incentive_amount_for_patient;
                    }
                    ///////////////////////////////////////////////////////////////////////////////////
                    $totalPersonalIncAmount += $consult['personalIncAmount'];
                    $totalSettlePersonalIncAmt += $consult['settlePersonalIncAmount'];
                    $totalInterDeptIncAmount += $consult['interDeptIncAmount'];
                    $totalSettleInterDeptIncAmt += $consult['settleInterDeptIncAmount'];
                    ###################################################################################
                    if($consult['settlementStatus']==1)
                    {
                        $settleUuId[] = $consult['uid'];
                        $settleCart['ipd_paid_amt'] = $consult['totalPatientPaid'];
                        $settleCart['ipd_tds_amount'] = $consult['totalTds'];
                        $settleCart['ipd_refund_amount'] = $consult['totalRefund'];
                        $settleCart['ipd_hospital_amt'] = $consult['hospitalCharge'];
                        $settleCart['ipd_hospital_discount'] = $consult['hospitalDiscount'];
                        $settleCart['ipd_pharmacy_amt'] = $consult['totalPharmacyCharge'];
                        $settleCart['ipd_pharmacy_discount'] = $consult['totalPharmacyDiscount'];
                        $settleCart['ipd_implant_amt'] = $consult['implantBill'];
                        $settleCart['ipd_implant_discount'] = $consult['implantDiscount'];
                        $settleCart['ipd_due_amount'] = $consult['totalOutStanding'];
                        $settleCart['total_commission_amount'] = $consult['patient_total_charge_for_incentive'];
                        $settleCart['free_commission_amount'] = $consult['free_patient_total_charge_for_incentive'];
                        $settleCart['status'] = 3;
                        Incentive_doctor_incentive_cart::where(['uid'=>$consult['uid']])->update($settleCart);
                    }
                    // $settle_total_patient_share += $settlePatientShare;
                    $patientPaidTds = $consult['totalPatientPaid'] + $consult['totalTds'];
                    $patientTotalBill = $consult['totalPatientBill'] ?? 0;
                    $newSharePercent = $newShareAmount = $shareDeduction = 0;
                    if($consult['patient_settlement_status']==1)
                    {
                        $settlePatientShare = $settlePatientShare;
                    }
                    else
                    {
                        $newSharePercent = ($patientTotalBill > 0) ? ($patientPaidTds / $patientTotalBill) : 0;

                        $newShareAmount = $settlePatientShare * $newSharePercent;
                        $shareDeduction = $patientShare - $newShareAmount;
                        $settlePatientShare = $newShareAmount;
                    }

                    $settle_total_patient_share += $settlePatientShare;
                }
                ///// all incentive amount calculation
                $doctor = get_member_selected_rows_by_member_code($row->doctor_id);
                $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                $doctor->personal_incentive_percent;
                $persnoalIncentiveAmount = ($doctor_incentive_amount * $doctor->personal_incentive_percent)/100;
                /////   settle incentive amount calculation
                $doctor = get_member_selected_rows_by_member_code($row->doctor_id);
                $settle_doctor_incentive_amount = (($settle_total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $settle_doctor_incentive_amount = ($settle_doctor_incentive_amount>0) ? $settle_doctor_incentive_amount : 0;
                $doctor->personal_incentive_percent;

                $totalIncentiveAmount = round($doctor_incentive_amount + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalInterDeptIncAmount);
                
                // $totalSettleIncentiveAmount = round($settle_doctor_incentive_amount + $settle_total_free_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt);
                // echo $settle_total_patient_share.' - '.$settle_total_free_patient_total_charge_for_incentive.' - '.$totalSettlePersonalIncAmt.' - '.$totalSettleInterDeptIncAmt; 
                // echo "<br>";
                $totalSettleIncentiveAmount = round($settle_total_patient_share + $settle_total_free_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt); 
                $uuid = Str::uuid()->toString();
                $receipt_no = global_hospital_receipt_no();
                $billNo = get_today_order_id('COMMB', 'incentive_doctor_incentives');
                $ins = new AccountIncentiveDoctorPayment();
                $ins->uid = $uuid;
                $ins->idi_id = $row->id;
                $ins->bill_no = $billNo;
                $ins->receipt_no = $receipt_no;
                $ins->module = $row->module;
                $ins->doctor_id = $row->doctor_id;
                $ins->doctor_name = $row->doctor_name;
                $ins->total_incentive_commission_amount = $totalIncentiveAmount;
                $ins->total_free_patient_commission_amt = $total_free_patient_total_charge_for_incentive;
                $ins->total_personal_incentive_amount = $totalPersonalIncAmount;
                $ins->total_inter_department_incentive_amount = $totalInterDeptIncAmount;
                $ins->settle_incentive_commission_amount = $totalSettleIncentiveAmount;
                $ins->settle_free_patient_commission_amt = $settle_total_free_patient_total_charge_for_incentive;
                $ins->settle_personal_incentive_amount = $totalSettlePersonalIncAmt;
                $ins->settle_inter_department_incentive_amount = $totalSettleInterDeptIncAmt;
                $ins->other_commission_amount = 0;
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->status = 0;                    
                $ins->tds_percent = $request->incentive_tds_percent;
                $ins->account_bill_no = $billNo;
                $ins->account_receipt_no = $receipt_no;
                $ins->account_remarks = $post_data['remarks'];
                $ins->payment_mode = $post_data['payment_mode'];
                $ins->bank_id = $post_data['bank_id'];
                $ins->cheque_date = $post_data['cheque_date'];
                $ins->check_number = $post_data['check_number'];
                $ins->online_payment_type_id = $post_data['online_payment_type_id'];
                $ins->online_card_number = $post_data['online_card_number'];
                $ins->online_bank_id = $post_data['online_bank_id'];
                $ins->online_reference_no = $post_data['online_reference_no'];
                $ins->upi_number = $post_data['upi_number'];
                $ins->payment_by_id = Auth()->User()->id;
                $ins->payment_by_name = Auth()->User()->name;
                $ins->payment_date = date('Y-m-d H:i:s');
                $ins->status = 1;
                $ins->save();
                $account_incentive_doctor_payment_id = DB::getPdo()->lastInsertId();
                // update cart table as with bill no
                
                $upCart['account_incentive_doctor_payment_id'] = $account_incentive_doctor_payment_id;
                $qry = Incentive_doctor_incentive_cart::where(['receipt_no'=>$row->receipt_no,'account_incentive_doctor_payment_id'=>null])->get();
                if(!$qry)
                {
                    AccountIncentiveDoctorPayment::where(['id'=>$id])->update(['status'=>2]);
                }
                Incentive_doctor_incentive_cart::whereIn('uid',$settleUuId)->update($upCart);
                $account_total_incentive = $totalSettleIncentiveAmount +  $row->account_total_incentive;
                Incentive_doctor_incentive::where(['id'=>$row->id])->update(['account_total_incentive'=>$account_total_incentive]);
                $otherUrl = '/account/transaction/'.$uuid.'/account-incentive-doctor-payment-invoice/'.$account_incentive_doctor_payment_id;
                return redirect('account/transaction/incentive-doctor-payment')->with(['success'=>'Doctor Incentive Payment done Successfully.','other_url'=>$otherUrl]);
            
            }
            else
            {
                return redirect('account/transaction/incentive-doctor-payment')->with('error','Invalid Data.');
            }
            
        }
    }
    function incentive_doctor_payment(Request $request, MasterAccountController $masterAccountController, string $uid = '', string $timestmp = '')
    {
        $page_data = get_current_page_data();
        // $page_data['results'] = Incentive_doctor_incentive::with('incentiveCart')->where(['status'=>1])->get();
        $page_data['results'] = Incentive_doctor_incentive::with('incentiveCart')
            ->whereHas('incentiveCart', function($query) {
                $query->where('status', 1);
            })
            ->get();
        if($uid==true && $timestmp==true)
        {
            $page_data['row'] = Incentive_doctor_incentive::where(['status'=>1,'uid'=>$uid])
            ->with(['incentiveCart'=>function($query){
                $query->select('uid','receipt_no', 'order_id','module','uhid','ipid_opid','company_id','request_type','doctor_id','patient_name','company_name','department_name','total_paid_amount_for_patient','total_due_amount_for_patient','patient_total_charge_for_incentive','doctor_incentive_amount_for_patient','patient_percent','patient_share','settle_patient_share','patient_settlement_status')
                      ->where(['status'=> 1,'module'=>'ipd']);
            }])
            ->first();
            foreach($page_data['row']->incentiveCart as $cart)
            {
                $cartData = [
                    'module' =>$cart->module,
                    'uid' =>$cart->uid,
                    'uhid' =>$cart->uhid,
                    'ipid_opid' =>$cart->ipid_opid,
                    'company_id' => $cart->company_id,
                    'request_type' => $cart->request_type,
                    'doctor_id'=>$cart->doctor_id,
                    'patient_name' => $cart->patient_name,
                    'company_name' => $cart->company_name,
                    'department_name' => $cart->department_name,
                    'total_paid_amount_for_patient' =>$cart->total_paid_amount_for_patient,
                    'total_due_amount_for_patient' => $cart->total_due_amount_for_patient,
                    'patient_total_charge_for_incentive' => $cart->patient_total_charge_for_incentive,
                    'doctor_incentive_amount_for_patient'=>$cart->doctor_incentive_amount_for_patient,
                    'patient_percent' => $cart->patient_percent,
                    'patient_share' => $cart->patient_share,
                    'settle_patient_share' => $cart->settle_patient_share,
                    'patient_settlement_status' => $cart->patient_settlement_status,
                ];
                $page_data['patientIncentive'][] = $masterAccountController->calculateIpdIncentiveCommission($cartData);
            }

            foreach(@$page_data['patientIncentive'] as $consult)
            {
                if($consult['request_type']=='admitted' && $consult['incentive_status']=='Paid')
                {
                    $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                    $total_paid_amount_for_patient += $consult['totalPatientPaid'];
                    $total_due_amount_for_patient += $consult['totalOutStanding'];
                    $patient_total_charge_for_incentive += $patient_charge_for_incentive;
                }
                if($consult['request_type']=='operative' && $consult['incentive_status']=='Paid')
                {
                    $operative_patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                    $total_operative_paid_amount_for_patient += $consult['totalPatientPaid'];
                    $total_operative_due_amount_for_patient += $consult['totalOutStanding'];
                    $patient_operative_total_charge_for_incentive += $operative_patient_charge_for_incentive;
                }           
            }

            $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
            if($consult['request_type']=='admitted')
            {
                $doctor_incentive_amount_for_patient = (($patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $doctor_incentive_amount_for_patient = ($doctor_incentive_amount_for_patient>0) ? $doctor_incentive_amount_for_patient : 0;
            }
            if($consult['request_type']=='operative')
            {
                $operative_doctor_incentive_amount_for_patient = (($patient_operative_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $operative_doctor_incentive_amount_for_patient = ($operative_doctor_incentive_amount_for_patient>0) ? $operative_doctor_incentive_amount_for_patient : 0;
            }
            #################################################################################
            foreach(@$page_data['patientIncentive'] as $consult)
            {
                $ipdPatient = get_ipd_consultations_selected_row_by_ipid($consult['ipid_opid']);
                $ipdBillDetails = get_ipd_current_ipd_bill_amount_by_ipid_uhid($consult['ipid_opid'],$consult['uhid']);
                $patient_total_charge_for_incentive = 0;$settlePatientShare = $settlePatientPercent = $settleOtherPatientShare = 0;
                $patientPercent = $patientShare = $settlePatientShare = $settlePatientPercent = $newOtherSettleSharePercent = 0;
                if($consult['request_type']=='admitted' || $consult['request_type']=='personal' || $consult['request_type']=='operative')
                {
                    if($consult['incentive_status']=='Paid')
                    {
                        $total_hosptal_charge_after_discount += $consult['hospitalCharge'];
                        $total_pharmacy_charge_after_discount += $consult['totalPharmacyChargeAfterDiscount'];
                        $total_implant_charge_after_discount += $consult['implantChargeAfterDiscount'];
                        $total_patient_bill_amt += $consult['totalPatientBill'];
                        $total_paid_amount += $consult['totalPatientPaid'];
                        $total_tds_amount += $consult['totalTds'];
                        $total_refund_amount += $consult['totalRefund'];
                        $total_due_amount += $consult['totalOutStanding'];
                        $total_write_of_amount += $consult['totalWriteOfAmount'];
                        $consult['patient_total_charge_for_incentive'];
                        
                        $patient_net_incentive_bill_after_deduction = $consult['totalPatientPaid'] + $consult['totalOutStanding'] + $consult['totalTds'] - $patient_implant_charge_for_incentive - $consult['totalRefund'] - $consult['totalWriteOfAmount'];

                        $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                        $patient_total_charge_for_incentive += $patient_charge_for_incentive;

                        $patientPercent = $consult['patient_percent'];
                        $patientShare = $consult['patient_share'];
                    }
                    
                    $total_patient_total_charge_for_incentive += $consult['patient_total_charge_for_incentive'];
                    $total_free_patient_total_charge_for_incentive += $consult['free_patient_total_charge_for_incentive'];
                    $settle_total_patient_total_charge_for_incentive += $consult['settle_patient_total_charge_for_incentive'];
                    $settle_total_free_patient_total_charge_for_incentive += $consult['settle_free_patient_total_charge_for_incentive'];
                   
                    if($consult['settlementStatus']==1 && $consult['settle_incentive_status']=='Paid')
                    {
                        $denominator = $total_paid_amount_for_patient + $total_due_amount_for_patient;
                        if ($denominator != 0) {
                            $settlePatientPercent = ($consult['totalPatientPaid'] + $consult['totalOutStanding']) / $denominator;
                        } else {
                            $settlePatientPercent = 0; // or null or handle as needed
                        }
                            if($consult['request_type']=='admitted')
                        {
                            $settlePatientShare = $patientShare;//$consult['settle_patient_share'];
                        }
                    }
                    ##### condition for other
                    if($consult['settlementStatus']==1)
                    {
                        
                        if($consult['request_type']!='admitted')
                        {
                            if($consult['settle_patient_share']==0)
                            {
                                $newOtherSettleSharePercent = ($consult['totalPatientBill'] > 0) ? (($consult['totalPatientPaid'] + $consult['totalTds'] - $consult['totalRefund']) / $consult['totalPatientBill']) : 0;;
                                $settleOtherPatientShare =  $patientShare * $newOtherSettleSharePercent;
                            }
                            else
                            {
                                $settleOtherPatientShare = $consult['settle_patient_share'];
                            }
                        }
                    }
                    if($request->post())
                    {
                        if($consult['settlementStatus']==1)
                        {
                            $settleUuId[] = $consult['uid'];
                            $settleCart['ipd_paid_amt'] = $consult['totalPatientPaid'];
                            $settleCart['ipd_tds_amount'] = $consult['totalTds'];
                            $settleCart['ipd_refund_amount'] = $consult['totalRefund'];
                            $settleCart['ipd_hospital_amt'] = $consult['hospitalCharge'];
                            $settleCart['ipd_hospital_discount'] = $consult['hospitalDiscount'];
                            $settleCart['ipd_pharmacy_amt'] = $consult['totalPharmacyCharge'];
                            $settleCart['ipd_pharmacy_discount'] = $consult['totalPharmacyDiscount'];
                            $settleCart['ipd_implant_amt'] = $consult['implantBill'];
                            $settleCart['ipd_implant_discount'] = $consult['implantDiscount'];
                            $settleCart['ipd_due_amount'] = $consult['totalOutStanding'];
                            $settleCart['total_commission_amount'] = $consult['patient_total_charge_for_incentive'];
                            $settleCart['free_commission_amount'] = $consult['free_patient_total_charge_for_incentive'];
                            $settleCart['status'] = 3;
                            Incentive_doctor_incentive_cart::where(['uid'=>$consult['uid']])->update($settleCart);
                        }
                    }

                }
                ///////////////////////////////////////////////////////////////////////////////////
                $totalPersonalIncAmount += $consult['personalIncAmount'];
                $totalSettlePersonalIncAmt += $settleOtherPatientShare;
                $totalInterDeptIncAmount += $consult['interDeptIncAmount'];
                $totalSettleInterDeptIncAmt += $consult['settleInterDeptIncAmount'];
                // $settle_total_patient_share += $settlePatientShare;
                $patientPaidTds = $consult['totalPatientPaid'] + $consult['totalTds'];
                $patientTotalBill = $consult['totalPatientBill'] ?? 0;
                $shareDeduction = $newShareAmount = $newSharePercent = 0;

                if($consult['patient_settlement_status']==1)
                {
                    $settlePatientShare = $settlePatientShare;
                    $newSharePercent = ($patientTotalBill > 0) ? (($patientPaidTds - $consult['totalRefund']) / $patientTotalBill) : 0;
                    $newShareAmount = $settlePatientShare * $newSharePercent;
                }
                else
                {
                    $newSharePercent = ($patientTotalBill > 0) ? (($patientPaidTds - $consult['totalRefund']) / $patientTotalBill) : 0;
                    $newShareAmount = $settlePatientShare * $newSharePercent;
                    $shareDeduction = $patientShare - $newShareAmount;
                    $settlePatientShare = $newShareAmount;
                }
                $settle_total_patient_share += $newShareAmount;
                $total_patient_net_incentive_bill_after_deduction += $patient_net_incentive_bill_after_deduction;

                if($consult['request_type']=='operative')
                {
                    $doctor_incentive_amount_for_patient = $operative_doctor_incentive_amount_for_patient;
                    $total_due_amount_for_patient = $total_operative_due_amount_for_patient;
                    $total_paid_amount_for_patient = $total_operative_paid_amount_for_patient;
                }
                if($consult['request_type']=='admitted')
                {
                    $doctor_incentive_amount_for_patient = $doctor_incentive_amount_for_patient;
                    $total_due_amount_for_patient = $total_due_amount_for_patient;
                    $total_paid_amount_for_patient = $total_paid_amount_for_patient;
                }
                if($consult['request_type']=='personal')
                {
                    $doctor_incentive_amount_for_patient = $consult['doctor_incentive_amount_for_patient'];
                    $total_due_amount_for_patient = $total_personal_due_amount_for_patient;
                    $total_paid_amount_for_patient = $total_personal_paid_amount_for_patient;
                }
                

                $otCommission = DB::table('incentive_ipd_ot_shares')->where(['type'=>'admitted','ipid'=>$consult['ipid_opid'],'status'=>0])->first();
                switch ($consult['request_type']) {
                    case 'admitted':
                        $OtShare = empty($otCommission->percent)
                            ? ($newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare)
                            : ($newShareAmount * $otCommission->percent) / 100;

                        $netShareAmount += $OtShare;
                        break;

                    // case 'operative':
                    //     if (empty($otCommission->percent)) {
                    //         $OtShare = $newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare;
                    //     } else {
                    //         $OtShare = $otCommission->patient_share 
                    //                 - (($otCommission->patient_share * $otCommission->percent) / 100);
                    //         $totalOperativeShare += $OtShare;
                    //     }

                    //     $netShareAmount += $OtShare;
                    //     break;
                
                    case 'operative':
                            if($otCommission->ot_share>0)
                            {
                                $OtShare = $otCommission->ot_share;
                            }
                            else
                            {
                                $OtShare = $otCommission->patient_share 
                                        - (($otCommission->patient_share * $otCommission->percent) / 100);
                                
                            }
                            $totalOperativeShare += $OtShare;
                            $netShareAmount += $OtShare;
                            break;

                    default:
                        $OtShare = empty($otCommission->percent)
                            ? ($newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare)
                            : ($newShareAmount * $otCommission->percent) / 100;

                        $netShareAmount += $OtShare;
                        break;
                }

                if($request->post())
                {
                    // update ot cart record status
                    DB::table('incentive_ipd_ot_shares')->where(['type'=>'admitted','ipid'=>$consult['ipid_opid'],'status'=>0])->update(['status'=>1]);
                }
            }
            
            $generalPatientShare = $page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive; 
            $generalPatientShare = max(0, $generalPatientShare);

            $page_data['netShareAmount'] = $netShareAmount + $total_free_patient_total_charge_for_incentive;
            $page_data['totalOperativeShare'] = $totalOperativeShare;
            ///// all incentive amount calculation
            $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
            $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
            $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
            $doctor->personal_incentive_percent;
            $persnoalIncentiveAmount = ($doctor_incentive_amount * $doctor->personal_incentive_percent)/100;
            /////   settle incentive amount calculation
            $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
            $settle_doctor_incentive_amount = (($settle_total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
            $settle_doctor_incentive_amount = ($settle_doctor_incentive_amount>0) ? $settle_doctor_incentive_amount : 0;
            $doctor->personal_incentive_percent;
            $page_data['total_write_of_amount'] = $total_write_of_amount;
            $page_data['totalIncentiveAmount'] = round($netShareAmount + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalSettleInterDeptIncAmt);
            // $page_data['totalSettleIncentiveAmount'] = round($settle_doctor_incentive_amount + $settle_total_free_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt); 
            $page_data['totalSettleIncentiveAmount'] = round($settle_total_patient_share + $settle_total_free_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt); 
            $page_data['total_free_patient_total_charge_for_incentive'] = $total_free_patient_total_charge_for_incentive; 
            
            $page_data['totalPersonalIncAmount'] = $totalPersonalIncAmount;        
            $page_data['totalInterDeptIncAmount'] = $totalInterDeptIncAmount;
            $page_data['totalOperativeShare'] = $totalOperativeShare;

            $settleJanhitAmount =
                ($page_data['row']->other_commission_amount > 0)
                    ? round($page_data['row']->other_commission_amount)
                    : round($page_data['total_free_patient_total_charge_for_incentive']);
            
            if($request->post())
            {   
                $post_data = $request->post();
                $uuid = Str::uuid()->toString();
                $receipt_no = global_hospital_receipt_no();
                $billNo = get_today_order_id('SAM', 'account_incentive_doctor_payments');
                $ins = new AccountIncentiveDoctorPayment();
                $ins->uid = $uuid;
                $ins->idi_id = $page_data['row']->id;
                $ins->bill_no = $billNo;
                $ins->receipt_no = $receipt_no;
                $ins->module = $page_data['row']->module;
                $ins->doctor_id = $page_data['row']->doctor_id;
                $ins->doctor_name = $page_data['row']->doctor_name;
                $ins->total_incentive_commission_amount = $page_data['totalIncentiveAmount'];
                $ins->total_free_patient_commission_amt = $settleJanhitAmount;
                $ins->total_personal_incentive_amount = $page_data['totalPersonalIncAmount'];
                $ins->total_inter_department_incentive_amount = $page_data['totalInterDeptIncAmount'];
                $ins->total_operative_incentive_amount = $page_data['totalOperativeShare'];
                $ins->settle_incentive_commission_amount = $page_data['netShareAmount'] + ($settleJanhitAmount - $page_data['total_free_patient_total_charge_for_incentive']);
                $ins->settle_free_patient_commission_amt = $settleJanhitAmount;
                $ins->settle_personal_incentive_amount = $totalSettlePersonalIncAmt;
                $ins->settle_inter_department_incentive_amount = $totalSettleInterDeptIncAmt;
                $ins->settle_operative_incentive_amount = $page_data['totalOperativeShare'];
                $ins->other_commission_amount = 0;
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->status = 0;                    
                $ins->tds_percent = $request->incentive_tds_percent;
                $ins->account_bill_no = $billNo;
                $ins->account_receipt_no = $receipt_no;
                $ins->account_remarks = $request->remarks;
                $ins->payment_mode = $request->payment_mode;
                $ins->bank_id = $request->bank_id;
                $ins->cheque_date = $request->cheque_date;
                $ins->check_number = $request->check_number;
                $ins->online_payment_type_id = $request->online_payment_type_id;
                $ins->online_card_number = $request->online_card_number;
                $ins->online_bank_id = $request->online_bank_id;
                $ins->online_reference_no = $request->online_reference_no;
                $ins->upi_number = $request->upi_number;
                $ins->payment_by_id = Auth()->User()->id;
                $ins->payment_by_name = Auth()->User()->name;
                $ins->payment_date = date('Y-m-d H:i:s');
                $ins->status = 1;
                $ins->save();
                $account_incentive_doctor_payment_id = DB::getPdo()->lastInsertId();
                // update cart table as with bill no
                
                $upCart['account_incentive_doctor_payment_id'] = $account_incentive_doctor_payment_id;
                $qry = Incentive_doctor_incentive_cart::where(['receipt_no'=>$page_data['row']->receipt_no,'account_incentive_doctor_payment_id'=>null])->get();
                if(!$qry)
                {
                    AccountIncentiveDoctorPayment::where(['id'=>$id])->update(['status'=>2]);
                }
                
                Incentive_doctor_incentive_cart::whereIn('uid',$settleUuId)->update($upCart);
                
                $account_total_incentive = $page_data['netShareAmount'] + ($settleJanhitAmount - $page_data['total_free_patient_total_charge_for_incentive']) +  $page_data['row']->account_total_incentive;
                $IDIupData['account_total_incentive'] = $account_total_incentive;
                $IDIupData['other_commission_amount'] = 0; 
                
                Incentive_doctor_incentive::where(['id'=>$page_data['row']->id])->update($IDIupData);
                $otherUrl = '/account/transaction/'.$uuid.'/account-incentive-doctor-payment-invoice/'.$account_incentive_doctor_payment_id;
                return redirect('account/transaction/incentive-doctor-payment')->with(['success'=>'Doctor Incentive Payment done Successfully.','other_url'=>$otherUrl]);
            }
        }

        return view('account/transactions/incentive_doctor_payment',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestmp,'doctor'=>$doctor]);
    }
    function old_2_incentive_doctor_payment(Request $request, MasterAccountController $masterAccountController, string $uid = '', string $timestmp = ''): \Illuminate\View\View
    {
        $page_data = get_current_page_data();
        $page_data['results'] = AccountIncentiveDoctorPayment::with('incentiveDoctorIncentiveCarts')->where(['status'=>0])->get();
        if($uid==true && $timestmp==true)
        {
            $page_data['row'] = AccountIncentiveDoctorPayment::with('incentiveDoctorIncentiveCarts')->where(['status'=>0,'uid'=>$uid])->first();
        }
        return view('account/transactions/incentive_doctor_payment',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestmp]);
    }
    function store_incentive_doctor_payment(Request $request,$uid='',$timestmp='')
    {
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'payment_mode' => 'required',
                'remarks' => 'required',
                'incentive_tds_percent' => 'required',
            ]);
            $row = AccountIncentiveDoctorPayment::with('incentiveDoctorIncentiveCarts')->where(['status'=>0,'uid'=>$uid])->first();
            if($row)
            {
                if($request->incentive_tds_percent>100)
                {
                    return redirect()->back()->with(['error'=>"Invalid TDS Amount."]);
                }
                else
                {
                    $receipt_no = global_hospital_receipt_no();
                    $billNo = get_today_order_id('COMMB', 'incentive_doctor_incentives');

                    $dbUp['tds_percent'] = $request->incentive_tds_percent;
                    $dbUp['account_bill_no'] = $billNo;
                    $dbUp['account_receipt_no'] = $receipt_no;
                    $dbUp['account_remarks'] = $post_data['remarks'];
                    $dbUp['payment_mode'] = $post_data['payment_mode'];
                    $dbUp['bank_id'] = $post_data['bank_id'];
                    $dbUp['cheque_date'] = $post_data['cheque_date'];
                    $dbUp['check_number'] = $post_data['check_number'];
                    $dbUp['online_payment_type_id'] = $post_data['online_payment_type_id'];
                    $dbUp['online_card_number'] = $post_data['online_card_number'];
                    $dbUp['online_bank_id'] = $post_data['online_bank_id'];
                    $dbUp['online_reference_no'] = $post_data['online_reference_no'];
                    $dbUp['upi_number'] = $post_data['upi_number'];
                    $dbUp['payment_by_id'] = Auth()->User()->id;
                    $dbUp['payment_by_name'] = Auth()->User()->name;
                    $dbUp['payment_date'] = date('Y-m-d H:i:s');
                    $dbUp['status'] = 1;
                    DB::table('account_incentive_doctor_payments')->where(['status'=>0,'uid'=>$uid])->update($dbUp);
                }
            }
            return redirect('account/transaction/incentive-doctor-payment')->with('success','Doctor Incentive Payment done Successfully.');
        }
    }
    function get_orders_by_doctor_id(Request $request)
    {
        $results = Incentive_doctor_incentive::where(['status'=>1,'doctor_id'=>$request->post('member_code')])->get();
        $output = '<option value="">~~ Select One ~~</option>';
        foreach($results as $result)
        {
            $url = url('account/transaction/'.$result->uid.'/incentive-doctor-payment/'.$result->id);
            $output .= '<option value="'.$url.'"  >'.$result->receipt_no.'</option>';
        }
        echo $output;

    }
    function account_incentive_doctor_payment_invoice($uuid, $timestmp='')
    {
        $page_data = get_current_page_data();
        $page_data['row'] = AccountIncentiveDoctorPayment::with(['incentiveDoctorIncentive','incentiveDoctorIncentiveCarts'])->where(['uid'=>$uuid,'id'=>$timestmp])->first();
        return view('account/transactions/account_incentive_doctor_payment_invoice',['result'=>$result,'carts'=>$carts,'page_data'=>$page_data]);   
    }
     
    function old_1_incentive_doctor_payment(Request $request, MasterAccountController $masterAccountController, string $uid = '', string $timestmp = ''): \Illuminate\View\View
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Incentive_doctor_incentive::with('incentiveCart')->where(['status'=>1])->get();
        if($uid==true && $timestmp==true)
        {
            $page_data['row'] = Incentive_doctor_incentive::where(['status'=>1,'uid'=>$uid])
            ->with(['incentiveCart'=>function($query){
                $query->select('uid','receipt_no', 'order_id','module','uhid','ipid_opid','company_id');
            }])
            ->first();
            foreach($page_data['row']->incentiveCart as $cart)
            {
                $cartData = [
                    'module' =>$cart->module,
                    'uid' =>$cart->uid,
                    'uhid' =>$cart->uhid,
                    'ipid_opid' =>$cart->ipid_opid,
                    'company_id' => $cart->company_id,
                ];
                $page_data['patientIncentive'][] = $masterAccountController->calculateIpdIncentiveCommission($cartData);
            }
        }
        return view('account/transactions/incentive_doctor_payment',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestmp]);
    }
    function old_store_incentive_doctor_payment(Request $request,MasterAccountController $masterAccountController,$uid='',$timestmp='')
    {
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'payment_mode' => 'required',
                'remarks' => 'required',
                'incentive_tds_percent' => 'required',
            ]);
            // $row = DB::table('incentive_doctor_incentives')->where(['status'=>1,'uid'=>$uid,'module'=>'ipd'])->first();
            $row = Incentive_doctor_incentive::where(['status'=>1,'uid'=>$uid,'module'=>'ipd'])
                ->with(['incentiveCart'=>function($query) use ($post_data){
                    $query->select('uid','receipt_no', 'order_id','module','uhid','ipid_opid','company_id')
                          ->whereIn('uid',$post_data['cartUuid']);
                }])
                ->first();
            if($row)
            {
                if($request->incentive_tds_percent>100)
                {
                    return redirect()->back()->with(['error'=>"Invalid TDS Amount."]);
                }
                else
                {
                    foreach($row->incentiveCart as $cart)
                    {
                        $cartData = [
                            'module' =>$cart->module,
                            'uid' =>$cart->uid,
                            'uhid' =>$cart->uhid,
                            'ipid_opid' =>$cart->ipid_opid,
                            'company_id' => $cart->company_id,
                        ];
                        $consult = $masterAccountController->calculateIpdIncentiveCommission($cartData);
                        // update cart items
                        $cart['ipd_paid_amt'] = $consult['totalPatientPaid'];
                        $cart['ipd_tds_amount'] = $consult[''];
                        $cart['ipd_refund_amount'] = $consult[''];
                        $cart['ipd_hospital_amt'] = $consult[''];
                        $cart['ipd_hospital_discount'] = $consult[''];
                        $cart['ipd_pharmacy_amt'] = $consult[''];
                        $cart['ipd_pharmacy_discount'] = $consult[''];
                        $cart['ipd_implant_amt'] = $consult[''];
                        $cart['ipd_implant_discount'] = $consult[''];
                        $cart['ipd_due_amount'] = $consult[''];
                        $cart['total_commission_amount'] = $consult[''];
                        $cart['free_commission_amount'] = $consult[''];
                        $cart['status'] = 3;
                        Incentive_doctor_incentive_cart::where(['uid'=>$cart->uid])->update($cart);

                        $total_hosptal_charge_after_discount += $consult['hospitalBill'];
                        $total_pharmacy_charge_after_discount += $consult['totalPharmacyChargeAfterDiscount'];
                        $total_implant_charge_after_discount += $consult['implantChargeAfterDiscount'];
                        $total_patient_bill_amt += $consult['totalPatientBill'];
                        $total_paid_amount += $consult['totalPatientPaid'];
                        $total_tds_amount += $consult['totalTds'];
                        $total_refund_amount += $consult['totalRefund'];
                        $total_due_amount += $consult['totalOutStanding'];
                        $total_patient_total_charge_for_incentive += $consult['patient_total_charge_for_incentive'];
                        $total_free_patient_total_charge_for_incentive += $consult['free_patient_total_charge_for_incentive'];
                        
                    }
                    $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
                    $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                    $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                    $doctor->personal_incentive_percent;
                    $persnoalIncentiveAmount = ($doctor_incentive_amount * $doctor->personal_incentive_percent)/100;
                    dd($patientIncentive);                
                

                    $insIDI->total_free_patient_commission_amt = $total_free_patient_total_charge_for_incentive;
                    $insIDI->total_commission_amount = $doctor_incentive_amount;
                    $insIDI->other_commission_amount = $request->other_incentive_amt;
                
                    $receipt_no = global_hospital_receipt_no();
                    $billNo = get_today_order_id('COMMB', 'incentive_doctor_incentives');

                    $dbUp['tds_percent'] = $request->incentive_tds_percent;
                    $dbUp['account_bill_no'] = $billNo;
                    $dbUp['account_receipt_no'] = $receipt_no;
                    $dbUp['account_remarks'] = $post_data['remarks'];
                    $dbUp['payment_mode'] = $post_data['payment_mode'];
                    $dbUp['bank_id'] = $post_data['bank_id'];
                    $dbUp['cheque_date'] = $post_data['cheque_date'];
                    $dbUp['check_number'] = $post_data['check_number'];
                    $dbUp['online_payment_type_id'] = $post_data['online_payment_type_id'];
                    $dbUp['online_card_number'] = $post_data['online_card_number'];
                    $dbUp['online_bank_id'] = $post_data['online_bank_id'];
                    $dbUp['online_reference_no'] = $post_data['online_reference_no'];
                    $dbUp['upi_number'] = $post_data['upi_number'];
                    $dbUp['account_user_id'] = Auth()->User()->id;
                    $dbUp['account_user_name'] = Auth()->User()->name;
                    $dbUp['account_time_stmp'] = time();
                    $dbUp['status'] = 3;
                    DB::table('incentive_doctor_incentives')->where(['status'=>1,'uid'=>$uid])->update($dbUp);
                }
            }
            return redirect('account/transaction/incentive-doctor-payment')->with('success','Doctor Incentive Payment done Successfully.');
        }
    }
    
    function account_incentive_voucher($uuid, $timestmp='')
    {
        $page_data = get_current_page_data();
        $page_data['row'] = AccountIncentiveDoctorPayment::with('incentiveDoctorIncentiveCarts')->where(['status'=>1,'uid'=>$uid,'id'=>$timestmp])->first();
        return view('account/transactions/account_incentive_voucher',['result'=>$result,'carts'=>$carts,'page_data'=>$page_data]);   
    }
     
}
