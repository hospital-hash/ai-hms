@extends('layouts/app')

@section('body_container')
<?php $cancellation_no = str_replace('/','_',$row->cancellation_no); ?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url('admin/transaction/cancellation/store-hospital-bill-cancellation')}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">Cancellation Number  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="cancellation_no"  id="cancellation_no" onchange="location = this.value;">
                                        <option value="">~~ Select One ~~</option>
                                        <?php foreach($results as $result){?>
                                        <option value="{{url('admin/transaction/cancellation/'.$result->id.'/hospital-bill-cancellation-details/'.str_replace('/','_',$result->cancellation_no))}}" <?php if(@$row->id==$result->id){echo 'selected';}?> >{{$result->cancellation_no}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <?php //print_r($row);?>
                                    <input type="text" class="form-control" readonly value="{{ucfirst(@$row->request_by_name)}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">D.O.A </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control"  value="{{@$response['created_at']}}" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['uhid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['opid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['guardian_name']}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['patient_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['age_sex']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['ward_bed']}}">
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['department_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$response['doctor_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{@$response['company_name']}}">
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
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
                                        <th> Bill Type </th>
                                        <th> Bill Number	 </th>
                                        <th> ID </th>
                                        <th> UHID </th>
                                        <th> Total Charge </th>
                                        <th> Discount Amt </th>
                                        <th> Refund Amt </th>
                                        <th> Created At </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{strtoupper(str_replace('_',' ',$page_data['bill_details']['bill_type']))}}</td>
                                        <td>{{$page_data['bill_details']['bill_no']}}</td>
                                        <td>{{$page_data['bill_details']['opid']}}</td>
                                        <td>{{$page_data['bill_details']['uhid']}}</td>
                                        <td>{{number_format($page_data['bill_details']['total_charge'],2)}}</td>
                                        <td>{{number_format($page_data['bill_details']['discount_amount'],2)}}</td>
                                        <td>{{number_format($page_data['bill_details']['bill_refund_amount'],2)}}</td>
                                        <td>{{$page_data['bill_details']['created_at']}}</td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- <form method="post" action="{{url('admin/transaction/cancellation/store-hospital-bill-cancellation')}}" enctype='multipart/form-data'>  -->
                    <form method="post" action="{{url('admin/transaction/cancellation/'.$row->id.'/hospital-bill-cancellation-details/'.$cancellation_no)}}" enctype='multipart/form-data'> 
                        @csrf
                        <input type="hidden" name="id" value="{{$row->id}}">
                        <input type="hidden" name="cancellation_no" value="{{$row->cancellation_no}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Status: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">Pending</span>
                                </div>
                                <div class="col-lg-3 col-md-3">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Refund Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="refund_amt" value="{{number_format(($page_data['bill_details']['total_charge'] - $page_data['bill_details']['discount_amount']),2)}}" name="refund_amt" required class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Request By: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">{{$row->request_by_name}}</span>
                                </div>
                                <div class="col-lg-3 col-md-3">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks </label>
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
                                    <?php $duplicate=''; if($page_data['bill_details']['bill_type']=='opd_consultation'){?>
                                        <a href="{{url('opd/opd-consultation-detail/'.@$query->id.'/'.$duplicate)}}" class="btn btn-info m-r-20" target="blank">View Bill</a>
                                    <?php } if($page_data['bill_details']['bill_type']=='opd_service'){?>
                                        <a href="{{url('opd/opd_service_print/'.@$query->id.'/'.$duplicate)}}" target="blank" class="btn btn-info m-r-20">View Bill</a>
                                    <?php } if($page_data['bill_details']['bill_type']=='opd_package'){?>
                                        <a href="{{url('opd/opd_packages/'.str_replace('/','_',$query->receipt_no).'/invoice/'.@$query->time_stamp)}}" target="blank" class="btn btn-info m-r-20">View Bill</a>
                                    <?php }?>
                                    <button type="submit" class="btn btn-info m-r-20" name="submit_button" value="repsonse_submit"> Submit</button>&nbsp;&nbsp;
                                    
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