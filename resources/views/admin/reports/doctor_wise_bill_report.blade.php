@extends('layouts/app')

@section('body_container')
<?php 
    error_reporting(0);
    use App\Http\Controllers\HospitalController;
?>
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
                                        @include('search_filters.doctors')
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
                                        <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                                <option value="">~~ Select Referred By ~~</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="ipid" id="ipid" value="{{$post_data['ipid']}}">
                                        </div>
                                        <label class="col-lg-6 col-md-6 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <small style="color:red;"><strong>Only Ipd Discharge Patient is Bill</strong></small>
                        <br><br>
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
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Patient </th>
                                        <th nowrap>Bed / Ward </th>
                                        <th nowrap>Company </th>
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Referral Type	 </th>
                                        <th nowrap>Referral By	 </th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <th nowrap>Hospi Amt	 </th>
                                        <th nowrap>Phar Amt	 </th>
                                        <th nowrap>Pack Amt	 </th>
                                        <th nowrap>Pack Dist	 </th>
                                        <th nowrap>Bill Amt	 </th>
                                        <th nowrap>Net Amt	 </th>
                                        <th nowrap>Paid	</th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Write Off </th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                        <th nowrap>Bill Date </th>
                                        <th nowrap>Bill No </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$consults as $consult)
                                            {
                                                $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount","discount_type","discount_type_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$consult->ip_id,'uh_id'=>$consult->member_code])->get()->toArray();

                                                $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','discount_type_amt','ip_id','uh_id')->where(['ip_id'=>$consult->ip_id,'uh_id'=>$consult->member_code])->get();
                                                
                                                
                                                $ipdTransaction_credit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','credit_amount')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
                                                
                                                $ipdTransaction_debit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
                                                
                                                
                                                $ipd_trxns= DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['ipid'=>$consult->ip_id,'uhid'=>$consult->member_code,'status'=>1])->get();
                                                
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
                                                $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
                                                $addmissionDate = $consult->created_at;
                                                if($addmissionDate > $conditionDate)
                                                {
                                                    // echo "<pre>"; print_r($ipd_bill_details);
                                                    $ipd_bill_details = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($consult->ip_id,$consult->member_code);
                                                    $totalHospitalServiceCharge = $ipd_bill_details['totalHospitalServiceCharge'];
                                                    $totalHospitalDiscount = $ipd_bill_details['totalHospitalDiscount'];
                                                    $totalPharmacyCharge = $ipd_bill_details['totalPharmacyCharge'];
                                                    $totalPackageCharge = $ipd_bill_details['totalPackageCharge'];
                                                    $ipdPackageDiscount = $ipd_bill_details['totalPackageDiscount'];
                                                    $totalPharmacyDiscountAmt = $ipd_bill_details['totalPharmacyDiscountAmt'];
                                                    $totalHospitalChargeAfterDiscount =  $ipd_bill_details['totalHospitalChargeAfterDiscount'];
                                                    $totalPharmacyChargeAfterDiscount = $ipd_bill_details['totalPharmacyChargeAfterDiscount'];
                                                    $totalNetCharge = $ipd_bill_details['totalNetCharge'];
                                                    $totalPaidAmount = $ipd_bill_details['totalPaidAmount'];
                                                    $totalRefundAmount = $ipd_bill_details['totalRefundAmount'];
                                                    $patientBalanceAMount = $ipd_bill_details['patientBalanceAMount'];
                                                    $totalDueAmount = $ipd_bill_details['totalDueAmount'];
                                                    $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge;
                                                }
                                                else
                                                {
                                                    $ipd_bill_details = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($consult->ip_id,$consult->member_code);
                                                    $totalHospitalServiceCharge = $ipd_bill_details['totalHospitalServiceCharge'];
                                                    $totalHospitalDiscount = $ipd_bill_details['totalHospitalDiscount'];
                                                    $totalPharmacyCharge = $ipd_bill_details['totalPharmacyCharge'];
                                                    $totalPackageCharge = $ipd_bill_details['totalPackageCharge'];
                                                    $totalPharmacyDiscountAmt = $ipd_bill_details['totalPharmacyDiscountAmt'];
                                                    $totalHospitalChargeAfterDiscount =  $ipd_bill_details['totalHospitalChargeAfterDiscount'];
                                                    $totalPharmacyChargeAfterDiscount = $ipd_bill_details['totalPharmacyChargeAfterDiscount'];
                                                    $totalNetCharge = $ipd_bill_details['totalNetCharge'];
                                                    $totalPaidAmount = $ipd_bill_details['totalPaidAmount'];
                                                    $totalRefundAmount = $ipd_bill_details['totalRefundAmount'];
                                                    $patientBalanceAMount = $ipd_bill_details['patientBalanceAMount'];
                                                    $totalDueAmount = $ipd_bill_details['totalDueAmount'];
                                                    $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge;
                                                    
                                                    // $totalHospitalServiceCharge = $total_charge;
                                                    // $totalHospitalDiscount = $consult->ipd_discount_amount + $totalSchemeDiscount;
                                                    // $totalPharmacyCharge = $totalPhAmt;
                                                    // $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
                                                    // $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
                                                    // $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
                                                    // $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
                                                    // $totalPaidAmount = $ipdTransaction_credit;
                                                    // $totalRefundAmount = $ipdTransaction_debit;
                                                    // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                                                    // $totalDueAmount = $totalNetCharge - $patientBalanceAMount - $consult->write_of_amount;
                                                    // $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge + $totalPackageCharge;
                                                }
                                                $totalHopitalCharge += $totalHospitalServiceCharge;
                                                $totalPharmacyCharges += $totalPharmacyCharge;
                                                $totalPackageAmt += $totalPackageCharge;
                                                $totalPackageDiscount += $ipdPackageDiscount;
                                                $totalConsultBillAmt += $totalNetCharge;
                                                $totalConsultPaidAmt += $totalPaidAmount;
                                                $totalConsultRefAmt += $totalRefundAmount;
                                                $totalConsultdistAmt += $totalHospitalDiscount + $totalPharmacyDiscountAmt+$ipdPackageDiscount;
                                                $totalConsultOutStandAmt += $totalDueAmount;
                                                $totalHospitalBillAmount += $totalBillAmount;
                                                $totalWriteOfAmount += $consult->write_of_amount;
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{$consult->bed_name}} / {{get_sub_ward_by_id($consult->sub_ward_id)->name}}</td>
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>
                                      <td nowrap>{{get_referral_types($consult->referred_type_id)->name}}</td>
                                      <td nowrap>
                                          <?php $refferalDoctor = get_patlent_selected_rows_by_member_code($consult->referred_by_id);?>
                                          {{get_referral_by_masters($consult->referred_by_id)->name}}
                                          {{$refferalDoctor->first_name.' '.$refferalDoctor->middle_name.' '.$refferalDoctor->last_name}}
                                      </td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{date("Y-m-d H:i:s",$consult->update_timestamp)}}</td>
                                      <td nowrap><strong style="float:right">{{round($totalHospitalServiceCharge)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalPharmacyCharge)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalPackageCharge,2)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipdPackageDiscount,2)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalBillAmount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalNetCharge)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalPaidAmount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalHospitalDiscount + $totalPharmacyDiscountAmt + $ipdPackageDiscount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($consult->write_of_amount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($totalRefundAmount)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($totalDueAmount)}}.00</strong></td>
                                      <td nowrap>{{$consult->updated_at}}</td>
                                      <td nowrap>{{$consult->discharge_bill_no}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="11"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{round($totalHopitalCharge)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPharmacyCharges)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPackageAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalPackageDiscount)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalHospitalBillAmount)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultBillAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultPaidAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultdistAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalWriteOfAmount)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultRefAmt)}}.00</span></td>
                                        <td><span style="float:right;">{{round($totalConsultOutStandAmt)}}.00</span></td>
                                        <td></td>
                                        <td></td>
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
