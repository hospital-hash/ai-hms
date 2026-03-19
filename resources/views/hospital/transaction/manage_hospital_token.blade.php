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
            <!-- <a href="{{url('hospital/transaction/patient-'.$type.'-appointments')}}" class="btn btn-info m-r-20">Patient Appt List (Token)</a> -->
                <div class="card">
                    <div class="card-body ">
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
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Token No	 </th>
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>OPID </th>
                                        <!-- <th nowrap>Patient </th>
                                        <th nowrap>Company </th>
                                        <th nowrap>Department	 </th> -->
                                        <th nowrap>Room No	 </th>
                                        <th nowrap>Appt. Order No	 </th>
                                        <th nowrap>Room No.	 </th>
                                        <th nowrap>Status	 </th>
                                        <th nowrap>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        foreach(@$page_data['results'] as $result) {
                                            $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($result->ht_ipid_opid,'opd');
                                    ?>
                                    <form method="post" action="{{url('hospital/transaction/assign-'.$type.'-token-apptno')}}">
                                        @csrf
                                    <tr>
                                      <td nowrap>{{++$k}}</td>
                                      <td nowrap>{{$result->token_no}}</td>
                                      <td nowrap>{{$result->ht_uhid}}</td>
                                      <td nowrap>{{$result->ht_ipid_opid}}</td>
                                      <!-- <td nowrap>{{$opdConslt['patient_name']}}</td>
                                      <td nowrap>{{$opdConslt['company_name']}}</td>
                                      <td nowrap>{{$opdConslt['department_name']}}</td> -->
                                      <td nowrap>{{get_hospital_room_master_by_id($result->room_id)->room_number}}</td>
                                      <?php if(true){//if($result->status==0){?>
                                      <td nowrap>
                                        <select class="select_class" name="assign_no">
                                            <option value="">~~ Appt. Order No ~~</option>
                                            <?php for($i=1; $i<100; $i++){?>
                                            <option value="{{$i}}" <?php if($result->assign_no==$i){echo "selected";}?> >Appt. No {{$i}}</option>
                                            <?php }?>
                                        </select>
                                      </td>
                                      <td nowrap>
                                        <select class="select_class" name="room_no">
                                            <option value="">~~ Select Room ~~</option>
                                            <?php 
                                                if($type=='DiagnosticService'){
                                                $rooms = DB::table('hospital_room_masters')->where(['room_for'=>'diagnostic','service_head_id'=>$result->service_head_id,'status'=>1])->get();
                                                foreach($rooms as $room){
                                            ?>
                                                <option value="{{$room->id}}" <?php if($result->room_id==$room->id){echo "selected";}?>>{{$room->room_number}}</option>
                                            <?php } }else{?>
                                            <?php for($j=1; $j<11; $j++){?>
                                            <option value="{{$j}}" <?php if($result->room_id==$j){echo "selected";}?>>Room {{$j}}</option>
                                            <?php }?>
                                            <?php }?>
                                        </select>
                                      </td>
                                      <?php }else{?>
                                      <td nowrap>Appt. No. {{$result->assign_no}}</td>
                                      <td nowrap>Room No. {{$result->room_id}}</td>
                                      <?php }?>
                                      <td nowrap>{{($result->ht_status==1) ? "Waiting" : "Proccess"}}</td>
                                      <td nowrap>
                                        <input type="hidden" name="uuid" value="{{$result->ht_uuid}}">
                                        <button type="submit" name="submit" value="assign" class="btn btn-info btn-circle">Assign</button>
                                        <?php if($result->ht_status==2){?>
                                        <button type="submit" name="submit" value="complete" class="btn btn-info btn-circle">Complete</button>
                                        <?php }?>
                                      </td>
                                    </tr>
                                    </form>
                                    <?php  } ?>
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
