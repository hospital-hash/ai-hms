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
                <form method="post" action="" enctype='multipart/form-data'>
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
                                        <option value="{{url('admin/transaction/manage-ipd/'.$result->id.'/manual-service-approval/'.$result->ipd_consult_id)}}" <?php if(@$row->id==$result->id){echo 'selected';}?> >{{$result->ipd_consult_id}}-{{$result->id}} ({{ $result->ipdConsultation->ip_id }})</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$row->createdBy->name)}}">
                                </div>
                            </div>
                          
                             <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid"  id="uhid"  readonly value="{{@$row->ipdConsultation->member_code}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid"  id="uhid"  readonly value="{{@$row->ipdConsultation->ip_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Created At</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="doa"  id="doa"  value="{{@$row->created_at}}" readonly>
                                </div>
                               
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="patient_name" readonly value="{{
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->title.' '.
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->first_name.' '.
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->middle_name.' '.
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->last_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control"  value="{{
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->days.' '.
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->no_of_month_or_year.' '.
                                        get_patient_by_patient_code(@$row->ipdConsultation->member_code)->month_year.' / '.
                                        get_gender_by_id(get_patient_by_patient_code(@$row->ipdConsultation->member_code)->gender_id)->name
                                    }}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="">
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
                                        <th> Billing Head  </th>
                                        <th> Select Service Head  </th>
                                        <th> Select Service  </th>
                                        <th> Select Doctor  </th>
                                        <th> Charge  </th>
                                        <th> Quantity  </th>
                                        <th> Net Amt  </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($row->carts as $cart)
                                    @php
                                        @$totalAmt += $cart->service_charge*$cart->quantity;
                                    @endphp
                                    <tr>
                                        <td>1</td>
                                        <td>{{$cart->billingHead->name}}</td>
                                        <td>{{$cart->serviceHead->name}}</td>
                                        <td>{{$cart->service_name}}</td>
                                        <td>{{$cart->doctor->first_name}}</td>
                                        <td>{{$cart->service_charge}}</td>
                                        <td>{{$cart->quantity}}</td>
                                        <td>{{$cart->service_charge*$cart->quantity}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div><br>
                    <form method="post" action="{{url('admin/transaction/manage-ipd/store-manual-service-approval')}}" enctype='multipart/form-data'> 
                        @csrf
                        <input type="hidden" name="id" value="{{$row->id}}">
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
                                    <input type="text"  value="{{round($totalAmt)}}.00" class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-5 col-md-5">
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" id="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8">
                                    

                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="accept"> Accept</button>&nbsp;&nbsp;
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="reject"> Reject</button>&nbsp;&nbsp;
                                  
                                    
                                    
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