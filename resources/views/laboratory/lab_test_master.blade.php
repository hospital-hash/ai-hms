@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body " id="bar-parent5">
                            <?php if($id==true && $timestamp==true){?>
                            <form method="post" action="{{url('laboratory/master/'.$id.'/update-lab-test-master/'.$timestamp)}}" autocomplete="off">
                            <input type="hidden" name="test_code" id="test_code" value="{{$page_data['row']->test_code}}"> 
                            <?php }else{?>
                            <form method="post" action="{{url('laboratory/master/store-lab-test-master')}}" autocomplete="off">
                            <input type="hidden" name="test_code" id="test_code" value="{{get_today_order_id('TEST', 'lab_test_masters')}}"> 
                            <?php }?>
                                <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
                                
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Main Group </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="main_group_id"  id="main_group_id" required>
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['main_group'] as $value)
                                            <option value="{{$value->id}}"@if($page_data['row']->lab_main_group_id==$value->id) selected @endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Sub Group
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="sub_group_id"  id="sub_group_id">
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['sub_group'] as $value1)
                                                <option value="{{$value1->id}}"@if($page_data['row']->lab_sub_group_id==$value1->id) selected @endif>{{$value1->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Test Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="test_name" value="<?php echo $page_data['row']->test_name;?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Lab Unit </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="lab_unit_id"  id="lab_unit_id">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['lab_unit'] as $value2)
                                            <option value="{{$value2->id}}" @if($page_data['row']->lab_unit_id==$value2->id) selected @endif>{{$value2->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Report Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="lab_report_type_id"  id="lab_report_type_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['lab_report_type'] as $value4)
                                                <option value="{{$value4->id}}"@if($page_data['row']->lab_report_type_id==$value4->id) selected @endif>{{ $value4->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Order By
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="order_by"  id="order_by" required>
                                                <option value="">~~ Select One ~~</option>
                                                @for($i=1; $i<'3000'; $i++)
                                                <option value="{{$i}}" @if($page_data['row']->order_by_test==$i) selected @endif>{{$i}}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="lab_method_id" class="col-lg-2 col-md-2 control-label">
                                            Method 
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#lab_method">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                        <select class="form-control searchWithDropDown" name="lab_method_id"  id="lab_method_id">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['method'] as $method)
                                            <option value="{{$method->id}}" @if($page_data['row']->lab_method_id==$method->id) selected @endif>{{$method->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <label for="lab_organism_id" class="col-lg-2 col-md-2 control-label">	
                                            Organism
                                            <a href="{{url('laboratory/master/manage-organism')}}">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                            <select class="form-control searchWithDropDown" name="lab_organism_id"  id="lab_organism_id">
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['organism'] as $organism)
                                                <option value="{{$organism->id}}"@if($page_data['row']->lab_organism_id==$organism->id) selected @endif>{{ $organism->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Time Duration </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="time_duration_mint_hour"  id="time_duration_mint_hour">
                                            <option value="">~~ Select One ~~</option>
                                            <option value="Minutes" @if($page_data['row']->time_duration_mint_hour=="Minutes") selected @endif>Minutes</option>
                                            <option value="Hour" @if($page_data['row']->time_duration_mint_hour=="Hour") selected @endif>Hours</option>
                                        </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="time_duration_number"  id="time_duration_number" value="<?php echo $page_data['row']->time_duration_number;?>" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-6 col-md-6">
                                            <label>Interpretation</label>
                                            <textarea name="interpretation" id="formsummernote" cols="15" rows="5">
                                                <?php echo $page_data['row']->interpretation;?>
                                            </textarea>
                                        </div>
                                        <div class="col-lg-6 col-md-6" id="<?php if($page_data['row']->lab_report_type_id==2){echo '';}else{ echo 'lab_report_type_memo';}?>">
                                            <label>Memo</label>
                                            <textarea id="editor" class="form-control" name="lab_test_memo">
                                                {{$page_data['row']->lab_test_memo}}
                                            </textarea>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Normal Value </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" id="normal_value" class="form-control" name="normal_value" value="">
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <input type="text" class="form-control" name="normal_value_detail" id="normal_value_detail" value="<?php echo $page_data['row']->normal_value_detail;?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Gender
                                        </label>
                                        <div class="col-lg-2 col-md-2" >
                                        <select class="form-control" name="gender_id"  id="gender_id">
                                                <option value="">~~ Select One ~~</option>
                                                <?php $genders = DB::table('genders')->where('status',1)->get(); ?>
                                                @foreach($genders as $gender)
                                                <option value="{{$gender->id}}" @if($page_data['row']->gender_id==$gender->id) selected @endif>{{$gender->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Panic Value Lower </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="panic_value_lower"  id="panic_value_lower" value="0">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Panic Value Higher </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="panic_value_higher"  id="panic_value_higher" value="0">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Age From</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="age_from_number"  id="age_from_number" value="<?php echo $page_data['row']->age_from_number;?>">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="age_from_month_year_days"  id="age_from_month_year_days">
                                                <option value="year" @if($page_data['row']->age_from_month_year_days=="year") selected @endif>Year(s)</option>
                                                <option value="month" @if($page_data['row']->age_from_month_year_days=="month") selected @endif>Month(s)</option>
                                                <option value="day" @if($page_data['row']->age_from_month_year_days=="day") selected @endif>Day(s)</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Age To </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="age_to_number"  id="age_to_number" value="<?php echo $page_data['row']->age_to_number;?>">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="age_to_month_year_days"  id="age_to_month_year_days">
                                                <option value="year" @if($page_data['row']->age_to_number=="year") selected @endif>Year(s)</option>
                                                <option value="month" @if($page_data['row']->age_to_number=="month") selected @endif>Month(s)</option>
                                                <option value="day" @if($page_data['row']->age_to_number=="day") selected @endif>Day(s)</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            <button type="submit" class="btn btn-info m-r-20" id="add_test_details">Add</button> 
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row" id="show_lab_demo_detail">
                                    
                                    </div>
                                    <?php if(count($page_data['test_detail'])>0){?>
                                    <div class="form-group row">
                                        <table class="table table-striped table-hover full-width"
                                        id="example4">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Gender </th>
                                                    <th> Normal Value Range	 </th>
                                                    <th> Normal Value	 </th>
                                                    <th> Panic Value Lower	 </th>
                                                    <th> Panic Value Higher	 </th>
                                                    <th> Age From	 </th>
                                                    <th> Age To	 </th>
                                                    <th> Action </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php $i=1;
                                            foreach($page_data['test_detail'] as $test_detail){
                                            ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i++}}</td>
                                                    <td>{{get_gender_by_id($test_detail->gender_name)->name}}</td>
                                                    <td>{{$test_detail->normal_value_range}}</td>
                                                    <td>{{$test_detail->normal_value_detail}}</td>
                                                    <td>{{$test_detail->panic_value_lower}}</td>
                                                    <td>{{$test_detail->panic_value_higher}}</td>
                                                    <td>{{$test_detail->age_from_number.' '.$test_detail->age_from_month_year_days}}</td>
                                                    <td>{{$test_detail->age_to_number.' '.$test_detail->age_to_month_year_days}}</td>
                                                    <td><a href="javascript:void(0)" data-id="{{$test_detail->id}}" class="btn btn-danger btn-xs test_detail_id">
                                                    <i class="fa fa-trash-o "></i>
                                                </a></td>
                                                </tr>
                                            <?php } ?>
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php }?>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Text Remarks </label>
                                        <div class="col-lg-7 col-md-7">
                                            <input type="text" class="form-control" name="test_remarks"  id="test_remarks"value="<?php echo $page_data['row']->test_remarks;?>">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20" id="add_test_remark">Add</button> 
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8" id="show_lab_demo_remarks">
                                            
                                        </div>
                                    </div>
                                    <?php if(count($page_data['test_remarks'])>0){?>
                                    <div class="form-group row show_lab_demo_detail">
                                        <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th> Sr No	 </th>
                                                <th> Remarks </th>
                                                <th> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i=1;
                                            foreach($page_data['test_remarks'] as $remark){
                                            ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i++}}</td>
                                                    <td>{{$remark->remarks}}</td>
                                                    
                                                    <td><a href="javascript:void(0)" data-id="{{$remark->id}}" class="btn btn-danger btn-xs test_remark_id">
                                                    <i class="fa fa-trash-o "></i>
                                                </a></td>
                                                </tr>
                                            <?php } ?>
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php }?>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Service Head </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="service_head_id" class="form-control service_head_id" id="service_head_id">
                                                <option value="">~~ Select Service Head ~~</option>
                                                @foreach($page_data['service_head'] as $service_head)
                                                <option value="{{$service_head->id}}"@if($page_data['row']->service_head_id==$service_head->id) selected @endif>{{$service_head->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Service </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="service_master_code" class="form-control service_master_id" id="service_master_id">
                                                @if($page_data['row']->service_master_code)
                                                <option value="{{$page_data['row']->service_master_code}}">{{$page_data['row']->service_master_name}}</option>
                                                @else
                                                <option value="">~~ Select One ~~</option>
                                                @endif()
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20" id="add_test_services">Add</button> 
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8" id="show_lab_demo_services">
                                            
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('laboratory/master/reset-lab-test-master')}}" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Test Name		</th>
                                        <th nowrap> Service Head	 </th>
                                        <th nowrap> Services	 </th>
                                        <th nowrap> Sub Group	 </th>
                                        <th nowrap> Main Group	 </th>
                                        <th nowrap> Report Type	 </th>
                                        <th nowrap> Unit	 </th>
                                        <th nowrap> Edit	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $lab_test_services = DB::table('lab_test_services')->where(['test_code'=>$result->test_code])->get();
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->test_name}}</td>
                                        <td nowrap>{{$result->service_head_name}}</td>
                                        <td >
                                            <?php  
                                                if($result->service_master_name)
                                                {
                                                    echo $result->service_master_name;
                                                }
                                                else
                                                {
                                                    foreach($lab_test_services as $lab_test_service)
                                                    {
                                                        // echo $lab_test_service->service_master_id;
                                                        echo get_service_master_code($lab_test_service->service_master_id)->service_name.', ';
                                                    }
                                                }
                                                    
                                            ?>
                                            </td>
                                        <td nowrap>{{$result->lab_main_group_name}}</td>
                                        <td nowrap>{{$result->lab_sub_group_name}}</td>
                                        
                                        
                                        <td nowrap>{{$result->lab_report_type_name}}</td>
                                        <td nowrap>{{$result->lab_unit_name}}</td>
                                        <td nowrap>
                                            <a href="{{url('laboratory/master/'.$result->id.'/delete-lab-test-master/'.$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$result->id.'/edit-lab-test-master/'.$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        </td nowrap>
                                    <tr>
                                    <?php } }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        <!-- open model for chief complain -->
        <div class="modal fade" id="lab_method" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Method</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('laboratory/master/store-lab-method')}}" method="post" id="form_sample_1" class="form-horizontal submit_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-body">
                            <div class="form-group row">
                                <label class="control-label col-md-2" style="margin-top:-6px;"> Name<span class="required"> * </span>
                                </label>
                                <div class="col-md-9">
                                    <input type="text" name="name" required  class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close model for chief complain -->
    </div>
</div>

@endsection()
