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
                                <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off" data-url="{{url('ipd/get_ipd_admission_result')}}"  value="">
                                <div class="ipd_list"></div>
                            </div>
                        </div>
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
                            <label class="col-lg-2 col-md-2 control-label">Bill No. </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control bill_no" name="bill_no"  id="bill_no" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Company  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control company_name" name="company_name" id="company_name"  readonly>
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
                            <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control guardian_name" id="guardian_name" name="guardian_name" readonly>
                            </div> 
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" readonly>
                            </div>
                            <div class="col-lg-6 col-md-6">
                               
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                            <div class="col-lg-2 col-md-2">
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Reset</a>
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
                                            <th> IPID </th>
                                            <th> UHID	 </th>
                                            <th> Patient	 </th>
                                            <th> Company </th>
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
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()