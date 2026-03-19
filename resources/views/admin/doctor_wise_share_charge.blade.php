@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  '';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item"
                            href="{{url('admin/doctor-share-master')}}">Doctor Share Master</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?></li>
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
                                                class="col-sm-3 control-label">Dr. Name</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="doctor_name" id="" required value="Dr. {{@$result_row->first_name.' '.@$result_row->middle_name.' '.@$result_row->last_name}}" radonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Effective Date</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="" value="<?php if(@$post_data['effective_date']){echo @$post_data['effective_date'];}else{echo date('d-m-Y',time());}?>" readonly>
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
                                                $doc_billing_head_row = DB::table('doctor_billing_head_shares')->where(['billing_head_id'=>$result->id,'doctor_code'=>$code])->first();
                                                if($doc_billing_head_row->billing_head_id==$result->id && $doc_billing_head_row->doctor_code==$code)
                                                { 
                                                    $doc_bill_dis_type =  $doc_billing_head_row->discount_type;
                                                    $doc_bill_dis_amt =  $doc_billing_head_row->discount_amt;
                                                }
                                                else
                                                {
                                                    $doc_bill_dis_type = '';
                                                    $doc_bill_dis_amt = '';
                                                }
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><a href="javascript:void()" class="plus_billing_head" data-billing_head_id="<?php echo $result->id;?>" ><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                            <td>{{@$result->name}}</td>
                                            <td>
                                                <Select name="discount_type[]" id="soc_billing_discount_type_<?php echo @$result->id.'_'.$i;?>" class="form-control">
                                                    <option value="percent" <?php if($doc_bill_dis_type=='percent'){echo 'selected';}?> >Percent</option>
                                                    <option value="fixed" <?php if($doc_bill_dis_type=='fixed'){echo 'selected';}?> >FIxed</option>
                                                </select>
                                            </td>
                                            <td>

                                                <input type="hidden" name="billing_head_id[]" value="{{@$result->id}}">
                                                <input type="text" name="discount_amt[]" id="soc_billing_discount_amt_<?php echo @$result->id.'_'.$i;?>" class="form-control" value="{{@$doc_bill_dis_amt}}" placeholder="0.00">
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
                                                                $doc_service_head_row = DB::table('doctor_service_head_shares')->where(['billing_head_id'=>$result->id,'service_head_id'=>$service_head->id,'doctor_code'=>$code])->first();
                                                                
                                                                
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
                                                                    <input type="text" name="soc_service_head_discount_amt_<?php echo $result->id.'[]';?>" id="soc_service_head_discount_amt_<?php echo $result->id.'_'.$service_head->id;?>" class="form-control" value="{{$doc_service_head_row->discount_amt}}">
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
                                                                                        $doc_serv_mstr_shr = DB::table('doctor_service_master_shares')->where(['billing_head_id'=>$result->id,'service_head_id'=>$service_head->id,'service_master_id'=>$service_master->id,'doctor_code'=>$code])->first();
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
                                                                                        <input type="text" name="soc_service_master_discount_amt_<?php echo $result->id.'_'.$service_head->id.'[]';?>" id="soc_service_master_discount_amt_<?php echo $result->id.'_'.$service_head->id.'_'.$service_master->id;?>" class="form-control" value="{{$doc_serv_mstr_shr->discount_amt}}">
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
                                {{ $results->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection()