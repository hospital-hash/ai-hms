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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.ipd.selectOptionDischargeIpid')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.ipd.ipdDiagnostic')
                                        <label class="col-lg-2 col-md-2 control-label">	  </label>
                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width">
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
                                        if(count($results)>0){
                                        foreach(@$results as $icdEntry){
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
                                    
                                    <?php  } } else{?>
                                    <tr>
                                        <td colspan="15" align="center">No Data Found </td>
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
