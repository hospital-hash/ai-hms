<?php error_reporting(0);?>
<?php 
    $gender = get_gender_by_id(get_patient_by_patient_code($result_row->uhid)->gender_id)->name;
    if($result_row->service_type=='IPD')
    {
        
        $ward = get_sub_ward_by_id(get_ipd_consultations_by_id($result_row->ipid_opid)->sub_ward_id)->name;
        $bed = get_ipd_consultations_by_id($result_row->ipid_opid)->bed_name;
        $doctor_code = get_ipd_consultations_by_id($result_row->ipid_opid)->doctor_id;
        $doctor_name = get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name;
        $department_id = get_ipd_consultations_by_id($result_row->ipid_opid)->department_id;
        $department = get_ipd_consultations_by_id($result_row->ipid_opid)->department_name;
        $age = get_ipd_consultations_by_id($result_row->ipid_opid)->age;
    }
    if($result_row->service_type=='OPD')
    {
        $ward = 'OPD Ward';
        $bed = '';
        $doctor_code = get_opd_consultation_row_by_opid($result_row->ipid_opid)->doctor_id;
        $doctor_name = get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name;
        $department_id = get_opd_consultation_row_by_opid($result_row->ipid_opid)->department_id;
        $department = get_hospital_sub_department_by_id(get_opd_consultation_row_by_opid($result_row->ipid_opid)->department_id)->name;
        $age = get_opd_consultation_row_by_opid($result_row->ipid_opid)->age;
    }

?>
<!DOCTYPE html>
<html>
<style>
    body
    {
        font-size:15px;
        margin-left:50px;
        margin-right:50px;
    }
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
<style>
    thead { display: table-header-group; }
    tfoot { display: table-footer-group; }
    tfoot>tr {height:20mm;}
    tfoot div {position:fixed;bottom:0;}
    /* body
    {
        font-size:10px;
    } */
    table
    {
        width:100%;
    }
</style>
<head>
	<meta charset="utf-8" />
	<title>Diagnosis || Print Report Authorized</title>
</head>
<body>
<table>
        <thead>
           <tr>
                <td colspan="4"><br><br><br><br><br></td>
           <tr>
            <tr>
                <td align="center" colspan="4" style="border-top:1px solid #000000;">
                    <strong style="font-size:20px;">DEPARTMENT OF RADIOLOGY</strong>
                </td>
            </tr>
            <tr>
                <td nowrap width="25%" style="border-top:1px solid #000000;"><strong>UHID</strong></td>
                <td nowrap width="25%" style="border-top:1px solid #000000;">: {{@$result->uhid}}</td>
                <td nowrap width="25%" style="border-top:1px solid #000000;"><strong>ID</strong></td>
                <td nowrap width="25%" style="border-top:1px solid #000000;">: {{@$result->ipid_opid}}</td>
            </tr>
            <tr>
                <td nowrap width="25%" ><strong>Patient</strong></td>
                <td nowrap width="25%" >: {{@$result->patient_name}}</td>
                <td nowrap width="25%" ><strong>Age/ Gender</strong></td>
                <td nowrap width="25%" >: {{$age.'/ '. $gender}}</td>
            </tr>
            <tr>
                <td nowrap width="25%"><strong>Doctor</strong></td>
                <td nowrap width="25%">: Dr. {{$doctor_name}}</td>
                <td nowrap width="25%"><strong>Department/Unit</strong></td>
                <td nowrap width="25%">: {{$department}}</td>
            </tr>
            
            <tr>
                <td nowrap width="25%"><strong>Execution Date</strong></td>
                <td nowrap width="25%">: {{$result->updated_at}}</td>
                <td nowrap width="25%"><strong>Ward/Bed</strong></td>
                <td nowrap width="25%">: {{$ward.'/ '.$bed}}</td>
            </tr>
            <tr>
                <td nowrap width="25%"><strong>Request No</strong></td>
                <td nowrap width="25%">: {{$result->request_id}}</td>
                <td nowrap width="25%"><strong>Request Date</strong></td>
                <td nowrap width="25%">: {{$result->created_at}}</td>
            </tr>
            <tr>
                <td style="border-top:1px solid #000000;" colspan="4"><br></td>
            </tr>
           
        </thead>
        <tbody>    
            <tr>
                <td colspan="4" align="center">
                    <span style="font-size:25px;"><strong>{{$result->template_title}}</strong></span>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <strong>Report:</strong><br>
                    {!! $result->template_details !!}
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td ></td>
                <td align="right" colspan="3">
                <?php if(get_member_by_code($result->authorized_doctor_code)->member_signature){?>
                    <img src="{{url('members/signature/'.get_member_by_code($result->authorized_doctor_code)->member_signature)}}" width="150px">
                <?php } ?>
                <br>
                <strong>Dr. {{$result->authorized_doctor_name}}</strong><br>
                <small>
                {{get_member_detail_by_member_id(get_member_by_code($result->authorized_doctor_code)->id)->last_qualification}}<br>
                {{ucwords(get_designation_master_id(get_member_by_code($result->authorized_doctor_code)->designation_id)->name)}}<br>

                <?php //echo get_hospital_sub_department_by_id(get_member_by_code($result->authorized_doctor_code)->department_id)->name;?>
                {{get_member_detail_by_member_id(get_member_by_code($result->authorized_doctor_code)->id)->reg_no}}</small>
                
                    
                </td>
            </tr>
            <tr>
                <td colspan="4"><br><br><br></td>
            </tr>
            <tr>
                <td colspan="4">
                    <small>
                    <strong>Disclaimer:</strong> It is an online interpretation of medical imaging based on clinical data. All modern machines/procedures have their own limitation. If there is any clinical discrepancy, this investigation may be repeated or reassessed by other tests. Patients identification in online reporting is not established, so in no way can this report be utilized for any medico legal purpose. Any error in typing should be corrected immediately.
                    </small>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
<script>
    window.print();
</script>