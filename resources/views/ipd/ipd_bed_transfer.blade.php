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
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="">
                                <div class="ipd_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Admission Date  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly required="required" value="">
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name"  readonly>
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control guardian_name" id="guardian_name" name="guardian_name" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control doctor_code" id="doctor_code" name="doctor_code" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"> Transfer Date Time </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control transfer_date_time" name="transfer_date_time" id="transfer_date_time"  value="<?php echo date('d-m-Y h:i');?>" readonly>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'>
            @csrf
        <div class="form-group row">
            <div class="col-md-3 col-sm-3"></div>
            <div class="col-md-2 col-sm-2"><strong>Current Location</strong></div>
            <div class="col-md-2 col-sm-2"></div>
            <div class="col-md-3 col-sm-3"><strong>Transfer Location</strong></div>
        <div>
        <div class="form-group row">
            
            <div class="col-md-2 col-sm-2"></div>
            <div class="col-md-4 col-sm-4">
                <div class="card-body" id="bar-parent1">
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Patient Class (Ward)</label>
                        <div class="col-sm-6">
                            <select class="form-control old_patient_class_ward" id="old_patient_class_ward" name="old_patient_class_ward" readonly="readonly" required>
                                <option value="">~~ Select Ward ~~</option>
                                <?php 
                                    $sub_wards = DB::table('sub_wards')->select('id','name')->where('status',1)->get();
                                    foreach($sub_wards as $sub_ward){
                                ?>
                                <option value="{{$sub_ward->id}}"  >{{$sub_ward->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Bed No</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control old_bed_name" id="old_bed_name" name="old_bed_name" readonly required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Chargeable Tariff</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control old_chargeable_tariff" id="old_chargeable_tariff" name="old_chargeable_tariff" readonly required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Type</label>
                        <div class="col-sm-6">
                            <select class="form-control patient_type" id="patient_type" name="patient_type">
                                <option value="">~~ Select One ~~</option>
                                <?php 
                                    $patient_types = DB::table('ipd_patient_types')->select('id','name')->where('status',1)->get();
                                    foreach($patient_types as $patient_type){
                                ?>
                                <option value="{{$patient_type->id}}"  >{{$patient_type->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="card-body" id="bar-parent1">
                    <input type="hidden" class="form-control uhid" name="uhid" required>
                    <input type="hidden" class="form-control ipid" name="ipid" required>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Patient Class (Ward)</label>
                        <div class="col-sm-6">
                            <select class="form-control sub_ward_id" id="sub_ward_id" name="sub_ward_id" required>
                                <option value="">~~ Select Ward ~~</option>
                                <?php 
                                    $sub_wards = DB::table('sub_wards')->select('id','name')->where('status',1)->get();
                                    foreach($sub_wards as $sub_ward){
                                ?>
                                <option value="{{$sub_ward->id}}"  >{{$sub_ward->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Bed No</label>
                        <div class="col-sm-6">
                            <select class="form-control bed_id" id="bed_id" name="bed_id" required>
                                <option value="">~~ Select Bed ~~</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Chargeable Tariff</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control chargeable_tariff" id="chargeable_tariff" name="chargeable_tariff" readonly required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Remarks</label>
                        <div class="col-sm-6">
                            <textarea class="form-control remarks" id="remarks" name="remarks" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label"></label>
                        <div class="col-sm-6">
                            <button type="submit" href="javascript:void(0)" class="btn btn-info m-r-20">Submit</button>
                            <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Reset</button>
                            <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Vacent</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2 col-sm-2"></div>
        </div>
        </form>
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()