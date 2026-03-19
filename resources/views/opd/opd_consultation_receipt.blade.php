<!DOCTYPE html>
<html>
<style>
    body
    {
        font-size:12px;
    }
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
<body>
    <div style="margin: 90px 0px 0px 0px;">
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
            <tbody>        
                <tr>
                    <td width="20%" >Bill No<td>
                    <td width="30%" >: {{@$result->bill_no}}<td>
                    <td width="20%" >Date<td>
                    <td width="30%" >: {{@$result->timestamp}}<td>
                </tr>
                <tr>
                    <td width="20%">UHID<td>
                    <td width="30%">: {{@$result->member_code}}<td>
                    <td width="20%">Receipt No.<td>
                    <td width="30%">: N/A<td>
                </tr>
                <tr>
                    <td width="25%">OPID<td>
                    <td width="25%">: {{@$result->op_id}}<td>
                    <td width="25%">Department/ Unit<td>
                    <td width="25%">: 
                    {{ucfirst(@get_hospital_sub_department_by_id(@$result->department_id)->name)}}/
                    {{@get_doctor_unit_by_id(@$result->doctor_unit_id)->unit_name}}    
                    <td>
                </tr>
                <tr>
                    <td width="25%">Patient <td>
                    <td width="25%">: {{ucwords(get_patient_by_patient_code(@$result->member_code)->first_name.' '.get_patient_by_patient_code(@$result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}<td>
                    <td width="25%">Doctor<td>
                    <td width="25%">: {{ucwords(get_member_by_code(@$result->doctor_id)->first_name.' '.get_member_by_code(@$result->doctor_id)->middle_name.' '.get_member_by_code(@$result->doctor_id)->last_name)}}<td>
                </tr>
                <tr>
                    <td width="25%">Age/Gender<td>
                    <td width="25%">: {{@$result->age}} Year/ {{get_gender_by_id(@$result->gender)->name}}<td>
                    <td width="25%"><td>
                    <td width="25%"><td>
                </tr>
                <tr>
                    <td width="25%">Mobile<td>
                    <td width="25%">: {{@$result->mobile}}<td>
                    <td width="25%"><td>
                    <td width="25%"><td>
                </tr>
                <tr>
                    <td width="25%">Company<td>
                    <td width="25%">: {{get_company_by_id(@$result->company_id)->credit_compay}}<td>
                    <td width="25%"><td>
                    <td width="25%"><td>
                </tr>
                <tr>
                    <td width="25%">Referred Type<td>
                    <td width="25%">: {{@get_referral_types($result->referred_type_id)->name}}<td>
                    <td width="25%">Referred By<td>
                    <td width="25%">: {{@get_referral_by_masters($result->referred_by_id)->name}}<td>
                </tr>
                <tr>
                    <td width="25%">Ref Letter No<td>
                    <td width="25%">: {{@$result->ref_letter_no}}<td>
                    <td width="25%">Patient ID Card<td>
                    <td width="25%">: {{@$result->id_card_no}}<td>
                </tr>
                <tr>
                    <td width="25%">Address<td>
                    <td width="25%">: {{@$result->local_address}}<td>
                    <td width="25%">Chief Complain<td>
                    <td width="25%">:{{get_chief_complain_by_id(@$result->chief_complain_id)->name}} <td>
                </tr>
            </tbody>
        </table>
        <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
            <tr>
                <td colspan="2" style="border-right: 1px solid; border-bottom: 2px solid;">CLINICAL DETAILS</td>
                <td style="border-right: 1px solid; border-bottom: 2px solid; width:20%">Advance</td>
            </tr>
            <tr>
                <td rowspan="2" width="30%" style="border-right: 1px solid; height:5%"></td>
                <td></td>
                <td>WEIGHT</td>
            </td>
            <tr>
                <td></td>
                <td>PULSE</td>
            </td>
            <tr>
                <td width="40%" style="border-right: 1px solid; height:10px">PAST MEDICIAL HISTORY INCLUDING ANY REACTIN TO DRUG</td>
                <td></td>
                <td>B.P.</td>
            </tr>
            <tr>
                <td width="40%" style="border-right: 1px solid; height:200px">CLINICAL FINDING</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td width="40%" style="border-right: 1px solid; height:200px">INVESTIGATIONS</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td width="40%" style="border-right: 1px solid; border-bottom: 2px solid; border-top: 2px solid;"> &nbsp;&nbsp;</td>
                <td style="border-bottom: 2px solid; border-top: 2px solid;"></td>
                <td style="border-bottom: 2px solid; border-top: 2px solid;"></td>
            </tr>
            <tr>
                <td colspan="2" style="border-right: 1px solid; border-bottom: 2px solid;">
                    <table border="0" cellspacing="0">
                        <tr>
                            <td>Emergency Visit Charge</td>
                            <td>: {{$result->consultation_fee}}</td>
                            <td>Status</td>
                            <td>: Paid</td>
                        </tr>
                    
                        <tr>
                            <td>Total Amount</td>
                            <td>:{{$result->consultation_fee}}</td>
                            <td>User</td>
                            <td>:N/A</td>
                        </tr>
                        <tr>
                            <td>Paid Amount</td>
                            <td>:{{$result->paid_amount}}</td>
                            <td>Due Amount</td>
                            <td>:{{$result->pending_amount}}</td>
                        </tr>
                    </table>
                </td>
                <td style=" border-bottom: 2px solid;"> 
                    <img src="{{ url(website_setting()->assets.'/qr_code/opd_consultation/'.$result->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;"> 
                <?php 
                    // $class_obj = new numbertowordconvertsconver();
                    // $convert_number = @$result->payable_amt;
                    // echo $class_obj->convert_number($convert_number);
                ?>
                </td>
            </tr>
            <tr>
                <td colspan="3">Note: Please Bring this out patient card on next visit.</td>
            
        </table>
    </div>
</body>
</html>