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
                            href="{{url('admin/soc-master')}}">SOC Master</a>&nbsp;<i class="fa fa-angle-right"></i>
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
                    <form method="post" action="{{url($page_data['store_url'])}}">
                        @csrf
                        <div class="card-body ">
                            <div class="row table-padding">
                                <div class="col-md-3 col-sm-3 col-xs-3">
                                    <div class="btn-group">
                                        <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th></th>
                                            <th> Billing Head </th>
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; if(count($results)>0){foreach($results as $result){
                                            $row = DB::table('soc_masters')->where(['billing_head_id'=>$result->id,'company_id'=>$page_data['tpa_id']])->first();
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{@$i++}}</td>
                                            <td>
                                                <input type="checkbox"  name="billing_head_id[]" value="<?php echo $result->id;?>" <?php if($result->id==@$row->billing_head_id){?>checked  <?php }?> >
                                                {{@$result->name}}
                                            </td>
                                            <td>
                                                <?php if(@$row->billing_head_id){?>
                                                <a href="{{url('admin/soc-service-heads/'.$page_data['tpa_id'].'/'.$result->id)}}" class="btn btn-primary btn-xs">
                                                    View
                                                </a>
                                                <?php }?>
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
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    Effective Date:
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="date" class="form-control" name="effective_date" id="effective_date" placeholder="Employee Code " required="required" value="<?php echo @$row->effective_date;?>">
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    End Date		:
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <input type="date" class="form-control" name="end_date" id="end_date" placeholder="Employee Code " required="required" value="<?php echo @$row->end_date;?>">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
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
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}}<?php } ?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                            <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Hospital Name  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="hospita_name" name="hospita_name"  placeholder="hospital Name" value="{{$row->hospita_name}}"  required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Hospital Mobile  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="mobile" name="mobile"  placeholder="hospital Mobile" value="{{$row->mobile}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Fax Number  </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="fax" name="fax"  placeholder="hospital Fax Number" value="{{$row->fax}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Country </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="country_id" name="country_id"  placeholder="Country name" value="{{$row->country_id}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">state Name </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="state_id" name="state_id"  placeholder="State name" value="{{$row->state_id}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">City Name </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="city_id" name="city_id"  placeholder="City name" value="{{$row->city_id}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Address</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="address" name="address"  placeholder="address" value="{{$row->address}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Website Url</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="website_url" name="website_url"  placeholder="website" value="{{$row->website_url}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Website Logo</label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" id="logo" name="logo"  placeholder="website" value="{{$row->logo}}">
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