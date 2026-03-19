@extends('layouts/app')

@section('body_container')
<style>
    .hideSpan{
        display:block;
    }
</style>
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
                                        <?php //@include('search_filters.from_date')
                                        //@include('search_filters.to_date') ?>
                                        <label class="col-lg-2 col-md-2 control-label">Month</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" required name="month" id="incentiveMonth">
                                                <option value="">All</option>
                                                <?php
                                                // Array of months
                                                $months = array(
                                                    'January', 'February', 'March', 'April', 'May', 'June', 
                                                    'July', 'August', 'September', 'October', 'November', 'December'
                                                );
                                                
                                                // Loop through the months array
                                                foreach ($months as $index => $month) {
                                                    $monthValue = sprintf('%02d', $index + 1);
                                                    $selected = ($monthValue==$post_data['month']) ? 'selected' : '';
                                                    echo "<option value='".$monthValue."' $selected>$month</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Years</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" required name="year" id="incentiveYear">
                                                <option value="">All</option>
                                                <?php
                                                // Array of months
                                                $years = array(
                                                    '2020', '2021', '2022', '2023', '2024', '2025', 
                                                    '2026','2027','2028','2029'
                                                );
                                                // Loop through the months array
                                                foreach ($years as $index => $year) {
                                                    $selected = ($year==$post_data['year']) ? 'selected' : '';
                                                    echo "<option value='".$year."' $selected>$year</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <?php  //@include('search_filters.doctors_with_input')?>
                                        <label class=" col-lg-2 col-md-2 control-label">Doctor Type  </label>
                                        <div class=" col-lg-2 col-md-2">
                                            <select name="doctor_type" id="doctor_type" class="form-control doctor_type" required>
                                                <option value="">~~ Select One ~~</option>
                                                <option value="all" <?php if($post_data['doctor_type']=='all'){echo 'selected';}?>>All</option>
                                                <option value="admitted" <?php if($post_data['doctor_type']=='admitted'){echo 'selected';}?>>Admitted</option>
                                                <option value="personal" <?php if($post_data['doctor_type']=='personal'){echo 'selected';}?>>Personal</option>
                                                <option value="interDepartment" <?php if($post_data['doctor_type']=='interDepartment'){echo 'selected';}?>>Inter Department</option>
                                                <option value="operative" <?php if($post_data['doctor_type']=='operative'){echo 'selected';}?>>Operative</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Doctors</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class responseMessage" id="responseMessage" name="doctor_id" required>
                                                <?php if($post_data['doctor_id']){?>
                                                    <option value="{{$post_data['doctor_id']}}">{{get_member_by_code($post_data['doctor_id'])->first_name}} {{get_member_by_code($post_data['doctor_id'])->middle_name}} {{get_member_by_code($post_data['doctor_id'])->last_name}}</option>
                                                <?php }else{?>
                                                <option value="">~~ Select One ~~</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Search</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        

                                        <div class="col-lg-12 col-md-6">
                                            <div class="d-flex align-items-center mb-1">
                                                <span class="badge bg-danger me-2" style="background: #ffd6d9 !important">&nbsp;</span>
                                                <span>The patient share amount became negative, so it was set to 0.</span>
                                            </div>

                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-warning text-dark me-2" style="background:#eddbad !important">&nbsp;</span>
                                                <span>This applies to OT patients only.</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="badge table-info text-dark me-2" style="background:#cff4fc !important">&nbsp;</span>
                                                <span>OT commission details have not been submitted by the admitting doctor.</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        <!-- ################################## query for admitted ################################## -->
                        <?php
                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                            $totalConsultOutStandAmt=0; 
                            foreach(@$results['admitted'] as $consult)
                            {
                                $checkAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$consult['opid_ipid'],'doctor_id'=>$post_data['doctor_id']])->first();
                                if($checkAdmitted==false){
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
                                        ##### variable for patient hospital & pharmacy charge
                                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                        ##########  calculate incentive amount  #########
                                        ##### variable for calculate incentive amount 
                                        $incentive_status=''; $total_incentive_amount=0;
                                        $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;
                                        ##### get incentive results as per company
                                        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id']])->get();
                                        ####  loop for get incentive status
                                        $patient_hospital_charge_for_incentive = 0;
                                        $patient_pharmacy_charge_for_incentive = 0;
                                        $patient_implant_charge_for_incentive = 0;
                                        $patient_total_charge_for_incentive_for_patient = 0;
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
                                        
                                        $patient_total_charge_for_incentive_for_patient = 0;
                                        if($incentive_status=="Free")
                                        {
                                            $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                        }
                                        else
                                        {
                                            $free_patient_total_charge_for_incentive = 0;
                                        }
                                        if($incentive_status=="Paid")
                                        {
                                            $patient_total_charge_for_incentive_for_patient = $totalPatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                            // new condition added by sandeep sir 07/05/2025
                                            // $patient_total_charge_for_incentive_for_patient = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                        
                                            $doctor_current_fee = $consult['current_salary'];
                                            $doctor_incentive_percent = $consult['incentive_percent'];

                                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                            $total_paid_amount_for_patient += $patientBill['totalPaidAmount'];
                                            $total_due_amount_for_patient += $patientBill['totalDueAmount'];
                                            $total_tds_amount_for_patient += $patientBill['totalTdsAmount'];
                                        }
                                        
                                        // $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                        // $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                        // $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                        // $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                        // $total_hospi_ph_implt += $hospi_ph_implt;
                                        
                                        // $total_tds_amount += $patientBill['totalTdsAmount'];
                                        // $total_refund_amount += $patientBill['totalRefundAmount'];
                                        // $totalWriteOff += $patientBill['write_of_amount'];
                                        
                                        $total_patient_total_charge_for_incentive_for_patient += $patient_total_charge_for_incentive_for_patient;
                                        // $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                                        // $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                        
                                    }
                                }
                            }
                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                            $doctor_incentive_amount_for_patient = (($total_patient_total_charge_for_incentive_for_patient - $doctor->current_salary)*$doctor->incentive_percent)/100;
                            $doctor_incentive_amount_for_patient = ($doctor_incentive_amount_for_patient>0) ? $doctor_incentive_amount_for_patient : 0;
                                
                        ?>
                        <!-- ################################## query for operative ################################## -->
                        <?php
                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                            $totalConsultOutStandAmt=0; 
                            /*
                            foreach(@$results['operative'] as $operative)
                            {
                                $checkAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$operative['opid_ipid'],'doctor_id'=>$post_data['doctor_id']])->first();
                                if($checkAdmitted==false){
                                    if($post_data['module']=='opd')
                                    {
                                        $patientBill = get_opd_bill_details_by_opid_uhid($operative['opid_ipid'],$operative['uhid']);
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
                                        $opdCommissionAmount = ($totalPatientBill * $operative['opd_incentive_percent'])/100;
                                        $totalOpdCommissionAmount += $opdCommissionAmount;
                                    }
                                    else
                                    {
                                        $operativePatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($operative['opid_ipid'],$operative['uhid']);
                                        $operativehospitalBill = $operativePatientBill['totalHospitalServiceCharge'];
                                        $operativehospitalDiscount = $operativePatientBill['totalHospitalDiscount'];
                                        $operativepharmacyBill = $operativePatientBill['totalPharmacyCharge'] - $operativePatientBill['total_pharmacy_implant_charge'];
                                        $operativepharmacyDiscount = $operativePatientBill['totalPharmacyDiscountAmt'];
                                        $operativeimplantBill = $operativePatientBill['total_pharmacy_implant_charge'];
                                        $operativeimplantDiscount = $operativePatientBill['total_pharmacy_implant_discount_amt'];
                                        $totaloperativePatientBill = $operativePatientBill['totalNetCharge'];
                                        $totalOperativePatientPaid = $operativePatientBill['totalPaidAmount'];
                                        $totalOperativeTds = 0;
                                        $totalOperativeRefund = $operativePatientBill['totalRefundAmount'];
                                        $totalOperativeOutStanding = $operativePatientBill['totalDueAmount'];
                                        $totalOperativeNetCollection = 0;
                                        ##### variable for patient hospital & pharmacy charge
                                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                        ##########  calculate incentive amount  #########
                                        ##### variable for calculate incentive amount 
                                        $incentive_status=''; $total_incentive_amount=0;
                                        $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;
                                        ##### get incentive results as per company
                                        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$operative['company_id']])->get();
                                        ####  loop for get incentive status
                                        $patient_hospital_charge_for_incentive = 0;
                                        $patient_pharmacy_charge_for_incentive = 0;
                                        $patient_implant_charge_for_incentive = 0;
                                        $operative_patient_total_charge_for_incentive_for_patient = 0;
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
                                                $patient_hospital_charge_for_incentive = $operativePatientBill['totalHospitalChargeAfterDiscount'];
                                            }
                                            ##### get hospital incentive status
                                            if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                                            {
                                                $pharmacy_incentive="Paid";
                                                $patient_pharmacy_charge_for_incentive = $operativePatientBill['totalPharmacyCharge'] - $operativePatientBill['total_pharmacy_implant_charge'];
                                            }
                                            ##### get hospital incentive status
                                            if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                                            {
                                                $implant_incentive="Paid";
                                                $patient_implant_charge_for_incentive = $operativePatientBill['total_pharmacy_implant_charge'];
                                            }
                                            if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                                            {
                                                $free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                            }
                                        }
                                        
                                        $operative_patient_total_charge_for_incentive_for_patient = 0;
                                        if($incentive_status=="Free")
                                        {
                                            $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                        }
                                        else
                                        {
                                            $free_patient_total_charge_for_incentive = 0;
                                        }
                                        if($incentive_status=="Paid")
                                        {
                                            $operative_patient_total_charge_for_incentive_for_patient = $totaloperativePatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                           
                                        
                                            $doctor_current_fee = $operative['current_salary'];
                                            $doctor_incentive_percent = $operative['incentive_percent'];

                                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                            $total_operative_paid_amount_for_patient += $operativePatientBill['totalPaidAmount'];
                                            $total_operative_due_amount_for_patient += $operativePatientBill['totalDueAmount'];
                                            $total_operative_tds_amount_for_patient += $operativePatientBill['totalTdsAmount'];
                                        }
                                        
                                        // $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                        // $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                        // $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                        // $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                        // $total_hospi_ph_implt += $hospi_ph_implt;
                                        
                                        // $total_tds_amount += $patientBill['totalTdsAmount'];
                                        // $total_refund_amount += $patientBill['totalRefundAmount'];
                                        // $totalWriteOff += $patientBill['write_of_amount'];
                                        
                                        $total_operative_patient_total_charge_for_incentive_for_patient += $operative_patient_total_charge_for_incentive_for_patient;
                                        // $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                                        // $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                        
                                    }
                                }
                            }
                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                            $doctor_operative_incentive_amount_for_patient = (($total_operative_patient_total_charge_for_incentive_for_patient - $doctor->current_salary)*$doctor->incentive_percent)/100;
                            $doctor_operative_incentive_amount_for_patient = ($doctor_operative_incentive_amount_for_patient>0) ? $doctor_operative_incentive_amount_for_patient : 0;
                            */
                                
                        ?>
                        <!-- ################################### query for personal ###################################### -->
                        <?php
                            $totalPersonalConsultBillAmt = 0; $totalPersonalConsultRecAmt = 0; $totalPersonalConsultRefAmt = 0; $totalPersonalConsultdistAmt=0;
                            $totalPersonalConsultOutStandAmt=0; 
                            $hospitalBill = $hospitalDiscount = $pharmacyBill = $pharmacyDiscount = $implantBill = $implantDiscount = $totalPatientBill = $totalPatientPaid = $totalTds = $totalRefund = $totalOutStanding = $patientBill = 0;

                            $totalPatientBill = $patient_hospital_charge_for_incentive = $patient_pharmacy_charge_for_incentive = $patient_implant_charge_for_incentive = 0;
                            foreach(@$results['personal'] as $consult)
                            {
                                $checkAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$consult['opid_ipid'],'doctor_id'=>$post_data['doctor_id']])->first();
                                if($checkAdmitted==false){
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
                                    ##### variable for patient hospital & pharmacy charge
                                    $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                    ##########  calculate incentive amount  #########
                                    ##### variable for calculate incentive amount 
                                    $incentive_status=''; $total_incentive_amount=0;
                                    $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;
                                    ##### get incentive results as per company
                                    $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id']])->get();
                                    ####  loop for get incentive status
                                    $patient_hospital_charge_for_incentive = 0;
                                    $patient_pharmacy_charge_for_incentive = 0;
                                    $patient_implant_charge_for_incentive = 0;
                                    $patient_total_personal_charge_for_incentive_for_patient = 0;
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
                                    
                                    $patient_total_personal_charge_for_incentive_for_patient = 0;
                                    // $patient_total_charge_for_incentive_for_patient = 0;
                                    if($incentive_status=="Free")
                                    {
                                        $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                    }
                                    else
                                    {
                                        $free_patient_total_charge_for_incentive = 0;
                                    }
                                    if($incentive_status=="Paid")
                                    {
                                        $patient_total_personal_charge_for_incentive_for_patient = $totalPatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                        // new condition added by sandeep sir 07/05/2025
                                        // $patient_total_charge_for_incentive_for_patient = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                    
                                        $doctor_current_fee = $consult['current_salary'];
                                        $doctor_incentive_percent = $consult['incentive_percent'];

                                        $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                        $total_personal_paid_amount_for_patient += $patientBill['totalPaidAmount'];
                                        $total_personal_due_amount_for_patient += $patientBill['totalDueAmount'];
                                        $total_personal_tds_amount_for_patient += $patientBill['totalTdsAmount'];
                                    }
                                    
                                    // $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                    // $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                    // $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                    // $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                    // $total_hospi_ph_implt += $hospi_ph_implt;
                                    
                                    // $total_tds_amount += $patientBill['totalTdsAmount'];
                                    // $total_refund_amount += $patientBill['totalRefundAmount'];
                                    // $totalWriteOff += $patientBill['write_of_amount'];
                                    
                                    $total_patient_personal_total_charge_for_incentive_for_patient += $patient_total_personal_charge_for_incentive_for_patient;
                                    // $total_patient_total_charge_for_incentive_for_patient += $patient_total_charge_for_incentive_for_patient;
                                        
                                    
                                }
                            }
                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                            // print_r($doctor);
                            $doctor_personal_incentive_amount_for_patient = (($total_patient_personal_total_charge_for_incentive_for_patient)*$doctor->personal_incentive_percent)/100;
                            $doctor_personal_incentive_amount_for_patient = ($doctor_personal_incentive_amount_for_patient>0) ? $doctor_personal_incentive_amount_for_patient : 0;
                                
                        ?>

                        @if($post_data==true)
                        <form method="post" action="{{url('incentive/transaction/store-doctor-incentive')}}" class="submit_form">
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                                @csrf
                                <input type="hidden" name="month" value="{{$post_data['month']}}">
                                <input type="hidden" name="year" value="{{$post_data['year']}}">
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
                                            <!-- <th nowrap>S Status	 </th> -->
                                            <th nowrap>UHID	 </th>
                                            <th nowrap>ID </th>
                                            <th nowrap>Patient </th>
                                            <th nowrap>Company </th>
                                            <th nowrap>Admitting Doctor	</th>
                                            <th nowrap>Referral Doctor	</th>
                                            <th nowrap>Surgon Doctor	</th>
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
                                            <!-- <th nowrap>Net Collection </th> -->
                                            <th nowrap>Commission Type </th>
                                            <th nowrap>Company Status </th>
                                            <th nowrap>Total Paid </th>
                                            <th nowrap>Total TDS </th>
                                            <th nowrap>Total OutStanding </th>
                                            <th nowrap>Incentive Amt Patient </th>
                                            <th nowrap>Net Incentive Amt </th>
                                            <th nowrap>Patient % </th>
                                            <th nowrap>Patient Share </th>
                                            <!-- <th nowrap>Settle Patient % </th> -->
                                            <th nowrap>Settle Patient Share </th>
                                            <th nowrap>New Patient % </th>
                                            <th nowrap>New Patient Share </th>
                                            <th nowrap>OT Percent </th>
                                            <th nowrap>Net Share Amt </th>
                                            <th nowrap>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if($results['admitted']){ ?>
                                        <tr>
                                            <td colspan="20">
                                                <strong>Admitted Incentive</strong>
                                            </td>
                                        </tr>
                                        <?php }
                                            $i=1; 
                                                $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                                $totalConsultOutStandAmt=0; 
                                                foreach(@$results['admitted'] as $consult)
                                                {
                                                    if(true){
                                                    $checkAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$consult['opid_ipid'],'doctor_id'=>$post_data['doctor_id']])->first();
                                                    if($checkAdmitted==false){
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
                                                        $totalTds = $patientBill['totalTdsAmount'];
                                                        $totalRefund = $patientBill['totalRefundAmount'];
                                                        $totalOutStanding = $patientBill['totalDueAmount'];
                                                        $totalNetCollection = 0;
                                                       ##### variable for patient hospital & pharmacy charge
                                                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                                        ##########  calculate incentive amount  #########
                                                        ##### variable for calculate incentive amount 
                                                        $incentive_status=''; $total_incentive_amount=0;
                                                        $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;$patientPercent=$patientShare=0;
                                                        ##### get incentive results as per company
                                                        $checkSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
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
                                                        $tdFlag = 0;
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
                                                        $patient_net_incentive_bill_after_deduction = 0;
                                                        if($incentive_status=="Free")
                                                        {
                                                            $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                                        }
                                                        else
                                                        {
                                                            $free_patient_total_charge_for_incentive = 0;
                                                        }
                                                        if($incentive_status=="Paid")
                                                        {
                                                            // new condition added by sandeep sir 30/04/2025
                                                            $patient_net_incentive_bill_after_deduction = $patientBill['totalPaidAmount'] + $patientBill['totalDueAmount'] + $patientBill['totalTdsAmount'] - $patient_implant_charge_for_incentive - $patientBill['totalRefundAmount'] - $patientBill['write_of_amount'];
                                                            // new condition added by sandeep sir 07/05/2025 
                                                            $patient_total_charge_for_incentive = $totalPatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                            $tdFlag = $patient_total_charge_for_incentive > 0 ? 0 : 1;
                                                            $patient_total_charge_for_incentive = $patient_total_charge_for_incentive > 0 ? $patient_total_charge_for_incentive : 0;
                                                            // // new condition added by sandeep sir 30/04/2025 
                                                            // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                            
                                                            // new condition added by sandeep sir 30/03/2025
                                                            // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                            // old condition modify be sandeep sir 20/03/2025
                                                            // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount'])) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                        
                                                            $doctor_current_fee = $consult['current_salary'];
                                                            $doctor_incentive_percent = $consult['incentive_percent'];

                                                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                            ################################################################################
                                                            $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                                            $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                            $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                            $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                                            $total_hospi_ph_implt += $hospi_ph_implt;
                                                            $total_paid_amount += $patientBill['totalPaidAmount'];
                                                            $total_tds_amount += $patientBill['totalTdsAmount'];
                                                            $total_refund_amount += $patientBill['totalRefundAmount'];
                                                            $totalWriteOff += $patientBill['write_of_amount'];
                                                            $total_due_amount += $patientBill['totalDueAmount'];
                                                            $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                            ##########################################################4
                                                            // new condition added by sandeep sir 07/05/2025
                                                            $patientPercent = ($total_patient_total_charge_for_incentive_for_patient != 0) ? ($patient_total_charge_for_incentive / $total_patient_total_charge_for_incentive_for_patient) : 0; 

                                                            // new condition added by sandeep sir 06/05/2025
                                                            // $patientPercent = ($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['totalDueAmount'])/($total_paid_amount_for_patient + $total_tds_amount_for_patient +$total_due_amount_for_patient);
                                                            // old condition modify on 06/05/2025
                                                            // $patientPercent = ($patientBill['totalPaidAmount'] + $patientBill['totalDueAmount'])/($total_paid_amount_for_patient+$total_due_amount_for_patient);
                                                            // $patientPercent = floor($patientPercent * 100) / 100;
                                                            // new condition added by sandeep sir 07/05/2025
                                                            // $patientShare = $patientPercent / $doctor_incentive_amount_for_patient;
                                                            // new condition added by sandeep sir 03/05/2025 
                                                            $patientShare = $patientPercent*$doctor_incentive_amount_for_patient;
                                                            ##########################################################
                                                        }
                                                        $total_patient_total_charge_for_incentive += $patient_total_charge_for_incentive;
                                                        $total_patient_net_incentive_bill_after_deduction += $patient_net_incentive_bill_after_deduction;
                                                        $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;

                                                        $settle_settle_patient_hospital_charge_for_incentive = 0;
                                                        $settle_patient_pharmacy_charge_for_incentive = 0;
                                                        $settle_patient_implant_charge_for_incentive = 0;
                                                        $settle_patient_total_charge_for_incentive = 0;
                                                        $settlePatientShare = $settlePatientPercent = 0;
                                                        $newSettleSharePercent = $newSettleShareAmount = $shareSettleDeduction = 0;
                                                        if($settlementStatus==1)
                                                        {
                                                            
                                                            foreach($check_incentives as $check_incentive)
                                                            {
                                                                ######### check incentive free or paid  ##########
                                                                ##### if paid then add other charges as per selection
                                                                $incentive_for = $check_incentive->incentive_for;
                                                                if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                                                                {
                                                                    $settle_incentive_status='Paid';
                                                                }
                                                                ##### if free then incentive charge is 1000/-
                                                                if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                                                                {
                                                                    
                                                                    $settle_incentive_status='Free';
                                                                }
                                                                ##### get hospital incentive status
                                                                if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                                                                {
                                                                    $settle_hospital_incentive="Paid";
                                                                    $settle_patient_hospital_charge_for_incentive = $patientBill['totalHospitalChargeAfterDiscount'];
                                                                }
                                                                ##### get hospital incentive status
                                                                if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                                                                {
                                                                    $settle_pharmacy_incentive="Paid";
                                                                    $settle_patient_pharmacy_charge_for_incentive = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                                }
                                                                ##### get hospital incentive status
                                                                if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                                                                {
                                                                    $implant_incentive="Paid";
                                                                    $settle_patient_implant_charge_for_incentive = $patientBill['total_pharmacy_implant_charge'];
                                                                }
                                                                if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                                                                {
                                                                    $settle_free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                                                }
                                                            }
                                                            
                                                            $settle_patient_total_charge_for_incentive = 0;
                                                            if($settle_incentive_status=="Free")
                                                            {
                                                                $settle_free_patient_total_charge_for_incentive = $settle_free_patient_total_charge_for_incentive;
                                                            }
                                                            else
                                                            {
                                                                $settle_free_patient_total_charge_for_incentive = 0;
                                                            }
                                                            if($settle_incentive_status=="Paid")
                                                            {
                                                                $settle_patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($settle_patient_hospital_charge_for_incentive + $settle_patient_pharmacy_charge_for_incentive + $settle_patient_implant_charge_for_incentive);
                                                            
                                                                $doctor_current_fee = $consult['current_salary'];
                                                                $doctor_incentive_percent = $consult['incentive_percent'];

                                                                $total_incentive_amount = (($settle_patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                                ################################################################
                                                                //new condition added by sandeep sir 07/05/2025
                                                                $settlePatientPercent = $total_patient_total_charge_for_incentive_for_patient != 0
                                                                ? $patient_total_charge_for_incentive / $total_patient_total_charge_for_incentive_for_patient
                                                                : 0;

                                                                // new condition added by sandeep sir 06/05/2025
                                                                // $settlePatientPercent = ($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['totalDueAmount'])/($total_paid_amount_for_patient + $total_tds_amount_for_patient +$total_due_amount_for_patient);
                                                                // new condition added by sandeep sir 20/04/2025
                                                                // $settlePatientPercent = floor($settlePatientPercent * 100) / 100;
                                                                // new condition added by sandeep sir 25/04/2025
                                                                $settlePatientShare = $settlePatientPercent*$doctor_incentive_amount_for_patient;
                                                                // new condition added by sandeep sir 07/05/2025
                                                                // $settlePatientShare = $settlePatientPercent/$doctor_incentive_amount_for_patient;
                                                                ################################################################

                                                                
                                                                $newSettleSharePercent = ($totalPatientBill > 0) ? (($totalPatientPaid + $totalTds - $totalRefund) / $totalPatientBill) : 0;
                                                                

                                                                $newSettleShareAmount = $settlePatientShare * $newSettleSharePercent;
                                                                // $shareDeduction = $patientShare - $newShareAmount;
                                                                // $settlePatientShare = $newShareAmount;
                                                            
                                                            }
                                                            else
                                                            {
                                                                $unSettlePatientPercent = $total_patient_total_charge_for_incentive_for_patient != 0
                                                                ? $patient_total_charge_for_incentive / $total_patient_total_charge_for_incentive_for_patient
                                                                : 0;
                                                                $unSettlePatientShare = $unSettlePatientPercent*$doctor_incentive_amount_for_patient;

                                                            }



                                                            $settle_hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);

                                                            $settle_total_hosptal_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                            $settle_total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                            $settle_total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];

                                                        
                                                            $settle_total_hospi_ph_implt += $hospi_ph_implt;
                                                            $settle_total_paid_amount += $patientBill['totalPaidAmount'];
                                                            $settle_total_tds_amount += $patientBill['totalTdsAmount'];
                                                            $settle_total_refund_amount += $patientBill['totalRefundAmount'];
                                                            $settle_total_due_amount += $patientBill['totalDueAmount'];
                                                            $settle_total_patient_total_charge_for_incentive += $settle_patient_total_charge_for_incentive;
                                                            $settle_total_free_patient_total_charge_for_incentive += $settle_free_patient_total_charge_for_incentive;
                                                            $settle_total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                            $settle_total_patient_share += $newSettleShareAmount;//$settlePatientShare;
                                                        }
                                                    }
                                         ?>
                                        <tr @class([
                                            'table-danger' => $tdFlag == 1,
                                            'table-warning' => $patientBill['ot_status'] >= 1 
                                                && ($consult['admittedDoctor']['member_code'] ?? null) 
                                                    != ($patientBill['otReqBooking']->surgon_doctor_code ?? null),
                                        ])>
                                            <td nowrap>{{$i++}}</td>
                                            <?php 
                                                // $qry = DB::table('incentive_incentive_masters')->where(['company_id'=>$consult['company_id'],'incentive_for'=>'free_paid'])->first();
                                                // echo "qry: ".$qry->permission_status;
                                            ?>
                                                
                                                <!-- , status: {{$settle_incentive_status}}, 
                                                {{($checkSettlement) ? 1 : 0}} - {{$settlementStatus}} 
                                                Stl:{{$settle_patient_total_charge_for_incentive}} - All: {{$patient_total_charge_for_incentive}}
                                                 </td> -->
                                            <td nowrap>{{$consult['uhid']}} - {{$incentive_status}}</td>   
                                            
                                            <td nowrap>{{$consult['opid_ipid']}}</td>
                                            <td nowrap>{{$consult['first_name'].' '.$consult['middle_name'].' '.$consult['last_name']}}</td>
                                            <td nowrap>{{$consult['company_name']}}</td>
                                            <td nowrap>Dr. {{$consult['admittedDoctor']['first_name']}} </td>
                                            <td nowrap>
                                                <?php if($consult['referralDoctor']['first_name']){?>
                                                Dr. {{$consult['referralDoctor']['first_name']}} 
                                                <?php }?>
                                            </td>
                                             <td nowrap>
                                                @if($patientBill['otReqBooking']->first_name)
                                                 {{$patientBill['otReqBooking']->first_name.' '.$patientBill['otReqBooking']->middle_name.' '.$patientBill['otReqBooking']->last_name}}
                                                 @endif
                                                </td>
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
                                            <!-- <td nowrap><strong style="float:right">{{round($patient_total_charge_for_incentive)}}.00</strong></td> -->
                                            <td nowrap>Admitted</td>
                                            <td nowrap>{{$incentive_status}} 
                                                <!-- :: {{$settle_incentive_status}} -->
                                            </td>
                                            <td nowrap><strong style="float:right">{{round($total_paid_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_tds_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_due_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($patient_total_charge_for_incentive)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">NIA: ({{$total_patient_total_charge_for_incentive_for_patient}} - {{$doctor->current_salary}}) * {{$doctor->incentive_percent}} / 100 = 
                                                {{round($doctor_incentive_amount_for_patient)}}.00
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                            <span class="hideSpan">
                                                {{ $patient_total_charge_for_incentive }} / {{ $total_patient_total_charge_for_incentive_for_patient }}
                                                <br>
                                            </span>
                                                
                                                = {{$patientPercent}} 
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                <span class="hideSpan">
                                                    {{ $patientPercent}} * {{ $doctor_incentive_amount_for_patient }}
                                                    <br>
                                                </span>
                                                
                                                 = {{number_format($patientShare,2)}} 
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                {{$settle_incentive_status}} : {{$settlePatientPercent}} * {{$doctor_incentive_amount_for_patient}}
                                                <!-- $settlePatientPercent = $total_patient_total_charge_for_incentive_for_patient != 0
                                                ? $patient_total_charge_for_incentive / $total_patient_total_charge_for_incentive_for_patient
                                                : 0;

                                                // new condition added by sandeep sir 06/05/2025
                                                // $settlePatientPercent = ($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['totalDueAmount'])/($total_paid_amount_for_patient + $total_tds_amount_for_patient +$total_due_amount_for_patient);
                                                // new condition added by sandeep sir 20/04/2025
                                                // $settlePatientPercent = floor($settlePatientPercent * 100) / 100;
                                                // new condition added by sandeep sir 25/04/2025
                                                $settlePatientShare = $settlePatientPercent*$doctor_incentive_amount_for_patient; -->


                                                = {{number_format($settlePatientShare,2)}}</strong></td>
                                            <td nowrap><strong style="float:right">
                                                <!-- $newSettleSharePercent = ($totalPatientBill > 0) ? (($totalPatientPaid + $totalTds - $totalRefund) / $totalPatientBill) : 0; -->
                                                 ({{$totalPatientPaid}} + {{$totalTds}} - {{$totalRefund}}) / {{$totalPatientBill}}
                                                = {{number_format($newSettleSharePercent,2)}}
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                <!-- $newSettleShareAmount = $settlePatientShare * $newSettleSharePercent; -->
                                                 {{$settlePatientShare}}*{{$newSettleSharePercent}} 
                                                = {{number_format($newSettleShareAmount,2)}}
                                            </strong></td>
                                            @php
                                                $finalShare = $newSettleShareAmount > 0 ? $newSettleShareAmount : $settlePatientShare;
                                            @endphp

                                            @if($patientBill['ot_status'] >= 1 && ($consult['admittedDoctor']['member_code'] ?? null) != ($patientBill['otReqBooking']->surgon_doctor_code ?? null))
                                                <td nowrap>
                                                    <input type="text" 
                                                        name="ot_commission_percent[]" 
                                                        class="form-control ot-percent" 
                                                        data-share="{{ $finalShare }}" 
                                                        value="" required>
                                                </td>

                                                <td nowrap>
                                                    <input type="text" 
                                                        name="net_incentive_amount[]" 
                                                        class="form-control doctor-incentive" 
                                                        readonly 
                                                        value="0">
                                                    <input type="hidden" 
                                                        name="ot_incentive_amount[]" 
                                                        class="form-control ot-incentive" 
                                                        readonly 
                                                        value="0">
                                                </td>
                                            @else
                                                <td nowrap>0.00
                                                    <input type="hidden" 
                                                        name="ot_commission_percent[]" 
                                                        class="form-control ot-percent" 
                                                        value="" required>
                                                </td>
                                                <td nowrap>0.00
                                                    <input type="hidden" 
                                                        name="net_incentive_amount[]" 
                                                        class="form-control ot-incentive" 
                                                        readonly 
                                                        value="{{$finalShare}}">
                                                     <input type="hidden" 
                                                        name="ot_incentive_amount[]" 
                                                        class="form-control ot-incentive" 
                                                        readonly 
                                                        value="0">
                                                </td>
                                            @endif

                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                <?php if($settlementStatus==1){?>
                                                    <input type="checkbox" checked="checked" disabled />
                                                    <?php }else{?>
                                                    <input type="checkbox" disabled />
                                                <?php }?>
                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$consult['opid_ipid']}}" checked />
                                                <input type="hidden" name="uhid[]" value="{{$consult['uhid']}}" checked />
                                                <input type="hidden" name="total_paid_amount_for_patient[]" value="{{$total_paid_amount_for_patient}}" />
                                                <input type="hidden" name="total_due_amount_for_patient[]" value="{{$total_due_amount_for_patient}}" />
                                                <input type="hidden" name="patient_total_charge_for_incentive[]" value="{{$patient_total_charge_for_incentive}}" />
                                                <input type="hidden" name="doctor_incentive_amount_for_patient[]" value="{{$doctor_incentive_amount_for_patient}}" />
                                                <input type="hidden" name="patientPercent[]" value="{{$patientPercent}}" />
                                                <input type="hidden" name="patientShare[]" value="{{$patientShare}}" />
                                                <input type="hidden" name="settlePatientShare[]" value="{{$settlePatientShare}}" />
                                                <input type="hidden" name="patientSettlementStatus[]" value="{{$settlementStatus}}" />
                                                <input type="hidden" name="patientType[]" value="admitted" checked />
                                                <?php }?>
                                            </td>
                                        </tr>
                                        
                                        <?php } } } if($results['personal']){ ?>
                                        <tr>
                                            <td colspan="20">
                                                <strong>Personal Incentive</strong>
                                            </td>
                                        </tr>
                                        <?php 
                                        $totalPersonalIncAmount = 0; $totalPersonalIncAmount = 0; $totalUnsettlePersonalIncAmt = 0;
                                        ?>
                                        @foreach($results['personal'] as $personal)
                                        <?php 

                                            $checkAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$personal['opid_ipid'],'doctor_id'=>$post_data['doctor_id']])->first();
                                            if($checkAdmitted==false){
                                            if($post_data['module']=='opd')
                                            {
                                                $patientBill =  get_opd_bill_details_by_opid_uhid($personal['opid_ipid'],$personal['uhid']);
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
                                                $opdCommissionAmount = ($totalPatientBill * $personal['opd_incentive_percent'])/100;
                                                $totalOpdCommissionAmount += $opdCommissionAmount;
                                            }
                                            else
                                            {
                                                $patientBill = $personalPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($personal['opid_ipid'],$personal['uhid']);
                                                $hospitalBill = $patientBill['totalHospitalServiceCharge'];
                                                $hospitalDiscount = $patientBill['totalHospitalDiscount'];
                                                $pharmacyBill = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                $pharmacyDiscount = $patientBill['totalPharmacyDiscountAmt'];
                                                $implantBill = $patientBill['total_pharmacy_implant_charge'];
                                                $implantDiscount = $patientBill['total_pharmacy_implant_discount_amt'];
                                                $totalPatientBill = $patientBill['totalNetCharge'];
                                                $totalPatientPaid = $patientBill['totalPaidAmount'];
                                                $totalTds = $patientBill['totalTdsAmount'];
                                                $totalRefund = $patientBill['totalRefundAmount'];
                                                $totalOutStanding = $patientBill['totalDueAmount'];
                                                $totalNetCollection = 0;
                                                ##### variable for patient hospital & pharmacy charge
                                                $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                                ##########  calculate incentive amount  #########
                                                ##### variable for calculate incentive amount 
                                                $incentive_status=''; $total_incentive_amount=0;
                                                $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;$patientPersonalPercent=$patientPersonalShare=0;
                                                ##### get incentive results as per company
                                                $checkSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$personal['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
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


                                                $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$personal['company_id']])->get();
                                                ####  loop for get incentive status
                                                $patient_hospital_charge_for_incentive = 0;
                                                $patient_pharmacy_charge_for_incentive = 0;
                                                $patient_implant_charge_for_incentive = 0;
                                                $patient_personal_total_charge_for_incentive = 0;
                                                $tdFlag = 0;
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
                                                        $free_personal_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                                    }
                                                }
                                                
                                                $patient_personal_total_charge_for_incentive = 0;
                                                $patient_net_incentive_bill_after_deduction = 0;
                                                if($incentive_status=="Free")
                                                {
                                                    $free_personal_patient_total_charge_for_incentive = $free_personal_patient_total_charge_for_incentive;
                                                }
                                                else
                                                {
                                                    $free_personal_patient_total_charge_for_incentive = 0;
                                                }
                                                if($incentive_status=="Paid")
                                                {
                                                    // new condition added by sandeep sir 30/04/2025
                                                    $patient_net_incentive_bill_after_deduction = $patientBill['totalPaidAmount'] + $patientBill['totalDueAmount'] + $patientBill['totalTdsAmount'] - $patient_implant_charge_for_incentive - $patientBill['totalRefundAmount'] - $patientBill['write_of_amount'];
                                                    // new condition added by sandeep sir 07/05/2025 
                                                    $patient_personal_total_charge_for_incentive = $totalPatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                    $tdFlag = $patient_personal_total_charge_for_incentive > 0 ? 0 : 1;
                                                    $patient_personal_total_charge_for_incentive = $patient_personal_total_charge_for_incentive > 0 ? $patient_personal_total_charge_for_incentive : 0;
                                                    // // new condition added by sandeep sir 30/04/2025 
                                                    // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                    
                                                    // new condition added by sandeep sir 30/03/2025
                                                    // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                    // old condition modify be sandeep sir 20/03/2025
                                                    // $patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['write_of_amount']) - $patientBill['totalRefundAmount'])) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                 
                                                    $doctor_current_fee = 0;//$personal['current_salary'];
                                                    $doctor_incentive_percent = $personal['personal_incentive_percent'];

                                                    $total_incentive_amount = (($patient_personal_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                    ################################################################################
                                                    $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                                    $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                    $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                    $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                                    $total_hospi_ph_implt += $hospi_ph_implt;
                                                    $total_paid_amount += $patientBill['totalPaidAmount'];
                                                    $total_tds_amount += $patientBill['totalTdsAmount'];
                                                    $total_refund_amount += $patientBill['totalRefundAmount'];
                                                    $totalWriteOff += $patientBill['write_of_amount'];
                                                    $total_due_amount += $patientBill['totalDueAmount'];
                                                    $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                    ##########################################################4
                                                    // new condition added by sandeep sir 07/05/2025
                                                     if (!empty($doctor_personal_incentive_amount_for_patient)) {

                                                        $patientPersonalPercent = $patient_personal_total_charge_for_incentive / $doctor_personal_incentive_amount_for_patient;

                                                    } else {

                                                        $patientPersonalPercent = 0; // or set a fallback logic

                                                    }
                                                    $patientPersonalPercent = ($doctor_personal_incentive_amount_for_patient != 0)
                                                    ? ($patient_personal_total_charge_for_incentive / $doctor_personal_incentive_amount_for_patient)
                                                    : 0;//$total_patient_personal_total_charge_for_incentive_for_patient;
                                                   
                                                    $patientPersonalShare = $patientPersonalPercent*$doctor_personal_incentive_amount_for_patient;
                                                    ##########################################################
                                                }
                                                //echo $incentive_status.' - '.$free_personal_patient_total_charge_for_incentive;
                                                // $total_patient_total_charge_for_incentive += $patient_personal_total_charge_for_incentive;
                                                $total_patient_net_incentive_bill_after_deduction += $patient_net_incentive_bill_after_deduction;
                                                
                                                $total_free_personal_patient_total_charge_for_incentive += $free_personal_patient_total_charge_for_incentive;

                                                $settle_settle_patient_hospital_charge_for_incentive = 0;
                                                $settle_patient_pharmacy_charge_for_incentive = 0;
                                                $settle_patient_implant_charge_for_incentive = 0;
                                                $settle_patient_total_charge_for_incentive = 0;
                                                $settlePersonalPatientShare = $settlePatientPercent = 0;
                                                $newPersonalSettleSharePercent = $newPersonalSettleShareAmount = $shareSettleDeduction = 0;
                                                if($settlementStatus==1)
                                                {
                                                    
                                                    foreach($check_incentives as $check_incentive)
                                                    {
                                                        ######### check incentive free or paid  ##########
                                                        ##### if paid then add other charges as per selection
                                                        $incentive_for = $check_incentive->incentive_for;
                                                        if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                                                        {
                                                            $settle_incentive_status='Paid';
                                                        }
                                                        ##### if free then incentive charge is 1000/-
                                                        if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                                                        {
                                                            
                                                            $settle_incentive_status='Free';
                                                        }
                                                        ##### get hospital incentive status
                                                        if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                                                        {
                                                            $settle_hospital_incentive="Paid";
                                                            $settle_patient_hospital_charge_for_incentive = $patientBill['totalHospitalChargeAfterDiscount'];
                                                        }
                                                        ##### get hospital incentive status
                                                        if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                                                        {
                                                            $settle_pharmacy_incentive="Paid";
                                                            $settle_patient_pharmacy_charge_for_incentive = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                        }
                                                        ##### get hospital incentive status
                                                        if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                                                        {
                                                            $implant_incentive="Paid";
                                                            $settle_patient_implant_charge_for_incentive = $patientBill['total_pharmacy_implant_charge'];
                                                        }
                                                        if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                                                        {
                                                            $settle_free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                                        }
                                                    }
                                                    
                                                    $settle_patient_total_charge_for_incentive = 0;
                                                    if($settle_incentive_status=="Free")
                                                    {
                                                        $settle_free_patient_total_charge_for_incentive = $settle_free_patient_total_charge_for_incentive;
                                                    }
                                                    else
                                                    {
                                                        $settle_free_patient_total_charge_for_incentive = 0;
                                                    }
                                                    if($settle_incentive_status=="Paid")
                                                    {
                                                        $settle_patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($settle_patient_hospital_charge_for_incentive + $settle_patient_pharmacy_charge_for_incentive + $settle_patient_implant_charge_for_incentive);
                                                    
                                                        $doctor_current_fee = 0;//$personal['current_salary'];
                                                        $doctor_incentive_percent = $personal['personal_incentive_percent'];

                                                        $total_incentive_amount = (($settle_patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                        ################################################################
                                                        //new condition added by sandeep sir 07/05/2025
                                                        $settlePatientPercent = $patient_personal_total_charge_for_incentive / $total_patient_personal_total_charge_for_incentive_for_patient;
                                                  
                                                        $settlePersonalPatientShare = $settlePatientPercent*$doctor_personal_incentive_amount_for_patient;
                                                        ################################################################

                                                        
                                                        $newPersonalSettleSharePercent = ($totalPatientBill > 0) ? (($totalPatientPaid + $totalTds - $totalRefund) / $totalPatientBill) : 0;
                                                        

                                                        $newPersonalSettleShareAmount = $settlePersonalPatientShare * $newPersonalSettleSharePercent;
                                                    
                                                    }



                                                    $personal_hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);

                                                    $personal_total_hosptal_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                    $personal_total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                    $settle_total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];

                                                
                                                    $personal_total_hospi_ph_implt += $hospi_ph_implt;
                                                    $personal_total_paid_amount += $patientBill['totalPaidAmount'];
                                                    $personal_total_tds_amount += $patientBill['totalTdsAmount'];
                                                    $personal_total_refund_amount += $patientBill['totalRefundAmount'];
                                                    $personal_total_due_amount += $patientBill['totalDueAmount'];
                                                    $personal_total_patient_total_charge_for_incentive += $personal_patient_total_charge_for_incentive;
                                                    $personal_total_free_patient_total_charge_for_incentive += $personal_free_patient_total_charge_for_incentive;
                                                    $personal_total_patient_bill_amt += $patientBill['totalNetCharge'];

                                                    $personal_total_patient_share += $newPersonalSettleShareAmount;//$settlePatientShare;

                                                    $totalSettlePersonalIncAmt += $settlePersonalPatientShare;
                                                }
                                                // $totalPersonalIncAmount += $patientPersonalShare;
                                                $totalPersonalIncAmount = $doctor_personal_incentive_amount_for_patient;
                                        
                                        ?>
                                        <tr>
                                            <td nowrap>{{$i++}} </td>
                                            <!-- <td nowrap>{{($checkPersonalSettlement) ? 1 : 0}} - {{$personalSettleFlag}} </td> -->
                                            <td nowrap>{{$personal['uhid']}}  </td>
                                            <td nowrap>{{$personal['opid_ipid']}}</td>
                                            <td nowrap>{{$personal['first_name'].' '.$personal['middle_name'].' '.$personal['last_name']}}</td>
                                            <td nowrap>{{$personal['company_name']}}</td>
                                            <td nowrap>Dr. {{$personal['admittedDoctor']['first_name']}} - {{$doctor_incentive_percent}} </td>
                                            <td nowrap>Dr. {{$personal['referralDoctor']['first_name']}} </td>
                                            <td nowrap>{{$personal['department_name']}}</td>
                                            <td nowrap>{{substr($personal['created_at'],0,10)}}</td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalHospitalServiceCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalHospitalDiscount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalPharmacyCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalPharmacyDiscountAmt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['total_pharmacy_implant_charge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['total_pharmacy_implant_discount_amt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalNetCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalPaidAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalTdsAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalRefundAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($personalPatientBill['totalDueAmount'])}}.00</strong></td>
                                            <!-- <td nowrap><strong style="float:right">0.00</strong></td> -->
                                            <td nowrap>Personal Incentive</td>
                                            <!-- <td nowrap><strong style="float:right">{{round($personalIncAmount)}}.00</strong></td> -->
                                             <td nowrap>{{$incentive_status}} 
                                                <!-- :: {{$settle_incentive_status}} -->
                                            </td>
                                            <td nowrap><strong style="float:right">{{round($total_personal_paid_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_personal_tds_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_personal_due_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($patient_personal_total_charge_for_incentive)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($doctor_personal_incentive_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">
                                            <span class="hideSpan">
                                                {{ $patient_personal_total_charge_for_incentive }} / {{ $doctor_personal_incentive_amount_for_patient }} =>
                                                <br> 
                                            </span>
                                                {{$patientPersonalPercent}} 
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                <span class="hideSpan">
                                                    {{$patientPersonalPercent}} * {{$doctor_personal_incentive_amount_for_patient}}
                                                    <br>
                                                </span>
                                                {{number_format($patientPersonalShare,2)}} 
                                            </strong></td>
                                            <!-- <td nowrap><strong style="float:right">{{$settlePatientPercent}}</strong></td> -->
                                            <td nowrap><strong style="float:right">{{number_format($settlePersonalPatientShare,2)}}</strong></td>
                                            <td nowrap><strong style="float:right">{{number_format($newPersonalSettleSharePercent,2)}}</strong></td>
                                            <td nowrap><strong style="float:right">{{number_format($newPersonalSettleShareAmount,2)}}</strong></td>
                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                 <?php if($settlementStatus==1){?>
                                                    <input type="checkbox" checked="checked" disabled />
                                                    <?php }else{?>
                                                    <input type="checkbox" disabled />
                                                <?php }?>
                                                <!-- <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$personal['opid_ipid']}}" checked />
                                                <input type="hidden" name="uhid[]" value="{{$personal['uhid']}}" checked />
                                                <input type="hidden" name="patientType[]" value="personal" checked /> -->

                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$personal['opid_ipid']}}" checked />
                                                <input type="hidden" name="uhid[]" value="{{$personal['uhid']}}" checked />
                                                <input type="hidden" name="total_paid_amount_for_patient[]" value="{{$total_personal_paid_amount_for_patient}}" />
                                                <input type="hidden" name="total_due_amount_for_patient[]" value="{{$total_personal_due_amount_for_patient}}" />
                                                <input type="hidden" name="patient_total_charge_for_incentive[]" value="{{$patient_personal_total_charge_for_incentive}}" />
                                                <input type="hidden" name="doctor_incentive_amount_for_patient[]" value="{{$doctor_personal_incentive_amount_for_patient}}" />
                                                <input type="hidden" name="patientPercent[]" value="{{$patientPersonalPercent}}" />
                                                <input type="hidden" name="patientShare[]" value="{{$patientPersonalShare}}" />
                                                <input type="hidden" name="settlePatientShare[]" value="{{$settlePersonalPatientShare}}" />
                                                <input type="hidden" name="patientSettlementStatus[]" value="{{$settlementStatus}}" />
                                                <input type="hidden" name="patientType[]" value="personal" checked />
                                                <?php }?>
                                            </td>
                                        </tr>
                                        <?php } }?>
                                        @endforeach
                                        <?php  }if($results['interDepartment']){ ?>
                                        <tr>
                                            <td colspan="20">
                                                <strong>Inter Department Incentive</strong>
                                            </td>
                                        </tr>
                                        @foreach($results['interDepartment'] as $interDepartment)
                                        <?php 
                                            $checkInterDep = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$interDepartment['opid_ipid'],'doctor_id'=>$post_data['doctor_id'],'status'=>1])->first();
                                            if($checkInterDep==false){
                                            $interDeptPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($interDepartment['opid_ipid'],$interDepartment['uhid']);
                                            $interDeptIncentivePercent = $interDepartment['referralDoctor']['memberDetail']['personal_incentive_percent'];
                                            

                                            $checkInterDeptSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$interDepartment['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
                                            $interDeptFlag = 0; $settleInterDeptIncAmount = 0; $unsettleInterDeptIncAmount = 0;
                                            if($checkInterDeptSettlement)
                                            {
                                                if($interDeptPatientBill['totalDueAmount']==0)
                                                {
                                                    $interDeptFlag = 1;
                                                    $settleInterDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                                }
                                            }
                                            else
                                            {
                                                $interDeptFlag = 0;
                                                $unsettleInterDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                            }
                                            
                                            $interDeptIncAmount = ($interDeptPatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                            $totalInterDeptIncAmount += $interDeptIncAmount;
                                            $totalSettleInterDeptIncAmt += $settleInterDeptIncAmount;
                                            $totalUnsettleInterDeptIncAmt += $unsettleInterDeptIncAmount;
                                        
                                        ?>
                                        <tr>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{($checkInterDeptSettlement) ? 1 : 0}} - {{$interDeptFlag}}</td>
                                            <td nowrap>{{$interDepartment['uhid']}} <?php //print_r($checkInterDeptSettlement);?> </td>
                                            <td nowrap>{{$interDepartment['opid_ipid']}}</td>
                                            <td nowrap>{{$interDepartment['first_name'].' '.$interDepartment['middle_name'].' '.$interDepartment['last_name']}}</td>
                                            <td nowrap>{{$interDepartment['company_name']}}</td>
                                            <td nowrap>Dr. {{$interDepartment['admittedDoctor']['first_name']}} </td>
                                            <td nowrap>Dr. {{$interDepartment['referralDoctor']['first_name']}} </td>
                                            <td nowrap>{{$interDepartment['department_name']}}</td>
                                            <td nowrap>{{substr($interDepartment['created_at'],0,10)}}</td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalHospitalServiceCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalHospitalDiscount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalPharmacyCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalPharmacyDiscountAmt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['total_pharmacy_implant_charge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['total_pharmacy_implant_discount_amt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalNetCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalPaidAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalTdsAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalRefundAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($interDeptPatientBill['totalDueAmount'])}}.00</strong></td>
                                            <!-- <td nowrap><strong style="float:right">0.00</strong></td> -->
                                            <td nowrap>Inter Department Incentive</td>
                                            <td nowrap><strong style="float:right">{{round($interDeptIncAmount)}}.00</strong></td>
                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                <?php if($interDeptFlag==1){?>
                                                    <input type="checkbox" checked="checked" disabled />
                                                    <?php }else{?>
                                                    <input type="checkbox" disabled />
                                                <?php }?>
                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$interDepartment['opid_ipid']}}" checked />
                                                <input type="hidden" name="uhid[]" value="{{$interDepartment['uhid']}}" checked />
                                                <input type="hidden" name="patientType[]" value="interDepartment" checked />
                                                <?php }?>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        @endforeach
                                        <?php  }if($results['operative']){ $operativeFlag=1; ?>
                                        <tr>
                                            <td colspan="20">
                                                <strong>Operative Incentive</strong>
                                            </td>
                                        </tr>
                                        @foreach($results['operative'] as $operative)
                                        <?php 
                                            $checkOperAdmitted = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$operative['opid_ipid'],'doctor_id'=>$post_data['doctor_id'],'status'=>1,'request_type'=>'operative'])->first();
                                            if($checkOperAdmitted==false){
                                            $patientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($operative['opid_ipid'],$operative['uhid']);

                                            /*
                                            $implantBill = $patientBill['total_pharmacy_implant_charge'];
                                            $implantDiscount = $patientBill['total_pharmacy_implant_discount_amt'];
                                            $totalPatientBill = $patientBill['totalNetCharge'];
                                            $totalPatientPaid = $patientBill['totalPaidAmount'];
                                            $totalTds = $patientBill['totalTdsAmount'];
                                            $totalRefund = $patientBill['totalRefundAmount'];
                                            $totalOutStanding = $patientBill['totalDueAmount'];
                                            $totalNetCollection = 0;
                                            ##### variable for patient hospital & pharmacy charge
                                            $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                                            ##########  calculate incentive amount  #########
                                            ##### variable for calculate incentive amount 
                                            $incentive_status=''; $total_incentive_amount=0;
                                            $hospital_incentive=0;$pharmacy_incentive=0;$implant_incentive=0; $settlementStatus = 0;$operativePatientPercent=$operativePatientShare=0;
                                            ##### get incentive results as per company
                                            $checkSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$operative['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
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
                                            

                                            $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$operative['company_id']])->get();
                                            ####  loop for get incentive status
                                            $patient_hospital_charge_for_incentive = 0;
                                            $patient_pharmacy_charge_for_incentive = 0;
                                            $patient_implant_charge_for_incentive = 0;
                                            $patient_total_charge_for_incentive = 0;
                                            $tdFlag = 0;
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
                                            $patient_net_incentive_bill_after_deduction = 0;
                                            if($incentive_status=="Free")
                                            {
                                                $free_patient_total_charge_for_incentive = $free_patient_total_charge_for_incentive;
                                            }
                                            else
                                            {
                                                $free_patient_total_charge_for_incentive = 0;
                                            }
                                            if($incentive_status=="Paid")
                                            {
                                                // new condition added by sandeep sir 30/04/2025
                                                $patient_net_incentive_bill_after_deduction = $patientBill['totalPaidAmount'] + $patientBill['totalDueAmount'] + $patientBill['totalTdsAmount'] - $patient_implant_charge_for_incentive - $patientBill['totalRefundAmount'] - $patientBill['write_of_amount'];
                                                // new condition added by sandeep sir 07/05/2025 
                                                $operative_patient_total_charge_for_incentive = $totalPatientBill - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                                $tdFlag = $operative_patient_total_charge_for_incentive > 0 ? 0 : 1;
                                                $operative_patient_total_charge_for_incentive = $operative_patient_total_charge_for_incentive > 0 ? $operative_patient_total_charge_for_incentive : 0;
                                             
                                                $doctor_current_fee = $operative['current_salary'];
                                                $doctor_incentive_percent = $operative['incentive_percent'];

                                                $total_incentive_amount = (($operative_patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                ################################################################################
                                                $hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);
                                                $total_hospital_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                $total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                $total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];
                                                $total_hospi_ph_implt += $hospi_ph_implt;
                                                $total_paid_amount += $patientBill['totalPaidAmount'];
                                                $total_tds_amount += $patientBill['totalTdsAmount'];
                                                $total_refund_amount += $patientBill['totalRefundAmount'];
                                                $totalWriteOff += $patientBill['write_of_amount'];
                                                $total_due_amount += $patientBill['totalDueAmount'];
                                                $total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                ##########################################################4
                                                // new condition added by sandeep sir 07/05/2025
                                                $operativePatientPercent = ($total_operative_patient_total_charge_for_incentive_for_patient != 0) ? ($operative_patient_total_charge_for_incentive / $total_operative_patient_total_charge_for_incentive_for_patient) : 0; 
                                                $operativePatientShare =  $operativePatientPercent*$doctor_operative_incentive_amount_for_patient;
                                                ##########################################################
                                            }
                                            $total_patient_total_charge_for_incentive += $operative_patient_total_charge_for_incentive;
                                            $total_patient_net_incentive_bill_after_deduction += $patient_net_incentive_bill_after_deduction;
                                            $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;

                                            $settle_settle_patient_hospital_charge_for_incentive = 0;
                                            $settle_patient_pharmacy_charge_for_incentive = 0;
                                            $settle_patient_implant_charge_for_incentive = 0;
                                            $settle_patient_total_charge_for_incentive = 0;
                                            $operativeSettlePatientShare = $operativeSettlePatientPercent = 0;
                                            $operativeNewSettleSharePercent = $operativeNewSettleShareAmount = $shareSettleDeduction = 0;
                                            if($settlementStatus==1)
                                            {
                                                
                                                foreach($check_incentives as $check_incentive)
                                                {
                                                    ######### check incentive free or paid  ##########
                                                    ##### if paid then add other charges as per selection
                                                    $incentive_for = $check_incentive->incentive_for;
                                                    if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                                                    {
                                                        $settle_incentive_status='Paid';
                                                    }
                                                    ##### if free then incentive charge is 1000/-
                                                    if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                                                    {
                                                        
                                                        $settle_incentive_status='Free';
                                                    }
                                                    ##### get hospital incentive status
                                                    if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                                                    {
                                                        $settle_hospital_incentive="Paid";
                                                        $settle_patient_hospital_charge_for_incentive = $patientBill['totalHospitalChargeAfterDiscount'];
                                                    }
                                                    ##### get hospital incentive status
                                                    if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                                                    {
                                                        $settle_pharmacy_incentive="Paid";
                                                        $settle_patient_pharmacy_charge_for_incentive = $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                    }
                                                    ##### get hospital incentive status
                                                    if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                                                    {
                                                        $implant_incentive="Paid";
                                                        $settle_patient_implant_charge_for_incentive = $patientBill['total_pharmacy_implant_charge'];
                                                    }
                                                    if($check_incentive->incentive_for=='incentive_amt' && $check_incentive->permission_status!=0)
                                                    {
                                                        $settle_free_patient_total_charge_for_incentive = $check_incentive->permission_status;
                                                    }
                                                }
                                                
                                                $settle_patient_total_charge_for_incentive = 0;
                                                if($settle_incentive_status=="Free")
                                                {
                                                    $settle_free_patient_total_charge_for_incentive = $settle_free_patient_total_charge_for_incentive;
                                                }
                                                else
                                                {
                                                    $settle_free_patient_total_charge_for_incentive = 0;
                                                }
                                                if($settle_incentive_status=="Paid")
                                                {
                                                    $settle_patient_total_charge_for_incentive = ((($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount']) - $patientBill['totalRefundAmount']) + $patientBill['totalDueAmount']) - ($settle_patient_hospital_charge_for_incentive + $settle_patient_pharmacy_charge_for_incentive + $settle_patient_implant_charge_for_incentive);
                                                
                                                    $doctor_current_fee = $operative['current_salary'];
                                                    $doctor_incentive_percent = $operative['incentive_percent'];

                                                    $total_incentive_amount = (($settle_patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;

                                                    ################################################################
                                                    //new condition added by sandeep sir 07/05/2025
                                                    $operativeSettlePatientPercent = $total_operative_patient_total_charge_for_incentive_for_patient != 0
                                                    ? $operative_patient_total_charge_for_incentive / $total_operative_patient_total_charge_for_incentive_for_patient
                                                    : 0;

                                                    // new condition added by sandeep sir 06/05/2025
                                                    // $settlePatientPercent = ($patientBill['totalPaidAmount'] + $patientBill['totalTdsAmount'] + $patientBill['totalDueAmount'])/($total_paid_amount_for_patient + $total_tds_amount_for_patient +$total_due_amount_for_patient);
                                                    // new condition added by sandeep sir 20/04/2025
                                                    // $settlePatientPercent = floor($settlePatientPercent * 100) / 100;
                                                    // new condition added by sandeep sir 25/04/2025
                                                    $operativeSettlePatientShare = $operativeSettlePatientPercent*$doctor_operative_incentive_amount_for_patient;
                                                    // new condition added by sandeep sir 07/05/2025
                                                    // $operativeSettlePatientShare = $settlePatientPercent/$doctor_operative_incentive_amount_for_patient;
                                                    ################################################################

                                                    
                                                    $operativeNewSettleSharePercent = ($totalPatientBill > 0) ? (($totalPatientPaid + $totalTds - $totalRefund) / $totalPatientBill) : 0;
                                                    
                                                    $operativeNewSettleShareAmount = $operativeSettlePatientShare * $operativeNewSettleSharePercent;
                                                    // $shareDeduction = $patientShare - $newShareAmount;
                                                    // $operativeSettlePatientShare = $newShareAmount;
                                                
                                                }
                                                else
                                                {
                                                    $unSettlePatientPercent = $total_operative_patient_total_charge_for_incentive_for_patient != 0
                                                    ? $operative_patient_total_charge_for_incentive / $total_operative_patient_total_charge_for_incentive_for_patient
                                                    : 0;
                                                    $unSettlePatientShare = $unSettlePatientPercent*$doctor_operative_incentive_amount_for_patient;

                                                }



                                                $settle_hospi_ph_implt = $patientBill['totalHospitalChargeAfterDiscount'] + ($patientBill['totalPharmacyCharge']);

                                                $settle_total_hosptal_charge_after_discount += $patientBill['totalHospitalServiceCharge'];
                                                $settle_total_pharmacy_charge_after_discount += $patientBill['totalPharmacyCharge'] - $patientBill['total_pharmacy_implant_charge'];
                                                $settle_total_implant_charge_after_discount += $patientBill['total_pharmacy_implant_charge'];

                                            
                                                // $settle_total_hospi_ph_implt += $hospi_ph_implt;
                                                // $settle_total_paid_amount += $patientBill['totalPaidAmount'];
                                                // $settle_total_tds_amount += $patientBill['totalTdsAmount'];
                                                // $settle_total_refund_amount += $patientBill['totalRefundAmount'];
                                                // $settle_total_due_amount += $patientBill['totalDueAmount'];
                                                // $settle_total_patient_total_charge_for_incentive += $settle_patient_total_charge_for_incentive;
                                                // $settle_total_free_patient_total_charge_for_incentive += $settle_free_patient_total_charge_for_incentive;
                                                // $settle_total_patient_bill_amt += $patientBill['totalNetCharge'];
                                                // $settle_total_patient_share += $newSettleShareAmount;//$settlePatientShare;
                                            }
                                            */


                                            ############################################################################
                                            $checkOperative = DB::table('incentive_doctor_incentive_carts')->select('id')->where(['ipid_opid'=>$operative['opid_ipid'],'doctor_id'=>$post_data['doctor_id'],'status'=>1])->first();
                                            
                                            if(true){
                                            $operativePatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($operative['opid_ipid'],$operative['uhid']);
                                            $interDeptIncentivePercent = $operative['referralDoctor']['memberDetail']['personal_incentive_percent'];
                                            

                                            $checkInterDeptSettlement = DB::table('incentive_incentive_masters')->where(['company_id'=>$operative['company_id'],'incentive_for'=>'checkSettlement','permission_status'=>'1'])->first();
                                            $interDeptFlag = 0; $settleInterDeptIncAmount = 0; $unsettleInterDeptIncAmount = 0;
                                            if($checkInterDeptSettlement)
                                            {
                                                if($operativePatientBill['totalDueAmount']==0)
                                                {
                                                    $interDeptFlag = 1;
                                                    $settleInterDeptIncAmount = ($operativePatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                                }
                                            }
                                            else
                                            {
                                                $interDeptFlag = 0;
                                                $unsettleInterDeptIncAmount = ($operativePatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                            }
                                            
                                            $interDeptIncAmount = ($operativePatientBill['totalNetCharge'] * $interDeptIncentivePercent)/100;
                                            $totalInterDeptIncAmount += $interDeptIncAmount;
                                            $totalSettleInterDeptIncAmt += $settleInterDeptIncAmount;
                                            $totalUnsettleInterDeptIncAmt += $unsettleInterDeptIncAmount;
                                            

                                            $otCommission = DB::table('incentive_ipd_ot_shares')->where(['type'=>'admitted','ipid'=>$operative['opid_ipid'],'status'=>0])->first();
                                            $totalOperativeShare += $otCommission->ot_share;
                                            if($otCommission->percent==null || $otCommission->percent=='')
                                            {
                                                $operativeFlag=0;
                                            }
                                        
                                        ?>
                                        <tr @class([
                                            'table-info' => !$otCommission
                                        ])>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$operative['uhid']}} <?php //print_r($checkInterDeptSettlement);?> </td>
                                            <td nowrap>{{$operative['opid_ipid']}}</td>
                                            <td nowrap>{{$operative['first_name'].' '.$operative['middle_name'].' '.$operative['last_name']}}</td>
                                            <td nowrap>{{$operative['company_name']}}</td>
                                            <td nowrap> {{$operative['admittedDoctor']['first_name']}} </td>
                                            <td nowrap> {{$operative['referralDoctor']['first_name']}} </td>
                                            <td nowrap> {{$operative['surgeon_name']}}</td>
                                            <td nowrap>{{$operative['department_name']}}</td>
                                            <td nowrap>{{substr($operative['created_at'],0,10)}}</td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalHospitalServiceCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalHospitalDiscount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalPharmacyCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalPharmacyDiscountAmt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['total_pharmacy_implant_charge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['total_pharmacy_implant_discount_amt'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalNetCharge'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalPaidAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalTdsAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalRefundAmount'])}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operativePatientBill['totalDueAmount'])}}.00</strong></td>
                                            <!-- <td nowrap><strong style="float:right">0.00</strong></td> -->
                                            <td nowrap>Operative Incentive</td>
                                            <td>
                                                 <?php if($interDeptFlag==1){?>
                                                    Paid
                                                    <?php }else{?>
                                                    Unpaid
                                                <?php }?>
                                            </td>
                                            
                                            {{-- <td nowrap><strong style="float:right">{{round($total_operative_paid_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_operative_tds_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($total_operative_due_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">{{round($operative_patient_total_charge_for_incentive)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">({{$total_operative_patient_total_charge_for_incentive_for_patient}}-{{$doctor->current_salary}})*{{$doctor->incentive_percent}} /100
                                                = {{round($doctor_operative_incentive_amount_for_patient)}}.00</strong></td>
                                            <td nowrap><strong style="float:right">
                                            <span class="hideSpan">
                                                {{ $operative_patient_total_charge_for_incentive }} / {{ $total_operative_patient_total_charge_for_incentive_for_patient }}
                                                <br>
                                            </span>
                                                
                                                = {{$operativePatientPercent}} 
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                <span class="hideSpan">
                                                    {{ $operativePatientPercent}} * {{ $doctor_operative_incentive_amount_for_patient }}
                                                    <br>
                                                </span>
                                                
                                                = {{number_format($operativePatientShare,2)}} 
                                            </strong></td>
                                            <td nowrap><strong style="float:right">
                                                {{$settle_incentive_status}} , {{$operativeSettlePatientPercent}} * {{$doctor_operative_incentive_amount_for_patient}}
                                                ={{number_format($operativeSettlePatientShare,2)}}</strong></td>
                                            <td nowrap><strong style="float:right">
                                                ({{$totalPatientPaid}}  + {{$totalTds}} - {{$totalRefund}}) / {{$totalPatientBill}}
                                                = {{number_format($operativeNewSettleSharePercent,2)}}</strong></td> --}}
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right"><strong>0.00</strong></td>
                                            <td nowrap><strong style="float:right">
                                                {{$operativeSettlePatientShare}}*{{$operativeNewSettleSharePercent}}
                                                 = {{number_format($operativeNewSettleShareAmount,2)}}</strong></td>
                                            @php
                                                $finalShare = $operativeNewSettleShareAmount > 0 ? $operativeNewSettleShareAmount : $operativeSettlePatientShare;
                                            @endphp

                                            <input type="hidden" 
                                                name="ot_commission_percent[]" 
                                                class="form-control ot-percent" 
                                                value="{{$otCommission->percent}}">
                                            <input type="hidden" 
                                                name="net_incentive_amount[]" 
                                                class="form-control ot-incentive" 
                                                readonly 
                                                value="{{$otCommission->net_share}}">
                                            <input type="hidden" 
                                                name="ot_incentive_amount[]" 
                                                class="form-control ot-incentive" 
                                                readonly 
                                                value="{{$otCommission->ot_share}}">
                                            <td nowrap>{{($otCommission->percent) ? round($otCommission->percent).'.00%' : 'Patient not submitted'}}</td>
                                            <td nowrap>{{number_format($otCommission->ot_share)}}.00</td>
                                            <td nowrap>
                                                <?php if($post_data['doctor_id']){?>
                                                <?php if($settlementStatus==1){?>
                                                    <input type="checkbox" checked="checked" disabled />
                                                    <?php }else{?>
                                                    <input type="checkbox" disabled />
                                                <?php }?>
                                                <input type="hidden" name="doctor_id" value="{{$post_data['doctor_id']}}">
                                                <input type="hidden" name="opid_ipid[]" value="{{$operative['opid_ipid']}}" checked />
                                                <input type="hidden" name="uhid[]" value="{{$operative['uhid']}}" checked />
                                                <input type="hidden" name="total_paid_amount_for_patient[]" value="{{$total_operative_paid_amount_for_patient}}" />
                                                <input type="hidden" name="total_due_amount_for_patient[]" value="{{$total_operative_due_amount_for_patient}}" />
                                                <input type="hidden" name="patient_total_charge_for_incentive[]" value="{{$operative_patient_total_charge_for_incentive}}" />
                                                <input type="hidden" name="doctor_incentive_amount_for_patient[]" value="{{$doctor_operative_incentive_amount_for_patient}}" />
                                                <input type="hidden" name="patientPercent[]" value="{{$operativePatientPercent}}" />
                                                <input type="hidden" name="patientShare[]" value="{{$operativePatientShare}}" />
                                                <input type="hidden" name="settlePatientShare[]" value="{{$operativeSettlePatientShare}}" />
                                                <input type="hidden" name="patientSettlementStatus[]" value="{{$settlementStatus}}" />
                                                <input type="hidden" name="patientType[]" value="operative" checked />
                                                <?php }?>
                                            </td>
                                        </tr>
                                        <?php } }?>
                                        @endforeach
                                        <?php }?>
                                    </tbody>
                                    
                                </table>
                                
                            </div>
                            
                            <br>
                            <?php 
                                if($post_data['doctor_id']){
                                    if($module=='ipd')
                                    {
                            ?>
                            <div class="form-group row" style="margin-right:1px; padding:1px">
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Hospital Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_hospital_charge_after_discount)}}.00</strong>
                                    <input type="hidden" name="total_hospital" value="{{$total_hospital_charge_after_discount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Pharmacy Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_pharmacy_charge_after_discount)}}.00</strong>
                                    <input type="hidden" name="total_pharmacy" value="{{$total_pharmacy_charge_after_discount}}">
                                </div>
                                <!-- <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Implant Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_implant_charge_after_discount)}}.00</strong>
                                    <input type="hidden" name="total_implant" value="{{$total_implant_charge_after_discount}}">
                                </div> -->
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Total Bill
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_patient_bill_amt)}}.00</strong>
                                    <input type="hidden" name="total_bill" value="{{$total_patient_bill_amt}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Amount Received
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_paid_amount)}}.00</strong>
                                    <input type="hidden" name="total_paid" value="{{$total_paid_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    TDS Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_tds_amount)}}.00</strong>
                                    <input type="hidden" name="total_tds" value="{{$total_tds_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Write Off Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($totalWriteOff)}}.00</strong>
                                    <input type="hidden" name="total_write_off" value="{{$totalWriteOff}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Refund Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_refund_amount)}}.00</strong>
                                    <input type="hidden" name="total_refund" value="{{$total_refund_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Due Amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_due_amount)}}.00</strong>
                                    <input type="hidden" name="total_outstanding" value="{{$total_due_amount}}">
                                </div>
                                <!-- <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Net Collection Amt
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_patient_total_charge_for_incentive)}}.00</strong>
                                    <input type="hidden" name="total_net_collection" value="{{$total_patient_total_charge_for_incentive}}">
                                </div> -->
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Net Incentive Bill after Deductions
                                </div>
                                <?php $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);;?>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <strong style="float:right;">{{number_format($total_patient_net_incentive_bill_after_deduction - $doctor->current_salary)}}.00</strong> -->
                                    <strong style="float:right;">{{number_format($total_patient_total_charge_for_incentive - $doctor->current_salary)}}.00</strong>
                                    
                                    <input type="hidden" name="total_net_collection" value="{{$total_patient_total_charge_for_incentive - $doctor->current_salary}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <strong>General Patient Share</strong>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        <?php 
                                            
                                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                                            $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                                            $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                                            $doctor->personal_incentive_percent;
                                        ?>
                                        {{number_format($doctor_incentive_amount)}}.00  
                                    </strong>
                                    <input type="hidden" name="net_incentive" value="{{$doctor_incentive_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Janhit Share
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_free_patient_total_charge_for_incentive)}}.00</strong>
                                    <input type="hidden" name="net_janhit_incentive" value="{{$total_free_patient_total_charge_for_incentive + $total_free_personal_patient_total_charge_for_incentive}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Personal Janhit Share
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($total_free_personal_patient_total_charge_for_incentive)}}.00</strong>
                                    <input type="hidden" name="net_perosnal_janhit_incentive" value="{{$total_free_personal_patient_total_charge_for_incentive}}">
                                </div>
                                
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Personal Patient Share
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($totalPersonalIncAmount)}}.00
                                    </strong>
                                    <input type="hidden" name="total_personal_incentive" value="{{$totalPersonalIncAmount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Interdept referral Share
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($totalInterDeptIncAmount)}}.00
                                    </strong>
                                    <input type="hidden" name="total_inter_department_incentive" value="{{$totalInterDeptIncAmount}}">
                                </div>
                                
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <strong>Total Share</strong>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <!-- old condition modify by sandeep pandey 09/06/2025 -->
                                    <!-- @php $total_incentive_amount = $doctor_incentive_amount + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalSettleInterDeptIncAmt; @endphp -->
                                     <!-- {{$doctor_incentive_amount }} +{{$total_free_patient_total_charge_for_incentive }} + {{$totalPersonalIncAmount}} + {{$totalInterDeptIncAmount}} -->
                                     @php $total_incentive_amount = $doctor_incentive_amount + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalInterDeptIncAmount; @endphp
                                    <strong style="float:right;">{{number_format($total_incentive_amount)}}.00</strong>
                                    <input type="hidden" name="total_incentive" value="{{$total_incentive_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Original Share amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($doctor_incentive_amount)}}.00
                                    </strong>
                                    <input type="hidden" name="original_share_amount" value="{{$doctor_incentive_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <strong>Settled Share</strong>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        <?php 
                                            $doctor = get_member_selected_rows_by_member_code($post_data['doctor_id']);
                                            $settle_doctor_incentive_amount = ($settle_total_patient_total_charge_for_incentive*$doctor->incentive_percent)/100;
                                            $settle_doctor_incentive_amount = ($settle_doctor_incentive_amount>0) ? $settle_doctor_incentive_amount : 0;
                                            $doctor->personal_incentive_percent;
                                        ?>
                                        <span style="color:#fff">{{number_format($settle_doctor_incentive_amount)}}.00 :: </span>
                                          <span class="settle_share_total_percent" 

                                            data-original="{{ $settle_total_patient_share }}">

                                            {{ number_format($settle_total_patient_share) }}.00

                                        </span>
                                         
                                    </strong>
                                    <input type="hidden" name="settle_admitted_incentive" value="{{$settle_total_patient_share}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <strong>Settled personal Share</strong>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($totalSettlePersonalIncAmt)}}.00
                                    </strong>
                                    <input type="hidden" name="settle_personal_incentive" value="{{$totalSettlePersonalIncAmt}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <strong>Inter Department Surgical Share</strong>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($totalOperativeShare)}}.00
                                    </strong>
                                    <input type="hidden" name="total_operative_share" value="{{$totalOperativeShare}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Settled Interdept share
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">
                                        {{number_format($totalSettleInterDeptIncAmt)}}.00
                                    </strong>
                                    <input type="hidden" name="settle_inter_department_incentive" value="{{$totalSettleInterDeptIncAmt}}">
                                </div>
                                
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Payable amount
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    @php $total_settle_incentive_amount = $settle_total_patient_share + $settle_total_free_patient_total_charge_for_incentive + $total_free_personal_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt + $totalOperativeShare; @endphp
                                    <strong style="float:right;"  
                                        class="total_settle_incentive" 
                                        data-original="{{ $total_settle_incentive_amount }}">
                                        {{ number_format($total_settle_incentive_amount) }}.00
                                    </strong>
                                    <input type="hidden" name="total_settle_incentive" value="{{$total_settle_incentive_amount}}">
                                </div>
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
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
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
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
                                                <input type="checkbox" name="uhid[]" value="{{$consult->uhid}}" checked />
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
                                <label class="col-lg-7 col-md-7 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    Doctor Commission
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <strong style="float:right;">{{number_format($totalOpdCommissionAmount)}}.00</strong>
                                </div>
                            </div>
                        <?php } } } if($post_data['doctor_type']=='all' && $post_data['doctor_id']){?>
                            <br><br>
                            <div class="form-group row">
                                <input type="hidden" name="incentiveModule" value="ipd">
                                <label class="col-lg-10 col-md-10 control-label">	  </label>
                                @if($operativeFlag==1)
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="accept">Accept</button>
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="reject">Reject</button>
                                </div>
                                @else
                                <div class="col-lg-2 col-md-2">
                                    <small class="text-danger fw-bold">Operative Patient Commission amount Is not Calculated Yet. Kindly Complete All operative Patient Comission.</small>
                                </div>
                            @endif
                            </div>
                            <?php }?>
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


