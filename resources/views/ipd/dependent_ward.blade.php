@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        <div class="row">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="department_id" class="col-sm-5 control-label">Department  </label>
                                        <div class="col-sm-7">
                                            <select class="form-control" id="department_id" name="department_id">
                                                <option value="">~~Select Department~~</option>
                                                <?php 
                                                    foreach($page_data['department'] as $department){
                                                    if(strstr($department->applicable_for, 'IPD')) {
                                                ?>
                                                <option value="<?php echo $department->id;?>"  <?php if($row->department_id==$department->id){echo "selected";}?>><?php echo $department->name;?></option>
                                                <?php  } } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-4 control-label">Ward Name  </label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" id="name" name="name"  value="{{@$row->name}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Status  &nbsp; <input type="checkbox" <?php if($row->status==1){echo "checked";}?> value="1" name="status"></label>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('ipd/ward-master')}}" class="btn btn-default">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                <small style="color:#007d9e !important"><strong>Note:</strong> On Update Dependent Ward All bed status Will be Update as per Dependent Ward. </small>
                    <div class="card-body ">
                        
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th>Department </th>
                                        <th>Dependent Ward </th>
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
                                        <td>{{get_hospital_sub_department_by_id(@$result->department_id)->name}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>
                                            <!-- <a href="{{url('ipd/dependent-ward/status/'.$ward_id.'/'.$result->id)}}"> -->
                                            <a href="javascript:void(0)">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('/ipd/dependent-ward/update/'.$ward_id.'/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('/ipd/dependent-ward/delete/'.$ward_id.'/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
    </div>
</div>
@endsection()