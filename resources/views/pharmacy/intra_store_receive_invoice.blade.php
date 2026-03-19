@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Intra Store Receive')
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Issue From</strong><td>
                <td width="30%" >: {{@$rows->to_department_name}}<td>
                <td width="20%" ><strong>Issue To</strong><td>
                <td width="30%" >: Pharmacy<td>
            </tr>
            <tr>
                <td width="20%"><strong>Issue Date</strong><td>
                <td width="30%">: {{@$rows->created_at}}<td>
                <td width="20%"><strong>Issue No</strong><td>
                <td width="30%">: {{@$rows->issue_no}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%;">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Sr No</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Item</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Batch</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Exp Date</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Receive Qty</strong></td>
            <!-- <td style="border-right: 1px solid; border-bottom: 1px solid; border-top: 1px solid;"><strong>Amount</strong></td> -->
        </tr>
        <?php $totalAmount = 0;?>
        @forelse($results as $result)
        <?php $totalAmount += $result->sale_item_amount;?>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{++$i}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_name}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->batch_no}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->exp_date}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->loose}}</td>
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong style="float:right;">{{number_format($result->sale_item_amount,2)}}<strong></td> -->
        </tr>
        @empty
        @endforelse
    </table>
    <table style=" width:100%; cellspacing:0;">
        <tbody>        
            <tr>
                <td width="50%" ><strong>User : {{@strtoupper($rows->created_by_name)}}</strong><td>
                <td width="30%" ><td>
            </tr>
        </tbody>
    </table>
    <hr>
    <div>Print Date & Time	:	{{date('d-m-Y h:i:s', time())}}</div>
@endsection()