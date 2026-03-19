@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <form method="post" action="{{url('admin/transaction/approval/pharmacy-discount-status')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-4 col-md-4 control-label">Pharmacy Discount Status </label>
                                        <div class="col-lg-6 col-md-6">
                                            <select class="form-control"  id="discount_status" name="discount_status">
                                                <option value='pending' <?php if($pharmacy_discount_status->permission=='pending'){echo 'selected';}?> >Approval</option>
                                                <option value='direct' <?php if($pharmacy_discount_status->permission=='direct'){echo 'selected';}?> >Direct</option>
                                                <option value='reject' <?php if($pharmacy_discount_status->permission=='reject'){echo 'selected';}?> >Reject</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Change</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-1 col-md-1 control-label">ID  
                                </label>
                                <div class="col-lg-3 col-md-3">
                                    <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                        <option></option>
                                        <?php foreach($results as $result){?>
                                        <option value="{{url('admin/transaction/approval/pharmacy-discount-detail/'.$result->id)}}" <?php if(@$id==$result->id){echo 'selected';}?> >{{$result->member_code}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Requested By  </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$sale->created_by_name)}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-1 col-md-1 control-label">UHID  </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" name="uhid"  id="uhid" placeholder="UHID" readonly value="{{@$sale->member_code}}">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">D.O.A </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" name="doa"  id="doa" placeholder="D.O.A " value="{{@$sale->bill_date}}" readonly>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Guardian </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="Guardian Name" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">Patient Name </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" name="patient_name" readonly placeholder="Patient Name" value="{{@$sale->patient_name}}">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">	Age/Sex </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" placeholder="Age/Sex" readonly>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">	Ward/Bed </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" placeholder="Ward/Bed"readonly>
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">Department </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" placeholder="Department"readonly>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Doctor</label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" placeholder="Doctor" readonly value="Dr. <?php if(@$sale->doctor_code=='SELF'){ echo @$sale->doctor_code;}else{ echo get_member_by_code(@$sale->doctor_code)->first_name;}?>">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Company </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" value="{{get_company_by_id(@$sale->company_id)->credit_compay}}">
                                </div>
                            </div>
                            <?php if(@$id){?>
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="text" class="form-control" name="remarks" required >
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Status </label>
                                <div class="col-lg-3 col-md-3">
                                    <input type="radio" name="approve_status" required value="approved" > Approved &nbsp;&nbsp;
                                    <input type="radio" name="approve_status" required value="reject" > Reject &nbsp;&nbsp;

                                </div>
                                <label class="col-lg-1 col-md-1 control-label"> </label>
                                <div class="col-lg-3 col-md-3">
                                    <button type="submit" class="btn btn-info m-r-20">Update</button>
                                    <!-- <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Reject</a>&nbsp; -->
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <?php if(@$id){?>
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No	 </th>
                                        <th> Item Name </th>
                                        <th> Batch </th>
                                        <th> Exp Date </th>
                                        <th>Qty </th>
                                        <th> Rate </th>
                                        <th> Total </th>
                                        <th> Discount </th>
                                        <th> TAX Amt. </th>
                                        <th> SGST%</th>
                                        <th> SGT Amt. </th>
                                        <th> CGST% </th>
                                        <th> CGST Amt. </th>
                                        <th> Amount₹ </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1;
                                        $ptr = 0;
                                        $total = 0;
                                        $discount = 0;
                                        $tax_amt = 0;
                                        $cgst_amt = 0;
                                        $grn_carts = DB::table('ph_sales_carts')->where('receipt_no',@$sale->receipt_no)->get();
                                        foreach($grn_carts as $grn_cart){
                                        $base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
                                        $ptr += $grn_cart->item_ptr;
                                        $total += $grn_cart->item_amount;
                                        $discount += $grn_cart->discount_amount;
                                        $tax_amt += $grn_cart->item_amount;
                                        $cgst_amt += $base_price * $grn_cart->item_cgst /100;
                                        $company_id = @get_ph_item_master($grn_cart->item_id)->company_id;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                                    
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@get_ph_item_master($grn_cart->item_id)->name}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->batch_no}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->exp_date}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><?php if($grn_cart->pack_quantity){ echo $grn_cart->pack_quantity;}else{ echo $grn_cart->loose_quantity;}?> </td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_mrp}}.00</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->sale_item_amount}}.00</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">0.00</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->sale_tax_amt}}.00</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sgst}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->sale_tax_amt/2}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_cgst}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->sale_tax_amt/2}}</td>
                                        <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->sale_item_amount}}</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            
                        </div>
                        <table class="" id="example4" style="width:40%; float:right;">
                            <tbody>
                                <tr>
                                    <td>Gross Amount</td>
                                    <td><input type="text" class="form-control" value="{{@$sale->base_price}}" readonly></td>
                                </tr>
                                <tr>
                                    <td>Discount Amount</td>
                                    <td><input type="text" class="form-control" value="{{@$sale->discount_amt}}" readonly></td>
                                </tr>
                                <tr>
                                    <td>Tax Amount</td>
                                    <td><input type="text" class="form-control" value="{{@$sale->tax_amount}}" readonly></td>
                                </tr>
                                <tr>
                                    <td>Net Amount</td>
                                    <td><input type="text" class="form-control" value="{{@$sale->collect_amt}}" readonly></td>
                                </tr>
                            </tbody>
                        <table>
                    </div>
                    <?php }?>
                    
                </div>
                
                <!-- session services close -->
            </div>
        </div>
        

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()