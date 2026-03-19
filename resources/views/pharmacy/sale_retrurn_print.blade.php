@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Sale Return Invoice')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/sale_return/'.$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0); ?>
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
            <tbody>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" >Date & Time<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{@$result->created_at}}<td>
                </tr>
                <tr>
                    <td width="20%" >Bill No.<td>
                    <td width="30%" >: {{substr($ph_sale->receipt_no,0,9).$ph_sale->id}}   <td>
                    <td width="20%" >Date & Time<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{substr($result->sale_return_receipt_no,0,12).$result->id}}<td>
                </tr>
                <tr>
                    <td width="20%" >Patient Name<td>
                    <td width="30%" >: {{ucfirst(@$result->patient_name)}}<td>
                    <td width="20%" >ID<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{@$result->member_code}}<td>
                </tr>
                <tr>
                    <td width="20%" >Doctor<td>
                    <td width="30%" >: Dr. <?php if($result->doctor_code!="SELF"){?>{{ucwords(get_member_by_code(@$result->doctor_code)->first_name.' '.get_member_by_code(@$result->doctor_code)->middle_name.' '.get_member_by_code(@$result->doctor_code)->last_name)}}<?php }else{echo 'SELF';}?><td>
                    <td width="20%" >Mobile<td>
                    <td width="30%" >: +91-{{ucfirst(@$result->mobile_no)}}<td>
                </tr>
                <tr>
                    <td width="20%" >Address<td>
                    <td width="30%" >: {{ucfirst(@$result->address)}}<td>
                    <td width="20%" >Credit Company<td>
                    <td width="30%" >: <td>
                </tr>
                <tr>
                    <td width="20%" >Age/ Sex<td>
                    <td width="30%" >: {{@get_patient_by_patient_code(@$result->member_code)->age}} Years / {{@get_gender_by_id(get_patient_by_patient_code(@$result->member_code)->gender_id)->name}}<td>
                    <td width="20%" >Credit By<td>
                    <td width="30%" > {{ucfirst(@$result->created_by_name)}}<td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
        
            </tbody>
        </table>
        <table class="table" style=" width:100%;">
            <thead>
                <tr class="">
                    <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item - UOM - Manufacturer </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> HSN Code </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Exp Date </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;">Qty </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Rate </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Total </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Discount </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> TAX Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGST%</th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGT Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST% </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Amount₹ </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $i=1;
                    $ptr = 0;
                    $total = 0;
                    $discount = 0;
                    $tax_amt = 0;
                    $cgst_amt = 0;
                    $grn_carts = DB::table('ph_sale_return_carts')->where(['sale_return_receipt_no'=>$result->sale_return_receipt_no,'sale_receipt_no'=>$result->sale_receipt_no])->get();
                    foreach($grn_carts as $grn_cart){
                        $sale_return = DB::table('ph_sale_returns')->where(['sale_return_receipt_no'=>$grn_cart->sale_return_receipt_no])->first();
                    $discount_amt = 0;
                    if($grn_cart->discount_amount==0)
                    {
                        if($sale_return->discount_type=='percent')
                        {
                            $discount_amt = ($grn_cart->sale_item_amount * $sale_return->discount_type_amt) / 100;
                        }
                        if($sale_return->discount_type=='fixed')
                        {
                            $discount_amt = $sale_return->sale_item_amount - $sale_return->discount_type_amt;
                        }
                        
                    }
                    else
                    {
                        $discount_amt = $grn_cart->discount_amount;
                    }
                    $base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
                    $ptr += $grn_cart->item_ptr;
                    $total += $grn_cart->item_amount;
                    $tax_amt += $grn_cart->item_amount;
                    $cgst_amt += $base_price * $grn_cart->item_cgst /100;
                    $company_id = @get_ph_item_master($grn_cart->item_id)->company_id;
                    
                    $total_discount += $discount_amt;
                ?>
                <tr class="odd gradeX">
                    <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
                    {{@get_ph_item_master($grn_cart->item_id)->name}} - 
                    1x{{@get_ph_item_master($grn_cart->item_id)->unit}} - 
                    {{@get_ph_company_masters($company_id)->company_name}}
                    </td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@get_ph_item_master($grn_cart->item_id)->hns_code}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->batch_no}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->exp_date}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><?php echo $grn_cart->return_loose_qty;?> </td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->item_mrp,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->sale_item_amount,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($discount_amt,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->sale_tax_amt,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->item_sgst,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format(($grn_cart->sale_tax_amt/2),2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->item_cgst,2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format(($grn_cart->sale_tax_amt/2),2)}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{number_format($grn_cart->sale_item_amount,2)}}</td>
                </tr>
                <?php }?>
            </tbody>
        </table>
        <br><br>
        <table class="table" style="width:100%; float:right;">
            <tbody>
                <tr>
                    <td style="width:150px;"><strong>Bill Status</strong> : </td>
                    <td>Paid</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Gross Amount</strong></td>
                    <td style="float:right; width:100px;">:<strong style="float:right;"> 
                        <strong style="float:right;">{{number_format($gross_amt = $result->base_price,2)}}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>Amount in Words</strong> : </td>
                    <?php $net_amt = $result->payable_amount + $result->tax_amount;?>
                    <td  style="width:400px;">{{convertnumberTowords(round($gross_amt - $total_discount))}} RUPEES ONLY.</td>
                    <td style="width:400px;"></td>
                    <td style="width:150px;"><strong> Discount Amount</strong></td>
                    <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($total_discount,2)}}</strong></td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>User Name</strong> : </td>
                    <td>{{ucfirst(Auth()->User()->name)}}</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Tax Amount</strong></td>
                    <td style="float:right; width:100px;">: <strong style="float:right;">{{$tax_amt = number_format($result->tax_amount,2)}}</strong></td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong><?php if(@$result->remarks){?>Remarks</strong> : <?php }?></td>
                    <td><?php if(@$result->remarks){?>{{$result->remarks}}<?php }?></td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Round Off Amount</strong></td>
                    <td style="float:right; width:100px;">: <strong style="float:right;"><?php if(round($total_base - intval($total_base))>0.49){ echo '+';}else{echo '-';}?>{{round($gross_amt - floor($gross_amt), 2)}}</strong></td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>Location</strong> : </td>
                    <td>Pharmacy 1</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Refund Amount</strong></td>
                    <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format(($result->paid_amt - $total_discount),2)}}</strong></td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>Bill Type</strong> : </td>
                    <td>{{$result->payment_mode}}</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong></strong></td>
                    <td style="float:right; width:100px;">: </td>
                </tr>
                <tr>
                    <td colspan="6" style="width:900px;"><strong>AFTER FINAL BILL GENERATION NO PHARMACY ITEM WILL BE RETURNED.</strong></td>
                    <!-- <td></td>
                    <td style="width:900px;"></td> -->
                    <!-- <td style="width:150px;">Due Amount</td>
                    <td style="float:right; width:100px;">: 0.00</td> -->
                </tr>
                <tr>
                    <td colspan="3" style="width:900px;"></td>
                    <td colspan="2"><strong>Print on : {{date("d-m-Y h:i:s A")}}</strong></td>
                </tr>
            </tbody>
        <table>
@endsection()