{{-- @extends('layouts/app')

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
                            <form method="post" action="#" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.hospital_sub_departments')
                                        @include('search_filters.company')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        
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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Mobile </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> DOA </th>
                                        <th nowrap> Bed / Ward </th>
                                        <th nowrap> Company	</th>
                                        <th nowrap>Hospi Amt	 </th>
                                        <th nowrap>Phar Amt	 </th>
                                        <th nowrap>Pack Amt	 </th>
                                        <th nowrap>Bill Amt	 </th>
                                        <th nowrap>Paid	</th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($consults)>0)
                                        {
                                            foreach($consults as $consult)
                                            {
                                                $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount","discount_type","discount_type_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$consult->ip_id,'uh_id'=>$consult->member_code])->get()->toArray();

                                                $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$consult->ip_id,'uh_id'=>$consult->member_code])->get();
                                                
                                                
                                                $ipdTransaction_credit = DB::table('ipd_transactions')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
                                                
                                                $ipdTransaction_debit = DB::table('ipd_transactions')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
                                                
                                                
                                                $ipd_trxns= DB::table('ipd_transactions')->where(['ipid'=>$consult->ip_id,'uhid'=>$consult->member_code,'status'=>1])->get();
                                                
                                                $total_refund_amt = 0;
                                                foreach($ipd_trxns as $ipd_trxns)
                                                {
                                                    $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
                                                    $total_refund_amt += $refund_amt;
                                                }
                                                // ipd pharmacy transaction
                                                $totalPhAmt = 0; $totalPharamcyDiscount = 0;
                                                
                                                foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
                                                {
                                                    $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                                                    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                                                    {
                                                        $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                                                        $totalPharamcyDiscount += $ipdPhdiscountAmt;
                                                    }
                                                }
                                                // ipd service cart
                                                $serviceCarts = DB::table('ipd_service_carts')->select('uhid','ipid','status','service_charge','ipd_service_charge','discount_amount','discount_percent')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id])->where('status','!=',6)->get();
                                                $serviceCartTotalAmt = 0; $serviceCartTotalDistAmt = 0;
                                                $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
                                                foreach($serviceCarts as $service_cart)
                                                {
                                                    $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                                                    $totalSchemeDiscount += $schemeDiscountAmt;
                                                    $total_charge += $service_cart->service_charge;
                                                    $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                                                    $total_service_discount += $service_discount_amt;
                                                    if($j==1)
                                                    {
                                                        $total_ipd_service_charge = 0;
                                                    }
                                                    $total_ipd_service_charge  += $service_cart->service_charge;
                                                }
                                                
                                                $totalHospitalServiceCharge = $total_charge;
                                                $totalHospitalDiscount = $consult->ipd_discount_amount + $totalSchemeDiscount;
                                                $totalPharmacyCharge = $totalPhAmt;
                                                $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
                                                $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
                                                $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
                                                $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
                                                $totalPaidAmount = $ipdTransaction_credit;
                                                $totalRefundAmount = $ipdTransaction_debit;
                                                $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                                                $totalDueAmount = $totalNetCharge - $patientBalanceAMount;
                                                
                                                $totalHopitalCharge += $totalHospitalServiceCharge;
                                                $totalPharmacyCharges += $totalPharmacyCharge;
                                                $totalPackageAmt += $totalPackageCharge;
                                                $totalConsultBillAmt += $totalNetCharge;
                                                $totalConsultPaidAmt += $ipdTransaction_credit;
                                                $totalConsultRefAmt += $totalRefundAmount;
                                                $totalConsultdistAmt += $totalHospitalDiscount + $totalPharmacyDiscountAmt;
                                                $totalConsultOutStandAmt += $totalDueAmount;
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$consult->member_code}}</td>
                                        <td nowrap>{{$consult->ip_id}}</td>
                                        <td nowrap>{{get_patient_by_patient_code($consult->member_code)->first_name.' '.get_patient_by_patient_code($consult->member_code)->middle_name.' '.get_patient_by_patient_code($consult->member_code)->last_name}}</td>
                                        <td nowrap>{{$consult->mobile}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($consult->doctor_id)->first_name.' '.get_member_by_code($consult->doctor_id)->middle_name.' '.get_member_by_code($consult->doctor_id)->last_name}}</td> 
                                        
                                        
                                        <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                        <td nowrap>{{$consult->created_at}}</td>
                                        <td nowrap>{{get_bed_by_id($consult->bed_id)->bed_number}}/{{get_sub_ward_by_id($consult->sub_ward_id)->name}}</td>
                                        <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
                                        <td nowrap><strong style="float:right">{{round($totalHospitalServiceCharge)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($totalPharmacyCharge)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($totalPackageCharge,2)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($totalNetCharge)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($ipdTransaction_credit)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($totalHospitalDiscount + $totalPharmacyDiscountAmt)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{round($totalRefundAmount)}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{number_format($totalDueAmount)}}.00</strong></td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="9"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{round($totalHopitalCharge)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPharmacyCharges)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPackageAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultBillAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultPaidAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultdistAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultRefAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultOutStandAmt)}}.00</span></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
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
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection() --}}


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
                            <form method="post" action="#" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.hospital_sub_departments')
                                        @include('search_filters.company')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        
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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Mobile </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> DOA </th>
                                        <th nowrap> Bed / Ward </th>
                                        <th nowrap> Company	</th>
                                        <th nowrap>Hospi Amt	 </th>
                                        <th nowrap>Phar Amt	 </th>
                                        <th nowrap>Pack Amt	 </th>
                                        <th nowrap>Bill Amt	 </th>
                                        <th nowrap>Paid	</th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                        <th nowrap>Ph Sale Counter </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($consults)>0)
                                        {   $totalHopitalCharge = $totalPharmacyCharges = $totalPackageAmt = $totalConsultBillAmt = $totalConsultPaidAmt = $totalConsultdistAmt = $totalConsultRefAmt = $phSaleamt = 0;
                                            foreach($consults as $consult)
                                            {
                                                $totalHopitalCharge += $consult['hospital_bill'];
                                                $totalPharmacyCharges += $consult['pharmacy_bill'];
                                                $totalPackageAmt += $consult['package_amount'];
                                                $totalConsultBillAmt += $consult['bill_amount'];
                                                $totalConsultPaidAmt += $consult['paid_amount'];
                                                $totalConsultdistAmt += $consult['discount_amount'];
                                                $totalConsultRefAmt += $consult['refund_amount'];
                                                $totalConsultOutStandAmt += $consult['out_standing'];
                                                $totalPhSaleamt += $consult['ph_sale_counter'];
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$consult['uhid']}}</td>
                                        <td nowrap>{{$consult['ipid']}}</td>
                                        <td nowrap>{{$consult['patient_name']}}</td>
                                        <td nowrap>{{$consult['mobile']}}</td>
                                        <td nowrap>{{$consult['doctor']}}</td>
                                        <td nowrap>{{$consult['department']}}</td>
                                        <td nowrap>{{$consult['doa']}}</td>
                                        <td nowrap>{{$consult['bed_ward']}}</td>
                                        <td nowrap>{{$consult['company']}}</td>
                                        <td nowrap align="right"><strong>{{$consult['hospital_bill']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['pharmacy_bill']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['package_amount']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['bill_amount']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['paid_amount']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['discount_amount']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['refund_amount']}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{$consult['out_standing']}}.00</strong></td>
                                        <td nowrap class="bg-danger" align="right"><strong>{{$consult['ph_sale_counter']}}.00</strong></td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="9"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{round($totalHopitalCharge)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPharmacyCharges)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPackageAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultBillAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultPaidAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultdistAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultRefAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultOutStandAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPhSaleamt)}}.00</span></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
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
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
