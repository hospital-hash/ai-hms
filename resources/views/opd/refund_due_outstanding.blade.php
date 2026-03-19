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
                                        @include('search_filters.company')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.doctors')
                                        <label class="col-lg-2 col-md-2 control-label">	Patient Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="patient_name" class="form-control">
                                        </div>
                                        @include('search_filters.patient_type')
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
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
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
                                        <th nowrap>OPID </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Bill No		 </th>
                                        <th nowrap> Bill Date			 </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department </th>
                                        <th nowrap> Charge	</th>
                                        <th nowrap> Paid	 </th>
                                        <th nowrap> Discount	</th>
                                        <th nowrap> Refund	</th>
                                        <th nowrap> Deduction	</th>
                                        <th nowrap> Outstanding	</th>
                                        <th nowrap> Company	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                         
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->opid}}</td>
                                        <td nowrap>
                                            {{
                                                @get_patient_by_patient_code($result->uhid)->title.' '.@get_patient_by_patient_code($result->uhid)->first_name.' '.
                                                @get_patient_by_patient_code($result->uhid)->middle_name.' '.
                                                @get_patient_by_patient_code($result->uhid)->last_name
                                            }}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{get_service_master_code($result->service_master_id)->service_name}}</td>
                                        <td nowrap>{{$result->service_charge}}</td>
                                        <td nowrap>{{$result->qunatity}}</td>
                                        <td nowrap>{{$result->opd_service_charge}}</td>
                                        <!-- <td nowrap>{{$result->payment_mode}}</td> -->
                                        <td nowrap>{{$result->updated_at}}</td>
                                        <td nowrap>{{$result->cancellation_remarks}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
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
