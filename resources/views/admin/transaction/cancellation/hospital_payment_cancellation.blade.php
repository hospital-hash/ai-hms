@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">ID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                        <option value="">~~ Select One ~~</option>
                                        <?php foreach($results as $result){?>
                                        <option value="{{url('admin/transaction/cancellation/'.$result->uid.'/hospital-payment-cancellation-details/'.$result->time_stamps)}}" <?php if(@$uid==$result->uid){echo 'selected';}?> >{{$result->receipt_no}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$result_row->request_by_name)}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid"  id="uhid" placeholder="UHID" readonly value="{{@$result_row->hpc_uhid}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Created At</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="doa"  id="doa" placeholder="D.O.A " value="{{@$result_row->hpc_created_at}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="Guardian Name" value="{{get_patient_by_patient_code(@$result_row->hpc_uhid)->guardian_name}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="patient_name" readonly placeholder="Patient Name" value="{{
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->title.' '.
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->first_name.' '.
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->middle_name.' '.
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->last_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Age/Sex" value="{{
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->days.' '.
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->no_of_month_or_year.' '.
                                        get_patient_by_patient_code(@$result_row->hpc_uhid)->month_year.' / '.
                                        get_gender_by_id(get_patient_by_patient_code(@$result_row->hpc_uhid)->gender_id)->name
                                    }}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Ward/Bed" readonly value="">
                                </div>
                                
                            </div>         
                        </div>
                    </div>
    
               </form>
            </div>  
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <?php if($uid){?>
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No	 </th>
                                        <th> Cancellation Amount ₹ </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{round($result_row->amount)}}.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><br>
                    <form method="post" action="{{url('admin/transaction/cancellation/'.$uid.'/hospital-payment-cancellation-details/'.$timestamp)}}" enctype='multipart/form-data'> 
                        @csrf
                        <input type="hidden" name="uid" value="{{$uid}}">
                        <input type="hidden" name="timestamp" value="{{$timestamp}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label"> </label>
                                <label class="col-lg-1 col-md-1 control-label">Status: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">Pending</span>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="refund_amt" value="{{round($result_row->amount)}}.00" name="refund_amt" required class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label"> </label>
                                <label class="col-lg-1 col-md-1 control-label">Request By: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">{{$result_row->request_by_name}}</span>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" id="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-9 col-md-9">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Status </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="radio" name="approve_status" checked value="approved" > Approved &nbsp;&nbsp;
                                    <input type="radio" name="approve_status" required value="reject" > Reject &nbsp;&nbsp;
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8">
                                    

                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <?php 
                                        
                                        $link_url = url("ipd/transaction/ipd-payment-receipt/".$result_row->hpc_receipt_no);
                                    ?>
                                    <button type="submit" class="btn btn-info m-r-20"> Submit</button>&nbsp;&nbsp;
                                    <a onclick="window.open('<?php echo $link_url; ?>', 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');" class="btn btn-info m-r-20">View Bill </a>&nbsp;&nbsp;
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <?php }?>

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()