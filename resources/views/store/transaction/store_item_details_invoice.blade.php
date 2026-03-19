@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Item Details')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$page_data['row']->qr_qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
            <tbody>
                <tr>
                    <td width="20%" >Item name<td>
                    <td width="30%" >: {{$page_data['row']->cart_item_name}}<td>
                    <td width="20%" >Batch<td>
                    <td width="30%" >: {{$page_data['row']->cart_batch_no}}<td>
                    
                </tr>
                <tr>
                    <td width="20%" >Model<td>
                    <td width="30%" >: {{$page_data['row']->batch_model_no}}<td>
                    <td width="20%" >Serial No<td>
                    <td width="30%" >: {{$page_data['row']->batch_sr_no}}<td>
                    
                </tr>
                <tr>
                    <td width="20%" >Issue date<td>
                    <td width="30%" >: {{$page_data['row']->qr_created_at}}<td>
                    <td width="20%" > Expiry date<td>
                    <td width="30%" >: {{$page_data['row']->batch_exp_date}}<td>
                </tr>
                <tr>
                    <td width="20%" >Issue Department<td>
                    <td width="30%" >: {{$page_data['row']->intra_store_name}}<td>
                    <td width="20%" >Issue Code<td>
                    <td width="30%" >: {{$page_data['row']->qr_issue_code}}<td>
                </tr>
                <tr>
                    <td width="20%" >Brand<td>
                    <td width="30%" >: {{$page_data['row']->batch_company_name}}<td>
                </tr>
            </tbody>
        </table>
        @endsection()