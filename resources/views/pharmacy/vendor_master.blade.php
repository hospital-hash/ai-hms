@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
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
                </ol>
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
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th>  Code </th>
                                        <th>  Name </th>
                                        <th> Mobile </th>
                                        <th> Email ID </th>
                                        <th> Address </th>
                                        <th> GST </th>
                                        <th> Create At </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->code}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->address}}</td>
                                        <td>{{@$result->gst_no}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <form method="post" action="{{url($page_data['status_url'])}}">
                                            @csrf
                                                <input type="hidden" name="id" value="{{@$result->id}}">
                                                <?php 
                                                    if(@$result->status==1)
                                                    {
                                                        $class = 'label label-sm label-success';
                                                        $class_name = 'Active';
                                                     }
                                                     else
                                                     {
                                                         $class="label label-sm label-danger";
                                                         $class_name = 'Inactive';
                                                     }
                                                ?>
                                                <button type="submit" class="{{$class}}">{{$class_name}}</button>
                                                <!-- <button type="submit" class="btn btn-info m-r-20">Submit</button> -->
                                                
                                            </form>
                                        </td>
                                        <td>
                                            
                                            <form method="post" action="{{url('pharmacy/vendor-master-delete')}}">
                                            @csrf
                                                <a href="{{url('pharmacy/vendor-master-update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <input type="hidden" name="id" value="{{@$result->id}}">
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash-o "></i></button>
                                            </form>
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
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{?> {{url($page_data['store_url'])}}<?php }?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Code <span class="required"> * </span>  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="name" name="code"  placeholder=" Code" value="<?php if($id){?>{{@$row->code}}<?php }else{ echo 'VENDOR'.time();} ?> " required readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Vendor Name <span class="required"> * </span>  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="name" name="name"  placeholder="Company Name" value="{{@$row->name}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Vendor Type <span class="required"> * </span>  </label>
                                            <div class="col-sm-8">
                                                <select class="form-control" name="ph_vendor_type_id" required>
                                                    <?php 
                                                    $vendor_types = DB::table('ph_vender_types')->where('status',1)->get();
                                                    foreach($vendor_types as $vendor_type){
                                                    ?>
                                                    <option value="{{@$vendor_type->id}}" <?php if(@$row->ph_vendor_type_id==$vendor_type->id){echo 'selected';}?> >{{$vendor_type->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Mobile <span class="required"> * </span>  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="mobile" name="mobile"  placeholder=" Mobile Number" value="{{@$row->mobile}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Email  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="email" name="email"  placeholder="Email ID" value="{{@$row->email}}">
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="gender_id" value="">
                                    <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Gender  </label>
                                            <div class="col-sm-8">
                                            <select class="form-control" id="gender_id" name="gender_id" required>
                                                <option value="">~~ Select Gender ~~</option>
                                                <?php 
                                                    // $genders = DB::table('genders')->where('status',1)->get();
                                                    // foreach($genders as $gender){
                                                ?>
                                                <option value="{{$gender->id}}" <?php //if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                                <?php //}?>
                                            </select>
                                            </div>
                                        </div>
                                    </div> -->
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Address  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="address" name="address"  placeholder=" Address" value="{{@$row->address}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Country  </label>
                                            <div class="col-sm-8">
                                            <select name="country_id" class="form-control select_country">
                                            <option value="101">India</option>
                                            </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">State  </label>
                                            <div class="col-sm-8">
                                                <select class="form-control select_state" name="state_id" id="state-dropdown">
                                                <option value="">~~ Select State ~~</option>
                                                <?php 
                                                    $states = DB::table('states')->where('country_id','101')->get();
                                                    foreach($states as $state){
                                                ?>
                                                    <option value="<?php echo $state->id;?>" <?php if($row->state_id==$state->id){ echo 'selected'; }?>><?php echo $state->name;?></option>
                                                    
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">City  </label>
                                            <div class="col-sm-8">
                                                <select class="form-control select_city" name="city_id" id="city-dropdown">
                                                    <?php 
                                                    $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                                    if($city_qry){
                                                    ?>
                                                    <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                                    <?php }else{?>
                                                    <option value="">~~ Select City ~~</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Area  </label>
                                            <div class="col-sm-8">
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
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Pin  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control area_pin_code" id="pin_code"  name="pin_code" placeholder="Pin Code"  value="{{@$row->pin_code}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Phone  </label>
                                            <div class="col-sm-8">
                                                <input type="number" class="form-control" id="phone_no" name="phone_no"  placeholder=" Phone Number" value="{{@$row->phone_no}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> GST No.  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="gst_no" name="gst_no"  placeholder=" GST Number" value="{{@$row->gst_no}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> ID Type  </label>
                                            <div class="col-sm-8">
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
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> ID Number  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="id_number"  name="id_number" placeholder="ID Number"  value="{{@$row->id_number}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Pan Number  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="pan_no"  name="pan_no" placeholder="Pan Number"  value="{{@$row->pan_no}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Credit periode  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="credit_periode"  name="credit_periode" placeholder="Credit periode"  value="{{@$row->credit_periode}}">
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Company <span class="required"> * </span> </label>
                                            <div class="col-sm-8">
                                            <select class="form-control" multiple name="company_id[]" required>
                                                <option value="">~~ Select Company ~~</option>
                                                <?php 
                                                $companies = DB::table('ph_company_masters')->where('status',1)->get();
                                                foreach($companies as $company){
                                                ?>
                                                <option value="{{@$company->company_code}}" <?php if(@$row->company_id==$company->company_code){echo 'selected';}?> >{{$company->company_name}}</option>
                                                <?php }?>
                                            </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Bank Name  </label>
                                            <div class="col-sm-8">
                                                <select name="bank_name" class="form-control">
                                                <?php 
                                                $banks = DB::table('bank_masters')->where('status',1)->get();
                                                foreach($banks as $bank){
                                                ?>
                                                <option value="{{@$bank->id}}" <?php if(@$row->bank_name==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                                <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Name  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="account_holder_name"  name="account_holder_name" placeholder="Account Holder Name"  value="{{@$row->account_holder_name}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> Account Number  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="account_no"  name="account_no" placeholder="Account Number"  value="{{@$row->account_no}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label"> IFSC Code </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="ifsc_code"  name="ifsc_code" placeholder="IFSC Code"  value="{{@$row->ifsc_code}}">
                                            </div>
                                        </div>
                                    </div>

                                </div>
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
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close form here -->
    </div>
</div>
@endsection()