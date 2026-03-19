@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'INDOOR PHARMACY BILL')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);

$total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();
$ipd_transaction = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(credit_amount) as total_credit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Add Balance'])->get()->toArray();

?>
<style>
    body
    {
        font-size:12px;
    }

</style>
    <table class="table" style="width:100%;">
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
                <td width="25%">TYPE OF DISCHARGE</td>
                <td width="25%">: {{get_mrd_discharge_types_by_id($result->discharge_type_id)->name}}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <th align="left"> Sr No</th>
            <th align="left"> Item Name	 </th>
            <th align="left"> Unit	 </th>
            <th align="left"> Batch No </th>
            <!--<th align="left"> Exp </th>-->
            <th align="right"> Rate </th>
            <th align="right"> Qty </th>
            <th align="right"> Net Amt </th>
            <th align="right"> Date </th>
        </tr>
        <?php 
            $i=1;
            $total_amt = 0; $discount_amt = 0;
            foreach($page_data['medicine'] as $medicine){
            
            $discount_amt += $medicine->discount_amount;
            
            $batch = DB::table('ph_grn_batches')->where(['batch_no'=>$medicine->batch_no])->first();//get_ph_batch_by_batch_no_batch_id($medicine->batch_no);
            $totalSalePrice += $medicine->sale_item_amount;
            $total_amt += $medicine->sale_item_amount;
            $total_qty += $medicine->loose_quantity;
            // $newPackqty = $medicine->sale_item_amount / $batch->mrp;
            //$newPackqty = $batch->mrp > 0 ? $medicine->sale_item_amount / $batch->mrp : 0;
            //$newLooseQty = round($newPackqty * $medicine->item_unit);
            //$looseQty = ($medicine->loose_quantity==null) ? $newLooseQty : $medicine->loose_quantity;
            //$rate =  ($newLooseQty / $medicine->item_unit) * $batch->mrp;
            $newPackqty = ($batch->mrp ?? 0) > 0 
                ? $medicine->sale_item_amount / $batch->mrp 
                : 0;

            $newLooseQty = round($newPackqty * ($medicine->item_unit ?? 0));

            $looseQty = ($medicine->loose_quantity ?? $newLooseQty);

            $rate = ($medicine->item_unit ?? 0) > 0 
                ? ($newLooseQty / $medicine->item_unit) * ($batch->mrp ?? 0)
                : 0;

        ?>

        <tr class="odd gradeX">
            <td align="left">{{$i++}}</td>
            <td align="left">{{$medicine->item_name}}</td>
            <td align="left">{{$medicine->item_unit}}</td>
            <td align="left">{{$medicine->batch_no}}</td>
            <!--<td align="left">{{$medicine->exp_date}}</td>-->
            <td align="left"><strong style="float:right;">{{$batch->mrp}}</strong></td>
            <td align="right"><strong style="float:right;">{{round($newLooseQty)}}</strong></td>
            <td align="right"><strong style="float:right;">{{number_format($medicine->sale_item_amount,2)}}</strong></td> 
            <td align="right">{{$medicine->created_at}}</td>
        </tr>
        <?php  } ?>
       
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td width="70%"><strong>Operator: </strong>{{strtoupper(Auth()->User()->name)}}</td>
            <td width="15%"><strong>Pharmacy Charge</strong></td>
            <td width="15%">: <span style="float:right">{{number_format($total_amt,2)}}</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="15%"><strong>Hopsital Discount</strong></td>
            <td width="15%">: <span style="float:right">{{number_format($discount_amt,2)}}</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="15%"><strong>Net Charge</strong></td>
            <td width="15%">: <span style="float:right">{{number_format(($total_amt - $discount_amt),2)}}</span></td>
        </tr>
    </table>
@endsection()