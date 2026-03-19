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
                <form action="#" method="post">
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
                                            <input type="text" class="form-control" name="name" value="CDSRV{{time()}}" required readonly>
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">	Invoice No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="invoice_no" value="<?php echo @$post_data['invoice_no'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	invoice Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="invoice_date" id="date" value="<?php if(@$post_data['invoice_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	PO Number <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                                <select class="select_class" onchange="location= this.value;">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['release_po'] as $result)
                                                <option value="{{url('store/transaction/store/'.$result->id.'/grn-approve/'.$result->time_stamps)}}" <?php if($result->id==$row->id){ echo 'selected';}?> >{{$result->po_no}}</option>
                                                @endforeach()
                                            </select>
                                            <input type="hidden" name="po_no" value="{{$row->po_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="vendor_name" value="{{$row->vendor_name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Challan No <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="challan_no" value="" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Challan Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="challan_date" id="date" value="<?php if(@$post_data['challan_date']){echo @$post_data['challan_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Order Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="created_at" value="{{$row->created_at}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Gate No <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="gate_number">
                                        </div>
                                    </div>
                                    <div class="form-group row">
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
                            <div class="direct_grn_session_data">
                                @if($page_data['grn_carts'])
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
                                                <th nowrap> Order	</th>
                                                <th nowrap> Rec Qty	 </th>
                                                <th nowrap> Free	 </th>
                                                <th nowrap> Pending</th>
                                                <th nowrap> Item Code</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i=0;?>
                                            @foreach($page_data['grn_carts'] as $session_cart)
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <input type="hidden" name="total_cart" value="{{count($page_data['grn_carts'])}}">
                                                <input type="hidden" name="order_id_{{$i}}" value="{{$session_cart->order_id}}">
                                                <input type="hidden" name="item_id_{{$i}}" value="{{$session_cart->item_id}}">
                                                <td>{{$session_cart->item_name}}</td>
                                                <td>{{$session_cart->unit_name}}</td>
                                                <td><input type="text" name="batch_no_{{$i}}" class="form-control" value="{{get_store_grn_batch_by_item_id($session_cart->item_id)->batch_no}}" style="width:70px;"></td>
                                                <td><input type="text" name="model_no_{{$i}}" class="form-control" value="{{get_store_grn_batch_by_item_id($session_cart->item_id)->model_no}}" style="width:70px;"></td>
                                                <td><input type="text" name="exp_date_{{$i}}" class="form-control mdl-textfield__input" id="date" value="{{get_store_grn_batch_by_item_id($session_cart->item_id)->exp_date}}" style="width:120px;"></td>
                                                <td>
                                                <select class="select_class" name="company_code_{{$i}}" id="company_code_{{$i}}">
                                                    <option value="">~~Select One~~</option>
                                                    @foreach($page_data['companies'] as $company)
                                                    <option value="{{$company->code}}" @if(@$session_cart->company_id==$company->code) selected @endif>{{$company->name}}</option>
                                                    @endforeach
                                                </select>
                                                </td>
                                                <td><input type="text" name="grn_request_qty_{{$i}}" class="form-control" id="grn_request_qty_{{$i}}" value="{{$session_cart->request_qty}}" style="width:120px;" readonly></td>
                                                <td>
                                                    <input type="hidden" name="ptr_amt_{{$i}}" id="ptr_amt_{{$i}}" value="{{$session_cart->ptr_price}}">
                                                    <input type="text" data-rowid="{{$i}}" name="grn_require_qty_{{$i}}" class="form-control grn_require_qty"  value="{{$session_cart->rquired_qty}}" style="width:120px;">
                                                </td>
                                                <td>
                                                    <input type="text" name="grn_free_qty_{{$i}}" class="form-control" value="{{$session_cart->free_qty}}"  style="width:120px;">
                                                </td>
                                                <td>
                                                    <span class="pending_qty" id="grn_pending_qty_{{$i}}">{{$session_cart->request_qty - $session_cart->rquired_qty}}</span>
                                                </td>
                                                <td>{{get_store_grn_batch_by_item_id($session_cart->item_id)->item_code}} </td>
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
                                            <input type="text" class="form-control" id="gross_amt" name="gross_amt" value="" readonly>
                                        </div>
                                    </div>
                                   
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	On Bill Discount(%)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="grn_on_bill_discount_percent" id="grn_on_bill_discount_percent" >
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	On Bill Discount(RS)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="on_bill_discount_rupees" id="on_bill_discount_rupees">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Tax Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="tax_amount" readonly value="{{number_format($tax_amt,2)}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	<a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#extra">Extra</a>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="extra_amount" id="extra_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Advance Paid
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="advance_paid" readonly required value="0.00">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Roundoff (+/-)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="roundofamt" readonly required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Credit Note
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="credit_note" readonly >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Payable Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" id="payable_amount" name="payable_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Payment Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="payment_type" readonly value="Credit">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	Due Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="due_amount" id="due_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20">Reset</a>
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
                                                <input type="text" name="flight" id="flight"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Transport
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" name="transport" id="transport"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Fuel
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" name="fule" id="fule"  class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="control-label col-md-4">Others
                                            </label>
                                            <div class="col-md-8">
                                                <input type="text" name="others" id="others"  class="form-control" />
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
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">From Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="from_date" id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">To Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">GRN NO</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="grn_no">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Vendor</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class" name="tax_id" required>
                                        <option value="">~~Select One~~</option>
                                        @foreach($page_data['vendors'] as $vendor)
                                        <option value="{{$vendor->code}}" @if(@$row->vendor_code==$vendor->code) selected @endif>{{$vendor->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:right;">Search</a>
                                </div>
                            </div>
                        </div>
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
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
