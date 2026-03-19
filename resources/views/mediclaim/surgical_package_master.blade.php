@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            <?php if(@$uid){?>
                            action="{{url('mediclaim/master/update-surgical-package-master/'.$uid)}}"
                            <?php }else{?>
                            action="{{url('mediclaim/master/store-surgical-package-master')}}" 
                            <?php }?> 
                            autocomplete="off">
                                @csrf
                                <!-- <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	 Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$page_data['row']->name;?>" required>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            Status
                                            <input type="checkbox"  name="status" value="1" <?php if(@$page_data['row']->status==1){echo "checked";};?>>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div> -->


                                <div class="row table-padding">
                                    <div class="row">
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
                                                        <option value="<?php echo $view_result->id;?>" <?php if($page_data['row']->billing_head_master_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
                                                    <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="package_code"
                                                    class="col-sm-4 control-label">Code  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="package_code" name="package_code" placeholder="Package Code"  value="{{get_last_number_of_table_row('surgical_package_masters','SPM',3)}}" required="required" @if($packageId) readonly @endif>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="package_name"
                                                    class="col-sm-4 control-label">Package Name  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="name" value="<?php echo @$page_data['row']->name;?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group row">
                                                <div class="col-sm-10">
                                                    <label for="services">Services </label>
                                                    <input type="checkbox" name="services" @if($page_data['row']->service_status==1) checked @endif id="services" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <label for="pharmacy">Pharmacy </label>
                                                    <input type="checkbox" name="pharmacy" @if($page_data['row']->pharmacy_status==1) checked @endif id="pharmacy" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                    <label for="status">Status </label>
                                                    <input type="checkbox" name="status" @if($page_data['row']->status==1) checked @endif id="status" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <div class="col-sm-8">
                                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                    <a href="{{url('mediclaim/master/surgical-package')}}" class="btn btn-default">Back</a>
                                                    @include('modules/buttons/excel')
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                    <table class="table table-striped table-hover full-width" id="excel_export_data">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Sr No	 </th>
                                <th nowrap> Billing Head Name </th>
                                <th nowrap> Package ID </th>
                                <th nowrap> Package Name </th>
                                <th nowrap> Code </th>
                                <th nowrap> Service </th>
                                <th nowrap> Pharmacy </th>
                                <th nowrap> Status </th>
                                <th nowrap> Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                if(count($page_data['results'])>0)
                                {
                                    foreach($page_data['results'] as $result)
                                    {
                            ?>
                            <tr>
                                <td nowrap>{{$i++}}</td>
                                <td nowrap>{{$result->billing_head_master_name}}</td>
                                <td nowrap>{{$result->id}}</td>
                                <td nowrap>{{$result->name}}</td>
                                <td nowrap>{{$result->code}}</td>
                                <td nowrap><?php echo ($result->service_status==1) ? 'Allowed' : 'Not Allowed' ;?></td>
                                <td nowrap><?php echo ($result->pharmacy_status==1) ? 'Allowed' : 'Not Allowed' ;?></td>
                                <td nowrap><?php echo ($result->status==1) ? 'Active' : 'Not Active' ;?></td>
                                <td nowrap>
                                    <a href="{{url('mediclaim/master/edit-surgical-package-master/'.$result->uid)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <a href="{{url('mediclaim/master/delete-surgical-package-master/'.$result->uid)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                        <i class="fa fa-trash-o "></i>
                                    </a>
                                    
                                </td>
                            </tr>
                            <?php } }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
