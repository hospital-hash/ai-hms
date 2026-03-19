@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'OPD Payment Refund Receipt')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/opd_refund/'.@$result_row->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);
    $hospital_transaction = DB::table('hospital_transactions')->where(['uhid'=>$result->member_code,'ipid_opid'=>$result->op_id])->first();

?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" >Date<td>
                <td width="30%" >: {{@$result_row->created_at}}<td>
            </tr>
            <tr>
                <td width="20%" >Bill No<td>
                <td width="30%" >: {{@$opd_services->receipt_no}}<td>
                <td width="20%" >Receipt No<td>
                <td width="30%" >: {{@$result_row->timestamp}}<td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: {{@$result->member_code}}<td>
                <td width="20%">OPID<td>
                <td width="30%">:{{@$result->op_id}}<td>
            </tr>
            <tr>
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->no_of_month_or_year.' '.get_patient_by_patient_code($result->member_code)->month_year}}/ {{@get_gender_by_id($result->gender)->name}}<td>
                <td width="25%">Company<td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                
            </tr>
            <tr>
                <td width="25%">Department/ Unit<td>
                <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                <td>
                <td width="25%">Patient <td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->title.' '.ucwords(@get_patient_by_patient_code($result->member_code)->first_name.' '.@get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
            </tr>
            <tr>
                <td width="25%">Marital Status<td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}<td>
                <td width="25%">Doctor<td>
                <td width="25%">: Dr. {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
            </tr>
            <tr>
                <td width="25%">Mobile<td>
                <td width="25%">: {{$result->mobile}}<td>
                <td width="25%">Address<td>
                <td width="25%">: {{$result->local_address}}<td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr><td colspan="7" style="border-right: 1px solid; border-bottom: 2px solid;">Service Detail</td></tr>
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Sr No</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Date</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Code</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Service</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Doctor</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Charge</strong></td>
        </tr>
        <?php 
            
            $carts = explode(', ', $result_row->cart_service_order_id);
            print_r($carts);
            $total_service_charge=0; $i=1;  $total_cancel_service_charge = 0;
            for($c=0; $c<count($carts); $c++){
                $cart = DB::table('opd_service_carts')->where(['cancellation_order_id'=>$carts[$c]])->first();
        ?>
            <tr>
            <td style="border-right: 1px solid;">{{$i++}}</td>
            <td style="border-right: 1px solid;">{{@$cart->updated_at}}</td>
            <td style="border-right: 1px solid;">{{ @$cart->service_master_id}}</td>
            <td style="border-right: 1px solid;">{{get_service_master_code(@$cart->service_master_id)->service_name}}</td>
            <td style="border-right: 1px solid;">Dr. 
            {{ 
                get_member_by_code(@$cart->doctor_code)->first_name.' '.
                get_member_by_code(@$cart->doctor_code)->middle_name.' '.
                get_member_by_code(@$cart->doctor_code)->last_name
            }}
            </td>
            <td style="border-right: 1px solid;">{{@$cart->opd_service_charge}}</td>
        </tr>
        <?php }  ?>
        <tr>
            <th colspan="4" style="border-right: 1px solid; border-top: 1px solid; border-bottom: 2px solid;"></th>
            <th style="border-right: 1px solid; border-top: 1px solid; border-bottom: 2px solid;">Refund Amount</th>
            <th style="border-right: 1px solid; border-top: 1px solid; border-bottom: 2px solid;">&nbsp;{{$result_row->total_refund_amt}}</th>
        </tr>   
        <tr>
            <th>Operator: </th>
            <td>{{@$result_row->created_by_name}}</td>
            <td></td>
            <th></th>
            <th></th>
            <th></th>
        </tr>  
    </table>
    @endsection()