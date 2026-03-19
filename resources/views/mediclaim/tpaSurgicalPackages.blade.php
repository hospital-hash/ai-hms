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
                    <li><a class="parent-item"
                            href="{{url('mediclaim/master/surgical-package')}}">TPA</a>&nbsp;<i class="fa fa-angle-right"></i>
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
        <?php error_reporting(0);?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="<?php if(@$packageId){?>{{url('mediclaim/master/tpa-packages/'.$tpaId.'/update-surgical-packages/'.$tpaTime.'/'.$packageId)}}<?php }else{?> {{url('mediclaim/master/tpa-packages/'.$tpaId.'/store-surgical-packages/'.$tpaTime)}}<?php }?>" enctype='multipart/form-data'>
                        @csrf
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
                                                <option value="<?php echo $view_result->id;?>" <?php if($row->billing_head_master_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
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
                                            <input type="text" class="form-control" id="package_code" name="package_code" placeholder="Package Code"  value="{{@$row->code}}" required="required" @if($packageId) readonly @endif>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="package_name"
                                            class="col-sm-4 control-label">Package Name  </label>
                                        <div class="col-sm-8">
                                            <select name="package_id" class="form-control searchWithDropDown" required="" >
                                                <option value="">~~ Select Package ~~</option> 
                                            <?php 
                                                foreach(get_active_record_array_results('surgical_package_masters') as $spm){
                                            ?>
                                                <option value="<?php echo $spm->id;?>" <?php if($row->package_id==$spm->id){ echo 'selected';} ?> ><?php echo $spm->name;?></option> 
                                            <?php }?>
                                            </select>
                                            <!-- <input type="text" class="form-control" id="package_name" name="package_name" placeholder="Package Name"  value="{{@$row->package_name}}" required="required"> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="package_name"
                                            class="col-sm-4 control-label">Ward Name  </label>
                                        <div class="col-sm-8">
                                            <select name="ward_master_id" class="form-control" required="">
                                                <option value="">~~ Select Ward ~~</option> 
                                            <?php 
                                                foreach(get_active_record_array_results('ward_masters') as $wm){
                                            ?>
                                                <option value="<?php echo $wm->id;?>" <?php if($row->ward_id==$wm->id){ echo 'selected';} ?> ><?php echo $wm->name;?></option> 
                                            <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label for="package_price"
                                            class="col-sm-4 control-label">Price  </label>
                                        <div class="col-sm-8">
                                            <input type="text" class="form-control" id="package_price" name="package_price" placeholder="Package Price"  value="{{@$row->package_price}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <div class="col-sm-10">
                                            <label for="services">Services </label>
                                            <input type="checkbox" name="services" @if($row->service_status==1) checked @endif id="services" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <label for="pharmacy">Pharmacy </label>
                                            <input type="checkbox" name="pharmacy" @if($row->pharmacy_status==1) checked @endif id="pharmacy" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <label for="status">Status </label>
                                            <input type="checkbox" name="status" @if($row->status==1) checked @endif id="status" value="1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('mediclaim/master/surgical-package')}}" class="btn btn-default">Back</a>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                        <form method="post" action="{{url('mediclaim/master/tpa-packages/'.$tpaId.'/bulk-upload-surgical-packages/'.$tpaTime)}}" enctype='multipart/form-data'>
                        @csrf
                        <div class="row table-padding">
                            <div class="row">
                                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7"></div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label 
                                            class="col-sm-5">
                                            <a href="{{url('assets/sample-excels/mediclaim/company_surgical_package.xlsx')}}">Download Sample File</a>
                                        </label>
                                        <div class="col-sm-7">
                                            <input type="file" class="form-control" name="bulk_upload" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-info m-r-20">Upload</button>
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
                                        <th>Sr.</th>
                                        <th> TPA </th>
                                        <th> Billing Head </th>
                                        <th> Code </th>
                                        <th> Package Name </th>
                                        <th> Ward Name </th>
                                        <th> Package Price </th>
                                        <th> Services </th>
                                        <th> Pharmacy </th>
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
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$result->tpa_name}}</td>
                                        <td nowrap>{{@$result->billing_head_master_name}}</td>
                                        <td nowrap>{{@$result->code}}</td>
                                        <td nowrap>{{@$result->package_name}}</td>
                                        <td nowrap>{{@$result->ward_name}}</td>
                                        <td nowrap>{{@$result->package_price}}</td>
                                        <td nowrap><?php echo ($result->service_status==1) ? 'Allowed' : 'Not Allowed' ;?></td>
                                        <td nowrap><?php echo ($result->pharmacy_status==1) ? 'Allowed' : 'Not Allowed' ;?></td>
                                        <td nowrap><?php echo ($result->status==1) ? 'Active' : 'Not Active' ;?></td>
                                        <td nowrap>{{@$result->created_at}}</td>
                                        <td nowrap>
                                            <a href="{{url('mediclaim/master/tpa-packages/'.$tpaId.'/edit-surgical-packages/'.$tpaTime.'/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('mediclaim/master/tpa-packages/'.$tpaId.'/delete-surgical-packages/'.$tpaTime.'/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
                    {{ $results->links() }}
                </div>
            </div>
        </div>
       
    </div>
</div>
@endsection()