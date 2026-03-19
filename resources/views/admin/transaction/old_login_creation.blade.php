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
                                        <th>#</th>
                                        <th> User Code </th>
                                        <th> User Name </th>
                                        <!-- <th> User Role </th> -->
                                        <th> Email </th>
                                        <th> Mobile </th>
                                        <th> User Type </th>
                                        <th> OPD Type </th>
                                        <th> Create At </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $row = DB::table('service_heads')->where('id',@$result->service_head_id)->first();
                                        $row1 = DB::table('service_smple_types')->where('id',@$result->sample_type_id)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->employee_code}}</td>
                                        <td>{{@$result->name}}</td>
                                        <!-- <td>{{@$result->role_id	}}</td> -->
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <td>{{@$result->user_type}}</td>
                                        <td>{{@$result->opd_type}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        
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
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> {{url($page_data['store_url'])}} <?php } ?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                            <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">User Role </label>
                                            <div class="col-sm-9">
                                                <select name="user_role[]" class="form-control" multiple required="">
                                                    <option value="">~~ Select Role ~~</option> 
                                                <?php 
                                                    $view_results = DB::table('roles')->where(['status'=>1])->get();
                                                    foreach($view_results as $view_result){
                                                ?>
                                                    <option value="<?php echo $view_result->id;?>" <?php if($row->service_head_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
                                                <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">User Code  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="user_code" name="user_code"  placeholder="Code" value="<?php if(@$row->user_code){echo @$row->user_code;}else{echo 'HMS'.time();}?>" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">User Name  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="user_name" name="user_name"  placeholder="User Name" value="{{$row->user_name}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Login Name  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="login_name" name="login_name"  placeholder="Login Name" value="{{$row->login_name}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">User Type </label>
                                            <div class="col-sm-9">
                                                <select name="user_type" class="form-control" required="">
                                                    <option value="internal">Internal</option> 
                                                    <option value="external">External</option> 
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">OPD Type </label>
                                            <div class="col-sm-9">
                                                <select name="opd_type" class="form-control" required="">
                                                    <option value="general">Genral</option> 
                                                    <option value="speciality">Speciality</option> 
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Mobile  </label>
                                            <div class="col-sm-9">
                                                <input type="number" class="form-control" id="mobile" name="mobile"  placeholder="Mobile" value="{{$row->mobile}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Email  </label>
                                            <div class="col-sm-9">
                                                <input type="email" class="form-control" id="email" name="email"  placeholder="email" value="{{$row->email}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Password  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="password" name="password"  placeholder="password" value="{{$row->password}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Confirm Password  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="confirmed" name="confirmed"  placeholder="Confirm Password" value="{{$row->confirmed}}" required="required">
                                            </div>
                                        </div>
                                    </div> -->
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