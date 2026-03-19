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
                        <form method="post" action="{{url('ipd/transaction/ipd-patient-cancelled-payments')}}">
                        @csrf
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID Number  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="SearchPatient" value="true">Submit</button>
                                </div>
                            </div>
                        </form>
                        <form method="post" action="{{url('ipd/transaction/ipd-patient-cancelled-payments')}}">
                        @csrf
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
                            <br>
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
                                            <th nowrap>Patient </th>
                                            <th nowrap> Receipt No </th>
                                            <th nowrap> Amount </th>
                                            <th nowrap> Request By	 </th>
                                            <th nowrap> Approved By </th>
                                            <th nowrap> Cancellation Status </th>
                                            <th nowrap> Ipd Payment Status	</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                                foreach($page_data['results'] as $result)
                                                {  
                                                    $ipdTrxn = DB::table('ipd_transactions')->where(['ipid'=>$result->opid_ipid,'receipt_no'=>$result->receipt_no,'credit_amount'=>$result->amount,'reason'=>'Add Balance'])->first();
                                        ?>
                                        <tr>
                                            <td nowrap>{{++$i}}
                                                <input type="checkbox" name="cancellationId[]" value="{{$result->id}}">
                                            </td>
                                            <td nowrap>{{$result->uhid}}</td>
                                            <td nowrap>{{$result->opid_ipid}}</td>
                                            <td nowrap>{{get_patient_by_patient_code($result->uhid)->first_name.' '.get_patient_by_patient_code($result->uhid)->middle_name.' '.get_patient_by_patient_code($result->uhid)->last_name}}</td>
                                            <td nowrap>{{$result->receipt_no}}</td>
                                            <td nowrap>{{$result->amount}}</td>
                                            <td nowrap>{{$result->request_by_name}}</td>
                                            <td nowrap>{{$result->approve_by_name}}</td>
                                            <td nowrap>
                                                {{($result->status==0) ? 'Requested' : ''}}
                                                {{($result->status==1) ? 'Approve' : ''}}
                                                {{($result->status==2) ? 'Rejected' : ''}}
                                            </td>
                                            <td nowrap>
                                                {{($ipdTrxn->status==0) ? 'Receipt Cancelled' : ''}}
                                                {{($result->status==1) ? 'Paid' : ''}}
                                                {{($result->status==2) ? 'Deleted' : ''}}
                                            </td>
                                            
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="hidden" class="form-control" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                                    <button type="submit" class="btn btn-info m-r-20" name="storeData" value="true">Submit</button>
                                </div>
                            </div>
                            <input type="hidden" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off"  value="{{$post_data['ipid']}}">
                        </form>
                    </div>
                </div>
            </div>
            
        </div>
        <!-- close ipd bill details form -->
    </div>
</div>
<script src="/path/to/cdn/jquery.min.js"></script>
<script src="/path/to/dist/js/jquery-searchbox.js"></script>


@endsection()