<script>
document.addEventListener("input", function(e) {
    if (e.target.classList.contains("ot-percent")) {
        let percent = parseFloat(e.target.value) || 0;
        let share = parseFloat(e.target.dataset.share) || 0;
        // ensure percent is between 0 and 100
        if (percent < 0) percent = 0;
        if (percent > 100) percent = 100;
        e.target.value = percent; // update input if corrected
        // calculate commission
        let commission = share - (share * percent / 100);
        // calculate remaining (net incentive)
        let remaining = (share - commission).toFixed(2);
        let otRemaining = share - remaining;
        // update incentive field in same row
        let row = e.target.closest("tr");
        let incentiveInput = row.querySelector(".doctor-incentive");
        if (incentiveInput) {
            incentiveInput.value = remaining;
        }
        let otIncentiveInput = row.querySelector(".ot-incentive");
        if (otIncentiveInput) {
            otIncentiveInput.value = otRemaining;
        }
        updateTotals();
    }
});

// function to recalc and update total remaining
function updateTotals() {
    // get original totals from HTML (remove commas)
    let totalIncentive = parseFloat(
        document.querySelector(".total_settle_incentive")?.getAttribute("data-original") ||
        document.querySelector(".total_settle_incentive")?.textContent.replace(/,/g, "")
    ) || 0;

    let totalPatientShare = parseFloat(
        document.querySelector(".sttle_share_total_percent")?.getAttribute("data-original") ||
        document.querySelector(".sttle_share_total_percent")?.textContent.replace(/,/g, "")
    ) || 0;
    let totalCommission = 0;

    // loop through all percent inputs
    document.querySelectorAll(".ot-percent").forEach(input => {
        let percent = parseFloat(input.value) || 0;
        let share = parseFloat(input.dataset.share) || 0;
        totalCommission += share - (share * percent / 100);
    });
    // calculate new values
    let newIncentive = (totalIncentive - totalCommission).toFixed(2);
    let newPatientShare = (totalPatientShare - totalCommission).toFixed(2);
    // update spans
    let incentiveSpan = document.querySelector(".total_settle_incentive");
    let patientShareSpan = document.querySelector(".sttle_share_total_percent");
    if (incentiveSpan) incentiveSpan.textContent = newIncentive;
    if (patientShareSpan) patientShareSpan.textContent = newPatientShare;
}
</script>
@endsection()
