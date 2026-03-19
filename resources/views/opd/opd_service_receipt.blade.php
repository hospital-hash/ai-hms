@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
<?php error_reporting(0);?>
<style>
    body
    {
        font-size:12px;
    }
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
        <tbody>
            <tr>
                <td >
                    <div class="logo-sec">
                        <img src="{{ url(global_hospital_image())}}"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td>
                    <div class="logo-sec">
                        <img src="{{ url(website_setting()->assets.'/qr_code/opd_services/'.@$opd_services->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tbody>        
            <tr>
                <td width="20%" >Bill No<td>
                <td width="30%" >: {{@$result->appointment_number}}<td>
                <td width="20%" >Date<td>
                <td width="30%" >: {{@$opd_services->created_at}}<td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: {{@$result->member_code}}<td>
                <td width="20%">Receipt No.<td>
                <td width="30%">:{{@$opd_services->receipt_no}}<td>
            </tr>
            <tr>
                <td width="25%">OPID<td>
                <td width="25%">: {{@$result->op_id}}<td>
                <td width="25%">Department/ Unit<td>
                <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                <td>
            </tr>
            <tr>
                <td width="25%">Patient <td>
                <td width="25%">: {{ucwords(@get_patient_by_patient_code($result->member_code)->first_name.' '.@get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
                <td width="25%">Doctor<td>
                <td width="25%">: {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
            </tr>
            <tr>
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{@$result->age}} Year/ {{@get_gender_by_id($result->gender)->name}}<td>
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%">Mobile<td>
                <td width="25%">: {{$result->mobile}}<td>
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%">Company<td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%">Address<td>
                <td width="25%">: {{$result->local_address}}<td>
                <td width="25%"><td>
                <td width="25%"> <td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Billing Head</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Service Head</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Services</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Quantity</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Discount</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Charge</td>
        </tr>
        <?php foreach(@$opd_service_carts as $opd_service_cart){?>
        <tr>
            <td style="border-right: 1px solid;">{{get_billing_head(@$opd_service_cart->billing_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_head(@$opd_service_cart->service_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_master(@$opd_service_cart->service_master_id)->service_name}}</td>
            <td style="border-right: 1px solid;">{{ @$opd_service_cart->qunatity }}</td>
            <td style="border-right: 1px solid;">00</td>
            <td style="border-right: 1px solid;">{{ @$opd_service_cart->opd_service_charge }}</td>
        </tr>
        <?php }?>
        <tr>
            <td colspan="4" style="border-right: 1px solid; border-top: 1px solid;"></td>
            <td style="border-right: 1px solid; border-top: 1px solid;">Total Amount</td>
            <td style="border-right: 1px solid; border-top: 1px solid;">{{@$opd_services->total_amt}}</td>
        </tr>
        <tr>
            <td colspan="4" style="border-right: 1px solid;"></td>
            <td style="border-right: 1px solid;">Discount Amount</td>
            <td style="border-right: 1px solid;"><?php if(@$opd_services->discount_amt){ ?>{{@$opd_services->discount_amt}}<?php }else{echo '0.00';}?></td>
        </tr>
        <tr>
            <td colspan="4" style="border-right: 1px solid;"></td>
            <td style="border-right: 1px solid;">Total Charge</td>
            <td style="border-right: 1px solid;">{{@$opd_services->total_charge}}</td>
        </tr>
        <tr>
            <td colspan="4" style="border-right: 1px solid;"></td>
            <td style="border-right: 1px solid;">Paid Amount</td>
            <td style="border-right: 1px solid;">{{@$opd_services->paid_amt}}</td>
        </tr>
        <tr>
            <td style="border-bottom: 1px solid;">Remarks</td>
            <td style="border-bottom: 1px solid;">{{@$opd_services->remarks}}</td>
            <td colspan="2" style="border-right: 1px solid; border-bottom: 1px solid;"></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid;">Balance Amount</td>
            <td style="border-right: 1px solid; border-bottom: 1px solid;"><?php if(@$opd_services->balance_amt){ ?> {{@$opd_services->balance_amt}}<?php }else{echo '0.00';}?></td>
        </tr>
        
        <tr>
            <td colspan="3" style="border-right: 1px solid; border-bottom: 2px solid;">
               
            </td>
            <td colspan="2" style=" border-bottom: 2px solid; "> In Words(Rs) : 
            {{convertnumberTowords($opd_services->paid_amt)}}
            </td>
            <td style=" border-bottom: 2px solid;"></td>
        </tr>
        <tr>
            <td colspan="2">Operator: {{ucfirst($opd_services->created_by_name)}}</td>
            <td colspan="2" style="float:right;"><strong>Print Date: {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </table>
    @endsection()