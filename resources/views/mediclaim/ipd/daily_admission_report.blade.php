@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('ipd/reports/daily-admission-report')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.doctors')
                                        @include('search_filters.patient_type')
                                        @include('search_filters.hospital_sub_departments')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.sub_ward')
                                        @include('search_filters.company')
                                        @include('search_filters.gender')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Date/Time	 </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Company	</th>
                                        <th nowrap> Age/ Gender </th>
                                        <th nowrap> Address </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Admit Department	 </th>
                                        <th nowrap> Admit Ward	 </th>
                                        <th nowrap> Diagnosis	 </th>
                                        <th nowrap> Unit	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->member_code}}</td>
                                        <td nowrap>{{$result->ip_id}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{get_patient_by_patient_code($result->member_code)->first_name.' '.get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code($result->member_code)->last_name}}</td>
                                        <td nowrap>{{get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$result->age}} / {{get_gender_by_id($result->gender)->name}}</td>
                                        <td nowrap>{{$result->local_address}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name}}</td> 
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{get_sub_ward_by_id($result->sub_ward_id)->name}}</td>
                                        <td nowrap>{{get_ipd_provisional_diagnoses_row_by_id($result->provisional_diagnosis)->name}}</td>
                                        <td nowrap>Unit 1</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="13" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
