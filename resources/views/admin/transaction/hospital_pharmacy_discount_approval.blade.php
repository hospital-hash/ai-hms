@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        
        <!-- open form here -->
        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url('admin/transaction/approval/'.$id.'/hospital-pharmacy-discount-detail/'.$timestamp)}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">ID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="ipid"  id="ipid" onchange="location = this.value;">
                                        <option></option>
                                        <?php foreach($results as $result){?>
                                        <option value="{{url('admin/transaction/approval/'.$result->id.'/hospital-pharmacy-discount-detail/'.$result->timestamp)}}" <?php if(@$result->ipid==$result_row->ipid){echo 'selected';}?> >{{$result->ipid}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$result_row->created_by_name)}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid"  id="uhid" readonly value="{{@$result_row->uhid}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">D.O.A </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="doa"  id="doa" value="{{get_ipd_consultations_by_id($result_row->ipid)->created_at}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="patient_name" readonly value="{{@get_ipd_consultations_by_id($result_row->ipid)->first_name.' '.@get_ipd_consultations_by_id($result_row->ipid)->middle_name.' '.@get_ipd_consultations_by_id($result_row->ipid)->last_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{@get_ipd_consultations_by_id($result_row->ipid)->age.'/ '.@get_gender_by_id(get_ipd_consultations_by_id($result_row->ipid)->gender)->name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward/ Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{@get_sub_ward_by_id(get_ipd_consultations_by_id($result_row->ipid)->sub_ward_id)->name.'/ '.@get_ipd_consultations_by_id($result_row->ipid)->bed_name}}" readonly>
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" value="{{@get_ipd_consultations_by_id($result_row->ipid)->department_name}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="<?php if(@$result_row->doctor_code=='SELF'){ echo 'Self';}else{ echo 
                                        @get_member_by_code(get_ipd_consultations_by_id($result_row->ipid)->doctor_id)->first_name.' '.@get_member_by_code(get_ipd_consultations_by_id($result_row->ipid)->doctor_id)->middle_name.' '.@get_member_by_code(get_ipd_consultations_by_id($result_row->ipid)->doctor_id)->last_name;
                                        
                                        }?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" value="{{@get_ipd_consultations_by_id($result_row->ipid)->company_name}}">
                                </div>
                            </div>
                            <?php if(@$id){?>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="remarks" required >
                                </div>
                                <div class="col-lg-4 col-md-4">
                               
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" name="action" value="approved" class="btn btn-info m-r-20">Approve</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-info m-r-20">Reject</button>
                                </div>
                            </div>
                            <?php }?>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <?php if(@$id){?>
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Service Head </th>
                                        <th> Total Charge </th>
                                        <th> Discount (%) </th>
                                        <th> Discount (₹) </th>
                                        <th> After Discount Charge </th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                    <tr class="odd gradeX">
                                        <td>Pharmacy</td>
                                        <td>{{number_format($result_row->total_amount,2)}}</td>
                                        <td>{{$result_row->discount_percent}}%</td>
                                        <td>{{number_format($result_row->discount_amount,2)}}</td>
                                        <td>{{number_format($result_row->after_discount_total_amt,2)}}</td>
                                    </tr>
                                </tbody>
                            </table>
                            
                        </div>
                    </div>
                    <?php }?>
                    
                </div>
                
                <!-- session services close -->
            </div>
        </div>
        

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()