@extends('layouts/invoice_master')
@section('body_container')
<?php error_reporting(0);?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
        <tbody>
            <tr>
                <td colspan="5" style=" border-bottom:1px solid #000000;">
                    <div class="logo-sec">
                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/receipt_header.png"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td colspan="2"  style=" border-bottom:1px solid #000000;">
                    
                </td>
            </tr>
            <tr>
                
                <td colspan="7" align="center" style="border-bottom:1px solid #000000;"><span style="font-size:30px;">Purchase Requisition</span><td>
                
            </tr>
            <tr>
                <td width="16%"><strong>Intra Store: </strong></td>
                <td width="16%"><strong>{{$page_data['row']->intra_store_name}}</strong></td>
                <td width="16%"><strong>PR No:</strong></td>
                <td width="16%"><strong>{{$page_data['row']->pr_no}}</strong></td>
                <td width="16%"><strong>Date:</strong></td>
                <td width="20%"><strong>{{$page_data['row']->request_date}}</strong></td>
            </tr>
        </tbody>
    </table>
    <table class="table" style=" width:100%;">
        <thead>
            <tr class="">
                <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item Code	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Stock Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;">Reason for Request	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Last Purchase Date </th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($page_data['results'] as $result){
                    $last_purchase = DB::table('store_direct_grn_purchase_carts')->where(['item_id'=>$result->item_id])->first();
            ?>
            <tr class="odd gradeX">
                <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{++$i}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
                {{$result->item_name}}
                </td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$result->item_code}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$result->stock_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$result->request_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$result->request_reason}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$last_purchase->created_at}}</td>
            </tr>
            <?php }?>
            <tr>
                <td><strong>Created By: </strong></td>
                <td><strong> {{$page_data['row']->created_by_name}}</strong></td>
                <td></td>
                <td></td>
                <td></td>
                <td><strong>Remarks: </strong></td>
                <td><strong> {{$page_data['row']->remarks}}</strong></td>
            </tr>
        </tbody>
    <table>
 
@endsection()