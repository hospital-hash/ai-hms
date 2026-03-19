@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <div class="row btn_list">
            <div class="col-md-12">
                <form action="{{url('store/transaction/purchase/store-create-po')}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10">
                                                
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:right;">Po Print</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" readonly="readonly" value="{{date('d-m-Y')}}" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PR No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                                <select class="select_class" name="" onchange="location= this.value;">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['results'] as $result)
                                                <option value="{{url('store/transaction/purchase/'.$result->id.'/create-po/'.$result->timestamp)}}" <?php if($result->id==$page_data['row']->id){ echo 'selected';}?> >{{$result->pr_no}}</option>
                                                @endforeach()
                                                <input type="hidden" name="pr_no" value="{{ $page_data['row']->pr_no}}">
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                                <select class="select_class" name="vendor_code" required>
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['vendors'] as $vendor)
                                                <option value="{{$vendor->code}}">{{$vendor->name}}</option>
                                                @endforeach()
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	PO No <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="po_no" value="CPO{{time()}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Currency <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="currency" value="RS" readonly>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                        <div class="table-scrollable request_cart_xxx">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                        <th nowrap> Sr. No.     </th>
                                        <th nowrap> Select     </th>
                                        <th nowrap> Item        </th>
                                        <!-- <th nowrap> Batch No        </th> -->
                                        <th nowrap> Unit     </th>
                                        <th nowrap> Quantity </th>
                                        <th nowrap> Request Reason </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if($page_data['carts'])
                                    {
                                        foreach($page_data['carts'] as $cart)
                                        {
                                            $po_session_cart = DB::table('store_create_po_session_carts')->where(['request_cart_id'=>$cart->id])->first();
                                            
                                    ?>
                                    <tr align="center">
                                        <td>{{$i++}}</td>
                                        <td>
                                            <?php if($po_session_cart==true){?>
                                            <input type="checkbox" disabled="disabled">
                                            <?php }else{?>
                                            <input type="checkbox" name="checkbox_store_item_cart" class="checkbox_store_item_cart" 
                                            data-url="{{url('store/get-store-item-batch-data-by-id-code')}}"
                                            value="{{$cart->id}}" 
                                            data-item_id="{{$cart->item_id}}"
                                            data-item_code="{{$cart->item_code}}"
                                            data-item_name="{{$cart->item_name}}" 
                                            data-batch_no="{{$cart->batch_no}}" 
                                            data-request_qty="{{$cart->request_qty}}"
                                            data-unit_id="{{get_store_item_master_by_id($cart->item_id)->store_unit_id}}" 
                                            data-unit_name="{{get_store_item_master_by_id($cart->item_id)->store_unit_name}}">
                                            <?php }?>
                                        </td>
                                        <td>{{$cart->item_name}}</td>
                                        <!-- <td>{{$cart->batch_no}}</td> -->
                                        <td>{{get_store_store_unit_master_by_id(get_store_item_master_by_id($cart->item_id)->store_unit_id)->name}}</td>
                                        <td>{{$cart->request_qty}}</td>
                                        <td>{{$cart->request_reason}}</td>
                                    </tr>
                                    <?php } }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- close grn detail form -->
                    <!-- grn form for add item -->
                    <div class="card-body">
                        <div>
                            <div class="row">
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>Item</label>
                                        <input type="text" class="form-control" id="store_item_name" name="store_item_name">
                                        <input type="hidden" name="rquest_cart_id" id="rquest_cart_id">
                                        <input type="hidden" name="store_item_id" id="store_item_id">
                                        <input type="hidden" name="store_unit_id" id="store_unit_id">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Unit</label>
                                        <input type="text" class="form-control" name="item_unit_name" id="item_unit_name">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Company</label>
                                        <select class="select_class" name="item_company_code" id="item_company_code">
                                            <option value="">~~Select One~~</option>
                                            @foreach($page_data['companies'] as $company)
                                            <option value="{{$company->code}}" @if(@$row->item_type_id==$company->code) selected @endif>{{$company->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Model</label>
                                        <input type="text" class="form-control" name="model_no" id="model_no">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Batch No</label>
                                        <input type="text" class="form-control" name="batch_no" id="batch_no">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Description</label>
                                        <input type="text" class="form-control" name="description" id="description" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-8 col-md-8">
                                        <div class="show_store_batch_item_name">
                                        </div> 
                                    </div>
                                </div>
                                <div class="form-group row">
                                    
                                    <div class="col-lg-2 col-md-2">
                                        <label>Required Qty</label>
                                        <input type="text" class="form-control" readonly name="required_quantity" id="required_quantity">
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR</label>
                                        <input type="text" class="form-control" name="req_ptr_price" id="req_ptr_price">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP</label>
                                        <input type="text" class="form-control" name="req_mrp_price" id="req_mrp_price">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <label>Tax On PTR</label>
                                        <input type="checkbox" name="tax_on_ptr" id="tax_on_ptr">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <label>Tax On MRP</label>
                                        <input type="checkbox" name="tax_on_mrp" id="tax_on_mrp">
                                    </div>
                                    
                                    <div class="col-lg-2 col-md-2">
                                        <label>Discount Type</label>
                                        <select class="select_class" name="discount_type" id="discount_type">
                                            <option value="">~~Select One~~</option>
                                            <option value="fixed">Rs.</option>
                                            <option value="percent">%</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- discount_amt -->
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>Discount Type Amt</label>
                                        <input type="text" class="form-control" name="ptr_discount_type_amt" id="ptr_discount_type_amt">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <label>Tax on Discount</label>
                                        <input type="checkbox" name="tax_on_discount" id="tax_on_discount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Tax</label>
                                        <select class="select_class" name="tax_id" id="tax_id">
                                            <option value="">~~Select One~~</option>
                                            @foreach($page_data['taxes'] as $tax)
                                            <option value="{{$tax->name}}">GST @ {{$tax->name}}%</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Discount Amt.</label>
                                        <input type="text" readonly class="form-control" name="ptr_discount_amount" id="ptr_discount_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR Total Amt</label>
                                        <input type="text" readonly class="form-control" name="ptr_total_amt" id="ptr_total_amt">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR TAX Amt.</label>
                                        <input type="text" readonly class="form-control" name="ptr_tax_amount" id="ptr_tax_amount">
                                    </div>
                                    
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR Net Amount</label>
                                        <input type="text" readonly class="form-control" name="ptr_net_amount" id="ptr_net_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP Total Amt</label>
                                        <input type="text" readonly class="form-control" name="mrp_total_amt" id="mrp_total_amt">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP TAX Amt.</label>
                                        <input type="text" readonly class="form-control" name="mrp_tax_amount" id="mrp_tax_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP Net Amount</label>
                                        <input type="text" readonly class="form-control" name="mrp_net_amount" id="mrp_net_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_create_po_session_cart" data-url="{{url('store/transaction/purchase/store-create-po-in-session-cart')}}">Add</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="update_create_po_session_cart" data-url="{{url('store/transaction/purchase/update_create_po_session_cart')}}">Update</a>
                                        <input type="hidden" id="session_cart_id" value="">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="create_po_session_data">
                                @php 
                                    $create_po_session_id = Session::get('create_po_session_id');
                                    $create_po_session_carts = DB::table('store_create_po_session_carts')->where(['session_id'=>$create_po_session_id])->get();
                                    $i=1;
                                @endphp
                                @if(count($create_po_session_carts) > 0)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Company</th>
                                                <th nowrap> Model</th>
                                                <th nowrap> PTR Amt</th>
                                                <th nowrap> MRP Amt</th>
                                                <th nowrap> Req Qty</th>
                                                <th nowrap> Discount</th>
                                                <th nowrap> Total PTR Amt</th>
                                                <th nowrap> Net PTR Amt (Inc. Tax)	 </th>
                                                <th nowrap> Total MRP Amt</th>
                                                <th nowrap> Net MRP Amt (Inc. Tax)	 </th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $gross_amt = 0; $discount_amt = 0; $tax_amt = 0; $total_amt = 0;
                                            @endphp
                                            @foreach($create_po_session_carts as $session_cart)
                                            @php
                                                $gross_amt += $session_cart->net_amount;
                                                $discount_amt += $session_cart->discount_amt;
                                                $total_amt += $session_cart->net_amount - $session_cart->discount_amt;
                                            @endphp
                                            <tr>
                                                <td nowrap>{{$i++}}</td>
                                                <td nowrap>{{$session_cart->item_name}}</td>
                                                <td nowrap>{{$session_cart->unit_name}}</td>
                                                <td nowrap>{{$session_cart->company_name}}</td>
                                                <td nowrap>{{$session_cart->model_no}}</td>
                                                <td nowrap>{{$session_cart->ptr_price}}</td>
                                                <td nowrap>{{$session_cart->mrp_price}}</td>
                                                <td nowrap>{{$session_cart->require_qty}}</td>
                                                <td nowrap>{{$session_cart->ptr_discount_type_amt}}</td>
                                                <td nowrap>{{$session_cart->ptr_total_amt}}</td>
                                                <td nowrap>{{$session_cart->ptr_net_amt}}</td>
                                                <td nowrap>{{$session_cart->mrp_total_amt}}</td>
                                                <td nowrap>{{$session_cart->mrp_net_amt}}</td>
                                                <td nowrap>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" onclick="return confirm('want to update!')" data-post_url="{{url('store/transaction/purchase/edit_create_po_session_cart_item')}}" class="btn btn-primary btn-xs edit_create_po_session_cart_item">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <!-- <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" class="btn btn-danger btn-xs remove_store_direct_grn_cart_item" data-post_url="{{url('store/transaction/store/remove_store_direct_grn_cart_item')}}" onclick="return confirm('want to delete!')">
                                                        <i class="fa fa-trash-o "></i>
                                                    </a> -->
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" class="btn btn-danger btn-xs remove_create_po_session_cart_item" data-post_url="{{url('store/transaction/purchase/remove_create_po_session_cart_item')}}" onclick="return confirm('want to delete!')">
                                                        <i class="fa fa-trash-o "></i>
                                                    </a>
                                                    
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    
                                </div>
                                <br>
                                @endif
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Remarks	
                                        </label>
                                        <div class="col-lg-8 col-md-8">
                                            <input type="text" name="remarks" class="form-control" required>
                                        </div>
                                        
                                        <div class="col-lg-2 col-md-2">
                                        
                                        <a href="javascript:void(0)" style="float:right;" class="btn btn-info m-r-20">Reset</a>
                                        <button type="submit" style="float:right;" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </form>
                <div class="table-scrollable">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Sr No</th>
                                <th nowrap> PO No.	</th>
                                <th nowrap> Level 1 Status</th>
                                <th nowrap>Level 1 Remark</th>
                                <th nowrap> Level 2 Status</th>
                                <th nowrap>Level 2 Remark</th>
                                <!-- <th nowrap> Action </th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                if(count($page_data['create_po'])>0)
                                {
                                    foreach($page_data['create_po'] as $result)
                                    {
                            ?>
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$result->po_no}}</td>
                                <td><?php if($result->status==1){echo "Approved";}else{echo "Pending";}?></td>
                                <td>{{$result->approve_lavel_one_remarks}}</td>
                                <td><?php if($result->status==2){echo "Approved";}else{echo "Pending";}?></td>
                                <td>{{$result->approve_lavel_two_remarks}}</td>
<!--                                 
                                <td>
                                    <a href="{{url('store/master/'.$result->id.'/delete-item-type-master',$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                        <i class="fa fa-trash-o "></i>
                                    </a>
                                    <a href="{{url('store/master/'.$result->id.'/update-item-type-master',$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                </td> -->
                            </tr>
                            <?php } }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
