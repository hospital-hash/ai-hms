<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Laboratory\MasterLaboratoryController;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;

use App\Models\OPD\OPD_Service_cart;
use App\Models\OPD\OPD_Service;
use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_service_cart;
use App\Models\Request_sample_collection;
use App\Models\Laboratory\Lab_sample_type;
use App\Models\Laboratory\Lab_cancellation_reason;
use App\Models\Laboratory\Lab_sample_collection;
use App\Models\Laboratory\Lab_sample_collection_cart;
use App\Models\Laboratory\Lab_sample_verify;
use App\Models\Laboratory\Lab_sample_verify_cart;
use App\Models\Laboratory\Lab_test_master;
use App\Models\Laboratory\Lab_main_group_master;
use App\Models\Laboratory\Lab_sub_group_master;
use App\Models\Laboratory\Lab_report;
use App\Models\Laboratory\Lab_report_test;
use App\Models\Laboratory\Lab_report_authorized;
use App\Models\Laboratory\Lab_report_authorized_test;
use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;

error_reporting(0);
class TransactionController extends MasterLaboratoryController
{
    
    ########## function for sample collections
    function sample_collections(Request $request)
    {
        $page_data = array("page_title" => "Laboratory Sample Collection", "page_url" => "laboratory/transaction/sample-collections",'search_url'=>'laboratory/transaction/sample-collections');
        if($post_data = $request->all())
        {
            // dd($post_data);
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $search_qry = Request_sample_collection::query();
            if($post_data['status']!='')
            {
                $search_qry->where(['status'=>$post_data['status']]);
            }
            if($post_data['type']!='')
            {
                $search_qry->where(['service_type'=>$post_data['type']]);
            }
            if($post_data['patient_name']!='')
            {
                $search_qry->where(['patient_name'=>$post_data['patient_name']]);
            }
            if($post_data['ipid_opid']!='')
            {
                $search_qry->where(['ipid_opid'=>$post_data['ipid_opid']]);
            }
            $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->where(['request_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->get();
        }
        else
        {
            $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d",time())));
            $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d",time())));
            $results = Request_sample_collection::whereBetween('created_at',[$from_date,$to_date])->where(['request_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->get();
        }
        // dd($results);
        return view('laboratory/sample_collections',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'from_date'=>$from_date,'to_date'=>$to_date]);
    }
    function sample_details(Request $request)
    {
        $page_data = array("page_title" => "Sample Details", "page_url" => "laboratory/transaction/sample-details",'search_url'=>'laboratory/transaction/sample-collections','back_url'=>'laboratory/transaction/sample-collections','store_url'=>'laboratory/transaction/store-sample-collection');
        if($post_data = $request->all())
        {
            // dd($post_data);
            $result = MasterLaboratoryController::get_sample_row($post_data['request_id']);
            // dd($result);
            $page_data['lab_sample_types'] = MasterLaboratoryController::get_results_status_true('lab_sample_types');
            $page_data['lab_laboratories'] = MasterLaboratoryController::get_results_status_true('lab_laboratories');
            $page_data['cancellation_reasons'] = MasterLaboratoryController::get_results_status_true('lab_cancellation_reasons');
            if($result->service_type=='OPD')
            {
                $page_data['consultation'] = HospitalController::get_opd_consultation_row($result->ipid_opid);
                
                if($result->service_mode=='package')
                {
                    $page_data['service'] = HospitalController::get_opd_package_row($result->receipt_no);
                    $results = DB::table('opd_package_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'opid'=>$post_data['ipid_opid'],'link_module_id'=>1])->get();
                }
                else
                {
                    ########## get opd service details & service cart details
                    // $results = HospitalController::get_opd_service_cart_result($result->receipt_no);
                    $page_data['service'] = HospitalController::get_opd_service_row($result->receipt_no);
                    $results = DB::table('opd_service_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'opid'=>$post_data['ipid_opid'],'link_module_id'=>1])->get();
                }
            }
            if($result->service_type=='IPD')
            {
                ########## get ipd service details & service cart details
                $page_data['consultation'] = HospitalController::get_ipd_consultation_row($result->ipid_opid);
                $page_data['service'] = HospitalController::get_ipd_service_row($result->receipt_no);
                // $results = HospitalController::get_ipd_service_cart_result($result->receipt_no);
                // select('receipt_no','order_id','service_master_id','link_module_id','service_master_id','request_id')->
                $results = DB::table('ipd_service_carts')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid_opid'],'link_module_id'=>1])->get();
            }
            return view('laboratory/sample_details',['results'=>$results,'result_row'=>$result,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return redirect('laboratory/transaction/sample-collections');
        }
    }    
    function store_sample_collection(Request $request)
    {
        if($post_data = $request->all())
        {
            // dd($post_data);
            $transaction_qry = DB::transaction(function () use ($request, $post_data) {
                if($post_data['form_type']=='done_service')
                {
                    $lab_sample_status = 1;
                    $hospital_service_status = 2;
                }
                if($post_data['form_type']=='cancel_service')
                {
                    $lab_sample_status = 3;
                    $hospital_service_status = 5;
                }
                $patientQry = get_patlent_selected_rows_by_patient_code($post_data['uhid']);
                
                $sample_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/COLL', 'lab_sample_collections');
                $request_number = '';
                $service_receipt_no = '';
                $sample_collection_row = MasterLaboratoryController::get_sample_row_by_request_id($post_data['new_request_no']);
                ########## get lab sample colleaction data 
                // dd($post_data);
                $lab_row = MasterLaboratoryController::get_lab_sample_collection_row_by_receipt_no($post_data['service_receipt_no'],$post_data['new_request_no']);
                if($lab_row == null)
                {
                    $service_receipt_no = $post_data['service_receipt_no'];
                    $request_number = $post_data['new_request_no'];
                    ########## if response null then insert data in lab sample collection
                    $db = new Lab_sample_collection;
                    $db->receipt_no = $post_data['service_receipt_no'];
                    $db->collection_sample_id = $sample_id;
                    $db->request_id = $request_number;
                    $db->service_type = $post_data['service_type'];
                    $db->uhid = $post_data['uhid'];
                    $db->ipid_opid = $post_data['ipid_opid'];
                    $db->order_date = date('d-m-Y');
                    $db->patient_name = @$post_data['patient_name'];
                    $db->doctor_code = @$post_data['doctor_code'];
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
                    $db->save();
                }
                else
                {
                    $sample_id = $lab_row->collection_sample_id;
                    $request_number = $post_data['new_request_no'];
                    $service_receipt_no = $post_data['service_receipt_no'];
                    ########## if response not null then update data in lab sample collection
                    $update_db['receipt_no'] = $post_data['service_receipt_no'];
                    $update_db['service_type'] = $post_data['service_type'];
                    $update_db['uhid'] = $post_data['uhid'];
                    $update_db['ipid_opid'] = $post_data['ipid_opid'];
                    $update_db['order_date'] = date('d-m-Y');
                    $update_db['patient_name'] = @$post_data['patient_name'];
                    $update_db['doctor_code'] = @$post_data['doctor_code'];
                    $update_db['doctor_name'] = @$post_data['doctor_name'];
                    $update_db['department_id'] = @$post_data['department_id'];
                    $update_db['department_name'] = @$post_data['department_name'];
                    $update_db['company_id'] = @$post_data['company_id'];
                    $update_db['company_name'] = @$post_data['company_name'];
                    $update_db['word_name'] = @$post_data['ward_bed_name'];
                    $update_db['bed_name'] = @$post_data['ward_bed_name'];
                    Lab_sample_collection::where(['receipt_no'=>$service_receipt_no,'collection_sample_id'=>$sample_id])->update($update_db);
                }
                $flag = 1; $service_mode = $sample_collection_row->service_mode;
                ##########  loop for insert data in sample collection cart table
                for($i=0; $i<count($post_data['receipt_no']); $i++)
                {
                    if(@$post_data['sample_status'][$i]=='pending' || $post_data['form_type']=='cancel_service')
                    {
                        $flag = 0;
                    }
                    ########## if sample cart is done then insert data in cart table
                    if(@$post_data['sample_status'][$i]=='done' || $post_data['form_type']=='cancel_service')
                    {
                        
                        $receipt_no = $post_data['receipt_no'][$i];
                        $service_order_id = $post_data['order_id'][$i];
                        $service_type = $post_data['service_type'];
                        $sample_cart_row = Lab_sample_collection_cart::where(['receipt_no'=>$receipt_no,'service_order_id'=>$service_order_id,'service_type'=>$service_type])->first();
                        if($sample_cart_row==null)
                        {
                            ########## insert data in lab sample collection cart table
                            $cart_db = new Lab_sample_collection_cart;
                            $cart_db->receipt_no = $receipt_no;
                            $cart_db->request_id = $post_data['request_id'];
                            $cart_db->service_order_id = $service_order_id;
                            $cart_db->service_type = $service_type;
                            $cart_db->collection_order_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/SAM/COLL', 'lab_sample_collection_carts').'/'.time().$i;
                            $cart_db->collection_sample_id = $sample_id;
                            $cart_db->patient_name = get_patient_by_patient_code($post_data['uhid'])->first_name.' '.get_patient_by_patient_code($post_data['uhid'])->middle_name.' '.get_patient_by_patient_code($post_data['uhid'])->last_name;;
                            $cart_db->age = get_patient_by_patient_code($post_data['uhid'])->age;
                            $cart_db->gender = get_patient_by_patient_code($post_data['uhid'])->gender_id;
                            $cart_db->uhid = $post_data['uhid'];
                            $cart_db->ipid_opid = $post_data['ipid_opid'];
                            $cart_db->department_id = @$post_data['department_id'];
                            $cart_db->department_name = @$post_data['department_name'];
                            $cart_db->company_id = @$post_data['company_id'];
                            $cart_db->company_name = @$post_data['company_name'];
                            $cart_db->service_head_id = get_service_master_code(@$post_data['service_id'][$i])->service_head_id;
                            $cart_db->service_id = @$post_data['service_id'][$i];
                            $cart_db->service_name = @$post_data['service_name'][$i];
                            $cart_db->sample_type_id = @$post_data['samle_type'][$i];
                            $cart_db->sample_type_name = @MasterLaboratoryController::get_lab_sample_type_by_id($post_data['samle_type'][$i])->name;
                            $cart_db->sample_source = @$post_data['sample_source'][$i];
                            $cart_db->lab_laboratory_code = @$post_data['lab_laboratories_id'][$i];
                            $cart_db->lab_laboratory_name = @MasterLaboratoryController::get_lab_laboratory_by_id($post_data['lab_laboratories_id'][$i])->name;
                            $cart_db->cancel_reason_id = @$post_data['cancellation_reson'];
                            $cart_db->remarks = @$post_data['remarks'];
                            $cart_db->patient_type = $patientQry->patient_type;
                            $cart_db->status = $lab_sample_status;
                            $cart_db->center_code = Auth()->User()->center_code;
                            $cart_db->user_id = Auth()->User()->id;
                            $cart_db->user_name =  Auth()->User()->name;
                            $cart_db->timestamp = time();
                            $cart_db->save();
                            ##########  update opd & ipd service cart ##########
                            $this->update_hospital_service_cart_row($service_type,$receipt_no,$service_order_id,$hospital_service_status,$service_mode);
                        }
                    }
                }
                ##########  update sample request collection after all cart is done.
                if($flag == 1)
                {
                    $request_sample_status = 1;
                    $this->update_request_sample_collection_row($request_number,$service_receipt_no,$request_sample_status);
                }
                // return redirect('laboratory/transaction/sample-collections')->with('success',"Sample collected Successfully.");
                return $response = [
                    'status' => 200,
                    'msg'=> 'Sample collected Successfully.',
                    'msg_code'=>"success",
                    'other_url'=>'',
                ];
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect('laboratory/transaction/sample-collections')->with([$transaction_qry['msg_code']=>$transaction_qry['msg'], 'other_url'=>$transaction_qry['other_url']]);
            }
            if($transaction_qry['status']!=200)
            {
                return redirect('laboratory/transaction/sample-collections')->with([$transaction_qry['msg_code']=>$transaction_qry['msg']]);
            }
        }
    }
    function cancel_sample_service(Request $request)
    {
        if($post_data = $request->all())
        {
            $lab_row = MasterLaboratoryController::get_lab_sample_collection_row_by_receipt_no($post_data['receipt_no']);
            if($lab_row == null)
            {
                ########## if response null then insert data in lab sample collection
                $db = new Lab_sample_collection;
                $db->receipt_no = $post_data['service_receipt_no'];
                $db->collection_sample_id = $sample_id;
                $db->request_id = $post_data['request_id'];
                $db->service_type = $post_data['service_type'];
                $db->uhid = $post_data['uhid'];
                $db->ipid_opid = $post_data['ipid_opid'];
                $db->order_date = date('d-m-Y');
                $db->patient_name = $post_data['patient_name'];
                $db->doctor_code = $post_data['doctor_code'];
                $db->doctor_name = $post_data['doctor_name'];
                $db->department_id = $post_data['department_id'];
                $db->department_name = $post_data['department_name'];
                $db->company_id = $post_data['company_id'];
                $db->company_name = $post_data['company_name'];
                $db->word_name = $post_data['ward_bed_name'];
                $db->bed_name = $post_data['ward_bed_name'];
                $db->center_code = Auth()->User()->center_code;
                $db->user_id = Auth()->User()->id;
                $db->user_name =  Auth()->User()->name;
                $db->timestamp = time();
                $db->save();
            }
            else
            {
                $sample_id = $lab_row->sample_id;
            }
        }
    }
    ######### function for sample verified
    function sample_verify(Request $request)
    {
        $page_data = get_current_page_data(); 
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $search_qry = Lab_sample_collection::query();
            if($post_data['status']!='')
            {
                $search_qry->where(['status'=>$post_data['status']]);  
            }
            if($post_data['type']!='')
            {
                $search_qry->where(['service_type'=>$post_data['type']]);
            }
            if($post_data['patient_name']!='')
            {
                $search_qry->where(['patient_name'=>$post_data['patient_name']]);
            }
            if($post_data['ipid_opid']!='')
            {
                $search_qry->where(['ipid_opid'=>$post_data['ipid_opid']]);
            }
            $results = $search_qry->where(['patient_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
        }
        else
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $results = Lab_sample_collection::where(['patient_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
        }
        return view('laboratory/sample_verify',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function sample_verify_detail(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['back_url'] = 'laboratory/transaction/sample-verify';
        $page_data['store_url'] = "laboratory/transaction/store-sample-verify";
        if($post_data = $request->all())
        {   
            $result = Lab_sample_collection::where(['request_id'=>$post_data['request_id'],'id'=>$post_data['sample_collection_id']])->first();
            $results = Lab_sample_collection_cart::where(['request_id'=>$post_data['request_id'],'receipt_no'=>$result->receipt_no,'collection_sample_id'=>$result->collection_sample_id])->get();
            if($result->service_type=='OPD')
            {
                ########## get opd service details & service cart details
                $page_data['consultation'] = HospitalController::get_opd_consultation_row($result->ipid_opid);
                $page_data['service'] = HospitalController::get_opd_service_row($result->receipt_no);
            }
            if($result->service_type=='IPD')
            {
                ########## get ipd service details & service cart details
                $page_data['consultation'] = HospitalController::get_ipd_consultation_row($result->ipid_opid);
                $page_data['service'] = HospitalController::get_ipd_service_row($result->receipt_no);
            }
            return view('laboratory/sample_verify_details',['results'=>$results,'result_row'=>$result,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return redirect('laboratory/transaction/sample-verify');
        }
    }
    function store_sample_verify(Request $request)
    {
        if($post_data = $request->all())
        {
            $patientQry = get_patlent_selected_rows_by_patient_code($post_data['uhid']);
            if($post_data['form_type']=='done_service')
            {
                $lab_verify_cart_status = 1;
                $lab_sample_cart_status = 2;
                $hospital_service_status = 3;
            }
            if($post_data['form_type']=='cancel_service')
            {
                $lab_sample_cart_status = 1;
                $hospital_service_status = 5;
            }
            $sample_verify_id = '';
            $request_number ='';
            $service_receipt_no = '';
            ########## get lab sample verify data 
            $lab_verify_row = Lab_sample_verify::select('samlle_verify_id')->where(['receipt_no'=>$post_data['receipt_no'],'collection_sample_id'=>$post_data['collection_sample_id'],'request_id'=>$post_data['request_id']])->first();
            ########## get sample collection row
            $lab_row = Lab_sample_collection::where(['receipt_no'=>$post_data['receipt_no'],'collection_sample_id'=>$post_data['collection_sample_id'],'request_id'=>$post_data['request_id']])->first();
            
            if($lab_verify_row == null)
            {
                $request_number = $post_data['request_id'];
                $service_receipt_no = $post_data['receipt_no'];
                $sample_verify_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/VERIFY', 'lab_sample_verifies');
                ########## if response null then insert data in lab sample verify
                $db = new Lab_sample_verify;
                $db->receipt_no = $lab_row->receipt_no;
                $db->collection_sample_id = $lab_row->collection_sample_id;
                $db->request_id = $request_number;
                $db->samlle_verify_id = $sample_verify_id;
                $db->service_type = $lab_row->service_type;
                $db->patient_type = $patientQry->patient_type;
                $db->uhid = $lab_row->uhid;
                $db->ipid_opid = $lab_row->ipid_opid;
                $db->order_date = date('d-m-Y');
                $db->patient_name = $lab_row->patient_name;
                $db->doctor_code = $lab_row->doctor_code;
                $db->doctor_name = $lab_row->doctor_name;
                $db->department_id = $lab_row->department_id;
                $db->department_name = $lab_row->department_name;
                $db->company_id = $lab_row->company_id;
                $db->company_name = $lab_row->company_name;
                $db->word_name = $lab_row->word_name;
                $db->bed_name = $lab_row->bed_name;
                $db->center_code = Auth()->User()->center_code;
                $db->user_id = Auth()->User()->id;
                $db->user_name =  Auth()->User()->name;
                $db->timestamp = time();
                $db->save();
            }
            else
            {
                ########## if response not null then update data in lab sample collection
                $sample_verify_id = $lab_verify_row->samlle_verify_id;
                $request_number = $lab_row->request_id;
                $service_receipt_no = $lab_row->receipt_no;
                $update_db['receipt_no'] = $lab_row->receipt_no;
                $update_db['service_type'] = $lab_row->service_type;
                $update_db['uhid'] = $lab_row->uhid;
                $update_db['ipid_opid'] = $lab_row->ipid_opid;
                $update_db['order_date'] = date('d-m-Y');
                $update_db['patient_name'] = $lab_row->patient_name;
                $update_db['doctor_code'] = $lab_row->doctor_code;
                $update_db['doctor_name'] = $lab_row->doctor_name;
                $update_db['department_id'] = $lab_row->department_id;
                $update_db['department_name'] = $lab_row->department_name;
                $update_db['company_id'] = $lab_row->company_id;
                $update_db['company_name'] = $lab_row->company_name;
                $update_db['word_name'] = $lab_row->word_name;
                $update_db['bed_name'] = $lab_row->bed_name;
                Lab_sample_verify::where(['samlle_verify_id'=>$lab_verify_row->samlle_verify_id])->update($update_db);
            }
            $flag = 1;
            ##########  loop for insert data in sample collection cart table
            for($i=0; $i<count($post_data['cart_receipt_no']); $i++)
            {
                if(@$post_data['sample_status'][$i]=='pending')
                {
                    $flag = 0;
                }
                ########## if sample cart is done then insert data in cart table
                if(@$post_data['sample_status'][$i]=='done')
                {
                    $cart_receipt_no = $post_data['cart_receipt_no'][$i];
                    $service_order_id = $post_data['service_order_id'][$i];
                    $collection_order_id = $post_data['collection_order_id'][$i];
                    $cart_collection_sample_id = $post_data['cart_collection_sample_id'][$i];
                    ########## get lab verify row for check data is exist or not.
                    $lab_Verify_cart = Lab_sample_verify_cart::where(['receipt_no'=>$cart_receipt_no,'request_id'=>$post_data['request_id'],'collection_order_id'=>$collection_order_id,'collection_sample_id'=>$cart_collection_sample_id,'samlle_verify_id'=>$sample_verify_id,'service_order_id'=>$service_order_id])->first();
                    if($lab_Verify_cart==null)
                    {
                        ########## if data not exit then get lab sample cart data.
                        $sample_cart_row = Lab_sample_collection_cart::where(['receipt_no'=>$cart_receipt_no,'request_id'=>$post_data['request_id'],'service_order_id'=>$service_order_id,'collection_order_id'=>$collection_order_id])->first();
                        ########## insert data in lab sample collection cart table
                        $cart_db = new Lab_sample_verify_cart;
                        $cart_db->receipt_no = $sample_cart_row->receipt_no;
                        $cart_db->request_id = $sample_cart_row->request_id;
                        $cart_db->collection_order_id = $sample_cart_row->collection_order_id;
                        $cart_db->collection_sample_id = $sample_cart_row->collection_sample_id;
                        $cart_db->samlle_verify_id = $sample_verify_id;
                        $cart_db->samlle_verify_cart_order_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/VERIFY', 'lab_sample_verify_carts').time().$i;
                        $cart_db->service_order_id = $sample_cart_row->service_order_id;
                        $cart_db->service_type = $sample_cart_row->service_type;
                        $cart_db->patient_type = $patientQry->patient_type;
                        $cart_db->uhid = $sample_cart_row->uhid;
                        $cart_db->ipid_opid = $sample_cart_row->ipid_opid;
                        $cart_db->patient_name = $sample_cart_row->patient_name;
                        $cart_db->age = $sample_cart_row->age;
                        $cart_db->gender = $sample_cart_row->gender;
                        $cart_db->department_id = $sample_cart_row->department_id;
                        $cart_db->department_name = $sample_cart_row->department_name;
                        $cart_db->company_id = $sample_cart_row->company_id;
                        $cart_db->company_name = $sample_cart_row->company_name;
                        $cart_db->service_head_id = $sample_cart_row->service_head_id;
                        $cart_db->service_id = $sample_cart_row->service_id;
                        $cart_db->service_name = $sample_cart_row->service_name;
                        $cart_db->sample_type_id = $sample_cart_row->sample_type_id;
                        $cart_db->sample_type_name = $sample_cart_row->sample_type_name;
                        $cart_db->sample_source = $sample_cart_row->sample_source;
                        $cart_db->lab_laboratory_code = $sample_cart_row->lab_laboratory_code;
                        $cart_db->lab_laboratory_name = $sample_cart_row->lab_laboratory_name;
                        $cart_db->cancel_reason_id = $sample_cart_row->cancel_reason_id;
                        $cart_db->remarks = @$post_data['remarks'];
                        $cart_db->status = $lab_verify_cart_status;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->user_id = Auth()->User()->id;
                        $cart_db->user_name =  Auth()->User()->name;
                        $cart_db->timestamp = time();
                        $cart_db->save();
                        ##########  update sample collection cart ##########
                        $this->update_sample_collection_cart_row($collection_order_id,$cart_collection_sample_id,$lab_sample_cart_status);

                        ##########  update opd & ipd service cart ##########
                        $service_type = $sample_cart_row->service_type;
                        $this->update_hospital_service_cart_row($service_type,$cart_receipt_no,$service_order_id,$hospital_service_status);
                    }
                }
            }
            
            if($flag == 1)
            {
                ##########  update sample request collection after all cart is done.
                $request_sample_status = 2;
                $this->update_request_sample_collection_row($request_number,$service_receipt_no,$request_sample_status);

                ##########  update lab sample collection after all cart is done.
                $collection_sample_id = $post_data['collection_sample_id'];
                $sample_collection_status = 2;
                $this->update_lab_sample_collection_row($request_number,$service_receipt_no,$collection_sample_id,$sample_collection_status);
            }
            return redirect('laboratory/transaction/sample-verify')->with('success',"Sample collected Successfully.");
        }
    }
    ##########  functions for lab report module ##########
    function lab_report(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['back_url'] = 'laboratory/transaction/sample-verify';
        $page_data['store_url'] = "laboratory/transaction/store-sample-verify";
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = [];
        if($post_data = $request->all())
        {   
            
        }
        return view('laboratory/lab_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function get_verified_sample_collections_by_service_head(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['get_lab_type']=='lab_report')
            {
                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['get_current_date']));
                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['get_current_date']));
                $search_qry = Lab_sample_verify_cart::query();
                if($post_data['get_service_type']!='')
                {
                    if($post_data['get_service_type']=='all')
                    {
                        $search_qry->whereIn('service_type',['OPD','IPD']);
                    }
                    else
                    {
                        $search_qry->where(['service_type'=>$post_data['get_service_type']]);
                    }  
                }
                if($post_data['get_service_status']!='')
                {
                    if($post_data['get_service_status']=='all')
                    {
                        $search_qry->whereIn('status',['0','1','2']);
                    }
                    else
                    {
                        $search_qry->where(['status'=>$post_data['get_service_status']]);
                    }  
                }
                $results = $search_qry->where(['patient_type'=>Auth()->User()->user_type])->where(['service_head_id'=>$post_data['get_service_head_id']])->whereBetween('created_at',[$from_date,$to_date])->groupBy('receipt_no')->orderBy('id','DESC')->get();
                $output = '';
                $csrf_token = csrf_token();
                if(count($results)>0)
                {
                    foreach($results as $result)
                    {
                        $output .= '
                        <tr>
                            <td>
                                <form method="get" action="lab-verified-test" autocomplete="off">
                                    <input type="hidden" name="samlle_verify_id" value="'.$result->samlle_verify_id.'">
                                    <input type="hidden" name="service_head_id" value="'.$result->service_head_id.'">
                                    <input type="hidden" name="recript_no" value="'.$result->receipt_no.'">
                                    <input type="hidden" name="request_id" value="'.$result->request_id.'">
                                    <input type="hidden" name="samlle_verify_cart_order_id" value="'.$result->samlle_verify_cart_order_id.'">
                                    <input type="hidden" name="service_head_id" value="'.$result->service_head_id.'">
                                    <input type="hidden" name="_token" value="'.$csrf_token.'">
                                    <input type="submit" class="btn btn-info m-r-20" value="'.$result->ipid_opid.'">
                                </form>
                            </td>
                            <td>'.$result->request_id.'</td>
                            <td>'.$result->patient_name.'</td>
                            <td>'.$result->service_type.'</td>
                            <td>';
                            if($result->status==1){$status = 'Sample Verified';}
                            if($result->status==2){$status = 'Reporting Done';}
                            if($result->status==3){$status = 'Reporting Authorized';}
                        $output .= $status.'</td>
                        </tr>
                        ';
                    }
                }
                else
                {
                    $output .= '<tr><td colspan="5" align="center">No Data Available!!!</td></tr> ';
                }
                echo $output;
            }
            if($post_data['get_lab_type']=='report_authorized')
            {
                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['get_current_date']));
                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['get_current_date']));
                $search_qry = Lab_report::query();
                if($post_data['get_service_type']!='')
                {
                    $search_qry->where(['service_type'=>$post_data['get_service_type']]);
                }
                if($post_data['get_service_status']!='')
                {
                    $search_qry->where(['status'=>$post_data['get_service_status']]);
                }
                $results = $search_qry->where(['service_head_id'=>$post_data['get_service_head_id']])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $output = '';
                $csrf_token = csrf_token();
                if(count($results)>0)
                {
                    foreach($results as $result)
                    {
                        $output .= '
                        <tr>
                            <td>
                                <form method="get" action="report-authorized" autocomplete="off">
                                    <input type="hidden" name="lab_report_receipt_no" value="'.$result->lab_report_receipt_no.'">
                                    <input type="hidden" name="samlle_verify_cart_order_id" value="'.$result->samlle_verify_cart_order_id.'">
                                    <input type="hidden" name="service_head_id" value="'.$result->service_head_id.'">
                                    <input type="hidden" name="_token" value="'.$csrf_token.'">
                                    <input type="submit" class="btn btn-info m-r-20" value="'.$result->ipid_opid.'">
                                </form>
                            </td>
                            <td>'.$result->request_id.'</td>
                            <td>'.$result->patient_name.'</td>
                            <td>'.$result->service_type.'</td>
                            <td>';
                            if(@$result->status==1){$status = 'Reporting Done';}
                            if(@$result->status==2){$status = 'Authorization Done';}
                            if(@$result->status==3){$status = 'Authorization Cancelled';}
                        $output .= $status.'</td>
                        </tr>
                        ';
                    }
                }
                else
                {
                    $output .= '<tr><td colspan="5" align="center">No Data Available!!!</td></tr> ';
                }
                echo $output;
            }
        }
    }
    function lab_verified_test(Request $request)
    {
        $page_data = array("page_title" => "Lab Test Report", "page_url" => "laboratory/transaction/lab-verified-test",'search_url'=>'laboratory/transaction/sample-collections','back_url'=>'aboratory/transaction/lab-report','store_url'=>'laboratory/transaction/store-lab-test-reporting');
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $page_data['cancellation_reasons'] = MasterLaboratoryController::get_results_status_true('lab_cancellation_reasons');
        if($post_data = $request->all())
        {
            ########### get sample varify row
            $result_row = Lab_sample_verify::select('uhid','ipid_opid','department_name','doctor_name','request_id','id','samlle_verify_id','service_type')->where(['receipt_no'=>$post_data['recript_no'],'request_id'=>$post_data['request_id']])->first();
            ########### get sample varify cart results as per sample varify id
            $results = DB::table('lab_sample_verify_carts')
                        ->select('service_id','samlle_verify_cart_order_id','age','service_head_id','service_name','service_type')
                        ->where(['receipt_no'=>$post_data['recript_no'],'request_id'=>$post_data['request_id'],'service_head_id'=>$post_data['service_head_id']])->orderBy('lab_sample_verify_carts.service_id')->get();
            // dd($results);
            ##########  get lab reprot row
            $page_data['lab_report'] = DB::table('lab_reports')->select('lab_no','request_id','timestamp','id','technician_id')->where(['samlle_verify_id'=>$result_row->samlle_verify_id,'service_head_id'=>$post_data['service_head_id']])->first();
            
            return view('laboratory/lab_report',['results'=>$results,'result_row'=>$result_row,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function store_lab_test_reporting(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['form_type']=='done_service')
            {
                $lab_verify_cart_status = 1;
                $lab_sample_cart_status = 2;
                $hospital_service_status = 3;
            }
            if($post_data['form_type']=='cancel_service')
            {
                $lab_sample_cart_status = 1;
                $hospital_service_status = 5;
            }
            ##########  get sample varify row
            $sampleVerifyRow = DB::table('lab_sample_verifies')->where(['id'=>$post_data['sample_varify_row']])->first();
            $patientQry = get_patlent_selected_rows_by_patient_code($post_data['uhid']);
            ########## get lab report row 
            $Lab_report_row = Lab_report::where(['samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id']])->first();
            ########## get sample verify cart row  
            $sample_verify_cart_row = Lab_sample_verify_cart::where(['samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id']])->first();
            $request_number = $sample_verify_cart_row->request_id;
            $service_receipt_no = $sample_verify_cart_row->receipt_no;
            $sample_verify_id = $sample_verify_cart_row->samlle_verify_id;
            $currentTimeStamp = time();
            if($Lab_report_row == null)
            {
                $report_receipt_no = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/REPT', 'lab_reports');
                $qr_code_name = url("laboratory/transaction/".str_replace('/','_',$request_number)."/lab-report-invoice/".$currentTimeStamp);
                $qrcode=time().'.png';
                $path= website_setting()->assets.'/qr_code/lab_reporting/'.$qrcode;
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                
                ########## if response null then insert data in lab lab report
                $db = new Lab_report;
                $db->qr_code = $qrcode;
                $db->receipt_no = $service_receipt_no;
                $db->request_id = $request_number;
                $db->samlle_verify_cart_order_id = $sample_verify_cart_row->samlle_verify_cart_order_id;
                $db->samlle_verify_id = $sampleVerifyRow->samlle_verify_id;
                $db->collection_sample_id = $sampleVerifyRow->collection_sample_id;
                $db->service_order_id = $sample_verify_cart_row->service_order_id;
                $db->service_type = $sample_verify_cart_row->service_type;
                $db->patient_type = $patientQry->patient_type;
                $db->uhid = $sample_verify_cart_row->uhid;
                $db->ipid_opid = $sample_verify_cart_row->ipid_opid;
                $db->patient_name = $sampleVerifyRow->patient_name;
                $db->doctor_code = $sampleVerifyRow->doctor_code;
                $db->doctor_name = $sampleVerifyRow->doctor_name;
                $db->department_id = $sampleVerifyRow->department_id;
                $db->department_name = $sampleVerifyRow->department_name;
                $db->unit_id = $sampleVerifyRow->unit_id;
                $db->unit_name = $sampleVerifyRow->unit_name;
                $db->company_id = $sampleVerifyRow->company_id;
                $db->company_name = $sampleVerifyRow->company_name;
                $db->word_id = $sampleVerifyRow->word_id;
                $db->word_name = $sampleVerifyRow->word_name;
                $db->bed_id = $sampleVerifyRow->bed_id;
                $db->bed_name = $sampleVerifyRow->bed_name;
                $db->lab_no = $post_data['lab_no'];
                $db->lab_report_receipt_no = $report_receipt_no;
                $db->service_head_id = $sample_verify_cart_row->service_head_id;
                $db->service_id = $sample_verify_cart_row->service_id;
                $db->service_name = $sample_verify_cart_row->service_name;
                $db->technician_id = $post_data['technician_id'];
                $db->technician_name = @get_user_by_id($post_data['technician_id'])->name;
                $db->center_code = Auth()->User()->center_code;
                $db->user_id = Auth()->User()->id;
                $db->user_name =  Auth()->User()->name;
                $db->timestamp = $currentTimeStamp;
                $db->save();
            }
            else
            {
                $report_receipt_no = $Lab_report_row->lab_report_receipt_no;
            }
            
            ##########  update sample varifies row status as per reporting
            DB::table('lab_sample_verifies')->where(['id'=>$post_data['sample_varify_row']])->update(['status'=>2]);
            ##########  loop for insert data in lab report cart table
            for($i=1; $i<=count($post_data['total_row']); $i++)
            {
                if(@$post_data["test_code_$i"])
                {
                    $sample_verify_cart = Lab_sample_verify_cart::where(['samlle_verify_cart_order_id'=>$post_data["samlle_verify_cart_order_id_$i"]])->first();
                    $lab_report_cart_row = DB::table('lab_report_tests')->where(['samlle_verify_cart_order_id'=>$sample_verify_cart->samlle_verify_cart_order_id,'test_code'=>@$post_data["test_code_$i"]])->first();
                    if($lab_report_cart_row==null)
                    {
                        $cart_db = new Lab_report_test;
                        $cart_db->receipt_no = $service_receipt_no;
                        $cart_db->request_id = $request_number;
                        $cart_db->collection_order_id = @$sample_verify_cart->collection_order_id;
                        $cart_db->samlle_verify_cart_order_id = $sample_verify_cart->samlle_verify_cart_order_id;
                        $cart_db->service_order_id = $sample_verify_cart->service_order_id;
                        $cart_db->service_type = $sample_verify_cart->service_type;
                        $cart_db->patient_type = $patientQry->patient_type;
                        $cart_db->uhid = $sample_verify_cart->uhid;
                        $cart_db->ipid_opid = $sample_verify_cart->ipid_opid;
                        $cart_db->patient_name = $sample_verify_cart->patient_name;
                        $cart_db->age = $sample_verify_cart->age;
                        $cart_db->gender = $sample_verify_cart->gender;
                        $cart_db->department_id = $sample_verify_cart->department_id;
                        $cart_db->department_name = $sample_verify_cart->department_name;
                        $cart_db->company_id = $sample_verify_cart->company_id;
                        $cart_db->company_name = $sample_verify_cart->company_name;
                        $cart_db->lab_no = $post_data['lab_no'];
                        $cart_db->lab_report_receipt_no = $report_receipt_no;
                        $cart_db->test_order_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/REPT', 'lab_report_tests').'/'.time().$i;
                        $cart_db->service_head_id = @$post_data["service_head_id_$i"];
                        $cart_db->service_master_code = @$post_data["service_master_code_$i"];
                        $cart_db->test_sub_group_id = get_lab_test_master_by_code(@$post_data["test_code_$i"])->lab_sub_group_id;
                        $cart_db->test_sub_group_name = get_lab_test_master_by_code(@$post_data["test_code_$i"])->lab_sub_group_name;
                        $cart_db->test_order_by = get_lab_test_master_by_code(@$post_data["test_code_$i"])->order_by_test;
                        $cart_db->test_code = @$post_data["test_code_$i"];
                        $cart_db->test_result = @$post_data["test_result_$i"];
                        $cart_db->test_interpretation = get_lab_test_master_by_code(@$post_data["test_code_$i"])->interpretation;
                        $cart_db->test_remarks = @$post_data["test_comment_$i"];
                        $cart_db->technician_id = $post_data['technician_id'];
                        $cart_db->technician_name = @get_user_by_id($post_data['technician_id'])->name;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->user_id = Auth()->User()->id;
                        $cart_db->user_name =  Auth()->User()->name;
                        $cart_db->timestamp = $currentTimeStamp;
                        $cart_db->save();
                        $sample_verify_cart = Lab_sample_verify_cart::where(['samlle_verify_cart_order_id'=>$post_data["samlle_verify_cart_order_id_$i"]])->update(['status'=>2]);
                    }
                    else
                    {
                        $cart_db['test_sub_group_id'] = get_lab_test_master_by_code(@$post_data["test_code_$i"])->lab_sub_group_id;
                        $cart_db['test_sub_group_name'] = get_lab_test_master_by_code(@$post_data["test_code_$i"])->lab_sub_group_name;
                        $cart_db['test_order_by'] = get_lab_test_master_by_code(@$post_data["test_code_$i"])->order_by_test;
                        $cart_db['test_result'] = @$post_data["test_result_$i"];
                        $cart_db['test_remarks'] = @$post_data["test_comment_$i"];
                        $cart_db['test_interpretation'] = get_lab_test_master_by_code(@$post_data["test_code_$i"])->interpretation;
                        DB::table('lab_report_tests')->where(['samlle_verify_cart_order_id'=>$sample_verify_cart->samlle_verify_cart_order_id,'test_code'=>@$post_data["test_code_$i"]])->update($cart_db);
                        // Lab_sample_verify_cart::where(['samlle_verify_cart_order_id'=>$post_data["samlle_verify_cart_order_id_$i"]])->update($cart_db);
                    }
                }
            }
            
            $memo_session_code = $request->session()->get('memo_session_code');
            DB::table('lab_memo_sessions')->where(['session_code'=>$memo_session_code])->delete();
            // return redirect('laboratory/transaction/lab-report')->with('success',"Lab Report submited Successfully.");
            return redirect()->back()->with('success',"Lab Report submited Successfully.");
        }
    }
    function cancel_report_reporting(Request $request)
    {
        if($postData = $request->post())
        {
            $result_row = Lab_sample_verify::where(['id'=>$postData['lab_sample_verify_id']])->first();
            $results = DB::table('lab_sample_verify_carts')->where(['collection_sample_id'=>$result_row->collection_sample_id])->get();
            $flag = 0;
            $upDB = [];
            foreach($results as $result)
            {
                if($result->status==1)
                {
                    $flag =1;
                }
                $reportTest = DB::table('lab_report_tests')->where(['samlle_verify_cart_order_id'=>$result->samlle_verify_cart_order_id])->first();
                if($reportTest==true)
                {
                    ##########  update lab sample collection cart status
                    DB::table('lab_sample_verify_carts')->where(['collection_sample_id'=>$result_row->collection_sample_id])->update(['status'=>1]);
                    ##########  update lab sample varify status
                    DB::table('lab_sample_collection_carts')->where(['collection_order_id'=>$result_row->collection_order_id])->update(['status'=>1]);
                    ##########  update lab sample varify cart status
                    // DB::table('lab_sample_verify_carts')->where(['samlle_verify_cart_order_id'=>$result->samlle_verify_cart_order_id])->update(['status'=>1]);
                    $upDB['cancel_reason_id'] = $postData['cancellation_reson'];
                    $upDB['remarks'] = $postData['remarks'];
                    $upDB['status'] = 3;
                    $upDB['cancel_by_id'] = Auth()->User()->id;
                    $upDB['cancel_by_name'] = Auth()->User()->name;
                    DB::table('lab_report_tests')->where(['samlle_verify_cart_order_id'=>$result->samlle_verify_cart_order_id])->update($upDB);

                }
            }
           
            Lab_sample_verify::where(['id'=>$postData['lab_sample_verify_id']])->update(['status'=>1]);
            DB::table('lab_reports')->where(['request_id'=>$result_row->request_id])->update($upDB);
            DB::table('lab_sample_collections')->where(['collection_sample_id'=>$result_row->collection_sample_id])->update(['status'=>1]);
            // return redirect('laboratory/transaction/lab-report')->with('success',"Report Cancelled Successfully.");
            return redirect()->back()->with('success',"Report Cancelled Successfully.");
        }
        
        
    }
    function lab_report_invoice(Request $request,$request_id,$timestamp,$testCode='')
    {
        $page_data = get_current_page_data();
        $new_req_id = str_replace('_','/',$request_id); 
        $rows = Lab_report::where(['request_id'=>$new_req_id,'timestamp'=>$timestamp])->first();
        $results = DB::table('lab_report_tests')->where(['request_id'=>$new_req_id,'receipt_no'=>$rows->receipt_no,'service_head_id'=>$rows->service_head_id])->groupBy('service_master_code')->get();
        
        return view('laboratory/lab_report_invoice',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data,'new_req_id'=>$new_req_id,'testCode'=>$testCode]);
    }
    ##########  functions for lab report authorized ##########
    function report_authorized(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['back_url'] = 'laboratory/transaction/sample-verify';
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = [];
        $page_data['cancellation_reasons'] = MasterLaboratoryController::get_results_status_true('lab_cancellation_reasons');
        if($post_data = $request->all())
        {   
            $result_row = Lab_report::select('uhid','ipid_opid','department_name','technician_name','lab_report_receipt_no','receipt_no','service_head_id','request_id','service_type')->where(['samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id'],'lab_report_receipt_no'=>$post_data['lab_report_receipt_no']])->first();
            
            $page_data['rep_auth'] = DB::table('lab_report_authorized')->select('lab_no','request_id','timestamp','level_first_id','level_second_id','level_third_id','test_date_status')->where(['lab_report_receipt_no'=>$result_row->lab_report_receipt_no,'ipid_opid'=>$result_row->ipid_opid])->first();

            $results = DB::table('lab_report_tests')->select('test_code','age','test_result','service_head_id','service_master_code','id','samlle_verify_cart_order_id','test_remarks')->where(['receipt_no'=>$result_row->receipt_no,'service_head_id'=>$result_row->service_head_id,'request_id'=>$result_row->request_id])->orderBy('service_master_code')->get();

            return view('laboratory/report_authorized',['results'=>$results,'result_row'=>$result_row,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        return view('laboratory/report_authorized',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function store_lab_report_authorized(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['form_type']=='done_service')
            {
                $lab_verify_cart_status = 1;
                $lab_sample_cart_status = 2;
                $hospital_service_status = 3;
            }
            if($post_data['form_type']=='cancel_service')
            {
                $lab_sample_cart_status = 1;
                $hospital_service_status = 5;
            }
            $currentTimeStamp = time();
            ########## get lab authrozied report row 
            $Lab_report_authorized_row = Lab_report_authorized::where(['lab_report_receipt_no'=>$post_data['lab_report_receipt_no'],'samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id'],'service_head_id'=>$post_data['service_head_id'],'status'=>1])->first();
            ########## get lab report row  
            $lab_report = Lab_report::where(['lab_report_receipt_no'=>$post_data['lab_report_receipt_no'],'samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id'],'service_head_id'=>$post_data['service_head_id']])->first();
            if($Lab_report_authorized_row == null)
            {
                $rept_auth_rec_no = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/REPT/AUTH', 'lab_report_authorized');
                $qr_code_name = url("laboratory/transaction/".str_replace('/','_',$lab_report->request_id)."/print_report_authorized/".$currentTimeStamp);
                $qrcode=time().'.png';
                $path= website_setting()->assets.'/qr_code/lab_authorized/'.$qrcode;
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                
                
                ########## if response null then insert data in lab lab report
                $db = new Lab_report_authorized;
                $db->receipt_no = $lab_report->receipt_no;
                $db->qr_code = $qrcode;
                $db->request_id = $lab_report->request_id;
                $db->samlle_verify_cart_order_id = $lab_report->samlle_verify_cart_order_id;
                $db->service_order_id = $lab_report->service_order_id;
                $db->service_type = $lab_report->service_type;
                $db->patient_type = $lab_report->patient_type;
                $db->uhid = $lab_report->uhid;
                $db->ipid_opid = $lab_report->ipid_opid;
                $db->patient_name = $lab_report->patient_name;
                $db->doctor_code = $lab_report->doctor_code;
                $db->doctor_name = $lab_report->doctor_name;
                $db->department_id = $lab_report->department_id;
                $db->department_name = $lab_report->department_name;
                $db->unit_id = $lab_report->unit_id;
                $db->unit_name = $lab_report->unit_name;
                $db->company_id = $lab_report->company_id;
                $db->company_name = $lab_report->company_name;
                $db->word_id = $lab_report->word_id;
                $db->word_name = $lab_report->word_name;
                $db->bed_id = $lab_report->bed_id;
                $db->bed_name = $lab_report->bed_name;
                $db->lab_no = $post_data['lab_no'];
                $db->lab_report_receipt_no = $lab_report->lab_report_receipt_no;
                $db->lab_report_authorized_receipt_no = $rept_auth_rec_no;
                $db->service_head_id = $lab_report->service_head_id;
                $db->service_id = $lab_report->service_id;
                $db->service_name = $lab_report->service_name;
                $db->technician_id = @$lab_report->technician_id;
                $db->test_date_status = $post_data['test_date_status'] ?? 0;
                $db->technician_name = @get_user_by_id(@$lab_report->technician_id)->name;
                $db->level_first_id = $post_data['level_one'];
                $db->level_first_name = @get_user_by_id($post_data['level_one'])->name;
                $db->level_second_id = $post_data['level_two'];
                $db->level_second_name = @get_user_by_id($post_data['level_two'])->name;
                $db->level_third_id = $post_data['level_three'];
                $db->level_third_name = @get_user_by_id($post_data['level_three'])->name;
                $db->center_code = Auth()->User()->center_code;
                $db->user_id = Auth()->User()->id;
                $db->user_name =  Auth()->User()->name;
                $db->timestamp = $currentTimeStamp;
                $db->report_at = $post_data['reporting_at'];
                $db->save();

                $last_insert_id = $db->id;
                $dbTimestamps = $db->timestamp;
                $request_id = str_replace('/','_',$lab_report->request_id);
                
                $patient_name = get_patient_selected_row_by_patient_code($lab_report->uhid)->first_name.' '.get_patient_selected_row_by_patient_code($lab_report->uhid)->middle_name.' '.get_patient_selected_row_by_patient_code($lab_report->uhid)->last_name;
                $mobile = get_patient_selected_row_by_patient_code($lab_report->uhid)->mobile;
                if($lab_report->service_type=="OPD")
                {
                    $sms_url = url($request_id.'/print_report_authorized/'.$dbTimestamps);
                    //$sms_url = url($last_insert_id.'/lab-invoice/'.$dbTimestamps);
                    // $msg = "Dear {#var#}, your lab report is ready. Kindly collect it from us or download from $sms_url. united medicity";
                    // $msg = "Dear $patient_name, your lab report is ready. Kindly collect it from us or download from $sms_url. UNIRMS";
                    $msg = "Dear $patient_name, your lab report is ready. Kindly collect it from us or download from $sms_url. UNIRMS";
                    send_mobile_sms($mobile,$msg);
                }
            }
            else
            {
                $rept_auth_rec_no = $lab_report->lab_report_authorized_receipt_no;
                $dbTimestamps = $Lab_report_authorized_row->timestamp;
                $dbUp['lab_no'] = $post_data['lab_no'];
                $dbUp['test_date_status'] = $post_data['test_date_status'] ?? 0;
                $dbUp['level_first_id'] = $post_data['level_one'];
                $dbUp['level_first_name'] = @get_user_by_id($post_data['level_one'])->name;
                $dbUp['level_second_id'] = $post_data['level_two'];
                $dbUp['level_second_name'] = @get_user_by_id($post_data['level_two'])->name;
                $dbUp['level_third_id'] = $post_data['level_three'];
                $dbUp['level_third_name'] = @get_user_by_id($post_data['level_three'])->name;
                $dbUp['report_at'] = $post_data['reporting_at'];
                Lab_report_authorized::where(['lab_report_receipt_no'=>$post_data['lab_report_receipt_no'],'samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id'],'service_head_id'=>$post_data['service_head_id'],'status'=>1])->update($dbUp);
            }
            
            ##########  update lab report status as per lab authorization
            Lab_report::where(['lab_report_receipt_no'=>$post_data['lab_report_receipt_no'],'samlle_verify_cart_order_id'=>$post_data['samlle_verify_cart_order_id'],'service_head_id'=>$post_data['service_head_id']])->update(['status'=>2]);
            ##########  loop for insert data in lab report cart table
            // dd($post_data);
            for($i=1; $i<=count($post_data['total_row']); $i++)
            {
                if(@$post_data["service_master_code_$i"])
                {
                    // service_master_code
                    // $lab_report_cart_row = Lab_report_authorized_test::where(['samlle_verify_cart_order_id'=>@$post_data["samlle_verify_cart_order_id_$i"],'test_code'=>@$post_data["test_code_$i"],'service_master_code'=>@$post_data["service_master_code_$i"],'status'=>1])->first();
                    $lab_report_cart_row = Lab_report_authorized_test::where(['samlle_verify_cart_order_id'=>@$post_data["samlle_verify_cart_order_id_$i"],'test_code'=>@$post_data["test_code_$i"],'service_master_code'=>@$post_data["service_master_code_$i"],'status'=>1])->first();
                    $reportTest = DB::table('lab_report_tests')->where(['id'=>$post_data["lab_report_test_id_$i"]])->first();
                    if($lab_report_cart_row==null)
                    {
                        $cart_db = new Lab_report_authorized_test;
                        $cart_db->receipt_no = $reportTest->receipt_no;
                        $cart_db->request_id = $reportTest->request_id;
                        $cart_db->collection_order_id = $reportTest->collection_order_id;
                        $cart_db->samlle_verify_cart_order_id = @$post_data["samlle_verify_cart_order_id_$i"];
                        $cart_db->service_order_id = $reportTest->service_order_id;
                        $cart_db->service_type = $reportTest->service_type;
                        $cart_db->uhid = $reportTest->uhid;
                        $cart_db->ipid_opid = $reportTest->ipid_opid;
                        $cart_db->lab_no = $post_data['lab_no'];
                        $cart_db->lab_report_receipt_no = $reportTest->lab_report_receipt_no;
                        $cart_db->lab_report_authorized_receipt_no = $rept_auth_rec_no;
                        $cart_db->patient_name = $reportTest->patient_name;
                        $cart_db->age = $reportTest->age;
                        $cart_db->gender = $reportTest->gender;
                        $cart_db->department_id = $reportTest->department_id;
                        $cart_db->department_name = $reportTest->department_name;
                        $cart_db->company_id = $reportTest->company_id;
                        $cart_db->company_name = $reportTest->company_name;
                        $cart_db->test_order_id = $reportTest->test_order_id;
                        $cart_db->authorized_test_order_id = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/LAB/REPT/AUTH', 'lab_report_authorized_tests').'/'.time().$i;
                        $cart_db->service_head_id = $reportTest->service_head_id;
                        $cart_db->service_master_code = $reportTest->service_master_code;
                        $cart_db->test_sub_group_id = $reportTest->test_sub_group_id;
                        $cart_db->test_sub_group_name = $reportTest->test_sub_group_name;
                        $cart_db->test_order_by = $reportTest->test_order_by;
                        $cart_db->test_code = @$post_data["test_code_$i"];
                        $cart_db->test_result = @$post_data["test_result_$i"];
                        $cart_db->test_remarks = @$post_data["test_comment_$i"];
                        $cart_db->technician_id = $lab_report->technician_id;
                        $cart_db->test_interpretation = $lab_report->test_interpretation;
                        $cart_db->technician_name = @get_user_by_id($lab_report->technician_id)->name;
                        $cart_db->level_first_id = $post_data['level_one'];
                        $cart_db->level_first_name = @get_user_by_id($post_data['level_one'])->name;
                        $cart_db->level_second_id = $post_data['level_two'];
                        $cart_db->level_second_name = @get_user_by_id($post_data['level_two'])->name;
                        $cart_db->level_third_id = $post_data['level_three'];
                        $cart_db->level_third_name = @get_user_by_id($post_data['level_three'])->name;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->user_id = Auth()->User()->id;
                        $cart_db->user_name =  Auth()->User()->name;
                        $cart_db->timestamp = time();
                        $cart_db->save();
                        DB::table('lab_report_tests')->where(['id'=>$post_data["lab_report_test_id_$i"]])->update(['status'=>2]);
                    }
                    else
                    {
                        $UpdateCart['lab_no'] = $post_data['lab_no'];
                        $UpdateCart['test_sub_group_id'] = $reportTest->test_sub_group_id;
                        $UpdateCart['test_sub_group_name'] = $reportTest->test_sub_group_name;
                        $UpdateCart['test_order_by'] = $reportTest->test_order_by;
                        $UpdateCart['test_code'] = @$post_data["test_code_$i"];
                        $UpdateCart['test_result'] = @$post_data["test_result_$i"];
                        $UpdateCart['test_remarks'] = @$post_data["test_comment_$i"];
                        $UpdateCart['test_interpretation'] = $lab_report->test_interpretation;
                        $UpdateCart['level_first_id'] = $post_data['level_one'];
                        $UpdateCart['level_first_name'] = @get_user_by_id($post_data['level_one'])->name;
                        $UpdateCart['level_second_id'] = $post_data['level_two'];
                        $UpdateCart['level_second_name'] = @get_user_by_id($post_data['level_two'])->name;
                        $UpdateCart['level_third_id'] = $post_data['level_three'];
                        $UpdateCart['level_third_name'] = @get_user_by_id($post_data['level_three'])->name;
                        // echo "<pre>"; print_r($UpdateCart);
                        Lab_report_authorized_test::where(['samlle_verify_cart_order_id'=>$post_data["samlle_verify_cart_order_id_$i"],'test_code'=>@$post_data["test_code_$i"],'service_master_code'=>@$post_data["service_master_code_$i"],'status'=>1])->update($UpdateCart);
                    }
                }
            }
            // die();
            $memo_session_code = $request->session()->get('memo_session_code');
            DB::table('lab_memo_sessions')->where(['session_code'=>$memo_session_code])->delete();
            $request_id = str_replace('/','_',$lab_report->request_id);
            
            $otherUrl = '';//$request_id.'/print_report_authorized/'.$dbTimestamps;
            // return redirect('laboratory/transaction/report-authorized')->with(['success'=>'Report Authorized submited Successfully.','other_url'=>$otherUrl]);
            return redirect()->back()->with(['success'=>'Report Authorized submited Successfully.','other_url'=>$otherUrl]);
        }
    }
    function cancel_report_authorized(Request $request)
    {
        if($postData = $request->post())
        {
            $result_row = Lab_report::where(['lab_report_receipt_no'=>$postData['lab_report_receipt_no']])->first();
            $results = DB::table('lab_report_tests')->where(['lab_report_receipt_no'=>$result_row->lab_report_receipt_no])->get();
            $flag = 0;
            foreach($results as $result)
            {
                if($result->status==1)
                {
                    $flag =1;
                }
                $authTest = DB::table('lab_report_authorized_tests')->where(['test_order_id'=>$result->test_order_id])->first();
                if($authTest==true)
                {
                    ##########  update lab report test status
                    DB::table('lab_report_tests')->where(['receipt_no'=>$result_row->receipt_no])->update(['status'=>1]);
                    ##########  update lab sample varify cart status
                    // DB::table('lab_sample_verify_carts')->where(['samlle_verify_cart_order_id'=>$result->samlle_verify_cart_order_id])->update(['status'=>1]);
                    $upDB['cancel_reason_id'] = $postData['cancellation_reson'];
                    $upDB['remarks'] = $postData['remarks'];
                    $upDB['status'] = 2;
                    $upDB['cancel_by_id'] = Auth()->User()->id;
                    $upDB['cancel_by_name'] = Auth()->User()->name;
                    DB::table('lab_report_authorized_tests')->where(['test_order_id'=>$result->test_order_id])->update($upDB);

                }
            }
           
            Lab_report::where(['lab_report_receipt_no'=>$postData['lab_report_receipt_no']])->update(['status'=>1]);
            DB::table('lab_report_authorized')->where(['lab_report_receipt_no'=>$postData['lab_report_receipt_no']])->update(['status'=>2]);
            return redirect('laboratory/transaction/report-authorized')->with('success',"Report Cancelled Successfully.");
        }
    }
    function print_report_authorized(Request $request,$request_id,$timestamp,$testCode="")
    {
        $page_data = get_current_page_data();
        $new_req_id = str_replace('_','/',$request_id); 
        $rows = DB::table('lab_report_authorized')->select('qr_code','service_type','ipid_opid','service_head_id','uhid','request_id','created_at','level_first_id','level_second_id','level_third_id','technician_name','receipt_no')->where(['request_id'=>$new_req_id,'timestamp'=>$timestamp])->first();
        // dd($rows);
        $results = DB::table('lab_report_authorized_tests')->select('request_id','ipid_opid','service_order_id','collection_order_id','service_master_code','test_code','age')->where(['request_id'=>$new_req_id,'receipt_no'=>$rows->receipt_no,'service_head_id'=>$rows->service_head_id])->groupBy('service_master_code')->get();
        // dd($results);
        return view('laboratory/print_report_authorized',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data,'new_req_id'=>$new_req_id,'testCode'=>$testCode]);
    }   
    function user_lab_invoice(Request $request,$request_id,$timestamp,$testCode="")
    {
        $page_data = get_current_page_data();
        $new_req_id = str_replace('_','/',$request_id); 
        $rows = DB::table('lab_report_authorized')->select('qr_code','service_type','ipid_opid','service_head_id','uhid','request_id','created_at','level_first_id','level_second_id','level_third_id','technician_name','receipt_no','test_date_status','report_at')->where(['request_id'=>$new_req_id,'timestamp'=>$timestamp])->first();
        if($rows==true)
        {
            // $rows = $rows;
            $rows = [
                'qr_code'=>$rows->qr_code,
                'service_type'=>$rows->service_type,
                'ipid_opid'=>$rows->ipid_opid,
                'service_head_id'=>$rows->service_head_id,
                'uhid'=>$rows->uhid,
                'request_id'=>$rows->request_id,
                'created_at'=>$rows->created_at,
                'level_first_id'=>$rows->level_first_id,
                'level_second_id'=>$rows->level_second_id,
                'level_third_id'=>$rows->level_third_id,
                'technician_name'=>$rows->technician_name,
                'receipt_no'=>$rows->receipt_no,
                'test_date_status'=>$rows->test_date_status,
                'report_at'=>$rows->report_at,
                ]; 
            $results_data = DB::table('lab_report_authorized_tests')->select('request_id','ipid_opid','service_order_id','collection_order_id','service_master_code','test_code','age','created_at')->where(['request_id'=>$new_req_id,'receipt_no'=>$rows['receipt_no'],'service_head_id'=>$rows['service_head_id']])->groupBy('service_master_code')->get()->toArray();
            foreach($results_data as $result)
            {
                $results[] = [
                'request_id'=>$result->request_id,
                'ipid_opid'=>$result->ipid_opid,
                'service_order_id'=>$result->service_order_id,
                'collection_order_id'=>$result->collection_order_id,
                'service_master_code'=>$result->service_master_code,
                'test_code'=>$result->test_code,
                'age'=>$result->age,
                'created_at'=>$result->created_at,
                ];    
            }
            
        }
        else
        {
            $post_data['new_req_id'] = $new_req_id;
            $post_data['timestamp'] = $timestamp;
            $archiveRow = $this->get_lab_archive_data($post_data,'transaction/user-lab-invoice');
            $rows = $archiveRow['rows'];
            $results = $archiveRow['results'];
        }
        // dd($rows);
        return view('laboratory/user_lab_invoice',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data,'new_req_id'=>$new_req_id,'testCode'=>$testCode]);
    }
    function old_print_report_authorized(Request $request,$request_id,$timestamp,$testCode="")
    {
        $page_data = get_current_page_data();
        $new_req_id = str_replace('_','/',$request_id); 
        $rows = DB::table('lab_report_authorized')->select('qr_code','service_type','ipid_opid','service_head_id','uhid','request_id','created_at','level_first_id','level_second_id','level_third_id','technician_name','receipt_no')->where(['request_id'=>$new_req_id,'timestamp'=>$timestamp])->first();
        // dd($rows);
        $results = DB::table('lab_report_authorized_tests')->select('request_id','ipid_opid','service_order_id','collection_order_id','service_master_code','test_code','age')->where(['request_id'=>$new_req_id,'receipt_no'=>$rows->receipt_no,'service_head_id'=>$rows->service_head_id])->groupBy('service_master_code')->get();
        // dd($results);
        return view('laboratory/print_report_authorized',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data,'new_req_id'=>$new_req_id,'testCode'=>$testCode]);
    }    
    function old_user_lab_invoice(Request $request,$request_id,$timestamp,$testCode="")
    {
        $page_data = get_current_page_data();
        $new_req_id = str_replace('_','/',$request_id); 
        $rows = DB::table('lab_report_authorized')->select('qr_code','service_type','ipid_opid','service_head_id','uhid','request_id','created_at','level_first_id','level_second_id','level_third_id','technician_name','receipt_no')->where(['request_id'=>$new_req_id,'timestamp'=>$timestamp])->first();
        // dd($rows);
        
        $results = DB::table('lab_report_authorized_tests')->select('request_id','ipid_opid','service_order_id','collection_order_id','service_master_code','test_code','age')->where(['request_id'=>$new_req_id,'receipt_no'=>$rows->receipt_no,'service_head_id'=>$rows->service_head_id])->groupBy('service_master_code')->get();
        // dd($results);
        return view('laboratory/user_lab_invoice',['results'=>$results,'rows'=>$rows,'page_data'=>$page_data,'new_req_id'=>$new_req_id,'testCode'=>$testCode]);
    } 
}