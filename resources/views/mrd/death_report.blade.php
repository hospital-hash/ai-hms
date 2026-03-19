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
                                        @include('search_filters.gender')
                                    </div>
                                    <div class="form-group row">
                                        <input type="hidden" value="4" name="discharge_type_code">
                                        @include('search_filters.patient_type')
                                        <div class="col-lg-5 col-md-5"></div>
                                        <div class="col-lg-3 col-md-3">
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
                                        <th nowrap>IPID </th>
                                        <th nowrap>Diagnosis(ICD Code)	 </th>
                                        <th nowrap> Patient Name </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	</th>
                                        <th nowrap> Gender </th>
                                        <th nowrap> Age	</th>
                                        <th nowrap> Address	</th>
                                        <th nowrap> Discharge Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $patient = DB::table('patients')->select('age','gender_id','local_address','guardian_name')->where(['patient_code'=>$result->member_code])->first();
                                                $doctor = DB::table('members')->select('first_name','middle_name','last_name')->where(['member_code'=>$result->doctor_id])->first();
                                    ?>

                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->member_code}}</td>
                                        <td nowrap>{{$result->ip_id}}
                                            <!-- <form method="post" action="{{url('ipd/reports/ipd-details-bills')}}">
                                                @csrf()
                                            <button type="submit" name="ipid" value="{{$result->ip_id}}" class="btn btn-info m-r-20">{{$result->ip_id}}</button>
                                            
                                            <form> -->
                                        </td>
                                        <td nowrap></td>
                                        <td nowrap>{{$result->title.' '.$result->first_name.' '.$result->middle_name.' '.$result->last_name}}</td>
                                        <td nowrap>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td> 
                                        <td nowrap>{{$result->department_name}}</td>
                                        <td nowrap>
                                            {{get_gender_by_id($patient->gender_id)->name}}
                                        </td>
                                        <td nowrap>{{$result->age}}</td>
                                        <td nowrap>{{$result->local_address}}</td>
                                        <td nowrap>{{get_mrd_discharge_types_by_id($result->discharge_type_id)->name}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="20" align="center">No Data Found!</td>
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
