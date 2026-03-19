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
                            action="{{url('store/master/'.$id.'/update-store-item-master/'.$timestamps)}}" 
                            @else
                            action="{{url('store/master/store-item-master')}}" 
                            @endif
                            autocomplete="off">
                                @csrf
                                <a href="{{url('store/master/item-list')}}" class="btn btn-info m-r-20">Item List</a>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Item Type <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <select class="select_class" name="item_type_code" required>
                                             <option value="">~~Select One~~</option>
                                             @foreach($page_data['item_types'] as $item_type)
                                             <option value="{{$item_type->code}}" @if(@$row->item_type_id==$item_type->code) selected @endif>{{$item_type->name}}</option>
                                             @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Item Code <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="<?php if(@$row->code){echo @$row->code;}else{?>{{get_last_number_of_table_row('store_item_masters','SIM')}}<?php }?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Item Name <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="item_name" value="{{$row->item_name}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Assets <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <select class="select_class" name="assets">
                                             <option value="">~~Select One~~</option>
                                             <option value="yes" @if($row->assets=='yes') selected @endif>Yes</option>
                                             <option value="no" @if($row->assets=='no') selected @endif>No</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Re-Order Level
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="re_order_level_one" value="{{$row->re_order_level_one}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Re-Order Level
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="re_order_level_two" value="{{$row->re_order_level_two}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Re-Order Level
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="re_order_level_three" value="{{$row->re_order_level_three}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Status <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="status">
                                                <option value="1"  @if($row->assets=='1') selected @endif>Active</option>
                                                <option value="0"  @if($row->assets=='0') selected @endif>In-active</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Company <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="company_code">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['companies'] as $company)
                                                <option value="{{$company->code}}" @if($row->company_id==$company->code) selected @endif>{{$company->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  HSN
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="hsn" value="{{$row->hsn}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Item Class <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="item_class" required >
                                             <option value="">~~Select One~~</option>
                                             <option value="material" @if($row->item_class=='material') selected @endif>Material</option>
                                             <option value="service" @if($row->item_class=='service') selected @endif>Service</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Average Price
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control allow_only_mobile_number" name="average_price" value="{{$row->average_price}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Assets Status <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="assets_status" required>
                                             <option value="">~~ Select One ~~</option>
                                             <option value="applicable" @if($row->assets_status=='applicable') selected @endif>Applicable</option>
                                             <option value="not_applicable" @if($row->assets_status=='not_applicable') selected @endif>Not-Applicable</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> GST-Relevant <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="gst_relevant" required>
                                             <option value="">~~ Select One ~~</option>
                                             <option value="yes" @if($row->gst_relevant=='yes') selected @endif>Yes</option>
                                             <option value="no" @if($row->gst_relevant=='no') selected @endif>No</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Inventory Item <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="inventory_item" required>
                                             <option value="">~~ Select One ~~</option>
                                             <option value="yes" @if($row->inventory_item=='yes') selected @endif>Yes</option>
                                             <option value="no" @if($row->inventory_item=='no') selected @endif>No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Buy Unit <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="store_unit_id">
                                             <option value="">~~Select One~~</option>
                                             @foreach($page_data['store_units'] as $unit)
                                             <option value="{{$unit->id}}" @if($row->store_unit_id==$unit->id) selected @endif>{{$unit->name}}</option>
                                             @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Rack
                                        <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#store_rack">
                                            <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                        </a>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="rack_id" >
                                             <option value="">~~Select One~~</option>
                                             @foreach($page_data['racks'] as $rack)
                                             <option value="{{$rack->id}}" @if($row->rack==$rack->id) selected @endif>{{$rack->name}}</option>
                                             @endforeach
                                            </select>
                                        </div>
                                       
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
                            <form method="post" action="#" autocomplete="off">
                            @csrf
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">  Search Item
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                    </div>
                                    
                                    <label class="col-lg-2 col-md-2 control-label"> 
                                            <button type="submit" class="btn btn-info m-r-20">Search</button>
                                    </label>  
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
