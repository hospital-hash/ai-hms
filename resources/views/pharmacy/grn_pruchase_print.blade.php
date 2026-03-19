@extends('layouts/pharmacy_invoice_master')

@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'GRN Purchase')

@php
date_default_timezone_set("Asia/Kolkata");

$qr_code_path = url(website_setting()->assets.'/qr_code/grn_purchase/'.$result->qr_code);

$tcs_tax_amt = (($result->payable_amount - $result->tax_amount) * $result->tcs_percent) / 100;

$vendor = @get_ph_vendor_master($result->vendor_id);

$i = 1;

$grn_carts = DB::table('ph_grn_purchase_carts')
    ->where('receipt_no',$result->receipt_no)
    ->get();
@endphp

@section('qr_code_path', $qr_code_path)

<style>
    .invoice-table td, .invoice-table th {
        border:1px solid #000;
        padding:4px;
        font-size:12px;
    }
    .invoice-header td {
        padding:6px;
        font-size:13px;
    }
    .text-right {
        text-align:right;
    }
    .text-center {
        text-align:center;
    }
</style>

<!-- ================= PARTY DETAILS ================= -->

<table class="invoice-header" style="width:100%; border:1px solid #000; border-collapse:collapse;">
    <tr>
        <td width="20%"><strong>GRN No</strong></td>
        <td width="30%">: {{ $result->grn_no }}</td>
        <td width="20%"><strong>Date & Time</strong></td>
        <td width="30%">: {{ date("d-m-Y h:i:s A", $result->timestamp) }}</td>
    </tr>
    <tr>
        <td><strong>Party Name</strong></td>
        <td>: {{ ucfirst(@$vendor->name) }}</td>
        <td><strong>Party GST</strong></td>
        <td>: {{ @$vendor->gst_no }}</td>
    </tr>
    <tr>
        <td><strong>Party Address</strong></td>
        <td>: {{ @$vendor->address }}</td>
        <td><strong>Bill No</strong></td>
        <td>: {{ $result->invoice_number }}</td>
    </tr>
    <tr>
        <td><strong>Bill Date</strong></td>
        <td>: {{ $result->invoice_date }}</td>
        <td><strong>Due Date</strong></td>
        <td>: {{ $result->due_date }}</td>
    </tr>
</table>

<br>

<!-- ================= ITEM TABLE ================= -->

<table class="invoice-table" style="width:100%; border-collapse:collapse;">
    <thead style="background:#f2f2f2;">
        <tr>
            <th>Sr.</th>
            <th>Item / HSN Code</th>
            <th>Manufacturer</th>
            <th>UOM</th>
            <th>Category</th>
            <th>Batch</th>
            <th>Exp</th>
            <th>MRP</th>
            <th>Sale Rs.</th>
            <th>L Qty</th>
            <th>Fr Qty</th>
            <th>PTR</th>
            <th>Dis%</th>
            <th>Base</th>
            <th>SGST%</th>
            <th>SGST Amt</th>
            <th>CGST%</th>
            <th>CGST Amt</th>
            <th>IGST%</th>
            <th>IGST Amt</th>
            <th>Amount ₹</th>
        </tr>
    </thead>
    <tbody>
        @foreach($grn_carts as $cart)

        @php
            $item = @get_ph_item_master($cart->item_id);
            $company = @get_ph_company_masters(@$item->company_id);
        @endphp

        <tr>
            <td class="text-center">{{ $i++ }}</td>
            <td>
                {{ $cart->item_name }}<br>
                <small>{{ @$item->hns_code }}</small>
            </td>
            <td>{{ @$company->company_name }}</td>
            <td class="text-center">1x{{ @$item->unit }}</td>
            <td>{{ $cart->item_category }}</td>
            <td>{{ $cart->batch_no }}</td>
            <td>{{ $cart->exp_date }}</td>
            <td class="text-right">{{ number_format($cart->item_mrp,2) }}</td>
            <td class="text-right">{{ number_format($cart->item_sale_rs,2) }}</td>
            <td class="text-center">{{ $cart->item_grn_qty }}</td>
            <td class="text-center">{{ $cart->item_fr_qty }}</td>
            <td class="text-right">{{ number_format($cart->item_ptr,2) }}</td>
            <td class="text-center">{{ $cart->discount_percent }}%</td>
            <td class="text-right">{{ number_format($cart->item_base,2) }}</td>
            <td class="text-center">{{ $cart->item_sgst }}</td>
            <td class="text-right">{{ number_format($cart->item_tax_amt/2,2) }}</td>
            <td class="text-center">{{ $cart->item_cgst }}</td>
            <td class="text-right">{{ number_format($cart->item_tax_amt/2,2) }}</td>
            <td class="text-center">{{ $cart->item_igst }}</td>
            <td class="text-right">{{ number_format($cart->item_tax_amt,2) }}</td>
            <td class="text-right">{{ number_format($cart->item_amount,2) }}</td>
        </tr>

        @endforeach
    </tbody>
</table>

<br>

<!-- ================= TOTAL SECTION ================= -->

<table style="width:35%; float:right; border-collapse:collapse; font-size:13px;">
    <tr>
        <td><strong>Amount</strong></td>
        <td class="text-right">{{ number_format($result->payable_amount,2) }}</td>
    </tr>
    <tr>
        <td><strong>Tax Amount</strong></td>
        <td class="text-right">{{ number_format($result->tax_amount,2) }}</td>
    </tr>
    <tr>
        <td><strong>TCS ({{ $result->tcs_percent }}%)</strong></td>
        <td class="text-right">{{ number_format($tcs_tax_amt,2) }}</td>
    </tr>
    <tr>
        <td><strong>On Bill Discount</strong></td>
        <td class="text-right">{{ number_format($result->after_bill_discount_amt,2) }}</td>
    </tr>
    <tr>
        <td><strong>Other Amount</strong></td>
        <td class="text-right">{{ number_format($result->other_amount,2) }}</td>
    </tr>
    <tr>
        <td><strong>Round Off</strong></td>
        <td class="text-right">{{ number_format($result->round_of,2) }}</td>
    </tr>
    <tr style="border-top:2px solid #000;">
        <td><strong>Grand Total</strong></td>
        <td class="text-right">
            <strong>
            {{ number_format(($result->payable_amount + $tcs_tax_amt + $result->other_amount - $result->after_bill_discount_amt),2) }}
            </strong>
        </td>
    </tr>
</table>

<div style="clear:both;"></div>

<br><br>

<!-- ================= SIGNATURE SECTION ================= -->

<table style="width:100%; margin-top:40px;">
    <tr>
        <td width="70%"></td>
        <td width="30%" style="text-align:center;">
            <strong>Authorized Signatory</strong><br><br>
            ___________________________
        </td>
    </tr>
</table>

@endsection
