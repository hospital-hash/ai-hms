@extends('layouts/app')

@section('body_container')
<?php $cancellation_no = str_replace('/','_',$row->cancellation_no); ?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')  
        <form method="post" action="{{url('admin/transaction/cancellation/ipd-payment-cancellation')}}" enctype='multipart/form-data'>
        @csrf      
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="ipid" value="{{$post_data['ipid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="receipt_number" value="{{$post_data['receipt_number']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit_button" value="find_receipt"> Submit</button>
                                    <a href="{{url('admin/transaction/cancellation/ipd-payment-cancellation')}}" class="btn btn-info m-r-20"> Reset</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- close form here -->
        <!-- open charge here -->
            <?php if($row){?>
            <div class="row ">
                <div class="col-md-12">
                    <div class="card" >
                        <div class="card-body ">
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th> Sr. No	 </th>
                                            <th> Receipt No </th>
                                            <th> UHID </th>
                                            <th> IPID </th>
                                            <th> Patient Name </th>
                                            <th> Amount </th>
                                            <th> Created At </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>{{$row->receipt_no}}</td>
                                            <td>{{$row->uhid}}</td>
                                            <td>{{$row->ipid}}</td>
                                            <td>{{get_patlent_selected_rows_by_patient_code($row->uhid)->title.' '.get_patlent_selected_rows_by_patient_code($row->uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($row->uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($row->uhid)->last_name}}</td>
                                            <td>{{$row->credit_amount}}</td>
                                            <td>{{$row->created_at}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Payment By: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">{{$row->user_name}}</span>
                                </div>
                                <div class="col-lg-3 col-md-3">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" id="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8">
                                    
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit_button" value="cancel_payment"> Submit</button>&nbsp;&nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>
        </form>

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()