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
            <form action="{{url('mediclaim/transaction/store-tpa-tracker')}}" method="post">
                @csrf()
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_uhid" name="uhid"  id="uhid" readonly value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" 
                                class="form-control check_tpa_patient get_ipid_patient_on_key_up" 
                                name="ipid" 
                                id="ipid" 
                                require 
                                autocomplete="off" 
                                data-url="{{url('get_ipid_patient_on_key_up')}}" 
                                data-company_condition="TPA" 
                                data-tpa_url="{{url('mediclaim/transaction/check-tpa-patient')}}" 
                                data-tpa_type="tpa_tracker"
                                value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"><div class="return_response_msg"></div> </label>
                            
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
                            <label class="col-lg-2 col-md-2 control-label">Ward/ Bed  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ward_bed" name="ward_bed"  id="ward_bed" readonly  value="">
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
                            <label class="col-lg-2 col-md-2 control-label">Admission Date  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly  value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2">
                                ABHA ID <span class="required_asterisk">*</span>
                            </label>
                            <div class="col-lg-4 col-md-4">
                                <input type="text" 
                                    class="form-control abha_id" 
                                    id="abha_id" 
                                    name="abha_id" 
                                    placeholder="91-6848-7462-6154" 
                                    required 
                                    minlength="17"
                                    maxlength="17"
                                    pattern="\d{2}-\d{4}-\d{4}-\d{4}"
                                    title="ABHA ID must be in format: 91-6848-7462-6154"
                                    value="">
                                <small class="form-text text-muted">Format: 91-6848-7462-6154 (14 digits with hyphens)</small>
                            </div>
                        </div>
                        @if($type=='finalSubmit')
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label" for="caseId">Case ID  
                                <button id="rowAdder" type="button" class="btn btn-dark">
                                    <span class="bi bi-plus-square-dotted">
                                    </span> ADD
                                </button>
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control caseId" name="caseId[]"  id="caseId" required>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="claimId">Claim ID </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control claimId" id="claimId" name="claimId" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-2 col-md-2"></div>
                            <div class="col-lg-2 col-md-2">
                                <div id="newinput"></div>
                            </div>
                            
                        </div>
                        @endif
                        <div class="form-group row">
                            <label class="col-lg-3 col-md-3 control-label" for="estimate_amt">Estimate amount / Bill amount </label>
                            <div class="col-lg-3 col-md-3">
                                <input type="text" class="form-control estimate_amt allow_only_mobile_number" name="estimate_amt"  id="estimate_amt">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="date">Date & Time </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control mdl-textfield__input estimate_date" name="estimate_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <input type="time" class="form-control estimate_time" name="estimate_time"  id="estimate_time"  value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-3 col-md-3 control-label" for="approve_amt">Approved Amount </label>
                            <div class="col-lg-3 col-md-3">
                                <input type="text" class="form-control approve_amt" name="approve_amt"  id="approve_amt">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label" for="approve_date">Date & Time </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control mdl-textfield__input approve_date" name="approve_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <input type="time" class="form-control approve_time" name="approve_time"  id="approve_time"  value="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- session services open -->
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable opd_cart_list">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Upload File </th>
                                            <th> File Name	 </th>
                                            <th> Add </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <tr class="odd gradeX">

                                            <td>1</td>
                                            <td><input type="file" name="patient_document" class="form-control"></td>
                                            <td><input type="text" name="patient_document_name" class="form-control"></td>
                                            <td><button type="submit" href="javascript:void(0)" class="btn btn-info m-r-20">Add</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- session services close -->
                </div>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Status  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <select name="status" id="status" required="required" class="select_class status">
                                    <option value="">~~ Select One ~~</option>
                                    <option value="approve">Approved</option>
                                    <option value="query">Query</option>
                                    <option value="reject">Reject</option>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Remarks  </label>
                            <div class="col-lg-6 col-md-6">
                                <input type="text" class="form-control" name="remarks" id="remarks"  value="">
                                <div class="ipd_list"></div>
                            </div>
                            <div class="col-lg-9 col-md-9"> </div>
                            <div class="col-lg-3 col-md-3"> 
                                <button type="submit" class="btn btn-info m-r-20" name="submit" value="save">Save</button>
                                <?php if($type=='finalSubmit'){?>
                                <button type="submit" class="btn btn-info m-r-20" name="submit" value="final_submit">Final Submit</button>
                                <?php }?>
                                <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
{{-- javascript code --}}
<script>
document.getElementById('abha_id').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, ''); // Remove all non-digits
    
    // Limit to 14 digits
    if (value.length > 14) {
        value = value.slice(0, 14);
    }
    
    // Format as XX-XXXX-XXXX-XXXX
    let formatted = '';
    if (value.length > 0) {
        formatted = value.slice(0, 2); // First 2 digits
    }
    if (value.length > 2) {
        formatted += '-' + value.slice(2, 6); // Next 4 digits
    }
    if (value.length > 6) {
        formatted += '-' + value.slice(6, 10); // Next 4 digits
    }
    if (value.length > 10) {
        formatted += '-' + value.slice(10, 14); // Last 4 digits
    }
    
    e.target.value = formatted;
});

// Handle paste event
document.getElementById('abha_id').addEventListener('paste', function(e) {
    e.preventDefault();
    let pastedText = (e.clipboardData || window.clipboardData).getData('text');
    let digitsOnly = pastedText.replace(/\D/g, '').slice(0, 14);
    
    // Trigger input event to format
    e.target.value = digitsOnly;
    e.target.dispatchEvent(new Event('input'));
});
</script>
@endsection()