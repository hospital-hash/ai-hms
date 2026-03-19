@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text"  class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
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
                                        <label class="col-lg-2 col-md-2 control-label">	Invoice No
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
                                        <label class="col-lg-2 col-md-2 control-label">	Txn Type  
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="transaction_type">
                                                <option value="">All</option>
                                                <option value="direct_grn" <?php if(@$post_data['transaction_type']=='direct_grn'){echo 'selected';}?>>Direct GRN</option>
                                                <option value="indent_grn" <?php if(@$post_data['transaction_type']=='indent_grn'){echo 'selected';}?>>Indent Through GRN</option>
                                            </select>
                                        </div>
                                        <br><br>
                                        <label class="col-lg-9 col-md-9 control-label"></label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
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
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> PO Type </th>
                                        <th nowrap> GRN No </th>
                                        <th nowrap> Entry Date </th>
                                        <th nowrap> Invoice No </th>
                                        <th nowrap> Invoice Date </th>
                                        <th nowrap> Vendor </th>
                                        <th nowrap> Receiver </th>
                                        <th nowrap> Gross Amt </th>
                                        <th nowrap> Dis Amt </th>
                                        <th nowrap> Total Amt </th>
                                        <th nowrap> Transaction </th>
                                        <th nowrap> Approved By </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0) 
                                        {
                                            foreach(@$results as $result)
                                            {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>PO</td>
                                        <td nowrap>{{$result->grn_no}}</td>
                                        <td nowrap>{{$result->add_date}}</td>
                                        <td nowrap>{{$result->invoice_number}}</td>
                                        <td nowrap>{{$result->invoice_date}}</td>
                                        <td nowrap>{{ucfirst(@get_ph_vendor_master($result->vendor_id)->name)}}</td>
                                        <td nowrap>{{$result->ph_generic_id}}</td>
                                        <td nowrap>
                                            <span style="float:right">
                                                <!--round($result->payable_amount,2)-->
                                                {{$result->payable_amount}}
                                                </span>
                                        </td>
                                        <td nowrap>0</td>
                                        <td nowrap>
                                        <span style="float:right">
                                            <!--round($result->payable_amount,2)-->
                                            {{$result->payable_amount}}
                                        </span>
                                        </td>
                                        <td nowrap>Direct GRN</td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>
                                            <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{'../transaction/purchase/grn-purchase-print/'.$result->receipt_no}}" target='blank'>Print</a>
                                        </td>
                                    </tr>
                                    <?php 
                                        $grn_carts = DB::table('ph_grn_purchase_carts')->where('receipt_no',$result->receipt_no)->get();
                                        if(count($grn_carts)>0) 
                                        { 
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td colspan="11">
                                            <!-- child table for grn purchase cart -->
                                            <div class="table-scrollable">
                                                <table class="table-hover table-checkable order-column full-width" id="example4">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th nowrap> Sr No	 </th>
                                                            <th nowrap> Item Name </th>
                                                            <th nowrap> Unit </th>
                                                            <th nowrap> Category </th>
                                                            <th nowrap> Batch </th>
                                                            <th nowrap> Exp Date </th>
                                                            <th nowrap> MRP </th>
                                                            <th nowrap> Sale Rate </th>
                                                            <th nowrap> P Qty </th>
                                                            <th nowrap> L Qty </th>
                                                            <th nowrap> Fr Qty </th>
                                                            <th nowrap> PTR </th>
                                                            <th nowrap> Dis% </th>
                                                            <th nowrap> GST Amt </th>
                                                            <th nowrap> BASE </th>
                                                            <th nowrap> Amt </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                            $j=1; foreach($grn_carts as $grn_cart){
                                                            $frQty = (gettype($grn_cart->item_fr_qty)=='integer') ? $grn_cart->item_fr_qty : 0;
                                                            $grnQty = (gettype($grn_cart->item_grn_qty)=='integer') ? $grn_cart->item_grn_qty : 0;
                                                        ?>
                                                        <tr>
                                                            <td nowrap>{{$j++}}</td>
                                                            <td nowrap>{{$grn_cart->item_name}}</td>
                                                            <td nowrap>{{$grn_cart->item_unit}}</td>
                                                            <td nowrap>{{@get_ph_category_masters_by_id($grn_cart->item_category)->name}}</td>
                                                            <td nowrap>
                                                                <span style="float:right">{{$grn_cart->batch_no}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{$grn_cart->exp_date}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{$grn_cart->item_mrp}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{$grn_cart->item_sale_rs}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{round($grn_cart->item_grn_qty,2)}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{round(($frQty+$grnQty) * $grn_cart->item_unit,2)}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{$grn_cart->item_fr_qty}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{round($grn_cart->item_ptr,2)}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{round($grn_cart->discount_amount,2)}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">{{round($grn_cart->item_tax_amt,2)}}</span></td>
                                                            <td nowrap>
                                                                <span style="float:right">
                                                                    {{ is_numeric($grn_cart->item_base) ? round($grn_cart->item_base, 2) : 0 }}
                                                                </span>
                                                            </td>
                                                            <td nowrap>
                                                                <span style="float:right">
                                                                {{ is_numeric($grn_cart->item_amount) ? round($grn_cart->item_amount, 2) : 0 }}
                                                                </span></td>
                                                        </tr>
                                                        <?php }?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- close child table for grn purchase cart -->
                                        </td>
                                        <td></td>
                                    </tr>
                                    <?php } } }else{ ?>
                                    <tr>
                                        <td colspan="13">No Data Found!</td>
                                    <tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
