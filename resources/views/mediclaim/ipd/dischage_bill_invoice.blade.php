@extends('layouts/invoice_master')
@section('title', 'IPD Discharge Invoice')
@section('body_container')
@section('headerTitle','Discharge Bill')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);
$total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();
$ipd_transaction = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(credit_amount) as total_credit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Add Balance'])->get()->toArray();
$ipd_trxns= DB::table('ipd_transactions')->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'status'=>1])->get();

$total_refund_amt = 0;
foreach($ipd_trxns as $ipd_trxns)
{
    $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
    $total_refund_amt += $refund_amt;
}


?>
    <table class="table" style=" width:100%;">
        <tbody>        
            <tr>
                <td width="25%" >Bill No</td>
                <td width="25%" >: {{$result->discharge_bill_no}}</td>
                <td width="25%" >Date</td>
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
                <td width="25%">: {{ucwords($result->first_name.' '.$result->middle_name.' '.$result->last_name)}}</td>
                <td width="25%">Age/ Gender</td>
                <td width="25%">: {{$result->age}}/ {{get_gender_by_id($result->gender)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">: </td>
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
                <td width="25%">: {{strtoupper($result->discharge_user_name)}}</td>
                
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
            </tr>
        </tbody>
    </table>
    <hr>
    <!-- <table style=" width:100%; ">
        <tr>
            <td width="25%">Admitting Doctor</td>
            <td width="25%">: {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
            <td width="25%">Department/Unit</td>
            <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}
            </td>
        </tr>
        <tr>
            <td width="25%">Ward/Bed</td>
            <td width="25%">: {{get_sub_ward_by_id($result->sub_ward_id)->name}}/ {{get_bed_by_id($result->bed_id)->bed_number}}</td>
            <td width="25%">Treating Doctor</td>
            <td width="25%">: {{ucwords(get_member_by_code($result->treating_doctor_id)->first_name.' '.get_member_by_code($result->treating_doctor_id)->middle_name.' '.get_member_by_code($result->treating_doctor_id)->last_name)}}</td>
        </tr>
    </table> -->

    <table style=" width:100%;">
        <tr>
            <th align="left">Sr No</th>
            <th align="left">Billing Head</th>
            <th align="left">NetCharge</th>
        </tr>
        <?php 
            $i=1;
            $total_charge = 0; $total_discount_amt = 0;
            foreach($page_data['service'] as $service){
            $service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_id'=>$service->billing_head_id])->get();
            $total_charge += $service->service_charge;                
        ?>
        <tr>
            <td>{{$i++}}</td>
            <td><strong>{{get_billing_head($service->billing_head_id)->name}}</strong></td>
            <td>{{$service->service_charge}}</td>
        </tr>
        <?php  }?>
       
    </table>
    <hr>
    <table style="width:100%;">
        <thead>
            <tr class="theade_tr_style">
                <th>Sr No</th>
                <th> Receipt No	 </th>
                <th> Total Charge </th>
                <th> <span style="float: right">Received Amt</span> </th>
                <th> <span style="float: right">Refund Amt</span> </th>
                <th> <span style="float: right">Transaction Date</span> </th>
                <th>Bank Name	</th>
                <th>Reference No</th>
                <th>Payment Mode	</th>
                <!-- <th>User	</th> -->
            </tr>
        </thead>
        <tbody id="cart_tbody">
        <?php 
            $i=1;
            $total_debit = 0; $discount_amt = 0; $total_credit = 0;
            foreach($page_data['trxns'] as $trxns)
            {
                if($trxns->reason=='Add Balance' || $trxns->reason=='Refund Balance'){
                $total_credit +=$trxns->credit_amount;
                $total_debit +=$trxns->debit_amount;
                $total_balance = $trxns->balance_amt;
                $discount_amt +=$trxns->discount_amt;
                $refund_amt = ($trxns->reason=='IPD Service Charge') ? 0 : $trxns->debit_amount;
                $total_refund_amount += ($trxns->reason=='Refund Balance') ? $trxns->debit_amount : 0;
        ?>
            <tr>
                <td align="center">{{$i++}}</td>
                <td align="center">{{$trxns->receipt_no}}</td>
                <td align="center">0.00</td>
                <td align="center"><span style="float: right">{{number_format($trxns->credit_amount)}}.00</span></td>
                <td align="center"><span style="float: right">{{number_format($refund_amt)}}.00</span></td>
                <td align="center"><span style="float: right">{{$trxns->created_at}}</span></td>
                <td align="center"></td>
                <td align="center">{{$trxns->reference_no}}</td>
                <td align="center">{{$trxns->payment_mode}}</td>
                <!-- <td align="center">{{strtoupper($trxns->user_name)}}</td> -->
            </tr>
        <?php } } ?>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td width="70%"><strong>Operator: </strong>{{strtoupper(Auth()->User()->name)}}</td>
            <td width="20%" align="right"><strong>Hospital Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalHospitalServiceCharge'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Hopsital Discount</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalHospitalDiscount'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Medicine & Pharmacy Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalPharmacyCharge'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Pharmacy Discount</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalPharmacyDiscountAmt'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Package Inclusions</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalPackageCharge'],2)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Net Charge</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($ipd_bill_transaction_detail['totalNetCharge'])}}.00</span></td>
        </tr>
        
         <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Write of Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($ipd_bill_transaction_detail['write_of_amount'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>TDS Charge</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($ipd_bill_transaction_detail['totaltdsamount'])}}.00</span></td>
        </tr>
       <?php if($ipd_bill_transaction_detail['totalTpaTrackerApproveAmount']!=0){?>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Approve Amount</strong></td>
            <td width="10%">: <span style="float:right">{{number_format($ipd_bill_transaction_detail['totalTpaTrackerApproveAmount'])}}.00</span></td>
        </tr>
        <?php }?>
       <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Paid Amount</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalPaidAmount'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Refund Amount</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalRefundAmount'])}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Due Amount</strong></td>
            <td width="10%">: <span style="float:right">{{round($ipd_bill_transaction_detail['totalDueAmount'])}}.00</span></td>
        </tr>
    </table>
@endsection()