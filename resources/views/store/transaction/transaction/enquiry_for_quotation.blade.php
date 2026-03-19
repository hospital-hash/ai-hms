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
                                        <label class="col-lg-2 col-md-2 control-label">Enquiry No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                             <select class="select_class" name="store_convert_unit_id" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              ss   
                                             </option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                             <select class="select_class" name="store_convert_unit_id" >
                                             <option value="default">~~Select~~</option>
                                             <option value="ss">
                                              ss   
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Items
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                             <select class="select_class" name="store_convert_unit_id" >
                                             <option value="default">~~Select~~</option>
                                             <option value="ss">
                                              ss   
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-3 col-md-3" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Add</button>
                                           
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label"> Remarks
                                        </label>
                                        <div class="col-lg-11 col-md-11">
                                             <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">Vendor Notes
                                        </label>
                                        <div class="col-lg-11 col-md-11">
                                             <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                    </div><hr>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-3 col-md-3" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">AutoMail</button>
                                             <button type="submit" class="btn btn-info m-r-20">Reset</button>
                                           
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
