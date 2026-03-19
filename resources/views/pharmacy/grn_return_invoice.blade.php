@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Grn Return')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/grn_return/'.$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0); ?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
        <tbody>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><strong>Purchase GRN No</strong>.<td>
                <td width="30%" >: {{@$result->purhase_receipt_no}}<td>
                <td width="20%" ><strong>Return GRN No</strong>.<td>
                <td width="30%" >: {{@$result->return_receipt_no}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Vendor Name</strong><td>
                <td width="30%" >: {{ucfirst(@get_ph_vendor_master($result->vendor_id)->name)}}<td>
                <td width="20%" ><strong>Party to Return</strong><td>
                <td width="30%" >: {{ucfirst(@get_ph_vendor_master($result->party_to_return_id)->name)}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Date &</strong> Time<td>
                <?php date_default_timezone_set("Asia/Kolkata");   ?>
                <td width="30%" >: {{@$result->created_at}}<td>
                <td width="20%" ><strong>Party GST</strong><td>
                <td width="30%" >: {{@get_ph_vendor_master($result->party_to_return_id)->gst_no}}<td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
    
        </tbody>
    </table>
    <table class="table" style=" width:100%;">
        <thead>
            <tr class="">
                <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item / HSN Code	 </th>
                <!-- <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Manufacturer's Name </th> -->
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> UOM </th>
                <!-- <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Category </th> -->
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Exp Date </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;">MRP </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sale Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Ret Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Ret Fr Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> PTR </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Dis% </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Base </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGST Rs.</th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGT Amt. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Amt. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> IGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> IGST Amt. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Amount₹ </th>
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
                $grn_carts = DB::table('ph_grn_return_carts')->where('return_receipt_no',$result->return_receipt_no)->get();
                foreach($grn_carts as $grn_cart){
                $base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
                $ptr += $grn_cart->item_ptr;
                $total += $grn_cart->item_amount;
                $discount += $grn_cart->discount_amount;
                $tax_amt += $grn_cart->item_amount;
                $cgst_amt += $base_price * $grn_cart->item_cgst /100;
                $company_id = @get_ph_item_master($grn_cart->item_id)->company_id;
            ?>
            <tr class="odd gradeX">
                <td nowrap style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@$grn_cart->item_name}}<br>{{@get_ph_item_master($grn_cart->item_id)->hns_code}}</td>
                <!-- <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@get_ph_company_masters($company_id)->company_name}}</td> -->
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">1x{{@get_ph_item_master($grn_cart->item_id)->unit}}</td>
                <!-- <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_category}}</td> -->
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->batch_no}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->exp_date}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_mrp}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sale_rs}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->return_item_grn_qty}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->return_item_fr_qty}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_ptr}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> {{$grn_cart->discount_percent}}%</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_base, 2)}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sgst}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt/2, 2)}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_cgst}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt/2, 2)}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_igst,2)}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt,2)}}</td>
                <td nowrap style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_amount,2)}}</td>
            </tr>
            <?php }?>
        </tbody>
    <table>
    <br><br>
    
@endsection()