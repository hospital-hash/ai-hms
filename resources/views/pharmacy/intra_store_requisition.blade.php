@extends('layouts/app')

@section('body_container')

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
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        
                        <div class="table-scrollable">
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-requisition-session-cart')}}" class="submit_form">
                                @csrf
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap="nowrap"> Sr No	 </th>
                                            <th nowrap="nowrap"> Item </th>
                                            <th nowrap="nowrap"> Unit </th>
                                            <th nowrap="nowrap"> Category </th>
                                            <th nowrap="nowrap"> Batch </th>
                                            <th nowrap="nowrap"> Exp Date </th>
                                            <!-- <th>MRP </th> -->
                                            <th nowrap="nowrap"> Pack Qty </th>
                                            <th nowrap="nowrap"> Loose Qty </th>
                                            <th nowrap="nowrap">  </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td nowrap="nowrap">1</td>
                                            <td>
                                                <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" style="width: 250px;" class=" form-control pharmacy_purchase_sale_input sale_item_name" required style="width:100px;">
                                                <input type="hidden"  name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id">
                                            </td>
                                            <td>
                                                <input type="text" name="item_unit" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly required>
                                            </td>
                                            <td>
                                                <input type="text" name="item_category" id="item_category" class="form-control pharmacy_purchase_sale_input item_category" readonly>
                                            </td>
                                            <td>
                                                <input type="text" style="width: 100px;" name="batch_no" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" required  readonly>
                                                <input type="hidden" name="batch_id" class="batch_id">
                                            </td>
                                            <td>
                                                <input type="text" style="width: 150px;" name="exp_date" id="exp_date" class="form-control pharmacy_purchase_sale_input exp_date" placeholder="DD/YYYY" required readonly>
                                            </td>
                                            <td>
                                                <input type="text" style="width: 100px;" name="pack_quantity" id="pack_quantity" class="form-control pharmacy_purchase_sale_input pack_quantity" placeholder="Pack Qty">
                                            </td>
                                            <td>
                                                <input type="number" style="width: 100px;" name="loose_quantity" id="loose_quantity" class="form-control pharmacy_purchase_sale_input loose_quantity" placeholder="Loose Qty" readonly required="">
                                            </td>
                                                <input type="hidden" name="discount_percent" id="discount_percent" readonly class="form-control pharmacy_purchase_sale_input discount_percent" placeholder="0">
                                                <input type="hidden" name="discount_amount" id="discount_amount" class="form-control pharmacy_purchase_sale_input discount_amount" placeholder="0" readonly></td>
                                                <input type="hidden" style="width: 100px;" name="item_mrp" id="item_mrp" class="form-control pharmacy_purchase_sale_input item_mrp" placeholder="MRP" required readonly>
                                                <input type="hidden" name="item_sgst" id="item_sgst" class="form-control pharmacy_purchase_sale_input item_sgst" placeholder="0" readonly>
                                                <input type="hidden" name="item_cgst" id="item_cgst" class="form-control pharmacy_purchase_sale_input item_cgst" placeholder="0" readonly style="width:35px">
                                                <input type="hidden" name="sale_tax_amt" id="sale_tax_amt" class="form-control pharmacy_purchase_sale_input sale_tax_amt" placeholder="0" readonly >
                                                <input type="hidden" name="sale_item_amount" id="sale_item_amount" class="form-control pharmacy_purchase_sale_input sale_item_amount" placeholder="0" readonly>
                                            <td><input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="Add"></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-6 show_items">

                                </div>
                            </form>
                        </div>
                        <br>
                        <div class="card-body " id="bar-parent5">
                            <div class="form-group row show_sale_cart_item_XXX">
                                <?php 
                                    $output = '';
                                    
                                    if(count($page_data['session_cart'])>0)
                                    {?>
                                            <table class="table table-striped table-hover full-width">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Item </th>
                                                    <th> Unit </th>
                                                    <th> Category </th>
                                                    <th> Batch </th>
                                                    <th> Exp Date </th>
                                                    <!-- <th>MRP </th> -->
                                                    <th> Pack Qty </th>
                                                    <th> Loose Qty </th>
                                                    <th> Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                    <?php
                                            $i=1;
                                            $total_base = 0;
                                            $total_tax = 0;
                                            $total_amt = 0;
                                            $requisition_session_cart = session()->get('requisition_session_cart');
                                            foreach($page_data['session_cart'] as $get_sale_session_cart){
                                                $total_base += $get_sale_session_cart->sale_item_amount;
                                                $total_tax += $get_sale_session_cart->sale_tax_amt;
                                                $total_amt += $get_sale_session_cart->sale_item_amount;
                                            
                                    ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i++}}</td>
                                                    <td>{{$get_sale_session_cart->item_name}}</td>
                                                    <td>{{$get_sale_session_cart->item_unit}}</td>
                                                    <td>{{$get_sale_session_cart->item_category}}</td>
                                                    <td>{{$get_sale_session_cart->batch_no}}</td>
                                                    <td>{{$get_sale_session_cart->exp_date}}</td>
                                                    <!-- <td>{{$get_sale_session_cart->item_mrp}}</td> -->
                                                    <td>{{$get_sale_session_cart->pack_quantity}}</td>
                                                    <td>{{$get_sale_session_cart->loose_quantity}}</td>
                                                    <td><a href="{{url('pharmacy/transaction/intra-store/'.$get_sale_session_cart->id.'/remove_requisition_session_cart_item/'.$requisition_session_cart)}}" class="btn btn-danger btn-xs" data-cartid="'.$get_sale_session_cart->id.'"><i class="fa fa-trash"></i></a></td>
                                                </tr>
                                            <?php }?>
                                            </tbody>
                                        </table>
                                        
                                    <?php } ?>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-intra-store-requisition')}}" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Requisition No <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-4 col-md-4">
                                            <input class="form-control" name="receipt_no" id="receipt_no" value="<?php echo global_hospital_pharmacy_receipt_no();?>" readonly required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Date  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                            <input type="text" class="form-control" name="bill_date" readonly="readonly" id="bill_date" placeholder="Item Code " required="required" value="<?php echo date('d-m-Y',time()); ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Intra Store <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-4 col-md-4">
                                            <select name="intra_store_id" class="form-control searchWithDropDown" required>
                                                    <option value="">~~Select One~~</option>
                                                @foreach($results as $result)
                                                    <option value="{{$result->intra_store_id}}">{{ph_intra_stores_by_id($result->intra_store_id)->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">User   <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                            <input type="text" class="form-control" name="user_id" readonly="readonly" id="user_id" placeholder="user_id " required="required" value="{{Auth()->User()->name}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Remarks   <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                            <input type="text" class="form-control" name="remarks" id="remarks" placeholder="" required="required">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Purpose of Request <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-4 col-md-4">
                                            <select name="purpose_of_request" class="form-control">
                                                    <option value="stock">Stock</option>
                                                    <option value="current use">Current Use</option>
                                                    <option value="emergency">Emergency</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">

                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        <!-- close form here -->
    </div>
</div>
@endsection()
