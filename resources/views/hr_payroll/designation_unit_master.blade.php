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
        <?php if(true){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                        <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                        @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                               
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Unit Name  </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" id="name" name="name" value="{{@$row->unit_name}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Department Name  </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" id="department_id" name="department_id" required="required">
                                                    <option value="">~~ Select Department~~ </option>
                                                    <?php 
                                                        $departments = array_sub_department();
                                                        foreach($departments as $department){
                                                    ?>
                                                    <option value="<?php echo $department->id;?>" <?php if(@$row->sub_ward_id==$department->id){ echo "selected";}?>  ><?php echo $department->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Status  </label>
                                            <div class="col-sm-3">
                                                <input type="checkbox" id="status"  <?php if(@$row->status==true){?>checked="checked"<?php }?> name="status" value="1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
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
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th> Department </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                            $dep_id = ($result->du_dep_id) ? $result->du_dep_id : 0;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->unit_name}}</td>
                                        <td>{{@$result->department_name}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('hr-payroll/employee/designation-unit-master-edit/'.$dep_id.'/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('hr-payroll/employee/designation-unit-master-delete/'.$dep_id.'/'.@$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>
@endsection()