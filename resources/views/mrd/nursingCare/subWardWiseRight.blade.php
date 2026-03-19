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
                        <form method="post" action="{{url('mrd/master/nursing/store-sub-ward-wise-right')}}" autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Users </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="user_name" id="user_name" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('mrd/master/nursing/ipd-sub-wards')}}" class="form-control user_name" data-source="mrdNursing" required autocomplete="off">
                                            <input type="hidden" name="user_id" id="user_id" class="form-control user_id" required>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> </label>
                                        <div class="col-lg-2 col-md-2">
                                            <div class="show_users"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 42%; height: 500px; overflow-y: scroll; overflow-x: scroll;">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th><input type="checkbox"></th>
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> IPD Wards		</th>
                                        </tr>
                                    </thead>
                                    <tbody class="response_class">
                                        
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
