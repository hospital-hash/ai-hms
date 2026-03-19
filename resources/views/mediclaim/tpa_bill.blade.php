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
                                <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">DOD  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control discharge_date" name="discharge_date" id="discharge_date"  autocomplete="off"  readonly>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Print Patient Bill</a>
                            </div>
                        </div>
                        <form action="{{url('mediclaim/transaction/add-tpa-bill')}}" method="get">
                            @csrf()
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_uhid" name="ipd_uhid"  id="ipd_uhid" readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" 
                                    class="form-control check_tpa_patient" 
                                    name="ipid"  
                                    autocomplete="off"  
                                    data-tpa_url="{{url('mediclaim/transaction/check-tpa-patient')}}" 
                                    data-tpa_type="final_submit"
                                    value=""
                                    required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"><div class="return_response_msg"></div> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Add Bill</button>
                                </div>
                            </div>
                        </form>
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
                                <input type="text" class="form-control ward_bed" id="ward_bed" name="ward_bed" readonly>
                            </div> 
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label" for="company_name">Company </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control company_name" name="company_name"  id="company_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="department_name">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control department_name" id="department_name" name="department_name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="tracker_no">Tracker No </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control tracker_no" id="tracker_no" name="tracker_no" readonly>
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-4 col-md-4"></div>
                            <div class="col-lg-4 col-md-4">
                                <a href="javascript:void(0)" id="hospital_service" class="btn btn-info m-r-20">Hospital</a>
                                <a href="javascript:void(0)" id="pharmacy_service" class="btn btn-info m-r-20">Pharmacy</a>
                                <a href="javascript:void(0)" id="ipd_tpa_discount" class="btn btn-info m-r-20">Discount</a>
                            </div>
                            <div class="col-lg-4 col-md-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" id="tpa_ipd_patient_hospital_services">
            <div class="col-md-6">
                <div class="card" >
                    <strong align="center">Hospital Bill</strong>
                    <div class="card-body ">
                        <div class="table-scrollable ipd_hospital_services">
                            
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
            <div class="col-md-6">
                <div class="card">
                    <strong align="center">TPA Bill</strong>
                    <div class="card-body ">
                        <div class="table-scrollable ipd_tpa_services">
                            
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <div class="row" id="tpa_ipd_patient_pharmacy_medicine">
            <div class="col-md-6">
                <div class="card">
                    <strong align="center">Pharmacy Bill</strong>
                    <div class="card-body ">
                        <div class="table-scrollable ipd_pharmacy_medicine">
                            
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
            <div class="col-md-6">
                <div class="card">
                    <strong align="center">TPA Bill</strong>
                    <div class="card-body">
                        <div class="table-scrollable tpa_pharmacy_medicine">
                            
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()