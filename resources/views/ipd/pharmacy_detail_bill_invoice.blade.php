@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'INDOOR PHARMACY BILL')

<?php 
$qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);
?>
@section('qr_code_path', $qr_code_path)

<?php 
error_reporting(0);
?>

<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    color: #000;
}

/* SECTION TITLE */
.section-title {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 5px;
    border-bottom: 2px solid #000;
    padding-bottom: 3px;
}

/* PATIENT TABLE */
.patient-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}

.patient-table td {
    padding: 6px 8px;
    border-bottom: 1px solid #ccc;
}

/* MEDICINE TABLE */
.medicine-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.medicine-table thead {
    background: #f4f4f4;
}

.medicine-table th {
    padding: 8px;
    text-align: center;
    border-bottom: 2px solid #000;
    font-weight: bold;
}

.medicine-table td {
    padding: 6px;
    border-bottom: 1px solid #ddd;
}

.text-right { text-align: right; }
.text-center { text-align: center; }

/* TOTAL SECTION */
.total-section {
    margin-top: 15px;
    width: 100%;
}

.total-section td {
    padding: 6px;
}

.total-box {
    border-top: 2px solid #000;
    font-weight: bold;
}

/* SIGNATURE */
.signature-box {
    margin-top: 40px;
    width: 100%;
}

.signature-box td {
    padding-top: 40px;
    text-align: right;
}
</style>

<hr>

<!-- ================= PATIENT DETAILS ================= -->

<div class="section-title">Patient Information</div>

<table class="patient-table">
<tr>
<td width="25%"><strong>Bill No:</strong> {{$result->discharge_bill_no}}</td>
<td width="25%"><strong>Date:</strong> {{$result->updated_at}}</td>
<td width="25%"><strong>UHID:</strong> {{$result->member_code}}</td>
<td width="25%"><strong>IPID:</strong> {{$result->ip_id}}</td>
</tr>

<tr>
<td><strong>Patient Name:</strong> {{ucwords($result->first_name.' '.$result->middle_name.' '.$result->last_name)}}</td>
<td><strong>Age/Gender:</strong> {{$result->age}} / {{get_gender_by_id($result->gender)->name}}</td>
<td><strong>Marital Status:</strong> {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
<td><strong>Patient Type:</strong> {{get_ipd_patient_types_row_by_id($result->patient_type)->name}}</td>
</tr>

<tr>
<td colspan="2"><strong>Address:</strong> {{get_patient_by_patient_code($result->member_code)->local_address}}</td>
<td><strong>Room/Bed:</strong> {{get_sub_ward_by_id($result->sub_ward_id)->name}} / {{$result->bed_name}}</td>
<td><strong>Doctor:</strong> {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
</tr>

<tr>
<td><strong>DOA:</strong> {{$result->created_at}}</td>
<td><strong>DOD:</strong> {{($result->status==1)? $discharge_status :date("Y-m-d H:i:s",$result->update_timestamp)}}</td>
<td colspan="2"></td>
</tr>
</table>

<!-- ================= MEDICINE DETAILS ================= -->

<div class="section-title">Medicine Details</div>

<table class="medicine-table">
<thead>
<tr>
<th>Sr No</th>
<th style="text-align:left;">Item Name</th>
<th>Unit</th>
<th>Batch</th>
<th>Rate</th>
<th>Qty</th>
<th>Amount</th>
<th>Date</th>
</tr>
</thead>
<tbody>

<?php 
$i=1;
$total_amt = 0; 
$discount_amt = 0;

foreach($page_data['medicine'] as $medicine){

$discount_amt += $medicine->discount_amount;

$batch = DB::table('ph_intra_store_batch_stocks')
        ->where(['batch_no'=>$medicine->batch_no])
        ->first();

$total_amt += $medicine->sale_item_amount;

$newPackqty = 0;
$newLooseQty = 0;

if($batch && isset($batch->mrp) && $batch->mrp > 0) {
    $newPackqty = $medicine->sale_item_amount / $batch->mrp;

    if(isset($medicine->item_unit) && $medicine->item_unit > 0) {
        $newLooseQty = round($newPackqty * $medicine->item_unit);
    }
}

$looseQty = ($medicine->loose_quantity == null) ? $newLooseQty : $medicine->loose_quantity;
?>

<tr>
<td class="text-center">{{$i++}}</td>
<td>{{$medicine->item_name}}</td>
<td class="text-center">{{$medicine->item_unit}}</td>
<td class="text-center">{{$medicine->batch_no}}</td>
<td class="text-right">{{number_format($batch->mrp ?? 0,2)}}</td>
<td class="text-right">{{round($looseQty)}}</td>
<td class="text-right">{{number_format($medicine->sale_item_amount,2)}}</td>
<td class="text-center">{{$medicine->created_at}}</td>
</tr>

<?php } ?>

</tbody>
</table>

<!-- ================= TOTAL SECTION ================= -->

<table class="total-section">
<tr>
<td width="70%"></td>
<td width="15%"><strong>Total</strong></td>
<td width="15%" class="text-right">{{number_format($total_amt,2)}}</td>
</tr>

<tr>
<td></td>
<td><strong>Discount</strong></td>
<td class="text-right">{{number_format($discount_amt,2)}}</td>
</tr>

<tr class="total-box">
<td></td>
<td>Net Payable</td>
<td class="text-right">{{number_format(($total_amt - $discount_amt),2)}}</td>
</tr>
</table>

<!-- ================= SIGNATURE ================= -->

<table class="signature-box">
<tr>
<td>Authorized Signature</td>
</tr>
</table>

@endsection()
