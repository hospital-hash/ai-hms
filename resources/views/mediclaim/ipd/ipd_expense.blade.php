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
                            <label class="col-lg-2 col-md-2 control-label">Receipt No  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control receipt_no" name="receipt_no" id="receipt_no" placeholder="" readonly  value="E21220000000001">
                                <div class="ipd_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" id="ipid" placeholder="IPID"  value="">
                                <div class="ipd_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" placeholder="Patient Name " readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">From Company </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control old_company" name="old_company"  id="old_company" placeholder="From Company" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"> Date </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control transfer_date_time" name="transfer_date_time" id="transfer_date_time" placeholder="transfer_date_time" value="<?php echo date('d-m-Y h:i');?>" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Amount </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control pay_amount" name="pay_amount"  id="pay_amount" placeholder="Enter Amount" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Dr.Payment </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="radio" name="doctor_payment_status"  id="doctor_payment_status" value="yes"> Yes&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="doctor_payment_status"  id="doctor_payment_status" value="no"> No
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label">Remarks </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control remarks" name="remarks"  id="remarks" placeholder="Enter Remarks" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-10 col-md-10 control-label"> </label>
                            <div class="col-lg-2 col-md-2">
                                <button type="button" href="javascript:void(0)" class="btn btn-info m-r-20">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()