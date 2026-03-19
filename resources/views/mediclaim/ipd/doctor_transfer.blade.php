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
                                <input type="text" class="form-control ipid" name="ipid" id="ipid" placeholder="IPID"  value="">
                                <div class="ipd_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"> Transfer Date Time </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control transfer_date_time" name="transfer_date_time" id="transfer_date_time" placeholder="transfer_date_time" value="<?php echo date('d-m-Y h:i');?>" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" placeholder="Patient Name " readonly>
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label">Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Gender  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender" name="gender"  id="gender" readonly>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <form method="post" action="{{url('ipd/transaction/store-doctor-transfer')}}" enctype='multipart/form-data'>
            @csrf
        <div class="form-group row">
            <div class="col-md-3 col-sm-3"></div>
            <div class="col-md-2 col-sm-2"><strong>Current Doctor</strong></div>
            <div class="col-md-2 col-sm-2"></div>
            <div class="col-md-3 col-sm-3"><strong>Transfer Doctor</strong></div>
        <div>
        <div class="form-group row">
            
            <div class="col-md-2 col-sm-2"></div>
            <div class="col-md-4 col-sm-4">
                <div class="card-body" id="bar-parent1">
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Doctor</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control doctor_code" id="doctor_code" name="doctor_code" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Department</label>
                        <div class="col-sm-6">
                        <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4">
                <div class="card-body" id="bar-parent1">
                    <input type="hidden" class="form-control uhid" name="uhid" required>
                    <input type="hidden" class="form-control ipid" name="ipid" required>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Department</label>
                        <div class="col-sm-6">
                            <select class="select_class department_id" id="department_id" name="department_id" required>
                                <option value="">~~ Select Department ~~</option>
                                <?php 
                                    $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                    foreach($departments as $department){
                                ?>
                                <option value="{{$department->id}}"  >{{$department->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Doctor</label>
                        <div class="col-sm-6">
                        <!-- <select class="form-control" name="doctor_id">
                            <option value="">All</option>
                            <?php 
                                //$doctors = DB::table('members')->where('status',1)->get();
                                
                                //foreach($doctors as $doctor){?>
                            <option value="{{@$doctor->id}}" <?php //if(@$post_data['doctor_id']==@$doctor->id){echo 'selected';}?> >Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                            <?php //}?>
                        </select> -->
                            <select class="select_class member_code" id="member_code" name="doctor_code" required>
                                <option value="">~~ Select Doctor ~~</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label">Remarks</label>
                        <div class="col-sm-6">
                            <textarea class="form-control remarks" id="remarks" name="remarks" placeholder="Remarks" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pay amount" class="col-sm-6 control-label"></label>
                        <div class="col-sm-6">
                            <button type="submit" href="javascript:void(0)" class="btn btn-info m-r-20">Submit</button>
                            <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Reset</button>
                            <!-- <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Vacent</button> -->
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