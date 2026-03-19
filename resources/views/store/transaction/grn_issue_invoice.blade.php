@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
<?php $header_title = ($page_data['row']->issue_type='Direct') ? "Direct Issue" : "Request Against Issue";?>
@section('headerTitle', $header_title)
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/storeIndent/'.@$page_data['row']->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000;">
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
                <td width="20%" >Issue No.<td>
                <td width="30%" >: {{$page_data['row']->request_no}}<td>
                <td width="20%" >Date<td>
                <td width="30%" >: {{$page_data['row']->created_at}}<td>
                
            </tr>
            <tr>
                <td width="20%" >From Department <td>
                <td width="30%" >: Store<td>
                <td width="20%" >To Department<td>
                <td width="30%" >: {{$page_data['row']->intra_store_name}}<td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" >Created By<td>
                <td width="30%" >: {{$page_data['row']->created_by_name}}<td>
            </tr>
        </tbody>
    </table>
    <table class="table" style=" width:100%;">
        <thead>
            <tr class="">
                <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Unit </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch No </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Serial No </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Total Qty. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Issue Qty. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Action </th>
            </tr>
        </thead>
        <tbody>
        @foreach($page_data['results'] as $item)
        
            <tr class="odd gradeX">
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{++$i}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_unit_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->batch_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{get_store_grn_batch_by_batch_no($item->batch_no)->sr_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->total_quantity}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->request_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
                <?php if(get_store_item_master_by_id($item->item_id)->assets_status=='applicable'){?>
                <a href="{{url('store/transaction/intra-store/'.$item->id.'/item-qr-code-invoice')}}" target="blank">Print</a><?php }?>
                </td>
            </tr>
            @endforeach
        </tbody>
    <table>
    <br><br>
    <strong>Remark</strong>: {{ $page_data['row']->remarks }}
@endsection()