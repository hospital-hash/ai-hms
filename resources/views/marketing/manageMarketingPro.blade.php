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
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label" for="name">Name </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="name" id="name" class="form-control" value="{{@$postData['name']}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label" for="mobile">Mobile </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="mobile" id="mobile" class="form-control" value="{{@$postData['mobile']}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label" for="email">Email ID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="email" name="email" id="email" class="form-control" value="{{@$postData['email']}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name  </th>
                                        <th> Address </th>
                                        <th> Email </th>
                                        <th> Phone</th>
                                        <th> Mobile </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>{{@$result->address}}</td>
                                        <td>{{@$result->email_id}}</td>
                                        <td>{{@$result->phone_no}}</td>
                                        <td>{{@$result->mobile_no}}</td>
                                        <td>
                                            <a href="{{url('marketing/master/marketing-pro/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('marketing/master/marketing-pro/edit/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('marketing/master/marketing-pro/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url('marketing/master/marketing-pro/update/'.@$id)}}<?php }else{?> {{url('marketing/master/store-marketing-pro')}}<?php }?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Name  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="name" name="name"  value="{{@$row->name}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Mobile </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control allow_only_mobile_number" maxlength="10" id="mobile" name="mobile" required="required"  value="{{$row->mobile_no}}" />                                            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Address</label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="address" name="address" required="required" value="{{$row->address}}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Country </label>
                                            <div class="col-sm-8">
                                                <select name="country_id" class="form-control select_country">
                                                    <?php $countries = DB::table('countries')->get();?>
                                                    <option value="">~~ Select Country ~~</option>
                                                    <?php foreach($countries as $country){?>
                                                    <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">State</label>
                                            <div class="col-sm-8">
                                                <select class="form-control select_state" name="state_id" id="state-dropdown">
                                                <?php 
                                                    $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                                    if($state_qry){
                                                ?>
                                                    <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                                    <?php }else{?>
                                                    <option value="">~~ Select State ~~</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">City </label>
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
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Fax </label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="fax" name="fax" value="{{@$row->fax_number}}"></input>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Email </label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="email_id" name="email_id" required="required" value="{{$row->email_id}}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Phone </label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control allow_only_mobile_number" maxlength="10" id="phone" name="phone" value="{{$row->phone_no}}" />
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