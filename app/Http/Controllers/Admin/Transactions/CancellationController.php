<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;
use App\Models\Admin\{
    Admin_bill_cancellation
};
use DB;
use App\Models\Hospital\Hospital_payment_cancellation;
use App\Models\Hospital_transaction;
use App\Models\Mediclaim\Mediclaim_payment_receive;
error_reporting(0);
class CancellationController extends Controller
{
    function hospital_bill_cancellation(Request $request,$id='',$cancellation_no='')
    {
        $page_data = get_current_page_data();
        $results = Admin_bill_cancellation::where(['status'=>0])->get();
        $response = [];
        $cancellation_no = str_replace('_','/',$cancellation_no);
        if($id==true || $cancellation_no==true)
        {
            $check_query = Admin_bill_cancellation::where(['status'=>0,'id'=>$id,'cancellation_no'=>$cancellation_no])->first();
            if($check_query==true)
            {
                if($check_query->bill_for=='opd_consultation')
                {
                    $where_condition['id'] = $check_query->opd_ipd_bill_id;
                    $where_condition['bill_no'] = $check_query->bill_no;
                    $column_names = array('op_id','member_code','company_id','department_id','id','bill_no','created_at');
                    $query = get_row_with_where_condition_with_selected_column('opd_consultations',$where_condition,$column_names);

                    $department_id = $query->department_id;
                    $uhid = $query->member_code;
                    $opid = $query->op_id;
                    $company_id = $query->company_id;
                    $bill_no = $query->bill_no;
                }
                // dd($check_query);
                if($check_query->bill_for=='opd_service')
                {
                    $where_condition['id'] = $check_query->opd_ipd_bill_id;
                    $where_condition['timestamp'] = $check_query->bill_no;
                    $column_names = array('uhid','opid','company_id','id','timestamp','created_at','total_amt','net_discount_amount','paid_amt');
                    $query = get_row_with_where_condition_with_selected_column('opd_services',$where_condition,$column_names);
                    $opd_bill = HospitalController::get_opd_service_bill_receipt_detail($check_query->opd_ipd_bill_id, $check_query->bill_no);
                    $opd_consult = get_opd_consultations_selected_row_by_opid($check_query->opid_ipid);
                    
                    $department_id = $opd_consult->department_id;
                    $uhid = $opd_consult->member_code;
                    $opid = $opd_consult->op_id;
                    $company_id = $opd_consult->company_id;
                    $bill_no = $query->timestamp;
                    #####  bill details
                    $total_charge = $opd_bill['all_total_charge'];
                    $discount_amount = $opd_bill['all_total_discount'];
                    $paid_amount = $opd_bill['all_total_paid_amt'];
                    $refund_amount = $opd_bill['all_total_refund'];
                    $bill_refund_amount = $opd_bill['all_total_paid_amt'] - $opd_bill['all_total_refund'];
                }
                if($check_query->bill_for=='opd_package')
                {
                    $where_condition['id'] = $check_query->opd_ipd_bill_id;
                    $where_condition['bill_no'] = $check_query->bill_no;
                    $column_names = array('uhid','opid','company_id','department_id','id','bill_no','created_at','total_amt','discount_amount','paid_amount','refund_amount');
                    $query = get_row_with_where_condition_with_selected_column('opd_packages',$where_condition,$column_names);
                    $department_id = $query->department_id;
                    $uhid = $query->uhid;
                    $opid = $query->opid;
                    $company_id = $query->company_id;
                    $bill_no = $query->bill_no;
                    #####  bill details
                    $total_charge = $query->total_amt;
                    $discount_amount = $query->discount_amount;
                    $paid_amount = $query->paid_amount;
                    $refund_amount = $query->refund_amount;
                    $bill_refund_amount = $query->paid_amount - $query->refund_amount;
                }
                if($check_query->bill_type=='opd')
                {
                    $bill_type = 'OPD';
                    $ward = 'OPD Ward';
                }
                $response = [
                    'request_by' =>$check_query->request_by_name,
                    'uhid' =>$uhid,
                    'opid' =>$opid,
                    'created_at' =>$query->created_at,
                    'guardian_name' =>get_patlent_selected_rows_by_patient_code($uhid)->guardian_name,
                    'patient_name' =>get_patlent_selected_rows_by_patient_code($uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->last_name,
                    'age_sex' =>get_patlent_selected_rows_by_patient_code($uhid)->age.'/'.get_gender_by_id(get_patlent_selected_rows_by_patient_code($uhid)->gender_id)->name,
                    'ward_bed' =>$ward.'/'.$bill_type,
                    'department_name'=>get_hospital_sub_department_by_id($department_id)->name,
                    'doctor_name'=>'',
                    'company_name'=>get_company_by_id($company_id)->credit_compay,
                ];
                $page_data['bill_details'] = [
                    'bill_type'=>$check_query->bill_for,
                    'bill_no' => $bill_no,
                    'uhid' =>$uhid,
                    'opid' =>$opid,
                    'created_at' =>$query->created_at,
                    'total_charge' => $total_charge,
                    'discount_amount' => $discount_amount,
                    'paid_amount' => $paid_amount,
                    'refund_amount' => $refund_amount,
                    'bill_refund_amount' => $bill_refund_amount,
                ];
                if($post_data = $request->post())
                {
                    if($post_data['approve_status']=='approved')
                    {
                        $cancellation_status = 1;
                        if($check_query->bill_for=='opd_consultation')
                        {
                            $conslt_updata['cancellation_status'] = $cancellation_status;
                            $conslt_updata['cancellation_no'] = $cancellation_no;
                            $conslt_updata['cancelled_by_id'] = Auth()->User()->id;
                            $conslt_updata['cancelled_by_name'] = Auth()->User()->name;
                            $conslt_updata['cancellation_date'] = date('Y-m-d H:i:s');
                            DB::table('opd_consultations')->where(['id'=>$check_query->opd_ipd_bill_id,'bill_no'=>$check_query->bill_no])->update($conslt_updata);
                        }
                        if($check_query->bill_for=='opd_service')
                        {
                            $service_updata['cancellation_status'] = $cancellation_status;
                            $service_updata['cancellation_receipt_no'] = $cancellation_no;
                            $service_updata['cancellation_remarks'] = $post_data['remarks'];
                            $service_updata['cancellation_by_user_id'] = Auth()->User()->id;
                            $service_updata['cancellation_by_user_name'] = Auth()->User()->name;
                            $service_updata['cancellation_date'] = date('Y-m-d H:i:s');
                            DB::table('opd_services')->where(['id'=>$check_query->opd_ipd_bill_id,'timestamp'=>$check_query->bill_no])->update($service_updata);
                        }
                        if($check_query->bill_for=='opd_package')
                        {
                            $package_updata['cancellation_status'] = $cancellation_status;
                            $package_updata['cancellation_receipt_no'] = $cancellation_no;
                            $package_updata['cancellation_remarks'] = $post_data['remarks'];
                            $package_updata['cancellation_by_user_id'] = Auth()->User()->id;
                            $package_updata['cancellation_by_user_name'] = Auth()->User()->name;
                            $package_updata['cancellation_date'] = date('Y-m-d H:i:s');
                            DB::table('opd_packages')->where(['id'=>$check_query->opd_ipd_bill_id,'bill_no'=>$check_query->bill_no])->update($package_updata);
                        }
                        $returnStatus = 'success';
                        $returnMsg = 'Bill Cancelled Successfully.';
                        // Admin_bill_cancellation::where(['status'=>0,'id'=>$id])->update(['status'=>1]);
                        // return redirect('admin/transaction/cancellation/hospital-bill-cancellation')->with('success','Bill Cancelled Successfully.');
                    }
                    else
                    {
                        $returnStatus = 'error';
                        $returnMsg = 'Cancellation Rejected Successfully.';
                        $cancellation_status = 2;
                        // Admin_bill_cancellation::where(['status'=>0,'id'=>$id,'cancellation_no'=>str_replace('_','/',$cancellation_no)])->update(['status'=>2]);
                        // return redirect()->back()->with('success','Cancellation Rejected Successfully.');
                    }
                    $data['status'] = $cancellation_status;
                    $data['response_remarks'] = $post_data['remarks'];
                    $data['response_by_id'] = Auth()->User()->id;
                    $data['response_by_name'] = Auth()->User()->name;
                    $data['response_time_stamp'] = time();
                    $data['response_date_time'] = date('Y-m-d H:i:s');
                    Admin_bill_cancellation::where(['status'=>0,'id'=>$id])->update($data);
                    return redirect('admin/transaction/cancellation/hospital-bill-cancellation')->with($returnStatus,$returnMsg);
                }
            }
            else
            {
                return redirect('admin/transaction/cancellation/hospital-bill-cancellation')->with('error','Invalid Url.');
            }
        }
        return view('admin/transaction/cancellation/hospital_bill_cancellation',['results'=>$results,'page_data'=>$page_data,'response'=>$response,'row'=>$check_query,'query'=>$query]);
    }
    function store_hospital_bill_cancellation(Request $request)
    {
        if($post_data = $request->post())
        {
            dd($post_data);
        }
    }
    function ipd_payment_cancellation(Request $request)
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
                $row = DB::table('ipd_transactions')->where(['receipt_no'=>$post_data['receipt_number'],'ipid'=>$post_data['ipid'],'status'=>1])->first();
                if($row)
                {
                    if($post_data['submit_button']=='find_receipt')
                    {
                        return view('admin/transaction/cancellation/ipd_payment_cancellation',['post_data'=>$post_data,'row'=>$row]);
                    }
                    if($post_data['submit_button']=='cancel_payment')
                    {
                        $validated = $request->validate([
                            'remarks' => 'required',
                         ]);
                        ##########  update ipd wallet balance #########
                        $balance_amt = $ipdQry->ipd_wallet_balance + $row->credit_amount;
                        $up_ipd['ipd_wallet_balance'] = $balance_amt;
                        $up_ipd['total_ipd_refund'] = $ipdQry->total_ipd_refund + $debit_amt;
                        HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                        ########## variable for hospital transactions
                        $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                        $hospital_balance = $user_hosp_wallet - $row->credit_amount;
                        $order_receipt_no = $row->receipt_no;
                        $department_id = $ipdQry->department_id;
                        $order_mode = 'IPD';
                        $order_type = 'IPD Payment Cancellation';
                        $transaction_type = 'debit';
                        $credit = 0;
                        $debit = $row->credit_amount;
                        $balance = $hospital_balance;
                        $remarks = $post_data['remarks'];
                        $payment_mode = $row->payment_mode;
                        $bank_id = $row->bank_id;
                        $cheque_date = $row->cheque_date;
                        $check_number = $row->check_number;
                        $online_payment_type_id = $row->online_payment_type_id;
                        $online_card_number = $row->online_card_number;
                        $online_bank_id = $row->online_bank_id;
                        $online_reference_no = $row->online_reference_no;
                        $billNo = $ipdQry->appointment_number;
                        $hospital_controller = new HospitalController;
                        $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks,$billNo);
                        ########## update user hospital wallet
                        $paid_amount = $row->credit_amount;
                        $hospital_controller->user_hospital_balance($payment_mode, $transaction_type, $paid_amount);
                        ########## update ipd transaction row
                        $upTxn['cancellation_by_id'] = Auth()->User()->id;
                        $upTxn['cancellation_by_name'] = Auth()->User()->name;
                        $upTxn['cancellation_date'] = time();
                        $upTxn['status'] = 0;
                        $upTxn['cancellation_remarks'] = $post_data['remarks'];
                        DB::table('ipd_transactions')->where(['receipt_no'=>$post_data['receipt_number'],'ipid'=>$post_data['ipid'],'id'=>$row->id,'status'=>1])->update($upTxn);
                        return redirect()->back()->with('success','Payment Cancelled Successfully');
                    }
                } 
                else
                {
                    return redirect()->back()->with('error','Invalid Receipt Number for IPID: '.$post_data['ipid']);
                }
            }
            else
            {
                return redirect()->back()->with('error','Invalid IPID.');
            }  
        }
        else
        {
            return view('admin/transaction/cancellation/ipd_payment_cancellation');
        }
    }
    function hospital_payment_cancellation(Request $request)
    {
        $page_data = array("page_title" => "Refund Approval", "page_url" => "admin/transaction/approval/refund-approval",'store_url'=>'');
        // $page_data = get_current_page_data();
        $results = Hospital_payment_cancellation::where(['status'=>0])->get();
        return view('admin/transaction/cancellation/hospital_payment_cancellation',['results'=>$results,'page_data'=>$page_data]);
    }
    function hospital_payment_cancellation_details(Request $request,$uid,$timestamp)
    {
        $result_row = DB::table('hospital_payment_cancellations as hpc')
                    // selecte column from hospital payment cancelations table
                    ->select('hpc.id as hpc_id','hpc.uid as hpc_uid','hpc.receipt_no as hpc_receipt_no','opid_ipid','amount','request_by_name','hpc.uhid as hpc_uhid','hpc.created_at as hpc_created_at',
                    // selecte column from ipd transaction table
                    'ipd_transactions.user_id as it_user_id','ipd_transactions.id as it_id','ipd_transactions.payment_mode as it_payment_mode','ipd_transactions.bank_id as it_bank_id','ipd_transactions.cheque_date as it_cheque_date','ipd_transactions.check_number as it_check_number','ipd_transactions.online_payment_type_id as it_online_payment_type_id','ipd_transactions.online_card_number as it_online_card_number','ipd_transactions.online_bank_id as it_online_bank_id','ipd_transactions.online_reference_no as it_online_reference_no'
                    )
                    ->join('ipd_transactions','hpc.receipt_no','=','ipd_transactions.receipt_no')
                    ->join('ipd_transactions as it','hpc.opid_ipid','=','it.ipid')
                    ->where(['hpc.status'=>0,'hpc.uid'=>$uid])->first();
                    
        $ipdQry = get_ipd_consultations_by_id($result_row->opid_ipid);
        if($result_row==true && $ipdQry==true)
        {
            $uhid = $ipdQry->member_code;
            $ipid = $ipdQry->ip_id;
            $page_data = array("page_title" => "Refund Approval", "page_url" => "admin/transaction/approval/refund-approval",'store_url'=>"admin/transaction/approval/$id/refund-approval-detail/$timestamp");
            if($post_data = $request->all())
            {
                $receipt_user = DB::table('users')->where(['id'=>$result_row->it_user_id])->first();
                if($post_data['approve_status']=='reject')
                {
                    $status = 2;
                    
                }
                if($post_data['approve_status']=='approved')
                {
                    $status = 1;

                    ##########  update ipd wallet balance #########
                    $balance_amt = $ipdQry->ipd_wallet_balance + $result_row->amount;
                    $up_ipd['ipd_wallet_balance'] = $balance_amt;
                    $up_ipd['total_ipd_refund'] = $ipdQry->total_ipd_refund + $result_row->amount;
                    // HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                    ########## variable for hospital transactions
                    $user_hosp_wallet = $receipt_user->hospital_wallet_balance;
                    $hospital_balance = $user_hosp_wallet - $result_row->amount;
                    $order_receipt_no = $result_row->hpc_receipt_no;
                    $department_id = $ipdQry->department_id;
                    $order_mode = 'IPD';
                    $order_type = 'Payment Cancellation';
                    $transaction_type = 'debit';
                    $paid_amount = $result_row->amount;
                    $payment_mode = $result_row->it_payment_mode;
                    #####  insert data into hospital transaction table
                    $ins_db = new Hospital_transaction;
                    $ins_db->user_id = $receipt_user->id;
                    $ins_db->user_name = $receipt_user->name;
                    $ins_db->order_id = time().$receipt_user->id;
                    $ins_db->order_receipt_no = $order_receipt_no;
                    $ins_db->department_id = $department_id;
                    $ins_db->uhid = $uhid;
                    $ins_db->ipid_opid = $ipid;
                    $ins_db->order_mode = $order_mode;
                    $ins_db->order_type = $order_type;
                    $ins_db->transacton_type = $transaction_type;
                    $ins_db->credit = 0;
                    $ins_db->debit = $result_row->amount;
                    $ins_db->balance = $hospital_balance;
                    $ins_db->payment_mode = $payment_mode;
                    $ins_db->bank_id = $result_row->it_bank_id;
                    $ins_db->cheque_date = $result_row->it_cheque_date;
                    $ins_db->check_number = $result_row->it_check_number;
                    $ins_db->online_payment_type_id = $result_row->it_online_payment_type_id;
                    $ins_db->online_card_number = $result_row->it_online_card_number;
                    $ins_db->online_bank_id = $result_row->it_online_bank_id;
                    $ins_db->online_reference_no = $result_row->it_online_reference_no;
                    $ins_db->remarks = $post_data['remarks'];
                    $ins_db->timestamp = $ipdQry->appointment_number;
                    $ins_db->save();
                    ########## update user hospital wallet
                    $hospital_controller = new HospitalController;
                    $hospital_controller->user_hospital_balance($payment_mode, $transaction_type, $paid_amount);
                    ########## update ipd transaction row
                    $upTxn['cancellation_by_id'] = Auth()->User()->id;
                    $upTxn['cancellation_by_name'] = Auth()->User()->name;
                    $upTxn['cancellation_date'] = time();
                    $upTxn['status'] = 0;
                    $upTxn['cancellation_remarks'] = $post_data['remarks'];
                    DB::table('ipd_transactions')->where(['receipt_no'=>$order_receipt_no,'ipid'=>$ipid,'id'=>$result_row->it_id,'status'=>1])->update($upTxn);
                }
                #####  update hospital payment cancellation row
                $upHPC['status'] = $status;
                $upHPC['approve_by_id'] = Auth()->User()->id;
                $upHPC['approve_by_name'] = Auth()->User()->name;
                $upHPC['approve_date'] = date('Y-m-d H:i:s');
                $upHPC['approva_remarks'] = $post_data['remarks'];
                Hospital_payment_cancellation::where(['status'=>0,'uid'=>$uid])->update($upHPC);
                ##### check mediclaim payment
                $mediclaim = Mediclaim_payment_receive::where(['time_stamp'=>$result_row->hpc_receipt_no,'ipid'=>$result_row->opid_ipid])->first();
                if($mediclaim==true)
                {
                    Mediclaim_payment_receive::where(['time_stamp'=>$result_row->hpc_receipt_no,'ipid'=>$result_row->opid_ipid])->update(['status'=>0]);
                }

                return redirect('admin/transaction/cancellation/hospital-payment-cancellation')->with('success',"Payment Cancelled successfully.");
            }
            else
            {
                $results = Hospital_payment_cancellation::where(['status'=>0])->get();
                return view('admin/transaction/cancellation/hospital_payment_cancellation',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'uid'=>$uid,'timestamp'=>$timestamp]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function hopsital_service_cancellation(Request $request,$type,$ipid_opid='')
    {
        $page_data = get_current_page_data();
        $page_data['post_data'] = $request->post();
        if($request->post())
        {
            $page_data['patient'] = get_opd_consultations_ipd_consultation_by_id_by_type($request->opid_ipid,$type); 
            if($page_data['patient']['status']==200)
            {
                $page_data['carts'] = get_opd_ipd_active_service_cart_by_id_by_type($request->opid_ipid, $type);
            }
            else
            {
                return redirect()->back()->with('error','Invalid Patient '.strtoupper($request->opid_ipid).', Kindly Check & try Again.');
            }
        }
        return view('admin/transaction/cancellation/hopsital_service_cancellation',['type'=>$type,'page_data'=>$page_data,'ipid_opid'=>$ipid_opid]);
    }
    function cancel_hopsital_service(Request $request)
    {
        if($request->all() && Auth()->User()->id)
        {
          // $validated = $request->validate([
        //     'name' => 'required',
        //     'prefix' => 'required',
        // ]);
            if($request->type=='ipd')
            {
                DB::table('ipd_service_carts')->where(['id'=>$request->cart_id,'order_id'=>$request->cart_order_id])->update(['status'=>1]);
            }
            if($request->type=='opd')
            {
                DB::table('opd_service_carts')->where(['id'=>$request->cart_id,'order_id'=>$request->cart_order_id])->update(['status'=>1]);
            }
            
        }
        echo "Lab or Disanostic Service Cancelled Successfully";
    }
}

