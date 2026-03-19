@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Direct GRN')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/store_grn_purchase/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
<table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
    <tbody>
        <tr>
            <td width="20%" >GRN No.<td>
            <td width="30%" >: {{@$result->grn_number}}<td>
            <td width="20%" >Chalan Date & Time<td>
            <?php date_default_timezone_set("Asia/Kolkata");   ?>
            <td width="30%" >: {{date("d-m-Y h:i:s A", @$result->timestamp)}}<td>
        </tr>
        <tr>
            <td width="20%" >Invoice Date<td>
            <td width="30%" >: {{@$result->invoice_date}}<td>
            <td width="20%" >Invoice No<td>
            <?php date_default_timezone_set("Asia/Kolkata");   ?>
            <td width="30%" >: {{@$result->invoice_no}}<td>
        </tr>
        <tr>
            <td width="20%" >Vendor<td>
            <td width="30%" >: {{$result->vendor_name}}<td>
            <td width="20%" >Chalan No.<td>
            <td width="30%" >: {{@$result->challan_no}}<td>
        </tr>
        <tr>
            <td width="20%" >Receiver<td>
            <td width="30%" >: {{@$result->receiver_name}}<td>
            <td width="20%" ><td>
            <td width="30%" > <td>
        </tr>
    </tbody>
</table>
<table class="table" style=" width:100%;">
    <thead>
        <tr class="">
            <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Unit </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Model </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Exp Date </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Company </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Req Qty </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Free Qty </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> PTR </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Total  </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Discount</th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Tax % </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Tax Amt </th>
            <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Net Amt </th>
        </tr>
    </thead>
    <tbody>
    @php
        $gross_amt = 0; $discount_amt = 0; $tax_amt = 0; $total_amt = 0;
        $items = DB::table('store_direct_grn_purchase_carts')->where(['grn_number'=>$result->grn_number])->get();
        $i=1;
        
    @endphp
    @foreach($items as $item)
    @php
        $gross_amt += $item->ptr_net_amt;
        $discount_amt += $item->discount_amt;
        $tax_amt += $item->ptr_tax_amt;
        $total_amt += $item->ptr_net_amt - $item->discount_amt;
    @endphp
        <tr class="odd gradeX">
            <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
            <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_unit_name}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->batch_no}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->model_no}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->exp_date}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->company_name}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->rquired_qty}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->free_qty}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->ptr_amt}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($item->ptr_total_amt,2)}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($item->discount_amt,2)}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($item->discount_amt,2)}}</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->tax_id}}%</td>
            <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@$item->ptr_net_amt}}</td>
        </tr>
        @endforeach
    </tbody>
<table>
<br><br>
<table class="table" style="width:100%; float:right;">
    <tbody>
        <tr>
            <td style="width:150px;"><strong></strong> </td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Gross Amount</td>
            <td style="float:right; width:100px;">: 
                <strong style="float:right;">{{number_format($result->total_ptr_amt,2)}}</strong>
            </td>
        </tr>
        <tr>
            <td style="width:150px;"> </td>
            
            <td  style="width:400px;"></td>
            <td style="width:400px;"></td>
            <td style="width:150px;"><strong> Item Wise Discount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($result->item_wise_discount,2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong>User Name</strong> : </td>
            <td>{{ucfirst(Auth()->User()->name)}}</td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>On Bill Discout</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($result->on_bill_discount_in_rupees,2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Extra</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($result->total_extra_amount,2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Round Off Amount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">0.00</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"> </td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Credit Note</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">0.00</strong></td>
        </tr>           
        <tr>
            <td style="width:150px;"></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Payment Type</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{$result->payment_type}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Due Amount</strong></td>
            <td style="width:100px;">: <strong style="float:right;">{{number_format($result->due_amount,2)}}</strong></td>
        </tr>
        <tr>
            <td colspan="3" style="width:900px;"><strong></td>
            <td colspan="2"><strong>Print on : {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </tbody>
<table>
@endsection()