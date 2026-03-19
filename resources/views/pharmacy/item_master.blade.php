@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_list';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="row table-padding">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="btn-group">
                                <a href="{{url('pharmacy/item-list')}}" id="addRow"
                                    class="btn btn-info btn-circle" data-add_data="List" >
                                    List
                                </a>&nbsp;&nbsp;
                                
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="btn-group pull-right">
                                
                            </div>
                        </div>
                    </div>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{?> {{url($page_data['store_url'])}}<?php }?>" enctype='multipart/form-data'autocomplete="off">
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Name  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control item_name ph_item_name" name="item_name" id="item_name" data-itemFor="item_master" value="{{@$row->name}}">
                                        <div id="<?php if($row){echo '';}else{echo 'ph_show_item_names';}?>" ></div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Item Type <span class="required_asterisk">*</span>
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#item_type_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="item_type_master_id" required>
                                            <option value="">~~ Select Item</option>
                                            <?php 
                                            $item_masters = DB::table('ph_item_type_masters')->where('status',1)->get();
                                            
                                            foreach($item_masters as $item_master){
                                            ?>
                                            <option value="{{@$item_master->id}}" <?php if(@$row->ph_item_type_id==$item_master->id){echo 'selected';}?> >{{$item_master->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Code  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="item_code" readonly="readonly" id="item_code" placeholder="Item Code " required="required" value="<?php if(@$row->item_code){echo @$row->item_code;}else{ echo time();} ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-4 col-md-4 show_items">
                                
                                    </div>
                                    
                                    </label>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Company  <span class="required_asterisk">*</span>
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#company_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ph_company_id">
                                            <option value="">~~ Select Company</option>
                                            <?php 
                                            $companies = DB::table('ph_company_masters')->where('status',1)->get();
                                            foreach($companies as $company){
                                            ?>
                                            <option value="{{@$company->company_code}}" <?php if(@$row->company_id==$company->company_code){echo 'selected';}?> >{{$company->company_name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">HSN Code <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="hsn_code" id="hsn_code" placeholder="HSN Code" required="required" value="{{@$row->hns_code}}" >
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Unit ( X 1 )  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="number" class="form-control" name="item_unit" id="item_unit" placeholder="Item Unit " required="required"value="{{@$row->unit}}" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">SGST %  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control sgst" name="sgst" id="sgst" placeholder="" required="required" value="{{@$row->sgst}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">CGST %</label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control cgst" name="cgst" id="cgst"  value="{{@$row->cgst}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">IGST % </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="number" class="form-control igst" name="igst" id="igst" readonly value="{{@$row->igst}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Medicine Formula   <span class="required_asterisk">*</span>
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#generic_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" id="ph_generic_id">
                                            <option value="">~~ Select Item ~~</option>
                                            <?php 
                                            $generics = DB::table('ph_generic_masters')->where('status',1)->orderBy('name','ASC')->get();
                                            foreach($generics as $generic){
                                            ?>
                                            <option value="{{@$generic->id}}" <?php if(@$row->ph_generic_masters_id==$generic->id){echo 'selected';}?> >{{$generic->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Formula Strength <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" id="ph_generic_strength">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">
                                        <input type="button" class="btn btn-info" id="ph_add_item" value="add">
                                    </label>
                                    
                                </div>
                                <?php if($row){
                                    $generics = explode(', ' , $row->ph_generic_id);
                                    $generic_strength = explode(', ' , $row->ph_generic_strength);
                                    $i=0;
                                    foreach($generics as $generic){

                                ?>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Medicine Formula
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ph_generic_id[]" id="ph_generic_id">
                                            <option value="{{$generic}}">{{get_ph_generic_master_by_id($generic)->name}}</option>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Formula Strength</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ph_generic_strength[]" id="ph_generic_strength" value=<?php echo $generic_strength[$i++];?> readonly required="required" >
                                    </div>
                                </div>
                                <?php } }?>
                                <div class="show_generic_data">
                                <?php 
                                $genderic_data = Session::get('generic_data');
                                if(Session::get('generic_data'))
                                {
                                    foreach($genderic_data as $gen_key => $genderic){
                                    $generic_id = $genderic['generic_id'];
                                    $generic_name = $genderic['generic_name'];
                                    $generic_strength = $genderic['generic_strength'];
                                ?>
                                        <div class="form-group row">
                                            <label class="col-lg-1 col-md-1 control-label">Medicine Formula   <span class="required_asterisk">*</span>
                                            </label>
                                            <div class="col-lg-3 col-md-3">
                                                <select class="form-control" name="ph_generic_id[]">
                                                    <option value={{$generic_id}}>{{$generic_name}}</option>
                                                </select>
                                            </div>
                                            <label class="col-lg-1 col-md-1 control-label">Formula Strength <span class="required_asterisk">*</span></label>
                                            <div class="col-lg-3 col-md-3">
                                                <input type="text" class="form-control" name="ph_generic_strength[]" value={{$generic_strength}}  required="required" readonly >
                                            </div>
                                            <label class="col-lg-1 col-md-1 control-label">
                                                <input type="button" class="btn btn-info remove_generic_cart" data-key={{$gen_key}} value="remove">
                                            </label>
                                        </div>
                                    <?php } } ?>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Re-Order Level 1  
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="re_order_level_1" id="re_order_level_1" value="{{@$row->re_order_level_1}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Re-Order Level 2 </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="re_order_level_2" id="re_order_level_2" value="{{@$row->re_order_level_2}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Re-Order Level 3 <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="re_order_level_3" id="re_order_level_3" value="{{@$row->re_order_level_3}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Package  <span class="required_asterisk">*</span>
                                    <a href="javascript:void();"  data-bs-toggle="modal" data-bs-target="#package_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" required="required" name="ph_packaging_id">
                                            <option value="">~~ Select Package ~~</option>
                                            <?php 
                                            $packages = DB::table('ph_packageing_masters')->where('status',1)->get();
                                            foreach($packages as $package){
                                            ?>
                                            <option value="{{@$package->id}}" <?php if(@$row->ph_packaging_id==$package->id){echo 'selected';}?> >{{$package->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Category
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#category_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ph_category_id" id="ph_category_id">
                                            <option value="">~~ Select Category ~~</option>
                                            <?php 
                                            $categories = DB::table('ph_category_masters')->where('status',1)->get();
                                            foreach($categories as $category){
                                            ?>
                                            <option value="{{@$category->id}}" <?php if(@$row->ph_category_id==$category->id){echo 'selected';}?> >{{$category->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Schedule Drug 
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#schedule_drug_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ph_schdule_drug_id">
                                            <option value="">~~ Select One ~~</option>
                                            <?php 
                                            $schedule_drugs = DB::table('ph_schedule_drugs')->where('status',1)->get();
                                            foreach($schedule_drugs as $schedule_drug){
                                            ?>
                                            <option value="{{@$schedule_drug->id}}" <?php if(@$row->ph_schdule_drug_id==$schedule_drug->id){echo 'selected';}?> >{{$schedule_drug->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Intra Store Issue</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="intra_store_id" id="intra_store_id">
                                            <?php 
                                            $intra_stores = DB::table('ph_intra_stores')->where('status',1)->get();
                                            foreach($intra_stores as $intra_store){
                                            ?>
                                            <option value="{{@$intra_store->id}}" <?php if(@$row->intra_store_id==$intra_store->id){echo 'selected';}?> >{{$intra_store->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">VEN
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#ven_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ven_id" id="ven_id">
                                            <option value="">~~ Select One ~~</option>
                                            <?php 
                                            $vens = DB::table('ph_ven_masters')->where('status',1)->get();
                                            foreach($vens as $ven){
                                            ?>
                                            <option value="{{@$ven->id}}" <?php if(@$row->ven_id==$ven->id){echo 'selected';}?> >{{$ven->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Drugs Type
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#drug_type_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="drug_type_id">
                                            <option value="">~~ Select One ~~</option>
                                            <?php 
                                            $drug_types = DB::table('ph_drug_types')->where('status',1)->get();
                                            foreach($drug_types as $drug_type){
                                            ?>
                                            <option value="{{@$drug_type->id}}" <?php if(@$row->drug_type_id==$drug_type->id){echo 'selected';}?> >{{$drug_type->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Discount Type</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="discount_type_id" id="discount_type_id">
                                            <option value="">~~ Select One ~~</option>
                                            <?php 
                                            $discount_types = DB::table('ph_discount_types')->where('status',1)->get();
                                            foreach($discount_types as $discount_type){
                                            ?>
                                            <option value="{{@$discount_type->id}}" <?php if(@$row->discount_type_id==$discount_type->id){echo 'selected';}?> >{{$discount_type->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Note</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input class="form-control" name="remarks" id="remarks" value="{{$row->remarks}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Not Allow Loose Sale</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="permision" id="permision">
                                            <option value="">~~ Select One ~~</option>
                                            <option value="true" <?php if(@$row->permision=='true'){echo 'selected'; }?> >Allow</option>
                                            <option value="false" <?php if(@$row->permision=='false'){echo 'selected'; }?> >Not Allow</option>
                                        </select>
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
<!-- open model for add new category -->
<div class="modal fade" id="item_type_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Item Master</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-item-type-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="name"  placeholder="Item Type Name" value="{{@$row->name}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Prefix<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="prefix" name="prefix"  placeholder="Item Prefix" value="{{@$row->prefix}}" required>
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
<!-- close model for add new item type -->
<!-- open model for add new generic -->
<div class="modal fade" id="generic_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Generic</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-generic-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2">Generic Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="generic_name" required  class="form-control" />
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
<!-- close model for add new generic -->
<!-- open model for add new company -->
<div class="modal fade" id="company_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Company</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-company-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2">Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="hidden"  name="company_code"  value="<?php if($id){?>{{@$row->company_code}}<?php }else{ echo time();} ?> " required readonly>
                            <input type="text" class="form-control" id="name" name="company_name"  placeholder="Company Name" value="{{@$row->company_name}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-2">Mobile<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="company_mobile"  placeholder="Company Mobile Number" value="{{@$row->contact_number}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-2">Address<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="company_address"  placeholder="Company Address" value="{{@$row->address}}" required>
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
<!-- close model for add new company -->
<!-- open model for add new package -->
<div class="modal fade" id="package_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Package</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-package-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="package_name" required  class="form-control" />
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
<!-- close model for add new package -->
<!-- open model for add new category -->
<div class="modal fade" id="category_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Cagetory</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-category-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="category_name" required  class="form-control" />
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
<!-- close model for add new Schedule drug -->
<div class="modal fade" id="schedule_drug_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Schedule drug</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-schedule-drung')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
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
<!-- close model for add new Schedule drug -->
<!-- close model for add new ven -->
<div class="modal fade" id="ven_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New VEN</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-ven')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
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
<!-- close model for add new ven -->
<!-- close model for add new drug type -->
<div class="modal fade" id="drug_type_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Drug Type</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-drug-type')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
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
<!-- close model for add new drug type -->
@endsection()
