@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "";}else{ echo  '';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> </li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> </li>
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
                    <div class="card-body ">
                        
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('admin/master/admin-master/manage-referral-master-account')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label" for="name">Referral Doctor </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="member_code"  id="member_code" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php foreach($results as $result){?>
                                                <option value="{{$result->id}}" <?php if(@$post_data['member_code']==$result->id){echo 'selected';}?> >{{$result->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
                                   
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        <div class="row <?php if(@$post_data['member_code']){echo "";}else{echo 'btn_form';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <form method="post" action="<?php if($post_data['member_code']){?>{{url('admin/master/admin-master/update-referral-master/'.@$post_data['member_code'])}}<?php }else{ ?> {{url('admin/master/admin-master/store-referral-master')}}<?php }?>" enctype='multipart/form-data'>
                    @csrf
                        <input type="hidden" name="updateFor" value="accountDetails">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Name  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="name" name="name" value="{{@$row->name}}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Mobile </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control allow_only_mobile_number" id="mobile" name="mobile" value="{{@$row->mobile}}"  maxlength="10"  readonly />            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Email </label>
                                            <div class="col-sm-8">
                                                <input type="email" class="form-control" id="email" name="email" readonly  value="{{$row->email}}">      
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">DOB </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input flatpickr-input active" name="dob" id="date" value="{{$row->dob}}" readonly>      
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Address</label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="address" name="address" readonly value="{{$row->address}}" readonly />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Pin Code </label>
                                            <div class="col-sm-8">
                                                <input type="number"  class="form-control" id="pin_code" name="pin_code" value="{{$row->pin_code}}" readonly />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">PRO Name</label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="address" name="address" readonly value="{{$row->marketing_pro_name}}" readonly />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h4><strong>Account Details</strong></h4>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Bank Name </label>
                                            <div class="col-sm-8">
                                                <select name="bank_id" class="select_class">
                                                    <option value="">~~ Select Bank ~~</option>
                                                    <?php
                                                    $banks = DB::table('bank_masters')->where('status',1)->get();
                                                    foreach($banks as $bank){?>
                                                    <option value="<?php echo $bank->id;?>" <?php if($row->bank_id==$bank->id){ echo 'selected';} ?> ><?php echo $bank->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Account Holder Name  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" value="{{@$row->account_holder_name}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Account Number  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="account_no" name="account_no" value="{{@$row->account_no}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Branch  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="branch" name="branch" value="{{@$row->branch}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">IFSC Code  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" value="{{@$row->ifsc_code}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h4><strong>UPI Payment Detail</strong></h4>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">UPI Number/ ID  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="upi_no" name="upi_no" value="{{@$row->upi_no}}">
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