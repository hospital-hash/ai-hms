@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_form">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th>  UHID </th>
                                        <th> Email ID </th>
                                        <th> Mobile No. </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->title.' '.$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td>{{@$result->patient_code}}</td>
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <td>
                                            <a href="{{url('opd/patient-status/'.@$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('opd/patient-update/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('opd/patient-delete/'.@$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_list';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" class="submit_form" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                <a href="{{url('opd/patient-list')}}" class="btn btn-info m-r-20">Patient List</a>
                <a href="{{url('opd/transaction/patient-search')}}" class="btn btn-info m-r-20">Patient Search</a>
                    @csrf
                    <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Appt. No. <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="appt_number" readonly="readonly" id="appt_number"  value="<?php echo mt_rand(00000000,9999999999);?>">
                                </div>
                                <?php 
                                    $start_date = date('Y-m-d').' 00:00:00'; 
                                    $end_date =  date('Y-m-d').' 23:59:59';
                                    $total_consultation = DB::table('patients')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
                                    if(count($total_consultation)>0)
                                    {
                                        $uhid_no = count($total_consultation)+1;
                                    }
                                    else
                                    {
                                        $uhid_no = 1;
                                    }
                                ?>
                                <label class="col-lg-2 col-md-2 control-label">UHID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="member_code" readonly="readonly" id="member_code" required="required" value="<?php if(@$row->patient_code){ echo @$row->patient_code;}else{ echo get_today_order_id('UHID', 'patients'); } ?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Date  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly="readonly" value="<?php echo date('d-m-Y',time());?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name <span class="required_asterisk">*</span></label>
                                <div class="col-lg-1 col-md-1">
                                    <select class="form-control" name="title" style="width: 60px;">
                                        <option value="Mr.">Mr.</option>
                                        <option value="Mrs.">Mrs.</option>
                                        <option value="Ms.">Ms.</option>
                                        <option value="Dr.">Dr.</option>
                                        <option value="Baby of">Baby of</option>
                                        <option value="Master">Master</option>
                                        <option value="New Born">New Born</option>
                                    </select>
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control allow_only_name_without_space" name="first_name" id="first_name"  required="required" value="{{@$row->first_name}}" style="width: 152%; margin-left: -46px;">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Middle Name 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="middle_name" id="middle_name"  value="{{@$row->middle_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Name  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_name_without_space" name="last_name" id="last_name"  value="{{@$row->last_name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date of Birth <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <input type="text" class="form-control mdl-textfield__input" name="dob"  id="date" value="<?php //if(@$row->dob){echo @$row->dob;}else{echo date('d-m-Y',time());}?>"> -->
                                    <!-- <input type="date" class="form-control" id="date-input" name="dob"> -->
                                    <input type="date" id="date-input" name="dob" value="{{$row->dob}}" class="form-control">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age 
                                </label>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control" id="no_of_year" required name="no_of_year"  value="{{@$row->years}}">
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control" id="no_of_month" name="no_of_month"  value="{{@$row->months}}">
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control" id="no_of_days" name="no_of_days"  value="{{@$row->days}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Gender  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="gnder_id" name="gnder_id" required>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Marital Status <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="marital_id" name="marital_id" required>
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $maritals = DB::table('maritals')->where('status',1)->get();
                                            foreach($maritals as $marital){
                                        ?>
                                        <option value="{{$marital->id}}" <?php if(@$row->marital_id==$marital->id){echo 'selected';}?> >{{$marital->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian of  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="guardian_of" name="guardian_of" >
                                        <option value="">~~ Select Gurdian ~~</option>
                                        <option value="Daughter" <?php if(@$row->guardian_of=='Daughter'){ echo 'Selected';}?> >Daughter</option>
                                        <option value="Daughter-in-law" <?php if(@$row->guardian_of=='Daughter-in-law'){ echo 'Selected';}?> >Daughter-in-law</option>
                                        <option value="Father" <?php if(@$row->guardian_of=='Father'){ echo 'Selected';}?> >Father</option>
                                        <option value="Grand Father" <?php if(@$row->guardian_of=='Grand Father'){ echo 'Selected';}?> >Grand Father</option>
                                        <option value="Husband" <?php if(@$row->guardian_of=='Husband'){ echo 'Selected';}?> >Husband</option>
                                        <option value="Mother" <?php if(@$row->guardian_of=='Mother'){ echo 'Selected';}?> >Mother</option>
                                        <option value="Son" <?php if(@$row->guardian_of=='Son'){ echo 'Selected';}?> >Son</option>
                                        <option value="Son-in-law" <?php if(@$row->guardian_of=='Son-in-law'){ echo 'Selected';}?> >Son-in-law</option>
                                        <option value="Wife" <?php if(@$row->guardian_of=='Wife'){ echo 'Selected';}?> >Wife</option>
                                        <option value="Other" <?php if(@$row->guardian_of=='Other'){ echo 'Selected';}?> >Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="guardian_name" name="guardian_name" value="{{@$row->guardian_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Blood Group
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="blood_group_id"  name="blood_group_id">
                                        <option value="">~~ Select Blood Group ~~ </option>
                                        <?php 
                                            $blood_groups = DB::table('blood_groups')->where('status',1)->get();
                                            foreach($blood_groups as $blood_group){
                                        ?>
                                        <option value="{{$blood_group->id}}" <?php if(@$row->blood_group_id==$blood_group->id){echo 'selected';}?> >{{$blood_group->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label">Occupation
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="occupation" name="occupation"  value="{{@$row->occupation}}">
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Religion
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="religion_id" name="religion_id">
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $religions = DB::table('religions')->where('status',1)->get();
                                            foreach($religions as $religion){
                                        ?>
                                        <option value="{{$religion->id}}" <?php if(@$row->religion_id==$religion->id){echo 'selected';}?> >{{$religion->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="mobile">Mobile 1<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number" id="mobile" name="mobile"  required="required" value="{{@$row->mobile}}" maxlength="10">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Mobile 2
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number" id="other_mobile"  name="other_mobile" maxlength="10"  value="{{@$row->other_mobile}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Address<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control" id="local_address" required name="local_address" value="{{@$row->local_address}}"></input>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Country<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="country_id" class="form-control select_country" required="required">
                                        <?php $countries = DB::table('countries')->get();?>
                                        <option value="101">India</option>

                                        <?php foreach($countries as $country){?>
                                        <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                        <?php }?>
                                    </select>
                                    <!-- <input type="text" class="form-control" id="country_id"  name="country_id"   value="{{@$row->country_id}}"> -->
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">State<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_state" name="state_id" id="state-dropdown" required="required">
                                    <?php 
                                        $stateResults = DB::table('states')->where('country_id',101)->get();
                                        $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                        if($state_qry){
                                    ?>
                                        <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                        <option value="">~~ Select State ~~</option>
                                        <?php }else{?>
                                        <option value="">~~ Select State ~~</option>
                                        <?php 
                                            foreach($stateResults as $stateResult){    
                                        ?>
                                        <option value="{{$stateResult->id}}" <?php if($stateResult->id==38){echo 'selected';}?> >{{$stateResult->name}}</option>
                                        <?php } }?>
                                    </select>
                                    <!-- <input type="text" class="form-control" id="state_id"  name="state_id"   value="{{@$row->state_id}}"> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">City<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_city" name="city_id" id="city-dropdown" required="required">
                                        <?php 
                                        $cityResults = DB::table('cities')->where('state_id',38)->get();
                                        $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                        if($city_qry){
                                        ?>
                                        <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                        <?php }else{?>
                                        <option value="">~~ Select City ~~</option>
                                        <?php 
                                            foreach($cityResults as $cityResult){    
                                        ?>
                                        <option value="{{$cityResult->id}}"  >{{$cityResult->name}}</option>
                                        <?php } }?>
                                    </select>
                                    <!-- <input type="text" class="form-control" id="city_id"  name="city_id"   value="{{@$row->city_id}}"> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Area
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_area" name="area" id="area-dropdown">
                                        <?php 
                                        $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                        if($city_qry){
                                        ?>
                                        <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                        <?php }else{?>
                                        <option value="">~~ Select Area ~~</option>
                                        <?php }?>
                                    </select>
                                    <!-- <input type="text" class="form-control" id="area"  name="area"  value="{{@$row->area}}"> -->
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Pin Code
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control area_pin_code" id="pin_code"  name="pin_code"   value="{{@$row->pin_code}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID Type
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="id_type"  name="id_type">
                                        <option value="">~~ Select ID Type ~~ </option>
                                        <?php 
                                            $id_types = DB::table('id_types')->where('status',1)->get();
                                            foreach($id_types as $id_type){
                                        ?>
                                        <option value="{{$id_type->id}}" <?php if(@$row->id_type==$id_type->id){echo 'selected';}?> >{{$id_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID Number
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="id_number"  name="id_number"  value="{{@$row->id_number}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Pan Number
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" id="pan_no"  name="pan_no"   value="{{@$row->pan_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Schemes<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="scheme_id" id="scheme_id" class="form-control searchWithDropDown">
                                        <option value="2">Self</option>
                                        <?php 
                                            $schemes = DB::table('tpa_masters')->where('status',1)->get();
                                            foreach($schemes as $scheme){
                                        ?>
                                        <option value="{{$scheme->id}}" <?php if(@$row->scheme_id==$scheme->id){echo 'selected';}?> >{{$scheme->credit_compay}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Email ID
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="email" name="email" value="{{@$row->email}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Remarks
                                </label>
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control" id="remarks"  name="remarks">{{@$row->remarks}}</input>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label"><strong> OPD Consultation?</strong></label>
                                <div class="col-lg-6 col-md-6">
                                    Yes <input type="radio" name="consultation_status" value="yes" checked> &nbsp;&nbsp;&nbsp;&nbsp;
                                    No <input type="radio" name="consultation_status" value="no"> &nbsp;&nbsp;&nbsp;&nbsp;
                                </div>
                            </div>
                            
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div class="form-group">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- close form here -->
    </div>
</div>
@endsection()