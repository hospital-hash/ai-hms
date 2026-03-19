@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'IPD Service Receipt')
<?php $qr_code_path =  url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <tbody>        
            <tr>
                
                <td width="20%" >Date<td>
                <td width="30%" >: {{@$result->created_at}}<td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: {{@$result->member_code}}<td>
                <td width="20%">IPID<td>
                <td width="30%">: {{@$result->ip_id}}<td>
            </tr>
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
            <tr>
                <td width="25%">Patient <td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->title.' '.ucwords(@get_patient_by_patient_code($result->member_code)->first_name.' '.@get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{@$age}}/ {{@get_gender_by_id($result->gender)->name}}<td>
            </tr>
            <tr>
                <td width="25%">Mobile Number <td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->mobile}}<td>
                <td width="25%">Guardian Name<td>
                <td width="25%">: {{@get_patient_by_patient_code($result->member_code)->guardian_name}}<td>
            </tr>
            <tr>
                <td width="25%">Company<td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                <td width="25%">Ward/Bed<td>
                <td width="25%">: {{get_sub_ward_by_id($result->sub_ward_id)->name}}/ {{get_bed_by_id($result->bed_id)->bed_number}}<td>
            </tr>
            <tr>
                <td width="25%">Doctor<td>
                <td width="25%">: Dr.  {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
                <td width="25%">Department/ Unit<td>
                <td width="25%">:{{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}} <td>
            </tr>    
            <tr>
                <td width="25%">Address<td>
                <td width="25%">: {{$result->local_address}}<td>
                <td width="25%">Request No.<td>
                <td width="25%">: {{$page_data['ipd_service']->request_id}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <tr>
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;">Billing Head</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Service Head</td> -->
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Services</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Services Date</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Doctor</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Charge</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Quantity</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Net Amount</td>
        </tr>
        <?php 
            $total_charge = 0;
            foreach($page_data['ipd_services_cart'] as $ipd_service_cart){
                $total_charge += $ipd_service_cart->ipd_service_charge;
            
        ?>
        <tr>
            <!-- <td style="border-right: 1px solid;">{{get_billing_head(@$ipd_service_cart->billing_head_id)->name}}</td>
            <td style="border-right: 1px solid;">{{get_service_head(@$ipd_service_cart->service_head_id)->name}}</td> -->
            <td style="border-right: 1px solid;">{{get_service_master_code(@$ipd_service_cart->service_master_id)->service_name}}</td>
            <td style="border-right: 1px solid;">{{ @$ipd_service_cart->created_at }}</td>
            <td style="border-right: 1px solid;">Dr. 
            {{ucwords(@get_member_by_code($ipd_service_cart->doctor_code)->first_name.' '.get_member_by_code($ipd_service_cart->doctor_code)->middle_name.' '.get_member_by_code($ipd_service_cart->doctor_code)->last_name)}}
                
            </td>
            <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$ipd_service_cart->service_charge) }}.00</span></td>
            <td style="border-right: 1px solid;">{{ @$ipd_service_cart->qunatity }}</td>
            <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$ipd_service_cart->ipd_service_charge) }}.00</span></td>
        </tr>
        <?php }?>
        <tr>
            <td colspan="4" style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"></td>
            <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;">Total Amount</td>
            <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"><span style="float:right">{{number_format(@$total_charge)}}.00</span></td>
        </tr>
      
        <tr>
            <td colspan="2">Operator: {{ucfirst($page_data['ipd_service']->user_name)}}</td>
            <td colspan="2" style="float:right;"><strong>Print Date: {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </table>
@endsection()