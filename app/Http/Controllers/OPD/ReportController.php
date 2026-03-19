<?php

namespace App\Http\Controllers\OPD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Patient;
use App\Models\Admin\Expense;
use App\Models\OPD\{
    OPD_Service,
    OPD_transaction,
    OPD_Service_cart,
    OPD_cart,
    OPD_Consultation
};
use App\Models\IPD\{
    IPD_transaction,
    IPD_service,
    IPD_service_cart
};

use App\Models\Hospital_counter_collection;
use App\Models\Hospital_transaction;
use App\Models\Hospital_discount_approval;
use DB;


class ReportController extends Master_OPD_Controller
{
    function patient_registration_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Patient::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['scheme_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['patient_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('opd/patient_registration_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "  Patient Registration Report", "page_url" => "opd/report/patient-registation-report",'search_url'=>'opd/report/patient-registation-report');
            $results =array();
            return view('opd/patient_registration_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_patient_report(Request $request)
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
            return view('opd/opd_patient_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('opd/opd_patient_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function counter_collection_report(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = array("page_title" => "Counter Collection Report", "page_url" => "opd/report/counter-collection",'search_url'=>'opd/report/counter-collection');
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Hospital_counter_collection::query();
            if($post_data['user_id'] != '')
            {
                $query->where(['user_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
            return view('opd/counter_collection_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = array("page_title" => "Counter Collection Report", "page_url" => "opd/report/counter-collection",'search_url'=>'opd/report/counter-collection');
            $results =array();
            return view('opd/counter_collection_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function counter_collection_print(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $result = Hospital_counter_collection::where('id',$id)->first();
        if($result)
        {
            return view('opd/counter_collection_print',['result'=>$result,'page_data'=>$page_data]);
        }
        else
        {
            return redirect()->back()->with('error','Invalid ID.');
        }
    }
    function daily_collection_report(Request $request)
    {

        // $opd_consultations = DB::table('old_opd_services')->get();
        // $output = '';
        // $output .= '
        //     <table>
        //         <thead>
        //             <th>sr. no</th>
        //             <th>User ID</th>
        //             <th>User name</th>
        //             <th>order_id</th>
        //             <th>order_receipt_no</th>
        //             <th>department_id</th>
        //             <th>uhid</th>
        //             <th>ipid_opid</th>
        //             <th>order_mode</th>
        //             <th>credit</th>
        //             <th>payment_mode</th>
        //             <th>create_at</th>
        //             <th>update_at</th>
        //         </thead>
        //         <tbody>';
        //         $i=1;
                
        //         foreach($opd_consultations as $val){
        //             $consultation = DB::table('old_opd_consultations')->where(['member_code'=>$val->uhid,'op_id'=>$val->opid])->first();
        //             $db['user_id'] = $val->created_by_id;
        //             $db['user_name'] = $val->created_by_name;
        //             $db['order_id'] = time().$i++;
        //             $db['order_receipt_no'] = $val->receipt_no;
        //             $db['department_id'] = @$consultation->department_id;
        //             $db['uhid'] = $val->uhid;
        //             $db['ipid_opid'] = $val->opid;
        //             $db['order_mode'] = 'OPD';
        //             $db['order_type'] = 'OPD Service';
        //             $db['transacton_type'] = 'Credit';
        //             $db['credit'] = $val->total_charge;
        //             $db['debit'] = '';
        //             $db['balance'] = '';
        //             $db['payment_mode'] = $val->payment_mode;
        //             $db['remarks'] = 'OPD Service Book Successfuly.';
        //             $db['timestamp'] = $val->timestamp;
        //             $db['created_at'] = $val->created_at;
        //             $db['updated_at'] = $val->updated_at;
        //             // DB::table('hospital_transactions')->insert($db);

        //         $output .= '
        //             <tr>
        //                 <td>'.$i.'</td>
        //                 <td>'.$val->created_by_id.'</td>
        //                 <td>'.$val->created_by_name.'</td>
        //                 <td>'.$val->created_by_id.'</td>
        //                 <td>'.$val->receipt_no.'</td>
        //                 <td>'.@$consultation->department_id.'</td>
        //                 <td>'.$val->uhid.'</td>
        //                 <td>'.$val->opid.'</td>
        //                 <td>N/A</td>
        //                 <td>'.$val->total_charge.'</td>
                        
        //                 <td>'.$val->payment_mode.'</td>
        //                 <td>'.$val->created_at.'</td>
        //                 <td>'.$val.'</td>
        //             </tr>';
        //         }
        //         $output .='
        //         </tbody>
        //     </table>
        // ';
        // echo $output;
        // echo "hello";

        // die();
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d H:i:00", strtotime($post_data['from_date'].' '.$post_data['from_hours'].':'.$post_data['from_minutes']));
            $to_date = date("Y-m-d H:i:59", strtotime($post_data['to_date'].' '.$post_data['to_hours'].':'.$post_data['to_minutes']));
            // $search_qry = Hospital_transaction::query();
            $search_qry = DB::table('hospital_transactions')
                          ->select('patients.patient_code as patientUhid','patients.patient_type',
                          'hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','online_payment_type_id','online_card_number','online_bank_id','online_reference_no')
                          ->join('patients','hospital_transactions.uhid','=','patients.patient_code');
                        //   ->join('users','hospital_transactions.user_id','=','users.id');
            if($post_data['department_id']!=null)
            {
                $search_qry->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['user_id']!=null)
            {
                $search_qry->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['payment_mode']!=null)
            {
                $search_qry->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            if($post_data['module_type']!='')
            {
                $search_qry->where(['order_mode'=>$post_data['module_type']]);
            }
            $results = $search_qry->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])
                                //   ->where(['users.user_type'=>'internal'])
                                  ->where(['patients.patient_type'=>'internal'])
                                  ->whereIn('hospital_transactions.status',[0,1])
                                  ->groupBy('hospital_transactions.id')
                                  ->orderBy('hospital_transactions.order_receipt_no','ASC')
                                  ->get();
            // $results = $search_qry->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->orderBy('hosTxnID','DESC')->get();
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function old_daily_collection_report(Request $request)
    {

        // $opd_consultations = DB::table('old_opd_services')->get();
        // $output = '';
        // $output .= '
        //     <table>
        //         <thead>
        //             <th>sr. no</th>
        //             <th>User ID</th>
        //             <th>User name</th>
        //             <th>order_id</th>
        //             <th>order_receipt_no</th>
        //             <th>department_id</th>
        //             <th>uhid</th>
        //             <th>ipid_opid</th>
        //             <th>order_mode</th>
        //             <th>credit</th>
        //             <th>payment_mode</th>
        //             <th>create_at</th>
        //             <th>update_at</th>
        //         </thead>
        //         <tbody>';
        //         $i=1;
                
        //         foreach($opd_consultations as $val){
        //             $consultation = DB::table('old_opd_consultations')->where(['member_code'=>$val->uhid,'op_id'=>$val->opid])->first();
        //             $db['user_id'] = $val->created_by_id;
        //             $db['user_name'] = $val->created_by_name;
        //             $db['order_id'] = time().$i++;
        //             $db['order_receipt_no'] = $val->receipt_no;
        //             $db['department_id'] = @$consultation->department_id;
        //             $db['uhid'] = $val->uhid;
        //             $db['ipid_opid'] = $val->opid;
        //             $db['order_mode'] = 'OPD';
        //             $db['order_type'] = 'OPD Service';
        //             $db['transacton_type'] = 'Credit';
        //             $db['credit'] = $val->total_charge;
        //             $db['debit'] = '';
        //             $db['balance'] = '';
        //             $db['payment_mode'] = $val->payment_mode;
        //             $db['remarks'] = 'OPD Service Book Successfuly.';
        //             $db['timestamp'] = $val->timestamp;
        //             $db['created_at'] = $val->created_at;
        //             $db['updated_at'] = $val->updated_at;
        //             // DB::table('hospital_transactions')->insert($db);

        //         $output .= '
        //             <tr>
        //                 <td>'.$i.'</td>
        //                 <td>'.$val->created_by_id.'</td>
        //                 <td>'.$val->created_by_name.'</td>
        //                 <td>'.$val->created_by_id.'</td>
        //                 <td>'.$val->receipt_no.'</td>
        //                 <td>'.@$consultation->department_id.'</td>
        //                 <td>'.$val->uhid.'</td>
        //                 <td>'.$val->opid.'</td>
        //                 <td>N/A</td>
        //                 <td>'.$val->total_charge.'</td>
                        
        //                 <td>'.$val->payment_mode.'</td>
        //                 <td>'.$val->created_at.'</td>
        //                 <td>'.$val.'</td>
        //             </tr>';
        //         }
        //         $output .='
        //         </tbody>
        //     </table>
        // ';
        // echo $output;
        // echo "hello";

        // die();
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $search_qry = Hospital_transaction::query();
            if($post_data['department_id']!=null)
            {
                $search_qry->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['user_id']!=null)
            {
                $search_qry->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['payment_mode']!=null)
            {
                $search_qry->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            if($post_data['module_type']!='')
            {
                $search_qry->where(['order_mode'=>$post_data['module_type']]);
            }
            $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_cancel_service_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = OPD_Service_cart::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['cancellation_by_user_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['service_type'=>'internal'])->where('cancellation_receipt_no','!=',null)->orderBy('id','DESC')->get();
            return view('opd/opd_cancel_service_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('opd/opd_cancel_service_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_discount_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Hospital_discount_approval::query();
            // if($post_data['company_id'] != '')
            // {
            //     $query->where(['company_id'=>$post_data['company_id']]);
            // }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
            return view('opd/opd_discount_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('opd/opd_discount_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function refund_due_outstanding(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            // dd($post_data);
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            // $query = OPD_Service_cart::query();
            // if($post_data['company_id'] != '')
            // {
            //     $query->where(['company_id'=>$post_data['company_id']]);
            // }
            // if($post_data['user_id'] != '')
            // {
            //     $query->where(['cancellation_by_user_id'=>$post_data['user_id']]);
            // }
            // $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('opd/refund_due_outstanding',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('opd/refund_due_outstanding',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_wise_received_amount(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $consult_qry = OPD_Consultation::query();
            $service_qry = OPD_Service::query();
            if($post_data['company_id'] != '')
            {
                $consult_qry->where(['company_id'=>$post_data['company_id']]);
                // $service_qry->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $consult_qry->where(['created_by_id'=>$post_data['user_id']]);
                // $service_qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $consult_qry->where(['department_id'=>$post_data['department_id']]);
                // $service_qry->where(['created_by_id'=>$post_data['department_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $consult_qry->where(['consultation_type'=>$post_data['patient_type']]);
                // $service_qry->where(['created_by_id'=>$post_data['department_id']]);
            }
            $results = $consult_qry
                            ->whereBetween('created_at',[$from_date,$to_date])
                            // ->select("department_id",'payable_amt')
                            ->selectRaw("SUM(payable_amt) as consult_fee, department_id, count(op_id) as opid",)
                            ->groupBy('department_id')
                            ->get();
            return view('opd/department_wise_received_amount',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('opd/department_wise_received_amount',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_doctor_wise_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $cart_qry = OPD_Service_cart::query();
            $consultation_qry = OPD_Consultation::query();
            if($post_data['company_id'] != '')
            {
                $cart_qry->where(['company_id'=>$post_data['company_id']]);
                $consultation_qry->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $cart_qry->where(['doctor_code'=>$post_data['doctor_id']]);
                $consultation_qry->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $cart_qry->where(['created_by_id'=>$post_data['user_id']]);
                $consultation_qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $cart_qry->where(['service_type'=>$post_data['patient_type']]);
                $consultation_qry->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $cart_results = $cart_qry->whereBetween('created_at',[$from_date,$to_date])->whereIn('status',[1])->orderBy('id','DESC')->get()->toArray();
            $consultation_results = $consultation_qry->whereBetween('created_at',[$from_date,$to_date])->whereIn('status',[1,2])->orderBy('id','DESC')->get()->toArray();
            $results = array_merge($cart_results, $consultation_results);
            return view('opd/opd_doctor_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('opd/opd_doctor_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_receipt_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $service_qry = OPD_Service::query();
            $consultation_qry = OPD_Consultation::query();
            if($post_data['patient_type'] != '')
            {
                $service_qry->where(['service_type'=>$post_data['patient_type']]);
                $consultation_qry->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $service_results = $service_qry->whereBetween('created_at',[$from_date,$to_date])->whereIn('status',[1])->orderBy('id','DESC')->get()->toArray();
            $consultation_results = $consultation_qry->whereBetween('created_at',[$from_date,$to_date])->whereIn('status',[1,2])->orderBy('id','DESC')->get()->toArray();
            $results = array_merge($service_results, $consultation_results);
            return view('opd/opd_receipt_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('opd/opd_receipt_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function service_wise_report(Request $request)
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
            return view('opd/service_wise_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('opd/service_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function advance_deposit_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));          
            // $query = OPD_Service_cart::query();
            // if($post_data['company_id'] != '')
            // {
            //     $query->where(['company_id'=>$post_data['company_id']]);
            // }
            // if($post_data['user_id'] != '')
            // {
            //     $query->where(['cancellation_by_user_id'=>$post_data['user_id']]);
            // }
            // $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('opd/advance_deposit_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            
            return view('opd/advance_deposit_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['const_type'] = get_active_record_array_results('consultation_types');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = OPD_Consultation::query();
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->groupBy('department_id')->get();
            // $results = $query->whereBetween('created_at',[$from_date,$to_date])
            //                 //  ->where('op_id','like','opid')
            //                  ->groupBy('department_id')
            //                 //  ->whereNotIn('op_id', function ($subqry){
            //                 //     $subqry->
            //                 //  })
            //                  ->get();
            
            return view('opd/department_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('opd/department_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function department_wise_opd_n(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = OPD_Consultation::query();
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['unit_id'] != '')
            {
                $query->where(['doctor_unit_id'=>$post_data['unit_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->select('created_by_id','department_id','doctor_id','created_at')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->groupBy('department_id')->get();
            return view('opd/department_wise_opd_n',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/department_wise_opd_n',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function opd_mlc(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            return view('opd/opd_mlc',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('opd/opd_mlc',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function patient_feedback(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            return view('opd/patient_feedback',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('opd/patient_feedback',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function daily_collection(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $search_qry = Hospital_transaction::query();
            if($post_data['department_id']!=null)
            {
                $search_qry->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['user_id']!=null)
            {
                $search_qry->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['payment_mode']!=null)
            {
                $search_qry->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            if($post_data['module_type']!='')
            {
                $search_qry->where(['order_mode'=>$post_data['module_type']]);
            }
            $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/daily_collection_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function old_daily_collection(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $consult = [];$service = []; $opd_trxn = []; $ipd_trxn = [];
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $consult_qry = OPD_Consultation::query();
            $service_qry = OPD_Service::query();
            $opd_qry = OPD_transaction::query();
            $ipd_qry = IPD_transaction::query();
            if($post_data['payment_mode'] != '')
            {
                $consult_qry->where(['payment_mode'=>$post_data['payment_mode']]);
                $service_qry->where(['payment_mode'=>$post_data['payment_mode']]);
                $opd_qry->where(['payment_mode'=>$post_data['payment_mode']]);
                $ipd_qry->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            if($post_data['user_id'] != '')
            {
                $consult_qry->where(['created_by_id'=>$post_data['user_id']]);
                $service_qry->where(['created_by_id'=>$post_data['user_id']]);
                $opd_qry->where(['user_id'=>$post_data['user_id']]);
                $ipd_qry->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $consult_qry->where(['department_id'=>$post_data['department_id']]);
                $service_qry->where(['created_by_id'=>$post_data['department_id']]);
            }
            if($post_data['module_type'] != '')
            {
                if($post_data['module_type']=='OPD')
                {
                    $consult = $consult_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
                    $service = $service_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
                    $opd_trxn = $opd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
                }
                if($post_data['module_type']=='IPD')
                {
                    $ipd_trxn = $ipd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
                }
            }
            else
            {
                $consult = $consult_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
                $service = $service_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
                $opd_trxn = $opd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
                $ipd_trxn = $ipd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
            }
            $results = (array_merge($consult,$service,$opd_trxn,$ipd_trxn)); 
            return view('opd/daily_collection',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/daily_collection',['page_data'=>$page_data]);
        }
    }
    function daily_account_statment(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $consult = [];$service = []; $opd_trxn = []; $ipd_trxn = [];
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            // $consult_qry = OPD_Consultation::query();
            // $service_qry = OPD_Service::query();
            // $opd_qry = OPD_transaction::query();
            // $ipd_qry = IPD_transaction::query();
            $expense = Expense::query();
            // $consult = $consult_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
            // $service = $service_qry->whereBetween('created_at',[$from_date,$to_date])->get()->toArray();
            // $opd_trxn = $opd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
            // $ipd_trxn = $ipd_qry->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->get()->toArray();
            $page_data['collections'] = Hospital_counter_collection::whereBetween('created_at',[$from_date,$to_date])->get();
            $page_data['expense_trxn'] = $expense->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','hospital')->get()->toArray();
            $results = [];//(array_merge($consult,$service,$opd_trxn,$ipd_trxn)); 
            return view('opd/daily_account_statment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/daily_account_statment',['page_data'=>$page_data]);
        }
    }
    function hospital_account_statment(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            $consult = [];$service = []; $opd_trxn = []; $ipd_trxn = [];
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $counter = Hospital_counter_collection::query();
            // $expense = Expense::query();
            $consult = Hospital_counter_collection::whereBetween('created_at',[$from_date,$to_date])->get();
            $page_data['expense_trxn'] = $expense->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','hospital')->get()->toArray();
            $results = (array_merge($consult,$service,$opd_trxn,$ipd_trxn)); 
            return view('opd/hospital_account_statment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('opd/hospital_account_statment',['page_data'=>$page_data]);
        }
    }
    function patient_search(Request $request)
    {
        $page_data = array('page_title'=>'Patient Search','page_url'=>'opd/report/patient-search','search_url'=>'opd/report/patient-search');
        $page_data['department'] = $this->get_all_sub_hospital_departments();
        $page_data['users'] = $this->get_all_active_users();
        $results = [];
        if($post_data = $request->all())
        {
            
        }
        else
        {
            return view('opd/patient_search',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function patient_calling_report(Request $request)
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
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['consultation_type_id'] != '')
            {
                $query->where(['consultation_id'=>$post_data['consultation_type_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['chief_complain_id'] != '')
            {
                $query->where(['chief_complain_id'=>$post_data['chief_complain_id']]);
            }
            $results = $query->select('id','bill_no','chief_complain_id','appointment_number','member_code','op_id','first_name','middle_name','last_name','mobile','local_address','created_at','doctor_id','department_id','created_by_name','consultation_type','consultation_id','company_id')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('opd/patient_calling_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $page_data = get_current_page_data();
            $results =array();
            return view('opd/patient_calling_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }

}
