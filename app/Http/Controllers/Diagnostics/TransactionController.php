<?php

namespace App\Http\Controllers\Diagnostics;

use App\Http\Controllers\Diagnostics\DiagnosticMasterController;
use App\Http\Controllers\Laboratory\MasterLaboratoryController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Request_sample_collection;

use App\Models\Diagnostic\{
    Diagnostic_radiology_reception,
    Diagnostic_radiology_reception_cart,
    Diagnostic_radiology_rights_master,
    Diagnostic_template_master,
    Diagnostic_reporting,
    Diagnostic_reporting_cart,
};
use DB;

error_reporting(0);
class TransactionController extends DiagnosticMasterController
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->MasterLaboratoryController = new MasterLaboratoryController;
        $this->current_from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->current_to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
    }
    function radiology_reception(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $search_qry = Request_sample_collection::query();
            if($post_data['status']!='')
            {
                if($post_data['status']=='all')
                {
                    $search_qry->whereIn('status',[0,1,2]);
                }
                else
                {
                    $search_qry->where(['status'=>$post_data['status']]);
                }  
            }
            if($post_data['type']!='')
            {
                if($post_data['type']=='all')
                {
                    $search_qry->whereIn('service_type',['OPD','IPD']);
                }
                else
                {
                    $search_qry->where(['service_type'=>$post_data['type']]);
                }
            }
            if($post_data['patient_name']!='')
            {
                $search_qry->where(['patient_name'=>$post_data['patient_name']]);
            }
            if($post_data['ipid_opid']!='')
            {
                $search_qry->where(['ipid_opid'=>$post_data['ipid_opid']]);
            }
            if($post_data['patient_type']!='')
            {
                $search_qry->where(['request_type'=>$post_data['patient_type']]);
            }
            // $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->where('link_module_id',2)->orderBy('id','DESC')->get();
            $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->where(['request_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->get();
            // print_r($results); die();
        }
        else
        {
            $results = Request_sample_collection::where(['request_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->orderBy('id','DESC')->get();
        }
        return view('diagnostics/radiology_reception',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'from_date'=>$from_date,'to_date'=>$to_date]);
    }
    function sample_details(Request $request)
    {
        $page_data = array("page_title" => "Sample Details", "page_url" => "diagnostics/transaction/sample-details",'search_url'=>'diagnostics/transaction/sample-collections','back_url'=>'diagnostics/transaction/radiology-reception','store_url'=>'diagnostics/transaction/store-sample-collection');
        if($post_data = $request->all())
        {
            $result = MasterLaboratoryController::get_sample_row($post_data['request_id']);
            $page_data['lab_sample_types'] = MasterLaboratoryController::get_results_status_true('lab_sample_types');
            $page_data['lab_laboratories'] = MasterLaboratoryController::get_results_status_true('lab_laboratories');
            $page_data['cancellation_reasons'] = MasterLaboratoryController::get_results_status_true('lab_cancellation_reasons');
            if($result->service_type=='OPD')
            {
                ########## get opd service details & service cart details
                $page_data['consultation'] = HospitalController::get_opd_consultation_row($result->ipid_opid);
                
                if($result->service_mode=='package')
                {
                    $page_data['service'] = HospitalController::get_opd_package_row($result->receipt_no);
                    $results = DB::table('opd_package_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'opid'=>$post_data['ipid_opid'],'link_module_id'=>2])->get();
                }
                else
                {
                    ########## get opd service details & service cart details
                    $page_data['service'] = HospitalController::get_opd_service_row($result->receipt_no);
                    // $results = HospitalController::get_opd_service_cart_result($result->receipt_no);
                    $results = DB::table('opd_service_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'opid'=>$post_data['ipid_opid'],'link_module_id'=>2])->get();
                }
            }
            if($result->service_type=='IPD')
            {
                ########## get ipd service details & service cart details
                $page_data['consultation'] = HospitalController::get_ipd_consultation_row($result->ipid_opid);
                $page_data['service'] = HospitalController::get_ipd_service_row($result->receipt_no);
                // $results = HospitalController::get_ipd_service_cart_result($result->receipt_no);
                $results = DB::table('ipd_service_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid_opid'],'link_module_id'=>2])->get();
                if(count($results)==0)
                {
                    $results = DB::table('ipd_service_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid_opid'],'link_module_id'=>2])->get();
                }
            }
            // echo "<pre>";dd($results);
            return view('diagnostics/sample_details',['results'=>$results,'result_row'=>$result,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return redirect('diagnostics/transaction/radiology-reception');
        }
    }
    function store_sample_collection(Request $request)
    {
        if($post_data = $request->all())
        {
            $requestRow = MasterLaboratoryController::get_sample_row_by_request_id($post_data['request_id']);
            $patientQry = get_patlent_selected_rows_by_patient_code($post_data['uhid']);
            if($post_data['form_type']=='done_service')
            {
                $diagnostic_status = 1;
                $request_sample_status = 1;
                $hospital_service_status = 2;
            }
            if($post_data['form_type']=='cancel_service')
            {
                $diagnostic_status = 3;
                $request_sample_status = 0;
                $hospital_service_status = 5;
            }
            $reception_id = get_today_order_id('DIAG', 'diagnostic_radiology_receptions');
            $service_receipt_no = $post_data['service_receipt_no'];
            $request_number = $post_data['request_id'];
            ########## get diagnostic radiology receiption data 
            $lab_row = DiagnosticMasterController::get_diagnostic_rediology_reception_row($post_data['service_receipt_no'],$post_data['request_no']);
            if($lab_row == null)
            {
                ########## if response null then insert data in diagnostic radiology reception
                $db = new Diagnostic_radiology_reception;
                $db->receipt_no = $post_data['service_receipt_no'];
                $db->reception_id = $reception_id;
                $db->request_id = $request_number;
                $db->service_type = $post_data['service_type'];
                $db->uhid = $post_data['uhid'];
                $db->ipid_opid = $post_data['ipid_opid'];
                $db->order_date = date('d-m-Y');
                $db->patient_name = @$post_data['patient_name'];
                $db->doctor_code = @$post_data['service_doctor_code'];
                $db->doctor_name = @$post_data['doctor_name'];
                $db->department_id = @$post_data['department_id'];
                $db->department_name = @$post_data['department_name'];
                $db->company_id = @$post_data['company_id'];
                $db->company_name = @$post_data['company_name'];
                $db->word_name = @$post_data['ward_bed_name'];
                $db->bed_name = @$post_data['ward_bed_name'];
                $db->patient_type = $patientQry->patient_type;
                $db->center_code = Auth()->User()->center_code;
                $db->user_id = Auth()->User()->id;
                $db->user_name =  Auth()->User()->name;
                $db->timestamp = time();
                $db->status = 0;
                $db->save();
                ##########  loop for insert data in sample collection cart table
                for($i=0; $i<count($post_data['receipt_no']); $i++)
                {  
                    $receipt_no = $post_data['receipt_no'][$i];
                    $service_order_id = $post_data['order_id'][$i];
                    $service_type = $post_data['service_type'];
                    $token_uid = $post_data['token_uuid'][$i];
                    $assign_no = $post_data['appoint_order_no'][$i];
                    $room_no = $post_data['room_no'][$i];
                    ######### get token row for uuid 
                    $token = DB::table('hospital_tokens')->where(['uid'=>$token_uid])->first();
                    if($token->cart_order_id==$service_order_id)
                    {
                        $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($page_data['ipid_opid'],'opd');
                        // $upDataFirst['assign_no'] = $assign_no;
                        // $upDataFirst['departemnt_id'] = $opdConslt['department_id'];
                        // $upDataFirst['doctor_code'] = $opdConslt['doctor_code'];
                        // $upDataFirst['room_id'] = $room_no;
                        // $upDataFirst['assign_by_id'] =  Auth()->User()->id;
                        // $upDataFirst['assign_by_name'] =  Auth()->User()->name;
                        // $upDataFirst['assign_time_stamps'] =  time();
                        $upDataFirst['status']=1;
                        DB::table('hospital_tokens')->where(['uid'=>$token_uid,'status'=>0])->update($upDataFirst);
                    }
                    ##########  check request row is valid or not
                    $sample_cart_row = Diagnostic_radiology_reception_cart::where(['receipt_no'=>$receipt_no,'service_order_id'=>$service_order_id,'service_type'=>$service_type])->first();
                    if($sample_cart_row==null)
                    {
                        ########## insert data in diagnostic radiloogy reception cart table
                        $cart_db = new Diagnostic_radiology_reception_cart;
                        $cart_db->receipt_no = $post_data['service_receipt_no'];
                        $cart_db->reception_id = $reception_id;
                        $cart_db->request_id = $post_data['request_id'];
                        $cart_db->service_order_id = $service_order_id;
                        $cart_db->service_type = $service_type;
                        $cart_db->collection_order_id = time().$i;
                        $cart_db->collection_sample_id = '';//$sample_id;
                        $cart_db->uhid = $post_data['uhid'];
                        $cart_db->ipid_opid = $post_data['ipid_opid'];
                        $cart_db->service_head_id = get_service_master_code(@$post_data['service_id'][$i])->service_head_id;
                        $cart_db->service_id = @$post_data['service_id'][$i];
                        $cart_db->service_name = @$post_data['service_name'][$i];
                        $cart_db->doctor_code = @$post_data['doctor_code'][$i];
                        $cart_db->doctor_name = @get_member_by_code($post_data['doctor_code'][$i])->first_name.' '.@get_member_by_code($post_data['doctor_code'][$i])->last_name.' '.@get_member_by_code($post_data['doctor_code'][$i])->middle_name;
                        $cart_db->status = $diagnostic_status;
                        $cart_db->patient_type = $patientQry->patient_type;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->user_id = Auth()->User()->id;
                        $cart_db->user_name =  Auth()->User()->name;
                        $cart_db->timestamp = time();
                        $cart_db->status = 0;
                        $cart_db->save();
                        ##########  update opd & ipd service cart ##########
                        $this->MasterLaboratoryController->update_hospital_service_cart_row($service_type,$receipt_no,$service_order_id,$hospital_service_status);
                    }
                }
                 
                ##########  update sample request collection after all cart is done.
                $this->MasterLaboratoryController->update_request_sample_collection_row($request_number,$service_receipt_no,$request_sample_status);
            }        
           
            return redirect('diagnostics/transaction/radiology-reception')->with('success',"Sample collected Successfully.");
        }
    }
    function reporting(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $result_row = Diagnostic_radiology_reception::where(['reception_id'=>$post_data['reception_id'],'request_id'=>$post_data['request_no']])->first();
            if($result_row)
            {
                $results = Diagnostic_radiology_reception_cart::where(['reception_id'=>$post_data['reception_id'],'request_id'=>$post_data['request_no']])->get();
                
                return view('diagnostics/reporting',['results'=>$results,'result_row'=>$result_row,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                return redirect()->back()->with('error','invalid request');
            }
        }
        else
        {
            return view('diagnostics/reporting',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function store_reporting(Request $request)
    {
        if($post_data = $request->post())
        {
           
            ##########  check is template session data is exist or not
            if($request->session()->get('service_order_id') && $request->session()->get('template_id'))
            {
                $requestRow = Request_sample_collection::where(['request_id'=>$post_data['request_no']])->orderBy('id','DESC')->first();
                $patientQry = get_patlent_selected_rows_by_patient_code($post_data['uhid']);
                ##########  get diagnostic_radiology_receptions_cart row
                $cart_condition['collection_order_id'] = $request->session()->get('service_order_id');
                $reception_cart_row = get_row_with_where_condition('diagnostic_radiology_reception_carts',$cart_condition);
                ##########  get diagnostic_radiology_receptions row
                $reception_condition['reception_id'] = $post_data['reception_id'];
                $reception_condition['request_id'] = $post_data['request_no'];
                $reception_row = get_row_with_where_condition('diagnostic_radiology_receptions',$reception_condition);
                ##########  if template session data exist then check reporting data is exist or not
                $where_condition['reception_id'] = $post_data['reception_id'];
                $where_condition['request_id'] = $post_data['request_no'];
                $result_row = get_row_with_where_condition('diagnostic_reportings',$where_condition);
                if($result_row && $reception_row)
                {
                    $reporting_id = $result_row->reporting_id;
                }
                else
                {
                    $reporting_id = time().mt_rand(00,99);
                    ##########  insert data Diagnostic_reporting table
                    $ins = new Diagnostic_reporting;
                    $ins->reporting_id = $reporting_id;
                    $ins->reception_id = $post_data['reception_id'];
                    $ins->request_id = $post_data['request_no'];
                    $ins->service_type = $reception_row->service_type;
                    $ins->uhid = $post_data['uhid'];
                    $ins->ipid_opid = $post_data['ipid_opid'];
                    $ins->patient_name = $post_data['patient_name'];
                    $ins->doctor_code = $post_data['doctor_code'];
                    $ins->doctor_name = $post_data['doctor_name'];
                    $ins->department_id = $post_data['department_id'];
                    $ins->department_name = $post_data['department_name'];
                    $ins->company_id = $reception_row->company_id;
                    $ins->company_name = $reception_row->company_name;
                    $ins->ward_id = $post_data['sub_ward_id'];
                    $ins->ward_name = $post_data['sub_ward_name'];
                    $ins->bed_id = $post_data['bed_id'];
                    $ins->bed_name = $post_data['bed_name'];
                    $ins->film_no = @$post_data['film_no'];
                    $ins->case_paper_no = @$post_data['case_paper_no'];
                    $ins->patient_type = $patientQry->patient_type;;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name =  Auth()->User()->name;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->status = 0;
                    $ins->save();
                }
                ##########  check diagnostic_reporting_carts row is exist or not
                $rep_cart_condition['reception_order_id'] = $reception_cart_row->collection_order_id;
                $diag_rep_cart_row = get_row_with_where_condition('diagnostic_reporting_carts',$rep_cart_condition);
                if($diag_rep_cart_row)
                {
                }
                else
                {
                    ##########  insert data Diagnostic_reporting_cart table
                    $ins = new Diagnostic_reporting_cart;
                    $ins->reporting_id = $reporting_id;
                    $ins->reception_order_id = $reception_cart_row->collection_order_id;
                    $ins->service_order_id = $reception_cart_row->collection_order_id;
                    $ins->request_id = $post_data['request_no'];
                    $ins->order_id = mt_rand(000,999).time();
                    $ins->service_type = $reception_row->service_type;
                    $ins->uhid = $post_data['uhid'];
                    $ins->ipid_opid = $post_data['ipid_opid'];
                    $ins->patient_name = $post_data['patient_name'];
                    $ins->doctor_code = $post_data['doctor_code'];
                    $ins->doctor_name = $post_data['doctor_name'];
                    $ins->department_id = $post_data['department_id'];
                    $ins->department_name = $post_data['department_name'];
                    $ins->company_id = $reception_row->company_id;
                    $ins->company_name = $reception_row->company_name;
                    $ins->ward_id = $post_data['sub_ward_id'];
                    $ins->ward_name = $post_data['sub_ward_name'];
                    $ins->bed_id = $post_data['bed_id'];
                    $ins->bed_name = $post_data['bed_name'];
                    $ins->film_no = @$post_data['film_no'];
                    $ins->case_paper_no = @$post_data['case_paper_no'];
                    $ins->service_head_id = $reception_cart_row->service_head_id;
                    $ins->service_id = $reception_cart_row->service_id;
                    $ins->service_name = $reception_cart_row->service_name;
                    $ins->sample_source = $reception_cart_row->sample_source;
                    $ins->template_id = $request->session()->get('template_id');
                    $ins->template_title = $request->session()->get('template_title');
                    $ins->template_details = $request->session()->get('template_details');
                    $ins->patient_type = $patientQry->patient_type;;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name =  Auth()->User()->name;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->timestamps = time();
                    $ins->status = 0;
                    $ins->save();
                   
                    ##########  update diagnostic_radiology_reception_cart status
                    Diagnostic_radiology_reception_cart::where(['collection_order_id'=>$reception_cart_row->collection_order_id])->update(['status'=>2]);
                }
               
                ##########  check diagnostic_radiology_reception_cart reporting is complete or not
                // $cart_qrys = Diagnostic_radiology_reception_cart::where(['reception_id'=>$post_data['reception_id']])->get();
                // $flag=1;
                // foreach($cart_qrys as $cart_qry)
                // {
                //     if($cart_qry->status==1)
                //     {
                //         $flag=0;
                //     }
                // }
                // if($flag==1)
                // {
                //     Diagnostic_radiology_reception::where(['reception_id'=>$post_data['reception_id']])->update(['status'=>0]);
                // }
                ##########  distroy all session data
                $request->session()->forget('service_order_id');
                $request->session()->forget('template_id');
                $request->session()->forget('template_title');
                $request->session()->forget('template_details');
                return redirect('diagnostics/transaction/reporting')->with('success','Reporting Submited successfully.');
               
            }
            else
            {
                return redirect()->back()->with('error','Please Select Service & Template.');
            }            
        }
    }
    function reporting_authorized(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $result_row = Diagnostic_reporting::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_no']])->first();
            if($result_row)
            {
                $results = Diagnostic_reporting_cart::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_no']])->get();
                return view('diagnostics/reporting_authorized',['results'=>$results,'result_row'=>$result_row,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                return redirect()->back()->with('error','invalid request');
            }
        }
        else
        {
            return view('diagnostics/reporting_authorized',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function store_report_authorized(Request $request)
    {
        if($post_data = $request->post())
        {
            ##########  get Diagnostic_reporting row, Diagnostic_reporting_cart row & result
            $result_reporting = Diagnostic_reporting::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_id']])->first();

            $results_reporting_cart = Diagnostic_reporting_cart::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_id']])->get();

            $result_reporting_cart = Diagnostic_reporting_cart::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_id'],'order_id'=>$post_data['order_id'],'status'=>0])->first();
            
            ##########  check reporting & cart reporting is valid or not
            // if($result_reporting && $result_reporting_cart && $results_reporting_cart)
            if(true)
            {
                if($post_data['status']=='approve'){$status = 1 ;}
                if($post_data['status']=='reject'){$status = 2 ;}
                if($request->session()->get('template_details'))
                {
                    $template_details = $request->session()->get('template_details');
                }
                else
                {
                    $template_details = $result_reporting_cart->template_details;
                }
                $up['authorized_by_id'] = Auth()->User()->id;
                $up['authorized_by_name'] = Auth()->User()->name;
                $up['authorized_timestamps'] = time();
                $up['authorized_doctor_code'] = $post_data['doctor_code'];
                $up['authorized_doctor_name'] = @get_member_by_code($post_data['doctor_code'])->first_name.' '.@get_member_by_code($post_data['doctor_code'])->middle_name.' '.@get_member_by_code($post_data['doctor_code'])->last_name;
                $up['template_details'] = $template_details;
                $up['status'] = $status;
                Diagnostic_reporting_cart::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_id'],'order_id'=>$post_data['order_id']])->update($up);
                ##########  check Diagnostic_reporting_cart all row authorized or not
                $flag=0;
                foreach($results_reporting_cart as $results_reporting_cart_row)
                {
                    if($results_reporting_cart_row->status==0)
                    {
                        $results_reporting_cart_row->status.'<br>';
                        $flag=1;
                    }
                }
                
                if($flag==0)
                {
                    Diagnostic_reporting::where(['reporting_id'=>$post_data['reporting_id'],'request_id'=>$post_data['request_id']])->update(['status'=>1]);
                }
                $request->session()->forget('order_id');
                $request->session()->forget('template_details');
                return redirect()->back()->with('success','Report Authorized Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','invalid request');
            }
        }
    }
    function endoscopy(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('diagnostics/endoscopy',['results'=>$results,'page_data'=>$page_data]);
    }
}
