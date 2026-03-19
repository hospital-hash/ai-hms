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
                        <form method="post" action="{{url('ipd/transaction/find-ipd-dischage-patient')}}">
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
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Discharge Date </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['discharge_status']}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Discharge Status </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['discharge_date']}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label" for="final_diagnosis_id">ICD-X/Final Diagnosis </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="lang" class="select_class searchWithDropDown" name="final_diagnosis_id" id="final_diagnosis_id">
                                    <option value="">&nbsp;</option>
                                    @foreach($page_data['diagnostic'] as $diagnostic)
                                    <option value="{{$diagnostic->id}}">{{$diagnostic->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button type="submit" class="btn btn-info m-r-20" id="storeIpdDiagnosisDataIntoSession" data-url="{{url('ipd/transaction/store-icd-entry-into-session')}}">Add</button>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="table-scrollable sessionCartItem">
                            <?php
                                $sessionCode = Session::get('sessionCode');
                                $carts = DB::table('ipd_icd_entry_session_carts')->where(['sessionId'=>$sessionCode])->get();
                                if(count($carts)>0){
                            ?>
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Code </th>
                                        <th> Name</th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody id="cart_tbody">
                                    <?php 
                                        $i = 1;
                                        foreach(@$carts as $cart){
                                    ?>
                                        <td>{{$i++}}</td>
                                        <td>{{$cart->diagno_code}}</td>
                                        <td>{{$cart->diagno_name}}</td>
                                        <td>
                                            <a href="javascript:void(0)"  class="btn btn-danger btn-xs remove_diagnostic_cart" id="remove_diagnostic_cart" data-cart_id="{{$cart->id}}" data-url="{{url('ipd/transaction/remove-diagnostic-cart-item')}}">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <?php  } }?>
                                </tbody>
                            </table>
                        </div>
                        <br>
                    </div>
                </div>
                <form method="post" action="{{url('ipd/transaction/find-ipd-dischage-patient')}}">
                    @csrf
                <div class="form-group row">
                    <label class="col-lg-10 col-md-10 control-label"> </label>
                    <div class="col-lg-2 col-md-2">
                        <input type="hidden" class="form-control" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                        <button type="submit" class="btn btn-info m-r-20" name="storeData" value="true">Submit</button>
                        <a href="{{url('ipd/transaction/remove-session-cart-item')}}" class="btn btn-info m-r-20">Reset</a>
                    </div>
                </div>
                </form>
                <br>
                <div class="">
                    <div class="table-scrollable">
                        <?php
                            if(count($page_data['icdEntry'])>0){
                        ?>
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap>#</th>
                                    <th nowrap> UHID </th>
                                    <th nowrap> IPID</th>
                                    <th nowrap> Date of Admission </th>
                                    <th nowrap> Date of Discharge </th>
                                    <th nowrap> Patient</th>
                                    <th nowrap> Age/Sex </th>
                                    <th nowrap> Gurdian </th>
                                    <th nowrap> Address</th>
                                    <th nowrap> Department </th>
                                    <!-- <th nowrap> Unit</th> -->
                                    <th nowrap> ICD Code</th>
                                    <th nowrap> Final Diagnosis </th>
                                    <th nowrap> Discharge Type </th>
                                </tr>
                            </thead>
                            <tbody id="cart_tbody">
                                <?php 
                                    $i = 1;
                                    foreach(@$page_data['icdEntry'] as $icdEntry){
                                ?>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>{{$icdEntry->ipid}}</td>
                                    <td nowrap>{{$icdEntry->uhid}}</td>
                                    <td nowrap>{{get_ipd_consultations_selected_row_by_ipid($icdEntry->ipid)->created_at}}</td>
                                    <td nowrap>{{get_ipd_consultations_selected_row_by_ipid($icdEntry->ipid)->updated_at}}</td>
                                    <td nowrap>{{get_patient_selected_row_by_patient_code($icdEntry->uhid)->first_name}} {{get_patient_selected_row_by_patient_code($icdEntry->uhid)->middle_name}} {{get_patient_selected_row_by_patient_code($icdEntry->uhid)->last_name}}</td>
                                    <td nowrap>{{get_patient_selected_row_by_patient_code($icdEntry->uhid)->age}} / {{get_gender_by_id(get_patient_selected_row_by_patient_code($icdEntry->uhid)->gender_id)->name}}</td>
                                    <td nowrap>{{get_patient_selected_row_by_patient_code($icdEntry->uhid)->guardian_name}}</td>
                                    <td nowrap>{{get_patient_selected_row_by_patient_code($icdEntry->uhid)->local_address}}</td>
                                    <td nowrap>{{get_ipd_consultations_selected_row_by_ipid($icdEntry->ipid)->department_name}}</td>
                                    <!-- <td>Unit</td> -->
                                    <td nowrap>{{$icdEntry->diagno_code}}</td>
                                    <td nowrap>{{$icdEntry->diagno_name}}</td>
                                    <td nowrap>{{get_mrd_discharge_types_by_id(get_ipd_consultations_selected_row_by_ipid($icdEntry->ipid)->discharge_type_id)->name}}</td>
                                    
                                </tr>
                                
                                <?php  } }?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                </div>
            </div>
        </div>
        <!-- close ipd bill details form -->
    </div>
</div>
<script src="/path/to/cdn/jquery.min.js"></script>
<script src="/path/to/dist/js/jquery-searchbox.js"></script>
<script>
    $('.js-searchBox').searchBox();
</script>

@endsection()
