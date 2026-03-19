@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'].'/'.@$id)}}<?php }else{?> {{url('admin/store_service_head_master')}}<?php }?>" enctype='multipart/form-data'>
                        @csrf
                        <div class="row table-padding">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-4 control-label">Service Head  </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="service_head_name" name="service_head_name"  placeholder="Service Heade name" value="{{@$row->name}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-4 control-label">Billing Head</label>
                                        <div class="col-sm-8">
                                            <select name="billing_head_master_id" class="form-control" required="">
                                                <option value="">~~ Select Billing Head ~~</option> 
                                            <?php 
                                                $view_results = DB::table('billing_head_masters')->where(['status'=>1])->get();
                                                foreach($view_results as $view_result){
                                            ?>
                                                <option value="<?php echo $view_result->id;?>" <?php if($row->billing_head_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
                                            <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-4 control-label">Link (Module)</label>
                                        <div class="col-sm-8">
                                            <select name="link_module_id" class="form-control" >
                                                <option value="">~~ Select Module ~~</option> 
                                            <?php 
                                                $view_results1 = DB::table('link_modules')->where(['status'=>1])->get();
                                                foreach($view_results1 as $view_result1){
                                            ?>
                                                <option value="<?php echo $view_result1->id;?>" <?php if($row->link_services==$view_result1->id){ echo 'selected';} ?> ><?php echo $view_result1->name;?></option> 
                                            <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <div class="offset-md-3 col-md-9">
                                            <a href="{{url($page_data['page_url'])}}" class="btn btn-default" style="float:right;">Back</a>
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Service Name </th>
                                        <th> Billing Head </th>
                                        <th> Link Module </th>
                                        <th> Create At </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $row_billing = DB::table('billing_head_masters')->where('id',@$result->billing_head_id)->first();
                                        $row1 = DB::table('link_modules')->where('id',@$result->link_services)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>{{@$row_billing->name}}</td>
                                        <td>{{@$row1->name}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('admin/service-head-master/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{url('admin/service-head-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/service-head-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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