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
                <form action="{{url('store/transaction/store/store-direct-grn-purchase')}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Grn No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="name" value="CDSRV{{time()}}" required readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	invoice Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control mdl-textfield__input" name="invoice_date" id="date" value="<?php if(@$post_data['invoice_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Invoice No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="invoice_no" value="<?php echo @$post_data['invoice_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Gate No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="gate_name">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="vendor_code" required>
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['vendors'] as $vendor)
                                                <option value="{{$vendor->code}}" @if(@$row->vendor_code==$vendor->code) selected @endif>{{$vendor->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Challan No <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="challan_no" value="" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Challan Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control mdl-textfield__input" name="challan_date" id="date" value="<?php if(@$post_data['challan_date']){echo @$post_data['challan_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Receiver <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="receiver_id" required>
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{$user->id}}" @if(@$row->receiver_id==$user->id) selected @endif>{{strtoupper($user->name)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div> 
                            </div>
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
                                        <input type="text" autocomplete="off" class="form-control" id="store_item_name" name="store_item_name" data-url="{{url('store/get-store-item-by-item-name')}}">
                                        <input type="hidden" name="store_item_id" id="store_item_id">
                                        <input type="hidden" name="store_item_code" id="store_item_code">
                                        <input type="hidden" name="store_item_unit_id" id="store_item_unit_id">
                                        
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Unit</label>
                                        <input type="text" autocomplete="off" class="form-control" name="item_unit_name" id="item_unit_name">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Batch No/ Serial No</label>
                                        <input type="text" autocomplete="off" class="form-control" name="batch_no" id="batch_no" value="BAT{{time()}}">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Model</label>
                                        <input type="text" autocomplete="off" class="form-control" name="model_no" id="model_no">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Exp. Date</label>
                                        <input type="text" autocomplete="off" class="form-control mdl-textfield__input exp_date" name="exp_date" id="date" value="<?php if(@$post_data['invoice_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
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
                                </div>

                                <!-- ===== WARRANTY FIELDS ROW (NEW) ===== -->
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>Warranty <small class="text-muted">(Months)</small></label>
                                        <input type="number" autocomplete="off" class="form-control" name="warranty_months" id="warranty_months" min="0" placeholder="e.g. 12">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Warranty Start Date</label>
                                        <input type="text" autocomplete="off" class="form-control mdl-textfield__input" name="warranty_start_date" id="warranty_start_date" value="<?php echo date('d-m-Y', time()); ?>" placeholder="dd-mm-yyyy">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Warranty Expiry Date</label>
                                        <input type="text" autocomplete="off" class="form-control" name="warranty_expiry_date" id="warranty_expiry_date" readonly placeholder="Auto Calculated">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Warranty Type</label>
                                        <select class="select_class" name="warranty_type" id="warranty_type">
                                            <option value="">~~Select One~~</option>
                                            <option value="manufacturer">Manufacturer</option>
                                            <option value="vendor">Vendor</option>
                                            <option value="extended">Extended</option>
                                            <option value="on_site">On-Site</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <label>Warranty Remarks</label>
                                        <input type="text" autocomplete="off" class="form-control" name="warranty_remarks" id="warranty_remarks" placeholder="Optional warranty notes">
                                    </div>
                                </div>
                                <!-- ===== END WARRANTY FIELDS ===== -->

                                <div class="form-group row">
                                    <div class="col-lg-8 col-md-8">
                                        <div class="show_store_item_name">
                                            
                                        </div>
                                        <div class="show_store_batch_item_name">
                                            
                                        </div> 
                                    </div>
                                    
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>Required Qty</label>
                                        <input type="text" autocomplete="off" class="form-control" name="required_quantity" id="required_quantity">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Free</label>
                                        <input type="text" autocomplete="off" class="form-control" name="free_qty" id="free_qty">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR</label>
                                        <input type="text" autocomplete="off" class="form-control" name="req_ptr_price" id="req_ptr_price">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP</label>
                                        <input type="text" autocomplete="off" class="form-control" name="req_mrp_price" id="req_mrp_price">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Tax</label>
                                        <select class="select_class" name="tax_id" id="tax_id">
                                            <option value="">~~Select One~~</option>
                                            @foreach($page_data['taxes'] as $tax)
                                            <option value="{{$tax->id}}" data-tax_percent="{{$tax->name}}">GST @ {{$tax->name}}%</option>
                                            @endforeach
                                        </select>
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
                                        <input type="text" autocomplete="off" class="form-control" name="ptr_discount_type_amt" id="ptr_discount_type_amt">
                                    </div>
                                    <!-- <div class="col-lg-2 col-md-2">
                                        <br>
                                        <label>Tax on Discount</label>
                                        <input type="checkbox" name="tax_on_discount" id="tax_on_discount">
                                    </div> -->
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
                                        <label>Discount Amt.</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="ptr_discount_amount" id="ptr_discount_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR Total Amt</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="ptr_total_amt" id="ptr_total_amt">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR TAX Amt.</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="ptr_tax_amount" id="ptr_tax_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>PTR Net Amount</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="ptr_net_amount" id="ptr_net_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP Total Amt</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="mrp_total_amt" id="mrp_total_amt">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP TAX Amt.</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="mrp_tax_amount" id="mrp_tax_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>MRP Net Amount</label>
                                        <input type="text" autocomplete="off" readonly class="form-control" name="mrp_net_amount" id="mrp_net_amount">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_grn_session_cart" data-url="{{url('store/transaction/store/store-direct-grn-in-session-cart')}}">Add</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="update_grn_session_cart" data-url="{{url('store/transaction/store/update-direct-grn-in-session-cart')}}">Update</a>
                                        <input type="hidden" id="session_cart_id" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="direct_grn_session_data">
                                @php 
                                    $store_direct_grn_session_id = Session::get('store_direct_grn_session_id');
                                    $direct_drn_session_carts = DB::table('store_direct_grn_session_carts')->where(['session_id'=>$store_direct_grn_session_id])->get();
                                    $i=1;
                                @endphp
                                @if(count($direct_drn_session_carts) > 0)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Batch</th>
                                                <th nowrap> Model</th>
                                                <th nowrap> Exp Date</th>
                                                <th nowrap> Company</th>
                                                <th nowrap> Warranty (Months)</th>
                                                <th nowrap> Warranty Start</th>
                                                <th nowrap> Warranty Expiry</th>
                                                <th nowrap> Warranty Type</th>
                                                <th nowrap> Required Qty	</th>
                                                <th nowrap> Free	 </th>
                                                <th nowrap> PTR Amt</th>
                                                <th nowrap> MRP Amt</th>
                                                <th nowrap> Total Amt</th>
                                                <th nowrap> Discount</th>
                                                <th nowrap> Tax</th>
                                                <th nowrap> Total Tax</th>
                                                <th nowrap> Net Amt	</th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $gross_amt = 0; $discount_amt = 0; $tax_amt = 0; $total_amt = 0;
                                            @endphp
                                            @foreach($direct_drn_session_carts as $session_cart)
                                            @php
                                                $gross_amt += $session_cart->ptr_total_amt;
                                                $discount_amt += $session_cart->discount_amt;
                                                $total_tax_amt += $session_cart->ptr_tax_amt;
                                                $total_amt += $session_cart->net_amount - $session_cart->discount_amt;
                                                $net_amount = ($session_cart->ptr_total_amt + $session_cart->ptr_tax_amt) - $session_cart->discount_amt;
                                                $total_net_amt += $net_amount;
                                            @endphp
                                            <tr>
                                                <td nowrap>{{$i++}}</td>
                                                <td nowrap>{{$session_cart->item_name}}</td>
                                                <td nowrap>{{$session_cart->item_unit_name}}</td>
                                                <td nowrap>{{$session_cart->batch_no}}</td>
                                                <td nowrap>{{$session_cart->model_no}}</td>
                                                <td nowrap>{{$session_cart->exp_date}}</td>
                                                <td nowrap>{{$session_cart->company_name}}</td>
                                                <td nowrap>{{@$session_cart->warranty_months ?? '-'}}</td>
                                                <td nowrap>{{@$session_cart->warranty_start_date ?? '-'}}</td>
                                                <td nowrap>
                                                    @if(@$session_cart->warranty_expiry_date)
                                                        @php
                                                            $expiry = \Carbon\Carbon::createFromFormat('d-m-Y', $session_cart->warranty_expiry_date);
                                                            $daysLeft = now()->diffInDays($expiry, false);
                                                        @endphp
                                                        <span class="{{ $daysLeft < 30 ? 'text-danger' : ($daysLeft < 90 ? 'text-warning' : 'text-success') }}">
                                                            {{$session_cart->warranty_expiry_date}}
                                                        </span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td nowrap>{{@$session_cart->warranty_type ?? '-'}}</td>
                                                <td nowrap>{{$session_cart->rquired_qty}}</td>
                                                <td nowrap>{{$session_cart->free_qty}}</td>
                                                <td nowrap>{{$session_cart->ptr_amt}}</td>
                                                <td nowrap>{{$session_cart->mrp_amt}}</td>
                                                <td nowrap>{{number_format($session_cart->ptr_total_amt,2)}}</td>
                                                <td nowrap>{{number_format($session_cart->discount_amt,2)}}</td>
                                                <td nowrap>{{$session_cart->tax_amt}}%</td>
                                                <td nowrap>{{number_format(@$session_cart->ptr_tax_amt,2)}}</td>
                                                <td nowrap>{{number_format(($net_amount),2)}}</td>
                                                <td nowrap>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" onclick="return confirm('want to update!')" data-post_url="{{url('store/transaction/store/edit_store_direct_grn_cart_item')}}" class="btn btn-primary btn-xs edit_store_direct_grn_cart_item">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" class="btn btn-danger btn-xs remove_store_direct_grn_cart_item" data-post_url="{{url('store/transaction/store/remove_store_direct_grn_cart_item')}}" onclick="return confirm('want to delete!')">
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
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Gross Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="gross_amt" value="{{round($gross_amt)}}" id="gross_amt" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Item Wise Discount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="item_wise_discount" readonly value="{{round($discount_amt)}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Tax Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="tax_amount" readonly value="{{round($total_tax_amt)}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Total Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control"  readonly value="{{round($total_net_amt)}}">
                                            <input type="hidden" class="form-control" name="total_amount" id="total_amount"  value="{{$total_net_amt}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	On Bill Discount(%)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" id="grn_on_bill_discount_percent">
                                            <input type="hidden" autocomplete="off" class="form-control" name="on_bill_discount_percent" id="grn_on_bill_discount_percent_with_name" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	On Bill Discount(RS)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="on_bill_discount_rupees" id="on_bill_discount_rupees">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	<a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#extra">Extra</a>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="extra_amount" id="extra_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Roundoff (+/-)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="roundofamt" readonly required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Credit Note
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="credit_note" readonly >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Payable Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" id="payable_amount" name="payable_amount" readonly value="{{$total_net_amt}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Payment Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="payment_type" readonly value="Credit">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Due Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" autocomplete="off" class="form-control" name="due_amount" id="due_amount" readonly value="{{$total_net_amt}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="{{url('store/transaction/store/reset-direct-grn')}}" class="btn btn-info m-r-20">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <!-- open model for extra -->
                    <div class="modal fade" id="extra" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <form action="javascript:void(0)" method="post" id="form_sample_1" class="form-horizontal">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-body">
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Flight
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" autocomplete="off" name="flight" id="flight"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Transport
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" autocomplete="off" name="transport" id="transport"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Fuel
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" autocomplete="off" name="fule" id="fule"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Others
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" autocomplete="off" name="others" id="others"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4"></button>
                                            </label>
                                            <div class="col-md-8">
                                            <button type="submit" data-bs-dismiss="modal"
                                        aria-label="Close" class="btn btn-info m-r-20" id="extra_submit">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- close model for extra-->
                </form>
                 <!-- close grn form for add item -->
                <div class="card-body">
                    <div>
                        <form method="post" action="{{url($page_data['search_url'])}}">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-1 col-md-1 control-label">From Date</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" autocomplete="off" class="form-control mdl-textfield__input" name="from_date" id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">To Date</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" autocomplete="off" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">GRN NO</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" autocomplete="off" class="form-control" name="grn_no" value="{{@$post_data['grn_no']}}">
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">Vendor</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="select_class" name="vendor_code">
                                            <option value="">~~Select One~~</option>
                                            @foreach($page_data['vendors'] as $vendor)
                                            <option value="{{$vendor->code}}" 
                                            @if(@$post_data['vendor_code']==$vendor->code) selected @endif>{{$vendor->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-scrollable">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Sr No</th>
                                <th nowrap> GRN No</th>
                                <th nowrap> GRN Date</th>
                                <th nowrap>Vendor Name</th>
                                <th nowrap> Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                if(count($results)>0)
                                {
                                    foreach($results as $result)
                                    {
                            ?>
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$result->grn_number}}</td>
                                <td>{{$result->created_at}}</td>
                                <td>{{$result->vendor_name}}</td>
                                <td>
                                    <a target="blank" href="{{url('store/transaction/store/'.$result->grn_number.'/direct-grn-invoice/'.$result->id)}}" class="btn btn-info m-r-20">Print</a>
                                </td>     
                                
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

{{-- ===== WARRANTY AUTO-CALCULATION JAVASCRIPT ===== --}}
<script>
/**
 * Warranty Expiry Auto-Calculation
 * Triggers when either warranty_months or warranty_start_date changes.
 * Date format used throughout: dd-mm-yyyy (matching existing form convention).
 */
function calculateWarrantyExpiry() {
    var monthsVal   = document.getElementById('warranty_months').value;
    var startVal    = document.getElementById('warranty_start_date').value;
    var expiryField = document.getElementById('warranty_expiry_date');

    // Clear if either field is empty
    if (!monthsVal || !startVal) {
        expiryField.value = '';
        return;
    }

    var months = parseInt(monthsVal, 10);
    if (isNaN(months) || months < 0) {
        expiryField.value = '';
        return;
    }

    // Parse dd-mm-yyyy
    var parts = startVal.split('-');
    if (parts.length !== 3) {
        expiryField.value = 'Invalid date format';
        return;
    }

    var day   = parseInt(parts[0], 10);
    var month = parseInt(parts[1], 10) - 1; // JS months are 0-indexed
    var year  = parseInt(parts[2], 10);

    var startDate = new Date(year, month, day);
    if (isNaN(startDate.getTime())) {
        expiryField.value = 'Invalid date';
        return;
    }

    // Add warranty months
    var expiryDate = new Date(startDate);
    expiryDate.setMonth(expiryDate.getMonth() + months);

    // Format back to dd-mm-yyyy
    var dd   = String(expiryDate.getDate()).padStart(2, '0');
    var mm   = String(expiryDate.getMonth() + 1).padStart(2, '0');
    var yyyy = expiryDate.getFullYear();

    expiryField.value = dd + '-' + mm + '-' + yyyy;

    // Visual feedback: highlight if warranty expired
    var today = new Date();
    today.setHours(0, 0, 0, 0);
    if (expiryDate < today) {
        expiryField.style.backgroundColor = '#ffe0e0'; // light red - expired
        expiryField.title = 'Warning: Warranty already expired!';
    } else {
        expiryField.style.backgroundColor = '#e0ffe0'; // light green - valid
        expiryField.title = 'Warranty valid until ' + expiryField.value;
    }
}

// Attach listeners
document.getElementById('warranty_months').addEventListener('input', calculateWarrantyExpiry);
document.getElementById('warranty_months').addEventListener('change', calculateWarrantyExpiry);
document.getElementById('warranty_start_date').addEventListener('change', calculateWarrantyExpiry);
document.getElementById('warranty_start_date').addEventListener('blur', calculateWarrantyExpiry);

// Run on page load in case fields are pre-filled (edit mode)
document.addEventListener('DOMContentLoaded', function() {
    calculateWarrantyExpiry();
});
</script>
{{-- ===== END WARRANTY SCRIPT ===== --}}

@endsection()