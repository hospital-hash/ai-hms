@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url(@$page_data['search_url'])}}" id="save_grn_purchase_cart">
                        @csrf
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                @include('search_filters.company')
                            </div>
                            <div class="form-group row">
                                @include('search_filters.users')
                                @include('search_filters.patient_type')
                                @include('search_filters.hospital_sub_departments')
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">	OPID
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid">
                                </div>
                                @include('search_filters.opd_chief_complains')

                            </div>
                            <div class="form-group row">
                                @include('search_filters.unit')
                                @include('search_filters.consultation_types')
                                @include('search_filters.gender')
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-10 col-md-10"></div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                    <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>OPID </th>
                                        <!-- <th nowrap>Bill No </th> -->
                                        <!-- <th nowrap>Bill No </th> -->
                                        <!-- <th nowrap>DOA </th> -->
                                        <th nowrap>Patient Name </th>
                                        <!-- <th nowrap>Mobile </th> -->
                                         <th nowrap>Age/Gender </th> 
                                        <th nowrap>Address </th>
                                        <th nowrap>Doctor Name </th>
                                        <th nowrap>Department </th>
                                        <th nowrap>Unit </th>
                                        <th nowrap>Diagnostic </th>
                                        <th nowrap>OPD Type </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0){foreach($results as $result){
                                            
                                            if(substr($result->op_id,0,4)!='WPID'){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$result->member_code}}</td>
                                        <td nowrap>{{@$result->op_id}}</td>
                                        <!-- <td nowrap>{{@$result->appointment_number}}</td> -->
                                        <!-- <td nowrap>{{@$result->created_at}}</td> -->
                                        <td nowrap>{{@$result->title.' '.@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <!-- <td nowrap>{{@$result->mobile}} </td> -->
                                         <td nowrap>{{@$result->age}}/ {{(get_patient_selected_row_by_patient_code($result->member_code)->gender_id==1) ? "Male" : "Female"}} </td> 
                                        <td nowrap>{{@$result->local_address}}</td>
                                        <td nowrap>
                                            Dr. {{@get_member_by_code($result->doctor_id)->first_name}}
                                            {{@get_member_by_code($result->doctor_id)->middle_name}}
                                            {{@get_member_by_code($result->doctor_id)->last_name}}
                                        </td>
                                        <td nowrap>{{@get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{@get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}</td>
                                        <td nowrap>{{@get_chief_complain_by_id($result->chief_complain_id)->name}}</td>
                                        <td nowrap>{{@get_consultation_type($result->consultation_id)->name}}</td>
                                        <!-- <td nowrap><a href="{{url('opd/opd-consultation-detail/'.$result->id)}}" class="btn btn-primary btn-xs" target="blank">Print</a></td> -->
                                    </tr>
                                    <?php } } }else{?>
                                    <tr>
                                        <td colspan="11" align="center"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()