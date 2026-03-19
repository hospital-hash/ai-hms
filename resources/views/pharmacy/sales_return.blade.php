@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Report';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> Report</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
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
                        <form method="post" action="{{url($page_data['store_url'])}}" id="save_sale_return" autocomplete="off" class="submit_form">
                                @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Bill Type </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="payment_mode"  value="{{$page_data['ph_sale']->payment_mode}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Receipt No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" value="{{substr($page_data['ph_sale']->receipt_no,0,9).$result->id}}" readonly>
                                        <input type="hidden" class="form-control" name="receipt_no" value="{{$page_data['ph_sale']->receipt_no}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Bill Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="bill_date" value="<?php echo date('d-m-Y'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Member Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="member_type" value="{{$page_data['ph_sale']->member_type}}" >
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	ID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="member_code" value="{{$page_data['ph_sale']->member_code}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Patient Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_name" value="{{$page_data['ph_sale']->patient_name}}" readonly>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Address
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly name="address" value="{{$page_data['ph_sale']->address}}" readonly>
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">	Doctor
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_name" value="<?php if($page_data['ph_sale']->doctor_code=='SELF'){ echo 'SELF';}else{echo 'Dr. '.get_member_by_code($page_data['ph_sale']->doctor_code)->first_name;}?>" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Company
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_name" value="{{@get_company_by_id($page_data['ph_sale']->company_id)->credit_compay}}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if(@$results)
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap>ItemName	</th>
                                            <th nowrap>ItemType</th>
                                            <th nowrap> Pack </th>
                                            <th nowrap> Unit </th>
                                            <th nowrap> Batch No	 </th>
                                            <th nowrap> Exp Date	 </th>
                                            <th nowrap> MRP	 </th>
                                            <th nowrap> Loose Qty </th>
                                            <th nowrap> Rtn Loose Qty </th>
                                            <th nowrap> Dis % </th>
                                            <th nowrap> DisVal </th>
                                            <th nowrap> CGST </th>
                                            <th nowrap> SGST </th>
                                            <th nowrap> Tax Amt </th>
                                            <th nowrap> Amt </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($results)>0) 
                                        <?php $i=0;?>
                                        @foreach($results as $result)
                                        
                                        <tr>
                                            <td nowrap><?php echo 1+$i++;?></td>
                                            <td nowrap>{{$result->item_name}}</td>
                                            <td nowrap>{{@$result->item_type_name}}</td>
                                            <td nowrap>1</td>
                                            <td nowrap>
                                                <input type="hidden" class="sale_return_item_unit_{{$i}}" value="{{@$result->item_unit}}">
                                                {{@$result->item_unit}}</td>
                                            <td nowrap>{{@$result->batch_no}}</td>
                                            <td nowrap>{{$result->exp_date}}</td>
                                            <td nowrap>
                                                <input type="hidden" class="sale_return_item_mrp_{{$i}}" value="{{@$result->item_mrp}}">
                                                {{@$result->item_mrp}}</td>
                                            <td nowrap>
                                                <input type="hidden" class="sale_return_loose_qty_{{$i}}" value="{{@$result->loose_quantity - $result->return_loose_qty}}">
                                                {{@$result->loose_quantity - $result->return_loose_qty}}</td>
                                            <td nowrap>
                                                <input type="hidden" name="sale_cart_id[]" value="{{$result->id}}">
                                                <input type="hidden" name="sale_cart_receipt_no[]" value="{{$result->receipt_no}}">
                                                <input type="text" name="return_loose_qty[]" 
                                                class="return_loose_qty" id="<?php echo $i;?>" value="0" <?php if(($result->loose_quantity - $result->return_loose_qty) >0){ }else{ echo 'readonly="readonly"';}?>  style="width: 30px;">
                                            </td>
                                            <td>
                                                <input type="hidden" class="sale_return_discount_type_{{$i}}" value="{{@$result->discount_type}}">
                                                <input type="hidden" class="sale_return_dis_type_amt_{{$i}}" value="{{@$result->discount_type_amt}}">
                                                <?php if($result->discount_type_amt==0){ }else{?>
                                                {{@$result->discount_type_amt}} 
                                                <?php if($result->discount_type=='percent'){echo '%';}else{echo 'INR';}?>
                                                <?php }?>
                                            </td>
                                            <td><span class="sale_return_discount_amt_{{$i}}">{{@$result->discount_amount}}</span></td>
                                            <td>
                                                <input type="hidden" class="sale_return_cgst_{{$i}}" value="{{@$result->item_cgst}}">
                                                {{@$result->item_cgst}}</td>
                                            <td>
                                                <input type="hidden" class="sale_return_sgst_{{$i}}" value="{{@$result->item_sgst}}">
                                                {{@$result->item_sgst}}</td>
                                            <td>
                                                <span class="sale_return_tax_amt_{{$i}}">{{@$result->sale_tax_amt}}</span>
                                                <input type="hidden" class="sale_return_tax_amt_{{$i}} sale_return_total_tax_amount" value="">
                                            </td>
                                            <td>
                                                <span class="sale_return_qty_amount_{{$i}}">0.00</span>
                                                <input type="hidden" class="sale_return_qty_amount_{{$i}} sale_return_total_amount" value="">
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="9" align="center"> No data Available.</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <table class="" id="example4" style="width:30%; float:right;">
                                <tbody>
                                    <tr>
                                        <td>Gross Amount</td>
                                        <td><input type="text" class="form-control" id="sale_return_gross_amt" value="0"  readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Tax Amount</td>
                                        <td><input type="text" class="form-control" id="sale_return_tax_amt" value="0" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Round Off (+/-)</td>
                                        <td><input type="text" class="form-control" id="sale_return_round_of" value="0" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Total Amount</td>
                                        <td><input type="text" class="form-control" id="sale_return_total_amt" value="0" readonly></td>
                                    </tr>
                                    <tr>
                                        <td>Remarks</td>
                                        <td><input type="text" class="form-control" id="remarks" name="remakrs" required></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
