@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-22">
                <div class="card">
                    <form method="post" action="{{url('store/master/store-vendor-type-master')}}" autocomplete="off">
                         @csrf
                        <div class="card-body">
                            <div class="card-body" id="bar-parent5">
                                <div class="row">
                                        <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info new_vendor">New</a>
                                            <a href="javascript:void(0)" class="btn btn-info list_vendor">List</a>
                                            <a href="javascript:void(0)" class="btn btn-info edit_vendor">Edit</a>
                                        </div> 
                                    </div><hr>
                                    <div class="form-group row new_vendor_form">
                                        <label class="col-lg-2 col-md-2 control-label">	 Vendor Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="vendor_type_name" class="form-control" required>
                                        </div> 
                                            <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                            <a href="javascript:void(0)" class="btn btn-info">Reset</a>
                                        </div> 
                                    </div>
                                    <p></p>
                                    <div class="table-scrollable new_vendor_form" id="sale_print_receipt">
                                        <table class="table table-striped table-hover full-width" style="width:41.3% !important;">
                                            <thead>
                                                <tr class="theade_tr_style" style="font-size: 12px;">
                                                    <th nowrap> <input type="checkbox" class="check_all_vendor"></th>
                                                    <th nowrap> Sr.No      </th>
                                                    <th nowrap> Code     </th>
                                                    <th nowrap> Item Type Name </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $i=1; 
                                                    if(count($page_data['item_types'])>0)
                                                    {
                                                        foreach($page_data['item_types'] as $result)
                                                        {
                                                ?>
                                                <tr>
                                                    <td><input type="checkbox" name="item_type_code[]" class="all_item_code" value="{{$result->code}}"></td>
                                                    <td>{{$i++}}</td>
                                                    <td>{{$result->code}}</td>
                                                    <td>{{$result->name}}</td>
                                                </tr>
                                                <?php } }?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p></p>
                                    <div class="table-scrollable vendor_list" id="sale_print_receipt">
                                        <table class="table table-striped table-hover full-width" style="width:41.3% !important;">
                                            <thead>
                                                <tr class="theade_tr_style" style="font-size: 12px;">
                                                    <th nowrap> Sr.No      </th>
                                                    <th nowrap> Code     </th>
                                                    <th nowrap> Item Type Name </th>
                                                    <td>Action</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $i=1; 
                                                    if(count($results)>0)
                                                    {
                                                        foreach($results as $result)
                                                        {
                                                ?>
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{$result->vendor_type_code}}</td>
                                                    <td>{{$result->name}}</td>
                                                    <td><a href="{{url('store/master/'.$result->vendor_type_code.'/edit-vendor-type-master')}}" class="btn btn-info">Edit</a></td>
                                                </tr>
                                                <?php } }?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
