@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Intra Store Requestion Receipt')
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Requisition No</strong><td>
                <td width="30%" >: {{@$rows->requisition_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{@$rows->created_at}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>Intra Store</strong><td>
                <td width="30%">: {{@$rows->intra_store_name}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%;">
        <tr><td colspan="7" style="border-right: 1px solid; border-bottom: 2px solid;">Payments Details</td></tr>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Sr No</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Item</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Category</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Batch No</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Unit</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Requested Qty</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Loose Qty</strong></td>
        </tr>
        @forelse($results as $result)
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{++$i}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_name}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_category}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->batch_no}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_unit}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->req_pack_quantity}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->req_loose_quantity}}</td>
        </tr>
        @empty

        @endforelse
    </table>
    <table style=" width:100%; cellspacing:0;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Request By</strong><td>
                <td width="30%" >: {{@$rows->user_name}}<td>
                <td width="20%" ><strong>Purpose of Request</strong><td>
                <td width="30%" >: {{@$rows->purpose_of_request}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>Remarks</strong><td>
                <td width="30%">: {{@$rows->remarks}}<td>
            </tr>
        </tbody>
    </table>
    <hr>
    <div>Print Date & Time	:	{{date('d-m-Y h:i:s', time())}}</div>
@endsection()