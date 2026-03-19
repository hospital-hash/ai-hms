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
                <form method="post" action="{{url('opd/transaction/store-cancel-service')}}" autocomplete="off" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="UHID " required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_opd_id" name="opid" id="search_opd_id" placeholder="OPID">
                                    <div class="show_opid"></div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="Receipt Number" readonly value="<?php echo 'C2122'.time();?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_id" name="gender_id" id="gender_id" placeholder="" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department_id" name="department_id" readonly>
                                    
                                    <!-- <select class="form-control department_id" id="department_id" name="department_id" required readonly>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                            foreach($departments as $department){
                                        ?>
                                        <option value="{{$department->id}}"  >{{$department->name}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                    <!-- <select class="form-control company_id" id="company_id" name="company_id" required readonly>
                                        <option value="">~~ Select Company ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                            foreach($companys as $company){
                                        ?>
                                        <option value="{{$company->id}}"  >{{$company->credit_compay}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                
                            </div> 
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea class="form-control" name="remarks" required></textarea>
                                </div>
                            </div> 
                            <div class="form-group row show_opd_services"></div> 
                            <div class="form-group row show_opd_service_cart"></div> 
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label">Total Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_amount" name="total_amount" id="total_amount" placeholder="0.00" readonly>
                                </div>
                            </div> 
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label">Total Discount Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_discount_amt" name="total_discount_amt" id="total_discount_amt" placeholder="0.00" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">reset</a>
                                    
                                </div>
                            </div>         
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        
    </div>
</div>
@endsection()