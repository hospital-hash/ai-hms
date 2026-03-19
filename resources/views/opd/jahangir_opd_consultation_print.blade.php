<style>
    body
    {
        font-size:12px;
    }
   
 @page 
 {
    size: auto;
    margin: 0;
}
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
<?php error_reporting(0); ?>
    <div style="margin:220px 25px 20px 25px;">
    <!--<table class="table" style=" width:100%; cellspacing:0; border:2px solid #000000;">-->
    <!--    <tbody>        -->
    <!--        <tr>-->
    <!--           <td>-->
    <!--                <div class="logo-sec">-->
    <!--                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png"  style="height: 100px; width:100%; align:center;  margin-top: 5px;">-->
    <!--                </div>-->
    <!--            </td> -->
    <!--        </tr>-->
    <!--    </tbody>-->
    <!--</table>-->
    <table class="table" style=" width:100%; cellspacing:0; border:2px solid #000000; margin-top:0px">
        <tbody>        
            
            <tr>
                <td width="20%" >Bill No<td>
                <td width="30%" >: {{@$result->appointment_number}}<td>
                <td width="20%" >Date<td>
                <?php date_default_timezone_set("Asia/Kolkata");   ?>
                <td width="30%" >: {{date("d-m-Y h:i:s A", @$result->timestamp)}}<td>
            </tr>
            <tr>
                <td width="20%">UHID<td>
                <td width="30%">: <strong>{{@$result->member_code}}</strong><td>
                <td width="20%">Receipt No.<td>
                <td width="30%">: {{@$result->receipt_no}}<td>
            </tr>
            <tr>
                <td width="25%">OPID<td>
                <td width="25%">: <strong>{{@$result->op_id}}</strong><td>
                <td width="25%">Department/ Unit<td>
                <td width="25%">: 
                {{ucfirst(@get_hospital_sub_department_by_id(@$result->department_id)->name)}}/
                {{@get_doctor_unit_by_id(@$result->doctor_unit_id)->unit_name}}    
                <td>
            </tr>
            <tr>
                <td width="25%">Patient <td>
                <td width="25%">: <strong>{{get_patient_by_patient_code(@$result->member_code)->title.' '.ucwords(get_patient_by_patient_code(@$result->member_code)->first_name.' '.get_patient_by_patient_code(@$result->member_code)->middle_name.' '.get_patient_by_patient_code(@$result->member_code)->last_name)}}</strong><td>
                <td width="25%">Name of Doctor<td>
                <td width="25%">: Dr. {{ucwords(get_member_by_code(@$result->doctor_id)->first_name.' '.get_member_by_code(@$result->doctor_id)->middle_name.' '.get_member_by_code(@$result->doctor_id)->last_name)}}<td>
            </tr>
            <tr>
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
                <td width="25%">Age/Gender<td>
                <td width="25%">: {{@$age}} / {{get_gender_by_id(@$result->gender)->name}}<td>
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
                <td width="25%"><td>
                <td width="25%"><td>
            </tr>
            <tr>
                <td width="25%">Address<td>
                <td width="25%">: {{@$result->local_address}}<td>
                <td width="25%"><td>
                <td width="25%"> <td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tr>
            <td colspan="2" style="border-right: 1px solid; border-bottom: 2px solid; align-item:center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{strtoupper(@$type)}} CLINICAL DETAILS</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; width:20%"></td>
            <td style="border-bottom: 2px solid;"></td>
        </tr>
        <tr>
            <td rowspan="2" width="30%" style="border-right: 1px solid; height:10px"></td>
            <td></td>
            <td></td>
        </td>
        <tr>
            <td style="width:200px;">WEIGHT</td>
            <td style="width:200px;">PULSE</td>
            <td style="width:200px;" >B.P.</td>
        </td>
        <tr>
            <td style="border-right: 1px solid; ">CHIEF COMPLAINTS</td>
            <td style="font-size:30px;height:30px"> Rx</td>
            <td style="width:200px;" ></td>
        </td>
        <tr>
            <td width="40%" style="border-right: 1px solid; height:150px;">PAST MEDICIAL HISTORY </td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td width="40%" style="border-right: 1px solid; height:150px;"> ANY REACTION TO DRUG/ H/O ALLERGY</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td width="40%" style="border-right: 1px solid; height: 150px;">CLINICAL FINDING</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td width="40%" style="border-right: 1px solid; height:150px">INVESTIGATIONS</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td width="40%" style="border-right: 1px solid; height:150px">DIAGNOSIS</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="2" width="40%" style="border-right: 1px solid; border-bottom: 2px solid; border-top: 2px solid;"> &nbsp;&nbsp;</td>
            <td style="border-bottom: 2px solid; border-top: 2px solid;"></td>
            <td style="border-bottom: 2px solid; border-top: 2px solid;"></td>
        </tr>
        <tr>
            <td colspan="2" style="border-right: 1px solid; border-bottom: 2px solid;">
                <table border="0" cellspacing="0">
                    <tr>
                        <td style="width: 150px;">{{@get_consultation_type($result->consultation_id)->name}}  CHARGE</td>
                        <td style="width: 150px;">: {{$result->consultation_fee}}</td>
                        <td style="width: 150px;">User</td>
                        <td style="width: 150px;">: {{ucfirst(Auth()->User()->name)}}</td>
                    </tr>
                
                    <tr>
                        <td style="width: 150px;">Paid Amount</td>
                        <td style="width: 150px;">: {{$result->paid_amount}}</td>
                        <td style="width: 150px;">Due Amount</td>
                        <td style="width: 150px;">: {{$result->pending_amount}}</td>
                    </tr>
                </table>
            </td>
            <td colspan="3" style=" border-bottom: 2px solid;"> 
                <img src="{{ url(website_setting()->assets.'/qr_code/opd_consultation/'.$result->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px; float: right;"> 
            <?php 
                // $class_obj = new numbertowordconvertsconver();
                // $convert_number = @$result->payable_amt;
                // echo $class_obj->convert_number($convert_number);
            ?>
            </td>
        </tr>
        <tr>
            <td colspan="2">Please bring this Out Patient Card on your next visit.</td>
            <td colspan="2"><strong></strong></td>
        
    </table>
    <div>