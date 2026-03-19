@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Issue Against Request')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/storeIndent/'.@$page_data['indent']->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
<table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
    <tbody>
        <tr>
            <td width="20%" >Request No.<td>
            <td width="30%" >: {{@$page_data['indent']->request_no}}<td>
            <td width="20%" >Issue Date & Time<td>
            <?php date_default_timezone_set("Asia/Kolkata");   ?>
            <td width="30%" >: {{date('Y-m-d h:i:s', $page_data['indent']->issue_date)}}<td>
        </tr>
        <tr>
            <td width="20%" >Request Date<td>
            <td width="30%" >: {{@$page_data['indent']->created_at}}<td>
            <td width="20%" >Department<td>
            <td width="30%" >: {{$page_data['indent']->intra_store_name}}<td>
        </tr>
        <tr>
            <td width="20%" >Remarks<td>
            <td width="30%" >: {{@$page_data['indent']->remarks}}<td>
            <td width="20%" ><td>
            <td width="30%" ><td>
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
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch No </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Serial No </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Unit </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Req. Qty. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Approve Qty. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Issue Qty. </th>
                <!-- <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Pending Qty. </th> -->
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Action </th>
            </tr>
        </thead>
        <tbody>
        @foreach($page_data['indent_cart'] as $item)
        <?php $batch = get_store_grn_batch_by_batch_no($item->batch_no); ?>
        
            <tr class="odd gradeX">
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{++$i}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->batch_no}}</td>
                
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$batch->sr_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$batch->item_unit_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->request_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->approve_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->issue_quantity}}</td>
                <!-- <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->request_qty - $item->issue_quantity}}</td> -->
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
                <?php if(get_store_item_master_by_id($item->item_id)->assets_status=='applicable'){?>
                <a href="{{url('store/transaction/intra-store/'.$item->id.'/item-qr-code-invoice')}}" target="blank">Print</a><?php }?>
                </td>
            </tr>
            @endforeach
        </tbody>
    <table>
    <br><br>
    <strong>Remark: </strong>{{ $page_data['indent']->remarks }}
@endsection()