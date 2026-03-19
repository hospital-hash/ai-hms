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
                                        <label class="col-lg-2 col-md-2 control-label">Vendor
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Address
                                        </label>
                                        <div class="col-lg-6 col-md-6">
                                            <input type="text" class="form-control" name="item_code" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Mobile No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                          <input type="text" class="form-control" name="item_code" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Email
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">City
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="item_code" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">PAN No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">TIN No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> DL No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" class="form-control" name="order_by" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">License No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="hsn" value="<?php echo @$post_data['name'];?>" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Service Tax No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <input type="text" class="form-control" name="item_code" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Item Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                             <select class="select_class" name="store_unit_id" >
                                             <option value="default">~~Applicable~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Item
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="store_unit_id" >
                                             <option value="default">~~Applicable~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                   
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Add</button>
                                        </div>
                                    </div>
                                    
                                </div>
                                </div>
                            <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"><strong>Terms & Condition</strong>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <select class="select_class" name="item_type_name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="ss">
                                              sss 
                                             </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                          <input type="date" class="form-control" name="item_code" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="date" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        
                                    </div>
                                   
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2" align="right">
                                           <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                              <button type="submit" class="btn btn-info m-r-20">Reset</button>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"><font size="4">Last Contract</font>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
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
