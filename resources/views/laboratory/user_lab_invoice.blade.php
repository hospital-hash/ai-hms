<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="style.css" />
  <title>{{$page_data['page_title']}}</title>
</head>
<style>
    /* Styles go here */

    .page-header, .page-header-space {
    height: 100px;
    }

    .page-footer, .page-footer-space {
    height: 50px;

    }

    .page-footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    border-top: 1px solid black; /* for demo */
    background: while; /* for demo */
    }
    .grid-container {
    display: grid;
    grid-template-columns: auto auto auto;
    /* background-color: #2196F3; */
    padding: 10px;
    }
    .grid-item {
    /* background-color: rgba(255, 255, 255, 0.8); */
    /* border: 1px solid rgba(0, 0, 0, 0.8);
    padding: 20px;
    font-size: 30px; */
    text-align: center;
    }

    .page-header {
    position: fixed;
    top: 0mm;
    width: 100%;
    /* border-bottom: 1px solid black; /* for demo */
    /* background: while; /* for demo */
    }

    /*.page {*/
    /*page-break-after: always;*/
    /*}*/

    @page {
    margin: 20mm
    }

    @media print {
    thead {display: table-header-group;} 
    tfoot {display: table-footer-group;}
    
    button {display: none;}

    body {margin: 0;}
    }

     /* Table with all 4 columns - fixed widths */
    table:not(.hide-extra-columns) .col-test-name {
        width: 30%;
    }
    
    table:not(.hide-extra-columns) .col-result {
        width: 45%;
    }
    
    table:not(.hide-extra-columns) .col-comments {
        width: 10%;
    }
    
    table:not(.hide-extra-columns) .col-bioref {
        width: 15%;
    }
    
    /* Table with 2 columns - auto width based on content */
    table.hide-extra-columns .col-test-name {
        width: auto;
        white-space: normal;
    }
    
    table.hide-extra-columns .col-result {
        width: auto;
        white-space: normal;
    }
    
    table.hide-extra-columns .col-comments,
    table.hide-extra-columns .col-bioref {
        display: none !important;
    }
    
    @media print {
        table:not(.hide-extra-columns) .col-test-name {
            width: 30%;
        }
        
        table:not(.hide-extra-columns) .col-result {
            width: 45%;
        }
        
        table:not(.hide-extra-columns) .col-comments {
            width: 10%;
        }
        
        table:not(.hide-extra-columns) .col-bioref {
            width: 15%;
        }
        
        table.hide-extra-columns .col-test-name {
            width: auto;
        }
        
        table.hide-extra-columns .col-result {
            width: auto;
        }
        
        table.hide-extra-columns .col-comments,
        table.hide-extra-columns .col-bioref {
            display: none !important;
        }
    }

