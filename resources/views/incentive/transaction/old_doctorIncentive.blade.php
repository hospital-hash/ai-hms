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
                            <form method="get" action="{{url($page_data['search_url'].'/'.$module)}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class=" col-lg-2 col-md-2 control-label">Doctor Type  </label>
                                        <div class=" col-lg-2 col-md-2">
                                            <select name="doctor_type" id="doctor_type" class="form-control doctor_type" required>
                                                <option value="">~~ Select One ~~</option>
                                                <option value="all" <?php if($post_data['doctor_type']=='all'){echo 'selected';}?>>All</option>
                                                <option value="admitted" <?php if($post_data['doctor_type']=='admitted'){echo 'selected';}?>>Admitted</option>
                                                <option value="personal" <?php if($post_data['doctor_type']=='personal'){echo 'selected';}?>>Personal</option>
                                                <option value="interDepartment" <?php if($post_data['doctor_type']=='interDepartment'){echo 'selected';}?>>Inter Department</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                    
                                    @include('search_filters.doctors_with_input')
                                        <!-- <label class=" col-lg-2 col-md-2 control-label">ID </label>
                                        <div class=" col-lg-2 col-md-2">
                                            <input type="text" class="form-control module_id" id="module_id" name="module_id">
                                        </div> -->
                                        <div class="col-lg-4 col-md-4"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @if($post_data==true)
                        <form method="post" action="{{url('incentive/transaction/store-doctor-incentive')}}">
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                                @csrf
                                <div class="form-group row report_header" >
                                    <div class="col-lg-4 col-md-4">
                                    <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                    </div>
                                    <div class="col-lg-8 col-md-8">
                                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                    </div>
                                </div>
                            <?php if($module=='ipd'){?>
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap>Sr No	</th>
                                            <th nowrap>UHID	 </th>
                                            <th nowrap>ID </th>
                                            <th nowrap>Patient </th>
                                            <th nowrap>Company </th>
                                            <th nowrap>Doctor	</th>
                                            <th nowrap>Department	 </th>
                                            <th nowrap>DOA & Time </th>
                                            <th nowrap>Hospi Bill	 </th>
                                            <th nowrap>Hospi Disnt.	 </th>
                                            <th nowrap>Phar Bill	 </th>
                                            <th nowrap>Phar Disnt.	 </th>
                                            <th nowrap>Impl Bill	 </th>
                                            <th nowrap>Impl Disnt.	 </th>
                                            <th nowrap>Total Bill	 </th>
                                            <th nowrap>Paid Amt	 </th>
                                            <th nowrap>TDS Amt	 </th>
                                            <th nowrap>Refund Amt	 </th>
                                            <th nowrap>OutStanding	 </th>
                                            <th nowrap>Net Collection </th>
                                            <th nowrap>Commission Type </th>
                                            <th nowrap>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                                $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                                $totalConsultOutStandAmt=0; 
                                                foreach(@$results['admitted'] as $consult)
                                                {
                                                    $cart_qry = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$consult['opid_ipid']])->first();
                                                    if($cart_qry==false){
                                                    if($post_data['module']=='opd')
                                                    {
                                                        $patientBill = get_opd_bill_details_by_opid_uhid($consult['opid_ipid'],$consult['uhid']);
                                                        $hospitalBill = $patientBill['all_total_charge'];
                                                        $hospitalDiscount = $patientBill['all_total_discount'];
                                                        $pharmacyBill = 0;
                                                        $pharmacyDiscount = 0;
                                                        $implantBill = 0;
                                                        $implantDiscount = 0;
                                                        $totalPatientBill = $patientBill['all_total_charge'];
                                                        $totalPatientPaid = $patientBill['all_total_paid_amt'];
                                                        $totalTds = 0;
                                                        $totalRefund = $patientBill['all_total_refund'];
                                                        $totalOutStanding = $patientBill['all_total_outstanding_amount'];
                                                        $totalNetCollection = 0;
                                                        $opdCommissionAmount = ($totalPatientBill * $consult['opd_incentive_percent'])/100;
                                                        $totalOpdCommissionAmount += $opdCommissionAmount;
                                                    }
                                                    else
                                                    {
                                                        $patientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($consult['opid_ipid'],$consult['uhid']);
                                                        $hospitalBill = $patientBill['totalHospitalServiceCharge'];
                                                        $hospitalDiscount = $patientBill['totalHospitalDiscount'];
                                                        $pharmacyBill = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                        $pharmacyDiscount = $patientBill['totalPharmacyDiscountAmt'];
                                                        $implantBill = $patientBill['total_pharmacy_implant_charge'];
                                                        $implantDiscount = $patientBill['total_pharmacy_implant_discount_amt'];
                                                        $totalPatientBill = $patientBill['totalNetCharge'];
                                                        $totalPatientPaid = $patientBill['totalPaidAmount'];
                                                        $totalTds = 0;
                                                        $totalRefund = $patientBill['totalRefundAmount'];
                                                        $totalOutStanding = $patientBill['totalDueAmount'];
                                                        $totalNetCollection = 0;
                                                    // dd($patientBill);
                                                        ##### variable for patient hospital & pharmacy charge
                                                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                                        ##########  calculate incentive amount  #########
                                                        ##### variable for calculate incentive amount 
                                                        $incentive_status=''; $total_incentive_amount=0;
                                                        $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;
                                                        ##### get incentive results as per company
                                                        $checkSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>1])->first();
                                                        if($checkSettlement)
                                                        {
                                                            if($patientBill['totalDueAmount']==0)
                                                            {
                                                                $settlementStatus = 1;
                                                            }
                                                            else
                                                            {
                                                                $settlementStatus = 0;
                                                            }
                                                        }
                                                        else
                                                        {
                                                            $settlementStatus = 1;
                                                        }


                                                        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id']])->get();
                                                        ####  loop for get incentive status
                                                        $patient_hospital_charge_for_incentive = 0;
                                                        $patient_pharmacy_charge_for_incentive = 0;
                                                        $patient_implant_charge_for_incentive = 0;
                                                        $patient_total_charge_for_incentive = 0;
                                                        foreach($check_incentives as $check_incentive)
                                                        {
                                                            ######### check incentive free or paid  ##########
                                                            ##### if paid then add other charges as per selection
                                                            $incentive_for = $check_incentive->incentive_for;
                                                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                                                            {
                                                                $incentive_status='Paid';
                                                            }
                                                            ##### if free then incentive charge is 1000/-
                                                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                                                            {
                                                                
                                                                $incentive_status='Free';
                                                            }
                                                            ##### get hospital incentive status
                                                            if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                                                            {
                                                                $hospital_incentive="Paid";
                                                                $patient_hospital_charge_for_incentive = $patientBill['totalHospitalChargeAfterDiscount'];
                                                            }
                                                            ##### get hospital incentive status
                                                            if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                                                            {
                                                                $pharmacy_incentive="Paid";
                                                                $patient_pharmacy_charge_for_incentive = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                            }
                                                            ##### get hospital incentive status
                                                            if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                                                            {
                                                                $implant_incentive="Paid";
                                                                $patient_implant_charge_for_incentive = $patientBill['total_pharmacy_implant_charge'];
                                                            }
                                                            if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                                                            {
                                                                $free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                                            }
                                                        }
                                                        
                                                        $patient_total_charge_for_incentive = 0;
                                                        if($incentive_status=="Free")
                                                        {
                                                            echo $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                                        }
                                                        else
                                                        {
                                                            $free_patient_total_charge_for_incentive = 0;
                                                        }
                                                        if($incentive_status=="Paid")
                                                        {
                                                            $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                        
                                                            $doctor_current_fee = $consult['current_salary'];
                                                            $doctor_incentive_percent = $consult['incentive_percent'];

                                                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
                                                        }
                                                        if($settlementStatus==1){
                                                        $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);

                                                        $total_hosptal_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                        $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                        $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                                        $total_hospi_ph_implt += $hospi_ph_implt;
                                                        $total_paid_amount += $patientBill['totalPaidAmount'];
                                                        $total_tds_amount += $patientBill['totalTdsAmount'];
                                                        $total_refund_amount += $patientBill['totalRefundAmount'];
                                                        $total_due_amount += $patientBill['totalDueAmount'];
                                                        $total_patient_total_charge_for_incentive += $patient_total_charge_for_incentive;
                                                        $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                                                        $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                        }
                                                }
                                         ?>
                                        <tr>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$consult['uhid']}} </td>
                                            <td nowrap>{{$consult['opid_ipid']}}</td>
                                            <td nowrap>{{$consult['first_name'].' '.$consult['middle_name'].' '.$consult['last_name']}}</td>
                                            <td nowrap>{{$consult['company_name']}}</td>
                                            <td nowrap>Dr. {{get_member_selected_rows_by_member_code($consult['doctor_id'])->first_name}} {{get_member_selected_rows_by_member_code($consult['doctor_id'])->middle_name}} {{get_member_selected_rows_by_member_code($consult['doctor_id'])->last_name}} </td>
                                            <td nowrap>{{$consult['department_name']}}</td>
                                            <td nowrap>{{substr($consult['created_at'],0,10)}}</td>
                                            <td nowrap><strong style="float:right">{{round($hospitalBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($hospitalDiscount)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($pharmacyBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($pharmacyDiscount)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($implantBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($implantDiscount)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalPatientBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalPatientPaid)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($patientBill['totalTdsAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalRefund)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalOutStanding)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($patient_total_charge_for_incentive)}}.00</strong></td>
                                            <td nowrap>
                                                {{($consult['doctor_id']==$consult['referred_by_id']) ? 'Personal Incentive' : ''}}
                                                {{($consult['referred_by_id']==null) ? 'Admitted' : ''}}
                                                {{($consult['doctor_id']!=$consult['referred_by_id'] && $consult['referred_by_id']!=null) ? 'Inter Department' : ''}}
                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                <?php if($settlementStatus==1){?>
                                                    <input type="checkbox" checked="checked" disabled />
                                                    <?php }else{?>
                                                    <input type="checkbox" disabled />
                                                <?php }?>
                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$consult['opid_ipid']}}" checked />
                                                <?php }?>
                                            </td>
                                            </tr>
                                        
                                        <?php } } ?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <?php 
                                if($post_data['doctor_id']){
                                    if($module=='ipd')
                                    {
                            ?>
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Hospital Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_hosptal_charge_after_discount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Pharmacy Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_pharmacy_charge_after_discount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Implant Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_implant_charge_after_discount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Total Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_patient_bill_amt)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Paid Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_paid_amount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    TDS Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_tds_amount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Refund Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_refund_amount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    OutStanding
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_due_amount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Net Collection Amt
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_patient_total_charge_for_incentive)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Net Incentive Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        <?php 
                                        
                                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                                            $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                                            $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                                            $doctor->personal_incentive_percent;
                                            $persnoalIncentiveAmount = ($doctor_incentive_amount * $doctor->personal_incentive_percent)/100;
                                        ?>
                                        {{number_format($doctor_incentive_amount)}}.00
                                    </strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Personal Incentive Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($persnoalIncentiveAmount)}}.00
                                    </strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Net Janhit Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_free_patient_total_charge_for_incentive)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Total Incentive Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($doctor_incentive_amount + $total_free_patient_total_charge_for_incentive + $persnoalIncentiveAmount)}}.00</strong>
                                </div>
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Manual Janhit
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        <input type="text" name="other_incentive_amt" class="form-control allow_number_only" value="0">
                                    </strong>
                                </div>
                            </div>
                            <?php }elseif($post_data['module']=='opd'){?>
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Doctor Commission
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($totalOpdCommissionAmount)}}.00</strong>
                                </div>
                            </div>
                            <?php } ?>
                            <?php } if($module=='opd'){?>
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap>Sr No	</th>
                                            <th nowrap>UHID	 </th>
                                            <th nowrap>ID </th>
                                            <th nowrap>Patient </th>
                                            <th nowrap>Company </th>
                                            <th nowrap>Bill Amt </th>
                                            <th nowrap>Discount Amt </th>
                                            <th nowrap>Net Charge </th>
                                            <th nowrap>Paid Amount </th>
                                            <th nowrap>OutStanding </th>
                                            <th nowrap>Commission Amount </th>
                                            <th nowrap>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                                $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                                $totalConsultOutStandAmt=0; 
                                                foreach(@$consults as $consult)
                                                {
                                                    $cart_qry = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$consult->opid_ipid])->first();
                                                    if($cart_qry==true){
                                                    $patientBill = get_opd_bill_details_by_opid_uhid($consult->opid_ipid,$consult->uhid);
                                                    $hospitalBill = $patientBill['all_total_charge'];
                                                    $hospitalDiscount = $patientBill['all_total_discount'];
                                                    $pharmacyBill = 0;
                                                    $pharmacyDiscount = 0;
                                                    $implantBill = 0;
                                                    $implantDiscount = 0;
                                                    $totalPatientBill = $patientBill['all_total_charge'];
                                                    $totalPatientPaid = $patientBill['all_total_paid_amt'];
                                                    $totalTds = 0;
                                                    $totalRefund = $patientBill['all_total_refund'];
                                                    $totalOutStanding = $patientBill['all_total_outstanding_amount'];
                                                    $totalNetCollection = 0;
                                                    $opdCommissionAmount = ($totalPatientBill * $consult->opd_incentive_percent)/100;
                                                    $totalOpdCommissionAmount += $opdCommissionAmount;
                                                    
                                                    
                                         ?>
                                        <tr>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$consult->uhid}} </td>
                                            <td nowrap>{{$consult->opid_ipid}}</td>
                                            <td nowrap>{{$consult->first_name.' '.$consult->middle_name.' '.$consult->last_name}}</td>
                                            <td nowrap>{{$consult->company_name}}</td>
                                            <td nowrap><strong style="float:right">{{round($hospitalBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($hospitalDiscount)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalPatientBill)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalPatientPaid)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($totalOutStanding)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($opdCommissionAmount)}}.00</strong></td>
                                            <!-- <td nowrap>Dr. {{get_member_selected_rows_by_member_code($consult->doctor_id)->first_name}} {{get_member_selected_rows_by_member_code($consult->doctor_id)->middle_name}} {{get_member_selected_rows_by_member_code($consult->doctor_id)->last_name}} </td> -->
                                            
                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="checkbox" name="opid_ipid[]" value="{{$consult->opid_ipid}}" checked />
                                                <?php }?>
                                            </td>
                                        </tr>
                                        <?php } } ?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <?php if($post_data['doctor_id']){?>
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    Doctor Commission
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($totalOpdCommissionAmount)}}.00</strong>
                                </div>
                            </div>
                        <?php } } }?>
                            <br><br>
                            <div class="form-group row">
                                <input type="hidden" name="incentiveModule" value="{{$module}}">
                                <label class="col-lg-10 col-md-10 control-label">	  </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="button" class="btn btn-info m-r-20" name="submit" value="accept">Accept</button>
                                    <button type="button" class="btn btn-info m-r-20" name="submit" value="reject">Reject</button>
                                </div>
                            </div>
                        </form>
                        @endif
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
