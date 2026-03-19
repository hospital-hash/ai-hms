@extends('layouts/app')

@section('body_container')

<?php 
        $grn_return_cart = session()->get('grn_return_cart');
        $return_carts = DB::table('ph_grn_return_session_carts')->where('session_id',$grn_return_cart)->get();
    ?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body">
                        <div class="table-scrollable">
                            <div id="grn_return_response">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <form method="post" action="{{url('pharmacy/transaction/puchase/save-grn-return')}}" enctype='multipart/form-data' class="submit_form">
            
        @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">Vendor 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control vendor_id" name="vendor_id"  id="vendor_id">
                                        <option value="">Select Vendor</option>
                                        <?php foreach(get_ph_vendor() as $result){?>
                                        <option value="{{$result->id}}" <?php if(@$return_carts[0]->grn_vendor_id==$result->id){ echo 'selected';}?>   >{{$result->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">GRN Number  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no" name="receipt_no" value="<?php if(@$return_carts[0]->grn_receipt_no){echo @$return_cart->grn_receipt_no;}?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Party To Return  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="party_to_return"  id="member_code" required>
                                        <option value="">--Select One--</option>
                                        <?php foreach(get_ph_vendor() as $result){?>
                                        <option value="{{$result->id}}" <?php if(@$return_carts[0]->grn_vendor_id==$result->id){ echo 'selected';}?>   >{{$result->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- close form here -->
            <!-- open charge here -->
            <div class="row ">
                <div class="col-md-12">
                    <div class="card" >
                        <div class="card-body">
                            <div class="table-scrollable">
                                <div id="grn_return_response">

                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> Sr. No	 </th>
                                            <th nowrap> Vendor Name	 </th>
                                            <th nowrap> PO Type	 </th>
                                            <th nowrap> Voucher</th>
                                            <th nowrap>Invoice No	 </th>
                                            <th nowrap> Item </th>
                                            <th nowrap> Unit </th>
                                            <th nowrap> Rack </th>
                                            <th nowrap> Category</th>
                                            <th nowrap> Batch </th>
                                            <th nowrap>Expiry	 </th>
                                            <th nowrap> MRP </th>
                                            <th nowrap> Sale Rs. </th>
                                            <th nowrap> P Qty. </th>
                                            <th nowrap> Rm P Qty</th>
                                            <th nowrap> Rt Qty </th>
                                            <th nowrap> Fr Qty </th>
                                            <th nowrap> Rm Fr Qty</th>
                                            <th nowrap> PTR </th>
                                            <th nowrap> Dis% </th>
                                            <th nowrap> DisVal </th>
                                            <th nowrap> sgst%</th>
                                            <th nowrap> cgst% </th>
                                            <th nowrap> igst% </th>
                                            <th nowrap> Base</th>
                                            <th nowrap> Tax Amt </th>
                                            <th nowrap> Amt₹ </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    
                                        
                                        $i=0;
                                        foreach($return_carts as $return_cart){
                                            $result =  DB::table('ph_grn_purchase_carts')->where(['id'=>$return_cart->grn_purchase_id])->first();
                                            $vendor = DB::table('ph_vendor_masters')->where(['id'=>$result->vendor_id])->first();
                                            $batch = DB::table('ph_grn_batches')->where(['item_id'=>$result->item_id,'batch_no'=>$result->batch_no])->first();
                                            
                                            $total_loose_qty = $result->item_unit * $result->item_grn_qty;
                                            $batch_loose_qty = $batch->loose_qty;
                                            $pack_qty = ($batch_loose_qty * $result->item_grn_qty) / $total_loose_qty;
                                            if($result->item_grn_qty < round($pack_qty) )
                                            {
                                                $rm_q_qty = $result->item_grn_qty;
                                            }
                                            else
                                            {
                                                $rm_q_qty = round($pack_qty,2);
                                            }
                                    ?>
                                        <tr class="odd gradeX">
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$vendor->name}}</td>
                                            <td nowrap>OP</td>
                                            <td nowrap>{{$result->receipt_no}}</td>
                                            <td nowrap>{{$result->invoice_number}}</td>
                                            <td nowrap>{{$result->item_name}}</td>
                                            <td nowrap>1x{{$result->item_unit}}</td>
                                            <td nowrap></td>
                                            <td nowrap>{{$result->item_category}}</td>
                                            <td nowrap>{{$result->batch_no}}</td>
                                            <td nowrap>{{$result->exp_date}}</td>
                                            <td nowrap>{{$result->item_mrp}}</td>
                                            <td nowrap>{{$result->item_sale_rs}}</td>
                                            <td nowrap>{{$result->item_grn_qty}}
                                            <input type="hidden" class="purchase_p_qty_{{$i}}" value="{{$result->item_grn_qty}}"> 
                                            </td>
                                            <td nowrap>{{$pack_qty}}
                                                <input type="hidden" class="current_p_qty_{{$i}}" value="{{$rm_q_qty}}"> 
                                            </td>
                                            <td nowrap>
                                                <input type="hidden" name="purchase_item_id[]" value="{{$return_cart->grn_purchase_id}}">
                                                <input type="text" name="return_quantity[]" 
                                                class="return_quantity" id="<?php echo $i;?>" value="0" 
                                                style="width: 30px;" <?php if($rm_q_qty >=0){ }else{ echo 'readonly="readonly"';}?>>
                                                <input type="hidden" id="return_quantity_amount_{{$i}}" calss="ph_return_quantity_amount[]" value="0">
                                                <input type="hidden" name="purchase_receipt_number" value="{{$result->receipt_no}}">
                                            </td>
                                            <td nowrap>
                                                <?php if($result->item_fr_qty >0){?>
                                                <input type="hidden" class="purchase_p_fr_qty_{{$i}}" value="{{$result->item_fr_qty}}">
                                                {{$result->item_fr_qty}}
                                                <?php }else{echo 0;}?>
                                            </td>
                                            <td nowrap>
                                                
                                                <input type="text" name="fr_return_quantity[]" 
                                                class="fr_return_quantity" id="<?php echo $i;?>" value="0" <?php if($result->item_fr_qty >=0){ }else{ echo 'readonly="readonly"';}?>  style="width: 30px;">
                                            </td>
                                            <td nowrap>
                                                <input type="hidden" class="item_ptr_{{$i}}" value="{{$result->item_ptr}}"> 
                                                <span class="item_ptr_{{$i}}">{{$result->item_ptr}}</span>
                                            </td>
                                            <td nowrap>
                                            <input type="hidden" class="discount_percent_{{$i}}" value="{{$result->discount_percent}}"> 
                                                <span class="discount_percent_{{$i}}">{{$result->discount_percent}}%</span></td>
                                            <td nowrap>
                                                <input type="hidden" class="discount_amt_{{$i}}" value="{{$result->discount_amount}}"> 
                                                <span class="discount_amt_{{$i}}">{{$result->discount_amount}}</span>
                                            </td>
                                            <td nowrap>{{$result->item_sgst}}</td>
                                            <td nowrap>{{$result->item_cgst}}</td>
                                            <td nowrap>
                                                <input type="hidden" class="igst_{{$i}}" value="{{$result->item_igst}}"> 
                                                <span class="igst_{{$i}}">{{$result->item_igst}}</span>
                                            </td>
                                            <td nowrap>
                                                <input type="hidden" class="base_price_{{$i}}" value="{{$result->item_base}}"> 
                                                <span class="base_price_{{$i}}">{{round($result->item_base,2)}}</span>
                                            </td>
                                            <td nowrap>
                                                <input type="hidden" class="tax_amt_{{$i}}" value="{{$result->item_tax_amt}}"> 
                                                <span class="tax_amt_{{$i}}">{{round($result->item_tax_amt,2)}}</span>
                                            </td>
                                            <td nowrap>
                                                <input type="hidden" class="item_amount_{{$i}}" value="{{$result->item_amount}}"> 
                                                <span class="item_amount_{{$i}}">{{round($result->item_amount,2)}}</span>
                                                <input type="hidden" class="sum_item_amt" value="{{$result->item_amount}}">
                                            </td>
                                        </tr>
                                    <?php } ?>
                                    </tbody> 
                                </table>
                            </div>
                            <br>
                            <table class="" id="example4" style="width:35%; float:right;">
                                <tbody>
                                    <!-- <tr>
                                        <td>Net Amount</td>
                                        <td><input type="text" class="form-control" id="grn_return_total_net_amt" value="0"  readonly></td>
                                    </tr> -->
                                    <!-- <tr>
                                        <td>Discount Amount</td>
                                        <td><input type="text" class="form-control" id="grn_return_total_discount_amt" value="0" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Other Amount</td>
                                        <td><input type="text" class="form-control" id="total_other_amt" value="{{round(@$sale->tax_amount,2)}}" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Round Off (+/-)</td>
                                        <td><input type="text" class="form-control" id="total_round_of" value="{{round($sale->collect_amt,2)}}" readonly></td>
                                    </tr> -->
                                    <!-- <tr>
                                        <td>Total Amount</td>
                                        <td><input type="text" class="form-control" id="grn_return_total_collect_amt" value="{{round(@$sale->collect_amt,2)}}" readonly></td>
                                    </tr> -->
                                    <tr>
                                        <td></td>
                                        <td>
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('pharmacy/transaction/purchase/remove-grn-return-session-cart-item')}}" class="btn btn-default">Reset</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- session services close -->
                </div>
            </div>
        </form>
        <form action="{{url($page_data['page_url'])}}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" name="search" value="search" class="btn btn-info m-r-20">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <table class="table table-striped table-hover full-width"  id="example4">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No</th>
                                    <th nowrap> Pur. Rec. No.</th>
                                    <th nowrap> Ret. Rec. No.</th>
                                    <th nowrap> Pur Vendor</th>
                                    <th nowrap> Party to Ret.</th>
                                    <!-- <th nowrap> Remarks</th> -->
                                    <th nowrap> User</th>
                                    <th nowrap> Created At</th>
                                    <th nowrap> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($results==true){foreach($results as $result){ ?>
                                <tr class="odd gradeX">
                                    <td>{{++$rt}}</td>
                                    <td>{{$result->purhase_receipt_no}}</td>
                                    <td>{{$result->return_receipt_no}}</td>
                                    <td>{{get_ph_vendor_master($result->vendor_id)->name}}</td>
                                    <td>{{get_ph_vendor_master($result->party_to_return_id)->name}}</td>
                                    <td>{{$result->user_name}}</td>
                                    <td>{{$result->created_at}}</td>
                                    <td>
                                        <a href="{{url('/pharmacy/transaction/puchase/'.$result->id.'/grn-return-invoice/'.$result->timestamp)}}" target="blank" class="btn btn-info m-r-20">Print</a>
                                    </td>
                                </tr>

                                <?php } }?>
                            </tbody>
                        </table>
                    </div>
                </form>
        

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()