</style>
<!-- END HEAD -->
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/lab_authorized/'.@$rows['qr_code']);?>
<?php
    // dd($results[0]);
    $patient = DB::table('patients')->select('title','first_name','middle_name','last_name','age','gender_id')->where(['patient_code'=>$rows['uhid']])->first();
    $sample_collection = DB::table('lab_sample_collection_carts')->select('sample_type_name','created_at')->where(['collection_order_id'=>$results[0]['collection_order_id']])->first();
    // echo "<pre>";print_r($sample_collection);
    if($rows['service_type']=='OPD')
    {
        $opd_consult = DB::table('opd_consultations')->select('doctor_id','department_id')->where(['op_id'=>$rows['ipid_opid']])->first();
        $doctor_member = DB::table('members')->select('first_name','middle_name','last_name')->where(['member_code'=>$opd_consult->doctor_id])->first();
        $sub_department = DB::table('hospital_sub_departments')->select('name')->where(['id'=>$opd_consult->department_id])->first();
        $request = DB::table('request_sample_collections')->select('request_id','ipid_opid','service_mode')->where(['request_id'=>$results[0]['request_id'],'ipid_opid'=>$results[0]['ipid_opid']])->first();
        if($request->service_mode=='service')
        {
            $service_cart = DB::table('opd_service_carts')->select('doctor_code','created_at')->where(['order_id'=>$results[0]['service_order_id']])->first();
            $doctor_member_for_referral = DB::table('members')->select('first_name','middle_name','last_name')->where(['member_code'=>$service_cart->doctor_code])->first();
            $serviceBookingDate = $service_cart->created_at;
        }
        if($request->service_mode=='package')
        {
            $package_cart = DB::table('opd_package_carts')->select('created_at')->where(['order_id'=>$results[0]['service_order_id']])->first();
            $serviceBookingDate = $package_cart->created_at;
        }
        
        $consult_doctor = $doctor_member->first_name.' '.$doctor_member->middle_name.' '.$doctor_member->last_name;
        $department = $sub_department->name;
        $ward_bed = 'OPD';
        $refer_doctor = $doctor_member_for_referral->first_name.' '.$doctor_member_for_referral->middle_name.' '.$doctor_member_for_referral->last_name;
    }
    if($rows['service_type']=='IPD')
    {
        $consult_doctor = get_member_by_code(get_ipd_consultations_by_id($rows['ipid_opid'])->doctor_id)->first_name.' '.get_member_by_code(get_ipd_consultations_by_id($rows['ipid_opid'])->doctor_id)->middle_name.' '.get_member_by_code(get_ipd_consultations_by_id($rows['ipid_opid'])->doctor_id)->last_name;
        $department = get_hospital_sub_department_by_id(get_ipd_consultations_by_id($rows['ipid_opid'])->department_id)->name;
        $ward_bed = get_ward_master_by_id(get_ipd_consultations_by_id($rows['ipid_opid'])->sub_ward_id)->name.' / '. get_ipd_consultations_by_id($rows['ipid_opid'])->bed_name;
        $refer_doctor = get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]['service_order_id'])->doctor_code)->first_name.' '.get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]['service_order_id'])->doctor_code)->middle_name.' '.get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]['service_order_id'])->doctor_code)->last_name;
        $serviceBookingDate = get_ipd_service_cart_row_by_order_id($results[0]['service_order_id'])->created_at;
    }
    $sample_type = $sample_collection->sample_type_name;
    $sample_collection_date = $sample_collection->created_at;
