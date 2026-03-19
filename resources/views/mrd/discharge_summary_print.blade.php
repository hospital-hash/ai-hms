@extends('layouts/invoice_master')
@section('title', "Discharge Summary")
@section('body_container')
@section('headerTitle', 'Discharge Summary')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/mrd/discharge_summary/'.$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
    <?php 
        if($result->type=='ipd')
        {
            $company = get_company_by_id(get_ipd_consultations_by_id($result->opid_ipid)->company_id)->credit_compay;
            $ward = get_sub_ward_by_id(get_ipd_consultations_by_id($result->opid_ipid)->sub_ward_id)->name;
            $bed = get_ipd_consultations_by_id($result->opid_ipid)->bed_name;
            $doctor = get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->first_name.' '.get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->middle_name.' '.get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->last_name;
            $department = get_ipd_consultations_by_id($result->opid_ipid)->department_name;
            $date_of_addmission = get_ipd_consultations_by_id($result->opid_ipid)->created_at;

        }
        if($result->type=='opd')
        {
            $company = get_company_by_id(get_opd_consultations_by_id($result->opid_ipid)->company_id)->credit_compay;
            $ward = '';
            $bed = '';
            $doctor =  get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->first_name.' '.get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->middle_name.' '.get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->last_name;
            $department = get_hospital_sub_department_by_id(get_ipd_consultations_by_id($result->opid_ipid)->department_id)->name;
            $date_of_addmission = get_opd_consultations_by_id($result->opid_ipid)->created_at;
        }
    ?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>        
           
            <tr>
                <td width="25%">UHID {{$result->qr_code}}</td>
                <td width="25%">: {{$result->uhid}}</td>
                <td width="25%">ID</td>
                <td width="25%">: {{$result->opid_ipid}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{
                    get_patient_by_patient_code($result->uhid)->title.' '.
                    get_patient_by_patient_code($result->uhid)->first_name.' '.
                    get_patient_by_patient_code($result->uhid)->middle_name.' '.
                    get_patient_by_patient_code($result->uhid)->last_name
                }}</td>
                <td width="25%">Age /Gender</td>
                <td width="25%">: 
                    {{
                        get_patient_by_patient_code($result->uhid)->age
                    }}/
                    {{
                        get_gender_by_id(get_patient_by_patient_code($result->uhid)->gender_id)->name
                    }}
                </td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{@get_maritals_by_id(get_patient_by_patient_code($result->uhid)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">: {{get_ipd_patient_types_row_by_id(get_ipd_consultation_row_by_ipid($result->opid_ipid)->patient_type)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="25%">: {{@get_patient_by_patient_code($result->uhid)->local_address}} {{get_patient_by_patient_code($result->uhid)->pin_code}}</td>
                <td width="25%">Religion</td>
                <td width="25%">: {{@get_religions_by_id(get_patient_by_patient_code($result->uhid)->religion_id)->name}}</td>
                
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{$company}}</td>
                <td width="25%">Ward/Bed</td>
                <td width="25%">: {{$ward.'/ '.$bed}}</td>
            </tr>
            <tr>
                <td width="25%">Consulting Doctor</td>
                <td width="25%">:Dr. {{$doctor}}</td>
                <td width="25%">Department</td>
                <td width="25%">: {{$department}}</td>
            </tr>
            <tr>
                <td width="25%">Date Of Admission</td>
                <td width="25%">: {{$date_of_addmission}}</td>
                <td width="25%">Date Of Discharge</td>
                <td width="25%">: {{$result->date_of_discharge}}</td>
            </tr>
        </tbody>
    </table>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>       
            @if($result->final_diagnosis)
            <tr>
                <td width="25%"><strong>Final Diagnosis </strong></td>
                <td width="75%">{{$result->final_diagnosis}}</td>
            </tr> 
            @endif
            
            <tr>
                <td width="25%"><strong>Chief Complaints </strong></td>
                <td width="75%">
                @if($result->chief_complain_id)
                    @foreach(get_mrd_chief_complains() as $chief_complain)
                        @if(in_array($chief_complain->id,explode(', ', @$result->chief_complain_id)))
                            {{$chief_complain->name}}<br>
                        @endif
                    @endforeach  
                @endif
                @if($result->chief_complain_text)
                    <?php echo nl2br(htmlentities($result->chief_complain_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            
            
            <tr>
                <td width="25%"><strong>H/O Present Illness</strong></td>
                <td width="75%">
                @if($result->present_complaints_id)
                    @foreach(get_mrd_present_complaints() as $present_complain)
                        @if(in_array($present_complain->id,explode(', ', @$result->present_complaints_id)))
                            {{$present_complain->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->present_complaints_text)
                    <?php  echo nl2br(htmlentities($result->present_complaints_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
           
           
            <tr>
                <td width="25%"><strong>Medical History</strong></td>
                <td width="75%">
                @if($result->medical_history_id)
                @foreach(get_mrd_medical_histories() as $medical_history)
                        @if(in_array($medical_history->id,explode(', ', @$result->medical_history_id)))
                            {{$medical_history->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->medical_history_text)
                    <?php echo nl2br(htmlentities($result->medical_history_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            <tr>
                <td width="25%"><strong>Surgical History</strong></td>
                <td width="75%">
                @if($result->surgical_history_id)
                @foreach(get_mrd_surgical_histories() as $surgical_history)
                        @if(in_array($surgical_history->id,explode(', ', @$result->surgical_history_id)))
                            {{$surgical_history->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->surgical_history_text)
                    <?php echo nl2br(htmlentities($result->surgical_history_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            @if($result->lmp)
            <tr>
                <td width="25%"><strong>L.M.P.</strong></td>
                <td width="75%">
                {{$result->lmp}}
                </td>
            </tr>
            @endif
            @if($result->edd)
            <tr>
                <td width="25%"><strong>EDD</strong></td>
                <td width="75%">
                {{$result->edd}}
                </td>
            </tr>
            @endif
            @if($result->gravida_para)
            <tr>
                <td width="25%"><strong>Gravida/Para</strong></td>
                <td width="75%">
                {{$result->gravida_para}}
                </td>
            </tr>
            @endif
           
            
            <tr>
                <td width="25%"><strong>Family History</strong></td>
                <td width="75%">
                @if($result->family_history_id)
                @foreach(get_mrd_family_histories() as $family_history)
                        @if(in_array($family_history->id,explode(', ', @$result->family_history_id)))
                            {{$family_history->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->family_history_text)
                    <?php echo nl2br(htmlentities($result->family_history_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            @if($result->development_history)
            <tr>
                <td width="25%"><strong>Developemet History</strong></td>
                <td width="75%">
                <?php echo nl2br(htmlentities($result->development_history, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->vaccination_details)
            <tr>
                <td width="25%"><strong>Developemet History</strong></td>
                <td width="75%">
                <?php echo nl2br(htmlentities($result->vaccination_details, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->known_allergies)
            <tr>
                <td width="25%"><strong>Known Allergies</strong></td>
                <td width="75%">
                <?php echo nl2br(htmlentities($result->known_allergies, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->all_other_signficant_location)
            <tr>
                <td width="25%"><strong>Any Other Significant Information</strong></td>
                <td width="75%">
                <?php echo nl2br(htmlentities($result->all_other_signficant_location, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            <tr>
                <td width="25%"><strong>Examination Findings</strong></td>
                <td width="75%">
                @if($result->local_examination_id)
                @foreach(get_mrd_local_examinations() as $localexm)
                        @if(in_array($localexm->id,explode(', ', @$result->local_examination_id)))
                            {{$localexm->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->local_examination_text)
                    <?php echo nl2br(htmlentities($result->local_examination_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            @if($result->operative_note_text)
            <tr>
                <td width="25%"><strong>Operative Note</strong></td>
                <td width="75%">
                    <?php echo nl2br(htmlentities($result->operative_note_text, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->course_during_hopsital_days)
            <tr>
                <td width="25%"><strong>Courses During Hospital Stay</strong></td>
                <td width="75%">
                    <?php echo nl2br(htmlentities($result->course_during_hopsital_days, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            <tr>
                <td width="25%"><strong>Treatment Given</strong></td>
                <td width="75%">
                @if($result->treatment_given_id)
                @foreach(get_mrd_treatment_givens() as $treatment_given)
                        @if(in_array($treatment_given->id,explode(', ', @$result->treatment_given_id)))
                            {{$treatment_given->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->treatment_given_text)
                    <?php echo nl2br(htmlentities($result->treatment_given_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            
            @if($result->investigation)
            <tr>
                <td width="25%"><strong>Investigation</strong></td>
                <td width="75%">
                    <?php echo nl2br(htmlentities($result->investigation, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->operative_details)
            <tr>
                <td width="25%"><strong>Operative Details</strong></td>
                <td width="75%">
                    <?php echo nl2br(htmlentities($result->operative_details, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->radiology_note)
            <tr>
                <td width="25%"><strong>Radiology Notes</strong></td>
                <td width="75%">
                    <?php echo nl2br(htmlentities($result->radiology_note, ENT_QUOTES, 'UTF-8'));?>
                </td>
            </tr>
            @endif
            @if($result->nature_of_discharge)
            <tr>
                <td width="25%"><strong>Nature Of Discharge</strong></td>
                <td width="75%">: {{get_mrd_discharge_types_by_id($result->nature_of_discharge)->name}}</td>
            </tr>
            @endif
            <tr>
                <td width="25%"><strong>Advice On Discharge</strong></td>
                <td width="75%">
                @if($result->advaice_on_discharge_id)
                @foreach(get_mrd_advance_on_discharges() as $adviceDis)
                        @if(in_array($adviceDis->id,explode(', ', @$result->advaice_on_discharge_id)))
                            {{$adviceDis->name}}<br>
                        @endif
                    @endforeach 
                @endif
                @if($result->advaice_on_discharge_text)
                    <?php echo nl2br(htmlentities($result->advaice_on_discharge_text, ENT_QUOTES, 'UTF-8'));?>
                @endif
                </td>
            </tr>
            @if(count($drug_davs)>0)
            <tr>
                <td width="25%"><strong>Drug Advice</strong></td>
                <td width="75%">: </td>
            </tr>
            
            <tr>
                <td colspan="2" width="100%">
                    <table class="table" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Medicine</th>
                                <th scope="col">Advice</th>
                                <th scope="col">Days</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1 @endphp
                            @foreach($drug_davs as $drug_dav)
                            <tr>
                                <th scope="row">{{$i++}}</th>
                                <td align="center">{{$drug_dav->item_name}}</td>
                                <td align="center">{{$drug_dav->drug_adv_name}}</td>
                                <td align="center">{{$drug_dav->duragion_session.'-'.$drug_dav->duragion_time}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif
            @if($result->diet_advice)
            <tr>
                <td width="25%"><strong>Diet Advice</strong></td>
                <td width="75%">: {{$result->diet_advice}}</td>
            </tr>
             @endif
            @if($result->other_information)
            <tr>
                <td width="25%"><strong>Other Information</strong></td>
                <td width="75%">: {{$result->other_information}}</td>
            </tr>
             @endif
            @if($result->follow_up)
            <tr>
                <td width="25%"><strong>Follow Up</strong></td>
                <td width="75%">: {{$result->follow_up}}</td>
            </tr>
             @endif
            @if($result->follow_up_date)
            <tr>
                <td width="25%"><strong>Follow Up Date</strong></td>
                <td width="75%">: {{$result->follow_up_date}}</td>
            </tr>
             @endif
             <tr>
                <td colspan="2" align="center"><strong>In case of emergency contact on 9305100014</strong></td>
            </tr>
            <tr>
                <td><strong>Created By<strong>: {{$result->created_by_name}}
                </td>
                <td style="float:right;"><strong>Signature<strong><br>
                    <strong>Print Date</strong>: <?php echo date("d-m-Y i:s");?>
                </td>
            </tr>
        </tbody>
    </table>
@endsection()