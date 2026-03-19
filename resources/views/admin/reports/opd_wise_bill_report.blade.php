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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        <label for="Module_type" class="col-lg-2 col-md-2 control-label">Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="Module_type"  id="Module_type">
                                                <option value="">~~ All ~~</option>
                                                <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                                <option value="uhid" <?php if($postData['receipt_type']=='uhid'){ echo 'selected';}?> >UHID</option>
                                            </select>
                                        </div>
                                        <label for="UHID" class="col-lg-2 col-md-2 control-label">UHID 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="uhid"  id="uhid">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                                <option value="">~~ Select Type ~~</option>
                                                <?php 
                                                    $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                                    foreach($referral_types as $referral_type){
                                                ?>
                                                <option value="{{$referral_type->id}}"  >{{$referral_type->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                                <option value="">~~ Select Referred By ~~</option>
                                            </select>
                                        </div>
                                        @include('search_filters.company')
                                        @if($type=='marketing')
                                        <input type="hidden" name="outstanding" value="1">
                                        @else
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Out Standing </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="checkbox" name="outstanding" value="1" <?php if($post_data['outstanding']==1){ echo "checked";}?>>
                                        </div>
                                        @endif
                                        <label class="col-lg-5 col-md-5 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            <?php if($post_data){?>
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        foreach($post_data as $key => $data){
                                            if($key!='_token' && $data!=''){
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$data}}" readonly>
                                    </div> 
                                        <?php } } ?>
                                </div>
                            </div>
                            <?php }?>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>TYPE	 </th>
                                        <th nowrap>DOA </th>
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>ID </th>
                                        <th nowrap>Source </th>
                                        <th nowrap>Patient </th>
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>Company </th>
                                        <th nowrap>Referral Doctor	 </th>
                                        <th nowrap>Referred Type </th>
                                        <th nowrap>Bill No </th>
                                        <th nowrap>BillAmt	 </th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Received	</th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                        <th nowrap>User </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            // $consults = [];
                                            foreach(@$consults as $consult)
                                            {
                                                $consultOutstandAmt = $consult->payable_amt - $consult->discount_amount - $consult->paid_amount;
                                                if($post_data['outstanding']==1)
                                                 {
                                                     $consult_outstanding_condition = (round($consultOutstandAmt) != 0);
                                                 }
                                                 else
                                                 {
                                                     $consult_outstanding_condition = true;
                                                 }
                                                 if($consult_outstanding_condition==true ){
                                                    $totalConsultBillAmt += $consult->payable_amt;
                                                    $totalConsultRecAmt += $consult->paid_amount;
                                                    $totalConsultRefAmt += 0;
                                                    $totalConsultdistAmt += $consult->discount_amount;
                                                    $totalConsultOutStandAmt += $consultOutstandAmt;
                                                    
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>OPD</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->op_id}}</td>
                                      <td nowrap>OPD Consultation</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
                                      <td nowrap></td>
                                      <td nowrap>{{get_referral_types($consult->referred_type_id)->name}}</td>
                                      <td nowrap>{{$consult->bill_no}}</td>
                                      <td nowrap><strong style="float:right">{{number_format($consult->payable_amt)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($consult->discount_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($consult->paid_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">0.00</strong></td>
                                      
                                      <td nowrap><strong style="float:right">{{number_format($consultOutstandAmt)}}.00</strong></td>
                                      <td nowrap>{{$consult->created_by_name}}</td>
                                    </tr>
                                    <?php } }
                                            $totalServiceBillAmt = 0; $totalServiceRecAmt = 0; $totalServiceRefAmt = 0; $totalServicedistAmt=0;
                                            $totalServiceOutStandAmt=0;  $refundAmount = 0; $paidAmount=0;$balance_amount=0;$serviceOutstandAmt=0;
                                            // $services = [];
                                            foreach(@$services as $service)
                                            {
                                                // if($service->opid=='OPID/030423/0331')
                                                // {
                                                    
                                                
                                                $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no')->where(['receipt_no'=>$service->receipt_no,'uhid'=>$service->uhid,'opid'=>$service->opid])->get();
                                                $totalCartServiceCharge=0; $total_service_discount = 0;
                                                foreach($serviceCarts as $serviceCart)
                                                {
                                                    $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                                                    $total_service_discount +=  $serviceCart->net_discount_amount;
                                                }
                                                // $totalCartServiceCharge = $service->total_amt;
                                                
                                                $refundAmount = $service->refund_amount;
                                                $paidAmount = $service->paid_amt -$total_service_discount - $refundAmount;
                                                $serviceOutstandAmt = $totalCartServiceCharge - $total_service_discount - $paidAmount - $refundAmount;
                                                $totalServiceBillAmt += $totalCartServiceCharge;
                                                $totalServiceRecAmt += $paidAmount;
                                                $totalServiceRefAmt += $refundAmount;
                                                $totalServicedistAmt += $total_service_discount;
                                                $totalServiceOutStandAmt += $serviceOutstandAmt;
                                                $outStandingFlag = 0;
                                                 if($post_data['outstanding']==1)
                                                 {
                                                     $outstanding_condition = (round($serviceOutstandAmt) != 0);
                                                 }
                                                 else
                                                 {
                                                     $outstanding_condition = true;
                                                 }
                                                 
                                                 if($outstanding_condition){
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>OPD</td>
                                      <td nowrap>{{$service->created_at}}</td>
                                      <td nowrap>{{$service->uhid}}</td>
                                      <td nowrap>{{$service->opid}}</td>
                                      <td nowrap>OPD Service</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($service->uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($service->uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($service->uhid)->last_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($service->doctor_code)->first_name.' '.get_patlent_selected_rows_by_member_code($service->doctor_code)->middle_name.' '.get_patlent_selected_rows_by_member_code($service->doctor_code)->last_name}}</td>
                                      <td nowrap></td>
                                      <td nowrap>{{get_company_by_id($service->company_id)->credit_compay}}</td>
                                      <td nowrap></td>
                                      <td nowrap></td>
                                      <td nowrap>{{$service->timestamp}}</td>
                                      <td nowrap><strong style="float:right">{{number_format($totalCartServiceCharge)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($total_service_discount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($paidAmount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($refundAmount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($serviceOutstandAmt)}}.00</strong></td>
                                      <td nowrap>{{$service->created_by_name}}</td>
                                    </tr>
                                    <?php } } 
                                        foreach($packages as $package){
                                            $package_outstanding_amount = $package->total_amt - $package->discount_amount - $package->paid_amount - $package->refund_amount;
                                            $outStandingFlag = 0;
                                             if($post_data['outstanding']==1)
                                             {
                                                 $package_outstanding_condition = (round($package_outstanding_amount) > 0);
                                             }
                                             else
                                             {
                                                 $package_outstanding_condition = true;
                                             }
                                             if($package_outstanding_condition){

                                            $total_package_amount += $package->total_amt;
                                            $total_package_discount_amount += $package->discount_amount;
                                            $total_package_paid_amount += $package->paid_amount;
                                            $total_package_refund_amount += $package->refund_amount;
                                            $total_package_outstanding_amount += $package_outstanding_amount;
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>OPD</td>
                                      <td nowrap>{{$package->created_at}}</td>
                                      <td nowrap>{{$package->uhid}}</td>
                                      <td nowrap>{{$package->opid}}</td>
                                      <td nowrap>OPD Package</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($package->uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($package->uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($package->uhid)->last_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($package->doctor_code)->first_name.' '.get_patlent_selected_rows_by_member_code($package->doctor_code)->middle_name.' '.get_patlent_selected_rows_by_member_code($package->doctor_code)->last_name}}</td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($package->department_id)->name}}</td>
                                      <td nowrap>{{get_company_by_id($package->company_id)->credit_compay}}</td>
                                      
                                      <td nowrap></td>
                                      <td nowrap></td>
                                      <td nowrap>{{$package->bill_no}}</td>
                                      <td nowrap><strong style="float:right">{{number_format($package->total_amt)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($package->discount_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($package->paid_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($package->refund_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($package_outstanding_amount)}}.00</strong></td>
                                      <td nowrap>{{$package->created_by_name}}</td>
                                    </tr>
                                    <?php } }
                                            ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="12"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($totalConsultBillAmt + $totalServiceBillAmt + $total_package_amount)}}.00</span></td>
                                        <td><span style="float:right;">{{number_format($totalConsultdistAmt + $totalServicedistAmt + $total_package_discount_amount)}}.00</span></td>
                                        <td><span style="float:right;">{{number_format($totalConsultRecAmt + $totalServiceRecAmt + $total_package_paid_amount)}}.00</span></td>
                                        <td><span style="float:right;">{{number_format($totalConsultRefAmt + $totalServiceRefAmt + $total_package_refund_amount)}}.00</span></td>
                                        <td><span style="float:right;">{{number_format($totalConsultOutStandAmt + $totalServiceOutStandAmt + $total_package_outstanding_amount)}}.00</span></td>
                                    </tr>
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
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
