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
                                                class="col-sm-3 control-label">Credit Company</label>
                                            <div class="col-sm-9">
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
                                                class="col-sm-3 control-label">Services</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="effective_date" id="effective_date" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="button" class="btn btn-info m-r-20">Go</button>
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
                                            <th> Self Code	 </th>
                                            <th> Service Name		 </th>
                                            <th> Company Code		 </th>
                                            <th> Service Name </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=0; if(count($results)>0){foreach($results as $result){
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><a href="javascript:void()" class="plus_billing_head" data-billing_head_id="<?php echo $result->id;?>" ><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                            <td><?php echo $results[$i++];?></td>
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