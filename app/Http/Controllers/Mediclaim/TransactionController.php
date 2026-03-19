<?php

namespace App\Http\Controllers\Mediclaim;

use App\Http\Controllers\Mediclaim\MediclaimMasterController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HospitalController;


use App\Models\Mediclaim\{
    MediclaimTpaTracker,
    MediclaimTpaTrackerDocument,
    TpaTracker,
    MediclaimTpaTrackerServiceCart,
    MediclaimTpaTrackerPhamacyCart,
    MediclaimFileSubmission,
    MediclaimFileSubmissionCart,
    Mediclaim_payment_receive,
    Mediclaim_payment_bifurecation
};
use App\Models\IPD\{
    IPD_Consultation,
    IpdManualServiceCart,
};
use DB;
use Session;

error_reporting(0);
class TransactionController extends MediclaimMasterController
{
    function tpa_tracker(Request $request, $type='')
    {
        $page_data = get_current_page_data();
        return view('mediclaim/tpa_tracker',['page_data'=>$page_data,'type'=>$type]);
    }
    function store_tpa_tracker(Request $request)
    {
        if($post_data = $request->post())
        {
            $ipd_query = get_ipd_consultations_selected_row_by_ipid($post_data['ipid']);
            if($ipd_query==true)
            {
                $tpa_query = MediclaimTpaTracker::where(['ipid'=>$ipd_query->ip_id,'cancel_status'=>0,'cancellation_no'=>null])->first();
                if($tpa_query==false)
                {
                    $request->validate([
                        'ipid' => 'required|exists:ipd_consultations,ip_id',
                        'abha_id' => 'required|size:17',
                        'estimate_amt'  => 'required',
                        'estimate_date'  => 'required',
                        'estimate_time'  => 'required',
                        'status'  => 'required',
                    ]);
                    $db = new MediclaimTpaTracker;
                    $db->tracker_no = get_today_order_id('TRACKER', 'mediclaim_tpa_trackers');
                    $db->ipid = $post_data['ipid'];
                    $db->uhid = $post_data['uhid'];
                    $db->ipd_bill_no = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->appointment_number;
                    $db->company_id = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->company_id;
                    $db->department_id = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->department_id;
                    $db->ward_id = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->sub_ward_id;
                    $db->caseId = $post_data['caseId'];
                    $db->claimId = $post_data['claimId'];
                    $db->estimate_amount = $post_data['estimate_amt'];
                    $db->estimate_date = $post_data['estimate_date'];
                    $db->estimate_time = $post_data['estimate_time'];
                    $db->approved_amount = $post_data['approve_amt'];
                    $db->approved_date = $post_data['approve_date'];
                    $db->approved_time = $post_data['approve_time'];
                    $db->status = $post_data['status'];
                    $db->remarks = $post_data['remarks'];
                    $db->save = "save";
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->timestamps = time();
                    $db->save();
                    IPD_Consultation::where('ip_id',$post_data['ipid'])->update(['abha_id'=>$post_data['abha_id']]);
                    return redirect()->back()->with('success','Patient Tracker Saved Successfully.');
                }            
                else
                {
                    $service = MediclaimTpaTrackerServiceCart::where(['ipid'=>$request->ipid,'service_by'=>'ipd'])->sum('ipd_service_charge');
                    $pharmacy = MediclaimTpaTrackerPhamacyCart::where(['ipid'=>$request->ipid,'service_by'=>'ipd'])->sum('sale_item_amount');
                    if(($post_data['approve_amt'] > round($service+$pharmacy)) && ($request->submit =='final_submit'))
                    {
                        return redirect()->back()->with('error','Approve Amount is not More then Tpa Bill Amount.');
                    }
                    if(($service==0 && $pharmacy==0) && $request->submit=='final_submit')
                    {
                        return redirect()->back()->with('error','This Patient TPA Bill Not Transfered. Kindly Transfer Service or Pharmacy Items');
                    }
                    
                    $final_submit_qry = MediclaimTpaTracker::where(['ipid'=>$ipd_query->ip_id,'final_submit'=>'final_submit','cancel_status'=>0])->first();
                    if($final_submit_qry==false)
                    {
                        $request->validate([
                            'ipid' => 'required|exists:ipd_consultations,ip_id',
                            'abha_id' => 'required|size:17',
                            'estimate_date'  => 'required',
                            'estimate_time'  => 'required',
                            'approve_amt'  => 'required',
                            'approve_date'  => 'required',
                            'approve_time'  => 'required',
                            'status'  => 'required',
                        ]);
                        $final_submit = ($post_data['submit']=='final_submit') ? 'final_submit' : ''; 
                        $db['caseId'] = ($post_data['caseId']) ? implode(', ',$post_data['caseId']) : '';
                        $db['claimId'] = $post_data['claimId'];
                        $db['estimate_amount'] = $post_data['estimate_amt'];
                        $db['estimate_date'] = $post_data['estimate_date'];
                        $db['estimate_time'] = $post_data['estimate_time'];
                        $db['approved_amount'] = $post_data['approve_amt'];
                        $db['approved_date'] = $post_data['approve_date'];
                        $db['approved_time'] = $post_data['approve_time'];
                        $db['remarks'] = $post_data['remarks'];
                        $db['final_submit'] = $final_submit;
                        MediclaimTpaTracker::where(['ipid'=>$ipd_query->ip_id,'cancel_status'=>0])->update($db);
                        IPD_Consultation::where('ip_id',$post_data['ipid'])->update(['abha_id'=>$post_data['abha_id']]);
                        return redirect()->back()->with('success','Patient Tracker Update Successfully.');
                    }
                    else
                    {
                        return redirect()->back()->with('error','Patient Final Submited. You Can Not Update Record.');
                    }
                    
                }
            }
            else
            {
                return redirect()->back()->with('error','Invalid Patient.');
            }
        }
    }
    function check_tpa_patient(Request $request)
    {
        $data = $request->all();
        $tpa_query = MediclaimTpaTracker::where(['ipid'=>$data['ipid'],'cancel_status'=>0])->first();
        $uhid = $tpa_query->uhid;
        $ipid = $tpa_query->ipid;
        $ipdConsult = get_ipd_consultations_selected_row_by_ipid($ipid);
        if($tpa_query==true)
        {
            ########## get ipd service cart details  #########
            $i=1;
            $total_ipd_service_amount = 0;
            $ipd_service_groups = DB::table('ipd_service_carts')->where(['ipid'=>$tpa_query->ipid])->groupBy('service_head_id')->where('status','!=',6)->get();
            $ipd_packages = HospitalController::get_ipd_packages_by_uhid_ipid($tpa_query->ipid,$tpa_query->uhid);
            $ipd_ot_bookings = HospitalController::get_ipd_ot_charge_post_by_uhid_ipid($tpa_query->ipid,$tpa_query->uhid);
            $manualServices = IpdManualServiceCart::getManualServiceByipid($ipdConsult->id)->groupBy('service_head_id');
            $ipd_service_output = '
            <form method="get" id="store_ipd_service_in_tpa_tracker_cart" class="ipd_service_cart_list" action="'.url('/mediclaim/transaction/store-service-in-tpa-service').'">
                <table class="table table-striped table-hover full-width"
                id="example4" style="width:100%">
                <input type="hidden" name="ipid" value="'.$tpa_query->ipid.'">
                <input type="hidden" name="ipid" value="'.$tpa_query->ipid.'">
                <input type="hidden" name="tracker_no" value="'.$tpa_query->tracker_no.'">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap>#
                            <input type="checkbox" id="ipd_service_all">
                            </th>
                            <th nowrap> Date </th>
                            <th nowrap> Code	 </th>
                            <th nowrap> Service Name 1 </th>
                            <th nowrap> Net Charge </th>
                        </tr>
                    </thead>
                    <tbody id="cart_tbody">
            ';
            $hospitalServiceFlag = 1;
            foreach($ipd_packages['packages'] as $package)
            {
                $mediclaim_service_cart = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipd_service_cart_id'=>$package->id,'service_type'=>'package'])->first();
                if($mediclaim_service_cart==false)
                {
                    $hospitalServiceFlag = 0;
                    $total_ipd_service_amount += $package->package_price;
                    $ipd_service_output .= '
                        <tr class="odd gradeX">
                            <td nowrap>'.$j++.'&nbsp;
                            <input type="checkbox" name="ipd_service_cart_id[]" value="PACKAGE'.$package->id.'" class="ipd_service_id">
                            </td>
                            <td nowrap>'.$package->created_at.'</td>
                            <td nowrap>'.$package->billing_head_master_name.'</td>
                            <td nowrap>'.$package->mediclaim_surgical_package_name.'</td>
                            <td nowrap align="right">'.number_format($package->package_price).'.00</td>
                        </tr>
                    ';
                }
            } 
            foreach($ipd_service_groups as $service_group)
            {
                $ipd_services = DB::table('ipd_service_carts')->where(['ipid'=>$tpa_query->ipid,'service_head_id'=>$service_group->service_head_id])->where('status','!=',6)->get();
                $ipd_service_output .= '
                
                <tr class="odd gradeX">
                    <td><strong>'.$i++.'</strong></td>
                    <td colspan="3">'.get_service_head($service_group->service_head_id)->name.'</td>
                </tr>
                ';
                $j=1;
                foreach($ipd_services as $service)
                {
                    $mediclaim_service_cart = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipd_service_cart_id'=>$service->id,'service_type'=>'service'])->first();
                    if($mediclaim_service_cart==false)
                    {
                        $total_ipd_service_amount += $service->ipd_service_charge;
                        $serviceFlagStatus = ($hospitalServiceFlag==0) ? 'disabled' : '';
                        $ipd_service_output .= '
                            <tr class="odd gradeX">
                                <td nowrap>'.$j++.'&nbsp;
                                <input type="checkbox" name="ipd_service_cart_id[]" value="SERVICE'.$service->id.'" '.$serviceFlagStatus.' class="ipd_service_id">
                                </td>
                                <td nowrap>'.$service->created_at.'</td>
                                <td nowrap>'.$service->service_master_id.'</td>
                                <td nowrap>'.get_service_master_code($service->service_master_id)->service_name.'</td>
                                <td nowrap align="right">'.number_format($service->ipd_service_charge).'.00</td>
                            </tr>
                        ';
                    }
                    
                }   
            }
            $ipd_service_output .= '
                <tr class="odd gradeX">
                    <td><strong>'.$i++.'</strong></td>
                    <td colspan="3">Surgical Charge</td>
                </tr>
                ';
            foreach($ipd_ot_bookings['data'] as $otData)
            {
                $mediclaim_service_cart = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipd_service_cart_id'=>$otData->id,'service_type'=>'ot'])->first();
                if($mediclaim_service_cart==false)
                {
                    $hospitalServiceFlag = 0;
                    $total_ipd_service_amount += $otData->soc_service_charge;
                    $ipd_service_output .= '
                        <tr class="odd gradeX">
                            <td nowrap>'.$j++.'&nbsp;
                            <input type="checkbox" name="ipd_service_cart_id[]" value="OT'.$otData->id.'" class="ipd_service_id">
                            </td>
                            <td nowrap>'.$otData->created_at.'</td>
                            <td nowrap>'.$otData->service_master_code.'</td>
                            <td nowrap>'.$otData->service_master_name.'</td>
                            <td nowrap align="right">'.number_format($otData->total_ot_charge_amt).'.00</td>
                        </tr>
                    ';
                }
            } 
            if(count($manualServices)>0)
            {
                $ipd_service_output .= '
                    <tr class="odd gradeX">
                        <td><strong>'.$i++.'</strong></td>
                        <td colspan="3">Manual Service</td>
                    </tr>
                    ';
                foreach($manualServices as $serviceHead => $carts)
                {
                   $ipd_service_output .= '
                    <tr class="odd gradeX">
                        <td><strong>'.$i++.'</strong></td>
                        <td colspan="3">'.get_service_head($serviceHead)->name.'</td>
                    </tr>
                    ';
                    $j=1;
                    foreach($carts as $cart)
                    {
                        $mediclaim_service_cart = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipd_service_cart_id'=>$cart->id,'service_type'=>'manualService'])->first();
                        if($mediclaim_service_cart==false)
                        {
                            $manualServiceNetCharge = $cart->service_charge*$cart->quantity;
                            $total_ipd_service_amount += $manualServiceNetCharge;
                            // $serviceFlagStatus = ($hospitalServiceFlag==0) ? 'disabled' : '';
                            $ipd_service_output .= '
                                <tr class="odd gradeX">
                                    <td nowrap>'.$j++.'&nbsp;
                                    <input type="checkbox" name="ipd_service_cart_id[]" value="MANUALSERVICE'.$cart->id.'" class="ipd_service_id">
                                    </td>
                                    <td nowrap>'.$cart->created_at.'</td>
                                    <td nowrap>'.$cart->service_name.'</td>
                                    <td nowrap>'.$cart->service_code.'</td>
                                    <td nowrap align="right">'.number_format($manualServiceNetCharge).'.00</td>
                                </tr>
                            ';
                        }
                        
                    }  
                }
            
            }
            
            $ipd_service_output .='
                    </tbody>
                </table>
                <br><br><br>
                <div class="form-group row">
                    <div class="col-lg-12 col-md-12">
                        <strong style="float:right;">Hospital Total: '.number_format($total_ipd_service_amount,2).'</strong><br>
                        
                        <button type="submit"  class="btn btn-info m-r-20">TPA Transfer</button>
                    </div>
                </div>
            </form>
            ';
            ########## get tpa ipd patient service cart details  ##########
            $tpa_service_groups = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipid'=>$tpa_query->ipid])->groupBy('service_head_id')->get();
            $tpa_service_output = '
            <form method="get" id="delete_ipd_service_in_tpa_tracker_cart" class="tpa_service_cart_list" action="'.url('/mediclaim/transaction/delete-service-in-tpa-service').'">
                <table class="table table-striped table-hover full-width"
                id="tpa_service_cart_table" style="width:100%">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap>#
                            <input type="checkbox" id="ipd_service_all">
                            </th>
                            <th nowrap> Date </th>
                            <th nowrap> Code	 </th>
                            <th nowrap> Service Name </th>
                            <th nowrap> Net Charge </th>
                        </tr>
                    </thead>
                    <tbody id="cart_tbody">
            ';
            $ti=1;
            foreach($tpa_service_groups as $tpa_service_group)
            {
                $tpa_services = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipid'=>$tpa_query->ipid,'service_head_id'=>$tpa_service_group->service_head_id])->get();
                $tpa_service_output .= '
                
                <tr class="odd gradeX">
                    <td><strong>'.$ti++.'</strong></td>
                    <td colspan="3">'.get_service_head($tpa_service_group->service_head_id)->name.'</td>
                </tr>
                ';
                $tj=1;
                foreach($tpa_services as $tpa_service)
                {
                    
                    $total_tpa_service_amount += $tpa_service->ipd_service_charge;
                    $tpa_service_output .= '
                        <tr class="odd gradeX">
                            <td nowrap>'.$tj++.'&nbsp;
                            ';
                            if (
                                $tpa_service->service_by === 'ipd' &&
                                in_array($tpa_service->service_type, ['service', 'package', 'ot', 'manualService'])
                            ) {

                    $tpa_service_output .= '
                            <input type="checkbox" name="ipd_tpa_tracker_cart_id[]" value="'.$tpa_service->id.'" class="ipd_service_id">';
                            }
                    $tpa_service_output .= '
                            </td>
                            <td nowrap>'.$tpa_service->created_at.'</td>
                            <td nowrap>'.$tpa_service->service_master_id.'</td>
                            <td nowrap>'.get_service_master_code($tpa_service->service_master_id)->service_name.'</td>
                            <td nowrap>'.$tpa_service->ipd_service_charge.'</td>
                        </tr>
                    ';
                    
                    
                }   
            }
            $tpa_service_output .='
                    </tbody>
                </table>
                <br><br><br>
                <div class="form-group row">
                    <div class="col-lg-6 col-md-6">
                        <strong>TPA Total: '.number_format($total_tpa_service_amount,2).'</strong><br>
                        <button type="submit"  class="btn btn-info m-r-20">Hospital Transfer</button>
                        <a href="'.url('mediclaim/transaction/mediclaim-discharge-bill-print/'.str_replace('/','_',$uhid).'/'.str_replace('/','_',$ipid)).'" target="blank" class="btn btn-info m-r-20">Print Bill</a>
                        

                   </div>
                </div>
            </form>
            ';
            ########## get ipd patient pharmacy Medicine details  ##########
            $issue=1; $total_pharmacy_amount = 0;
            $issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$tpa_query->ipid])->where('status','=',1)->get();
            $ipd_medicine_output = '
                <form method="get" id="store_ipd_pharmacy_in_tpa_tracker_cart" class="tpa_pharmacy_cart_list" action="'.url('/mediclaim/transaction/store-ipd-pharmacy-in-tpa-tracker-cart').'">
                <table class="table table-striped table-hover full-width"
                id="example4" style="width:100%">
                    <thead>
                        <tr class="theade_tr_style">
                            <th>#
                            <input type="checkbox" id="ipd_medicine_all">
                            </th>
                            <th> Date </th>
                            <th> Item Name	 </th>
                            <th> Tax Amt </th>
                            <th> Net Charge </th>
                        </tr>
                    </thead>
                    <tbody id="cart_tbody">
            ';
            foreach($issue_to_patient_carts as $issue_to_patient_cart)
            {
                $mediclaim_pharmacy_cart = DB::table('mediclaim_tpa_tracker_phamacy_carts')->where(['ph_intra_store_issue_to_patient_cart_id'=>$issue_to_patient_cart->id])->first();
                if($mediclaim_pharmacy_cart==false)
                {
                    $total_pharmacy_amount += $issue_to_patient_cart->sale_item_amount + $issue_to_patient_cart->sale_tax_amt;
                $ipd_medicine_output .= '
                    <tr class="odd gradeX">
                        <td nowrap>'.$issue++.'&nbsp;
                        <input type="checkbox" name="issue_to_patient_cart_id[]" value="'.$issue_to_patient_cart->id.'" class="issue_to_patient_cart_id">
                        </td>
                        <td nowrap>'.$issue_to_patient_cart->created_at.'</td>
                        <td nowrap>'.$issue_to_patient_cart->item_name.'</td>
                        <td nowrap>'.$issue_to_patient_cart->sale_tax_amt.'</td>
                        <td nowrap>'.($issue_to_patient_cart->sale_item_amount + $issue_to_patient_cart->sale_tax_amt).'</td>
                    </tr>
            ';
                }
            }
            $ipd_medicine_output .='
                    </tbody>
                </table>
                <br><br><br>
                <div class="form-group row">
                    <div class="col-lg-6 col-md-6">
                        <strong>Pharmacy Total: '.number_format($total_pharmacy_amount,2).'</strong><br>
                        <button type="submit"  class="btn btn-info m-r-20">TPA Transfer</button>
                    </div>
                </div>
                </form>
            ';
            ########## get tpa ipd patient pharmacy cart details  ##########
            $tpa_pharmacy_groups = DB::table('mediclaim_tpa_tracker_phamacy_carts')->where(['ipid'=>$tpa_query->ipid])->get();
            $tpa_pharmacy_output = '
            <form method="get" id="delete_ipd_pharmacy_in_tpa_tracker_cart" class="tpa_service_cart_list" action="'.url('/mediclaim/transaction/delete-ipd-pharmacy-in-tpa-tracker-cart').'">
                <table class="table table-striped table-hover full-width"
                id="example4" style="width:100%">
                    <thead>
                        <tr class="theade_tr_style">
                            <th>#
                            <input type="checkbox" id="tpa_pharmacy_all">
                            </th>
                            <th> Date </th>
                            <th> Item Name	 </th>
                            <th> Tax Amt </th>
                            <th> Net Charge </th>
                        </tr>
                    </thead>
                    <tbody id="cart_tbody">
            ';
            $tph=1;
            foreach($tpa_pharmacy_groups as $tpa_pharmacy_group)
            {
                $total_tpa_pharmacy_amount += $tpa_pharmacy_group->sale_item_amount + $tpa_pharmacy_group->sale_tax_amt;
            $tpa_pharmacy_output .= '
                <tr class="odd gradeX">
                    <td nowrap>'.$tph++.'&nbsp;
                    <input type="checkbox" name="tpa_pharmacy_cart_id[]" value="'.$tpa_pharmacy_group->id.'" class="tpa_pharmacy_cart_id">
                    </td>
                    <td nowrap>'.$tpa_pharmacy_group->created_at.'</td>
                    <td nowrap>'.$tpa_pharmacy_group->item_name.'</td>
                    <td nowrap>'.$tpa_pharmacy_group->sale_tax_amt.'</td>
                    <td nowrap>'.($tpa_pharmacy_group->sale_item_amount + $tpa_pharmacy_group->sale_tax_amt).'</td>
                </tr>
            ';
                
            }
            $tpa_pharmacy_output .='
                    </tbody>
                </table>
                <br><br><br>
                <div class="form-group row">
                    <div class="col-lg-6 col-md-6">
                        <strong>TPA Total: '.number_format($total_tpa_pharmacy_amount,2).'</strong><br>
                        <button type="submit"  class="btn btn-info m-r-20">Pharmacy Transfer</button>
                        <a href="'.url('mediclaim/transaction/mediclaim-pharmacy-bill-print/'.str_replace('/','_',$uhid).'/'.str_replace('/','_',$ipid)).'" target="blank" class="btn btn-info m-r-20">Print Bill </a>
                    </div>
                </div>
            </form>
            ';
            // print_r($ipd_medicine_output); die();
            @$response = [
                'status'=>200,
                'msg'=>'<span style="color:blue;">TPA Patient Matched.</span>',
                'data'=>$tpa_query,
                'ipd_service_output'=>$ipd_service_output,
                'tpa_service_output' => $tpa_service_output,
                'ipd_medicine_output'=>$ipd_medicine_output,
                'tpa_pharmacy_output'=>$tpa_pharmacy_output,
                
            ];
        }
        else
        {
            @$response = [
                'status'=>201,
                'msg'=>'<span style="color:red;">TPA Patient Not Matched.</span>',
                'data'=>'',
            ];
        }
        return json_encode($response);
    }
    function store_service_in_tpa_service(Request $request)
    {
        $data = $request->all();
        
        if(count($data['ipd_service_cart_id'])>0)
        {
            
            for($i = 0; $i < count($data['ipd_service_cart_id']); $i++)
            {
                if(substr($data['ipd_service_cart_id'][$i], 0, 13)=='MANUALSERVICE')
                {
                    $manual_service_id = str_replace('MANUALSERVICE','',$data['ipd_service_cart_id'][$i]);
                    $manual_service_cart = IpdManualServiceCart::getActiveRowById($manual_service_id);
                    
                    $ipdConsult = IPD_Consultation::getipdConsultRowByid($manual_service_cart->ipd_consult_id);
                    $mediclaim_cart = MediclaimTpaTrackerServiceCart::where(['ipd_service_cart_id'=>$manual_service_id,'service_type'=>'MANUALSERVICE'])->first();
                    if($manual_service_cart==true && $mediclaim_cart==false)
                    {
                        $dbIns = new MediclaimTpaTrackerServiceCart;
                        $dbIns->tracker_no = $data['tracker_no'];
                        $dbIns->ipid = $ipdConsult->ip_id;
                        $dbIns->uhid = $ipdConsult->member_code;
                        $dbIns->ipd_service_cart_id = $manual_service_id;
                        $dbIns->service_type = 'manualService';
                        $dbIns->company_id = $ipdConsult->company_id;
                        $dbIns->billing_head_id = $manual_service_cart->billing_head_id;
                        $dbIns->service_head_id = $manual_service_cart->service_head_id;
                        $dbIns->service_master_id = $manual_service_cart->service_code;
                        $dbIns->service_name = $manual_service_cart->service_name;
                        $dbIns->ward_master_id = $ipdConsult->sub_ward_id;
                        $dbIns->service_charge = $manual_service_cart->service_charge;
                        $dbIns->ipd_service_charge = $manual_service_cart->service_charge*$manual_service_cart->quantity;
                        $dbIns->status = 1;
                        $dbIns->created_by_id = Auth()->User()->id;
                        $dbIns->created_by_name = Auth()->User()->name;
                        $dbIns->center_code = Auth()->User()->center_code;
                        $dbIns->time_stamp = time();
                        $dbIns->save();
                        @$response = [
                            'status'=>200,
                            'msg'=>'TPA Service Added Successfully',
                        ];
                    }
                    else
                    {
                        @$response = [
                            'status'=>201,
                            'msg'=>'Invalid Data',
                        ];
                    }
                }
                if(substr($data['ipd_service_cart_id'][$i], 0, 7)=='SERVICE')
                {
                    $service_id = str_replace('SERVICE','',$data['ipd_service_cart_id'][$i]);
                    $service_cart = DB::table('ipd_service_carts')->where(['id'=>$service_id])->first();
                    
                    $mediclaim_cart = MediclaimTpaTrackerServiceCart::where(['ipd_service_cart_id'=>$service_id,'service_type'=>'service'])->first();
                    if($service_cart==true && $mediclaim_cart==false)
                    {
                        $dbIns = new MediclaimTpaTrackerServiceCart;
                        $dbIns->tracker_no = $data['tracker_no'];
                        $dbIns->ipid = $service_cart->ipid;
                        $dbIns->uhid = $service_cart->uhid;
                        $dbIns->ipd_service_cart_id = $service_id;
                        $dbIns->company_id = $service_cart->company_id;
                        $dbIns->billing_head_id = $service_cart->billing_head_id;
                        $dbIns->service_head_id = $service_cart->service_head_id;
                        $dbIns->service_master_id = $service_cart->service_master_id;
                        $dbIns->ward_master_id = $service_cart->ward_master_id;
                        $dbIns->service_charge = $service_cart->service_charge;
                        $dbIns->ipd_service_charge = $service_cart->ipd_service_charge;
                        $dbIns->status = 1;
                        $dbIns->created_by_id = Auth()->User()->id;
                        $dbIns->created_by_name = Auth()->User()->name;
                        $dbIns->center_code = Auth()->User()->center_code;
                        $dbIns->time_stamp = time();
                        $dbIns->save();
                        @$response = [
                            'status'=>200,
                            'msg'=>'TPA Service Added Successfully',
                        ];
                    }
                    else
                    {
                        @$response = [
                            'status'=>201,
                            'msg'=>'Invalid Data',
                        ];
                    }
                }
                if(substr($data['ipd_service_cart_id'][$i], 0, 7)=='PACKAGE')
                {
                    $package_id = str_replace('PACKAGE','',$data['ipd_service_cart_id'][$i]);
                    $package_cart = DB::table('ipd_tpa_pacakage_carts')->where(['id'=>$package_id])->first();
                    
                    $mediclaim_cart = MediclaimTpaTrackerServiceCart::where(['ipd_service_cart_id'=>$package_id,'service_type'=>'package'])->first();
                    if($package_cart==true && $mediclaim_cart==false)
                    {
                        $dbIns = new MediclaimTpaTrackerServiceCart;
                        $dbIns->tracker_no = $data['tracker_no'];
                        $dbIns->ipid = $package_cart->ipid;
                        $dbIns->uhid = $package_cart->uhid;
                        $dbIns->ipd_service_cart_id = $package_id;
                        $dbIns->service_type = 'package';
                        $dbIns->company_id = get_ipd_consultations_selected_row_by_ipid($package_cart->ipid)->company_id;
                        $dbIns->billing_head_id = $package_cart->billing_head_master_id;
                        $dbIns->service_head_id = '';
                        $dbIns->service_master_id = $package_cart->mediclaim_surgical_package_name;
                        $dbIns->ward_master_id = '';
                        $dbIns->service_charge = $package_cart->package_price;
                        $dbIns->ipd_service_charge = $package_cart->package_price;
                        $dbIns->status = 1;
                        $dbIns->created_by_id = Auth()->User()->id;
                        $dbIns->created_by_name = Auth()->User()->name;
                        $dbIns->center_code = Auth()->User()->center_code;
                        $dbIns->time_stamp = time();
                        $dbIns->save();
                        @$response = [
                            'status'=>200,
                            'msg'=>'TPA Package Added Successfully',
                        ];
                    }
                    else
                    {
                        @$response = [
                            'status'=>201,
                            'msg'=>'Invalid Data',
                        ];
                    }
                }
                if(substr($data['ipd_service_cart_id'][$i], 0, 2)=='OT')
                {
                    $ot_charge_post_id = str_replace('OT','',$data['ipd_service_cart_id'][$i]);
                    $ot_charge_row = DB::table('ot_charge_posts')->where(['id'=>$ot_charge_post_id])->first();
                   
                    $mediclaim_cart = MediclaimTpaTrackerServiceCart::where(['ipd_service_cart_id'=>$ot_charge_post_id,'service_type'=>'ot'])->first();
                    if($ot_charge_row==true && $mediclaim_cart==false)
                    {
                        $dbIns = new MediclaimTpaTrackerServiceCart;
                        $dbIns->tracker_no = $data['tracker_no'];
                        $dbIns->ipid = $ot_charge_row->ipid_opid;
                        $dbIns->uhid = $ot_charge_row->uhid;
                        $dbIns->ipd_service_cart_id = $ot_charge_post_id;
                        $dbIns->service_type = 'ot';
                        $dbIns->company_id = get_ipd_consultations_selected_row_by_ipid($ot_charge_row->ipid_opid)->company_id;
                        $dbIns->billing_head_id = '';
                        $dbIns->service_head_id = $ot_charge_row->service_head_id;
                        $dbIns->service_master_id = $ot_charge_row->service_master_code;
                        $dbIns->ward_master_id = $ot_charge_row->ward_id;
                        $dbIns->service_charge = $ot_charge_row->total_ot_charge_amt;
                        $dbIns->ipd_service_charge = $ot_charge_row->total_ot_charge_amt;
                        $dbIns->status = 1;
                        $dbIns->created_by_id = Auth()->User()->id;
                        $dbIns->created_by_name = Auth()->User()->name;
                        $dbIns->center_code = Auth()->User()->center_code;
                        $dbIns->time_stamp = time();
                        $dbIns->save();
                        @$response = [
                            'status'=>200,
                            'msg'=>'OT Surgical Package Added Successfully',
                        ];
                    }
                    else
                    {
                        @$response = [
                            'status'=>201,
                            'msg'=>'Invalid Data',
                        ];
                    }
                }
            }
        }
        else
        {
            @$response = [
                'status'=>202,
                'msg'=>'Item Not Selected Yet',
            ];
        }
        return json_encode($response);        
    }
    function delete_ipd_service_in_tpa_tracker_cart(Request $request)
    {
        $data = $request->all();
        if(count($data['ipd_tpa_tracker_cart_id'])>0)
        {
            for($i = 0; $i < count($data['ipd_tpa_tracker_cart_id']); $i++)
            {
                $mediclaim_cart = MediclaimTpaTrackerServiceCart::where(['id'=>$data['ipd_tpa_tracker_cart_id'][$i]])->delete();
                @$response = [
                    'status'=>200,
                    'msg'=>'TPA Item Removed Successfully',
                ];
            }
        }
        else
        {
            @$response = [
                'status'=>202,
                'msg'=>'Item Not Selected Yet',
            ];
        }
        return json_encode($response);        
    }
    function store_ipd_pharmacy_in_tpa_tracker_cart(Request $request)
    {
        $data = $request->all();
        if(count($data['issue_to_patient_cart_id'])>0)
        {
           
            for($i = 0; $i < count($data['issue_to_patient_cart_id']); $i++)
            {
                $issue_to_patient_cart = DB::table('ph_intra_store_issue_to_patient_carts')->where(['id'=>$data['issue_to_patient_cart_id'][$i]])->where('status','=',1)->first();
                
                $mediclaim_cart = MediclaimTpaTrackerPhamacyCart::where(['ph_intra_store_issue_to_patient_cart_id'=>$data['issue_to_patient_cart_id'][$i]])->first();
                if($issue_to_patient_cart==true && $mediclaim_cart==false)
                {
                    $dbIns = new MediclaimTpaTrackerPhamacyCart;
                    $dbIns->tracker_no = $data['tracker_no'];
                    $dbIns->ipid = $issue_to_patient_cart->ip_id;
                    $dbIns->uhid = $issue_to_patient_cart->uh_id;
                    $dbIns->ph_intra_store_issue_to_patient_cart_id = $issue_to_patient_cart->id;
                    $dbIns->item_id = $issue_to_patient_cart->item_id;
                    $dbIns->item_name = $issue_to_patient_cart->item_name;
                    $dbIns->item_unit = $issue_to_patient_cart->item_unit;
                    $dbIns->batch_no = $issue_to_patient_cart->batch_no;
                    $dbIns->exp_date = $issue_to_patient_cart->exp_date;
                    $dbIns->loose_quantity = $issue_to_patient_cart->loose_quantity;
                    $dbIns->item_mrp = $issue_to_patient_cart->item_mrp;
                    $dbIns->sale_tax_amt = $issue_to_patient_cart->sale_tax_amt;
                    $dbIns->sale_item_amount = $issue_to_patient_cart->sale_item_amount;
                    $dbIns->status = 1;
                    $dbIns->created_by_id = Auth()->User()->id;
                    $dbIns->created_by_name = Auth()->User()->name;
                    $dbIns->center_code = Auth()->User()->center_code;
                    $dbIns->time_stamp = time();
                    $dbIns->save();
                    @$response = [
                        'status'=>200,
                        'msg'=>'TPA Pharmacy Item Added Successfully',
                    ];
                }
                else
                {
                    @$response = [
                        'status'=>201,
                        'msg'=>'Invalid Data',
                    ];
                }
            }
        }
        else
        {
            @$response = [
                'status'=>202,
                'msg'=>'Item Not Selected Yet',
            ];
        }
        return json_encode($response);        
    }
    function delete_ipd_pharmacy_in_tpa_tracker_cart(Request $request)
    {
        $data = $request->all();
        if(count($data['tpa_pharmacy_cart_id'])>0)
        {
            for($i = 0; $i < count($data['tpa_pharmacy_cart_id']); $i++)
            {
                $mediclaim_cart = MediclaimTpaTrackerPhamacyCart::where(['id'=>$data['tpa_pharmacy_cart_id'][$i]])->delete();
                @$response = [
                    'status'=>200,
                    'msg'=>'TPA Pharmacy Item Removed Successfully',
                ];
            }
        }
        else
        {
            @$response = [
                'status'=>202,
                'msg'=>'Item Not Selected Yet',
            ];
        }
        return json_encode($response);        
    }
    function mediclaim_discharge_bill_print(Request $request,$uhid, $ipid)
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['service'] = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipid'=>$ipid])->whereIn('service_type', ['service', 'manualService'])->groupBy('billing_head_id')->get();
        return view('mediclaim/mediclaim_discharge_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
    }
    function mediclaim_pharmacy_bill_print(Request $request,$uhid, $ipid)
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['medicine'] = DB::table('mediclaim_tpa_tracker_phamacy_carts')->where(['ipid'=>$ipid])->get();
        return view('mediclaim/mediclaim_pharmacy_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
    }
    function mediclaim_check_list(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = MediclaimTpaTracker::get();
        return view('mediclaim/mediclaim_check_list',['page_data'=>$page_data]);
    }
    function store_mediclaim_check_list(Request $request)
    {
        dd($post_data = $request->post());
    }
    function tpa_bill(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = MediclaimTpaTracker::get();
        return view('mediclaim/tpa_bill',['page_data'=>$page_data]);
    }
    function store_tpa_billing(Request $request)
    {
        dd($post_data = $request->post());
    }
    function add_tpa_bill(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'ipid'  => 'required',
                // 'ipd_uhid'  => 'required',
            ]);
            $tracker = get_tpa_tracker_by_ipid($post_data['ipid']);
            $page_data['ipd_patient'] = HospitalController::get_ipd_consultation_row($post_data['ipid']);
            return view('mediclaim/add_tpa_bill',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function store_mediclaim_service_in_tracker_cart(Request $request)
    {
        if($post_data = $request->post())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $tracker = get_tpa_tracker_by_ipid($post_data['ipd_cart_ipid']);
                
                $ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id');
                $carts = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_mediclaim_service_session_id])->get();
                foreach($carts as $carts)
                {
                    $dbIns = new MediclaimTpaTrackerServiceCart;
                    $dbIns->tracker_no = $tracker->tracker_no;
                    $dbIns->ipid = $post_data['ipd_cart_ipid'];
                    $dbIns->uhid = $post_data['ipd_cart_uhid'];
                    $dbIns->service_type = 'service';
                    $dbIns->service_by = 'mediclaim';
                    $dbIns->ipd_service_cart_id = '';
                    $dbIns->company_id = $post_data['ipd_company_id'];
                    $dbIns->billing_head_id = $carts->billing_head_id;
                    $dbIns->service_head_id = $carts->service_head_id;
                    $dbIns->service_master_id = get_service_master($carts->service_master_id)->sm_code;
                    $dbIns->ward_master_id = $carts->ward_master_id;
                    $dbIns->service_charge = $carts->service_charge;
                    $dbIns->ipd_service_charge = $carts->ipd_service_charge;
                    $dbIns->status = 1;
                    $dbIns->created_by_id = Auth()->User()->id;
                    $dbIns->created_by_name = Auth()->User()->name;
                    $dbIns->center_code = Auth()->User()->center_code;
                    $dbIns->time_stamp = time();
                    $dbIns->save();
                } 
                $carts = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_mediclaim_service_session_id])->delete();
                $request->session()->forget('ipd_mediclaim_service_session_id');
                return $response = [
                    'status' => 200,
                    'msg'=> 'IPD Service added successfully',
                ];
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with(['success'=>$transaction_qry['msg']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>"Data Not Inserted Plz Try Again Latter."]);
            }
        }
    }
    function store_mediclaim_pharmacy_in_tracker_cart(Request $request)
    {
        $data = $request->all(); $response=[];
        $transaction_qry = DB::transaction(function () use ($request, $data,$response) {
            $sale_mediclaim_session_cart = $request->session()->get('sale_mediclaim_session_cart');
            $carts = DB::table('ph_sales_session_carts')->where(['session_id'=>$sale_mediclaim_session_cart,'status'=>0])->get();
            $tracker = get_tpa_tracker_by_ipid($data['ipd_cart_ipid']);
            if($sale_mediclaim_session_cart==true && count($carts)>0)    
            {
                foreach($carts as $cart)
                {
                    $dbIns = new MediclaimTpaTrackerPhamacyCart;
                    $dbIns->tracker_no = $tracker->tracker_no;
                    $dbIns->ipid = $data['ipd_cart_ipid'];
                    $dbIns->uhid = $data['ipd_cart_ipid'];
                    $dbIns->ph_intra_store_issue_to_patient_cart_id = '';
                    $dbIns->service_by = 'mediclaim';
                    $dbIns->item_id = $cart->item_id;
                    $dbIns->item_name = $cart->item_name;
                    $dbIns->item_unit = $cart->item_unit;
                    $dbIns->batch_no = $cart->batch_no;
                    $dbIns->exp_date = $cart->exp_date;
                    $dbIns->loose_quantity = $cart->loose_quantity;
                    $dbIns->item_mrp = $cart->item_mrp;
                    $dbIns->sale_tax_amt = $cart->sale_tax_amt;
                    $dbIns->sale_item_amount = $cart->sale_item_amount;
                    $dbIns->status = 1;
                    $dbIns->created_by_id = Auth()->User()->id;
                    $dbIns->created_by_name = Auth()->User()->name;
                    $dbIns->center_code = Auth()->User()->center_code;
                    $dbIns->time_stamp = time();
                    $dbIns->save();
                    @$response = [
                        'status'=>200,
                        'msg'=>'TPA Pharmacy Item Added Successfully',
                    ];
                }
                $carts = DB::table('ph_sales_session_carts')->where(['session_id'=>$sale_mediclaim_session_cart])->delete();
                $request->session()->forget('sale_mediclaim_session_cart');
                return $response = [
                    'status'=>200,
                    'msg'=>'Item Inserted Successfully',
                ];
            }
            else
            {
                return $response = [
                    'status'=>202,
                    'msg'=>'Item Not Selected Yet',
                ];
            }
        });
        if($transaction_qry['status']==200)
        {
            return redirect()->back()->with(['success'=>$transaction_qry['msg']]);
        }
        else
        {
            return redirect()->back()->with(['error'=>"Data Not Inserted Plz Try Again Latter."]);
        } 
        return json_encode($response);        
    }
    function file_submission(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['tpaTrackers'] = MediclaimTpaTracker::select('id','tracker_no','ipid','uhid','estimate_amount','approved_amount','created_by_name','created_at')->where('final_submit',null)->get();
        $page_data['results'] = MediclaimTpaTracker::where(['cancel_status'=>0,'final_submit'=>'final_submit'])->orderBy('id','DESC')->get();
        return view('mediclaim/file_submission',['page_data'=>$page_data]);
    }
    function search_tpa_tracker(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {   
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['submission_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['submission_date']));
            $page_data['files'] = [];//MediclaimFileSubmission::get();
            $page_data['tpaTrackers'] = MediclaimTpaTracker::select('id','tracker_no','ipid','uhid','estimate_amount','approved_amount','created_by_name','created_at')->where('final_submit',null)->get();
            $query = MediclaimTpaTracker::query();
            $results = [];
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['tracker_no'] != '')
            {
                $query->where(['tracker_no'=>$post_data['tracker_no']]);
                $page_data['results'] = $query->orderBy('id','DESC')->get();
                return view('mediclaim/file_submission',['page_data'=>$page_data,'post_data'=>$post_data]);
            }
            
            $page_data['results'] = $query->whereBetween('updated_at',[$from_date,$to_date])->where(['cancel_status'=>0])->orderBy('id','DESC')->get();
            return view('mediclaim/file_submission',['page_data'=>$page_data,'post_data'=>$post_data,'results'=>$results]);
        }
    }
    function store_file_submission(Request $request)
    {
        if($post_data = $request->post())
        {
            if($post_data['tpa_traker_id']==true)
            {
                $file_number = get_today_order_id('CCC', 'mediclaim_file_submissions');
                $file_code = get_today_order_id('CODE', 'mediclaim_file_submissions');
                $dbIns = new MediclaimFileSubmission;
                $dbIns->submission_code = $file_code;
                $dbIns->submission_number = $file_number;
                $dbIns->created_by_id = Auth()->User()->id;
                $dbIns->created_by_name = Auth()->User()->name;
                $dbIns->center_code = Auth()->User()->center_code;
                $dbIns->time_stamp = time();
                $dbIns->status = 1;
                $dbIns->save();
                for($i=0; $i<count($post_data['tpa_traker_id']); $i++)
                {
                    $tracker_id = $post_data['tpa_traker_id'][$i];
                    $check_qry = MediclaimFileSubmissionCart::where(['tracker_id'=>$tracker_id])->first();
                    if($check_qry==false)
                    {
                        $tracker = MediclaimTpaTracker::where(['id'=>$tracker_id])->first();
                        $dbInsI = new MediclaimFileSubmissionCart;
                        $dbInsI->cart_order_no = mt_rand(000,999).time();
                        $dbInsI->mediclaim_file_submission_id = $dbIns->id;
                        $dbInsI->tracker_id = $tracker_id;
                        $dbInsI->ipid = $tracker->ipid;
                        $dbInsI->uhid = $tracker->uhid;
                        $dbInsI->company_id = $tracker->company_id;
                        $dbInsI->department_id = $tracker->department_id;
                        $dbInsI->ward_id = $tracker->ward_id;
                        $dbInsI->status = 1;
                        $dbInsI->created_by_id = Auth()->User()->id;
                        $dbInsI->created_by_name = Auth()->User()->name;
                        $dbInsI->center_code = Auth()->User()->center_code;
                        $dbInsI->time_stamp = time();
                        $dbInsI->save();
                    }
                }
                return redirect('mediclaim/transaction/file-submission')->with('success','Patient File Submitted Successfully.');
            }
            else
            {
                return redirect('mediclaim/transaction/file-submission')->with('error','Patient Not Selected');
            }
        }
    }
    function payment_receive(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = MediclaimTpaTracker::get();
        return view('mediclaim/payment_receive',['page_data'=>$page_data]);
    }
    function check_patient_for_payment(Request $request)
    {
        $post_data = $request->all();
        $page_data = get_current_page_data();
        if($post_data['tpa_type']=='payment_bifurcation')
        {
            $return_data = DB::table('mediclaim_payment_receives')
                            // select mediclaim_payment_receives columns
                            ->select('*',
                            // select mediclaim_tpa_trackers columns
                            )
                            ->join('mediclaim_tpa_trackers','mediclaim_payment_receives.tracker_id','=','mediclaim_tpa_trackers.id')
                           ->where(['mediclaim_payment_receives.ipid'=>$post_data['ipid'],'mediclaim_payment_receives.status'=>1,'mediclaim_tpa_trackers.cancel_status'=>0])->first();
            $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($return_data->ipid,$return_data->uhid);
        }
        else
        {
            $return_data = DB::table('mediclaim_file_submission_carts')
                            ->select('*','mediclaim_tpa_trackers.id as tracker_id','mediclaim_tpa_trackers.ipid as tracker_ipid')
                            ->join('mediclaim_tpa_trackers','mediclaim_file_submission_carts.tracker_id','=','mediclaim_tpa_trackers.id')
                            ->where(['mediclaim_file_submission_carts.ipid'=>$post_data['ipid'],'mediclaim_tpa_trackers.cancel_status'=>0])
                            ->first();
        }
        if($return_data==true)
        {
            @$response = [
                'status'=>200,
                'msg'=>'<span style="color:blue;">TPA Patient Matched.</span>',
                'data'=>$return_data,
                'ipd_bill_transactions'=>$ipd_bill_transactions,
            ];
        }
        else
        {
            @$response = [
                'status'=>201,
                'msg'=>'<span style="color:red;">TPA Patient Not Matched.</span>',
                'data'=>'',
            ];
        }
        // echo '<pre>';print_r($response); die();
        return json_encode($response);
    }
    function store_payment_receive(Request $request)
    {
        if($post_data = $request->post())
        {
            
            #####  get mediclaim_file_submission_carts table row with tpa tracker
            $file_cart = DB::table('mediclaim_file_submission_carts')
                        // columns for mediclaim_tpa_trackers
                        ->select('mediclaim_tpa_trackers.id as tracker_id','mediclaim_tpa_trackers.ipid as tracker_ipid','estimate_amount','approved_amount',
                        // columns for mediclaim_file_submission_carts
                        'mediclaim_file_submission_carts.id as file_sumission_cart_id')
                        ->join('mediclaim_tpa_trackers','mediclaim_file_submission_carts.tracker_id','=','mediclaim_tpa_trackers.id')
                        ->where(['mediclaim_file_submission_carts.ipid'=>$post_data['ipid']])
                        ->first();
            #####   get Mediclaim_payment_receive row 
            $query = Mediclaim_payment_receive::where(['ipid'=>$post_data['ipid'],'status'=>1])->first();
            $ipd_consult = get_ipd_consultations_selected_row_by_ipid($post_data['ipid']);
            #####   get ipd transaction details
            $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipd_consult->ip_id,$ipd_consult->member_code);
            ($post_data);
            if($query==false && $ipd_consult==true &&  $file_cart==true && $post_data['receive_amount']>0)
            {

                if($post_data['payment_amount']>0)
                {
                    $receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                }
                else
                {
                    $receipt_status = 0;
                    $receipt_no = $recpt_no = get_today_order_id('IPD/PAY/REC', 'ipd_transactions');
                }
                #####  variable for insert data into Mediclaim_payment_receive table
                $ipd_paid_amount_after_refund = $ipd_bill_transactions['totalPaidAmount'] - $ipd_bill_transactions['totalRefundAmount'];
                $payment_amount = $file_cart->approved_amount - $post_data['tds_rupees'];
                $deducation_amount = $file_cart->estimate_amount - $ipd_paid_amount_after_refund - $payment_amount;
                
                #####  insert data into Mediclaim_payment_receive
                $ins = new Mediclaim_payment_receive;
                $ins->submit_no = get_today_order_id('PAYREC', 'mediclaim_payment_receives');
                $ins->ipid = $ipd_consult->ip_id;
                $ins->uhid = $ipd_consult->member_code;
                $ins->tracker_id = $file_cart->tracker_id;
                $ins->file_subbmittion_id = $file_cart->file_sumission_cart_id;
                $ins->company_id = $ipd_consult->company_id;
                $ins->payment_date = date("Y-m-d", strtotime($post_data['payment_date']));
                $ins->claim_amount = $file_cart->estimate_amount;
                $ins->case_number = $post_data['case_number'];
                $ins->patient_paid_amount = $ipd_bill_transactions['totalPaidAmount'] - $ipd_bill_transactions['totalRefundAmount'];
                $ins->payment_amount = $post_data['receive_amount'];
                $ins->tds_percent = $post_data['tds_percent'];
                $ins->tds_amount = $post_data['tds_rupees'];
                $ins->deducation_amount = $deducation_amount;
                $ins->payment_mode = $post_data['payment_mode'];
                $ins->bank_id = $post_data['bank_id'];
                $ins->cheque_date = $post_data['cheque_date'];
                $ins->check_number = $post_data['check_number'];
                $ins->online_payment_type_id = $post_data['online_payment_type_id'];
                $ins->online_card_number = $post_data['online_card_number'];
                $ins->online_bank_id = $post_data['online_bank_id'];
                $ins->online_reference_no = $post_data['online_reference_no'];
                $ins->upi_number = $post_data['upi_number'];
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->center_code = Auth()->User()->center_code;
                $ins->time_stamp = $receipt_no;
                $ins->status = 1;
                $ins->save();
                if(true)
                {
                    $receipt_status = 1;
                    $ipid = $ipd_consult->ip_id;
                    $uhid = $ipd_consult->member_code;
                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                    ##########   get ipd consulation from hospital controller
                    $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                    $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                    $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $uhid);
                    $payment_status_flag = 0;
                    
                    $tds_amount = ($post_data['receive_amount'] * $post_data['tds_percent'])/100;
                    // $payment_amount = $post_data['receive_amount'] - $tds_amount;
                    $post_data['payment_amount'] = $post_data['receive_amount'];
                    $balance_amt = $ipd_wallet_balance - $post_data['payment_amount'];
                    $credit_amt = $post_data['receive_amount']; // noted amount
                    $debit_amt = 0;
                    $hospital_balance = $user_hosp_wallet + $post_data['payment_amount'];
                    $return_msg = 'Balance Added successfully.';
                    $transaction_type = 'credit';
                    $reason = 'Add Balance';
                    $remarks = 'Add Balance';
                    $totalIpdPayment = $ipd_consultation->total_ipd_payment + $credit_amt;
                    $totalIpdRefund = $ipd_consultation->total_ipd_refund;
                    $payment_status_flag = 1;
                    ##########  insert data in ipd transaction table
                    
                    
                    $billNo = $ipd_consultation->appointment_number;
                    $ipd_payment_tds_percent = $post_data['tds_percent'];
                    $credit_amount = $credit_amt;
                    $debit_amount = $debit_amt;
                    $balance_amt = $balance_amt;
                    $payment_mode = $post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = @$post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = @$post_data['online_payment_type_id'];
                    $online_card_number = @$post_data['online_card_number'];
                    $online_bank_id = @$post_data['online_bank_id'];
                    $online_reference_no = @$post_data['online_reference_no'];
                    $status = 1;
                    HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode ,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo,$ipd_payment_tds_percent);
                    ########## update hospital receipt no
                    if($post_data['payment_amount']>0)
                    {
                        update_hospital_receipt_no();
                    }
                    
                    ########## update ipd wallet balance
                    $up_ipd['ipd_wallet_balance'] = $balance_amt;
                    $up_ipd['total_ipd_payment'] = $totalIpdPayment;
                    $up_ipd['total_ipd_refund'] = $totalIpdRefund;
                    $up_ipd['write_of_amount'] = $ipd_consultation->write_of_amount + $post_data['write_of_amount'];

                    HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                    ##########  insert data in hospital transactions ##########
                    ########## variable for hospital transactions
                    $order_receipt_no = $receipt_no;
                    $department_id = $ipd_consultation->department_id;
                    $order_mode = 'IPD';
                    $order_type = 'IPD Payment';
                    $credit = $credit_amt;
                    $debit = $debit_amt;
                    $balance = $hospital_balance;
                    $remarks = 'Add Balance.';
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks,$billNo);
                    ########## update user hospital wallet
                    $paid_amount = $post_data['payment_amount'];
                    $hospital_controller->user_hospital_balance($payment_mode, $transaction_type, $paid_amount);
                }
                return redirect()->back()->with('success','Payment Receive Successfully.');
            }
            else
            {
                if($query==true)
                {
                    $message = "Patient Payment Already Submitted";  
                }
                if($ipd_consult==false)
                {
                    $message = "Invalid Patient IPID";  
                }
                return redirect()->back()->with('error',$message);
                
            }
        }
    }
    function store_payment_bifurcation(Request $request)
    {
        if($post_data = $request->post())
        {
            $ipd_consult = get_ipd_consultations_selected_row_by_ipid($post_data['ipid']);
            $payment_receive = Mediclaim_payment_receive::where(['ipid'=>$post_data['ipid'],'status'=>1])->first();
            $payment_bifurecation = Mediclaim_payment_bifurecation::where(['opid_ipid'=>$post_data['ipid']])->first();
            if($payment_receive==true && $payment_bifurecation==false)
            {
                
                #####  insert data into Mediclaim_payment_bifurecation table
                $ins = new Mediclaim_payment_bifurecation;
                $ins->bifercation_no = get_today_order_id('PAYBIF', 'mediclaim_payment_bifurecations');
                $ins->payment_receive_id = $payment_receive->id;
                $ins->file_subbmittion_id = $payment_receive->file_subbmittion_id;
                $ins->tracker_id = $payment_receive->tracker_id;
                $ins->bill_no = $ipd_consult->appointment_number;
                $ins->uhid = $ipd_consult->ip_id;
                $ins->opid_ipid = $ipd_consult->member_code;
                $ins->comapny_id = $ipd_consult->company_id;
                $ins->hospital_paid = $post_data['hospital_paid'];
                $ins->hospital_deducation = $post_data['hospital_deducation'];
                $ins->pharmacy_paid = $post_data['pharmacy_paid'];
                $ins->pharmacy_deducation = $post_data['pharmacy_deducation'];
                $ins->total_paid = $post_data['total_bifurecation_paid'];
                $ins->total_deducation = $post_data['total_bifurecation_deducation'];
                $ins->total_balance = $post_data['total_bifurecation_balance'];
                $ins->payment_mode = $post_data['payment_mode'];
                $ins->bank_id = $post_data['bank_id'];
                $ins->cheque_date = $post_data['cheque_date'];
                $ins->check_number = $post_data['check_number'];
                $ins->online_payment_type_id = $post_data['online_payment_type_id'];
                $ins->online_card_number = $post_data['online_card_number'];
                $ins->online_bank_id = $post_data['online_bank_id'];
                $ins->online_reference_no = $post_data['online_reference_no'];
                $ins->upi_number = $post_data['upi_number'];
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->center_code = Auth()->User()->center_code;
                $ins->time_stamp = time();
                $ins->status = 1;
                $ins->save();
                if($post_data['hospital_paid']>0)
                {
                    $ipid = $ipd_consult->ip_id;
                    $uhid = $ipd_consult->member_code;
                    $receipt_no = global_hospital_receipt_no();
                    $transaction_type = 'credit';
                    $remarks = 'Mediclaim Payment Bifurcation Successfuly Done.';
                    $ipd_wallet_balance = $ipd_consult->ipd_wallet_balance;
                    ##########  insert data in ipd transaction table
                    $wallet_balance_amt = $ipd_wallet_balance - $post_data['hospital_paid'];
                    $billNo = $ipd_consult->appointment_number;
                    $reason = 'Add Balance';
                    $credit_amount = $post_data['hospital_paid'];
                    $debit_amount = 0;
                    $balance_amt = $wallet_balance_amt;
                    $payment_mode = $post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = $post_data['online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = $post_data['online_reference_no'];
                    $status = 1;
                    HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode ,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo);
                    ########## variable for hospital transactions
                    $paid_amount = $post_data['hospital_paid'];
                    
                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                    $order_receipt_no = $receipt_no;
                    $department_id = $ipd_consult->department_id;
                    $order_mode = 'IPD';
                    $order_type = 'Mediclaim Payment Bifurcation';
                    $credit = round($paid_amount);
                    $debit = 0;
                    $balance = round($user_hosp_wallet + $paid_amount);
                    $payment_mode = $post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = $post_data['online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = $post_data['online_reference_no'];
                    
                    ##### insert data into hospital transaction table  ####
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                    #####  update user hospital wallet balance  #####
                    $hospital_controller->user_hospital_balance($payment_mode="Online", $new_transaction_type="credit", round($paid_amount));
                    #####  update hospital receipt number  #####
                    update_hospital_receipt_no();
                }
                if($post_data['pharmacy_paid']>0)
                {
                    ########## variable for ph accounts
                    $post_data['upi_number'] = $post_data['check_number'];
                    $paid_amt = $post_data['pharmacy_paid'];
                    ########## variable for ph accounts
                    $user_id = Auth()->User()->id;
                    $user_name = Auth()->User()->name;
                    $wallet_balance = Auth()->User()->wallet_balance;
                    $order_type = 'Mediclaim Payment Bifurcation';
                    $order_receipt_no = get_last_row_increment_number('UNI', 'ph_sales');
                    $transacton_type = 'credit';
                    $credit_amt = $paid_amt;
                    $debit_amt = 0;
                    $balance = $wallet_balance + $paid_amt;
                    $remarks = 'Mediclaim Payment Bifurcation Successfully Done.';
                    $payment_mode = $post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = $post_data['online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = $post_data['online_reference_no'];
                    ########## insert data in ph account table
                    store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    ########## update user wallet
                    user_pharmacy_balance($payment_mode="Online", $transacton_type, $paid_amt);
                }
                return redirect()->back()->with('success','IPD Payment Bifurecation Successfully Done.');
            }
            else
            {
                if($payment_bifurecation==true)
                {
                    $message = "Patient Bifurection Already Submitted";  
                }
                if($payment_receive==false)
                {
                    $message = "Patient Payment Not Submitted Yet.";  
                }
                return redirect()->back()->with('error',$message);
            }
        }
    }
    function cancel_file_submission(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = MediclaimTpaTracker::get();
        return view('mediclaim/cancel_file_submission',['page_data'=>$page_data]);
    }
    function cancel_tpa_tracker(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($request->post())
        {
            $page_data['ipd'] = get_ipd_consultations_selected_row_by_ipid($request->ipid);
            ########## check ipid and tracker number are matched or not
            $page_data['tracker'] = MediclaimTpaTracker::where(['ipid'=>$request->ipid,'cancel_status'=>0])->first();
            ########## check tracker payment received or not
            $page_data['trackerPayment'] = self::getPaymentReceiveByIpidTrackerId($request->ipid, $query->id);
            if($request->submit_btn=='findTracker')
            {

                $request->validate([
                    'ipid'  => 'required',
                    // 'tracker_no'  => 'required',
                    'submit_btn' => 'required'
                ]);
                if($page_data['tracker']==false || $page_data['tracker']==null)
                {
                    return redirect()->back()->with('error','IPID and Tracker Number Are Not Matched.'); die();
                }
                if($page_data['trackerPayment']==true || $page_data['trackerPayment']!=null)
                {
                    return redirect()->back()->with('error','You Can Not Cancelled This Tracker Besause of Payment Already Received.'); die();
                }
            }
            if($request->submit_btn=='cancelledTracker')
            {
                $request->validate([
                    'ipid'  => 'required',
                    'remarks' => 'required',
                    'submit_btn' => 'required'
                ]);
                if($page_data['tracker']==false || $page_data['tracker']==null)
                {
                    return redirect()->back()->with('error','IPID and Tracker Number Are Not Matched.'); die();
                }
                if($page_data['trackerPayment']==true || $page_data['trackerPayment']!=null)
                {
                    return redirect()->back()->with('error','You Can Not Cancelled This Tracker Besause of Payment Already Received.'); die();
                }
                $upData['cancellation_no'] = get_today_order_id('CAN/TRCK', 'mediclaim_tpa_trackers');
                $upData['cancel_status'] = 1;
                $upData['cancel_remarks'] = $request->remarks;
                $upData['cancelled_by_id'] = Auth()->User()->id;
                $upData['cancelled_by_name'] = Auth()->User()->name;
                $upData['cancellation_date'] = date('Y-m-d H:i:s');
                $upData['cancellation_time_stmp'] = time();
                MediclaimTpaTracker::where(['tracker_no'=>$page_data['tracker']->tracker_no,'ipid'=>$request->ipid,'cancel_status'=>0])->update($upData);
                // delete pharmacy and service cart items
                MediclaimTpaTrackerServiceCart::where(['tracker_no'=>$page_data['tracker']->tracker_no,'ipid'=>$request->ipid])->delete();
                MediclaimTpaTrackerPhamacyCart::where(['tracker_no'=>$page_data['tracker']->tracker_no,'ipid'=>$request->ipid])->delete();
                return redirect()->back()->with('success','Tracker Cancelled Successfully.');
            }
        }
        return view('mediclaim/cancel_tpa_tracker',['page_data'=>$page_data,'results'=>$results]);
    }

}
