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
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">	Request No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="request_no" value="<?php echo @$post_data['request_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.pharmacy.ph_intra_store')
                                        @include('search_filters.pharmacy.ph_item_master')
                                        <div class="col-lg-2 col-md-2">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>        
                                    </div>
                                    <div class="form-group row">
                                        <!-- <div class="col-lg-3 col-md-3">
                                            
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div> -->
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
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap>Request No	</th>
                                                <th nowrap> Department	 </th>
                                                <th nowrap> Item Name	 </th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Batch No	</th>
                                                <th nowrap> Expiry </th>
                                                <th nowrap> P Qty </th>
                                                <th nowrap> L Qty </th>
                                                <th nowrap> MRP	 </th>
                                                <th nowrap> L MRP	 </th>
                                                <th nowrap> PTR	 </th>
                                                <th nowrap> L PTR	 </th>
                                                <th nowrap> cgst% </th>
                                                <th nowrap> sgst% </th>
                                                <th nowrap> Tax Amt. </th>
                                                <th nowrap> Total Amt. </th>
                                                <th nowrap> User </th>
                                                <th nowrap> Date & Time </th>
                                            </tr>
                                        </thead>
                                        <tbody style="font-size: 12px;">
                                            <?php 
                                                $j=1; 
                                                if(count($results)>0)
                                                {
                                                    error_reporting(0);
                                                    $totalAmt = 0; $totalMrp = 0;$totalPtr = 0;
                                                    foreach($results as $result)
                                                    {
                                                        $batch = DB::table('ph_grn_batches')->select('item_id','batch_no','expiry_date','mrp')->where(['batch_no'=>$result->batch_no])->first();
                                                        $loose_total_mrp = ($result->item_mrp/$result->item_unit) * $result->return_loose_quantity;
                                                        $loose_total_ptr = ($result->item_ptr/$result->item_unit) * ($result->return_loose_quantity * $result->item_unit);

                                                        $total_loose_mrp += $loose_total_mrp;
                                                        $total_loose_ptr += $loose_total_ptr;
                                                        $totalAmt += $result->sale_item_amount;
                                                        $totalMrp += $result->item_mrp;
                                                        $totalPtr += $result->item_ptr;

                                                        
                                                        
                                                        
                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$result->request_no}}</td>
                                                <td nowrap>{{$result->store_name}}</td>
                                                <td nowrap>{{$result->item_name}}</td>
                                                <td nowrap>{{$result->item_unit}}</td>
                                                <td nowrap>{{$result->batch_no}}</td>
                                                <td nowrap>{{$result->exp_date}}</td>
                                                <td nowrap>{{$result->return_pack_quantity}}</td>
                                                <td nowrap>{{$result->return_loose_quantity}}</td>
                                                <td nowrap align="right"><strong>{{$result->item_mrp}}</strong></td>
                                                <td nowrap align="right"><strong>{{$loose_total_mrp}}</strong></td>
                                                
                                                <td nowrap align="right"><strong>{{$loose_total_ptr}}</strong></td>
                                                
                                                <td nowrap align="right"><strong>{{$result->item_ptr}}</strong></td>
                                                
                                                <td nowrap>{{$result->item_sgst}}%</td>
                                                <td nowrap>{{$result->item_cgst}}%</td>
                                                <td nowrap>{{number_format($result->sale_tax_amt)}}</td>
                                                <td nowrap align="right"><strong>{{number_format($result->sale_item_amount,2)}}</strong></td>
                                                <td nowrap>{{$result->created_by_name}}</td>
                                                <td nowrap>{{$result->created_at}}</td>
                                            </td>
                                            <?php } ?>
                                            <tr style="font-size: 12px; font-weight: 600; border-top: 1px solid;">
                                                <td colspan="8"></td>
                                                <td>Total </td>
                                                <td><span class="td_align_right">{{number_format(@$totalMrp,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$total_loose_mrp,2)}}</span> </td>
                                                
                                                <td><span class="td_align_right">{{number_format(@$total_loose_ptr,2)}}</span> </td>
                                                <td><span class="td_align_right">{{number_format(@$totalPtr,2)}}</span> </td>
                                                <td colspan="3"></td>
                                                <td><span class="td_align_right">{{number_format(@$totalAmt,2)}}</span> </td>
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
