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
        <div class="row <?php
            use App\Http\Controllers\HospitalController;
            if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">OPID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid" value="{{$post_data['opid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bill Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="bill_no" value="{{$post_data['bill_no']}}">
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <!-- close charge here -->
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> OPID	</th>
                                        <th nowrap> Patient</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Company</th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Total Charge</th>
                                        <th nowrap> Paid Amount</th>
                                        <th nowrap> Discount Amt</th>
                                        <th nowrap> Refund Amt</th>
                                        <th nowrap> Action</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php if($consult){?>
                                    <tr>
                                        <td Colspan="11"><strong>OPD Consultation</strong><td>
                                    </tr>
                                    <!-- start table row for opd consultation -->
                                    <tr>
                                        <td nowrap>1</td>
                                        <td nowrap>{{$consult->member_code}}</td>
                                        <td nowrap>{{$consult->op_id}}</td>
                                        <td nowrap>{{$consult->first_name.' '.$consult->middle_name.' '.$consult->last_name}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                        <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$consult->bill_no}}</td>
                                        <td nowrap><strong style="float:right">{{$consult->consultation_fee}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$consult->paid_amount}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$consult->discount_amount}}.00</strong></td>
                                        <td nowrap><strong style="float:right">0.00</td>
                                    </tr>
                                    <!-- end table row for opd consultation -->
                                    <?php } if(count($services)>0){ ?>
                                    <tr>
                                        <td Colspan="11"><strong>OPD Services</strong><td>
                                    </tr>
                                    <!-- start table row for opd consultation -->
                                    <?php 
                                        foreach($services as $service){
                                            $service_cancellation = DB::table('admin_bill_cancellations')->where(['opd_ipd_bill_id'=>$service->id,'bill_no'=>$service->timestamp,'bill_for'=>'opd_service'])->where('status','!=',2)->first();
                                            if($service_cancellation==false){
                                            $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no')->where(['receipt_no'=>$service->receipt_no,'uhid'=>$consult->member_code,'opid'=>$consult->op_id])->get();
                                            $totalCartServiceCharge=0; $total_service_discount = 0;
                                            foreach($serviceCarts as $serviceCart)
                                            {
                                                $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                                                $total_service_discount +=  $serviceCart->net_discount_amount;
                                            }
                                            $refundAmount = $service->refund_amount;
                                            $paidAmount = $service->paid_amt - $total_service_discount - $refundAmount;

                                        ?>
                                    <tr>
                                        <td nowrap>1</td>
                                        <td nowrap>{{$service->uhid}}</td>
                                        <td nowrap>{{$service->opid}}</td>
                                        <td nowrap>{{$consult->first_name.' '.$consult->middle_name.' '.$consult->last_name}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                        <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$service->timestamp}}</td>
                                        <td nowrap><strong style="float:right">{{$totalCartServiceCharge}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($paidAmount)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($total_service_discount)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($refundAmount)}}.00</td>
                                        <td>
                                            <form method="post" action="{{url('/opd/transaction/store-opd-bill-cancellation')}}">
                                                @csrf()
                                                <input type="hidden" name="id" value="{{$service->id}}">
                                                <input type="hidden" name="timestamp" value="{{$service->timestamp}}">
                                                <input type="hidden" name="bill_type" value="OPD">
                                                <input type="hidden" name="bill_for" value="opd_service">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <!-- end table row for opd consultation -->
                                    <?php } } } if(count($packages)>0){ ?>
                                    <tr>
                                        <td Colspan="11"><strong>OPD Packages</strong><td>
                                    </tr>
                                    <!-- start table row for opd package -->
                                    <?php 
                                        foreach($packages as $package){
                                            $package_cancellation = DB::table('admin_bill_cancellations')->where(['opd_ipd_bill_id'=>$package->id,'bill_no'=>$package->bill_no,'bill_for'=>'opd_package'])->where('status','!=',2)->first();
                                            if($package_cancellation==false){
                                    ?>
                                    <tr>
                                        <td nowrap>1</td>
                                        <td nowrap>{{$package->uhid}}</td>
                                        <td nowrap>{{$package->opid}}</td>
                                        <td nowrap>{{$consult->first_name.' '.$consult->middle_name.' '.$consult->last_name}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                        <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$package->bill_no}}</td>
                                        <td nowrap><strong style="float:right">{{$package->total_amt}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($package->paid_amount)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($package->discount_amount)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($package->refund_amount)}}.00</td>
                                        <td>
                                            <form method="post" action="{{url('/opd/transaction/store-opd-bill-cancellation')}}">
                                                @csrf()
                                                <input type="hidden" name="id" value="{{$package->id}}">
                                                <input type="hidden" name="bill_no" value="{{$package->bill_no}}">
                                                <input type="hidden" name="bill_type" value="OPD">
                                                
                                                <input type="hidden" name="bill_for" value="opd_package">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <!-- end table row for opd consultation -->
                                    <?php } } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()