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
};
use App\Models\Referral_by_master;
use App\Models\Hospital\Hospital_payment_cancellation;
use DB;
use Illuminate\Support\Str;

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
                        $qry = AccountReferralDoctorPaymentCart::where(['mark_opd_ipd_ref_comm_id'=>$markCommqry->id])->first();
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
    function incentive_doctor_payment(Request $request,$uid='',$timestmp='')
    {
        $page_data = get_current_page_data();
        $page_data['results'] = DB::table('incentive_doctor_incentives')->where(['status'=>1])->get();
        if($uid==true && $timestmp==true)
        {
            $page_data['row'] = DB::table('incentive_doctor_incentives')->where(['status'=>1,'uid'=>$uid])->first();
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
            $row = DB::table('incentive_doctor_incentives')->where(['status'=>1,'uid'=>$uid])->first();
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
    function account_incentive_voucher($uuid, $timestmp)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = DB::table('incentive_doctor_incentives')->where(['status'=>3,'uid'=>$uuid,'time_stamps'=>$timestmp])->first();
        return view('account/transactions/account_incentive_voucher',['result'=>$result,'carts'=>$carts,'page_data'=>$page_data]);   
    }
     
}
