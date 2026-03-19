@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <!-- <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol> -->
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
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
                                    <a href="{{url('hr-payroll/employee/doctor/doctor-features')}}" id="addRow"
                                        class="btn btn-info btn-circle" >
                                        Doctor Features <i class="fa fa-plus"></i>
                                    </a>&nbsp;
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th>  Code </th>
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
                                        <td>{{@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td>{{@$result->member_code}}</td>
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <td>
                                            <a href="{{url('hr-payroll/employee/doctor-master-status/'.@$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('hr-payroll/employee/doctor-master-update/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('hr-payroll/employee/doctor-master-delete/'.@$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <h4 class="mb-4 font-weight-bold text-primary">Personal Information</h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="member_type">Doctor Type <span class="required_asterisk">*</span> </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="member_type" name="member_type" required>
                                        <option value="Internal">Internal</option>
                                        <option value="External">External</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor Code  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="member_code" readonly="readonly" id="member_code" required="required" value="<?php if($row->member_code){ echo $row->member_code ;}else{ echo time();}?>">
                                </div>
                                
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="first_name" id="first_name"  required="required" value="{{@$row->first_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Middle Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="middle_name" id="middle_name" value="{{@$row->middle_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="last_name" id="last_name" value="{{@$row->last_name}}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Email ID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="email" name="email"   value="{{@$row->email}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Mobile Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="mobile" name="mobile" required="required" value="{{@$row->mobile}}" >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Date of Birth </label>
                                    
                                <div class="col-lg-2 col-md-2">
                                    <input type="date" class="form-control" id="dob" name="dob" value="{{@$row->dob}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="age" name="age"  value="{{@$row->age}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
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
                                <label class="col-lg-2 col-md-2 control-label">Marital Status  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="marital_id" name="marital_id" required>
                                        <?php 
                                            $maritals = DB::table('maritals')->where('status',1)->get();
                                            foreach($maritals as $marital){
                                        ?>
                                        <option value="{{$marital->id}}" <?php if(@$row->marital_id==$marital->id){echo 'selected';}?> >{{$marital->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Title </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="guardian_of" name="guardian_of">
                                        <option value="S/O" <?php if(@$row->guardian_of=='S/O'){ echo 'Selected';}?> >S/O</option>
                                        <option value="D/O" <?php if(@$row->guardian_of=='D/O'){ echo 'Selected';}?> >D/O</option>
                                        <option value="C/O" <?php if(@$row->guardian_of=='C/O'){ echo 'Selected';}?> >C/O</option>
                                        <option value="W/O" <?php if(@$row->guardian_of=='W/O'){ echo 'Selected';}?> >W/O</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="guardian_name" name="guardian_name" value="{{@$row->guardian_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Joining Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{@$row->joining_date}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Religion </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="religion_id" name="religion_id">
                                        <?php 
                                            $religions = DB::table('religions')->where('status',1)->get();
                                            foreach($religions as $religion){
                                        ?>
                                        <option value="{{$religion->id}}" <?php if(@$row->religion_id==$religion->id){echo 'selected';}?> >{{$religion->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Month </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="experience_month" name="experience_month"   value="{{@$row->experience_month}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Year </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="experience_year" name="experience_year" value="{{@$row->experience_year}}">
                                </div>
                            </div>
                            <h4 class="mb-4 font-weight-bold text-primary">Qualification & Experience</h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Reg. No. </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="reg_no" name="reg_no" value="{{@$row->reg_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">License No.</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="dr_license_no" name="dr_license_no" value="{{@$row->dr_license_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor Specialty</label>
                                    
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="dr_specialty_id" name="dr_specialty_id" >
                                        <?php 
                                            $dr_spcs = DB::table('doctor_specialties')->where('status',1)->get();
                                            foreach($dr_spcs as $dr_spc){
                                        ?>
                                        <option value="{{$dr_spc->id}}" <?php if(@$row->dr_specialty_id==$dr_spc->id){echo 'selected';}?> >{{$dr_spc->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="department_id" name="department_id" required>
                                        <?php 
                                            $sub_departments = DB::table('hospital_sub_departments')->where('status',1)->get();
                                            foreach($sub_departments as $sub_department){
                                        ?>
                                        <option value="{{$sub_department->id}}" <?php if(@$row->department_id==$sub_department->id){echo 'selected';}?> >{{$sub_department->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Designation <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="designation_id" name="designation_id" required>
                                        <?php 
                                            $designations = DB::table('designation_masters')->where('status',1)->get();
                                            foreach($designations as $designation){
                                        ?>
                                        <option value="{{$designation->id}}" <?php if(@$row->designation_id==$designation->id){echo 'selected';}?> >{{$designation->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Employer  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="last_employer"  name="last_employer"  value="{{@$row->last_employer}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Last Designation  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="last_designation"  name="last_designation"  value="{{@$row->last_designation}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Salary  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="last_salary"  name="last_salary" maxlength="10" value="{{@$row->last_salary}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Basic Salary  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="basic_salary"  name="basic_salary" maxlength="10"  value="{{@$row->basic_salary}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">PF No  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="pf_no"  name="pf_no"  value="{{@$row->pf_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Qualification  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="last_qualification"  name="last_qualification" value="{{@$row->last_qualification}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID Type  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="id_type"  name="id_type">
                                        <?php 
                                            $id_types = DB::table('id_types')->where('status',1)->get();
                                            foreach($id_types as $id_type){
                                        ?>
                                        <option value="{{$id_type->id}}" <?php if(@$row->id_type==$id_type->id){echo 'selected';}?> >{{$id_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">ID Number  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="id_number"  name="id_number"  value="{{@$row->id_number}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">PAN No.  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="pan_no"  name="pan_no"  value="{{@$row->pan_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Unit  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="unit"  name="unit" >
                                        <?php 
                                            $units = DB::table('doctor_units')->where('status',1)->get();
                                            foreach($units as $unit){
                                        ?>
                                        <option value="<?php echo $unit->id;?>"><?php echo $unit->unit_name;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Web Site  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="website"  name="website"  value="{{@$row->website}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Device Id  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="device_id"  name="device_id"  value="{{@$row->device_id}}">
                                </div>
                                
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Designation Detail  </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <textarea class="form-control" id="designation_detail"  name="designation_detail">{{@$row->designation_detail}}</textarea>
                                </div>
                            </div>
                            <h4 class="mb-4 font-weight-bold text-primary">Address</h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Contact Address  </label>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <textarea class="form-control" id="local_address"  name="local_address">{{@$row->local_address}}</textarea>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Country  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="country_id"  name="country_id"  value="{{@$row->country_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">State  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="state_id"  name="state_id" value="{{@$row->state_id}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">City  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="city_id"  name="city_id" value="{{@$row->city_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Area </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="area"  name="area" value="{{@$row->area}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Pin Code  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="pin_code"  name="pin_code"  value="{{@$row->pin_code}}">
                                </div>
                            </div>
                            <h4 class="mb-4 font-weight-bold text-primary">Contact Information</h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Other Mobile  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="other_mobile"  name="other_mobile"  value="{{@$row->other_mobile}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Blood Group  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="blood_group_id"  name="blood_group_id">
                                        <?php 
                                            $blood_groups = DB::table('blood_groups')->where('status',1)->get();
                                            foreach($blood_groups as $blood_group){
                                        ?>
                                        <option value="{{$blood_group->id}}" <?php if(@$row->blood_group_id==$blood_group->id){echo 'selected';}?> >{{$blood_group->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Height{cm}  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="height"  name="height"  value="{{@$row->height}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">No.of Son  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="number_of_son"  name="number_of_son" value="{{@$row->number_of_son}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">No.of Daughter </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="number_of_daughter"  name="number_of_daughter  value="{{@$row->number_of_daughter}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Birth Mark  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control" id="birth_mark"  name="birth_mark"  value="{{@$row->birth_mark}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Report Verify  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="form-control" id="report_varify"  name="report_varify">
                                        <option value="Endoscopy" <?php if(@$row->report_varify=='Endoscopy'){echo 'selected';}?> >Endoscopy</option>
                                        <option value="Neurology" <?php if(@$row->report_varify=='Neurology'){echo 'selected';}?> >Neurology</option>
                                        <option value="Cardiology" <?php if(@$row->report_varify=='Cardiology'){echo 'selected';}?> >Cardiology</option>
                                    </select>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    OPD <input type="checkbox"  id="opd"  name="opd" <?php if(@$row->opd=='OPD'){ echo 'checked';}?>  value="OPD"> &nbsp;&nbsp;&nbsp;
                                    Admitted Doctor <input type="checkbox" id="admitted_doctor"  name="admitted_doctor"  value="Admitted Doctor" <?php if(@$row->admitted_doctor=='Admitted Doctor'){ echo 'checked';}?> > &nbsp;&nbsp;&nbsp;
                                    Operative <input type="checkbox" id="operative"  name="operative"  value="Operative" <?php if(@$row->operative=='Operative'){ echo 'checked';}?> > &nbsp;&nbsp;&nbsp;
                                </div>
                                
                            </div>
                            <h4 class="mb-4 font-weight-bold text-primary">Images & Signature</h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Dr. Photo  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="file" class="form-control" id="profile_photo"  name="profile_photo">
                                    <input type="hidden" name="old_profile_photo" value="{{@$row->profile_photo}}">
                                </div>
                                <?php if(@$row->profile_photo){?>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <img src="{{url('members/profile/'.@$row->profile_photo)}}" style="width:100px;">
                                </div>
                                <?php }?>
                                <label class="col-lg-2 col-md-2 control-label">Dr. Signature  </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="file" class="form-control" id="member_signature"  name="member_signature">
                                    <input type="hidden" name="old_member_signature" value="{{@$row->member_signature}}">
                                </div>
                                <?php if(@$row->member_signature){?>
                                
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <img src="{{url('members/signature/'.@$row->member_signature)}}" style="width:100px;">
                                </div>
                                <?php }?>
                            </div>
                            <h4 class="mb-4 font-weight-bold text-primary"><strong>Salary & Commissions</strong></h4>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="current_salary">Salary  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" maxlength="10" value="{{@$row->current_salary}}" id="current_salary"  name="current_salary" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="incentive_percent">IPD Incentive % <span class="required_asterisk">*</span> </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" maxlength="3" value="{{@$row->incentive_percent}}" id="incentive_percent"  name="incentive_percent" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="opd_incentive_percent">OPD Incentive % <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" maxlength="3" value="{{@$row->opd_incentive_percent}}" id="opd_incentive_percent"  name="opd_incentive_percent" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="ot_hospital_incentive_percent">OT Hospital Incentive % <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" value="{{@$row->ot_hospital_incentive_percent}}" maxlength="3" id="ot_hospital_incentive_percent"  name="ot_hospital_incentive_percent" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="ot_pharmacy_incentive_percent">OT Pharmacy Incentive % <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" value="{{@$row->ot_pharmacy_incentive_percent}}" id="ot_pharmacy_incentive_percent" maxlength="3" name="ot_pharmacy_incentive_percent" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="personal_incentive_percent">Personal Incentive % <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" value="{{@$row->personal_incentive_percent}}" id="personal_incentive_percent" maxlength="3" name="personal_incentive_percent" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="personal_incentive_percent">Inter Department Incentive % <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="text" class="form-control allow_only_mobile_number" value="{{@$row->inter_department_incentive_percent}}" id="inter_department_incentive_percent" maxlength="3" name="inter_department_incentive_percent" required>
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