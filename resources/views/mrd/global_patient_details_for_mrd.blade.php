<div class="card">
    <div class="card-body">
        <div class="card-body" id="bar-parent5">
            <div class="row">
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2">
                        <a href="javascript:void(0)" class="btn btn-info m-r-20" data-bs-toggle="modal" data-bs-target="#patient_history"  style="float:left;" >Patient History</a>
                    </div>
                    <div class="col-lg-8 col-md-8"></div>
                    <div class="col-lg-2 col-md-2">
                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#patient" class="btn btn-info m-r-20" style="float:right;" >Patient</a>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-2 col-md-2 control-label">Date </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="date">{{@$rows->created_at}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">UHID </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="uhid">{{@$rows->member_code}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">ID </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="ipid_opid">{{@$mrd_session_id}}</span>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-2 col-md-2 control-label">Patient </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="patient_name">{{@get_patient_by_patient_code($rows->member_code)->title}}{{ucwords(@$rows->first_name.' '.@$rows->middle_name.' '.@$rows->last_name)}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="age_gender">{{@$rows->age}}/ {{@get_gender_by_id($rows->gender)->name}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">Company </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="company">{{@get_company_by_id($rows->company_id)->credit_compay}}</span>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="doctor_name">Dr. {{@get_member_by_code($rows->doctor_id)->first_name.' '.@get_member_by_code($rows->doctor_id)->middle_name.' '.@get_member_by_code($rows->doctor_id)->last_name}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">Department </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="department">{{@get_hospital_sub_department_by_id($rows->department_id)->name}}</span>
                    </div>
                    <label class="col-lg-2 col-md-2 control-label">Ward/Bed </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="ward_bed">{{@get_sub_ward_by_id($rows->sub_ward_id)->name}}/ {{@get_bed_by_id($rows->bed_id)->bed_number}}</span>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-2 col-md-2 control-label">Address </label>
                    <div class="col-lg-2 col-md-2">
                        <span class="address">{{@get_member_by_code($rows->doctor_id)->local_address}} {{@get_member_by_code($rows->doctor_id)->pin_code}}</span>
                    </div>
                </div>
                <input type="hidden" name="ipid_opid" value="{{@$mrd_session_id}}">
                <input type="hidden" name="uhid" value="{{@$rows->member_code}}">
                <input type="hidden" name="service_type" value="{{@$session_type}}">
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2">
                        <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:left;" data-bs-toggle="modal" data-bs-target="#patient_file">Patient File</a>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>



<!-- open model for Patient -->
<div class="modal fade" id="patient" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                        <div class="panel tab-border">
                            <header class="panel-heading panel-heading-gray custom-tab" style="background:none;">
                                <ul class="nav nav-tabs">   
                                    &nbsp;&nbsp;&nbsp;
                                    <li class="nav-item btn btn-info m-r-20" style="height: 30px; width: 333px; color: white; font-size: 18px;">
                                        <a href="#opd" data-bs-toggle="tab" style="color:white; margin-top: -10px;">OPD</a>
                                    </li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <li class="nav-item btn btn-info m-r-20" style="height: 30px; width: 333px; color: white; font-size: 18px;">
                                        <a href="#ipd" data-bs-toggle="tab" style="color:white; margin-top: -10px;">IPD</a>
                                    </li>
                                </ul>
                            </header>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane" id="opd">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-md-3 control-label">OPD Department </label>
                                            <div class="col-lg-5 col-md-5">
                                                <select name="department_id" class="form-control opd_patient_by_department_id">
                                                    <option value="">~~ Select One ~~</option>
                                                    @foreach(array_sub_department() as $department)
                                                    <option value="{{$department->id}}">{{$department->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>                                            
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="ipd">
                                            <div class="form-group row">
                                                <label class="col-lg-3 col-md-3 control-label">IPD Ward </label>
                                                <div class="col-lg-5 col-md-5">
                                                    <select name="sub_ward_id" class="form-control ipd_patient_by_sub_ward_id">
                                                        <option value="">~~ Select One ~~</option>
                                                        @foreach(get_array_sub_wards() as $sub_ward)
                                                        <option value="{{$sub_ward->id}}">{{$sub_ward->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>                                            
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-scrollable" id="sale_print_receipt">
                    <table class="table table-striped table-hover full-width return_response"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> ID		</th>
                                <th nowrap> Name	 </th>
                                <th nowrap> Age  </th>
                                <th nowrap> Gender </th>
                            </tr>
                        </thead>
                        <tbody class="lab_response_data">
                            
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient -->

  <!-- open model for Patient history -->
<div class="modal fade" id="patient_history" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <h4 class="modal-title" id="exampleModalLabel" style="color:white;">Patient History</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body " id="bar-parent5">
                    <div class="row">
                        <div class="panel tab-border">
                            <!-- <header class="panel-heading panel-heading-gray custom-tab" style="background:none;">
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">COMPLAIN</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">PROVISIONAL DIAGNOSIS</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">VITALS </a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">MEDICAL HISTORY</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">SURGICAL HISTORY</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">FAMILY HISTORY</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">PLAN OF CARE</a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">TREATMENT </a>
                                    </li>
                                </ul>
                                <ul>   
                                    <li class="nav-item">
                                        <a href="#" data-bs-toggle="tab">DOCTOR'S NOTES</a>
                                    </li>
                                </ul>

                                
                            </header> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient history -->

    <!-- open model for Patient file -->
<div class="modal fade" id="patient_file" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <h4 class="modal-title" id="exampleModalLabel" style="color:white;">Patient file</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body " id="bar-parent5">
                    <div class="row">
                        <div class="panel tab-border">
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient file -->

  