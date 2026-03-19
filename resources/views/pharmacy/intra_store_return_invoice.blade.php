@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Intra Store Return Receipt')
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Issue From</strong><td>
                <td width="30%" >: {{@$rows->store_name}}<td>
                <td width="20%" ><strong>Issue To</strong><td>
                <td width="30%" >: Pharmacy<td>
            </tr>
            <tr>
                <td width="20%"><strong>Issue Date</strong><td>
                <td width="30%">: {{@$rows->created_at}}<td>
                <td width="20%"><strong>Issue No</strong><td>
                <td width="30%">: {{@$rows->request_no}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%;">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Sr No</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Item</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Batch</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Exp Date</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Requested Qty</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Amount</strong></td>
        </tr>
        <?php $totalAmount = 0;?>
        @forelse($results as $result)
        <?php $totalAmount += $result->sale_item_amount;?>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">1</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_name}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->batch_no}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->exp_date}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->return_pack_quantity}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong style="float:right;">{{number_format($result->sale_item_amount,2)}}<strong></td>
        </tr>
        @empty
        @endforelse
        <tr>
            <td colspan="4"></td>
            <td><strong>Total </strong></td>
            <td><strong style="float:right;">{{number_format($totalAmount,2)}} </strong></td>
        </tr>
    </table>
    <table style=" width:100%; cellspacing:0;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>User</strong><td>
                <td width="30%" >: {{@strtoupper($rows->created_by_name)}}<td>
            </tr>
        </tbody>
    </table>
    <hr>
    <div>Print Date & Time	:	{{date('d-m-Y h:i:s', time())}}</div>
@endsection()