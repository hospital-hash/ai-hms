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
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Effective Date</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mdl-textfield__input"  name="effective_date" id="date" value="<?php echo date('d-m-Y',time());?>"  required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">End Date</label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control mdl-textfield__input"  name="end_date" id="date" value="<?php echo  date('d-m-Y',time());?>"  required>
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
                            
                            <div class="table-scrollable">
                                <!-- ############################################################
                                                        table for billing head
                                #################################################################-->
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Billing Head </th>
                                            <th> Dsicount Type </th>
                                            <th> Discount </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=0; if(count($results)>0){foreach($results as $result){
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><a href="javascript:void()" class="plus_billing_head" data-billing_head_id="<?php echo $result->id;?>" ><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                            <td>{{@$result->name}}</td>
                                            <td>
                                                <Select name="discount_type[]" id="soc_billing_discount_type_<?php echo @$result->id.'_'.$i;?>" class="form-control">
                                                    <option value="percent">Percent</option>
                                                    <option value="fixed">FIxed</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="hidden" name="billing_head_id[]" value="{{@$result->id}}">
                                                <input type="text" name="discount_amt[]" id="soc_billing_discount_amt_<?php echo @$result->id.'_'.$i;?>" class="form-control" value="" placeholder="0.00">
                                            </td>
                                            <!-- ########## code for service head -->
                                            <?php $service_heads = DB::table('service_heads')->where(['billing_head_id'=>$result->id])->get();
                                            if(count($service_heads)>0){?>
                                            <tr style="display:none" id="service_head_model_<?php echo $result->id;?>">
                                                <td></td>
                                                <td colspan="4">
                                                <div class="table-scrollable">
                                                    <!-- ####################################################
                                                                        table for service head
                                                    #######################################################-->
                                                    <table class="table-hover table-checkable order-column full-width"
                                                        id="example4">
                                                        <thead>
                                                            <tr class="theade_tr_style">
                                                                <th>#</th>
                                                                <th> Service Head </th>
                                                                <th> Dsicount Type </th>
                                                                <th> Discount </th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                                
                                                                foreach($service_heads as $service_head){
                                                            ?>
                                                            <tr>
                                                                <td><a href="javascript:void(0)" class="plus_service_head" data-service_head_id="<?php echo $service_head->id;?>"><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                                                <td>{{$service_head->name}}</td>
                                                                <td>
                                                                    <Select name="soc_service_head_discount_type_<?php echo $result->id.'[]';?>"  class="form-control" id="soc_service_head_discount_type_<?php echo $result->id.'_'.$service_head->id;?>">
                                                                        <option value="percent">Percent</option>
                                                                        <option value="fixed">FIxed</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="soc_service_head_id_<?php echo $result->id.'[]';?>" value="{{@$service_head->id}}">
                                                                    <input type="text" name="soc_service_head_discount_amt_<?php echo $result->id.'[]';?>" id="soc_service_head_discount_amt_<?php echo $result->id.'_'.$service_head->id;?>" class="form-control" value="">
                                                                </td>
                                                                <!-- ########## code for services -->
                                                                <?php $service_masters = DB::table('service_masters')->where(['service_head_id'=>$service_head->id])->get();
                                                                if(count($service_masters)>0){?>
                                                                <tr style="display:none" id="service_master_model_<?php echo $service_head->id;?>">
                                                                    <td></td>
                                                                    <td colspan="4">
                                                                    <div class="table-scrollable">
                                                                        <!-- #################################
                                                                                table for services
                                                                        ###################################-->
                                                                        <table class="table-hover table-checkable order-column full-width"
                                                                            id="example4">
                                                                            <thead>
                                                                                <tr class="theade_tr_style">
                                                                                    <th>#</th>
                                                                                    <th> Services </th>
                                                                                    <th> Dsicount Type </th>
                                                                                    <th> Discount </th>
                                                                                    
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php 
                                                                                    
                                                                                    foreach($service_masters as $service_master){
                                                                                ?>
                                                                                <tr>
                                                                                    <td>#</td>
                                                                                    <td>{{$service_master->service_name}}</td>
                                                                                    <td>
                                                                                        <Select name="soc_service_master_discount_type_<?php echo $result->id.'_'.$service_head->id.'[]';?>" id="soc_service_master_discount_type_<?php echo $result->id.'_'.$service_head->id.'_'.$service_master->id;?>"class="form-control">
                                                                                            <option value="percent">Percent</option>
                                                                                            <option value="fixed">FIxed</option>
                                                                                        </select>
                                                                                    </td>
                                                                                    <td>
                                                                                        <input type="hidden" name="soc_service_master_id_<?php echo $result->id.'_'.$service_head->id.'[]';?>" value="{{@$service_master->id}}">
                                                                                        <input type="text" name="soc_service_master_discount_amt_<?php echo $result->id.'_'.$service_head->id.'[]';?>" id="soc_service_master_discount_amt_<?php echo $result->id.'_'.$service_head->id.'_'.$service_master->id;?>" class="form-control" value="">
                                                                                    </td>
                                                                                    
                                                                                </tr>
                                                                                <?php }?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                                <?php }?>
                                                            </tr>
                                                            <?php }?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <?php } $i++?>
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
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection()