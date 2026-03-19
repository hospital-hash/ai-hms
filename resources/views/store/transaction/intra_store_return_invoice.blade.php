@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Intra Store Return Invoice')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/store_intra_store_return/'.@$page_data['row']->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
        <tbody>
            
            <tr>
                <td width="20%" >Return No<td>
                <td width="30%" >: {{$page_data['row']->return_no}}<td>
                <td width="20%" >Date<td>
                <td width="30%" >: {{$page_data['row']->created_at}}<td>
                
            </tr>
            <tr>
                <td width="20%" >From Department<td>
                <td width="30%" >: {{$page_data['row']->from_depatment_name}}<td>
                <td width="20%" >To Department<td>
                <td width="30%" >: Store<td>
            </tr>
            <tr>
                <td width="20%" > <td>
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
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch No </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Quantity </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Return Qty </th>
            </tr>
        </thead>
        <tbody>
        @foreach($page_data['carts'] as $carts)
        
            <tr class="odd gradeX">
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$carts->item_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$carts->unit_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$carts->batch_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{get_store_grn_batch_by_batch_no($carts->batch_no)->sr_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$carts->total_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$carts->return_qty}}</td>
            </tr>
            @endforeach
        </tbody>
    <table>
@endsection()