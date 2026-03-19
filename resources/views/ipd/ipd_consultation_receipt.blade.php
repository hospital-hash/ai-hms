@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'INDOOR PATIENT ADMISSION CARD')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <style>
        body
        {
            font-size:18px;
        }
    </style>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>        
            <!-- <tr>
                <td width="25%" >Bill No<td>
                <td width="25%" >: XXXX<td>
                <td width="25%" >Date<td>
                <td width="25%" >: XXXX<td>
            </tr> -->
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->member_code}}</td>
                <td width="25%">IPID</td>
                <td width="25%">: {{$result->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ucwords(get_patient_selected_row_by_patient_code($result->member_code)->title.' '.get_patient_selected_row_by_patient_code($result->member_code)->first_name.' '.get_patient_selected_row_by_patient_code($result->member_code)->middle_name.' '.get_patient_selected_row_by_patient_code($result->member_code)->last_name)}}</td>
                <td width="25%">Age</td>
                <td width="25%">: {{$result->age}}</td>
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}</td>
                <td width="25%">Gender</td>
                <td width="25%">: {{get_gender_by_id(get_patient_by_patient_code($result->member_code)->gender_id)->name}} </td>
            </tr>
            <tr>
                <td width="25%">Occuption</td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->occupation}}</td>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="25%" colspan="3">: {{get_patient_selected_row_by_patient_code($result->member_code)->local_address}}</td>
                
            </tr>
            <tr>
                <td width="25%">Mobile 1</td>
                <td width="25%">: {{get_patient_selected_row_by_patient_code($result->member_code)->mobile}}</td>
                <td width="25%">Mobile 2</td>
                <td width="25%">: {{$result->other_mobile}}</td>
            </tr>
            <tr>
                <td width="25%">Ref Letter No</td>
                <td width="25%">: {{$result->ref_letter_no}}</td>
                <td width="25%">Patient ID Card</td>
                <td width="25%">: {{$result->id_card_no}}</td>
            </tr>
            <tr>
                <td width="25%">Admission Date & Time</td>
                <td width="25%">: {{$result->created_at}}</td>
                <td width="25%">Religion</td>
                <td width="25%">: {{get_religions_by_id(get_patient_by_patient_code($result->member_code)->religion_id)->name}}</td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tr>
            <td width="25%">Admitting Doctor</td>
            <td width="25%">: {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
            <td width="25%">Department/Unit</td>
            <td width="25%">: 
                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}
            </td>
        </tr>
        <tr>
            <td width="25%" style="border-bottom: 2px solid;">Ward/Bed</td>
            <td width="25%" style="border-bottom: 2px solid;">: {{get_sub_ward_by_id($result->sub_ward_id)->name}}/ {{get_bed_by_id($result->bed_id)->bed_number}}</td>
            <td width="25%" style="border-bottom: 2px solid;">Treating Doctor</td>
            <td width="25%" style="border-bottom: 2px solid;">: {{ucwords(get_member_by_code($result->treating_doctor_id)->first_name.' '.get_member_by_code($result->treating_doctor_id)->middle_name.' '.get_member_by_code($result->treating_doctor_id)->last_name)}}</td>
        </tr>
        <tr>
            <td colspan="4"><b><u>Attendant Details:</u></b></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td width="25%">Attendant Name</td>
            <td width="25%">: {{$result->attendant_name}}</td>
            <td width="25%">Guardian Name</td>
            <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_name}}</td>
        </tr>
        <tr>
            <td width="25%">Attendant Mobile</td>
            <td width="25%">: {{@$result->attendant_mobile}}</td>
            <td width="25%">Attendant Email</td>
            <td width="25%">: {{@$result->attendant_email}}</td>
        </tr>
        <tr>
            <td width="25%" style="border-bottom: 2px solid;">Attendant Address</td>
            <td width="25%" colspan="3" style="border-bottom: 2px solid;">: {{$result->attendant_address}}</td>
        </tr>
        <tr>
            <td colspan="4"style="border-bottom: 2px solid;"><br></td>
        </tr>
        <tr>
            <td colspan="4"><b><u>Package Details:</u></b></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td width="25%">Package Name</td>
            <td width="25%">: {{$result->package_status}}</td>
            <td width="25%">Type</td>
            <td width="25%">: {{get_ipd_patient_types_row_by_id($result->patient_type)->name}}</td>
        </tr>
        <tr>
            <td width="25%">Provisional Diagnosis</td>
            <td width="25%">: {{get_ipd_provisional_diagnoses_row_by_id($result->provisional_diagnosis)->name}}</td>
            <td width="25%"></td>
            <td width="25%"></td>
        </tr>
        <tr>
            <td colspan="4"style="border-bottom: 2px solid;"><br></td>
        </tr>
        <tr>
            <td colspan="4"><b><u>ID Details:</u></b></td>
    </tr>
    <tr>
    <td><strong>Beneficiary Name:</strong></td>
    <td> width="25%">: {{ $patient->beneficiary_name ?? $patient->name }}</td>
</tr>
<tr>
    <td><strong>ID Card No:</strong></td>
    <td>{{ $patient->id_card_no }}</td>
</tr>
<tr>
    <td><strong>ABHA ID:</strong></td>
    <td>{{ $patient->abha_id }}</td>
</tr>


        <tr>
            <td colspan="4"style="border-bottom: 3px solid;"><br></td>
        </tr>
        <tr>
            <td colspan="4"><b><u><span style="font-size:15px;">CONSENT BY PATIENT/RELATIVE(ALL CASES)</span></u></b></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td colspan="4"  height="10%">I__________________________________________________________________________ hereby consent to undergo any necessary operation under any type of anaesthesia, the nature effects complications and dangers have been duty explained to me and I have fully understood them,I understood an assurance has not been given that operation will be performed by a particular surgeon.</td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td colspan="2"  height="15%">Signature of Guardian/Relative</td>
            <td colspan="2"  height="15%">Signature of Patient</td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td colspan="4"><br></td>
        </tr>
        <tr>
            <td colspan="2"  height="15%">User Name: {{$result->user_name}}</td>
            <td colspan="2"  height="15%">SIGNATURE OF EMO / ADMITTING OFFICER :</td>
        </tr>
    </table>
@endsection()