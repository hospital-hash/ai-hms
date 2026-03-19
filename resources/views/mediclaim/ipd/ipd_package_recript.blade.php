@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'IPD Package Receipt')
<?php $qr_code_path =  '';?>
@section('qr_code_path', $qr_code_path)
<?php  error_reporting(0);?>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <tbody>        
            <tr>
                
                <td width="20%" >Date<td>
                <td width="30%" >: {{$page_data['row']['getIpdDetails']->created_at}}<td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: {{$page_data['row']['getIpdDetails']->member_code}}<td>
                <td width="20%">IPID<td>
                <td width="30%">: {{$page_data['row']['getIpdDetails']->ip_id}}<td>
            </tr>
            <?php 
                if(get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->age==Null)
                {
                    $age = @get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->no_of_month_or_year.' '.@get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->month_year;
                }
                else
                {
                    $age = get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->age;
                }
            ?>
            <tr>
                <td width="25%">Patient <td>
                <td width="25%">: {{get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->title.' '.ucwords(@get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->first_name.' '.@get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->middle_name.' '.get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->last_name)}}<td>
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{@$age}}/ {{@get_gender_by_id($page_data['row']['getIpdDetails']->gender)->name}}<td>
            </tr>
            <tr>
                <td width="25%">Mobile Number <td>
                <td width="25%">: {{get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->mobile}}<td>
                <td width="25%">Guardian Name<td>
                <td width="25%">: {{@get_patient_by_patient_code($page_data['row']['getIpdDetails']->member_code)->guardian_name}}<td>
            </tr>
            <tr>
                <td width="25%">Company<td>
                <td width="25%">: {{get_company_by_id($page_data['row']['getIpdDetails']->company_id)->credit_compay}}<td>
                <td width="25%">Ward/Bed<td>
                <td width="25%">: {{get_sub_ward_by_id($page_data['row']['getIpdDetails']->sub_ward_id)->name}}/ {{get_bed_by_id($page_data['row']['getIpdDetails']->bed_id)->bed_number}}<td>
            </tr>
            <tr>
                <td width="25%">Doctor<td>
                <td width="25%">: Dr.  {{ucwords(@get_member_by_code($page_data['row']['getIpdDetails']->doctor_id)->first_name.' '.get_member_by_code($page_data['row']['getIpdDetails']->doctor_id)->middle_name.' '.get_member_by_code($page_data['row']['getIpdDetails']->doctor_id)->last_name)}}<td>
                <td width="25%">Department/ Unit<td>
                <td width="25%">:{{ucfirst(get_hospital_sub_department_by_id($page_data['row']['getIpdDetails']->department_id)->name)}}/
                {{get_doctor_unit_by_id($page_data['row']['getIpdDetails']->doctor_unit_id)->unit_name}} <td>
            </tr>    
            <tr>
                <td width="25%">Address<td>
                <td width="25%">: {{$page_data['row']['getIpdDetails']->local_address}}<td>
                <td width="25%">Request No.<td>
                <td width="25%">: {{$page_data['ipd_service']->request_id}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Date</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Billing Head</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Package Name</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Charge</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Quantity</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">Net Amount</td>
        </tr>
        <?php 
            $total_charge = 0;
            foreach($page_data['row']['getPackageCart'] as $packageCart){
                $total_charge += $packageCart->package_price;
            
        ?>
        <tr>
            <td style="border-right: 1px solid;">{{$packageCart->created_at}}</td>
            <td style="border-right: 1px solid;">{{$packageCart->billing_head_master_name}}</td>
            <td style="border-right: 1px solid;">{{$packageCart->mediclaim_surgical_package_name}}</td>
            
            <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$packageCart->package_price) }}.00</span></td>
            <td style="border-right: 1px solid;">1</td>
            <td style="border-right: 1px solid;"><span style="float:right">{{ number_format(@$packageCart->package_price) }}.00</span></td>
        </tr>
        <?php }?>
        <tr>
            <td colspan="4" style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"></td>
            <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;">Total Amount</td>
            <td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;"><span style="float:right">{{number_format(@$total_charge)}}.00</span></td>
        </tr>
      
        <tr>
            <td colspan="2">Operator: {{ucfirst($page_data['row']->created_by_name)}}</td>
            <td colspan="2" style="float:right;"><strong>Print Date: {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </table>
@endsection()