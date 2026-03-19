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
        <!-- open form here -->
        <form method="post" action="{{$page_data['store_url']}}">
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Company</label>
                                            <div class="col-sm-7">
                                                <select name="company_id" id="soc_company_id" class="form-control company_id" required="required">
                                                    
                                                    <option value="">~~ Select Company ~~</option>
                                                    <?php foreach($page_data['company'] as $company){?>
                                                    <option value="<?php echo $company->id;?>" ><?php echo $company->credit_compay;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Ward</label>
                                            <div class="col-sm-7">
                                                <select name="ward_id" id="ward_id" class="form-control ward_id" required="required">
                                                    <?php $wards = DB::table('ward_masters')->where('status',1)->get();?>
                                                    <option value="">~~ Select Ward ~~</option>
                                                    <?php foreach($wards as $ward){?>
                                                    <option value="<?php echo $ward->id;?>"  ><?php echo $ward->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Dependent On</label>
                                            <div class="col-sm-9">
                                                <select name="dep_company_id" id="soc_dep_company_id" class="form-control" required="required">
                                                    <option value="">~~ Select Dependent On ~~</option>
                                                    <?php foreach($page_data['dependents'] as $dependent){?>
                                                    <option value="<?php echo $dependent->id;?>"  ><?php echo $dependent->credit_compay;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4"></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Billing Head</label>
                                            <div class="col-sm-7">
                                                <select name="billing_head_id" id="soc_apply_modify_billing_head_id" class="form-control billing_head_id" required="required">
                                                    <option value="">~~ Select Billing Head ~~</option>
                                                    <?php foreach($results as $result){?>
                                                    <option value="<?php echo $result->id;?>"  ><?php echo $result->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Discount Type</label>
                                            <div class="col-sm-7">
                                                <Select name="billing_head_discount_type" class="form-control" required id="billing_head_discount_type">
                                                    <option value="percent">Percent</option>
                                                    <option value="fixed">FIxed</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Discount Amount</label>
                                            <div class="col-sm-7">
                                                <input type="text" name="billing_head_discount_amt" class="form-control" value="0" placeholder="0.00" required id="billing_head_discount_amt">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Effective Date</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mdl-textfield__input effective_date"  name="effective_date" id="date" value="<?php echo date('d-m-Y',time());?>"  required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">End Date</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mdl-textfield__input end_date"  name="end_date" id="date" value="<?php echo  date('d-m-Y',time());?>"  required>
                                            </div>
                                        </div>
                                    </div>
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
                    </div>
                </div>
            </div>
            <!-- close form here -->
            <div class="row btn_list">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="service_response">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection()