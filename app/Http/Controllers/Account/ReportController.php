<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Account\{
    AccountReferralDoctorPayment,
    AccountReferralDoctorPaymentCart,
    AccountIncentiveDoctorPayment
};
use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
};

use App\Models\Hospital\Hospital_payment_cancellation;
error_reporting(0);
class ReportController extends Controller
{
    function daily_account_statment(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $consult = [];$service = []; $opd_trxn = []; $ipd_trxn = [];
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if($type=='hospital')
            {
                $page_data['collections'] = DB::table('hospital_counter_collections')->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->get();
                $page_data['expense_trxn'] = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','hospital')->get()->toArray();
            }
            if($type=='pharmacy')
            {
                $page_data['collections'] = DB::table('ph_counter_collections')->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->get();
                $page_data['expense_trxn'] = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','pharmacy')->get()->toArray();
            }
            $results = [];//(array_merge($consult,$service,$opd_trxn,$ipd_trxn)); 
            return view('account/reports/daily_account_statment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
        }
        else
        {
            return view('account/reports/daily_account_statment',['page_data'=>$page_data,'type'=>$type]);
        }
    }
    function daily_hospital_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $opdConsults = DB::table('opd_consultations')
                        ->select('member_code','consultation_type','created_at','member_code as uhid','op_id as opid','payable_amt as bill_amount','paid_amount as receive_amount','discount_amount','receipt_no','created_at','payment_mode')
                        ->where(['consultation_type'=>'internal'])
                        // ->where('opd_consultations.paid_amount','>','0')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $opdServices = DB::table('opd_services')
                        ->select('receipt_no','uhid','opid','total_charge as bill_amount','paid_amt as receive_amount','discount_amt as discount_amount','balance_amt','refund_amount','created_at','service_type','payment_mode')
                        ->where(['service_type'=>'internal'])
                        // ->where('opd_services.paid_amt','>','0')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $opdPayment = DB::table('opd_transactions')
                        ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                        ->Where(['reason'=>'OPD Payment'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
                    
            $opdRefund = DB::table('opd_transactions')
                        ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                        ->Where(['reason'=>'Service Cancellation Refund'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $ipdTxns = DB::table('hospital_transactions')->where(['order_mode'=>'IPD'])->whereIn('status',[0,1])->whereBetween('created_at',[$from_date,$to_date])->get();
            
            $ipdTraxns = [];
            $results = array_merge($opdConsults,$opdServices,$opdPayment,$opdRefund,$ipdTraxns);
            return view('account/reports/daily_hospital_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'consults'=>$consults, 'ipdTxns'=> $ipdTxns]);
        }
        else
        {
            return view('account/reports/daily_hospital_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function hospital_day_book_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $discharge_from_date = strtotime($post_data['from_date'].' 00:00:00');
            $discharge_to_date = strtotime($post_data['to_date'].' 23:59:59');
            // new query
            $opd_transactions = DB::table('hospital_transactions')
                          ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','hospital_transactions.online_payment_type_id')
                          ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                          ->where(['order_mode'=>'OPD'])
                          ->whereIn('hospital_transactions.status',[0,1])
                          ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where('patients.patient_type','internal')
                          ->orderBy('hospital_transactions.order_receipt_no','ASC')->get();
            
            $ipd_transactions = DB::table('hospital_transactions')
                          ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','hospital_transactions.online_payment_type_id')
                          ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                          ->where(['order_mode'=>'IPD'])
                          ->whereIn('hospital_transactions.status',[0,1])
                          ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where('patients.patient_type','internal')
                          ->orderBy('hospital_transactions.order_receipt_no','ASC')->get();
                          
                          
            $consults = DB::table('opd_consultations')
                        ->select('member_code','consultation_type','created_at','member_code','op_id','doctor_id','department_id','company_id','referred_type_id','payable_amt','paid_amount','discount_amount','bill_no','created_by_name')
                        ->where(['consultation_type'=>'internal'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get();
            $services = DB::table('opd_services')
                        ->select('receipt_no','uhid','opid','refund_amount','paid_amt')
                        ->where(['service_type'=>'internal'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get();
            $opdPackages = DB::table('opd_packages')->select('total_amt','discount_amount','paid_amount','refund_amount')->whereBetween('created_at',[$from_date,$to_date])->get();
            
            // old query
                          
            $opdConsults = DB::table('opd_consultations')
                        ->select('member_code','consultation_type','created_at','member_code as uhid','op_id as opid','payable_amt as bill_amount','paid_amount as receive_amount','discount_amount','receipt_no','created_at','payment_mode')
                        ->where(['consultation_type'=>'internal'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
            
            
            $opdServices = DB::table('opd_services')
                        ->select('receipt_no','uhid','opid','total_charge as bill_amount','paid_amt as receive_amount','discount_amt as discount_amount','balance_amt','refund_amount','created_at','service_type','payment_mode')
                        ->where(['service_type'=>'internal'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
            
            $opdPayment = DB::table('opd_transactions')
                        ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                        ->Where(['reason'=>'OPD Payment'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
                    
            $opdRefund = DB::table('opd_transactions')
                        ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                        ->Where(['reason'=>'Service Cancellation Refund'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
            $expense_trxn = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','hospital')->get()->toArray();
            $ipdConsults = DB::table('ipd_consultations')->select('ip_id','member_code','ipd_discount_amount','bed_name','sub_ward_id','company_name','doctor_id','referred_by_id','department_id','created_at','updated_at','discharge_bill_no','consultation_type','write_of_amount')->whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])->where(['status'=>3,'consultation_type'=>'internal'])->get();
            // whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])
            // whereBetween('updated_at',[$from_date,$to_date])
            $ipdTxns = DB::table('hospital_transactions')->where(['order_mode'=>'IPD'])->whereIn('status',[0,1])->whereBetween('created_at',[$from_date,$to_date])->get();
            
            $ipdTraxns = [];
            $results = array_merge($opdConsults,$opdServices,$opdPayment,$opdRefund,$ipdTraxns);
            return view('account/reports/hospital_day_book_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'consults'=>$consults,'services'=>$services, 'ipdTxns'=> $ipdTxns,'expense_trxn'=>$expense_trxn,'ipdConsults'=>$ipdConsults,'opd_transactions'=>$opd_transactions,'ipd_transactions'=>$ipd_transactions,'opdPackages'=>$opdPackages]);
        }
        else
        {
            return view('account/reports/hospital_day_book_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function referral_doctor_payment_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $results = AccountReferralDoctorPayment::whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->get(); 
            return view('account/reports/referral_doctor_payment_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('account/reports/referral_doctor_payment_report',['page_data'=>$page_data]);
        }
    }
    function pharmacy_day_book_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $ph_sales = DB::table('ph_sales')
                        ->select('id','opid_ipid','payment_mode','online_payment_type_id','paid_amt')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
            $sale_returns = DB::table('ph_sale_returns')->select('id','member_code','payment_mode','online_payment_type_id','paid_amt')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','ASC')->get();
            $expense_trxn = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','pharmacy')->get()->toArray();
            
            $results = [];
            return view('account/reports/pharmacy_day_book_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'ph_sales'=>$ph_sales,'expense_trxn'=>$expense_trxn,'sale_returns'=>$sale_returns]);
        }
        else
        {
            return view('account/reports/pharmacy_day_book_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function counter_verify(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if($type=='hospital')
            {
                $results = DB::table('account_counter_verifies')
                           ->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1,'type'=>$type])->get();
            }
            if($type=='pharmacy')
            {
                $results = DB::table('account_counter_verifies')->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1,'type'=>$type])->get();
            }
            return view('account/reports/counter_verify',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
        }
        else
        {
            return view('account/reports/counter_verify',['page_data'=>$page_data,'type'=>$type]);
        }
    }
    function monthly_expense_heads(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if($type=='hospital')
            {
                $results = DB::table('expenses')
                           ->groupBy('expense_head_name')
                           ->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1,'expense_for'=>$type])->get();
            }
            if($type=='pharmacy')
            {
                $results = DB::table('expenses')
                            ->groupBy('expense_head_name')
                            ->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1,'expense_for'=>$type])->get();
            }
            return view('account/reports/monthly_expense_heads',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
        }
        else
        {
            return view('account/reports/monthly_expense_heads',['page_data'=>$page_data,'type'=>$type]);
        }
    }
    function payment_cancellation_report(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Hospital_payment_cancellation::query();
            // if($post_data['gender_id'] != '')
            // {
            //     $query->where(['gender'=>$post_data['gender_id']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('account/reports/payment_cancellation_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('account/reports/payment_cancellation_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function incentiveDoctorPayment(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        $page_data['results'] = DB::table('incentive_doctor_incentives')->where(['status'=>1])->get();
        if($post_data = $request->all())
        {
            $month = $post_data['month'];
            $year = $post_data['year'];
            $fromDate = "01-$month-$year";
            $to_date = "31-$month-$year";
            $from_date = date("Y-m-d 00:00:00", strtotime($fromDate));
            $to_date = date("Y-m-d 23:59:59", strtotime($to_date));
            $query = AccountIncentiveDoctorPayment::query();
        
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            $results = $query->whereBetween('payment_date',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
            if($post_data['search_from']=='transaction')
            {
                return view('account/transactions/incentive_doctor_payment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                
                return view('account/reports/incentiveDoctorPayment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);    
            }
            
        }
        else
        {
            $results =array();
            return view('account/reports/incentiveDoctorPayment',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function bankTransferReport(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = AccountReferralDoctorPayment::query();
            if($post_data['payment_mode'] != '')
            {
                $query->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            $results = $query->select('referral_master_id','payment_mode','bill_no','receipt_no')->with('referralDoctorPaymentCart')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            // echo $results[0]->referralDoctorPaymentCart->sum('total_commission_amt');
            // dd($results);
            return view('account/reports/bankTransferReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            // $query = AccountReferralDoctorPaymentCart::select('pro_member_id','referral_master_id','bill_no')->groupBy('bill_no')->get();
            // foreach($query as $qry)
            // {
            //     $updata['pro_member_id'] = $qry->pro_member_id;
            //     $updata['referral_master_id'] = $qry->referral_master_id;
            //     print_r($updata); echo "<br>";
            //     DB::table('account_referral_doctor_payments')->where(['bill_no'=>$qry->bill_no])->update($updata);
            // }
            // dd($query);
            return view('account/reports/bankTransferReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
