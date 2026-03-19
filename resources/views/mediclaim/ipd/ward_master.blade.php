@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Ward Name  </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" id="name" name="name" value="{{@$row->name}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Service for  </label>
                                        <div class="col-sm-7">
                                            <select class="form-control" id="service_role_id" name="service_role_id" required="required">
                                                <?php $roles = DB::table('roles')->where('status',1)->get();
                                                    foreach($roles as $role){?>
                                                <option value="<?php echo $role->id;?>" <?php if($row->service_role_id==$role->id){echo "selected";}?>><?php echo $role->name;?></option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Priority   </label>
                                        <div class="col-sm-7">
                                            <input type="number" class="form-control" id="priority" name="priority"  value="{{@$row->priority}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Status  &nbsp; <input type="checkbox" <?php if($row->status==1){echo "checked";}?>   value="1" name="status"></label>
                                    </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <div class="form-group row">
                                        <div class="col-sm-12 control-label">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th> Service for </th>
                                        <th> Priority </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $rows = DB::table('roles')->where(['status'=>1,'id'=>$result->service_role_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>{{@$rows->name}}</td>
                                        <td>{{@$result->priority}}</td>
                                        <td>
                                            <!-- <a href="{{url('ipd/ward-master/status/'.$result->id)}}"> -->
                                            <a href="javascript:void(0)">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('ipd/dependent-ward/'.$result->id)}}" class="btn btn-primary btn-xs">
                                                Dependent
                                            </a>
                                            <a href="{{url('/ipd/ward-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('/ipd/ward-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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