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
                    <form method="post" action="{{url('store/master/'.$code.'/edit-vendor-type-master')}}" autocomplete="off">
                         @csrf
                        <div class="card-body">
                            <div class="card-body" id="bar-parent5">
                                <div class="row">
                                        <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="{{url('store/master/vendor-type-master')}}" class="btn btn-info">New</a>
                                        </div> 
                                    </div><hr>
                                    <div class="form-group row new_vendor_form">
                                        <label class="col-lg-2 col-md-2 control-label">	 Vendor Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="vendor_type_name" value="{{$result->name}}" class="form-control" required>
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
                                                            $vendors_item_type = DB::table('store_vendor_type_masters')->where(['item_type_code'=>$result->code,'vendor_type_code'=>$code])->first();
                                                ?>
                                                <tr>
                                                    <td><input type="checkbox" @if($vendors_item_type) checked @endif name="item_type_code[]" class="all_item_code" value="{{$result->code}}"></td>
                                                    <td>{{$i++}}</td>
                                                    <td>{{$result->code}}</td>
                                                    <td>{{$result->name}}</td>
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
