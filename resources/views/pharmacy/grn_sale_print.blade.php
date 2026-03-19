@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Pharmacy Invoice')

<?php 
$qr_code_path = url(website_setting()->assets.'/qr_code/grn_sale/'.$result->qr_code);
?>
@section('qr_code_path', $qr_code_path)

<?php 
error_reporting(0); 

if($result->member_type=='uhid_member_OPD')
{
    $uhid = get_opd_consultations_by_id($result->opid_ipid)->member_code;
    $patient_name = get_patlent_selected_rows_by_patient_code($uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->last_name;
    $age_gender = @get_patient_by_patient_code(@$result->member_code)->age.'/ '.@get_gender_by_id(get_patient_by_patient_code(@$result->member_code)->gender_id)->name;
}
else if($result->member_type=='uhid_member_IPD')
{
    $uhid = get_ipd_consultations_selected_row_by_ipid($result->opid_ipid)->member_code;
    $patient_name = get_patlent_selected_rows_by_patient_code($uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->last_name;
    $age_gender = @get_patient_by_patient_code(@$result->member_code)->age.'/ '.@get_gender_by_id(get_patient_by_patient_code(@$result->member_code)->gender_id)->name;
}
else
{
    $patient_name = $result->patient_name;
    $age_gender = '';
}
?>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:12px;
    color:#000;
}

/* Section Title */
.section-title{
    font-size:14px;
    font-weight:bold;
    margin-top:10px;
    margin-bottom:6px;
    border-bottom:2px solid #000;
    padding-bottom:4px;
}

/* Patient Info */
.info-table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:15px;
}
.info-table td{
    padding:6px 8px;
    border-bottom:1px solid #ddd;
}

/* Item Table */
.item-table{
    width:100%;
    border-collapse:collapse;
}
.item-table thead{
    background:#f5f5f5;
}
.item-table th{
    padding:8px;
    font-weight:bold;
    text-align:center;
    border-bottom:2px solid #000;
}
.item-table td{
    padding:6px;
    border-bottom:1px solid #e0e0e0;
}
.text-right{text-align:right;}
.text-center{text-align:center;}

/* Summary */
.summary-table{
    width:100%;
    margin-top:15px;
}
.summary-table td{
    padding:6px;
}
.total-line{
    border-top:2px solid #000;
    font-weight:bold;
}
</style>

<!-- ================= PATIENT DETAILS ================= -->

<div class="section-title">Patient Details</div>

<table class="info-table">
<tr>
<td><strong>Date & Time:</strong> {{$result->created_at}}</td>
<td><strong>Bill No:</strong> 
<?php 
if(substr($result->timestamp,0,4)=='UNIB'){ 
echo substr($result->timestamp,0,11).$result->id; 
}else{echo $result->timestamp;}
?>
</td>
<td><strong>Receipt No:</strong> {{substr($result->receipt_no,0,9).$result->id}}</td>
</tr>

<tr>
<td><strong>Patient Name:</strong> {{ucfirst($patient_name)}}</td>
<td><strong>ID:</strong> {{$result->opid_ipid}}</td>
<td><strong>Mobile:</strong> +91-{{$result->mobile_no}}</td>
</tr>

<tr>
<td>
<strong>Doctor:</strong> 
<?php if($result->doctor_code!="SELF"){?>
Dr. {{ucwords(get_member_by_code(@$result->doctor_code)->first_name.' '.get_member_by_code(@$result->doctor_code)->last_name)}}
<?php }else{ echo 'SELF'; } ?>
</td>
<td><strong>Age / Sex:</strong> {{$age_gender}}</td>
<td><strong>Payment Mode:</strong> {{$result->payment_mode}}</td>
</tr>

<tr>
<td colspan="3"><strong>Address:</strong> {{$result->address}}</td>
</tr>

<tr>
<td><strong>Remarks:</strong> {{$result->remarks}}</td>
<td colspan="2"><strong>Created By:</strong> {{ucfirst(@$result->created_by_name)}}</td>
</tr>
</table>

<!-- ================= ITEM DETAILS ================= -->

<div class="section-title">Medicine Details</div>

<table class="item-table">
<thead>
<tr>
<th>Sr</th>
<th style="text-align:left;">Item Details</th>
<th>Batch</th>
<th>Exp</th>
<th>Qty</th>
<th>Rate</th>
<th>Discount</th>
<th>Tax</th>
<th>Amount ₹</th>
</tr>
</thead>
<tbody>

<?php 
$i=1;
$ptr = 0;
$total = 0;
$discount = 0;
$tax_amt = 0;
$cgst_amt = 0;

$grn_carts = DB::table('ph_sales_carts')
->where(['receipt_no'=>$result->receipt_no,'patient_id'=>$result->member_code,'status'=>1])
->get();

foreach($grn_carts as $grn_cart){

$base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
$ptr += $grn_cart->item_ptr;
$total += $grn_cart->item_amount;
$discount += $grn_cart->discount_amount;
$tax_amt += $grn_cart->item_amount;
$cgst_amt += $base_price * $grn_cart->item_cgst /100;
$company_id = @get_ph_item_master($grn_cart->item_id)->company_id;
?>

<tr>
<td class="text-center">{{$i++}}</td>
<td>
{{@get_ph_item_master($grn_cart->item_id)->name}} <br>
<small>
1x{{@get_ph_item_master($grn_cart->item_id)->unit}} |
{{@get_ph_company_masters($company_id)->company_name}} |
HSN: {{@get_ph_item_master($grn_cart->item_id)->hns_code}}
</small>
</td>
<td class="text-center">{{$grn_cart->batch_no}}</td>
<td class="text-center">{{$grn_cart->exp_date}}</td>
<td class="text-right">{{$grn_cart->loose_quantity}}</td>
<td class="text-right">{{$grn_cart->item_mrp}}</td>
<td class="text-right">{{$grn_cart->discount_amount}}</td>
<td class="text-right">{{$grn_cart->sale_tax_amt}}</td>
<td class="text-right">{{number_format($grn_cart->sale_item_amount,2)}}</td>
</tr>

<?php } ?>

</tbody>
</table>

<!-- ================= SUMMARY ================= -->

<table class="summary-table">
<tr>
<td width="70%"><strong>Amount in Words:</strong> {{convertnumberTowords($result->paid_amt)}} RUPEES ONLY.</td>
<td width="15%"><strong>Gross</strong></td>
<td width="15%" class="text-right">{{number_format($result->base_price,2)}}</td>
</tr>

<tr>
<td><strong>User:</strong> {{ucfirst(Auth()->User()->name)}}</td>
<td><strong>Tax</strong></td>
<td class="text-right">{{number_format($result->tax_amount,2)}}</td>
</tr>

<tr>
<td><strong>Bill Status:</strong> Paid</td>
<td><strong>Discount</strong></td>
<td class="text-right">{{number_format($result->discount_amt,2)}}</td>
</tr>

<tr class="total-line">
<td></td>
<td>Net Amount</td>
<td class="text-right">{{number_format($result->collect_amt,2)}}</td>
</tr>

<tr>
<td colspan="3"><strong>AFTER FINAL BILL GENERATION NO PHARMACY ITEM WILL BE RETURNED.</strong></td>
</tr>

<tr>
<td colspan="3" style="text-align:right;">
Print on : {{date("d-m-Y h:i:s A")}}
</td>
</tr>
</table>

@endsection()
