@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{url('store/transaction/purchase/store-release-po')}}" autocomplete="off">
                        @csrf
                            <div class="card-body" id="bar-parent5">
                                <div class="row">              
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> PO No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                                <select class="select_class" name="pr_no" onchange="location= this.value;">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['create_po'] as $result)
                                                <option value="{{url('store/transaction/purchase/'.$result->id.'/release-po/'.$result->time_stamps)}}" <?php if($result->id==$row->id){ echo 'selected';}?> >{{$result->pr_no}}</option>
                                                @endforeach()
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Control No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="control_no">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" style="float:right;" class="btn btn-info m-r-20">PO Point</a>
                                        </div>
                                    </div>
                                    <strong>Vendor Details</strong>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="vendor_name" value="{{$row->vendor_name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PO Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="po_date" value="{{$row->created_at}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Code
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly name="vendor_code" value="{{$row->vendor_id}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> PO No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="po_no" value="{{$row->po_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Address
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="vendor_address" value="{{get_store_vendor_master_by_code($result->vendor_id)->address}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> City
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="vendor_city" value="{{get_city_by_id(get_store_vendor_master_by_code($result->vendor_id)->city)->name}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Authorized By
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="authorized_by" value="{{strtoupper($row->approve_two_by_name)}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Email
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="vendor_email" value="{{get_store_vendor_master_by_code($result->vendor_id)->email}}">
                                        </div>
                                    </div>
                                    <strong>Contact Person Detail</strong>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="name" class="form-control" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" name="number" class="form-control" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Email
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="email" name="email" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                                </div>   
                            </div>
                            <?php if($page_data['po_cart']){?>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"  id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                            <th nowrap> Sr. No. </th>
                                            <th nowrap> Item</th>
                                            <th nowrap> Batch No</th>
                                            <th nowrap> Unit</th>
                                            <th nowrap> Company </th>
                                            <th nowrap> Req Qty</th>
                                            <th nowrap> PTR</th>
                                            <th nowrap> MRP</th>
                                            <th nowrap> Discount </th>
                                            <th nowrap> PTR Tax Amt</th>
                                            <th nowrap> Total PTR Amt </th>
                                            <th nowrap> Total MRP Amt </th>
                                            <th nowrap> Currency</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if($page_data['po_cart'])
                                            {
                                                $total_ptr_amt=0; $total_mrp_amt=0;
                                            foreach($page_data['po_cart'] as $cart)
                                            {
                                                $total_ptr_amt += $cart->ptr_net_amt;
                                                $total_mrp_amt += $cart->mrp_net_amt;
                                        ?>
                                        <tr align="center">
                                            <td>{{$i++}}</td>
                                            <td>{{$cart->item_name}}</td>
                                            <td>{{$cart->batch_no}}</td>
                                            <td>{{$cart->unit_name}}</td>
                                            <td>{{$cart->company_name}}</td>
                                            <td>{{$cart->require_qty}}</td>
                                            <td>{{$cart->ptr_price}}</td>
                                            <td>{{$cart->mrp_price}}</td>
                                            <td>{{$cart->ptr_discount_type_amt}}</td>
                                            <td>{{$cart->gst_tax_percent}}</td>
                                            <td>{{$cart->ptr_net_amt}}</td>
                                            <td>{{$cart->mrp_net_amt}}</td>
                                            <td>Rs.</td>
                                            
                                        </tr>
                                        <?php } }?>
                                    </tbody>
                                </table>
                            </div>
                            <?php }?>
                            <div class="card-body" id="bar-parent5">
                                <div class="row">             
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Extra Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="extra_amount" class="form-control">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Net PTR Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="net_amount" readonly class="form-control" value="{{$total_ptr_amt}}">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Net MRP Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="net_amount" readonly class="form-control" value="{{$total_mrp_amt}}">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Paid Amount
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="paid_amount" class="form-control">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" checked><label for="Cash">Cash </label>&nbsp;
                                        <input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque"><label for="Cheque">Cheque</label> &nbsp;
                                        <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"><label for="Online">Online</label> &nbsp;
                                        </div>
                                    </div> 
                                    <div class="form-group row payment_mode_cheque">
                                        <div class="col-md-6">
                                            <label class="col-lg-4 col-md-4 control-label">Bank Name</label>
                                            <div class="col-lg-8 col-md-8">
                                                <select class="form-control bank_id" id="bank_id" name="bank_id"  readonly>
                                                    <option value="">~~ Select Bank ~~</option>
                                                    <?php 
                                                        $banks = DB::table('bank_masters')->where('status',1)->get();
                                                        foreach($banks as $bank){
                                                    ?>
                                                    <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                            <label class="col-lg-4 col-md-4 control-label">Cheque Date </label>
                                            <div class="col-lg-8 col-md-8">
                                                <input type="date" class="form-control" name="cheque_date" id="cheque_date">
                                            </div>
                                            <label class="col-lg-4 col-md-4 control-label">Check Number  </label>
                                            <div class="col-lg-8 col-md-8">
                                                <input type="text" class="form-control" name="check_number" id="check_number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row payment_mode_online">
                                        <div class="col-md-6">
                                            <label class="col-lg-4 col-md-4 control-label">Payment Type</label>
                                            <div class="col-lg-8 col-md-8">
                                                <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
                                                    <option value="">~~ Select Type ~~</option>
                                                    <?php 
                                                        $payment_types = DB::table('payment_types')->where('status',1)->get();
                                                        foreach($payment_types as $payment_type){
                                                    ?>
                                                    <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                            <label class="col-lg-4 col-md-4 control-label">Card_number </label>
                                            <div class="col-lg-8 col-md-8">
                                                <input type="text" class="form-control" name="online_card_number" id="online_card_number">
                                            </div>
                                            <label class="col-lg-4 col-md-4 control-label">Bank Name</label>
                                            <div class="col-lg-8 col-md-8">
                                                <select class="form-control online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
                                                    <option value="">~~ Select Bank ~~</option>
                                                    <?php 
                                                        $banks = DB::table('bank_masters')->where('status',1)->get();
                                                        foreach($banks as $bank){
                                                    ?>
                                                    <option value="{{$bank->id}}" <?php if(@$row->online_bank_id==$bank->name){echo 'selected';}?> >{{$bank->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                            <label class="col-lg-4 col-md-4 control-label">Reference No  </label>
                                            <div class="col-lg-8 col-md-8">
                                                <input type="text" class="form-control" name="online_reference_no" id="online_reference_no">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Delivery Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="delivery_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Ref Quotation
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="ref_quotation" class="form-control">
                                        </div>
                                    </div> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Delivery Period
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="Delivery Period" class="form-control">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="delivery_session" class="form-control">
                                                <option value="">~~ Select One ~~</option>
                                                <option value="Day">Day</option>
                                                <option value="Week">Week</option>
                                                <option value="Month">Month</option>
                                                <option value="Year">Year</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-5 col-md-5"></div>
                                        <div class="col-lg-1 col-md-1">
                                            <input type="submit" name="status" value="Approve" class="btn btn-info m-r-20"/>
                                        </div>
                                    </div> 
                                </div>   
                            </div>
                        </form>
                    </div>
                </div>
                <h4>Last PO Transaction</h4>
                <div class="table-scrollable">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                <th nowrap> Sr. No. </th>
                                <th nowrap> PO No</th>
                                <th nowrap> Vendor</th>
                                <th nowrap> PO Date </th>
                                <th nowrap> Contact Nove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                if($page_data['carts'])
                            {
                                foreach($page_data['carts'] as $cart)
                                {
                            ?>
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$cart->item_name}}</td>
                                <td>{{get_store_store_unit_master_by_id(get_store_item_master_by_id($cart->item_id)->store_unit_id)->name}}</td>
                                <td>{{$cart->request_qty}}</td>
                                <td>{{$cart->request_reason}}</td>
                            </tr>
                            <?php } }else{?>
                            <tr>
                                <td align="center" colspan="5">No Data Available!!!</td>
                            </tr>
                            <?php }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
