@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php 
            if($result_row->service_type=='IPD')
            {
                $ward = get_sub_ward_by_id(get_ipd_consultations_by_id($result_row->ipid_opid)->sub_ward_id)->name;
                $bed = get_ipd_consultations_by_id($result_row->ipid_opid)->bed_name;
                $doctor_code = get_ipd_consultations_by_id($result_row->ipid_opid)->doctor_id;
                $doctor_name = get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name;
                $department_id = get_ipd_consultations_by_id($result_row->ipid_opid)->department_id;
                $department = get_ipd_consultations_by_id($result_row->ipid_opid)->department_name;
            }
            if($result_row->service_type=='OPD')
            {
                $ward = 'OPD Ward';
                $bed = '';
                $doctor_code = get_opd_consultation_row_by_opid($result_row->ipid_opid)->doctor_id;
                $doctor_name = get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name;
                $department_id = get_opd_consultation_row_by_opid($result_row->ipid_opid)->department_id;
                $department = get_hospital_sub_department_by_id(get_opd_consultation_row_by_opid($result_row->ipid_opid)->department_id)->name;
            }

        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <input type="hidden" class="form-control" name="reception_id"  id="reception_id" value="{{$result_row->reception_id}}" readonly>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Date  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$result_row->created_at}}" readonly>
                                    </div>
                                    <span class="col-lg-2 col-md-2">UHID </span>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="uhid" id="uhid" value="{{$result_row->uhid}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label"> </label>
                                    <div class="col-lg-2 col-md-2">
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#largeModel" class="btn btn-info m-r-20" style="float:right;" >Patient</a>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">ID </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ipid_opid"  id="ipid_opid" value="{{$result_row->ipid_opid}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Patient </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="patient_name"  id="patient_name" value="{{get_patient_by_patient_code($result_row->uhid)->title.' '.get_patient_by_patient_code($result_row->uhid)->first_name.' '.get_patient_by_patient_code($result_row->uhid)->middle_name.' '.get_patient_by_patient_code($result_row->uhid)->last_name}}" readonly>
                                    </div>
                                    <?php
                                        $patientData = get_opd_consultations_ipd_consultation_by_id_by_type($result_row->ipid_opid, strtolower($result_row->service_type));
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="gender" value="{{get_gender_by_id(get_patient_by_patient_code($result_row->uhid)->gender_id)->name}}">
                                        <input type="text" class="form-control" name="age_gender"  id="age_gender" value="{{$patientData['age'].' / '.get_gender_by_id(get_patient_by_patient_code($result_row->uhid)->gender_id)->name}}" readonly>
                                    </div>
                                   
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Ward/ Bed </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="sub_ward_id" value="{{@get_ipd_consultations_by_id($result_row->ipid_opid)->sub_ward_id}}">
                                        <input type="hidden" name="sub_ward_name" value="{{@get_sub_ward_by_id(get_ipd_consultations_by_id($result_row->ipid_opid)->sub_ward_id)->name}}">
                                        <input type="hidden" name="bed_id" value="{{@get_ipd_consultations_by_id($result_row->ipid_opid)->bed_id}}"> 
                                        <input type="hidden" name="bed_name" value="{{@get_ipd_consultations_by_id($result_row->ipid_opid)->bed_name}}">
                                        <input type="text" class="form-control" name="ward_bed" id="ward_bed" value="{{$ward.'/'.$bed}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="doctor_code" value="{{@$doctor_code}}">
                                        <input type="text" readonly class="form-control"  id="doctor_name" value="{{$doctor_name}}" name="doctor_name" required>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Department </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="department_id" value="{{$department_id}}">
                                        <input type="text" class="form-control" name="department_name"  id="department_name" value="{{$department}}" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    
                                    <label class="col-lg-2 col-md-2 control-label">Request No </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="request_no" id="request_no" value="{{$result_row->request_id}}" readonly>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Address </label>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="text" readonly  class="form-control"  id="address" value="{{get_patient_by_patient_code($result_row->uhid)->local_address}}" name="address" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Film No. </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control film_no" id="film_no" readonly value="{{$result_row->film_no}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Case Paper No.</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control case_paper_no" id="case_paper_no" readonly value="{{$result_row->case_paper_no}}">
                                    </div>
                                </div>
                                <br><br>
                                <?php if(@$post_data){ $i=1;?>
                                <div class="form-group row">
                                    <div class="col-lg-12 col-md-12 table-scrollable">
                                            <table class="table table-striped table-hover full-width"
                                            id="example4">
                                                <thead>
                                                    <tr class="theade_tr_style">
                                                        <th>Sr No</th>
                                                        <th> Procedure	 </th>
                                                        <th> Template </th>
                                                        <th> Edit Template	 </th>
                                                        <th> Doctor </th>
                                                        <th> Status </th>
                                                        <th> Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="cart_tbody">
                                                    @foreach($results as $result)
                                                    <?php 
                                                        if($result->status!=0){$status='disabled';}else{ $status='enabled';}
                                                    ?>
                                                    <form method="post" action="{{url('diagnostics/transaction/store-reporting-authorized')}}" autocomplete="off">
                                                        <input type="hidden" name="reporting_id" value="{{$result->reporting_id}}">
                                                        <input type="hidden" name="request_id" value="{{$result->request_id}}">
                                                        <input type="hidden" name="order_id" value="{{$result->order_id}}">
                                                    @csrf
                                                    <tr class="odd gradeX" class="row">
                                                        <td>{{$i++}}</td>
                                                        <td>{{$result->service_name}}</td>
                                                        <td>{{$result->template_title}}</td>
                                                        <td>
                                                            <?php 
                                                                if(Session::get('template_details')==true)
                                                                {
                                                                    $templateData = Session::get('template_details');
                                                                }
                                                                else
                                                                {
                                                                    $templateData = $result->template_details;
                                                                }?>
                                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#template_model" data-order_id="{{$result->order_id}}" class="authorized_template"  data-template_details="{{$templateData}}" title="Click Here for edit Template">Template</a>
                                                        </td>
                                                        <td>
                                                            <select name="doctor_code" <?php //echo $status;?> class="select_class" required>
                                                                <option value="">~~ Select One ~~</option>
                                                            <?php 
                                                                $doctors = get_active_record_array_results('members');
                                                                foreach($doctors as $doctor)
                                                                {?>
                                                                    
                                                                <option value="{{$doctor->member_code}}"
                                                                <?php if($doctor->member_code==$result->authorized_doctor_code) {echo 'selected';} ?>
                                                                >{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                                            <?php }?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="status" class="select_class" required>
                                                                <option value="">~~ Select One ~~</option>
                                                                <option value="approve" <?php if($result->status==1){echo 'selected';}?> > Approve </option>
                                                                <option value="reject" <?php if($result->status==2){echo 'selected';}?>> Reject </option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <?php //if($status!='disabled') {?>
                                                            <button type="submit" class="btn btn-info m-r-20"> Save</button> 
                                                            <?php //}?>
                                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_auth_report" data-service_order_id="{{$result->service_order_id}}" data-request_id="{{str_replace('/','_',$result->request_id)}}" data-order_id="{{$result->order_id}}"  data-reporting_id="{{$result->reporting_id}}" >Print</a>
                                                        </tr> 
                                                    </form> 
                                                    @endforeach 
                                                    
                                                </tbody>
                                            </table>
                                        
                                    </div>
                                </div>
                                <?php }?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
  <!-- open model for Patient -->
  <div class="modal fade" id="largeModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <!-- <h4 class="modal-title" id="exampleModalLabel">Modal title</h4> -->
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body " id="bar-parent5">
                    <div class="row">
                        <div class="form-group row">
                            <input type="hidden" class="search_token" name="_token" value="{{ csrf_token() }}" />
                            <label class="col-lg-2 col-md-2 control-label">Module </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="service_type" class="form-control rep_auth_service_type">
                                    <option value="all">All</option>
                                    <option value="OPD">OPD</option>
                                    <option value="IPD">IPD</option>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Status </label>
                            <div class="col-lg-4 col-md-4">
                                <select name="service_status" class="form-control rep_auth_service_status">
                                    <option value="all">All</option>
                                    <option value="1">Done</option>
                                    <option value="0">Pending</option>
                                    <option value="0">Reject</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Date </label>
                            <div class="col-lg-4 col-md-4">
                                <input type="text" class="form-control mdl-textfield__input flatpickr-input active rep_auth_date" name="rep_auth_date" id="date" value="<?php echo date('d-m-Y');?>">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Request </label>
                            <div class="col-lg-4 col-md-4">0</div>
                        </div>
                    </div>
                </div>
                <div class="table-scrollable" id="sale_print_receipt">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Request No	 </th>
                                <th nowrap> ID		</th>
                                <th nowrap> UHID		</th>
                                <th nowrap> Patient </th>
                                <th nowrap> Type </th>
                                <th nowrap> Status	 </th>
                            </tr>
                        </thead>
                        <tbody class="lab_response_data">
                            
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient -->
  <!-- open model for template -->
  <div class="modal fade" id="template_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <!-- <h4 class="modal-title" id="exampleModalLabel">Modal title</h4> -->
                <button type="button"  class="btn-close close_model" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <!-- <form method="post" action="javascript:void();" id="store_template_in_session"> -->
            <form method="post" action="{{url('diagnostics/store_template_in_session')}}">
                @csrf()
                <div class="modal-body">
                    <div class="card-body " id="bar-parent5">
                        <div class="row">
                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12">
                                    <input type="hidden" name="diagnostic_type" value="authorization"> 
                                    <input type="hidden" name="order_id" id="order_id" class="order_id" value="">
                                    <!-- <textarea name="template_details" class="template_details" required="required" id="formsummernote"> </textarea> -->
                                    <textarea id="editor" class="form-control template_details" name="template_details" required>
                                        {{Session::get('template_details')}}
                                    </textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-8 col-md-8 control-label"> </label>
                                <div class="col-lg-4 col-md-4">
                                    <button class="btn btn-info m-r-20" style="float:right;"> Save</button> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
           
        </div>
    </div>
</div>
  <!-- close model for template -->
@endsection()
