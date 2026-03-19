@extends('layouts/app')

@section('body_container')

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
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">From Date </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">To Date
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        @include('search_filters.doctors')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row ">

                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image())}}">
                                </div>
                            </div>
                            <?php if(count($results)>0){?>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap>Receipt No	</th>
                                            <th nowrap> Name	 </th>
                                            <!-- <th nowrap> Particulars </th> -->
                                            <th nowrap> ID </th>
                                            <th nowrap> Receipt Date </th>
                                            <th nowrap> Doctor </th>
                                            <th nowrap> Particulars	 </th>
                                            <th nowrap> Batch No	</th>
                                            <th nowrap> Expiry </th>
                                            <th nowrap> Qty </th>
                                            <th nowrap> PTR</th>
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
                                            <th nowrap> Amount </th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 12px;">
                                        <?php 
                                            $j=1; 
                                            if(count($results)>0)
                                            {
                                                error_reporting(0);
                                                $total_rate = 0; $total_amt = 0; $total_dis = 0; $tax_amt = 0; $cgst_amt = 0; $sgst_amt = 0; $igst_amt=0; $net_amt = 0;
                                                $totalQty=0; $totalPtr=0;
                                                foreach($results as $grn_cart)
                                                {
                                                    $saleCarts = DB::table('ph_sales_carts')->where(['receipt_no'=>$grn_cart->receipt_no])->get();
                                                    foreach($saleCarts as $saleCart)
                                                    {
                                                        $member = DB::table('members')->select('first_name','middle_name','last_name','member_code')->where(['member_code'=>$grn_cart->doctor_code])->first();
                                                        $item = DB::table('ph_item_masters')->select('unit','id','hns_code')->where('id',$saleCart->item_id)->first();
                                                        $grn =  DB::table('ph_grn_purchases')->select('invoice_date','invoice_number','receipt_no')->where('receipt_no',$saleCart->receipt_no)->first();
                                                        $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','ptr','mrp')->where('item_id',$saleCart->item_id)->first();
                                                        $ph_sale = DB::table('ph_sales')->select('receipt_no','patient_name')->where('receipt_no',$saleCart->receipt_no)->first();
                                                        $rate = $saleCart->sale_item_amount;
                                                        $cgst_amt = $rate * $saleCart->item_cgst/100;
                                                        $sgst_amt = $rate * $saleCart->item_sgst/100;
                                                        
                                                        $total_rate += $saleCart->item_ptr;
                                                        $total_amt +=$saleCart->sale_item_amount - $saleCart->discount_amount;
                                                        $discount += $saleCart->discount_amount;
                                                        $taxable_amt += $rate- ($cgst_amt + $sgst_amt);
                                                        $total_cgst_amt += $cgst_amt;
                                                        $total_sgst_amt += $sgst_amt;
                                                        $total_igst_amt +=  $cgst_amt + $sgst_amt; 
                                                        $total_net_amt += $saleCart->sale_item_amount;
                                                        $mrp +=$batch->mrp;
                                                        $totalQty += $saleCart->loose_quantity; 
                                                        $totalPtr += $batch->ptr;
                                            
                                        ?>
                                        <tr>
                                            <td nowrap>{{$j++}}</td>
                                            <td nowrap>{{$saleCart->receipt_no}}</td>
                                            <td nowrap>{{$saleCart->patient_name}}</td>
                                            <td nowrap>{{$saleCart->patient_id}}</td>
                                            <td nowrap>{{$saleCart->created_at}}</td>
                                            <td nowrap>
                                                <?php if($grn_cart->doctor_code=='SELF'){?>
                                                {{$grn_cart->doctor_code}}
                                                <?php }else{ ?>
                                                Dr. {{$member->first_name}} {{$member->middle_name}} {{$member->last_name}}
                                                <?php } ?>
                                            </td>
                                            <td nowrap>{{$saleCart->item_name}}<small>x</small><?php if(@$item->unit){echo $item->unit;}else{echo '1';}?></td>
                                            
                                            <td nowrap>{{$saleCart->batch_no}}</td>
                                            <td nowrap>{{$saleCart->exp_date}}</td>
                                            <td nowrap><span class="td_align_right">{{$saleCart->loose_quantity}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($batch->ptr,2)}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($batch->mrp,2)}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format(($saleCart->sale_item_amount - $saleCart->discount_amount),2)}}</span></td>
                                            <td nowrap><span class="td_align_right"> @if($saleCart->discount_amount=='') {{00.00}} @else {{number_format($saleCart->discount_amount,2)}} @endif</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($rate- ($cgst_amt + $sgst_amt), 2)}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($saleCart->item_cgst,2)}}%</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($cgst_amt,2)}}<i class="fas fa-rupee-sign"></i></span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($saleCart->item_sgst,2)}}%</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($sgst_amt,2)}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($saleCart->item_cgst + $saleCart->item_sgst,2)}}%</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($cgst_amt + $sgst_amt,2)}}</span></td>
                                            <td nowrap><span class="td_align_right">{{number_format($saleCart->sale_item_amount,2)}}</span></td>
                                        </tr>
                                        <?php } } ?>
                                        <tr style="font-size: 12px; font-weight: 600; border-top: 1px solid;">
                                            <td colspan="8"></td>
                                            <td>Total </td>
                                            <td><span class="td_align_right">{{number_format(@$totalQty,2)}}</span> </td>
                                            <td><span class="td_align_right">{{number_format(@$totalPtr,2)}}</span> </td>
                                            <td><span class="td_align_right">{{number_format(@$mrp,2)}}</span> </td>
                                            <td><span class="td_align_right">{{number_format(@$total_amt,2)}}</span> </td>
                                            <td> <span class="td_align_right">{{number_format(@$discount,2)}}</span></td>
                                            <td><span class="td_align_right">{{number_format(@$taxable_amt,2)}}</span> </td>
                                            <td> </td>
                                            <td><span class="td_align_right">{{number_format(@$total_cgst_amt,2)}}</span> </td>
                                            <td> </td>
                                            <td><span class="td_align_right">{{number_format(@$total_sgst_amt,2)}}</span> </td>
                                            <td> </td>
                                            <td><span class="td_align_right">{{number_format(@$total_igst_amt,2)}}</span> </td>
                                            <td><span class="td_align_right">{{number_format(@$total_net_amt,2)}}</span> </td>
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
@endsection()
