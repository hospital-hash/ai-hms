@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <form method="post" action="javascript:void()" id="store_pharmacy_package">
        @csrf
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        @include('mediclaim/package_manager_menu')
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Group Name</label>
                            <div class="col-lg-2 col-md-2">
                                <select class="select_class group_code" name="group_code"  required>
                                    <option value="">~~ Select One ~~</option>
                                    @foreach($page_data['define_group'] as $define_group)
                                    <option value="{{$define_group->group_code}}" <?php if($result_row->group_code==$define_group->group_code){ ?>selected <?php }?>}>{{$define_group->group_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Package Head</label>
                            <div class="col-lg-2 col-md-2">
                                <select class="select_class package_head_id" name="package_head_id" required>
                                    <option value="">~~ Select One ~~</option>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Package Name</label>
                            <div class="col-lg-2 col-md-2">
                                <select class="select_class package_id" name="package_id" required>
                                    <option value="">~~ Select One ~~</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Item Type</label>
                            <div class="col-lg-2 col-md-2">
                                <select class="select_class item_type_id" name="item_type_id"  required>
                                    <option value="">~~ Select One ~~</option>
                                    <?php $item_types = get_active_record_array_results('ph_item_type_masters');?>
                                    @foreach($item_types as $item_type)
                                    <option value="{{$item_type->id}}">{{$item_type->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-10 col-md-10 control-label"> </label>
                            <div class="col-lg-2 col-md-2">
                                <!-- <button type="submit" class="btn btn-info m-r-20 form_submit_button">Submit</button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row return_response">
            
        </div>
        <button type="submit" class="btn btn-info m-r-20 form_submit_button">Add</button>
        </form>
        <br>
        <form action="javsacript:void(0)" id="remove_pharmacy_item_from_package">
            <div class="row package_services" style="width: 50%; float: right;">
                
            </div>
         
        </form>
    </div>
</div>
@endsection()