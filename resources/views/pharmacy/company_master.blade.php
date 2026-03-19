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
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Company Code </th>
                                        <th> Company Name </th>
                                        <th> Contact No </th>
                                        <th> Address </th>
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
                                        <td>{{@$result->company_code}}</td>
                                        <td>{{@$result->company_name}}</td>
                                        <td>{{@$result->contact_number}}</td>
                                        <td>{{@$result->address}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <form method="post" action="{{url('pharmacy/company-master-status')}}">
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
                                            
                                            <form method="post" action="{{url('pharmacy/company-master-delete')}}">
                                            @csrf
                                                <a href="{{url('pharmacy/company-master-update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
                                                class="col-sm-3 control-label">Company Code  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="name" name="company_code"  placeholder="Company Code" value="<?php if($id){?>{{@$row->company_code}}<?php }else{ echo time();} ?> " required readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Name  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="name" name="company_name"  placeholder="Company Name" value="{{@$row->company_name}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Company Mobile  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="name" name="company_mobile"  placeholder="Company Mobile Number" value="{{@$row->contact_number}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Company Address  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="name" name="company_address"  placeholder="Company Address" value="{{@$row->address}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Country  </label>
                                            <div class="col-sm-9">
                                            <select name="country_id" class="form-control select_country" required="required">
                                                <option value="101">India</option>
                                            </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">State  </label>
                                            <div class="col-sm-9">
                                                <select class="form-control select_state" name="state_id" id="state-dropdown" required="required">
                                                <option value="">~~ Select State ~~</option>
                                                <?php 
                                                    $states = DB::table('states')->where('country_id','101')->get();
                                                    foreach($states as $state){
                                                ?>
                                                    <option value="<?php echo $state->id;?>" <?php if($row->state==$state->id){ echo 'selected'; }?>><?php echo $state->name;?></option>
                                                    
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">City  </label>
                                            <div class="col-sm-9">
                                                <select class="form-control select_city" name="city_id" id="city-dropdown" required="required">
                                                    <?php 
                                                    $city_qry = DB::table('cities')->where('id',$row->city)->first();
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
                                                class="col-sm-3 control-label">Area  </label>
                                            <div class="col-sm-9">
                                                <select class="form-control select_area" name="area" id="area-dropdown">
                                                    <?php 
                                                    $city_qry = DB::table('cities')->where('id',$row->city)->first();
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
                                                class="col-sm-3 control-label">Pin  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control area_pin_code" id="pin_code"  name="pin_code" placeholder="Pin Code"  value="{{@$row->pin_code}}">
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