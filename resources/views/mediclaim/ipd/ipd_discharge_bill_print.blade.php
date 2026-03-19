@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle','INDOOR PATIENT BILL')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);

// $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount","discount_type","discount_type_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();

$ipdConsultation = get_ipd_consultations_selected_row_by_ipid($result->ip_id);
$ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get();


$ipdTransaction_credit = DB::table('ipd_transactions')->where(['uhid'=>$result->member_code,'ipid'=>$result->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');

$ipdTransaction_debit = DB::table('ipd_transactions')->where(['uhid'=>$result->member_code,'ipid'=>$result->ip_id,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');

$manualServices = \App\Models\IPD\IpdManualService::with(['carts'])->where([ 'ipd_consult_id' => $ipdConsultation->id, 'status' => 1])->first();

$ipd_trxns= DB::table('ipd_transactions')->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'status'=>1])->get();
$total_refund_amt = 0;
foreach($ipd_trxns as $ipd_trxn)
{
    $refund_amt = ($ipd_trxn->reason=='Refund Balance') ?  $ipd_trxn->debit_amount : 0;
    $tds_credit_amount = ($ipd_trxn->credit_amount * $ipd_trxn->tds_percnet)/100;

    $total_refund_amt += $refund_amt;
    $total_tds_credit_amount += $tds_credit_amount;
    
}
// ipd pharmacy transaction
$totalPhAmt = 0; $totalPharamcyDiscount = 0;
foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
{
    $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
    {
        $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
        $totalPharamcyDiscount += $ipdPhdiscountAmt;
    }
}
##########  mediclaim transaction start here  ##########
$discharge_status = "In Patient Not Discharge";
$tpa_tracker = DB::table('mediclaim_tpa_trackers')->where(['ipid'=>$result->ip_id,'final_submit'=>'final_submit','cancel_status'=>0])->first();        
if($tpa_tracker==true)
{
    $tpa_tracker_approved_amount = $tpa_tracker->approved_amount;
}
else
{
    $tpa_tracker_approved_amount = 0;
}
$tpa_tracker_service_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$result->ip_id,'service_type'=>'service','service_by'=>'ipd'])->get();
$tpa_tracker_cart_total_amount = 0;
foreach($tpa_tracker_service_carts as $tpa_tracker_service_cart)
{
    $tpa_tracker_cart_total_amount += $tpa_tracker_service_cart->ipd_service_charge;
}
$tpa_tracker_ot_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$result->ip_id,'service_type'=>'ot','service_by'=>'ipd'])->get();
foreach($tpa_tracker_ot_carts as $tpa_tracker_ot_cart)
{
    $tpa_tracker_cart_total_amount += $tpa_tracker_ot_cart->ipd_service_charge;
}
$tpa_tracker_pharmacy_carts = DB::table('mediclaim_tpa_tracker_phamacy_carts')->select('sale_item_amount')->where(['ipid'=>$result->ip_id,'service_by'=>'ipd'])->get();

foreach($tpa_tracker_pharmacy_carts as $tpa_tracker_pharmacy_cart)
{
    $tpa_tracker_cart_total_amount += $tpa_tracker_pharmacy_cart->sale_item_amount;
}
// print_r($result);
$companyDetail = DB::table('tpa_masters')->where(['id'=>$result->company_id])->first();
if($companyDetail->dependent==true)
{
    $companyId = $companyDetail->dependent;
}
else
{
    $companyId = $result->company_id;
}
##########  mediclaim transaction close here  ##########

