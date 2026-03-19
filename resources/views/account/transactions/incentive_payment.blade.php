@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <!-- <label class=" col-lg-2 col-md-2 control-label">Module  </label>
                                        <div class=" col-lg-2 col-md-2">
                                            <select name="module" id="selectModule" class="form-control" required>
                                                <option value="">~~ Select One ~~</option>
                                                <option value="opd" <?php if($post_data['module']=='opd'){echo 'selected';}?>>OPD</option>
                                                <option value="ipd" <?php if($post_data['module']=='ipd'){echo 'selected';}?>>IPD</option>
                                            </select>
                                        </div> -->
                                        <!-- dropdown for opd -->
                                        <!-- <label class="col-lg-2 col-md-2 control-label opdModule">Order Number</label>
                                        <div class="col-lg-2 col-md-2 opdModule">
                                            <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    foreach($page_data['results'] as $result){
                                                        if($result->module=='opd'){
                                                ?>
                                                <option value="{{url('account/transaction/'.$result->uid.'/incentive-payment/'.$result->time_stamps)}}" <?php if(@$page_data['row']->id==$result->id){echo 'selected';}?> >{{$result->receipt_no}}</option>
                                                <?php  } } ?>
                                            </select>
                                        </div> -->
                                        <!-- dropdown for ipd -->
                                        <label class="col-lg-2 col-md-2 control-label ipdModule_XXX">Order Number</label>
                                        <div class="col-lg-2 col-md-2 ipdModule_XXX">
                                            <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    foreach($page_data['results'] as $result){
                                                        if($result->module=='ipd'){
                                                ?>
                                                <option value="{{url('account/transaction/'.$result->uid.'/incentive-payment/'.$result->time_stamps)}}" <?php if(@$page_data['row']->id==$result->id){echo 'selected';}?> >{{$result->receipt_no}}</option>
                                                <?php } } ?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control" value="Dr. {{$page_data['row']->doctor_name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control" value="{{$page_data['row']->created_at}}">
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                        @if($page_data['row'])
                        <?php 
                            foreach(@$page_data['patientIncentive'] as $consult)
                            {
                                if($consult['request_type']=='admitted' && $consult['incentive_status']=='Paid')
                                {
                                        $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                                        $total_paid_amount_for_patient += $consult['totalPatientPaid'];
                                        $total_due_amount_for_patient += $consult['totalOutStanding'];
                                        $patient_total_charge_for_incentive += $patient_charge_for_incentive;
                                }
                                if($consult['request_type']=='operative' && $consult['incentive_status']=='Paid')
                                {
                                        $operative_patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                                        $total_operative_paid_amount_for_patient += $consult['totalPatientPaid'];
                                        $total_operative_due_amount_for_patient += $consult['totalOutStanding'];
                                        $patient_operative_total_charge_for_incentive += $operative_patient_charge_for_incentive;
                                }
                                if($consult['request_type']=='personal' && $consult['incentive_status']=='Paid')
                                {
                                        $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                                        $total_personal_paid_amount_for_patient += $consult['totalPatientPaid'];
                                        $total_personal_due_amount_for_patient += $consult['totalOutStanding'];
                                        $patient_total_charge_for_incentive += $patient_charge_for_incentive;
                                }
                            }
                            $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
                            if($consult['request_type']=='admitted')
                            {
                                $doctor_incentive_amount_for_patient = (($patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                                $doctor_incentive_amount_for_patient = ($doctor_incentive_amount_for_patient>0) ? $doctor_incentive_amount_for_patient : 0;
                            }
                            if($consult['request_type']=='operative')
                            {
                                $operative_doctor_incentive_amount_for_patient = (($patient_operative_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                                $operative_doctor_incentive_amount_for_patient = ($operative_doctor_incentive_amount_for_patient>0) ? $operative_doctor_incentive_amount_for_patient : 0;
                            }

                        ?>

                        <form method="post" 
                        <?php // action="{{url('account/transaction/'.$page_data['row']->uid.'/store-incentive-payment/'.$page_data['row']->time_stamps)}}"?>
                         action="#"
                         class="submit_form" autocomplete="off">
                            @csrf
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
                                            <th nowrap>Sr No	</th>
                                            <th nowrap>UHID	 </th>
                                            <th nowrap>ID </th>   
                                            <th nowrap>Order No </th>
                                            <th nowrap>Doctor </th>
                                            <th nowrap>Patient </th>
                                            <th nowrap>Company </th>
                                        
                                            <th nowrap>Doctor	</th>
                                            <th nowrap>Department	 </th>
                                            <th nowrap>Hospi Bill	 </th>
                                            <th nowrap>Hospi Disnt.	 </th>
                                            <th nowrap>Phar Bill	 </th>
                                            <th nowrap>Phar Disnt.	 </th>
                                            <th nowrap>Impl Bill	 </th>
                                            <th nowrap>Impl Disnt.	 </th>
                                            <th nowrap>Total Bill	 </th>
                                            <th nowrap>Paid Amt	 </th>
                                            <th nowrap>TDS Amt	 </th>
                                            <th nowrap>Write Off	 </th>
                                            <th nowrap>Refund Amt	 </th>
                                            <th nowrap>OutStanding	 </th>
                                            <th nowrap>Incentive Amt</th>
                                            <th nowrap>Free Incentive Amt</th>
                                            <th nowrap>Patient Type </th>
                                            <th nowrap>Company Status </th>
                                            <th nowrap>Total Paid </th>
                                            <th nowrap>Total OutStanding </th>
                                            <th nowrap>Incentive Amt Patient </th>
                                            <th nowrap>Net Incentive Amt </th>
                                            <th nowrap>Patient %</th>
                                            <th nowrap>Patient Share </th>
                                            <th nowrap>Settle Patient Share	 </th>
                                            <th nowrap>New Share Percent </th>
                                            <th nowrap>New Share Amount	 </th>
                                            <th nowrap>OT Percent </th>
                                            <th nowrap>Net Share Amt </th>
                                            <th nowrap>Status </th>
                                            <th nowrap>Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1;  
                                                $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                                $totalConsultOutStandAmt=0; 
                                                foreach(@$page_data['patientIncentive'] as $consult)
                                                {
                                                    $ipdPatient = get_ipd_consultations_selected_row_by_ipid($consult['ipid_opid']);
                                                    $ipdBillDetails = get_ipd_current_ipd_bill_amount_by_ipid_uhid($consult['ipid_opid'],$consult['uhid']);
                                                    $patient_total_charge_for_incentive = 0;$settlePatientShare = $settlePatientPercent = $settleOtherPatientShare = 0;
                                                    $patientPercent = $patientShare = $settlePatientShare = $settlePatientPercent = $newOtherSettleSharePercent = 0;
                                                    if($consult['incentive_status']=='Paid') 
                                                    {
                                                        $total_patient_bill_amt += $consult['totalPatientBill'];
                                                        $total_paid_amount += $consult['totalPatientPaid'];
                                                        $total_write_of_amount += $consult['totalWriteOfAmount'];
                                                        $total_hosptal_charge_after_discount += $consult['hospitalCharge'];
                                                        $total_pharmacy_charge_after_discount += $consult['totalPharmacyChargeAfterDiscount'];
                                                        $total_implant_charge_after_discount += $consult['implantChargeAfterDiscount'];
                                                        $total_tds_amount += $consult['totalTds'];
                                                        $total_refund_amount += $consult['totalRefund'];
                                                        $total_due_amount += $consult['totalOutStanding'];

                                                        // new condition added by sandeep sir 30/04/2025
                                                        $patient_net_incentive_bill_after_deduction = $consult['totalPatientPaid'] + $consult['totalOutStanding'] + $consult['totalTds'] - $patient_implant_charge_for_incentive - $consult['totalRefund'] - $consult['totalWriteOfAmount'];

                                                        $patient_charge_for_incentive = $consult['patient_total_charge_for_incentive'];
                                                        $patient_total_charge_for_incentive += $patient_charge_for_incentive;

                                                        $patientPercent = $consult['patient_percent'];
                                                        $patientShare = $consult['patient_share'];
                                                    }
                                                    if($consult['settlementStatus']==1 && $consult['settle_incentive_status']=='Paid')
                                                    {
                                                        $denominator = $total_paid_amount_for_patient + $total_due_amount_for_patient;
                                                        if ($denominator != 0) {
                                                            $settlePatientPercent = ($consult['totalPatientPaid'] + $consult['totalOutStanding']) / $denominator;
                                                        } else {
                                                            $settlePatientPercent = 0; // or null or handle as needed
                                                        }
                                                         if($consult['request_type']=='admitted')
                                                        {
                                                            $settlePatientShare = $patientShare;//$consult['settle_patient_share'];
                                                        }
                                                    }
                                                    ##### condition for other
                                                    if($consult['settlementStatus']==1)
                                                    {
                                                        
                                                        if($consult['request_type']!='admitted')
                                                        {
                                                            if($consult['settle_patient_share']==0)
                                                            {
                                                                $newOtherSettleSharePercent = ($consult['totalPatientBill'] > 0) ? (($consult['totalPatientPaid'] + $consult['totalTds'] - $consult['totalRefund']) / $consult['totalPatientBill']) : 0;;
                                                         
                                                                $settleOtherPatientShare =  $patientShare * $newOtherSettleSharePercent;
                                                            }
                                                            else
                                                            {
                                                                $settleOtherPatientShare = $consult['settle_patient_share'];
                                                                
                                                            }
                                                        }
                                                    }
                                                    
                                                    
                                                    $total_patient_total_charge_for_incentive += $consult['patient_total_charge_for_incentive'];
                                                    $total_free_patient_total_charge_for_incentive += $consult['free_patient_total_charge_for_incentive'];
                                                    #########################################################
                                                    $totalPersonalIncAmount += $consult['personalIncAmount'];
                                                    $totalSettlePersonalIncAmt += $settleOtherPatientShare;
                                                    $totalInterDeptIncAmount += $consult['interDeptIncAmount'];
                                                    $totalSettleInterDeptIncAmt += $consult['settleInterDeptIncAmount'];

                                                    
                                                    $settle_total_free_patient_total_charge_for_incentive += $consult['settle_free_patient_total_charge_for_incentive'];
                                                    $settle_total_patient_total_charge_for_incentive += $consult['settle_patient_total_charge_for_incentive'];
                                                    $patientPaidTds = $consult['totalPatientPaid'] + $consult['totalTds'];
                                                    $patientTotalBill = $consult['totalPatientBill'] ?? 0;
                                                    $shareDeduction = $newShareAmount = $newSharePercent = 0;

                                                    
                                                    $newSharePercent = $newShareAmount = $shareDeduction = 0;
                                                    if($consult['patient_settlement_status']==1)
                                                    {
                                                        $settlePatientShare = $settlePatientShare;
                                                        $newSharePercent = ($patientTotalBill > 0) ? (($patientPaidTds - $consult['totalRefund']) / $patientTotalBill) : 0;
                                                        $newShareAmount = $settlePatientShare * $newSharePercent;
                                                    }
                                                    else
                                                    {
                                                        $newSharePercent = ($patientTotalBill > 0) ? (($patientPaidTds - $consult['totalRefund']) / $patientTotalBill) : 0;
                                                        $newShareAmount = $settlePatientShare * $newSharePercent;
                                                        $shareDeduction = $patientShare - $newShareAmount;
                                                        $settlePatientShare = $newShareAmount;
                                                    }
                                                    
                                                    $settle_total_patient_share += $newShareAmount ;//($newShareAmount!=0) ? $newShareAmount : $settleOtherPatientShare;
                                                    $total_patient_net_incentive_bill_after_deduction += $patient_net_incentive_bill_after_deduction;

                                                    if($consult['request_type']=='operative')
                                                    {
                                                        $doctor_incentive_amount_for_patient = $operative_doctor_incentive_amount_for_patient;
                                                        $total_due_amount_for_patient = $total_operative_due_amount_for_patient;
                                                        $total_paid_amount_for_patient = $total_operative_paid_amount_for_patient;
                                                    }
                                                    if($consult['request_type']=='admitted')
                                                    {
                                                        $doctor_incentive_amount_for_patient = $doctor_incentive_amount_for_patient;
                                                        $total_due_amount_for_patient = $total_due_amount_for_patient;
                                                        $total_paid_amount_for_patient = $total_paid_amount_for_patient;
                                                    }
                                                    if($consult['request_type']=='personal')
                                                    {
                                                        $doctor_incentive_amount_for_patient = $consult['doctor_incentive_amount_for_patient'];
                                                        $total_due_amount_for_patient = $total_personal_due_amount_for_patient;
                                                        $total_paid_amount_for_patient = $total_personal_paid_amount_for_patient;
                                                    }
                                                  

                                                    $otCommission = DB::table('incentive_ipd_ot_shares')->where(['type'=>'admitted','ipid'=>$consult['ipid_opid'],'status'=>0])->first();
                                                    
                                                    
                                            ?>
                                        <tr>
                                            <td nowrap>{{$i++}}</td>
                                            <td nowrap>{{$consult['uhid']}}</td>
                                            <td nowrap>{{$consult['ipid_opid']}}</td>
                                            <td nowrap>{{$page_data['row']->receipt_no}}</td>
                                            <td nowrap>{{$page_data['row']->doctor_name}}</td>
                                            <td nowrap>{{$ipdPatient->patient_full_name}}</td>
                                            <td nowrap>{{$ipdPatient->company_name}}</td>
                                            <td nowrap>Dr. {{$page_data['row']->doctor_name}} </td>
                                            <td nowrap>{{$consult['department_name']}}</td>
                                            <td nowrap float="left"><strong>{{round($consult['hospitalCharge'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['hospitalDiscount'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalPharmacyCharge'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalPharmacyDiscount'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['implantBill'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['implantDiscount'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalPatientBill'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalPatientPaid'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalTds'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($ipdBillDetails['write_of_amount'])}}.00</strong></td>
                                            
                                            <td nowrap float="left"><strong>{{round($consult['totalRefund'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['totalOutStanding'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['patient_total_charge_for_incentive'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{round($consult['free_patient_total_charge_for_incentive'])}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{$consult['request_type']}}</strong></td>
                                            <td nowrap float="left"><strong>{{$consult['incentive_status']}} - {{$consult['settlementStatus']}}</strong></td>
                                            <td nowrap float="left"><strong> {{$total_paid_amount_for_patient}}  </strong></td>
                                            <td nowrap float="left"><strong>{{$total_due_amount_for_patient}}</strong></td>
                                            <td nowrap float="left"><strong>{{number_format($patient_charge_for_incentive)}}.00</strong></td>
                                            <td nowrap float="left"><strong>NIA: {{number_format($doctor_incentive_amount_for_patient)}}.00</strong></td>
                                            <td nowrap float="left"><strong>{{number_format($patientPercent,2)}}</strong></td>
                                            <td nowrap float="left"><strong>{{number_format($patientShare,2)}}</strong></td>
                                            <td nowrap float="left"><strong>
                                                 
                                                {{ number_format($settlePatientShare != 0 ? $settlePatientShare : ($settleOtherPatientShare ?? 0), 2) }}
                                            </strong></td>
                                            <td nowrap float="left"><strong>
                                                {{-- {{number_format($newSharePercent,2)}} --}}
                                                {{ number_format($newSharePercent != 0 ? $newSharePercent : ($settleOtherPatientShare ?? 0), 2) }}
                                            </strong></td>
                                            <td nowrap float="left">
                                                <strong>
                                                    {{ number_format($newShareAmount != 0 ? $newShareAmount : ($settleOtherPatientShare ?? 0), 2) }}
                                                </strong>

                                            </td>
                                            <?php
                                                // Calculate OT Share based on request type
                                                switch ($consult['request_type']) {
                                                    case 'admitted':
                                                        $OtShare = empty($otCommission->percent)
                                                            ? ($newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare)
                                                            : ($newShareAmount * $otCommission->percent) / 100;

                                                        $netShareAmount += $OtShare;
                                                        break;
                                                    /*
                                                    case 'operative':
                                                        if (empty($otCommission->percent)) {
                                                            $OtShare = $newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare;
                                                        } else {
                                                            $OtShare = $otCommission->patient_share 
                                                                    - (($otCommission->patient_share * $otCommission->percent) / 100);
                                                            $totalOperativeShare += $OtShare;
                                                        }

                                                        $netShareAmount += $OtShare;
                                                        break;
                                                    */
                                                    case 'operative':
                                                        if($otCommission->ot_share>0)
                                                        {
                                                            $OtShare = $otCommission->ot_share;
                                                        }
                                                        else
                                                        {
                                                            $OtShare = $otCommission->patient_share 
                                                                    - (($otCommission->patient_share * $otCommission->percent) / 100);
                                                            
                                                        }
                                                        $totalOperativeShare += $OtShare;
                                                        $netShareAmount += $OtShare;
                                                        break;

                                                    default:
                                                        $OtShare = empty($otCommission->percent)
                                                            ? ($newShareAmount != 0 ? $newShareAmount : $settleOtherPatientShare)
                                                            : ($newShareAmount * $otCommission->percent) / 100;

                                                        $netShareAmount += $OtShare;
                                                        break;
                                                }

                                            ?>
                                            <td nowrap> 
                                            {{($otCommission->percent) ? round($otCommission->percent) : 0}}</td>
                                            <td nowrap>
                                                <strong> {{number_format($OtShare,2)}}</strong>
                                            </td>
                                            <td nowrap>{{($consult['settlementStatus']==1) ? 'Bill Settle' :"Bill Not Settle"}}</td>
                                            <td nowrap>
                                                <?php if($consult['settlementStatus']==1){?>
                                                <input type="hidden" name="opid_ipid[]" value="{{$consult['ipid_opid']}}" />
                                                <input type="hidden" name="cartUuid[]" value="{{$consult['uid']}}" />
                                                <input type="checkbox" checked="checked" disabled />
                                                <?php }else{?>
                                                <input type="checkbox" disabled />
                                                <?php }?>
                                            </td>
                                            </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <br><br>
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Hospital Bill
                                    </div>
                                    <div class="col-lg-2 col-md-2"> 
                                        <!-- <strong style="float:right;">{{number_format($total_hosptal_charge_after_discount)}}.00</strong> -->
                                        <strong style="float:right;">{{number_format($page_data['row']->total_hospital_amt)}}.00</strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Pharmacy Bill
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <!-- <strong style="float:right;">{{number_format($total_pharmacy_charge_after_discount)}}.00</strong> -->
                                        <strong style="float:right;">{{number_format($page_data['row']->total_pharmacy_amt)}}.00</strong>
                                    </div>
                                    <!-- <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Implant Bill
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_implant_charge_after_discount)}}.00</strong>
                                        <strong style="float:right;">{{number_format($page_data['row']->total_implant_amt)}}.00</strong>
                                    </div> -->
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Total Bill
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_patient_bill_amt)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_bill)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Amount received
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_paid_amount)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_paid_amt)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        TDS Amount
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_tds_amount)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_tds_amount)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Write Of Amount 
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_write_of_amount)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_write_off)}}.00</strong> -->
                                    </div>
                                    
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Refund Amount
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_refund_amount)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_refund_amount)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Due Amount
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_due_amount)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_due_amt)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Net Collection Amt
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">{{number_format($total_patient_total_charge_for_incentive)}}.00</strong>
                                        <!-- <strong style="float:right;">{{number_format($page_data['row']->total_net_collection)}}.00</strong> -->
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Net Incentive bill after deductions
                                    </div>
                                    <?php $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);?>
                                    <div class="col-lg-2 col-md-2">
                                        <!-- <strong style="float:right;">{{number_format($total_patient_net_incentive_bill_after_deduction - $doctor->current_salary)}}.00</strong> -->
                                            <strong style="float:right;">{{number_format($page_data['row']->total_net_collection)}}.00</strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        <strong>General Patient Share</strong>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            <?php 
                                            
                                                
                                                $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                                                $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                                                $doctor->personal_incentive_percent;
                                                $persnoalIncentiveAmount = ($doctor_incentive_amount * $doctor->personal_incentive_percent)/100;
                                                $generalPatientShare = $page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive;
                                                $generalPatientShare = max(0, $generalPatientShare);
                                            ?>
                                            <!-- {{number_format($doctor_incentive_amount)}}.00 -->
                                            {{number_format($generalPatientShare)}}.00
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Janhit Share
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                        {{-- {{number_format($total_free_patient_total_charge_for_incentive)}}.00 --}}
                                        @php
                                            $settleJanhitAmount =
                                                ($page_data['row']->other_commission_amount > 0)
                                                    ? round($page_data['row']->other_commission_amount)
                                                    : round($total_free_patient_total_charge_for_incentive);
                                        @endphp
                                        {{number_format($settleJanhitAmount,2)}}
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Personal Patient Share
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($totalPersonalIncAmount)}}.00
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Interdept referral Share
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($totalInterDeptIncAmount)}}.00
                                        </strong>
                                    </div>
                                    
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        <strong>Total Share</strong>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;"> 
                                            <!-- old condition modify by sandeep panday 03/05/2025 -->
                                            <!-- {{number_format($doctor_incentive_amount + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalSettleInterDeptIncAmt)}}.00 -->
                                             <!-- old condition modify by sanddep pandey 06/09/2025 -->
                                            <!-- {{number_format($page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive)}}.00 -->
                                            <!-- old condition modify by sanddep pandey 12/28/2025 -->
                                             {{-- {{number_format($generalPatientShare + $total_free_patient_total_charge_for_incentive + $totalPersonalIncAmount + $totalInterDeptIncAmount)}}.00 --}}
                                             {{number_format($generalPatientShare + $totalPersonalIncAmount + $totalInterDeptIncAmount + $settleJanhitAmount + $totalOperativeShare)}}.00
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Original Share amount
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($generalPatientShare + $settleJanhitAmount + $totalPersonalIncAmount + $totalInterDeptIncAmount + $totalOperativeShare)}}.00
                                            <!-- {{number_format($page_data['row']->total_commission_amount)}}.00 -->
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        <strong>Settled Share  </strong>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            <?php 
                                                $doctor = get_member_selected_rows_by_member_code($page_data['row']->doctor_id);
                                                $settle_doctor_incentive_amount = ($settle_total_patient_total_charge_for_incentive *$doctor->incentive_percent)/100;
                                                $settle_doctor_incentive_amount = ($settle_doctor_incentive_amount>0) ? $settle_doctor_incentive_amount : 0;
                                                $doctor->personal_incentive_percent;
                                            ?>
                                            <!-- {{number_format($settle_doctor_incentive_amount)}}.00 -->
                                             {{number_format($settle_total_patient_share)}}.00
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        <strong>Inter Department Surgical Share</strong>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($totalOperativeShare)}}.00
                                        </strong>
                                   </div>
                                    
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Settled personal Share
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($totalSettlePersonalIncAmt)}}.00
                                        </strong>
                                    </div>
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Settled Interdept share
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($totalSettleInterDeptIncAmt)}}.00
                                        </strong>
                                    </div>
                                    
                                    <label class="col-lg-7 col-md-7 control-label">	  </label>
                                    <div class="col-lg-3 col-md-3">
                                        Payable amount
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <strong style="float:right;">
                                            {{number_format($netShareAmount + $settleJanhitAmount + $totalSettleInterDeptIncAmt)}}.00
                                        </strong>
                                        <strong style="float:right; display:none">{{number_format($settle_total_patient_share + $settle_total_free_patient_total_charge_for_incentive + $totalSettlePersonalIncAmt + $totalSettleInterDeptIncAmt)}}.00</strong>
                                    </div>
                                </div>
                            </div>
                            <!-- <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button> -->
                        </form>
                        @endif()
                    </div>
                </div>
                <div class="card-body ">
                    <!-- <div class="card-body " id="bar-parent5">
                        <form method="post" action="{{url('account/reports/incentive-doctor-payment')}}" autocomplete="off">
                            @csrf
                            <input type="hidden" name="search_from" value="transaction">
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        // @include('search_filters.from_date')
                                        //@include('search_filters.to_date')
                                        //@include('search_filters.doctors')
                                    ?>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-10 col-md-10 control-label">	  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> -->
                    <!-- <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No	 </th>
                                    <th nowrap>Order No	</th>
                                    <th nowrap>Doctor Name </th>
                                    <th nowrap> Incentive Amt </th>
                                    <th nowrap> TDS Amt.	</th>
                                    <th nowrap> Net Incentive Amt </th>
                                    <th nowrap> Payment Mode </th>
                                    <th nowrap> Bank Name </th>
                                    <th nowrap> Check Date </th>
                                    <th nowrap> Check No. </th>
                                    <th nowrap> User </th>
                                    <th nowrap> Create At	</th>
                                    <th nowrap> Action	</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if($results)
                                    {
                                        foreach($results as $result)
                                        {
                                            $net_incentive_amount = $result->total_commission_amount + $result->total_free_patient_commission_amt;
                                            $tds_amount_on_net_incentive = ($net_incentive_amount * $result->tds_percent) /100;
                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>
                                        <a target="_blank" href="{{url('incentive/transaction/'.$result->uid.'/doctor-incentive-invoice/'.$result->time_stamps)}}">{{$result->receipt_no}}</a>
                                    </td>
                                    <td nowrap>{{$result->doctor_name}}</td>
                                    <td nowrap align="right"><strong>{{round($net_incentive_amount)}}.00</strong></td>
                                    <td nowrap align="right"><strong>{{round($tds_amount_on_net_incentive)}}.00</strong></td>
                                    <td nowrap align="right"><strong>{{round($net_incentive_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
                                    <td nowrap >{{$result->payment_mode}}</td>
                                    <td nowrap >{{get_bank_master_by_id($result->bank_id)->name}}</td>
                                    <td nowrap >{{$result->cheque_date}}</td>
                                    <td nowrap >{{$result->check_number}}</td>
                                    <td nowrap>{{$result->account_user_name}}</td>
                                    <td nowrap>{{date('Y-m-d h:i:s',$result->account_time_stmp)}}</td>
                                    <td><a target="_blank"  class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('account/transaction/'.$result->uid.'/account-incentive-voucher/'.$result->time_stamps)}}">Print</a></td>
                                </tr>
                                <?php } ?>
                                <tr>
                                    <td>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td colspan="10"></td>
                                    <td nowrap align="right">Incentive Amount</td>
                                    <td nowrap align="right"><strong>{{number_format($net_incentive_amount)}}.00</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="10"></td>
                                    <td nowrap align="right">TDS Amount</td>
                                    <td nowrap align="right"><strong>{{number_format($tds_amount_on_net_incentive)}}.00</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="10"></td>
                                    <td nowrap align="right">Total Incentive Amount</td>
                                    <td nowrap align="right"><strong>{{number_format($net_incentive_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
                                </tr>
                                <?php }else{?>
                                <tr>
                                    <td colspan="13" align="center">No Data Found!</td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    <br> -->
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
