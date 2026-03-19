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
                    <div class="card-body" id="bar-parent10">
                        <form method="post" action="{{url('ipd/transaction/modify-discharge-patient/'.$type)}}">
                        @csrf
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID Number  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="SearchPatient" value="true">Submit</button>
                                </div>
                            </div>
                        </form>
                        <form method="post" action="{{url('ipd/transaction/modify-discharge-patient/'.$type)}}">
                        @csrf
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" value="{{$post_data['ipid']}}" autocomplete="off" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['uhid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Admission Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['admissionDate']}}">
                                </div>
                                
                            </div>
                            <div class="form-group row">                         
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['patientName']}}">
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['gender']}}{{$patientData['age']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['gurdianName']}}">
                                </div>
                            </div>
                            <!-- <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Discharge Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['discharge_date']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="modify_status">Modify Status </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class" required name="modify_status" id="modify_status">
                                        <option value="">~~Select One~~</option>
                                        <option value="re-open">ReOpen Patient</option>
                                        <option value="change-discharge-date">Discharge Date Modify</option>
                                        <option value="adjust-bill">Adjust Bill</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">
                                    <span class="re-open">Active Patient</span>
                                    <span class="change-discharge-date">Modify Discharge Date</span>
                                    <span class="adjust-bill">Adjust Bill Amount</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control re-open" name="re_open_patient" readonly value="Active">
                                    <input type="text" class="form-control mdl-textfield__input change-discharge-date" name="discharge_date" id="date" value="<?php echo date('d-m-Y',time());?>">
                                    <input type="text" class="form-control adjust-bill" name="adjuest_bill_amount" value="0" >
                                </div>
                        
                            </div> -->
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Discharge Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$patientData['discharge_date']}}">
                                </div>
                                <?php if($type=='change-discharge-date'){?>
                                <label class="col-lg-2 col-md-2 control-label">Modify Discharge Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="discharge_date" id="date" value="<?php echo date('d-m-Y',time());?>">
                                    <input type="hidden" name="modify_status" value="change-discharge-date">
                                </div>
                                <?php }if($type=='re-open'){?>
                                <label class="col-lg-2 col-md-2 control-label">ReOpen Patient</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="re_open_patient" readonly value="Active">
                                    <input type="hidden" name="modify_status" value="re-open">
                                </div>
                                <?php }?>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="hidden" class="form-control" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                                    <button type="submit" class="btn btn-info m-r-20" name="storeData" value="true">Submit</button>
                                    <a href="{{url('ipd/transaction/re-open-patient')}}" class="btn btn-info m-r-20">Reset</a>
                                </div>
                            </div>
                            <input type="hidden" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- close ipd bill details form -->
    </div>
</div>
<script src="/path/to/cdn/jquery.min.js"></script>
<script src="/path/to/dist/js/jquery-searchbox.js"></script>


@endsection()