?>
<body>

  <div class="page-header" style="text-align: center">
    
  </div>

  <!-- <div class="page-footer">
    <div class="grid-container">
        <div class="grid-item">
            Report Checked By: <strong> {{strtoupper($rows['technician_name'])}} </strong>
        </div>
        <div class="grid-item"></div>
        <div class="grid-item">
            User: <strong> {{strtoupper(Auth()->User()->name)}}
        </div>  
    </div>
  </div> -->

  <table style="width:100%;">
    <thead>
      <tr>
        <td>
          <!--place holder for the fixed-position header-->
          <div class="page-header-space"></div>
        </td>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td>
          <!--*** CONTENT GOES HERE ***-->
          <div class="page">
            <table>
                <thead>
                    <tr>
                        <td width="35%">
                            
                        </td>
                        <td width="20%" align="center">
                            <div class="logo-sec">
                               
                            </div>
                        </td>
                        <td  width="40%">
                        
                        </td>
                        <td></td>
                    </tr>
                    <!-- <tr>
                        <td align="center" colspan="4">
                        <br>
                        </td>
                    </tr> -->
                    <tr>
                        <td align="center" colspan="4" style="border-top:1px solid #000000;">
                            <strong style="font-size:20px;">{{get_service_head($rows['service_head_id'])->name}}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td nowrap width="25%" style="border-top:1px solid #000000;"><strong>UHID</strong></td>
                        <td nowrap width="25%" style="border-top:1px solid #000000;">: {{@$rows['uhid']}}</td>
                        <td nowrap width="25%" style="border-top:1px solid #000000;"><strong>ID</strong></td>
                        <td nowrap width="25%" style="border-top:1px solid #000000;">: {{@$rows['ipid_opid']}}</td>
                    </tr>
                    <tr>
                        <td nowrap width="25%"><strong>Patient</strong></td>
                        <td nowrap width="25%">: {{
                            @$patient->title.' '.
                            @$patient->first_name.' '.
                            @$patient->middle_name.' '.
                            @$patient->last_name
                        }}</td>
                        <?php 
                            $patientData = get_opd_consultations_ipd_consultation_by_id_by_type($rows['ipid_opid'], strtolower($rows['service_type']));
                        ?>
                        <td nowrap width="25%"><strong>Age/Gender</strong></td>
                        <td nowrap width="25%">: {{
                            @$patientData['age'].'/ '.
                            @get_gender_by_id($patient->gender_id)->name
                        }}</td>
                    </tr>
                    <tr>
                        <td nowrap width="25%" ><strong>Consultant Dr</strong></td>
                        <td nowrap width="25%" >: Dr. {{@$consult_doctor}}</td>
                        <td nowrap width="25%" ><strong>Department</strong></td>
                        <td nowrap width="25%" >: {{@$department}}</td>
                    </tr>
                    <tr>
                        <td nowrap width="25%"><strong>Referring Dr</strong></td>
                        <td nowrap width="25%">: Dr. {{$refer_doctor}}</td>
                        <td nowrap width="25%"><strong>Ward/Bed</strong></td>
                        <td nowrap width="25%">: {{$ward_bed}}</td>
                    </tr>
                    <tr>
                        <td nowrap width="25%"><strong>Order No</strong></td>
                        <td nowrap width="25%">: {{@$rows['request_id']}}</td>
                        <!--<td nowrap width="25%"><strong>Order Date</strong></td>-->
                        <!--<td nowrap width="25%">: {{date('d-m-Y H:i:s',strtotime(@$serviceBookingDate))}}</td>-->
                    </tr>
                    <tr>
                        <!-- <td nowrap width="25%"><strong>Sample Type	</strong></td>
                        <td nowrap width="25%">: {{$sample_type}}</td> -->
                        <td nowrap width="25%"><strong>Sample Collection Date</strong></td>
                        <td nowrap width="25%">: <?php 
                                                        if($sample_collection_date)
                                                        {
                                                            echo date('d-m-Y H:i:s',strtotime(@$sample_collection_date));
                                                        }
                                                        else
                                                        {
                                                            $order_date = date(strtotime($serviceBookingDate));
                                                            echo date("Y-m-d H:i:s", strtotime("+30 minutes", $order_date));
                                                        }
                                                ?>
                        </td>
                        <td nowrap width="25%"><strong>Reported On</strong></td>
                        <td nowrap width="25%">: <span id="final-reported-date">{{date('d-m-Y H:i:s',strtotime(@$rows['created_at']))}}</span></td>
                    </tr>
                    <tr>
                        <td nowrap width="25%"><strong>	</strong></td>
                        <td nowrap width="25%"></td>
                        
                    </tr>
                    <tr>
                        <td style="border-top:1px solid #000000;" colspan="4"></td>
                    </tr>
                
                </thead>
                <tbody>
                    
                    <tr class="main-test-header">
                        <td class="col-test-name"><strong>Test Name</strong> </td>
                        <td class="col-result"><strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Result</strong></td>
                        <td class="col-comments comments-column"><strong>Comments</strong></td>
                        <td class="col-bioref bioref-column"><strong>Bio. Ref. Interval</strong></td>
                    </tr>
                <?php $NewtestCodes = [];
                $selectedTestCode = explode('_',str_replace('-','/',$testCode));
                // print_r($results);
                foreach($results as $result){
                if($testCode)
                {
                    $test_subgroups_obj_ary = DB::table('lab_report_authorized_tests')->select('test_sub_group_id','test_sub_group_name')->where(['service_master_code'=>$result['service_master_code'],'request_id'=>$new_req_id])->whereIn('test_code',$selectedTestCode)->orderBy('test_order_by')->groupBy('test_sub_group_id')->get()->toArray();
                }
                else
                {
                    $test_subgroups_obj_ary = DB::table('lab_report_authorized_tests')->select('test_sub_group_id','test_sub_group_name')->where(['service_master_code'=>$result['service_master_code'],'request_id'=>$new_req_id])->orderBy('test_order_by')->groupBy('test_sub_group_id')->get()->toArray();
                }
                
                if(count($test_subgroups_obj_ary)>0)
                {
                    $test_subgroups = [];
                    foreach($test_subgroups_obj_ary as $test_subgroups_ary)
                    {
                        $test_subgroups[] = [
                            'test_sub_group_id' => $test_subgroups_ary->test_sub_group_id,
                            'test_sub_group_name' => $test_subgroups_ary->test_sub_group_name,
                            ];
                    }
                }
                else
                {
                    // $whereCondition['service_master_code'] = $result['service_master_code'];
                    // $whereCondition['request_id'] = $new_req_id;
                    // $selectedColumns = array('test_sub_group_id','test_sub_group_name');
                    // $test_subgroups = get_array_from_lab_custome_table_with_all_conditions($selectedColumns,$whereCondition,'lab_report_authorized_tests','test_sub_group_id','test_order_by');
                    $test_subgroups = DB::table('lab_report_authorized_tests')->select('test_sub_group_id','test_sub_group_name')->where(['service_master_code'=>$result['service_master_code'],'request_id'=>$new_req_id])->whereIn('test_code',$selectedTestCode)->orderBy('test_order_by')->groupBy('test_sub_group_id')->get()->toArray();
                    
                }
                if($test_subgroups) {
                    $sample_type = get_lab_sample_collection_cart_by_collection_order_id($result['collection_order_id'])->sample_type_name;
                ?>
                
                    <tr>
                        <td>
                        <strong>Profile Name: {{get_service_master_code($result['service_master_code'])->service_name}} - <i>{{$sample_type}}</i></strong>
                        <br>
                        <span class="service_date" style="display:none;">{{ $result['created_at'] }}</span>
                        
                        </td>
                    <tr>
                    <tr>
                        <td colspan="4">
                            <table class="table" style="width:100%">
                                <tbody>
                                    <?php  $i=0; 
                                        foreach($test_subgroups as $test_subgroup){
                                            $tests_obj_ary = DB::table('lab_report_authorized_tests')->select('test_code','test_result','test_remarks','level_first_id','level_second_id','level_third_id','created_at')->where(['service_master_code'=>$result['service_master_code'],'request_id'=>$new_req_id,'test_sub_group_id'=>$test_subgroup['test_sub_group_id']])->groupBy('test_code')->orderBy('test_order_by','ASC')->get();
                                            if(count($tests_obj_ary)>0)
                                            {
                                                $tests = [];$level_first = [];$level_second = [];$level_third = [];
                                                foreach($tests_obj_ary as $tests_ary)
                                                {
                                                    $level_first[] =  $tests_ary->level_first_id;
                                                    $level_second[] =  $tests_ary->level_second_id;
                                                    $level_third[] =  $tests_ary->level_third_id;
                                                    $tests[] = [
                                                        'test_code' => $tests_ary->test_code,
                                                        'test_result' => $tests_ary->test_result,
                                                        'test_remarks' => $tests_ary->test_remarks,
                                                        'test_created_at' => $tests_ary->created_at,
                                                        ];
                                                }
                                                
                                                
                                            }
                                            else
                                            {
                                                $whereConditionSecond['service_master_code'] = $result['service_master_code'];
                                                $whereConditionSecond['request_id'] = $new_req_id;
                                                $whereConditionSecond['test_sub_group_id'] = $test_subgroup['test_sub_group_id'];
                                                $selectedColumnsSecond = array('test_code','test_result','test_remarks');
                                                $tests = get_array_from_lab_custome_table_with_all_conditions($selectedColumnsSecond,$whereConditionSecond,'lab_report_authorized_tests','test_code','test_order_by');
                                            }
                                            
                                            
                                    ?>
                                    <tr>
                                        <td><strong style="margin-left:10px;">{{$test_subgroup['test_sub_group_name']}}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <table class="table" style="width:100%">
                                            
                                                <tbody>
                                                    <?php 
                                                        foreach($tests as $test){
                                                        $checkTestCode = explode('_',str_replace('-','',$testCode));
                                                        // if(count($checkTestCode)>1)
                                                        if($testCode)
                                                        {
                                                            $testCondtion = in_array(str_replace('/','',$test['test_code']),$checkTestCode);
                                                        }
                                                        else
                                                        {
                                                            $testCondtion = true;
                                                        }
                                                        if($testCondtion)
                                                        {
                                                            $NewtestCodes[] = $test['test_code'];
                                                        $labTestDetails = DB::table('lab_test_details')->where(['test_code'=>$test['test_code']])->get();
                                                        $lab_test = DB::table('lab_test_masters')->where(['test_code'=>$test['test_code']])->first();
                                                        $isTwoColumnLayout = in_array($lab_test->lab_report_type_id ?? 0, [2, 4]);

                                                        $lab_value_range = '';
                                                        foreach($labTestDetails as $labTestDetail)
                                                        {
                                                            if($labTestDetail->gender_id=='' || $labTestDetail->gender_id==NULL)
                                                            {
                                                                if(substr($result['age'],0,2) >= $labTestDetail->age_from_number && substr($result['age'],0,2) <= $labTestDetail->age_to_number)
                                                                {
                                                                    $lab_value_range = $labTestDetail->normal_value_range;
                                                                }
                                                            }else{
                                                                if($labTestDetail->gender_id==1)
                                                                {
                                                                    if(substr($result['age'],0,2) >= $labTestDetail->age_from_number && substr($result['age'],0,2) <= $labTestDetail->age_to_number)
                                                                    {
                                                                        $lab_value_range = $labTestDetail->normal_value_range;
                                                                    }
                                                                }
                                                                if($labTestDetail->gender_id==2)
                                                                {
                                                                    if(substr($result['age'],0,2) >= $labTestDetail->age_from_number && substr($result['age'],0,2) <= $labTestDetail->age_to_number)
                                                                    {
                                                                        $lab_value_range = $labTestDetail->normal_value_range;
                                                                    }
                                                                }
                                                                if($labTestDetail->gender_id==3)
                                                                {
                                                                    if(substr($result['age'],0,2) >= $labTestDetail->age_from_number && substr($result['age'],0,2) <= $labTestDetail->age_to_number)
                                                                    {
                                                                        $lab_value_range = $labTestDetail->normal_value_range;
                                                                    }
                                                                }
                                                                if($labTestDetail->gender_id==4)
                                                                {
                                                                    if((int)substr($result['age'],0,2) >= (int)$labTestDetail->age_from_number && (int)substr($result['age'],0,2) <= (int)$labTestDetail->age_to_number)
                                                                    {
                                                                        $lab_value_range = $labTestDetail->normal_value_range;
                                                                    }
                                                                }
                                                            }
                                                            $lab_value_range_array = explode('-', $labTestDetail->normal_value_range);
                                                            $miniRange = $lab_value_range_array[0];
                                                            $maxRange = $lab_value_range_array[1];
                                                            ##########################################################
                                                            $x = trim($test['test_result']);
                                                            $isOutOfRange = false; // default to false if no range provided

                                                            // Only run comparisons if lab_value_range is not empty
                                                            if (!empty($lab_value_range)) {
                                                                $isOutOfRange = true; // assume out of range until proven otherwise
                                                                $ranges = preg_split('/\s*or\s*/i', $lab_value_range);

                                                                foreach ($ranges as $range) {
                                                                    $range = trim($range);

                                                                    // Case 1: Numeric ranges like 0.6-1.1 or 5 to 10
                                                                    if (preg_match('/^(\d+\.?\d*)\s*(?:-|to)\s*(\d+\.?\d*)$/i', $range, $matches)) {
                                                                        $min = floatval($matches[1]);
                                                                        $max = floatval($matches[2]);

                                                                        if (is_numeric($x) && floatval($x) >= $min && floatval($x) <= $max) {
                                                                            $isOutOfRange = false;
                                                                            break;
                                                                        }
                                                                    }
                                                                    // Case 2: Inequality like >5, <=10
                                                                    elseif (preg_match('/^(>=|<=|>|<)\s*(\d+\.?\d*)$/', $range, $matches)) {
                                                                        $operator = $matches[1];
                                                                        $value = floatval($matches[2]);

                                                                        if (is_numeric($x)) {
                                                                            $numX = floatval($x);
                                                                            if (
                                                                                ($operator === '>' && $numX > $value) ||
                                                                                ($operator === '>=' && $numX >= $value) ||
                                                                                ($operator === '<' && $numX < $value) ||
                                                                                ($operator === '<=' && $numX <= $value)
                                                                            ) {
                                                                                $isOutOfRange = false;
                                                                                break;
                                                                            }
                                                                        }
                                                                    }
                                                                    // Case 3: String comparisons ONLY for positive/reactive/present
                                                                    elseif (in_array(strtolower($x), ['positive', 'reactive', 'present']) &&
                                                                            strcasecmp($x, $range) === 0) {
                                                                        $isOutOfRange = false;
                                                                        break;
                                                                    }
                                                                }
                                                            }
                                                            
                                                        }
                                                    ?>
                                                    <tr data-report-type="<?php echo $lab_test->lab_report_type_id ?? 0; ?>">
                                                        <td class="col-test-name">
                                                            {{get_lab_test_master_by_code($test['test_code'])->test_name}}
                                                            <?php if($lab_test->lab_method_name==true){?>
                                                            <br>
                                                            <small style="font-size:10px">({{$lab_test->lab_method_name}})</small>
                                                            <?php }?>
                                                            <br>
                                                            <small  class="test_date"  @if($rows['test_date_status']==0) style="display: none; font-size:10px" @else style="font-size:10px; " @endif>{{ $test['test_created_at'] }}</small>
                                                        </td>
                                                        <td class="col-result">
                                                            <!-- <span> {!! $test['test_result']!!}  {{$lab_test->lab_unit_name}} </span> -->
                                                            <span>
                                                                <?php 
                                                                    if(strtolower($test['test_result'])=='reactive' || strtolower($test['test_result'])=='positive' || strtolower($test['test_result'])=='present'){?>
                                                                    <span style=" font-weight: bold;">{!! $test['test_result'] !!} </span>{{ $lab_test->lab_unit_name }}
                                                                    
                                                                <?php }else{?>
                                                                @if($isOutOfRange)
                                                                    <span style=" font-weight: bold;">{!! $test['test_result'] !!}</span>
                                                                @else
                                                                    {!! $test['test_result'] !!}
                                                                @endif
                                                                {{ $lab_test->lab_unit_name }}
                                                                <?php }?>
                                                            </span>
                                                        </td>
                                                        @if(!$isTwoColumnLayout)
                                                        <td class="col-comments comments-column">
                                                            <small>  {{$test['test_remarks']}} </small>
                                                        </td>
                                                        <td class="col-bioref bioref-column">{{$lab_value_range}} {{$lab_test->lab_unit_name}}</td>
                                                        @endif
                                                    </tr>
                                                   
                                                    <?php  } $i++; } ?>
                                                </tbody>
                                                </table>
                                        </td>
                                    </tr>
                                    <?php  } ?>
                                    
                                    
                                </tbody>
                            </table>
                        </td>
                    </tr>
                <?php } }
                if(count($NewtestCodes)>0){
                    ?>
                    <?php $testOrder=0;
                            for($testOrder=0; $testOrder<count($NewtestCodes); $testOrder++){
                            $lab_test_master = DB::table('lab_test_masters')->select('test_code','interpretation','test_name')->where(['test_code'=>$NewtestCodes[$testOrder]])->first();
                            if($lab_test_master->interpretation=='<p><br></p>' || $lab_test_master->interpretation=='<p>&nbsp;</p>' || $lab_test_master->interpretation=='<br><p><br></p>' || $lab_test_master->interpretation=='<br>')
                            {
                                $interpretation = '';
                            }
                            else
                            {
                                $interpretation = $lab_test_master->interpretation;
                            }
                            if($interpretation==''){echo '';}else{
                        ?>
                        <tr>
                            <td colspan="4">
                                
                                <!--<p><strong>{{$lab_test_master->test_name}}</strong></p>-->
                                <p>{!! $interpretation !!}</p>
                            </td>
                        </tr>
                        <?php } }?>
                    <?php }?>
                        <tr>
                            <td>
                                <?php 
                                if ($rows['level_first_id']==$level_first[0] && $rows['level_first_id']==true) {?>
                                <img src="{{url('members/signature/'.get_member_by_code($rows['level_first_id'])->member_signature)}}" width="150px">                   
                                <br>
                                <strong>Dr. {{get_member_by_code($rows['level_first_id'])->first_name.' '.get_member_by_code($rows['level_first_id'])->middle_name.' '.get_member_by_code($rows['level_first_id'])->last_name}} </strong><br>
                                {{get_designation_master_id(get_member_by_code($rows['level_first_id'])->designation_id)->name}}<br>
                                {{get_hospital_sub_department_by_id(get_member_by_code($rows['level_first_id'])->department_id)->name}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_first_id'])->id)->last_qualification}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_first_id'])->id)->reg_no}}
                                <?php } ?>
                            </td>
                            <td>
                                <?php
                                
                                if ($rows['level_second_id']==$level_second[0] && $rows['level_second_id']==true) {?>
                                    <img src="{{url('members/signature/'.get_member_by_code($rows['level_second_id'])->member_signature)}}" width="150px">
                                <br>
                                <strong>Dr. {{get_member_by_code($rows['level_second_id'])->first_name.' '.get_member_by_code($rows['level_second_id'])->middle_name.' '.get_member_by_code($rows['level_second_id'])->last_name}} </strong><br>
                                {{get_designation_master_id(get_member_by_code($rows['level_second_id'])->designation_id)->name}}<br>
                                {{get_hospital_sub_department_by_id(get_member_by_code($rows['level_second_id'])->department_id)->name}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_second_id'])->id)->last_qualification}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_second_id'])->id)->reg_no}}
                                <?php } ?>
                            </td>
                            <td>
                               
                                <?php if ($rows['level_third_id']==$level_third[0] && $rows['level_third_id']==true) {?>
                                    <img src="{{url('members/signature/'.get_member_by_code($rows['level_third_id'])->member_signature)}}" width="150px">
                                <br>
                                <strong>Dr. {{get_member_by_code($rows['level_third_id'])->first_name.' '.get_member_by_code($rows['level_third_id'])->middle_name.' '.get_member_by_code($rows['level_third_id'])->last_name}} </strong><br>
                                {{get_designation_master_id(get_member_by_code($rows['level_third_id'])->designation_id)->name}}<br>
                                {{get_hospital_sub_department_by_id(get_member_by_code($rows['level_third_id'])->department_id)->name}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_third_id'])->id)->last_qualification}}<br>
                                {{get_member_detail_by_member_id(get_member_by_code($rows['level_third_id'])->id)->reg_no}}
                                <?php } ?>
                            </td>
                            <td>
                                <img src="{{$qr_code_path}}"  style="height: 100px; width: auto; margin-top: 5px;">
                            </td>
                        </tr>
                       
                        <td colspan="4" align="center">
                            <strong>***** End of Report *****</strong>
                        </td>
                        <tr>
                            <td colspan="4" align="center"> 
                                <strong>Please Correlate Clinically</strong>
                            </td>
                        </tr>     
                        <tr>
                            <td colspan="2">
                                Report Filled By: <strong> {{strtoupper($rows['technician_name'])}} </strong>
                            </td>
                            
                            <td colspan="2" align="right">
                                <span style="float:right;">User: <strong> {{strtoupper(Auth()->User()->name)}} </strong></span>
                            </td>        
                        </tr>
                </tbody>
                <tfoot>        
                </tfoot>
            </table>
          </div>
        </td>
      </tr>
    </tbody>
    <tfoot>
      <tr>
        <td>
          <!--place holder for the fixed-position footer-->
          <div class="page-footer-space"></div>
        </td>
      </tr>
    </tfoot>

  </table>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tables = document.querySelectorAll('table.table');
    const mainHeader = document.querySelector('.main-test-header');
    let shouldHideMainHeader = tables.length > 0;
    
    tables.forEach(function(table) {
        const testRows = table.querySelectorAll('tr[data-report-type]');
        if (testRows.length === 0) return;
        
        let hideColumns = true;
        
        testRows.forEach(function(row) {
            const reportType = parseInt(row.getAttribute('data-report-type'));
            if (reportType !== 2 && reportType !== 4) {
                hideColumns = false;
            }
        });
        
        if (hideColumns) {
            table.classList.add('hide-extra-columns');
        } else {
            shouldHideMainHeader = false;
        }
    });
    
    // Hide main header columns if all tables are hiding theirs
    if (shouldHideMainHeader && mainHeader) {
        mainHeader.querySelectorAll('.col-comments, .col-bioref').forEach(function(col) {
            col.style.display = 'none';
        });
    }
});

// customized reporting date //
document.addEventListener('DOMContentLoaded', function() {
    const dateSpans = document.querySelectorAll('.test_date');
    let dates = [];

    dateSpans.forEach(span => {
        // We split by " - " to remove the ID part and just get the date string
        const dateString = span.textContent.split(' - ')[0].trim();
        if (dateString) {
            dates.push(new Date(dateString));
        }
    });

    if (dates.length > 0) {
        // Find the minimum (earliest) date
        const minDate = new Date(Math.min(...dates));

        // Format it back to d-m-Y H:i:s to match your report style
        const day = String(minDate.getDate()).padStart(2, '0');
        const month = String(minDate.getMonth() + 1).padStart(2, '0');
        const year = minDate.getFullYear();
        const hours = String(minDate.getHours()).padStart(2, '0');
        const minutes = String(minDate.getMinutes()).padStart(2, '0');
        const seconds = String(minDate.getSeconds()).padStart(2, '0');

        const formattedDate = `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;

        // Update the header
        const reportedOnSpan = document.getElementById('final-reported-date');
        if (reportedOnSpan) {
            reportedOnSpan.textContent = formattedDate;
        }
    }
});
</script>
</body>

</html>