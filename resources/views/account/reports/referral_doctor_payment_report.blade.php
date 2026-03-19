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
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('account/reports/referral-doctor-payment-report')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        {{-- @include('printModule.reportPrintHeader') --}}
                        &nbsp;
                        @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Receipt No	</th>
                                        <th nowrap>Remarks </th>
                                        <th nowrap>User</th>
                                        <th nowrap>Created At</th>
                                        <th nowrap>Action</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(@$results)
                                        {
                                            foreach(@$results as $result)
                                            {
                                                $carts = DB::table('account_referral_doctor_payment_carts')->where(['bill_no'=>$result->bill_no])->get();
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td>{{$result->receipt_no}}</td>
                                        <td>{{$result->remarks}}</td>
                                        <td>{{$result->created_by_name}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('account/transaction/'.$result->time_stamp.'/referral-doctor-payment-invoice/'.str_replace('/', '_', $result->bill_no))}}" target="_blank" class="btn btn-info m-r-20">Print</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6">
                                            <table class="table table-striped table-hover full-width">
                                                <thead>
                                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                                        <th nowrap>UHID	</th>
                                                        <th nowrap>IPID </th>
                                                        <th nowrap>Type</th>
                                                        <th nowrap>Doctor</th>
                                                        {{-- <th nowrap>Bill Amt</th>
                                                        <th nowrap>Paid Amt </th>
                                                        <th nowrap>Discount Amt </th>
                                                        <th nowrap>Refund Amt  </th> --}}
                                                        <th nowrap>Amount </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($carts as $cart){?>
                                                    <tr>
                                                        <td>{{$cart->uhid}}</td>  
                                                        <td>{{$cart->ipid_opid}}</td>  
                                                        <td>{{get_referral_types($cart->pro_member_id)->name}}</td>  
                                                        <td>{{get_referral_by_masters($cart->referral_master_id)->name}}</td>  
                                                        {{-- <td><strong style="float:right">{{$cart->total_bill_amt}}.00</strong></td>    
                                                        <td><strong style="float:right">{{$cart->total_paid_amt}}.00</strong></td>  
                                                        <td><strong style="float:right">{{$cart->total_discount_amt}}.00</strong></td>  
                                                        <td><strong style="float:right">{{$cart->total_refund_amt}}.00</strong></td>   --}}
                                                        <td><strong style="float:right">{{$cart->total_commission_amt}}.00</strong></td>  
                                                    <tr>
                                                    <?php }?>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <?php }?>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="8" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
@endsection()
