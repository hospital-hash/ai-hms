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
                    <form method="post" action="{{url('ipd/transaction/company-change')}}" autocomplete="off">
                        @csrf
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" required class="form-control ipid" name="ipid" id="ipid" placeholder="IPID"  value="">
                                    <div class="ipd_list"></div>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">  Date  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control transfer_date_time" name="transfer_date_time" id="transfer_date_time" placeholder="transfer_date_time" value="<?php echo date('d-m-Y');?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" placeholder="Patient Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_code" id="doctor_code" name="doctor_code" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> Age & Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control guardian_name" id="guardian_name" name="guardian_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control old_bed_name" id="old_bed_name" name="old_bed_name" placeholder="Bed No" readonly required>
                                </div>
                                <!-- <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                                </div> -->
                                <!-- <label class="col-lg-2 col-md-2 control-label"> Transfer Date Time </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control transfer_date_time" name="transfer_date_time" id="transfer_date_time" placeholder="transfer_date_time" value="<?php echo date('d-m-Y h:i');?>" readonly>
                                </div> -->
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">From Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control old_company" name="old_company"  id="old_company" placeholder="From Company" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">To Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class" required="required"  name="to_company_id">
                                        <option value="">~~ Select Company ~~</option>
                                        @foreach(get_active_companys() as $company)
                                        <option value="{{$company->id}}">{{$company->credit_compay}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">From Chargeable Tariff </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control old_chargeable_tariff" id="old_chargeable_tariff" name="old_chargeable_tariff" placeholder="Chargeable Tariff" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">To Chargeable Tariff </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class" required="required"  name="to_sub_ward_id">
                                        <option value="">~~ Select Ward ~~</option>
                                        @foreach(get_array_sub_wards() as $sub_ward)
                                        <option value="{{$sub_ward->id}}">{{$sub_ward->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <small style="color:red">Updating a patient’s tariff should also require updating the bed transfer, impacting only the patient’s billing and not the patient’s information.</small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <label class="col-lg-2 col-md-2 control-label"> Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control remarks" name="remarks" id="transfer_date_time" placeholder="remarks" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-10 col-md-10 control-label">  </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" href="javascript:void(0)" class="btn btn-info m-r-20">Submit</button>
                                    <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()