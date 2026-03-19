@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <form method="post" action="{{url($page_data['store_url'])}}" autocomplete="off">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <input type="hidden" class="form-control" name="form_type"  id="form_type" value="done_service" readonly>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <span class="col-lg-2 col-md-2">UHID </span>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" id="uhid" value="{{$result_row->uhid}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">ID </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  id="ipid_opid" value="{{$result_row->ipid_opid}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label"> </label>
                                    <div class="col-lg-2 col-md-2">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#largeModel" class="btn btn-info m-r-20" style="float:right;" >Patient</a>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Patient </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  id="patient_name" value="{{get_patient_selected_row_by_patient_code($result_row->uhid)->title.' '.get_patient_selected_row_by_patient_code($result_row->uhid)->first_name.' '.get_patient_selected_row_by_patient_code($result_row->uhid)->middle_name.' '.get_patient_selected_row_by_patient_code($result_row->uhid)->last_name}}" readonly>
                                    </div>
                                    <?php 
                                        $patientData = get_opd_consultations_ipd_consultation_by_id_by_type($result_row->ipid_opid, strtolower($result_row->service_type));
                                        
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  id="age_gender" value="{{$patientData['age']}}/<?php echo (get_patient_selected_row_by_patient_code($result_row->uhid)->gender_id==1) ? 'Male':'Female';?>" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Department </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  id="department_name" value="{{$result_row->department_name}}" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Suggest By </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" id="company_name" value="{{$result_row->doctor_name}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Lab No </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text"  class="form-control"  id="lab_no" value="{{$page_data['lab_report']->lab_no}}" name="lab_no">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Date </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  id="created_at" value="<?php echo date('d-m-Y');?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Request No </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" id="company_name" value="{{$result_row->request_id}}" readonly>
                                    </div>
                                   
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(@$post_data){?>
                <div class="table-scrollable" id="sale_print_receipt">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> <input type="checkbox" class="checkall">	 </th>
                                <th nowrap> Sr No	 </th>
                                <th nowrap> MainGroupName		</th>
                                <th nowrap> Profile Name		 </th>
                                <th nowrap> Sub Group Name	 </th>
                                <th nowrap> Test </th>
                                <th nowrap> Result	 </th>
                                <th nowrap> Comment	 </th>
                                <th nowrap> Unit	</th>
                                <th nowrap> Value	</th>
                                <th nowrap> Print </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=0; 
                                $service_name_blank = array();
                                $sub_group_name_blank = array();
                                if(count($results)>0)
                                {
                                    foreach($results as $result)
                                    {
                                        $tests = DB::table('lab_test_masters')
                                        ->select('lab_test_masters.id as lab_row_id','lab_test_masters.test_code as lab_test_code', 'lab_test_services.test_code as service_test_code','lab_sub_group_name','test_name','order_by_test','lab_report_type_id','lab_test_memo','lab_test_services.service_master_id as lab_service_master_code')
                                        ->join('lab_test_services','lab_test_masters.test_code','=','lab_test_services.test_code')
                                        ->where(['lab_test_services.service_master_id'=>$result->service_id,'lab_test_masters.status'=>1])->orderBy('lab_test_masters.order_by_test')->get();
                                        if(count($tests)>0)
                                        {
                                            $tests = $tests;
                                        }
                                        else
                                        {
                                            $tests = DB::table('lab_test_masters')->select('lab_test_masters.id as lab_row_id','lab_test_masters.test_code as lab_test_code','lab_sub_group_name','test_name','order_by_test','lab_report_type_id','lab_test_memo','service_master_code as lab_service_master_code')->where(['service_master_code'=>$result->service_id,'status'=>1])->orderBy('order_by_test')->get();
                                        }
                                        // print_r($tests);
                                        // $tests = DB::table('lab_test_masters')->where(['service_master_code'=>$result->service_id,'status'=>1])->orderBy('order_by_test')->get();
                                        foreach($tests as $test)
                                        {
                                            
                                        $i++;
                                        // lab reports test results as per test id
                                        $lab_report_cart_row = DB::table('lab_report_tests')->select('test_result','test_remarks')->where(['samlle_verify_cart_order_id'=>$result->samlle_verify_cart_order_id,'test_code'=>$test->lab_test_code])->first();
                                        // lab test details as per test id
                                        $labTestDetails = DB::table('lab_test_details')->select('id')->where(['test_code'=>$test->lab_test_code])->get();
                                        // lab remarks results as per test id
                                        $remarks = DB::table('lab_test_remarks')->select('remarks')->where(['test_code'=>$test->lab_test_code])->get();
                                        
                            
                            $lab_value_range = '';
                            foreach($labTestDetails as $labTestDetail)
                            {
                                if($labTestDetail->gender_id=='' || $labTestDetail->gender_id==NULL)
                                {
                                    if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                    {
                                        if($labTestDetail->normal_value_range!=NULL)
                                        {
                                            $lab_value_range = $labTestDetail->normal_value_range;
                                        }
                                        else
                                        {
                                            $lab_value_range = $labTestDetail->normal_value_detail;
                                        }
                                    }
                                }else{
                                    if($labTestDetail->gender_id==1)
                                    {
                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                        {
                                            if($labTestDetail->normal_value_range!=NULL)
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_range;
                                            }
                                            else
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_detail;
                                            }
                                        }
                                    }
                                    if($labTestDetail->gender_id==2)
                                    {
                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                        {
                                            if($labTestDetail->normal_value_range!=NULL)
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_range;
                                            }
                                            else
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_detail;
                                            }
                                        }
                                    }
                                    if($labTestDetail->gender_id==3)
                                    {
                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                        {
                                            if($labTestDetail->normal_value_range!=NULL)
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_range;
                                            }
                                            else
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_detail;
                                            }
                                        }
                                    }
                                    if($labTestDetail->gender_id==4)
                                    {
                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                        {
                                            if($labTestDetail->normal_value_range!=NULL)
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_range;
                                            }
                                            else
                                            {
                                                $lab_value_range = $labTestDetail->normal_value_detail;
                                            }
                                        }
                                    }
                                }
                                $lab_value_range_array = explode('-', $labTestDetail->normal_value_range);
                                $miniRange = $lab_value_range_array[0];
                                $maxRange = $lab_value_range_array[1];
                                
                            }
                            ?>
                            <tr>
                                <input type="hidden" id="mini_range_{{$i}}" value={{$lab_value_range_array[0]}}>
                                <input type="hidden" id="max_range_{{$i}}" value={{$lab_value_range_array[1]}}>
                                <input type="hidden" name="samlle_verify_cart_order_id_{{$i}}" value="{{$result->samlle_verify_cart_order_id}}">
                               
                                <input type="hidden" name="sample_varify_row" value="{{$result_row->id}}">
                                <input type="hidden" name="total_row[]" class="total_row" value="{{$i}}"> 
                                <?php //if($lab_report_cart_row){?>
                                <!-- <td><input type="checkbox" disabled="disabled" checked="checked"></td> -->
                                <?php //}else{?>
                                <td> 
                                    <input type="checkbox" class="test_id checkbox_rows get_all_checked_value[]" <?php if($lab_report_cart_row){?> checked="checked" <?php }?> name="test_code_{{$i}}" value="{{$test->lab_test_code}}" data-current_row="{{$i}}">
                                </td>
                                <?php //}?>
                                <input type="hidden" name="samlle_verify_cart_order_id" value="{{$post_data['samlle_verify_cart_order_id']}}">
                                <td nowrap="nowrap">{{$i}}</td>
                                
                                <td nowrap="nowrap">@if($i==1)
                                    <a href="javascript:void(0)" @if($lab_report_cart_row) class="cancel_lab_repoarting" @endif()>{{get_service_head($result->service_head_id)->name}}</a>
                                      
                                @endif</td>
                                <td nowrap="nowrap">
                                    <?php 
                                        $service_name = $result->service_name;
                                        if(!in_array($service_name, $service_name_blank))
                                        {
                                            echo $service_name ;
                                            array_push($service_name_blank,$service_name);
                                        }
                                    ?>
                                </td>
                                <td nowrap="nowrap">
                                    <?php 
                                        $sub_group_name = $test->lab_sub_group_name;
                                        if(!in_array($sub_group_name, $sub_group_name_blank))
                                        {
                                            echo $sub_group_name ;
                                            array_push($sub_group_name_blank,$sub_group_name);
                                        }
                                    ?>
                                </td>
                                <td nowrap="nowrap">
                                <?php //echo $test->order_by_test;?>
                                {{$test->test_name}}
                                </td>
                                <?php //if($lab_report_cart_row){?>
                                <td>
                                    <?php 
                                        // check lab test report type is remarks
                                        if($test->lab_report_type_id==4){
                                    ?>
                                        <select id="test_result_{{$i}}" name="test_result_{{$i}}" class="form-control lab_input_value" data-rowID="{{$i}}" style=" width: 200px;">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($remarks as $remark)
                                            <option value="{{$remark->remarks}}" <?php if($lab_report_cart_row->test_result==$remark->remarks){ echo 'selected';}?> >{{$remark->remarks}}</option>
                                            @endforeach
                                        </select>
                                    <?php }?>
                                    <?php 
                                        // check lab test report type is Memo
                                        if($test->lab_report_type_id==2){
                                            $memo_session_code = Session::get('memo_session_code');
                                            $qry = DB::table('lab_memo_sessions')->where(['session_code'=>$memo_session_code,'test_code'=>$test->lab_test_code,'service_master_code'=>$test->lab_service_master_code])->first();
                                            $memo_test = '';
                                            if($qry==true)
                                            {
                                                
                                                if($qry->testMemo==null || $qry->testMemo=='')
                                                {
                                                    $memo_test = $test->lab_test_memo;
                                                }
                                                else
                                                {
                                                    $memo_test = $qry->testMemo;
                                                }
                                            }
                                            else
                                            {
                                                if($lab_report_cart_row->test_result==null || $lab_report_cart_row->test_result=='')
                                                {
                                                    $memo_test = $test->lab_test_memo;
                                                }
                                                else
                                                {
                                                    $memo_test = $lab_report_cart_row->test_result;
                                                }
                                                
                                            }
                                            //echo "<pre>";print_r($test);
                                    ?>
                                        <a href="javascript:void(0)" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#memo_model" 
                                        class="lab_test_model" 
                                        data-test_id="{{$test->lab_row_id}}" 
                                        data-test_code="{{$test->lab_test_code}}" 
                                        data-service_master_code="{{$test->lab_service_master_code}}" 
                                        data-test_memo="{{$memo_test}}">Memo</a>

                                        <input type="hidden" id="test_result_{{$i}}" name="test_result_{{$i}}" class="form-control lab_input_value" data-rowID="{{$i}}" value="{{$memo_test}}"><?php //if($lab_report_cart_row->test_result!=''){echo $lab_report_cart_row->test_result; }else{ echo $test->lab_test_memo;}?></input>
                                    <?php }?>
                                    <?php 
                                        // check lab test report type is Numeric or Alpha-Numeric
                                        if($test->lab_report_type_id==3 || $test->lab_report_type_id==1){
                                    ?>
                                    
                                    <input type="text" <?php if($lab_report_cart_row->test_result<$miniRange || $lab_report_cart_row->test_result>$maxRange){?> style="color:red; font-weight: bold; width: 200px;" <?php }?> value="{{$lab_report_cart_row->test_result}}" id="test_result_{{$i}}" name="test_result_{{$i}}" class="form-control lab_input_value" data-rowID="{{$i}}">
                                    <?php }?>
                                </td>
                                <td><input type="text" value="{{$lab_report_cart_row->test_remarks}}" class="form-control" id="test_comment_{{$i}}" name="test_comment_{{$i}}" style=" width: 200px;"></td>
                                <?php //}else{?>
                                <input type="hidden" id="service_head_id_{{$i}}" name="service_head_id_{{$i}}" class="form-control" value="{{$result->service_head_id}}"></td>
                                <input type="hidden" id="service_master_code_{{$i}}" name="service_master_code_{{$i}}" class="form-control" value="{{$result->service_id}}">
                                <!-- <td nowrap="nowrap"><input type="text" id="test_result_{{$i}}" name="test_result_{{$i}}" class="form-control lab_input_value" data-rowID="{{$i}}" value=""></td> -->
                                <!-- <td nowrap="nowrap"><input type="text" id="test_comment_{{$i}}" name="test_comment_{{$i}}" class="form-control" value=""></td> -->
                                <?php //}?>
                                <td nowrap="nowrap">{{$test->lab_unit_name}}</td>
                                <td nowrap="nowrap">
                                    {{$lab_value_range}}
                                    
                                </td>
                                <!-- <td nowrap="nowrap">{{$result->lab_unit_id}}</td> -->
                                <?php if($i==1){?>
                                <td nowrap="nowrap">
                                    <!-- <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:right;" >Print</a> -->
                                    <?php if($page_data['lab_report']){?>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 labReportInvoice" style="float:right;" data-request_id="{{$page_data['lab_report']->request_id}}" data-timestamp="{{$page_data['lab_report']->timestamp}}"  data-lab_reportId="{{$page_data['lab_report']->id}}">Print</a>
                                    <?php } else{?>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:right;" onClick="get_danger_alert_msg('Lab Reporting is not Completed Yet.')" >Print</a>
                                    <?php }?>
                                </td>
                                <?php }else{ ?>
                                <td nowrap="nowrap">
                                    
                                </td>
                                <?php }?>
                            </tr>
                            <?php } } }else{?>
                            <tr>
                                <td colspan="25" align-item="center">No Data Found!</td>
                            </tr>
                            <?php }?>
                            <tr>
                                <td colspan="9"></td>
                                <td></td>
                                <td>
                                    <a href="{{url($page_data['back_url'])}}" class="btn btn-info m-r-20"> Calculate</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="form-group row">
                       <br>
                    </div>
                    <div class="form-group row">
                        <label class="col-lg-2 col-md-2 control-label">Technician </label>
                        <div class="col-lg-4 col-md-4">
                            <select name="technician_id" class="form-control searchWithDropDown" required>
                                <option value="">~~ Select One ~~</option>
                                <?php $users = DB::table('users')->select('id','name')->get();
                                    foreach($users as $user){ ?>
                                <option value="{{$user->id}}" <?php if($page_data['lab_report']->technician_id==$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                    <?php }?>
                            </select>
                        </div>
                        <label class="col-lg-2 col-md-2 control-label">Reported On </label>
                        <div class="col-lg-2 col-md-2">
                            <input type="text" name="reporting_at" class="form-control mdl-textfield__input flatpickr-input active" id="date" value="<?php echo date('d-m-Y');?>">
                        </div>
                        <div class="col-lg-2 col-md-2">
                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                            <a href="{{url($page_data['back_url'])}}" class="btn btn-default">Back</a>
                        </div>
                    </div>
                </div>
                <?php }?>
                </form>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
  <!-- open model for Patient -->
  <div class="modal fade" id="largeModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <!-- <h4 class="modal-title" id="exampleModalLabel">Modal title</h4> -->
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body " id="bar-parent5">
                    <div class="row">
                        <div class="form-group row">
                            <input type="hidden" class="search_token" name="_token" value="{{ csrf_token() }}" />
                            <label class="col-lg-2 col-md-2 control-label">Date </label>
                            <div class="col-lg-4 col-md-4">
                            <input type="hidden" class="lab_type" value="lab_report">
                            <input type="text" class="form-control mdl-textfield__input flatpickr-input active check_date" name="check_date" id="date" value="<?php echo date('d-m-Y');?>">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Type </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="service_type" class="form-control service_type">
                                    <option value="all">All</option>
                                    <option value="OPD">OPD</option>
                                    <option value="IPD">IPD</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                        <label class="col-lg-2 col-md-2 control-label">Department </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="service_department" class="form-control service_department">
                                    <option value="">~~ Select One ~~</option>
                                    @foreach($page_data['service_head'] as $department)
                                    <option value="{{$department->id}}">{{$department->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Status </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="service_status" class="form-control service_status">
                                    <option value="all">All</option>
                                    <option value="1">Done</option>
                                    <option value="0">Pending</option>
                                    <option value="0">Reject</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-scrollable" id="sale_print_receipt">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> ID		</th>
                                <th nowrap> Request No	 </th>
                                <th nowrap> Patient </th>
                                <th nowrap> Type </th>
                                <th nowrap> Status	 </th>
                            </tr>
                        </thead>
                        <tbody class="lab_response_data">
                            
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient -->
  <!-- open model for add new category -->
<div class="modal fade" id="cancel_lab_repoarting" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Cancellation Reason</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('laboratory/transaction/cancel-lab-verified-test')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Reason:<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <select name="cancellation_reson" class="form-control cancellation_reson" required>
                                <option value="">~~ Select One ~~</option>
                                <?php 
                                foreach($page_data['cancellation_reasons'] as $value1)
                                {?>
                                <option value="{{$value1->id}}">{{$value1->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="lab_sample_verify_id" value="{{$result_row->id}}">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Remarks<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="remarks" name="remarks"  placeholder="Reson Remarks" value="" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new item type -->
<!-- open model for memo popup -->
<div class="modal fade" id="memo_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <button type="button"  class="btn-close close_model" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('laboratory/update_lab_memo_by_code_id')}}" id="update_lab_memo_by_code_id_XXX">
                @csrf
                <div class="modal-body">
                    <div class="card-body " id="bar-parent5">
                        <div class="row">
                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12">
                                    <input type="hidden" name="testID" id="testID"  value="">
                                    <input type="hidden" name="testCode" id="testCode" value="">
                                    <input type="hidden" name="service_master_code" id="service_master_code" value="">
                                    <!-- <textarea name="testMemo" required="required" class="testMemo" id="formsummernote" cols="10" rows="5"> </textarea> -->
                                    <textarea id="editor" class="form-control testMemo" name="testMemo">
                                        
                                    </textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-8 col-md-8 control-label"> </label>
                                <div class="col-lg-4 col-md-4">
                                    <button class="btn btn-info m-r-20" style="float:right;"> Save</button> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
           
        </div>
    </div>
</div>
<!-- close model for memo popup -->
@endsection()
