@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <div class="row">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body" id="bar-parent10">
                        <form method="post" action="{{url('ot/master/cancel-ot-booking')}}">
                        @csrf
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="SearchPatient" value="true">Submit</button>
                                </div>
                            </div>
                        </form>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" value="{{$post_data['ipid']}}" autocomplete="off" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['uhid']}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Admission Date  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['admissionDate']}}">
                            </div>
                            
                        </div>
                        <div class="form-group row">                         
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['patientName']}}">
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['gender']}}{{$patientData['age']}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Guardian Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$patientData['gurdianName']}}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ot service charge -->
            <div class="card">
                <div class="card-body ">
                    <div class="table-scrollable" id="sale_print_receipt">
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No    </th>
                                    <th nowrap>Schedule No.   </th>
                                    <th nowrap>UHID  </th>
                                    <th nowrap>ID </th>
                                    <th nowrap>Booking Date </th>
                                    <th nowrap>Booking Type    </th>
                                    <th nowrap>Service Head </th>
                                    <th nowrap>Service Master </th>
                                    <th nowrap>Total Charge </th>
                                    <th nowrap>Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if(count(@$results['ot_charge_post'])>0)
                                    {
                                        foreach(@$results['ot_charge_post'] as $row)
                                        {
                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>{{$row->schedule_no}}</td>
                                    <td nowrap>{{$row->uhid}}</td>
                                    <td nowrap>
                                    <span><strong>{{$row->ipid_opid}}</strong></span>
                                    </td>
                                    <td nowrap>{{$row->created_at}}</td>
                                    <td nowrap>{{strtoupper($row->patient_type)}}</td>
                                    <td nowrap>{{$row->service_head_name}}</td>
                                    <td nowrap>{{$row->service_master_name}}</td>
                                    <td nowrap>{{$row->soc_service_charge}}</td>
                                    <td nowrap>
                                        <form method="post" action="{{url('ot/master/cancel-ot-booking')}}">
                                            @csrf
                                            <input type="hidden" name="row_id" value="{{$row->id}}">
                                            <input type="hidden" name="row_time_stamp" value="{{$row->time_stamp}}">
                                            <button type="submit" class="btn btn-info m-r-20" name="cancel_ot_booking" value="cancel">Cancel</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php } ?>
                                <?php }else{?>
                                <tr>
                                    <td colspan="10" align="center">No Data Found!</td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                <!-- session services close -->
        </div>
        <!-- close ipd bill details form -->
    </div>
</div>

@endsection()
