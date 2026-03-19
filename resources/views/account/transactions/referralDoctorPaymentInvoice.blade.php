@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', ' Payment Reciept')
<?php $qr_code_path = '';// url(website_setting()->assets.'/qr_code/opd_packages/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php 
    error_reporting(0);

?>

    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Receipt No</strong>.<td>
                <td width="30%" >{{$result->receipt_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{@$result->created_at}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Doctor Name</strong><td>
                <td width="30%" >: {{get_referral_by_masters($carts[0]->referral_master_id)->name}}<td>
                <td width="20%" ><strong>Doctor Mobile</strong><td>
                <td width="30%" >: {{get_referral_by_masters($carts[0]->referral_master_id)->mobile}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>PRO Name</strong><td>
                <td width="30%" >: {{get_marketing_pro_master_by_id($carts[0]->pro_member_id)->name}}<td>
                <td width="20%" ><strong>Created By</strong><td>
                <td width="30%" >: {{$result->created_by_name}}<td>
            </tr>
            <?php if($result->payment_mode=='online'){?>
            <tr>
                <td width="10%"><strong>Bank Name</strong><td>
                <td width="45%">: {{get_bank_master_by_id($result->bank_id)->name}} <td>
                <td width="25%"><strong>IFSC Code</strong><td>
                <td width="25%">: {{$result->ifsc_code}}<td>
            </tr>
            <?php }?>
            <tr>
                <td width="10%"><strong>Debit</strong><td>
                <td width="45%">: ........................................................................................<td>
                <td width="25%"><strong>A/C</strong><td>
                <td width="25%">: {{get_marketing_pro_master_by_id($carts[0]->pro_member_id)->account_no}}<td>
            </tr>
            <tr>
                <td width="10%"><strong>Payment Mode</strong><td>
                <td width="45%">: {{$result->payment_mode}}<td>
            </tr>
            
        </tbody>
    </table>
    <table style="border: 1px solid black; border-collapse: collapse; width:100%">
        <tr>
            <th colspan="3" style="border: 1px solid black; border-collapse: collapse;">PARTICULARS</th>
            <th style="border: 1px solid black; border-collapse: collapse;">Rs.</th> 
        </tr>
        <?php $totalAmount = 0;
            foreach($carts as $cart){
                $totalAmount += $cart->total_commission_amt;
        ?>
        <tr>
            <td style="border: 1px solid black; border-collapse: collapse;">{{$cart->uhid}}</td>
            <td style="border: 1px solid black; border-collapse: collapse;"><span style = "text-transform:uppercase;">{{$cart->ipid_opid}}</span></td>
            <td style="border: 1px solid black; border-collapse: collapse;">
                {{get_patient_selected_row_by_patient_code($cart->uhid)->title}}
                {{get_patient_selected_row_by_patient_code($cart->uhid)->first_name}}
                {{get_patient_selected_row_by_patient_code($cart->uhid)->middle_name}}
                {{get_patient_selected_row_by_patient_code($cart->uhid)->last_name}}
            </td>
            <td style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($cart->total_commission_amt,2)}}</td>
        </tr>
        <?php }?>
        <tr>
            <th colspan="3" style="border: 1px solid black; border-collapse: collapse;"><strong style = "text-transform:uppercase; float:right;">Total</strong></th>
            <th style="border: 1px solid black; border-collapse: collapse;" align="right">{{number_format($totalAmount,2)}}</th>
        </tr>
    </table>
    <br /><br /><br />
    <table class="table">
        <thead>
            <tr>
                <th scope="col" align="left">Signature Of Payee</th>
                <th scope="col"></th>
                <th scope="col">Signature Of Receiver</th>
                <th scope="col" align="right"></th>
            </tr>
            <tr>
                <th scope="col" align="left">....................................</th>
                <th scope="col"></th>
                <th scope="col">....................................</th>
                <th scope="col" align="right"></th>
            </tr>
        </thead>
    </table>
    
@endsection()
