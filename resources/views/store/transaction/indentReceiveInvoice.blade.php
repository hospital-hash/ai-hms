@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Indent Receive Invoice')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/storeIndentReceive/'.$page_data['indentRec']->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
            <tbody>
                <tr>
                    <td width="20%" >Date of Request.<td>
                    <td width="30%" >: {{$page_data['indentRec']->date_of_request}}<td>
                    <td width="20%" >Date of Receive<td>
                    <td width="30%" >: {{$page_data['indentRec']->created_at}}<td>
                    
                </tr>
                <tr>
                    <td width="20%" >PR No.<td>
                    <td width="30%" >: {{$page_data['indentRec']->indent_pr_no}}<td>
                    <td width="20%" >Receive No.<td>
                    <td width="30%" >: {{$page_data['indentRec']->receive_no}}<td>
                </tr>
                <tr>
                    <td width="20%" > Department<td>
                    <td width="30%" >: {{$page_data['indentRec']->store_name}}<td>
                    <td width="20%" >Created By<td>
                    <td width="30%" >: {{$page_data['indentRec']->created_by_name}}<td>
                </tr>
            </tbody>
        </table>
        <table class="table" style=" width:100%;">
            <thead>
                <tr class="">
                    <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch No </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Qty </th>
                </tr>
            </thead>
            <tbody>
            @foreach($page_data['indentRecCart'] as $item)
            
                <tr class="odd gradeX">
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{++$i}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->item_name}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->batch_no}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$item->receive_qty}}</td>
                </tr>
                @endforeach
            </tbody>
        <table>
        @endsection()