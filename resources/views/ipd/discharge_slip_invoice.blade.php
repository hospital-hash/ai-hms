@extends('layouts/invoice_master')
@section('title', 'IPD Discharge Invoice')
@section('body_container')
@section('headerTitle','Discharge Slip')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);
$total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();

?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>        
            <tr>
                <td width="25%" >Bill No</td>
                <td width="25%" >: {{$result->discharge_bill_no}}</td>
                <td width="25%" >Date</td>
                <td width="25%" >: {{$result->updated_at}}</td>
            </tr>
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->member_code}}</td>
                <td width="25%">IPID</td>
                <td width="25%">: {{$result->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ucwords($result->first_name.' '.$result->middle_name.' '.$result->last_name)}}</td>
                <td width="25%">Age/ Gender</td>
                <td width="25%">: {{$result->age}}/ {{get_gender_by_id($result->gender)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">: </td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="50%" colspan="3">: {{get_patient_by_patient_code($result->member_code)->local_address}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Name</td>
                <td width="25%">: {{$result->attendant_name}}</td>
                <td width="25%">Attendant's Mobile</td>
                <td width="25%">: {{$result->attendant_mobile}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Address	</td>
                <td width="50%" colspan="3">: {{$result->member_code->attendant_address}}</td>
            </tr>
            <tr>
                <td width="25%">Guardian </td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_of}}</td>
                <td width="25%">Guardian Name</td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_name}}</td>
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}</td>
                <td width="25%">Room/ Bed</td>
                <td width="25%">: {{get_sub_ward_by_id($result->sub_ward_id)->name}} / {{$result->bed_name}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor</td>
                <td width="25%">: {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
                <td width="25%">Department/ Unit</td>
                <td width="25%">: {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor Qualification</td>
                <td width="25%">: </td>
                <td width="25%">Discharge By</td>
                <td width="25%">: {{strtoupper($result->discharge_user_name)}}</td>
                
            </tr>
            <tr>
                <td width="25%">DOA</td>
                <td width="25%">: {{$result->created_at}}</td>
                <td width="25%">DOD</td>
                <td width="25%">: {{($result->status==1)? $discharge_status :date("Y-m-d H:i:s",$result->update_timestamp)}}</td>
            </tr>
            <tr>
                <td width="25%">Religion</td>
                <td width="25%">: {{get_religions_by_id(get_patient_by_patient_code($result->ref_letter_no)->religion_id)->name}}</td>
            </tr>
        </tbody>
    </table>
@endsection()