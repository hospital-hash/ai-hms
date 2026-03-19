@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'OPD Package Receipt')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/opd_packages/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Bill No</strong><td>
                <td width="30%" >: {{@$result->bill_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{@$result->created_at}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>UHID</strong><td>
                <td width="30%">: {{@$result->uhid}}<td>
                <td width="20%"><strong>Receipt No.<td>
                <td width="30%">:
                    <?php
                        if(substr($result->receipt_no, 0, 5)=='UMHMR') 
                        {
                            echo $result->receipt_no;
                        }
                    ?>
                <td>
            </tr>
            <tr>
                <td width="25%"><strong>OPID</strong><td>
                <td width="25%">: {{@$result->opid}}<td>
                <td width="25%"><strong>Department/ Unit</strong><td>
                <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                <td>
            </tr>
            <tr>
                <td width="25%"><strong>Patient</strong> <td>
                <td width="25%">: {{get_patient_by_patient_code($result->uhid)->title.' '.ucwords(@get_patient_by_patient_code($result->uhid)->first_name.' '.@get_patient_by_patient_code($result->uhid)->middle_name.' '.get_patient_by_patient_code(@$result->uhid)->last_name)}}<td>
                <!-- <td width="25%"><strong>Doctor</strong><td>
                <td width="25%">: Dr. {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td> -->
            </tr>
            <tr>
                <?php 
                    if(get_patient_by_patient_code(@$result->uhid)->age==Null)
                    {
                        $age = @get_patient_by_patient_code(@$result->uhid)->no_of_month_or_year.' '.@get_patient_by_patient_code(@$result->uhid)->month_year;
                    }
                    else
                    {
                        $age = get_patient_by_patient_code(@$result->uhid)->age;
                    }
                ?>
                <td width="25%"><strong>Age/Gender</strong><td>
                <td width="25%">: {{@$age}}/ {{@get_gender_by_id(get_patient_selected_row_by_patient_code($result->uhid)->gender_id)->name}}<td>
                <td width="25%"><strong>Mobile</strong><td>
                <td width="25%">: {{get_patient_by_patient_code(@$result->uhid)->mobile}}<td>
            </tr>
            <tr>
                <td width="25%"><strong>Company</strong><td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                <td width="25%"><strong>Address</strong><td>
                <td width="25%">: {{get_company_by_id($result->company_id)->address}}<td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td colspan="3" style="border-right: 1px solid; border-left: 1px solid; border-bottom: 2px solid;">Package Name</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Billing Head</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Service Head</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Services</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Quantity</strong></td>
           
        </tr>
        <?php
        
        foreach(@$carts as $cart){?>
        <tr>
            <td colspan="3" style="border-right: 1px solid; border-left: 1px solid;">{{get_mediclaim_define_packages_row_by_id($result->package_head_id)->package_name}}</td>
            <td style="border-right: 1px solid;">{{get_billing_head(get_service_head(@$cart->service_head_id)->billing_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_head(@$cart->service_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_master_code(@$cart->service_master_id)->service_name}}</td>
            <td style="border-right: 1px solid;">1</td>
        </tr>
        <?php }?>
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-left:1px solid; border-top: 1px solid;"></td>
            <td style="border-right: 1px solid; border-top: 1px solid;"><strong>Hospital Amount</strong></td>
            <td style="border-right: 1px solid; border-top: 1px solid;"><span style="float:right">{{number_format(@$result->hospital_amt)}}.00</span></td>
        </tr>
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Implant Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format(@$result->implant_amt)}}.00</span></td>
        </tr>
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Total Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format(@$result->total_amt)}}.00</span></td>
        </tr>
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Discount Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right"><?php if(@$result->discount_amount){ ?>{{number_format(@$result->discount_amount)}}.00<?php }else{echo '0.00';}?></span></td>
        </tr>
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-left:1px solid;"></td>
            <td style="border-right: 1px solid;"><strong>Paid Amount</strong></td>
            <td style="border-right: 1px solid;"><span style="float:right">{{number_format(@$result->paid_amount)}}.00</span></td>
        </tr>
        <tr>
            <td style="border-bottom: 1px solid; border-left:1px solid;"><strong>Remarks</strong></td>
            <td style="border-bottom: 1px solid;">{{@$result->remarks}}</td>
            <td colspan="3" style="border-right: 1px solid; border-bottom: 1px solid;"></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid;"><strong>Balance Amount</strong></td>
            <td style="border-right: 1px solid; border-bottom: 1px solid;"><span style="float:right">{{number_format($result->total_amt - ($result->discount_amount + $result->paid_amount))}}</span></td>
        </tr>
        
        <tr>
            <td colspan="5" style="border-right: 1px solid; border-bottom: 2px solid; border-left:1px solid;">
               
            </td>
            <td colspan="2" style=" border-bottom: 2px solid; "> In Words(Rs) : 
            <strong>{{convertnumberTowords($result->total_amt)}} RUPEES ONLY.</strong>
            </td>
            <!-- <td style=" border-bottom: 2px solid;"></td> -->
        </tr>
        <tr>
            <td colspan="3">Operator: {{ucfirst($result->created_by_name)}}</td>
            <td colspan="4"><strong style="float:right;">Print Date: {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </table>
@endsection()