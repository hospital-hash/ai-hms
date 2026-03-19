@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?><?php }else{ ?><?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                
                                <label class=" col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly required="required" value="<?php echo date('d-M-Y h:i:s');?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission" placeholder="" readonly value="">
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="member_code"  id="search_member_code" readonly required="required" value="">
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" readonly="readonly" id="ipid" placeholder="IPID" readonly value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class=" col-lg-2 col-md-2 control-label">Patient Name  </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">Guardian Name  </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_guardian_name" name="ipd_guardian_name"  id="ipd_guardian_name" placeholder="Guardian Name" readonly>
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class=" col-lg-2 col-md-2 control-label">Department </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">Company </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_company" name="ipd_company" id="ipd_company" placeholder="ipd_company" readonly>
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_id" id="doctor_id" name="doctor_id" readonly>
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class=" col-lg-2 col-md-2 control-label">Patient Class </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_company" id="ipd_company" name="ipd_company" readonly>
                                </div>
                            
                                <label class=" col-lg-2 col-md-2 control-label">Bed Number </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" readonly>
                                </div>
                                <label class=" col-lg-2 col-md-2 control-label">Balance </label>
                                <div class=" col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_balance_amount" id="ipd_balance_amount" name="ipd_balance_amount" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                @include('search_filters.doctors')
                                @include('search_filters.users')
                                @include('search_filters.discharge_type')
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20">Discharge Details</a>
                                    <a href="{{url($page_data['page_url'])}}" type="submit" class="btn btn-info m-r-20">Patients</a>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <!-- <th> Appt. no </th> -->
                                        <th> <input type="text" class="form-control search_ipd_uhid" name="search_ipd_uhid" placeholder="UHID"> </th>
                                        <th>   <input type="text" class="form-control search_ipd_ipid" name="search_ipd_ipid" placeholder="IPID"> </th>
                                        <th> <input type="text" class="form-control search_ipd_patient" name="search_ipd_patient" placeholder="Patient Name"> </th>
                                        <th> <input type="text" class="form-control search_ipd_company" name="search_ipd_company" placeholder="Company"> </th>
                                        <th><input type="text" class="form-control search_ipd_department" name="search_ipd_department" placeholder="Department"></th>
                                        <!-- <th> Doctor Name </th> -->
                                        <!-- <th>Ward</th> -->
                                        <th><input type="text" class="form-control search_ipd_bedno" name="search_ipd_bedno" placeholder="Bed No"></th>
                                        <th><input type="text" class="form-control search_ipd_created_at" name="search_ipd_created_at" placeholder="Admission Daate"></th>
                                    </tr>
                                </thead>
                                <tbody class="ipd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $patient = DB::table('patients')->select('patient_code','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $ward = DB::table('sub_wards')->select('id','name')->where('id',$result->sub_ward_id)->first();
                                        $bed = DB::table('bed_masters')->where(['id'=>$result->bed_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <!-- <td>{{@$result->appointment_number}}</td> -->
                                        
                                        <td><a href="javascript:void(0)" class="get_ipd_patient_data add_btn" data-uhid="{{@$result->member_code}}" data-ipid="{{$result->ip_id}}">{{@$result->member_code}}</a></td>
                                        <td>{{@$result->ip_id}}</td>
                                        <td>{{@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td>{{@$company->credit_compay}}</td>
                                        <td>{{@$dept->name}}</td>
                                        <!-- <td>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td> -->
                                        <!-- <td>{{@$ward->name}}</td> -->
                                        <td>{{@$bed->bed_number}}</td>
                                        <td>{{@$result->created_at}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row service_charge btn_form">
            <div class="col-md-12">
            <form method="post" action="<?php if(@$id){?><?php }else{ ?><?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <div class=" col-lg-4 col-md-4">
                                    <label>Discharge Instructions  </label>
                                    <input type="text" class="form-control"  required="required" >
                                </div>
                                <div class=" col-lg-2 col-md-2">
                                    <label>Discharge Date  </label>
                                    <input type="text" class="form-control"  required="required" value="<?php echo date('d-M-Y h:i:s');?>" readonly>
                                </div>
                                <div class=" col-lg-6 col-md-6">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class=" col-lg-6 col-md-6">
                                    <label>Follow Up Details  </label>
                                    <textarea class="form-control"  name="follow_up_details" required="required" col="10" rows="6" ></textarea>
                                </div>
                                
                                <div class=" col-lg-6 col-md-6">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class=" col-lg-6 col-md-6">
                                    <label>Outcome Of The Treatment  </label>
                                    <textarea class="form-control"  name="follow_up_details" required="required" col="10" rows="6" ></textarea>
                                </div>
                                
                                <div class=" col-lg-6 col-md-6">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20">Submit</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
    </div>
</div>
@endsection()