@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'OPD Bill')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/opd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Bill No</strong><td>
                <td width="30%" >: {{@$result->appointment_number}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{@$result->created_at}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>UHID</strong><td>
                <td width="30%">: {{@$result->member_code}}<td>
                <td width="20%"><strong>OPID</strong><td>
                <td width="30%">:{{@$result->op_id}}<td>
            </tr>
            <tr>
                <td width="25%"><strong>Age/Gender</strong><td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->no_of_month_or_year.' '.get_patient_by_patient_code($result->member_code)->month_year}}/ {{@get_gender_by_id($result->gender)->name}}<td>
                <td width="25%"><strong>Company</strong><td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                
            </tr>
            <tr>
                <td width="25%"><strong>Department/ Unit</strong><td>
                <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                <td>
                <td width="25%"><strong>Patient</strong> <td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->title.' '.ucwords(@get_patient_by_patient_code($result->member_code)->first_name.' '.@get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
            </tr>
            <tr>
                <td width="25%"><strong>Marital Status</strong><td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}<td>
                <td width="25%"><strong>Doctor</strong><td>
                <td width="25%">: Dr. {{ucwords(@get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
            </tr>
            <tr>
                <td width="25%"><strong>Mobile</strong><td>
                <td width="25%">: {{$result->mobile}}<td>
                <td width="25%"><strong>Address</strong><td>
                <td width="25%">: {{$result->local_address}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%;">
        <tr><td colspan="7" style="border-bottom: 2px solid;"><strong>Service Detail</strong></td></tr>
        <tr>
            <td style=" border-bottom: 2px solid;"><strong>Sr No</strong> </td>
            <td style=" border-bottom: 2px solid;"><strong>Date</strong></td>
            <td style=" border-bottom: 2px solid;"><strong>Code</strong></td>
            <td style=" border-bottom: 2px solid;"><strong>Service</strong></td>
            <td style=" border-bottom: 2px solid;"><strong>Doctor</strong></td>
            <td style=" border-bottom: 2px solid;"><strong>Charge</strong></td>
        </tr>
        <tr>
            <td>1</td>
            <td>{{@$result->created_at}}</td>
            <td></td>
            <td>{{get_consultation_type(@$result->consultation_id)->name}}</td>
            <td>Dr. 
            {{ 
                get_member_by_code(@$result->doctor_id)->first_name.' '.
                get_member_by_code(@$result->doctor_id)->middle_name.' '.
                get_member_by_code(@$result->doctor_id)->last_name
            }}
            </td>
            <td>&nbsp;{{@$result->paid_amount}}</td>
        </tr>
        <?php 
            $total_service_charge=$result->paid_amount; $i=1;  $total_cancel_service_charge = 0;
            foreach(@$opd_service_carts as $opd_service_cart){
                $total_service_charge += @$opd_service_cart->opd_service_charge;
        ?>
        <tr>
            <td>{{$i++}}</td>
            <td>{{@$opd_service_cart->created_at}}</td>
            <td>{{ @$opd_service_cart->service_master_id }}</td>
            <td>{{get_service_master_code(@$opd_service_cart->service_master_id)->service_name}}</td>
            <td>Dr. 
            {{ 
                get_member_by_code(@$opd_service_cart->doctor_code)->first_name.' '.
                get_member_by_code(@$opd_service_cart->doctor_code)->middle_name.' '.
                get_member_by_code(@$opd_service_cart->doctor_code)->last_name
            }}
            </td>
            <td>&nbsp;{{@$opd_service_cart->opd_service_charge}}</td>
        </tr>
        <?php  if($opd_service_cart->status==3){
               $total_cancel_service_charge += @$opd_service_cart->opd_service_charge;
        ?>
            <tr>
            <td>{{$i++}}</td>
            <td>{{@$opd_service_cart->updated_at}}</td>
            <td>{{ @$opd_service_cart->service_master_id }}</td>
            <td>{{get_service_master_code(@$opd_service_cart->service_master_id)->service_name}}</td>
            <td>Dr. 
            {{ 
                get_member_by_code(@$opd_service_cart->doctor_code)->first_name.' '.
                get_member_by_code(@$opd_service_cart->doctor_code)->middle_name.' '.
                get_member_by_code(@$opd_service_cart->doctor_code)->last_name
            }}
            </td>
            <td style="border-right: 1px solid;">-{{@$opd_service_cart->opd_service_charge}}</td>
        </tr>
        <?php } } ?>
        <tr>
            <th colspan="4" style="border-top: 2px solid; border-bottom: 2px solid;"></th>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>Total Amount</strong></td>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>{{@$total_service_charge - $total_cancel_service_charge}}</strong></td>
        </tr>
        <tr>
            <td colspan="6">&nbsp;</td>
        </tr>   
    </table>
    <table style=" width:100%;">
        <tr><td colspan="7" style="border-bottom: 2px solid;"><strong>Payments Details</strong></td></tr>
        <tr>
            <td style="border-bottom: 2px solid;"><strong>Sr No</strong> </td>
            <td style="border-bottom: 2px solid;"><strong>Date</strong></td>
            <td style="border-bottom: 2px solid;"><strong>Receipt</strong></td>
            <td style="border-bottom: 2px solid;"><strong>Charge</strong></td>
            <td style="border-bottom: 2px solid;"><strong>Discount</strong></td>
            <td style="border-bottom: 2px solid;"><strong>Paid</strong></td>
            <td style="border-bottom: 2px solid;"><strong>Refund</strong></td>
        </tr>
        <tr>
            <td>1</td>
            <td>{{@$result->created_at}}</td>
            <td>{{@$result->receipt_no}}</td>
            <td>{{@$result->payable_amt}}</td>
            <td>{{@$result->fee_discount}}</td>
            <td>{{@$result->paid_amount}}</td>
            <td>0</td>
        </tr>
        <?php 
            $total_service_total_charge = $result->payable_amt; $j=1;
            $total_service_paid_amt = $result->paid_amount;
            $total_service_dis_amt = $result->fee_discount;
            foreach(@$opd_services as $opd_service){
                $total_service_total_charge += @$opd_service->total_charge;
                $total_service_paid_amt += @$opd_service->paid_amt;
                $total_service_dis_amt += @$opd_service->discount_amt;
        ?>
        <tr>
            <td>{{$j++}}</td>
            <td>{{@$opd_service->created_at}}</td>
            <td>{{ @$opd_service->receipt_no }}</td>
            <td>{{ @$opd_service->total_charge }}</td>
            <td>{{ @$opd_service->discount_amt }}</td>
            <td>{{ @$opd_service->paid_amt }}</td>
            <td>0</td>
        </tr>
        <?php } ?>
        <tr>
            <th colspan="2" style="border-top: 2px solid; border-bottom: 2px solid;"></th>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>Total Amount</strong></td>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>{{@$total_service_total_charge}}</strong></td>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>{{@$total_service_dis_amt}}</strong></td>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>{{@$total_service_paid_amt}}</strong></td>
            <td style="border-top: 2px solid; border-bottom: 2px solid;"><strong>0</strong></td>
        </tr>
        <tr>
            <th colspan="5"></th>
            <th><span style="float:right;">Total Charge :</span></th>
            <th><span style="float:right;">{{@$total_service_total_charge}}</span></th>
        </tr>
        <tr>
            <th colspan="5" ></th>
            <th><span style="float:right;">Discount Amount:</span></th>
            <th><span style="float:right;">{{@$total_service_dis_amt}}</span></th>
        </tr>
        <tr>
            <th colspan="5" ></th>
            <th><span style="float:right;">Paid Amount:</span></th>
           
            <th><span style="float:right;">{{@$total_service_paid_amt}}</span></th>
        </tr>
        <tr>
            <th colspan="5" ></th>
            <th><span style="float:right;">Refund Amount:</span></th>
            <th><span style="float:right;">0.00</span></th>
        </tr> 
        <tr>
            <th><span style="float:left;">Operator:</span> </th>
            <td><span style="float:left;">{{@$result->created_by_name}}</span></td>
            <td></td>
            <td></td>
            <td></td>
            <th><span style="float:right;">Due Amount:</span></th>
            <th><span style="float:right;">0.00</span></th>
        </tr>  
    </table>
@endsection()