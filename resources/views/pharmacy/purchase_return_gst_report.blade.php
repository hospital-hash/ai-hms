@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">

        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> Report</div>
                                </div>
                            </div>
                        </div>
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
                                        <label class="col-lg-2 col-md-2 control-label">GRN No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="grn_no" id="grn_no" value="<?php echo @$post_data['grn_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Invoice No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="invoice_no" value="<?php echo @$post_data['invoice_no'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Vendor
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="vendor_id">
                                                <option value="">All</option>
                                                <?php
                                                $vendors = DB::table('ph_vendor_masters')->where('status',1)->get();
                                                foreach($vendors as $vendor){
                                                ?>
                                                <option value="{{@$vendor->id}}" <?php if(@$post_data['vendor_id']==@$vendor->id){echo 'selected';}?> >{{$vendor->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Txn Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="transaction_type">
                                                <option value="all">All</option>
                                                <option value="purchase" <?php if(@$post_data['transaction_type']=='purchase'){ echo 'selected';}?> >Purchase</option>
                                                <option value="purchase_return" <?php if(@$post_data['transaction_type']=='purchase_return'){ echo 'selected';}?> >Purchase Return</option>
                                            </select>
                                        </div>

                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Item Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control sale_item_name" value="<?php if(@$post_data['sale_item_name']){ echo @$post_data['sale_item_name'];}?>">
                                            <input type="hidden"  name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="<?php if(@$post_data['item_id']){ echo @$post_data['item_id'];}?>" >
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> SGST
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="sgst">
                                            <option value="">Select One</option>
                                            <?php $sgsts = DB::table('ph_grn_purchase_carts')->select('item_sgst')->groupBy('item_sgst')->get();
                                                foreach($sgsts as $sgst){?>
                                            <option value="{{$sgst->item_sgst}}" <?php if($sgst->item_sgst==$post_data['sgst']){?> selected<?php } ?> >{{$sgst->item_sgst}}</option>
                                            <?php }?>
                                        </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> CGST
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="cgst">
                                            <option value="">Select One</option>
                                                <?php $cgsts = DB::table('ph_grn_purchase_carts')->select('item_cgst')->groupBy('item_cgst')->get();
                                                    foreach($cgsts as $cgst){?>
                                                <option value="{{$cgst->item_cgst}}" <?php if($cgst->item_cgst==$post_data['cgst']){?> selected<?php } ?> >{{$cgst->item_cgst}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-9 col-md-9"></div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    <div class="form-group row show_items_name">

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
                                <?php if(count($results)>0){ ?>
                                <p><h5>GRN Purchase GST</h5></p>
                                <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No        </th>
                                                <th nowrap>Receipt No   </th>
                                                <th nowrap> Purchase Date        </th>
                                                <!-- <th nowrap> Particulars </th> -->
                                                <th nowrap> UOM </th>
                                                <th nowrap> Desc. </th>
                                                <th nowrap> Formula Name </th>
                                                <th nowrap> Invoice No   </th>
                                                <th nowrap> Invoice Date         </th>
                                                <th nowrap> Vendor </th>
                                                <th nowrap> Gst no</th>
                                                <th nowrap> HSN Code     </th>
                                                <th nowrap> Batch No    </th>
                                                <th nowrap> Expiry </th>
                                                <th nowrap> P Qty </th>
                                                <th nowrap> FR Qty </th>
                                                <th nowrap> L Qty </th>
                                                <th nowrap> PTR</th>
                                                <!--<th nowrap> Rate     </th>-->
                                                <th nowrap> Total PTR</th>
                                                <th nowrap> MRP  </th>
                                                <th nowrap> Total MRP   </th>
                                                <th nowrap> Dist </th>
                                                <th nowrap> Taxable Amt. </th>
                                                <th nowrap> CGST% </th>
                                                <th nowrap> Amt. </th>
                                                <th nowrap> SGST% </th>
                                                <th nowrap> Amt. </th>
                                                <th nowrap> IGST% </th>
                                                <th nowrap> Amt. </th>
                                                <th nowrap> Net Amount </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $j=1;
                                                if(count($results)>0)
                                                {
                                                    $total_rate = 0; $total_amt = 0; $total_dis = 0; $tax_amt = 0; $cgst_amt = 0; $sgst_amt = 0; $igst_amt=0; $net_amt = 0; $rate = 0;
                                                    foreach($results as $grn_cart)
                                                    {
                                                        $item = DB::table('ph_item_masters')->select('unit','id','hns_code','name','ph_generic_name')->where('id',$grn_cart->item_id)->first();
                                                        $grn =  DB::table('ph_grn_purchases')->select('invoice_date','invoice_number','receipt_no')->where('receipt_no',$grn_cart->receipt_no)->first();
                                                        $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','mrp')->where(['item_id'=>$grn_cart->item_id,'batch_no'=>$grn_cart->batch_no])->first();

                                                        $pp_qty = $grn_cart->item_grn_qty;
                                                        $pfr_qty = $grn_cart->item_fr_qty;
                                                        $pl_qty = $grn_cart->item_grn_qty * $item->unit;
                                                        $pptr = $grn_cart->item_ptr;
                                                        $p_total_ptr_qty = ($grn_cart->item_ptr/$item->unit) * ($grn_cart->item_grn_qty * $item->unit);
                                                        $p_total_mrp = ($batch->mrp/$item->unit) * $pl_qty;

                                                        $rate = @$grn_cart->item_ptr * @$grn_cart->item_grn_qty;
                                                        // $net_mrp = ($batch->mrp*$item->unit) $grn_cart->item_grn_qty; last condition change by sandeep sir by excel  19/12/2024 12:50 in the night.
                                                        $net_mrp = ($batch->mrp/$item->unit) * $grn_cart->item_grn_qty;



                                                        $total_pp_qty += $pp_qty;
                                                        $total_pfr_qty += $pfr_qty;
                                                        $total_pl_qty += $pl_qty;
                                                        $total_pptr += $pptr;
                                                        $total_p_total_ptr_qty += $p_total_ptr_qty;
                                                        $total_p_total_mrp += $p_total_mrp;

                                                        $all_mrp += $batch->mrp;
                                                        $total_mrp += $net_mrp;
                                                        $total_amt += ($grn_cart->item_ptr/$item->unit)* $grn_cart->item_grn_qty;
                                                        $total_dis += $grn_cart->discount_amount;
                                                        $tax_amt += $rate-$grn_cart->discount_amount;
                                                        $cgst_amt += $rate * $grn_cart->item_cgst/100;
                                                        $sgst_amt += $rate * $grn_cart->item_sgst/100;
                                                        $igst_amt += $rate * $grn_cart->item_igst/100;
                                                        $net_amt += $grn_cart->item_amount;


                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$grn_cart->receipt_no}}</td>
                                                <td nowrap>{{$grn_cart->created_at}}</td>
                                                <td nowrap><?php if(@$item->unit){echo $item->unit;}else{echo '1';}?></td>
                                                <td nowrap>{{$item->name}}</td>
                                                <td nowrap="nowrap">
                                                    <?php
                                                        $purchase_formulas = explode(', ',@$item->ph_generic_name);
                                                        for($i=0; $i<count($purchase_formulas); $i++)
                                                        {
                                                            echo $purchase_formulas[$i].'<br>';
                                                        }
                                                    ?>
                                                </td>
                                                <td nowrap>{{@$grn->invoice_number}}</td>
                                                <td nowrap>{{date("d-m-Y", strtotime(@$grn->invoice_date))}}</td>
                                                <td nowrap>{{@get_ph_vendor_master($grn_cart->vendor_id)->name}}</td>
                                                <td nowrap>{{@get_ph_vendor_master($grn_cart->vendor_id)->gst_no}}</td>
                                                <td nowrap>{{@$item->hns_code}}</td>
                                                <td nowrap>{{$grn_cart->batch_no}}</td>
                                                <td nowrap>{{$grn_cart->exp_date}}</td>
                                                <td nowrap align="right"><strong>{{number_format((float) $pp_qty,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format((float) $pfr_qty,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format((float) $pl_qty,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($pptr,2)}}</strong></td>

                                                <!-- <td nowrap align="right"><strong>{{number_format(($grn_cart->item_ptr * $grn_cart->item_grn_qty),2)}}</strong></td> last condtion added by sandeep sir -->
                                                 <!-- new condition added by sandeep sir and sushil in office 15/11/2024 -->

                                                <!--<td nowrap align="right"><strong> {{number_format(($grn_cart->item_ptr/$item->unit) * $grn_cart->item_grn_qty,2)}}</strong></td>
                                                last condtion added by sandeep sir giving by excel 19/12/2024 12:50 in the night -->

                                                <td nowrap align="right"><strong> {{number_format(((float) $p_total_ptr_qty),2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{$batch->mrp}}</strong></td>
                                                <td nowrap align="right"><strong> {{number_format((float) $p_total_mrp,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{round($grn_cart->discount_amount,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{round($rate-$grn_cart->discount_amount,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{round($grn_cart->item_cgst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{round($rate * $grn_cart->item_cgst/100,2)}}<i class="fas fa-rupee-sign"></i></strong></td>
                                                <td nowrap align="right"><strong>{{round($grn_cart->item_sgst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{round($rate * $grn_cart->item_sgst/100,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{round($grn_cart->item_igst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{round($rate * $grn_cart->item_igst/100,2)}}</strong></td>
                                                <td nowrap align="right">
                                                    <strong>{{ is_numeric($grn_cart->item_amount) ? round($grn_cart->item_amount, 2) : 0 }}</strong>
                                                </td>

                                            </tr>
                                            <?php } ?>
                                            <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                                <td colspan="12"></td>
                                                <td><strong>Total: </strong></td>
                                                <td align="right">{{round(@$total_pp_qty,2)}} </td>
                                                <td align="right">{{round(@$total_pfr_qty,2)}} </td>
                                                <td align="right">{{round(@$total_pl_qty,2)}} </td>
                                                <td align="right">{{round(@$total_pptr,2)}} </td>
                                                <td align="right">{{round(@$total_p_total_ptr_qty,2)}} </td>
                                                <td align="right">{{number_format($all_mrp,2)}} </td>
                                                <td align="right">{{number_format(@$total_p_total_mrp,2)}}</td>
                                                <td align="right">{{round(@$total_dis,2)}} </td>
                                                <td align="right">{{round(@$tax_amt,2)}} </td>
                                                <td align="right">0.00 </td>
                                                <td align="right">{{round(@$cgst_amt,2)}} </td>
                                                <td align="right">0.00 </td>
                                                <td align="right">{{round(@$sgst_amt,2)}} </td>
                                                <td align="right">0.00 </td>
                                                <td align="right">{{round(@$igst_amt,2)}} </td>
                                                <td align="right">{{round(@$net_amt,2)}} </td>
                                            </tr>
                                            <?php }else{?>
                                            <tr>
                                                <td colspan="25" align="center">No Data Found!</td>
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php }?>
                                <?php if(count(@$results_return)>0){?>
                                <p><h5>GRN Purchase Return GST</h5></p>
                                <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No        </th>
                                                <th nowrap>Receipt No   </th>
                                                <th nowrap> Purchase Date        </th>
                                                <!-- <th nowrap> Particulars </th> -->
                                                <th nowrap> UOM </th>
                                                <th nowrap> Desc. </th>
                                                <th nowrap> Formula Name </th>
                                                <th nowrap> Invoice No   </th>
                                                <th nowrap> Invoice Date         </th>
                                                <th nowrap> Vendor </th>
                                                <th nowrap> gst no</th>
                                                <th nowrap> HSN Code     </th>
                                                <th nowrap> Batch No    </th>
                                                <th nowrap> Expiry </th>
                                                <th nowrap> P Qty </th>
                                                <th nowrap> L Qty </th>
                                                <th nowrap> PTR</th>
                                                <th nowrap> Total PTR    </th>

                                                <th nowrap> Mrp</th>
                                                <th nowrap> Loose Mrp    </th>
                                                <!-- <th nowrap> Total  </th> -->
                                                <th nowrap> Dist </th>
                                                <th nowrap> Tax amt. </th>
                                                <th nowrap> cgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> sgst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> igst% </th>
                                                <th nowrap> amt. </th>
                                                <th nowrap> Amount </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $j=1;
                                                // dd($results_return);
                                                if(count(@$results_return)>0)
                                                {
                                                    $return_total_rate = 0; $return_total_amt = 0; $return_total_dis = 0; $return_tax_amt = 0; $return_cgst_amt = 0; $return_sgst_amt = 0; $return_igst_amt=0; $return_net_amt = 0;
                                                    foreach($results_return as $grn_return_cart)
                                                    {
                                                        $ret_item = DB::table('ph_item_masters')->select('unit','id','hns_code','name','ph_generic_name')->where('id',$grn_return_cart->item_id)->first();
                                                        $grn =  DB::table('ph_grn_purchases')->select('invoice_date','invoice_number','receipt_no')->where('receipt_no',$grn_return_cart->receipt_no)->first();
                                                        $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','sale_rs')->where('batch_no',$grn_return_cart->batch_no)->first();

                                                        $itemUnit = ($ret_item->unit) ? $ret_item->unit : 0;
                                                        $return_rate = $grn_return_cart->item_ptr * $grn_return_cart->return_item_grn_qty;
                                                        $net_return_mrp = ($batch->mrp/$itemUnit) * $grn_return_cart->return_item_grn_qty;
                                                        $batch_mrp = $batch->sale_rs;
                                                        $rp_qty = $grn_return_cart->return_item_grn_qty;
                                                        $r_ptr = $grn_return_cart->item_ptr;

                                                        $rl_qty = $grn_return_cart->return_item_grn_qty * $itemUnit;
                                                        $r_total_ptr = ($grn_return_cart->item_ptr/$itemUnit)*$rl_qty;
                                                        $r_loose_mrp = ($batch_mrp/$itemUnit)*$rl_qty;

                                                        $total_rp_qty += $rp_qty;
                                                        $total_r_ptr += $r_ptr;
                                                        $total_r_total_ptr += $r_total_ptr;
                                                        $total_rl_qty += $rl_qty;
                                                        $total_r_mrp += $batch_mrp;
                                                        $total_r_loose_mrp += $r_loose_mrp;

                                                        $return_total_rate += ($grn_return_cart->item_ptr/$itemUnit)*$grn_return_cart->return_item_grn_qty;
                                                        $return_total_amt += $grn_return_cart->item_ptr * $grn_return_cart->item_grn_qty;
                                                        $return_total_dis += $grn_return_cart->discount_amount;
                                                        $return_tax_amt += $return_rate-$grn_return_cart->discount_amount;
                                                        $return_cgst_amt += $return_rate * $grn_return_cart->item_cgst/100;
                                                        $return_sgst_amt += $return_rate * $grn_return_cart->item_sgst/100;
                                                        $return_igst_amt += $return_rate * $grn_return_cart->item_igst/100;
                                                        $return_net_amt += $grn_return_cart->item_amount;


                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$grn_return_cart->return_receipt_no}}</td>
                                                <td nowrap>{{$grn_return_cart->created_at}}</td>
                                                <!-- <td>N/A</td> -->
                                                <td nowrap>{{$itemUnit}}</td>
                                                <td nowrap>{{$ret_item->name}}</td>
                                                <td nowrap="nowrap">
                                                    <?php
                                                        $return_formulas = explode(', ',@$ret_item->ph_generic_name);
                                                        for($i=0; $i<count($return_formulas); $i++)
                                                        {
                                                            echo $return_formulas[$i].'<br>';
                                                        }
                                                    ?>
                                                </td>
                                                <td nowrap>{{@$grn_return_cart->invoice_number}}</td>
                                                <td nowrap>{{@$grn_return_cart->add_date}}</td>
                                                <td nowrap>{{@get_ph_vendor_master($grn_return_cart->party_to_return)->name}}</td>
                                                <td nowrap>{{@get_ph_vendor_master($grn_return_cart->party_to_return)->gst_no}}</td>
                                                <td nowrap>{{$item->hns_code}}</td>
                                                <td nowrap>{{$grn_return_cart->batch_no}}</td>
                                                <td nowrap>{{$grn_return_cart->exp_date}}</td>
                                                <td nowrap align="right"><strong>{{$rp_qty}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($rl_qty,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($r_ptr,2)}}</strong></td>
                                                <!-- <td nowrap>Total Ptr:  {{round($grn_return_cart->item_ptr,2)}}</td> -->
                                                 <!-- new condition added by sandeep sir and sushil in office 15/11/2024 -->
                                                 <td nowrap>{{number_format($r_total_ptr,2)}}</td>

                                                 <td nowrap align="right"><strong>{{$batch_mrp}}</strong></td>
                                                 <td nowrap align="right"><strong>{{$r_loose_mrp}}</strong></td>
                                                <!-- <td nowrap align="right"><strong>{{number_format($grn_return_cart->item_ptr * $grn_return_cart->item_grn_qty,2)}}</strong></td> -->

                                                <td nowrap align="right"><strong>{{number_format($grn_return_cart->discount_amount,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($return_rate-$grn_return_cart->discount_amount,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($grn_return_cart->item_cgst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($return_rate * $grn_return_cart->item_cgst/100,2)}}<i class="fas fa-rupee-sign"></i></strong></td>
                                                <td nowrap align="right"><strong>{{number_format($grn_return_cart->item_sgst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($return_rate * $grn_return_cart->item_sgst/100,2)}}</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($grn_return_cart->item_igst,2)}}%</strong></td>
                                                <td nowrap align="right"><strong>{{number_format($return_rate * $grn_return_cart->item_igst/100,2)}}</strong></td>
                                                <td nowrap>{{number_format($grn_return_cart->item_amount,2)}}</td>
                                            </tr>
                                            <?php } ?>
                                            <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                                <td colspan="12"></td>
                                                <td>Total:  </td>
                                                <td>{{number_format(@$total_rp_qty,2)}} </td>
                                                <td>{{number_format(@$total_rl_qty,2)}} </td>
                                                <td>{{number_format(@$total_r_ptr,2)}} </td>
                                                <td>{{number_format(@$total_r_total_ptr,2)}} </td>

                                                <td>{{number_format(@$total_r_mrp,2)}} </td>
                                                <td>{{number_format($total_r_loose_mrp,2)}}</td>
                                                <!-- <td>{{number_format(@$return_total_rate,2)}} </td>
                                                <td> {{number_format(@$return_total_amt,2)}}</td> -->
                                                <td>{{number_format(@$return_total_dis,2)}} </td>
                                                <td>{{number_format(@$return_tax_amt,2)}} </td>
                                                <td> </td>
                                                <td>{{number_format(@$return_cgst_amt,2)}} </td>
                                                <td> </td>
                                                <td>{{number_format(@$return_sgst_amt,2)}} </td>
                                                <td> </td>
                                                <td>{{number_format(@$return_igst_amt,2)}} </td>
                                                <td>{{number_format(@$return_net_amt,2)}} </td>
                                            </tr>
                                            <?php }else{?>
                                            <tr>
                                                <td colspan="25" align="center">No Data Found!</td>
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php }?>
                                <br>
                                <table class="" id="example4" style="width:40%; float:right;">
                                    <tbody>
                                        <tr>
                                            <td>Total Purchase</td>
                                            <td>{{round(@$net_amt,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td>Total Purchase Return</td>
                                            <td>{{round(@$return_net_amt,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td>After Bill Discount</td>
                                            <td>{{round(@$total_dis,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td>Other Amount</td>
                                            <td>{{round(@$total_dis,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td>Round Off (+/-)</td>
                                            <td>N/A</td>
                                        </tr>
                                        <tr>
                                            <td>Total Amount</td>
                                            <td>{{round(@$net_amt - @$return_net_amt,2)}}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()

