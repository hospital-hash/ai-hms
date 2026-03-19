@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', ucfirst(@$type).' Expense')
<?php $qr_code_path = '';// url(website_setting()->assets.'/qr_code/opd_packages/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Voucher No</strong><td>
                <td width="30%" >{{$page_data['expense']->voucher_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{$page_data['expense']->created_at}}<td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><strong>User</strong><td>
                <td width="30%" >: {{$page_data['expense']->created_by_name}}<td>
            </tr>
          
            <tr>
                <td width="10%"><strong>Debit</strong><td>
                <td width="45%">: {{$page_data['expense']->expense_head_name}}<td>
                <td width="25%"><strong>A/C</strong><td>
                <td width="45%">: {{$page_data['expense']->account_no}}<td>
            </tr>
        </tbody>
    </table>
    <table style="border: 1px solid black; border-collapse: collapse; width:100%">
        <tr>
            <th style="border: 1px solid black; border-collapse: collapse;">PARTICULARS</th>
            <th style="border: 1px solid black; border-collapse: collapse;">Rs.</th> 
            <th style="border: 1px solid black; border-collapse: collapse;">P.</th>
        </tr>
        
        <tr>
            <td style="border: 1px solid black; border-collapse: collapse;"><span style = "text-transform:uppercase;">{{$page_data['expense']->narration}}</span></td>
            <td style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($page_data['expense']->amount,2)}}</td>
            <td style="border: 1px solid black; border-collapse: collapse;" align="right">0.00</td>
        </tr>
        <tr>
            <th style="border: 1px solid black; border-collapse: collapse;"><strong style = "text-transform:uppercase; float:right;">Total</strong></th>
            <th style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($page_data['expense']->amount,2)}}</th>
            <th style="border: 1px solid black; border-collapse: collapse;" align="right">0.00</th>
        </tr>
    </table>
    <br />
    <table class="table" style="margin-top:50px;">
        <thead>
            <tr>
                <th scope="col" align="left">Signature Of Payee</th>
                <th scope="col"></th>
                <th scope="col"></th>
                <th scope="col" align="right">Payment Authorised By</th>
            </tr>
            <tr>
                <th scope="col" align="left">....................................</th>
                <th scope="col"></th>
                <th scope="col"></th>
                <th scope="col" align="right">.........................................</th>
            </tr>
        </thead>
    </table>
@endsection()