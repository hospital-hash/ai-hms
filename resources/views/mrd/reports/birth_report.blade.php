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
                                    <label class="col-lg-2 col-md-2"> To Type</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="ot_type">
                                                <option value="">All</option>
                                                <option value="4">Normal</option>
                                                <option value="7">Cesarean</option>
                                            </select>
                                        </div>
                                        @include('search_filters.patient_type')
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
                                        <th nowrap>Admission Date </th>
                                        <th nowrap>Patient Name </th>
                                        <th nowrap>Mother's Age </th>
                                        <th nowrap>Guardian Name</th>
                                        <th nowrap> Address </th>
                                        <th nowrap> Doctor	</th>
                                        <th nowrap> Delivery Type	</th>
                                        <th nowrap>Baby Sex	</th>
                                        <th nowrap> Weight </th>
                                        <th nowrap> Birth Date	</th>
                                        <th nowrap> Birth Time(24)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $bookingType = DB::table('ot_request_ot_booking_ot_types')->where('ot_request_booking_id',$result->id)->first();
                                                if($bookingType->delivery_type_id!=null || $bookingType->delivery_type_id!='')
                                                {
                                                
                                                $patient = DB::table('patients')->select('title','first_name','middle_name','last_name','age','gender_id','local_address','guardian_name')->where(['patient_code'=>$result->uhid])->first();
                                                $doctor = DB::table('members')->select('first_name','middle_name','last_name')->where(['member_code'=>$result->doctor_code])->first();
                                                $ipd_conslt = DB::table('ipd_consultations')->select('member_code','ip_id','created_at')->where('ip_id',$result->ipid_opid)->first();
                                    ?>

                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{$ipd_conslt->created_at}}</td>
                                        <td nowrap>{{$patient->title.' '.$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name}}</td>
                                        <td nowrap>{{$patient->age}}</td>
                                        <td nowrap>{{$patient->guardian_name}}</td>
                                        <td nowrap>{{$patient->local_address}}</td>
                                        <td nowrap>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td> 
                                        <td nowrap>{{$bookingType->delivery_type_name}}</td>
                                        <td nowrap>{{$bookingType->gender_name}}</td>
                                        <td nowrap>{{$bookingType->weight}}</td>
                                        <td nowrap>{{$bookingType->birth_date}}</td>
                                        <td nowrap>{{$bookingType->birth_time}}</td>
                                    </tr>
                                    <?php } } } else {?>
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