?>
    <table class="table" style=" width:100%;">
        <tbody>        
            <tr>
                <td width="25%" >Bill No</td>
                <td width="25%" >: {{$result->appointment_number}}</td>
                <td width="25%" >Bill Date</td>
                <td width="25%" >: {{$result->updated_at}}</td>
            </tr>
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->member_code}}</td>
                <td width="25%">IPID</td>
                <td width="25%">: {{$result->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ucwords(get_patient_by_patient_code($result->member_code)->first_name.' '.get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code($result->member_code)->last_name)}}</td>
                <td width="25%">Age/ Gender</td>
                <td width="25%">: {{$result->age}}/ {{get_gender_by_id($result->gender)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">:{{get_ipd_patient_types_row_by_id($result->patient_type)->name}} </td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="50%" colspan="3">: {{get_patient_by_patient_code($result->member_code)->local_address}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Name</td>
                <td width="25%">: {{$result->attendant_name}}</td>
                <td width="25%">Attendant's Mobile</td>
                <td width="25%">: {{$result->attendant_mobile}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Address	</td>
                <td width="50%" colspan="3">: {{$result->member_code->attendant_address}}</td>
            </tr>
            <tr>
                <td width="25%">Guardian </td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_of}}</td>
                <td width="25%">Guardian Name</td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_name}}</td>
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}</td>
                <td width="25%">Room/ Bed</td>
                <td width="25%">: {{get_sub_ward_by_id($result->sub_ward_id)->name}} / {{$result->bed_name}}</td>
            </tr>
            <tr>
                <td width="25%">Beneficiary Name </td>
                <td width="25%">: {{$result->ref_letter_no}}</td>
                <td width="25%">Id Card No</td>
                <td width="25%">: {{$result->id_card_no}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor</td>
                <td width="25%">: {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
                <td width="25%">Department/ Unit</td>
                <td width="25%">: {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor Qualification</td>
                <td width="25%">: </td>
                <td width="25%">Discharge By</td>
                <td width="25%">: {{($result->status==1)? $discharge_status :strtoupper($result->discharge_user_name)}}</td>
                
            </tr>
            <tr>
                <td width="25%">DOA</td>
                <td width="25%">: {{$result->created_at}}</td>
                <td width="25%">DOD</td>
                <td width="25%">: {{($result->status==1)? $discharge_status :date("Y-m-d H:i:s",$result->update_timestamp)}}</td>
            </tr>
            <tr>
                <td width="25%">Religion</td>
                <td width="25%">: {{get_religions_by_id(get_patient_by_patient_code($result->ref_letter_no)->religion_id)->name}}</td>
                <td width="25%">TYPE OF DISCHARGE</td>
                <td width="25%">: {{get_mrd_discharge_types_by_id($result->discharge_type_id)->name}}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <th align="left">Sr No</th>
            <th style="width:5%" align="left">Date</th>
            <th align="left">Code</th>
            <th align="left">Service Name </th>
            <!--<th align="left">Doctor</th>-->
            <th style="width:20%"><span style="float:right">Rate </span></th>
            <th style="width:10%"><span style="float:right">Qty</span></th>
            <th style="width:10%" align="left"><span style="float:right">Net Charge</span></th>
        </tr>
        <?php 
            $i=1;
            $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
            foreach($page_data['service'] as $service){
            
            $service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_id'=>$service->billing_head_id])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
            if(count($service_carts)>0){
        ?>
      
        <tr>
            <td>{{$i++}}</td>
            <td><strong>{{get_billing_head($service->billing_head_id)->name}}</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                        <?php 
                            $j=1; 
                            foreach($service_carts as $service_cart)
                            { 
                                $serviceMaster = DB::table('service_masters')->select('id')->where(['sm_code'=>$service_cart->service_master_id])->first();
                                $socServiceRow = DB::table('soc_services')->select('code')->where(['company_id'=>$companyId,'billing_head_id'=>$service_cart->billing_head_id,'service_head_id'=>$service_cart->service_head_id,'service_master_id'=>$serviceMaster->id,'ward_id'=>$service_cart->ward_master_id])->first();
                                
                            // echo $result->company_id.' '.$service_cart->billing_head_id.' '.$service_cart->service_head_id.' '.$serviceMaster->id.' '.$service_cart->ward_master_id;
                            // echo "<br>";
                            $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                            $totalSchemeDiscount += $schemeDiscountAmt;
                            $total_charge += $service_cart->service_charge;
                            $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                            $total_service_discount += $service_discount_amt;
                            if($j==1)
                            {
                                $total_ipd_service_charge = 0;
                            }
                            $total_ipd_service_charge  += $service_cart->service_charge;

                        ?>
                        <tr>
                            <th style="width:10%">{{$j++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($service_cart->created_at,0,10)))}}</td>
                            <td style="width:10%">{{($socServiceRow->code!='') ? $socServiceRow->code : $service_cart->service_master_id}}</td>
                            <td style="width:30%">
                                {{get_service_master_code($service_cart->service_master_id)->service_name}}
                                <?php 
                                    if($service_cart->service_master_id=='PROC00090' || $service_cart->service_master_id=='PROC00930' || $service_cart->service_master_id=='PROC00091')
                                    {
                                        $wardName = get_ward_master_by_id(get_sub_ward_by_id($service_cart->ward_master_id)->ward_master_id)->name;
                                        if($wardName)
                                        {
                                            $wardName = $wardName;
                                        }
                                        else
                                        {
                                            $wardName = get_ward_master_by_id($service_cart->ward_master_id)->name;
                                        }
                                        echo ' - ('.$wardName.')';
                                    }
                                ?>
                            </td>
                            <td style="width:10%">{{get_member_selected_rows_by_member_code($service_cart->doctor_code)->first_name}} {{get_member_selected_rows_by_member_code($service_cart->doctor_code)->middle_name}} {{get_member_selected_rows_by_member_code($service_cart->doctor_code)->last_name}}</td>
                            <td style="width:10%"><span style="float:right">{{number_format($service_cart->service_charge / $service_cart->qunatity,2)}}</span></td>
                            <td style="width:10%"><span style="float:right">{{$service_cart->qunatity}}</span></td>
                            <td style="width:10%"><span style="float:right">{{number_format(($service_cart->service_charge),2)}}</span></td>
                        </tr>
                        <?php }?>
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($total_ipd_service_charge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php } }?>
        <tr>
            <td>{{$i++}}</td>
            <td><strong></strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                       @foreach($manualServices->carts as $mCart)
                       @php
                            $totalManualServiceCharge = $mCart->service_charge*$mCart->quantity;
                       @endphp
                        <tr>
                            <th style="width:10%">{{$j++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($mCart->created_at,0,10)))}}</td>
                            <td style="width:10%">--</td>
                            <td style="width:30%">{{$mCart->service_name}}</td>
                            <td style="width:10%">{{$mCart->doctor->first_name}}</td>
                            <td style="width:10%"><span style="float:right">{{$mCart->service_charge}}</span></td>
                            <td style="width:10%"><span style="float:right">{{$mCart->quantity}}</span></td>
                            <td style="width:10%"><span style="float:right">{{$mCart->service_charge*$mCart->quantity}}</span></td>
                        </tr>
                        @endforeach
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($totalManualServiceCharge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php 
            ##########  list of package bookings
            $packages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_master_id')->orderBy('billing_head_master_name')->where('status','!=',2)->get();
            if(count($packages)>0){
            $totalPackageCharge = 0;$totalPackageDiscount = 0;
            foreach($packages as $package){
                $childPackages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_master_id'=>$package->billing_head_master_id])->orderBy('mediclaim_surgical_package_name')->where('status','!=',2)->get();
        ?>
        <tr>
            <td>{{$i++}}</td>
            <td nowrap><strong>PACKAGE</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                        <?php $k=1; //$total_ipd_service_charge = 0;?>
                        @foreach($childPackages as $childPackage)
                        <?php 
                            $totalPackageCharge += $childPackage->package_price;
                            $totalPackageDiscount += $childPackage->discount_amount;
                            if($k==1)
                            {
                                $total_group_package_charge = 0;
                            }
                            $total_group_package_charge  += $childPackage->package_price;

                        ?>
                        <tr>
                            <th style="width:10%">{{$k++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($childPackage->created_at,0,10)))}}</td>
                            <td style="width:10%">{{$childPackage->mediclaim_surgical_package_code}}</td>
                            <td style="width:30%">{{$childPackage->mediclaim_surgical_package_name}}</td>
                            <td style="width:10%"><span style="float:right">{{number_format($childPackage->package_price,2)}}</span></td>
                            <td style="width:10%"><span style="float:right">1</span></td>
                            <td style="width:10%"><span style="float:right">{{number_format($childPackage->package_price,2)}}</span></td>
                        </tr>
                        @endforeach()
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($total_group_package_charge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php } }
        ##########  list of ot bookings
        $otCharges = DB::table('ot_charge_posts')->select('ot_post_id','uhid','ipid_opid','status','service_master_name','discount_amount')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();
        $totalOtCharge = 0; $totalOtDiscount =0;
        foreach($otCharges as $otCharge){
            $totalOtDiscount += $otCharge->discount_amount;
            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount','ot_service_name')->where(['ot_post_id'=>$otCharge->ot_post_id,'uhid'=>$uhid,'ipid_opid'=>$ipid,'status'=>1])->get();

        ?>
        <tr>
            <td>{{$i++}}</td>
            <td nowrap><strong>	SURGICAL CHARGES </strong> </td>
            <td></td>
            <td><strong>{{$otCharge->service_master_name}}</strong></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                        @foreach($otChargeCarts as $otChargeCart)
                        <?php 
                            $totalOtCharge += $otChargeCart->ot_service_charge_amount;

                        ?>
                        <tr>
                            <th style="width:10%">{{$k++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($otChargeCart->created_at,0,10)))}}</td>
                            <td style="width:10%">{{$otChargeCart->service_master_code}}</td>
                            <td style="width:30%">{{$otChargeCart->ot_service_name}} </td>
                            <td style="width:10%"><span style="float:right">{{number_format($otChargeCart->ot_service_charge_amount,2)}}</span></td>
                            <td style="width:10%"><span style="float:right">1</span></td>
                            <td style="width:10%"><span style="float:right">{{number_format($otChargeCart->ot_service_charge_amount,2)}}</span></td>
                        </tr>
                        @endforeach()
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($totalOtCharge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php } ?>
    </table>
    <hr>
    <?php 
        $totalWriteOfAmount = $result->write_of_amount;
        $totalPackageCharge = $totalPackageCharge;
        $totalPackageDiscount = $totalPackageDiscount;
        $totalPackageChargeAfterDiscount = $totalPackageCharge - $totalPackageDiscount;
        $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
        $totalHospitalServiceCharge = $total_charge + $totalOtCharge + $totalManualServiceCharge;
        $totalHospitalDiscount = $result->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
        $totalPharmacyCharge = $totalPhAmt;
        $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
        $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - round($totalHospitalDiscount);
        $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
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
            ##########  as per sandeep sir new condition are applied from 17/06/2024 ##########
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            //echo round($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount).' - '.$tpa_tracker_approved_amount;
            if((round($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount)) >= $tpa_tracker_approved_amount)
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
            if($finalAmountForTpa > $totalNetCharge)
            {
                $totalNetCharge = $finalAmountForTpa;
             }
            else
            {
                $totalNetCharge =  $totalNetCharge;
            }
            //totalNetCharge = $totalNetCharge;
            $total_tds_credit_amount = $total_tds_credit_amount;
            $totalPaidAmount = $ipdTransaction_credit;
            $totalRefundAmount = $ipdTransaction_debit;
            $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
        }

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
        ###############################################################################################
        // $total_tds_credit_amount = $total_tds_credit_amount;
        // $totalPaidAmount = $ipdTransaction_credit;
        // $totalRefundAmount = $ipdTransaction_debit;
        // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
        // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
    ?>
    <table style=" width:100%;">
        <tr>
            <td width="70%"><strong>Operator: </strong>{{strtoupper(Auth()->User()->name)}}</td>
            <td width="20%" align="right"><strong>Hospital Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($totalHospitalServiceCharge)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Medicine & Pharmacy Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($totalPharmacyCharge)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Package Inclusions</strong></td>
            <td width="10%">: <span style="float:right">{{round($totalPackageCharge,2)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Package Exclusion</strong></td>
            <td width="10%">: <span style="float:right">{{round($tpa_tracker_cart_total_amount)}}.00</span></td>
        </tr>
        <!--<tr>-->
        <!--    <td width="70%"><strong></td>-->
        <!--    <td width="20%" align="right"><strong>Hopsital Discount</strong></td>-->
        <!--    <td width="10%">: <span style="float:right">{{round($totalHospitalDiscount)}}.00</span></td>-->
        <!--</tr>-->
        
        
        <!--<tr>-->
        <!--    <td width="70%"><strong></td>-->
        <!--    <td width="20%" align="right"><strong>Pharmacy Discount</strong></td>-->
        <!--    <td width="10%">: <span style="float:right">{{round($totalPharmacyDiscountAmt)}}.00</span></td>-->
        <!--</tr>-->
        
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Total Discount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($totalHospitalDiscount + $totalPharmacyDiscountAmt + $totalPackageDiscount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Final Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($finalAmountForTpa)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Write of Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($totalWriteOfAmount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>TDS Charge</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($total_tds_credit_amount)}}.00</span></td>
        </tr>
        <?php if($totalTpaTrackerApproveAmount!=0){?>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Approve Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($totalTpaTrackerApproveAmount)}}.00</span></td>
        </tr>
        <?php }?>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Net Charge</strong></td>
            <td width="10%">: <span style="float:right">{{(number_format($totalNetCharge))}}.00</span></td>
        </tr>
       <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Paid Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($ipdTransaction_credit - $total_tds_credit_amount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Refund Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($totalRefundAmount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Due Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($totalDueAmount)}}.00</span></td>
        </tr>
    </table>
@endsection()