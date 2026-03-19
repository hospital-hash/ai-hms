@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Payment Voucher')
<?php $qr_code_path = '';// url(website_setting()->assets.'/qr_code/opd_packages/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Voucher No</strong><td>
                <td width="30%" >{{$page_data['row']->account_bill_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{date('Y-m-d h:i:s', $page_data['row']->account_time_stmp)}}<td>
            </tr>
            <tr>
                <td width="10%"><strong>Debit</strong><td>
                <td width="25%">: Doctor Share<td>
                <td width="20%" ><strong>User</strong><td>
                <td width="30%" >: {{$page_data['row']->account_user_name}}<td>
            </tr>
          
            <tr>
                <td width="25%"><strong>Payment Mode</strong><td>
                <td width="25%">: {{$page_data['row']->payment_mode}}<td>
                <td width="25%"><strong>Bank Name</strong><td>
                <td width="25%">: {{get_bank_master_by_id($page_data['row']->bank_id)->name}}<td>
            </tr>
            <tr>
                <td width="25%"><strong>Issue Date</strong><td>
                <td width="25%">: {{$page_data['row']->cheque_date}}<td>
                <td width="25%"><strong>Check No</strong><td>
                <td width="25%">: {{$page_data['row']->check_number}}<td>
            </tr>
        </tbody>
    </table>
    @php
        $net_incentive_amt = $page_data['row']->total_free_patient_commission_amt + $page_data['row']->total_commission_amount;
        $tds_on_net_incentive = ($net_incentive_amt * $page_data['row']->tds_percent)/100;
        $net_incentive_after_tds = $net_incentive_amt - $tds_on_net_incentive;
    @endphp
    <table style="border: 1px solid black; border-collapse: collapse; width:100%">
        <tr>
            <th style="border: 1px solid black; border-collapse: collapse;">PARTICULARS</th>
            <th style="border: 1px solid black; border-collapse: collapse;">Rs.</th> 
            <th style="border: 1px solid black; border-collapse: collapse;">P.</th>
        </tr>
        
        <tr>
            <td style="border: 1px solid black; border-collapse: collapse;"><span style = "text-transform:uppercase;">Dr. {{$page_data['row']->doctor_name}}</span></td>
            <td style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($net_incentive_after_tds,2)}}</td>
            <td style="border: 1px solid black; border-collapse: collapse;" align="right">0.00</td>
        </tr>
        <tr>
            <th style="border: 1px solid black; border-collapse: collapse;"><strong style = "text-transform:uppercase; float:right;">Total</strong></th>
            <th style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($net_incentive_after_tds,2)}}</th>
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