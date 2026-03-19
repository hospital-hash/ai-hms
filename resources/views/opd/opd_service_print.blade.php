@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Service Receipt')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/opd_services/'.@$opd_services->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Bill No</strong><td>
                <td width="30%" >: {{@$opd_services->timestamp}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{@$opd_services->created_at}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>UHID</strong><td>
                <td width="30%">: {{@$result->member_code}}<td>
                <td width="20%"><strong>Receipt No.<td>
                <td width="30%">: 
                    <?php
                        if(substr($opd_services->receipt_no, 0, 5)=='UMHMR') 
                        {
                            echo $opd_services->receipt_no;
                        }
                    ?>
                <td>
            </tr>
            <tr>
                <td width="25%"><strong>OPID</strong><td>
                <td width="25%">: {{@$result->op_id}}<td>
                <td width="25%"><strong>Department/ Unit</strong><td>
                <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                <td>
            </tr>
            <tr>
                <td width="25%"><strong>Patient</strong> <td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->title.' '.ucwords(@get_patient_by_patient_code($result->member_code)->first_name.' '.@get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
                <td width="25%"><strong>Doctor</strong><td>
                <td width="25%">: Dr. {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
            </tr>
            <tr>
                <?php 
                    if(get_patient_by_patient_code(@$result->member_code)->age==Null)
                    {
                        $age = @get_patient_by_patient_code(@$result->member_code)->no_of_month_or_year.' '.@get_patient_by_patient_code(@$result->member_code)->month_year;
                    }
                    else
                    {
                        $age = get_patient_by_patient_code(@$result->member_code)->age;
                    }
                ?>
                <td width="25%"><strong>Age/Gender</strong><td>
                <td width="25%">: {{@$age}}/ {{@get_gender_by_id($result->gender)->name}}<td>
                <td width="25%"><strong>Outside Doctor</strong><td>
                <td width="25%">: 
                    <?php if(get_opd_consultations_by_id(@$result->op_id)->outside_doctor){?>
                    Dr. {{strtoupper(get_opd_consultations_by_id(@$result->op_id)->outside_doctor)}}
                    <?php }?>
                <td>
            </tr>
            <tr>
                <td width="25%"><strong>Mobile</strong><td>
                <td width="25%">: {{$result->mobile}}<td>
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%"><strong>Company</strong><td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%"><strong>Address</strong><td>
                <td width="25%">: {{$result->local_address}}<td>
                <td width="25%"><td>
                <td width="25%"> <td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-left:1px solid;"><strong>Billing Head</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Service Head</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Services</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Code</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Quantity</strong></td>
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Scheme Discount</strong></td> -->
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Discount</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Charge</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Status</strong></td>
        </tr>
        <?php 
            $service_total_amount = 0; $total_service_discount = 0;
            foreach(@$opd_service_carts as $opd_service_cart){
                $service_total_amount +=  $opd_service_cart->opd_service_charge;
                $total_service_discount += $opd_service_cart->net_discount_amount;
                $companyDetail = DB::table('tpa_masters')->where(['id'=>$result->company_id])->first();
                if($companyDetail->dependent==true)
                {
                    $companyId = $companyDetail->dependent;
                }
                else
                {
                    $companyId = $result->company_id;
                }
                $serviceMaster = DB::table('service_masters')->select('id','sm_code')->where(['sm_code'=>$opd_service_cart->service_master_id])->first();
                $socServiceRow = DB::table('soc_services')->select('code')->where(['company_id'=>$companyId,'billing_head_id'=>$opd_service_cart->billing_head_id,'service_head_id'=>$opd_service_cart->service_head_id,'service_master_id'=>$serviceMaster->id,'ward_id'=>14])->first();
                
        ?>
        <tr>
            <td style="border-right: 1px solid; border-left:1px solid;">{{get_billing_head(@$opd_service_cart->billing_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_head(@$opd_service_cart->service_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_master_code(@$opd_service_cart->service_master_id)->service_name}}</td>
            <td style="border-right: 1px solid;">{{($socServiceRow->code!='') ? $socServiceRow->code : $serviceMaster->sm_code}}</td>
            <td style="border-right: 1px solid;">{{ @$opd_service_cart->qunatity }}</td>
            <!-- <td style="border-right: 1px solid;">{{ @$opd_service_cart->scheme_discount }}</td> -->
            <td style="border-right: 1px solid;">{{ @$opd_service_cart->net_discount_amount }}</td>
            <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$opd_service_cart->opd_service_charge + $opd_service_cart->scheme_discount) }}.00</span></td>
            <td style="border-right: 1px solid;">{{ ($opd_service_cart->cancellation_receipt_no==NULL) ? 'Booked':'Cancelled' }}</td>
        </tr>
        <?php }?>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-top: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid; border-top: 1px solid;"><strong>Total Amount</strong></td>
            <!--<td style="border-right: 1px solid; border-top: 1px solid;"><span style="float:right">{{number_format(@$opd_services->total_amt)}}.00</span></td>-->
            <td style="border-right: 1px solid; border-top: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['all_total_charge'] + $page_data['bill_detail']['total_scheme_discount'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Scheme Discount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['total_scheme_discount'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Discount Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['all_total_discount'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Write of Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['write_off_amount'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>TDS Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['total_bill_tds_amount'])}}.00</span></td>
        </tr>
        
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Total Charge</strong></td>
            <!--<td style"border-right: 1px solid;"><span style="float:right">{{number_format(@$opd_services->total_charge - $opd_services->net_discount_amount)}}.00</span></td>-->
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['total_bill_amount_after_tds'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;">&nbsp;</td>
            <td style="border-right: 1px solid;">&nbsp;</td>
            <td style="border-right: 1px solid;">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Paid Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format($page_data['bill_detail']['all_total_paid_amt'])}}.00</span></td>
        </tr>
        <tr>
            <td colspan="6" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Refund Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">
                <?php  
                    $totalRefundAmount = 0;
                    if($page_data['refund']->status==3)
                    {
                        $totalRefundAmount = $page_data['refund']->total_refund_amt;
                    }
                    
                    echo number_format($totalRefundAmount,2);
                ?>
            </span></td>
        </tr>
        <tr>
            <td style="border-bottom: 1px solid; border-left:1px solid;"><strong>Remarks</strong></td>
            <td style="border-bottom: 1px solid;">{{@$opd_services->remarks}}</td>
            <td colspan="4" style="border-right: 1px solid; border-bottom: 1px solid;"></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid;"><strong>Balance Amount </strong></td>
            <?php 
                $refundAmount = $opd_services->refund_amount;
                $paidAmount = $opd_services->paid_amt - $total_service_discount - $refundAmount;
                $balance_amount = $service_total_amount - $total_service_discount - $paidAmount - $opd_services->refund_amount;
                $new_balance_amount = ($balance_amount < 0) ? 0 : $balance_amount;
            ?>
            <td style="border-right: 1px solid; border-bottom: 1px solid;"><span style="float:right">{{number_format($balance_amount)}}.00</span></td>
        </tr>
        
        
        <tr>
            <td colspan="4" style="border-right: 1px solid; border-bottom: 2px solid; border-left:1px solid;">
               
            </td>
            <td colspan="3" style=" border-bottom: 2px solid; "> In Words(Rs) : 
            <strong>{{convertnumberTowords($page_data['bill_detail']['all_total_paid_amt'])}} RUPEES ONLY.</strong>
            </td>
            <td style=" border-bottom: 2px solid;"></td>
        </tr>
        <tr>
            <td colspan="2">Operator: {{ucfirst($opd_services->created_by_name)}}</td>
            <td colspan="2" style="float:right;"><strong>Print Date: {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </table>
@endsection()