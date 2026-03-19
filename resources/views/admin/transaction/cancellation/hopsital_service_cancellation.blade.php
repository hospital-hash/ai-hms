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
                <form method="post" action="{{url('admin/transaction/cancellation/'.$type.'-service-cancellation')}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">{{strtoupper($type)}}
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control"  value="{{$page_data['post_data']['opid_ipid']}}" id="get_opid_ipid_details_with_services" name="opid_ipid" required>
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit_button" value="repsonse_submit"> Search</button>&nbsp;&nbsp;
                                </label>
                            </div>
                            
                            <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">DOA </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['doa']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['uhid']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['id']}}">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['patient_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Gender </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['age']}}/ {{@$page_data['patient']['gender']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['ward_name']}}/ {{@$page_data['patient']['bed_name']}}">
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['department_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$page_data['patient']['doctor_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{@$page_data['patient']['company_name']}}">
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <?php if($page_data['carts']){?>
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No.	 </th>
                                        
                                        <th> Billing Head </th>
                                        <th> Service Head	 </th>
                                        <th> Service Master	 </th>
                                        <th> Created At </th>
                                        <th> Action	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($page_data['carts'] as $cart)
                                    <tr id="row_id_{{$cart->id}}">
                                        <td>{{++$i}}</td>
                                        <td>{{get_billing_head($cart->billing_head_id)->name}}</td>
                                        <td>{{get_service_head($cart->service_head_id)->name}}</td>
                                        <td>{{$cart->service_master_id}}</td>
                                        <td>{{$cart->created_at}}</td>
                                        <td>
                                            <a href="javascript:void(0)" 
                                            class="btn btn-info m-r-20 hospital_service_cancellation" 
                                            name="submit_button" 
                                            value="repsonse_submit" 
                                            data-type="{{$type}}"
                                            data-cart_id="{{$cart->id}}"
                                            data-cart_order_id="{{$cart->order_id}}"
                                            data-url="{{url('admin/transaction/cancellation/cancel-'.$type.'-service')}}"
                                            title="Lab Service Cancellation"> LD Cancel</a>&nbsp;&nbsp;
                                        </td>
                                        
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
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