@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <div class="row">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">DOA  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly required="required" value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">DOD  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="dod" id="dod"  autocomplete="off"  readonly>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Print TPA Bill</a>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="">
                                <div class="ipd_list"></div>
                            </div>
                        </div>
                    
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Ward/Bed</label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control guardian_name" id="guardian_name" name="guardian_name" readonly>
                            </div> 
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control doctor_name" name="doctor_name"  id="doctor_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Company </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control company" name="company"  id="company" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()