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
                                        <label class="col-lg-2 col-md-2 control-label">  PO
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Authorised By
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                        
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Code
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PO No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['remarks'];?>
                                        </div>   
                                    </div>
                                      <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Vendor Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['name'];?>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> PO Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php echo @$post_data['remarks'];?>
                                        </div>   
                                    </div>
                                   
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Address
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                          
                                    </div>
                                     <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">City                                        </label>
                                         <div class="col-lg-2 col-md-2">
                                           <?php echo @$post_data['name'];?>
                                        </div>
                                          
                                    </div>
                                     
                                   <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="radio" name="name" required>Cash
                                             &nbsp;&nbsp;<input type="radio" name="name" required>Cheque
                                              &nbsp;&nbsp;<input type="radio" name="name" required>Online
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-3 col-md-3" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Approve</button>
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
