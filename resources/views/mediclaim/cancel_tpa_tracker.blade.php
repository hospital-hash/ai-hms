@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <?php //print_r($page_data);?>
        <div class="row">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <form method="post" action="{{url('mediclaim/transaction/cancel-tpa-tracker')}}">
                        @csrf
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" id="ipid"  autocomplete="off" required value="{{$page_data['ipd']->ip_id}}">
                                </div>
                                <!-- <label class="col-lg-2 col-md-2 control-label">Tracker Number  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="tracker_no" id="tracker_no"  autocomplete="off" required value="{{$page_data['tracker']->tracker_no}}">
                                </div> -->
                                <div class="col-lg-2 col-md-2">
                                    <button name="submit_btn" value="findTracker" class="btn btn-info m-r-20">Find</button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->member_code}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->patient_full_name}}" readonly>
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label">Ward/Bed</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->sub_ward_id}}/{{$page_data['ipd']->bed_name}}" readonly>
                                </div> 
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->department_name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->doctor_id}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['ipd']->company_name}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Tracker No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['tracker']->tracker_no}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Estimate Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['tracker']->tracker_no}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Approved Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{$page_data['tracker']->approved_amount}}" readonly>
                                </div>
                            </div>
                            @if($page_data['tracker'])
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="remarks">Remarks </label>
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control remarks" name="remarks" id="remarks" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button name="submit_btn" value="cancelledTracker" class="btn btn-info m-r-20">Cancelled</button>
                                </div>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
                <!-- cancelled tpa trakcer reports -->
                @if($page_data['tracker']==false)
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('mediclaim/reports/tracker-cancelled-report')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.ipd.ipdPatient')
                                    </div>
                                    <div class="form-group row">
                                        <!-- @include('search_filters.payment_mode') -->
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="source" value="transaction">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Tracker No </th>
                                        <th nowrap> IPID</th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> Company </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Created At </th>
                                        <th nowrap> Cancelled Date </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->tracker_no}}</td>
                                        <td nowrap>{{$result->ipid}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$result->cancelled_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->cancellation_date}}</td>
                                    </tr>
                                    <?php }?>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="12" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()   