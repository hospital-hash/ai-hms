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
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?><?php }else{ ?><?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php //echo date('d-m-Y h:i:s',time());?> ">
                                </div>

                                <label class="col-lg-2 col-md-2 control-label">UHID 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php //echo date('d-m-Y h:i:s',time());?> ">
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label"></label>
                                <div class="col-lg-2 col-md-2" align="right">
                                    <button type="submit" class="btn btn-info m-r-20">Patient</button>
                                    
                                </div>
                                
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">ID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="" required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Patient  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" placeholder="" readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                 <label class="col-lg-2 col-md-2 control-label">Address </label>
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                    <!-- <select class="form-control company_id" id="company_id" name="company_id" required readonly>
                                        <option value="">~~ Select Company ~~</option>
                                       
                                    </select> -->
                                </div>
                              
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="" required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" placeholder="" readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="" readonly value="<?php //echo 'OP/REC/NO/'.time();?>">
                                </div>
                                
                            </div>   
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label"> 
                                 <input type="file" class="form-control outsider_doctor" id="outsider_doctor" placeholder="">
                                </label>
                            </div>

                           <div class="form-group row" align="right">
                               
                                <div class="col-lg-12 col-md-12">
                                   <a href="" class="btn btn-info m-r-20" id="update_opd_session_cart" 
                                                data-cart_id="{{$opd_cart->id}}"
                                                >
                                                    Upload
                                                </a> 
                               
                                </div> 
                            </div>

                             <div class="form-group row">
                                 <label class="col-lg-2 col-md-2 control-label"><strong>Doctor</strong>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="name" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="<?php echo @$post_data['name'];?>">
                                              <?php //echo @$post_data['name'];?>   
                                             </option>
                                            </select>
                                        </div>

                               
                                
                            </div>

                            <div class="form-group row">
                                 
                                <div class="col-md-2 offset-sm-10" align="right">
                                   <a href="" class="btn btn-info m-r-20" id="update_opd_session_cart" 
                                                data-cart_id="{{$opd_cart->id}}"
                                                >
                                                    Save
                                                </a> 
                                <a href="javascript:void(0)"  class="btn btn-info m-r-20" id="update_opd_session_cart" 
                                                data-cart_id="{{$opd_cart->id}}"
                                                >
                                                    Reset
                                                </a> 
                                </div> 
                                
                            </div>





 <div class="form-group col-md-2 row">
                                       
                                       
                                    </div>



                        </div>
                    </div>   
               </form>

            </div>
             </div>   <!-- close form here -->
        
    </div>
</div>

@endsection()