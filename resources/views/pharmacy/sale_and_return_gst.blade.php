@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); //echo $post_data['to_date'];  dd($post_data); ?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Select Type 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="transaction_type">
                                                <option value="all">All</option>
                                                <option value="sale">Sale</option>
                                                <option value="sale_return">Sale Return</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Receipt No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="receipt_no" value="<?php echo @$post_data['receipt_no'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Patient ID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="member_code" value="<?php echo @$post_data['member_code'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	HSN Code
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="hsn_code" value="<?php echo @$post_data['hsn_code'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" class="form-control" name="department_id" value="" readonly>
                                            <input type="text" class="form-control" value="<?php echo "Pharmacy";?>" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Sch Drug
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="schedule_drug_id">
                                                <option value="">Select One</option>
                                                <?php $sch_drugs = DB::table('ph_schedule_drugs')->get();
                                                    foreach($sch_drugs as $sch_drug){?>
                                                <option value="{{$sch_drug->id}}">{{$sch_drug->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Item Name   
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control sale_item_name" value="<?php if(@$post_data['sale_item_name']){ echo @$post_data['sale_item_name'];}?>">
                                            <input type="hidden"  name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="<?php if(@$post_data['item_id']){ echo @$post_data['item_id'];}?>" >
                                            <span class="show_items_name">

                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	SGST
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="sgst">
                                            <option value="">Select One</option>
                                            <?php $sgsts = DB::table('ph_sales_carts')->select('item_sgst')->groupBy('item_sgst')->get();
                                                foreach($sgsts as $sgst){?>
                                            <option value="{{$sgst->item_sgst}}" <?php if($sgst->item_sgst==$post_data['sgst']){?> selected <?php } ?> >{{$sgst->item_sgst}}</option>
                                            <?php }?>
                                        </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	CGST
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="cgst">
                                            <option value="">Select One</option>
                                                <?php $cgsts = DB::table('ph_sales_carts')->select('item_cgst')->groupBy('item_cgst')->get();
                                                    foreach($cgsts as $cgst){?>
                                                <option value="{{$cgst->item_cgst}}" <?php if($cgst->item_cgst==$post_data['cgst']){?> selected<?php } ?>>{{$cgst->item_cgst}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row ">

                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
                            <div id="excel_export_data">
                                <?php if($post_data){?>
                                <div class="row">
                                    <div class="form-group row">
                                        <?php
                                            foreach($post_data as $key => $data){
                                                if($key!='_token' && $data!=''){
                                        ?>
                                        <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  value="{{$data}}" readonly>
                                        </div> 
                                            <?php } } ?>
                                    </div>
                                </div>
                                <?php }?>
                                <?php if(count($results)>0){?>
                                <h6>Sale GST</h6>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap>Bill No	</th>
                                                <th nowrap>Receipt No	</th>
                                                <th nowrap> Name	 </th>
                                                <!-- <th nowrap> Particulars </th> -->
                                                <th nowrap> ID </th>
                                                <th nowrap> Receipt Date </th>
                                                <th nowrap> Department	 </th>
                                                <th nowrap> Particulars	 </th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Drug </th>
                                                <th nowrap> HSN 	 </th>
                                                <th nowrap> Batch No	</th>
                                                <th nowrap> Expiry </th>
                                                <th nowrap> Qty </th>
                                                <th nowrap> Pack PTR</th>
                                                <th nowrap> Lose PTR</th>
                                                <th nowrap> MRP	 </th>
                                                <th nowrap> Total	</th>
                                                <th nowrap> Dist </th>
                                                <th nowrap> Tax amt. </th>
                                                <th nowrap> cgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> sgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> igst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> Loose Amt </th>
                                            </tr>
                                        </thead>
                                        <tbody style="font-size: 12px;">
                                            <?php 
                                                $j=1; 
                                                if(count($results)>0)
                                                {
                                                    error_reporting(0);
                                                    $total_rate = 0; $total_amt = 0; $total_dis = 0; $tax_amt = 0; $cgst_amt = 0; $sgst_amt = 0; $igst_amt=0; $net_amt = 0;
                                                    $totalSalePtr = 0; $totalSaleQty = 0;
                                                    foreach($results as $grn_cart)
                                                    {
                                                        $cgst_tax_percent = $grn_cart['cgst'];
                                                        $cgst_tax_amount = ($grn_cart['total_amount'] * $cgst_tax_percent) /100;
                                                        $sgst_tax_percent = $grn_cart['sgst'];
                                                        $sgst_tax_amount = ($grn_cart['total_amount'] * $sgst_tax_percent) /100;
                                                        $igst_tax_percent = $grn_cart['cgst'] + $grn_cart['sgst'];
                                                        $igst_tax_amount = $cgst_tax_amount + $sgst_tax_amount;
                                                        
                                                        $totalSaleQty +=$grn_cart['loose_qty'];
                                                        $total_sale_batch_ptr += $grn_cart['batch_ptr'];
                                                        $total_sale_loose_ptr += $grn_cart['pack_ptr_amt'];
                                                        $total_sale_mrp +=$grn_cart['batch_mrp'];
                                                        $total_sale_total_amount +=$grn_cart['total_amount'];
                                                        $total_sale_discount += $grn_cart['discount_amount'];
                                                        $total_sale_tax_amount += $igst_tax_amount;
                                                        $total_sale_cgst_tax_amount += $cgst_tax_amount;
                                                        $total_sale_sgst_tax_amount += $sgst_tax_amount;
                                                        $total_sale_igst_tax_amount += $igst_tax_amount;
                                                        
                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$grn_cart['bill_no']}} </td>
                                                <td nowrap>{{$grn_cart['receipt_no']}} </td>
                                                <td nowrap>{{$grn_cart['patient_name']}} </td>
                                                <td nowrap>{{$grn_cart['patient_id']}} </td>
                                                <td nowrap>{{$grn_cart['receipt_date']}} </td>
                                                <td nowrap>Pharmacy</td>
                                                <td nowrap>{{$grn_cart['particulars']}} </td>
                                                <td nowrap>{{$grn_cart['unit']}} </td>
                                                <td nowrap>{{$grn_cart['drug_name']}} </td>
                                                <td nowrap>{{$grn_cart['hsn_code']}} </td>
                                                <td nowrap>{{$grn_cart['batch_no']}} </td>
                                                <td nowrap>{{$grn_cart['exp_date']}} </td>
                                               
                                                <td nowrap align="right">{{$grn_cart['loose_qty']}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['batch_ptr'],2)}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['pack_ptr_amt'],2)}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['batch_mrp'],2)}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['total_amount'],2)}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['discount_amount'],2)}} </td>
                                                <td nowrap align="right">{{number_format($igst_tax_amount,2)}} </td>
                                                <td nowrap align="right">{{number_format($cgst_tax_percent,2)}} %</td>
                                                <td nowrap align="right">{{number_format($cgst_tax_amount,2)}} </td>
                                                <td nowrap align="right">{{number_format($sgst_tax_percent,2)}} %</td>
                                                <td nowrap align="right">{{number_format($sgst_tax_amount,2)}} </td>
                                                <td nowrap align="right">{{number_format($igst_tax_percent,2)}} %</td>
                                                <td nowrap align="right">{{number_format($igst_tax_amount,2)}} </td>
                                                <td nowrap align="right">{{number_format($grn_cart['loose_amount'],2)}} </td>
                                            </tr>
                                            <?php } ?>
                                            <tr style="font-size: 12px; font-weight: 600; border-top: 1px solid;">
                                                <td colspan="12"></td>
                                                <td>Total </td>
                                                <td><span class="td_align_right">{{number_format(@$totalSaleQty,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_batch_ptr,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_loose_ptr,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_mrp,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_total_amount,2)}}</span> </td>
                                                <td> <span class="td_align_right">{{number_format(@$total_sale_discount,2)}}</span></td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_tax_amount,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_cgst_tax_amount,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_sgst_tax_amount,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_igst_tax_amount,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_sale_total_amount,2)}}</span> </td>
                                            </tr>
                                            <?php }else{?>
                                            <tr>
                                                <td colspan="24" align="center">No Data Found!</td>
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php } if(count($sale_returns)>0){?>
                                <h6>Sale Return GST</h6>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Bill No </th>
                                                <th nowrap>Receipt No	</th>
                                                <!-- <th nowrap> Name	 </th> -->
                                                <!-- <th nowrap> Particulars </th> -->
                                                <th nowrap> ID </th>
                                                
                                                <th nowrap> Receipt Date </th>
                                                <th nowrap> Department	 </th>
                                                <th nowrap> Particulars	 </th>
                                                <th nowrap> Unit </th>
                                                <th nowrap> Drug </th>
                                                <th nowrap> HSN 	 </th>
                                                <th nowrap> Batch No	</th>
                                                <th nowrap> Expiry </th>
                                                <th nowrap> Qty </th>
                                                <th nowrap> Pack PTR</th>
                                                <th nowrap> Lose PTR</th>
                                                <th nowrap> MRP	 </th>
                                                <th nowrap> Total	</th>
                                                <th nowrap> Dist </th>
                                                <th nowrap> Tax amt. </th>
                                                <th nowrap> cgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> sgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> igst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> Loose Amt </th>
                                            </tr>
                                        </thead>
                                        <tbody style="font-size: 12px;">
                                            <?php 
                                                $j=1; 
                                                if(count($sale_returns)>0)
                                                {
                                                    error_reporting(0);
                                                    $total_return_ptr = 0; $total_return_mrp = 0;@$total_return_amt = 0; $total_return_dis = 0;  $return_cgst_amt=0; $tax_amt = 0; $cgst_amt = 0; $sgst_amt = 0; $igst_amt=0; $net_amt = 0; $total_retrun_tax_amt = 0;
                                                    $totalRetPtr=0; $totalRetQty=0;
                                                    foreach($sale_returns as $sale_return)
                                                    {
                                                        $item = DB::table('ph_item_masters')->select('unit','id','hns_code')->where('id',$sale_return->item_id)->first();
                                                        $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','ptr','mrp')->where('batch_no',$sale_return->batch_no)->first();
                                                        
                                                        $ph_sale_return = DB::table('ph_sale_returns')->select('id','sale_receipt_no','sale_return_receipt_no')->where(['sale_return_receipt_no'=>$sale_return->sale_return_receipt_no])->first();
                                                        $ph_sale_rtn = DB::table('ph_sales')->select('id','receipt_no','patient_name','timestamp')->where('receipt_no',$ph_sale_return->sale_receipt_no)->first();

                                                        $return_amt = $sale_return->sale_item_amount;

                                                        $return_cgst_amt = $return_amt * $sale_return->item_cgst/100;

                                                        $return_sgst_amt = $return_amt * $sale_return->item_sgst/100;
                                                        $return_loose_ptr = ($batch->ptr / $item->unit) * $sale_return->return_loose_qty;
                                                        $totalAmount = ($batch->mrp/$item->unit)*$sale_return->return_loose_qty;

                                                        $total_return_ptr += $sale_return->item_ptr;
                                                        $total_return_mrp +=$sale_return->item_mrp;
                                                        $total_return_amt += $sale_return->sale_item_amount;
                                                        $total_return_dis += $sale_return->discount_amt;
                                                        $total_return_cgst_amt += $return_cgst_amt;
                                                        $total_return_sgst_amt += $return_sgst_amt;
                                                        $total_return_igst_amt +=  $total_return_cgst_amt + $total_return_sgst_amt; 
                                                        $total_retrun_tax_amt +=$sale_return->sale_tax_amt;
                                                        $totalRetPtr += $batch->ptr; 
                                                        $totalRetQty += $sale_return->return_loose_qty;
                                                        $total_return_batch_mrp += $return_loose_ptr;
                                                        $allTotalAmount += $totalAmount;
                                                
                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap><?php if(substr($ph_sale_rtn->timestamp,0,4)=='UNIB'){ echo substr($ph_sale_rtn->timestamp,0,11).$ph_sale_rtn->id; }else{echo $ph_sale_rtn->timestamp;}?> </td>
                                                <td nowrap>
                                                {{substr($ph_sale_return->sale_return_receipt_no,0,12).$ph_sale_return->id}}
                                                    <!-- {{$sale_return->sale_return_receipt_no}} -->
                                                </td>
                                                <!-- <td nowrap>{{$sale_return->patient_name}}</td> -->
                                                <!-- <td>N/A</td> -->
                                                <td nowrap>{{$sale_return->patient_id}}</td>
                                                <td nowrap>{{$sale_return->created_at}}</td>
                                                <td nowrap>Pharmacy</td>
                                                <td nowrap>{{$sale_return->item_name}}</td>
                                                <td nowrap>{{$item->unit}}</td>
                                                <td nowrap>{{$sale_return->ph_schdule_drug_name}}</td>
                                                <td nowrap>{{$sale_return->hsn_code}}</td>
                                                <td nowrap>{{$sale_return->batch_no}}</td>
                                                <td nowrap>{{$sale_return->exp_date}}</td>
                                                <td nowrap><span class="td_align_right">{{number_format($sale_return->return_loose_qty,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($batch->ptr,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($return_loose_ptr,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($batch->mrp,2)}}</sapn></td>
                                                <!-- <td nowrap><span class="td_align_right">XXX: {{number_format(($sale_return->sale_item_amount - $sale_return->discount_amount),2)}}</sapn></td> -->
                                                 <!-- condition change required as per sushil sir and sandeep sir -->
                                                <td nowrap><span class="td_align_right">{{number_format(($totalAmount),2)}}</sapn></td> 
                                                <td nowrap><span class="td_align_right"> @if($sale_return->discount_amount=='') {{00.00}} @else {{number_format($sale_return->discount_amount),2}} @endif</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($sale_return->sale_tax_amt,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($sale_return->item_cgst,2)}}% </sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($return_cgst_amt,2)}}<i class="fas fa-rupee-sign"></i></sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($sale_return->item_sgst,2)}}%</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($return_sgst_amt,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format(($sale_return->item_cgst + $sale_return->item_sgst),2)}}%</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($return_cgst_amt + $return_sgst_amt,2)}}</sapn></td>
                                                <td nowrap><span class="td_align_right">{{number_format($sale_return->sale_item_amount,2)}}</sapn></td>
                                            </tr>
                                            <?php } ?>
                                            <tr style="font-size: 12px; font-weight: 600; border-top: 1px solid;">
                                                <td colspan="10"></td>
                                                <td>Total </td>
                                                <td><span class="td_align_right">{{number_format(@$totalRetQty,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$totalRetPtr,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$totalRetPtr,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_return_batch_mrp,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_return_amt,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$allTotalAmount,2)}}</span></td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_retrun_tax_amt,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_return_cgst_amt,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_return_sgst_amt,2)}}</span> </td>
                                                <td> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_retrun_tax_amt,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_return_amt,2)}}</span> </td>
                                            </tr>
                                            <?php }else{?>
                                            <tr>
                                                <td colspan="24" align="center">No Data Found!</td>
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php }?>
                                <br>
                                <table id="example4" style="width:25%; float:right; font-weight: 600; border-top: 1px solid;">
                                    <tbody>
                                        <tr>
                                            <td>Sale</td>
                                            <td align="right">{{number_format($total_sale_total_amount,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td>Sale Return</td>
                                            <td align="right">
                                                <?php echo (is_float(@$total_return_amt)) ? @$total_return_amt : @$total_return_amt.'.00';?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Net Total</td>
                                            <td align="right">
                                                <!-- $total_net_amt -->
                                                <?php echo number_format(($total_sale_total_amount - $total_return_amt),2);?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php ?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
