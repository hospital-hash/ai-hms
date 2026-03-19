@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Estimate Generator Receipt')
<?php $qr_code_path =  url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <tbody>        
            <tr>
                
                <td width="20%" >Date<td>
                <td width="30%" >: {{@$page_data['ipd_service']->created_at}}<td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: {{@$result->patient_code}}<td>
                <td width="25%">Mobile Number <td>
                <td width="25%">: {{get_patient_by_patient_code($result->patient_code)->mobile}}<td>
            </tr>
            <?php 
                if(get_patient_by_patient_code(@$result->patient_code)->age==Null)
                {
                    $age = @get_patient_by_patient_code(@$result->patient_code)->no_of_month_or_year.' '.@get_patient_by_patient_code(@$result->patient_code)->month_year;
                }
                else
                {
                    $age = get_patient_by_patient_code(@$result->patient_code)->age;
                }
            ?>
            <tr>
                <td width="25%">Patient <td>
                <td width="25%">: {{get_patient_by_patient_code($result->patient_code)->title.' '.ucwords(@get_patient_by_patient_code($result->patient_code)->first_name.' '.@get_patient_by_patient_code($result->patient_code)->middle_name.' '.get_patient_by_patient_code(@$result->patient_code)->last_name)}}<td>
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{@$age}}/ {{@get_gender_by_id($result->gender)->name}}<td>
            </tr>
               
            <tr>
                <td width="25%">Address<td>
                <td width="25%">: {{$result->local_address}}<td>
            </tr>
        </tbody>
    </table>
    <table style="width:100%; border-collapse:collapse; border:1px solid #000000;">
    <tr>
        <td style="border-right: 1px solid; border-bottom: 2px solid;">Particulars </td>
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
        <td style="border-right: 1px solid;">{{ get_service_master_code(@$ipd_service_cart->service_master_id)->service_name ? get_service_master_code(@$ipd_service_cart->service_master_id)->service_name : $ipd_service_cart->service_master_id }} </td>
        <td style="border-right: 1px solid;">
            Dr. {{ ucwords(@get_member_by_code($ipd_service_cart->doctor_code)->first_name.' '.get_member_by_code($ipd_service_cart->doctor_code)->middle_name.' '.get_member_by_code($ipd_service_cart->doctor_code)->last_name) }}
        </td>
        <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$ipd_service_cart->service_charge) }}.00</span></td>
        <td style="border-right: 1px solid;">{{ @$ipd_service_cart->qunatity }}</td>
        <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$ipd_service_cart->ipd_service_charge) }}.00</span></td>
    </tr>
    <?php } ?>

    <!-- Total Amount Row -->
    <tr>
        <td colspan="3" style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"></td>
        <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;">Total Amount</td>
        <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"><span style="float:right">{{ number_format(@$total_charge) }}.00</span></td>
    </tr>

    <!-- Operator and Print Date -->
    <tr>
        <td colspan="2">Operator: {{ ucfirst($page_data['ipd_service']->user_name) }}</td>
        <td colspan="3" style="text-align:right;"><strong>Print Date: {{ date("d-m-Y h:i:s A") }}</strong></td>
    </tr>
</table>

<br>

<!-- Payment & Declaration Section -->
<div style="border:1px solid #000; padding:10px; margin-top:10px;">
    <h4 style="margin:0; text-decoration:underline;">Payment Details</h4>
    <p>
        • Advance Required: ₹ ____________ <br>
        • Mode of Payment: Cash / Card / Online / Insurance
    </p>

    <h4 style="margin:0; text-decoration:underline;">Declaration</h4>
    <p style="margin:0;">
        This is an estimate bill and the actual charges may vary depending upon the treatment, 
        stay duration, investigations, and medicines utilized.
    </p>

    <br>
    <table style="width:100%; border:none; margin-top:10px;">
        <tr>
            <td><strong>Prepared By:</strong> {{ ucfirst($page_data['ipd_service']->user_name) }}</td>
            <td><strong>Authorized By:</strong> ____________________</td>
            <td><strong>Patient/Relative Signature:</strong> ____________________</td>
        </tr>
    </table>
</div>

@endsection()