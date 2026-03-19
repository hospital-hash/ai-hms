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
                            <form method="post" action="{{url('ot/master/store-ot-master')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> Date/Time
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> Implant Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                          
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> IPID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>">
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> DOA
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>"readonly>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label">Doctor
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>"readonly>
                                        </div>
                                        </div>
                                </div>

                                <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> UHID
                                        </label>
                                       <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> Patient
                                        </label>
                                       <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label">Age/Gender
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>
                                        </div>
                                </div>

                                 <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> Ward/Bed
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> Company
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$post_data['name'];?>"readonly>
                                        </div>

                                          
                                    </div>
                                </div>

                                 <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> Address
                                        </label>
                                        <div class="col-lg-10 col-md-12">
                                            <textarea class="form-control" name="name" value="<?php //echo @$post_data['name'];?>"readonly></textarea>
                                        </div>

                                       

                                          
                                    </div>
                                </div>

                                 <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-2 col-md-2 control-label"> Remark
                                        </label>
                                        <div class="col-lg-10 col-md-12">
                                            <textarea class="form-control" name="name" value="<?php //echo @$post_data['name'];?>"></textarea>
                                        </div>

                                       

                                          
                                    </div>
                                </div>

                                <!--Second section start -->
                               <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"><strong>Implant</strong>
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <select class="form-control" name="name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="<?php echo @$post_data['name'];?>">
                                              <?php //echo @$post_data['name'];?>   
                                             </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Company</strong>
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>"readonly>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Vender</strong>
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <select class="form-control" name="name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="<?php echo @$post_data['name'];?>">
                                              <?php //echo @$post_data['name'];?>   
                                             </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Model No.</strong>
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>">
                                        </div>
                                    </div>

                                     <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Batch No.</strong>
                                        </label>
                                         <div class="col-lg-9 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>">
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Qty.</strong>
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>">
                                        </div>
                                    </div>

                                     <div class="form-group col-md-3">
                                        <label class="col-lg-6 col-md-2 control-label"> <strong>Remark</strong>
                                        </label>
                                        <div class="col-lg-12 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php //echo @$post_data['name'];?>">
                                        </div>
                                    </div>




                                    <div class="form-group col-md-2 offset-sm-1">
                                        <label class="col-lg-6 col-md-2 control-label">
                                        </label>
                                        <div class="col-md-2">
                                          <a href="{{url('ot/master/'.$result->id.'/sub-ot-charge-master')}}" class="btn btn-primary btn-xs">
                                                Add
                                            </a>
                                        </div></div>
                                </div> 


                            </div>
                    </div>
                    </div>
                             

                               

                                <div class="row">
                                    
                                    <div class="col-lg-2 col-md-2 offset-sm-10" align="right">
                                           <a href="{{url('ot/master/'.$result->id.'/sub-ot-charge-master')}}" class="btn btn-primary btn-xs">
                                                Save
                                            </a>

                                            <a href="{{url('ot/master/'.$result->id.'/sub-ot-charge-master')}}" class="btn btn-primary btn-xs">
                                                Reset
                                            </a>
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
