@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', $type.' Invoice')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/storeIndent/'.@$page_data['indent']->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
<table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
    <tbody>
        <tr>
            <td width="20%" >Request No.<td>
            <td width="30%" >: {{@$page_data['indent']->request_no}}<td>
            <td width="20%" >Chalan Date & Time<td>
            <?php date_default_timezone_set("Asia/Kolkata");   ?>
            <td width="30%" >: {{@$page_data['indent']->date_of_request}}<td>
        </tr>
        <tr>
            <td width="20%" >Invoice Date<td>
            <td width="30%" >: {{@$page_data['indent']->created_at}}<td>
            <td width="20%" >Department<td>
            <td width="30%" >: {{$page_data['indent']->intra_store_name}}<td>
        </tr>
        <tr>
            
        </tr>
    </tbody>
</table>
    <table class="table" style=" width:100%;">
        <thead>
            <tr class="">
                <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Unit </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Req. Qty. </th>
                <?php if($type=='indentApproval'){?>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Approve Qty. </th>
                <?php }?>
            </tr>
        </thead>
        <tbody>
        @foreach($page_data['indent_cart'] as $item)
            <?php if($item->request_qty || $item->approve_qty){?>
            <tr class="odd gradeX">
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{++$i}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_unit_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->request_qty}}</td>
                <?php if($type=='indentApproval'){?>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->approve_qty}}</td>
                <?php }?>
                
            </tr>
            <?php }?>
            @endforeach
        </tbody>
    <table>
    <br><br>
    <strong>Remark: </strong> @if($type=='indent') {{ $page_data['indent']->remarks }} @else {{ $page_data['indent']->approve_remarks }} @endif
@endsection()