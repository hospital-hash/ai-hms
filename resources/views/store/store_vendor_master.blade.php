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
                            @if($timestamps!=null && $id!=null)
                            action="{{url('store/master/'.$id.'/update-store-vendor-master/'.$timestamps)}}" 
                            @else
                            action="{{url('store/master/store-store-vendor-master')}}" 
                            @endif
                            autocomplete="off">
                                @csrf
                                <a href="{{url('store/master/vendor-master-list')}}" class="btn btn-info m-r-20">Vendor List</a>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Code <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="<?php if(@$row->code){echo @$row->code;}else{?>{{get_last_number_of_table_row('store_vendor_masters','VENDOR')}}<?php }?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" required value="{{$row->name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor Type <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="vendor_code">
                                             <option value="">~~Select One~~</option>
                                             @foreach($page_data['vendors'] as $vendor)
                                             <option value="{{$vendor->vendor_type_code}}" @if($row->vendor_type_code==$vendor->vendor_type_code) selected @endif>{{$vendor->name}}</option>
                                             @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Email 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="email" value="{{$row->email}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Address <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="address" value="{{$row->address}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Country <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="country_id" class="select_class select_country" required="required">
                                                <?php $countries = DB::table('countries')->get();?>
                                                <option value="">~~ Select Country ~~</option>
                                                <?php foreach($countries as $country){?>
                                                <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                                <?php }?>
                                            </select>
                                        </div> 
                                    </div>
                                    <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label"> State <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class select_state" name="state_id" id="state-dropdown" required="required">
                                            <?php 
                                                $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                                if($state_qry){
                                            ?>
                                                <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                                <?php }else{?>
                                                <option value="">~~ Select State ~~</option>
                                                <?php }?>
                                            </select>
                                        </div> 
                                         <label class="col-lg-2 col-md-2 control-label">City <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="select_class select_city" name="city_id" id="city-dropdown" required="required">
                                            <?php 
                                            $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                            if($city_qry){
                                            ?>
                                            <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                            <?php }else{?>
                                            <option value="">~~ Select City ~~</option>
                                            <?php }?>
                                        </select>
                                        </div> 
                                        <label class="col-lg-2 col-md-2 control-label">  D.L. No 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="dl_no" value="{{$row->dl_no}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  License No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="license_no" value="{{$row->license_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Mobile No <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" class="form-control allow_only_mobile_number" required name="mobile_no" value="{{$row->mobile_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Phone No 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" class="form-control allow_only_mobile_number" name="phone_no" value="{{$row->phone_no}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Pan Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="pan_no" value="{{$row->pan_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">GST Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" required name="gst_no" value="{{$row->gst_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Status <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="status" required>
                                             <option value="">~~ Select One ~~</option>
                                             <option value="1" @if(@$row->status==1) selected @else selected @endif>Active</option>
                                             <option value="0" @if(@$row->status==0) selected @endif>In-active</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class=" col-md-12 col-xs-12">
                                        <h5 style="color: red;">Company Details</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Company
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="company_code">
                                             <option value="">~~Select One~~</option>
                                             @foreach($page_data['companies'] as $company)
                                             <option value="{{$company->code}}" @if($row->company_code==$company->code) selected @endif>{{$company->name}}</option>
                                             @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"><a href="javascript:void(0)" class="btn btn-info m-r-20">Add</a>
                                        </label>
                                    </div>
                                    <div class=" col-md-12 col-xs-12">
                                        <h5 style="color: red;">Contact Person Details</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Contact Person
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="contract_person" value="{{$row->contract_person}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Mobile
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control allow_only_mobile_number" name="mobile" value="{{$row->mobile}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Phone
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control allow_only_mobile_number" name="phone" value="{{$row->phone}}">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Email
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="email" value="{{$row->email}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"><a href="javascript:void(0)" class="btn btn-info m-r-20">Add</a>
                                        </label>
                                    </div>
                                    <div class=" col-md-12 col-xs-12">
                                        <h5 style="color: red;">Bank Details</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Bank Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="bank_name" value="{{$row->bank_name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Account No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control allow_only_mobile_number" name="account_no" value="{{$row->account_no}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">IFSC Code
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="ifsc_code" value="{{$row->ifsc_code}}">
                                        </div>
                                    </div>
                                    <div class=" col-md-12 col-xs-12">
                                        <h5 style="color: red;">Terms & Conditions</h5>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        <!-- open model for store rack -->
        <div class="modal fade" id="store_rack" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Rack</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('store/master/store-rack')}}" method="post" id="form_sample_1" class="form-horizontal">
                    @csrf
                    <div class="modal-body">
                        <div class="form-body">
                            <div class="form-group row">
                                <label class="control-label col-md-4">Item Rack<span class="required"> * </span>
                                </label>
                                <div class="col-md-8">
                                    <input type="text" name="name" required  class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close model for store rack-->
    </div>
</div>

@endsection()
