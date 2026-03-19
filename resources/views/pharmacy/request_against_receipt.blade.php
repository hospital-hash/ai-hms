@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Request Againest Issue Invoice')

<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="25%" ><strong>Requisition No</strong><td>
                <td width="25%" >: {{@$rows->requisition_no}}<td>
                <td width="25%" ><strong style="float:right;">Date</strong><td>
                <td width="25%" >: <span style="float:right;">{{@$rows->created_at}}</span><td>
            </tr>
            <tr>
                <td width="25%"><strong>Intra Store</strong><td>
                <td width="25%">: {{@$rows->to_department_name}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%;">
        <tr><td colspan="11" style="border-right: 1px solid; border-bottom: 2px solid;">Payments Details</td></tr>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Sr No</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Item</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Batch No</strong></td>
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>PTR</strong></td> -->
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>MRP</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Total Amt</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Category</strong></td>
             <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Unit</strong></td> 
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Request Qty</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Issue Qty</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Pending Qty</strong></td>
        </tr>
        @forelse($results as $result)
        @if($result->item_name)
        <?php 
            $total_request_loose_qty = number_format($result->req_strip*$result->item_unit);
            $total_issue_loose_qty = number_format($result->pack_qty*$result->item_unit);
            $total_ptr_price =  $result->ptr*$result->pack_qty;
            if($result->scheme_type=='percent')
            {
                $scheme_amt = ($result->scheme_type_amt*$total_ptr_price)/100;
            }
            if($result->scheme_type=='fixed')
            {
                $scheme_amt = $result->scheme_type_amt;
            }
            $total_amt += $total_ptr_price; 
            $total_scheme_amt += $scheme_amt;
            $request_pack_qty = $result->req_loose/$result->item_unit;
            $issue_pack_qty = $result->loose/$result->item_unit;
            $pending_pack_qty = $request_pack_qty - $issue_pack_qty;
            
        ?>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{++$i}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_name}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->batch_no}}</td>
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->ptr}}</td> -->
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->mrp}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{$total_ptr_price + $scheme_amt}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_category}}</td>
             <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->item_unit}}</td> 
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$request_pack_qty}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$issue_pack_qty}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$pending_pack_qty}}</td>
        </tr>
        @endif
        @empty

        @endforelse
        <!-- <tr>
            <td colspan="6"></td>
            <td><strong style="float:right;">Total</strong></td>
            <td><strong style="float:right;">: {{round(($total_amt + $total_scheme_amt))}}.00</strong></td>
        </tr> -->
        <!-- <tr>
            <td colspan="7"></td>
            <td>Scheme Amount</td>
            <td><span style="float:right;">{{number_format($total_scheme_amt,2)}}</span></td>
        </tr>
        <tr>
            <td colspan="7"></td>
            <td>Net Amount</td>
            <td><span style="float:right;">{{number_format(($total_amt + $total_scheme_amt),2)}}</span></td>
        </tr> -->
    </table>
    <table style=" width:100%; cellspacing:0;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Request By</strong><td>
                <td width="30%" >: {{@$rows->created_by_name}}<td>
                <td width="20%" >
                    <?php if($rows->purpose_of_request){?>
                    <strong style="float:rigth;">Purpose of Request</strong>
                    <?php }?>
                <td>
                <td width="30%" >: {{@$rows->purpose_of_request}}<td>
            </tr>
            <!-- <tr>
                <td width="20%"><strong>Remarks</strong><td>
                <td width="30%">: {{@$rows->remarks}}<td>
                <td width="20%"><strong>Status</strong><td>
                <td width="30%">: {{(@$rows->status==1)? 'Verified':'Cancelled'}}<td>
            </tr> -->
        </tbody>
    </table>
    <hr>
    <div>Print Date & Time	:	{{date('d-m-Y h:i:s', time())}}</div>
    <div style="float:right;"><strong>Total Bill Amount</strong>	:	{{round(($total_amt + $total_scheme_amt))}}.00</div>
@endsection()