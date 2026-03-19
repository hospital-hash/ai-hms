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
                            <form method="post" action="" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-3 col-md-3 control-label"> Quatation No.
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                             <select class="select_class" name="store_convert_unit_id" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              ss   
                                             </option>
                                            </select>
                                        </div>
                                        <label class="col-lg-3 col-md-3 control-label"> Item
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                             <select class="select_class" name="store_convert_unit_id" >
                                             <option value="default"></option>
                                             <option value="ss">
                                              ss   
                                             </option>
                                            </select>
                                        </div>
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
    </div>
</div>

@endsection()
