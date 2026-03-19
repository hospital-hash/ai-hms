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
                <input type="radio" name="payment_type" id="payment_receive" value="payment"> 
                <label for="payment_receive"><strong>IPD Payment</strong></label> &nbsp;&nbsp;
                <input type="radio" name="payment_type" id="opd_payment_receive" value="opd_payment"> 
                <label for="opd_payment_receive"><strong>OPD Payment</strong></label> &nbsp;
                <!-- <input type="radio" name="payment_type" id="payment_bifurcation" value="bifurcation"> 
                <label for="payment_bifurcation"><strong>Bifurecation</strong></label> -->
                <form method="post" action="{{url('mediclaim/transaction/store-payment-receive')}}">
                    @csrf()
                    <div class="card card-box payment_receive">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="company_name">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" name="company_name"  id="company_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="submit_number">Submit Number<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control submit_number" name="submit_number"  id="submit_number" readonly value="{{get_today_order_id('CCC', 'mediclaim_file_submissions')}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control payment_receive_ipid" 
                                    name="ipid" id="payment_receive_ipid"  
                                    autocomplete="off"
                                    data-tpa_url="{{url('mediclaim/transaction/check-patient-for-payment')}}" 
                                    data-tpa_type="payment_receive">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Payment Date<span class="required_asterisk">*</span> </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input payment_date" name="payment_date" required id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                                <div class="col-lg-6 col-md-6 control-label"></div>
                                <label class="col-lg-2 col-md-2 control-label">
                                    <div class="return_response_msg"></div> 
                                </label>
                            </div>
                            <!-- <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="current_ipd_bill_amount">Current IPD Bill Amt </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_ipd_bill_amount" name="current_ipd_bill_amount"  id="current_ipd_bill_amount" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="current_ipd_bill_amount">Current IPD Dist Amt </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_ipd_discount_amount" name="current_ipd_discount_amount"  id="current_ipd_discount_amount" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="current_ipd_bill_amount">Net Bill Amt </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_bill_amount" name="current_bill_amount"  id="current_bill_amount" readonly>
                                </div>
                            </div> -->
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="claim_amount">Claim Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control claim_amount" name="claim_amount"  id="claim_amount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="approve_amount">Approve Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control approve_amount" name="approve_amount"  id="approve_amount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="total_paid_amount_after_refund_amount">Patient Paid Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_paid_amount_after_refund_amount" name="total_paid_amount_after_refund_amount"  id="total_paid_amount_after_refund_amount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="mediclaim_receive_amount">Receive Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" name="receive_amount" class="form-control mediclaim_receive_amount" id="mediclaim_receive_amount">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="mediclaim_case_number">Case Number </label>
                                <div class="col-lg-4 col-md-4">
                                    <input type="text" name="case_number" class="form-control mediclaim_case_number" id="mediclaim_case_number" placeholder="case1, case2, case3, ...">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="mediclaim_tds_percent">TDS (%) </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mediclaim_tds_percent" id="mediclaim_tds_percent">
                                    <input type="hidden" class="form-control tds_percent" name="tds_percent"  id="tds_percent">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="mediclaim_tds_rupees">TDS (₹) </label>
                                <div class="col-lg-4 col-md-4">
                                    <input type="text" class="form-control mediclaim_tds_rupees" name="tds_rupees"  id="mediclaim_tds_rupees">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="net_payment_amount">Net Payment Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control net_payment_amount" name="net_payment_amount"  id="net_payment_amount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="deducation_amount">Balance Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control deducation_amount" name="deducation_amount"  id="deducation_amount" readonly>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <!-- <span style="color:red;">Balance Amount Should be Auto Discount</span> -->
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="payment_mode">Payment Mode </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="radio" class="payment_mode" name="payment_mode"  id="payment_mode" value="Online" required checked> Bank Transfer
                                    <input type="hidden" name="online_payment_type_id" value="1">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control bank_id" id="bank_id" name="bank_id" required>
                                        <option value="">~~ Select Bank ~~</option>
                                        <?php 
                                            $banks = DB::table('bank_masters')->where('status',1)->get();
                                            foreach($banks as $bank){
                                        ?>
                                        <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Transaction ID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control check_number" required name="check_number" id="check_number">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2"> 
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="payment_receive"> Submit</button>
                                    <a href="{{url('mediclaim/transaction/file-submission')}}" class="btn btn-info m-r-20">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <form method="post" action="{{url('mediclaim/transaction/store-payment-bifurcation')}}">
                    @csrf()
                    <div class="card card-box payment_bifurcation">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Module ID<span class="required_asterisk">*</span>  </label>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="">
                                    <div class="ipd_list"></div> -->
                                    
                                    <input type="text" class="form-control payment_bifurcation_ipid" 
                                    name="ipid" id="payment_bifurcation_ipid"  
                                    autocomplete="off"
                                    data-tpa_url="{{url('mediclaim/transaction/check-patient-for-payment')}}" 
                                    data-tpa_type="payment_bifurcation">
                                    <div class="return_response_msg"></div> 
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="company_name">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" name="company_name"  id="company_name" readonly>
                                </div>  
                                <label class="col-lg-2 col-md-2 control-label" for="tracker_number">Tracker Number<span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control tracker_number" name="tracker_number"  id="tracker_number" readonly value="{{get_today_order_id('CCC', 'mediclaim_file_submissions')}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="patient_name">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="admission_date">Admission Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly  value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="discharge_date">Discharge Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly  value="">
                                </div>
                            </div>
                        
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="ward">Ward/ Bed</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ward_bed" name="ward_bed"  id="ward_bed" readonly  value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="department_name">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_name" id="department_name" name="department_name" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12">
                                    <h3>Hospital Bill Details</h3>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="totalHospitalServiceCharge">Claim Hospital </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control totalHospitalServiceCharge" name="totalHospitalServiceCharge"  id="totalHospitalServiceCharge" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="totalPharmacyCharge">Claim Pharmacy </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control totalPharmacyCharge" name="totalPharmacyCharge"  id="totalPharmacyCharge" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="total_ipd_patient_discount">Claim Discount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_ipd_patient_discount" name="total_ipd_patient_discount"  id="total_ipd_patient_discount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="claim_amount">Total Claim </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control claim_amount" name="claim_amount"  id="claim_amount" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="approve_amount">Approve </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control approve_amount" name="approve_amount"  id="approve_amount" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="payment_date">Payment Date </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control mdl-textfield__input payment_date" name="payment_date" required id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="company_receive">Company Receive </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_receive" name="company_receive"  id="company_receive" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="company_deducation">Company Deducation </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_deducation" name="company_deducation"  id="company_deducation" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="company_tds_rs">Company TDS (RS) </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_tds_rs" name="company_tds_rs"  id="company_tds_rs" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="total_receive">Total Receive </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_receive" name="total_receive"  id="total_receive" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="total_deducation">Total Deducation </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_deducation" name="total_deducation"  id="total_deducation" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="bill_no">Bill No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control bill_no" name="bill_no"  id="bill_no" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="pending_receive">Pending Receive </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pending_receive" name="pending_receive"  id="pending_receive" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="pending_deducation">Pending Deducation </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pending_deducation" name="pending_deducation"  id="pending_deducation" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="total_receivable">Total Receivable </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_receivable" name="total_receivable"  id="total_receivable" readonly>
                                </div>
                            </div>
                            <div class="card card-box" style="border: 2px solid #ccdaed;">
                                <div class="card-body"> 
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label" for=""> </label>
                                        <div class="col-lg-2 col-md-2">
                                            Paid
                                        </div>
                                        <div class="col-lg-2 col-md-2">Deducation </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Hospital </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control hospital_paid" name="hospital_paid"  id="hospital_paid" required>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control hospital_deducation" name="hospital_deducation"  id="hospital_deducation" required>
                                        </div>
                                    
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Pharmacy </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control pharmacy_paid" name="pharmacy_paid"  id="pharmacy_paid" required>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control pharmacy_deducation" name="pharmacy_deducation"  id="pharmacy_deducation" required>
                                        </div>
                                    
                                    </div>
                                </div>
                            </div>
                            

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="total_bifurecation_paid">Total Paid </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_bifurecation_paid" name="total_bifurecation_paid"  id="total_bifurecation_paid" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="total_bifurecation_deducation">Total Deducation </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_bifurecation_deducation" name="total_bifurecation_deducation"  id="total_bifurecation_deducation" readonly>
                                </div>
                            </div>
                            <!-- <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="total_bifurecation_balance">Total Balance </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control total_bifurecation_balance" name="total_bifurecation_balance"  id="total_bifurecation_balance" readonly>
                                </div>
                            </div> -->
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="payment_mode">Payment Mode </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="radio" class="payment_mode" name="payment_mode"  id="payment_mode" value="bank_transfer" required checked> Bank Transfer
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control bank_id" id="bank_id" name="bank_id" required>
                                        <option value="">~~ Select Bank ~~</option>
                                        <?php 
                                            $banks = DB::table('bank_masters')->where('status',1)->get();
                                            foreach($banks as $bank){
                                        ?>
                                        <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Transaction ID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control check_number" required name="check_number" id="check_number">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2"> 
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="payment_bifurecation"> Submit</button>
                                    <a href="{{url('mediclaim/transaction/payment-receive')}}" class="btn btn-info m-r-20">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- start opd payment receive -->
                <form method="post" action="{{url('opd/transaction/opd-payment-with-details')}}">
                    @csrf()
                    <div class="card card-box opd_payment_receive">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input 
                                    type="text" 
                                    class="form-control opid" 
                                    name="opid" id="opid"  
                                    >
                                </div>
                                <div class="col-lg-2 col-md-2"> 
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="payment_receive"> Submit</button>
                                    <a href="{{url('mediclaim/transaction/payment-receive')}}" class="btn btn-info m-r-20">Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- close opd payment receive -->
            </div>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()