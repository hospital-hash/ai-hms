@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            
                            <label class=" col-lg-2 col-md-2 control-label">Date  
                            </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly required="required" value="<?php echo date('d-M-Y h:i:s');?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly value="{{$results->created_at}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->member_code}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->ip_id}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            
                            <label class=" col-lg-2 col-md-2 control-label">Patient Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->patient_full_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Guardian Name  </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->patient->guardian_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{($results->gender==1)?'Male' : 'Femail'}} / {{$results->age}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Department </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->department_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Company </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->company_name}}">
                            </div>
                            <label class=" col-lg-2 col-md-2 control-label">Doctor </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="Dr. {{$results->admittedDoctor->first_name}}">
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class=" col-lg-2 col-md-2 control-label">Ward </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->subWard->name}}">
                            </div>
                        
                            <label class=" col-lg-2 col-md-2 control-label">Bed Number </label>
                            <div class=" col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{$results->bed_name}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6">
                                <a href="{{url('ipd/ipd-services')}}" type="submit" class="btn btn-info m-r-20">Patient</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open ipd service -->
        <div class="row">
            <div class="col-md-12">
                <form method="post" action="" id="store_ipd_manual_service" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Billing Head</label>
                                    <select class="form-control searchWithDropDown" id="billing_head_id" name="billing_head_id">
                                        <option value="">~~ Select Billing Head ~~</option>
                                        @foreach($page_data['billing_heads'] as $billing_head)
                                        <option value="{{$billing_head->id}}"  >{{$billing_head->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Service Head </label>
                                    <select class="form-control searchWithDropDown" id="service_head_id" name="service_head_id">
                                        <option value="">~~ Select Service Head ~~</option>
                                        @foreach($page_data['service_heads'] as $service_head)
                                        <option value="{{$service_head->id}}"  >{{$service_head->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Service</label>
                                    <input type="text" name="service_name" id="service_name" class="form-control" required autocomplete="off">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Doctor <span class="required_asterisk">*</span></label>
                                    <select class="form-control searchWithDropDown" id="doctor_code" name="doctor_code">
                                        <option value="">~~ Select Doctor ~~</option>
                                        @foreach($page_data['doctors'] as $doctor)
                                        <option value="{{$doctor->member_code}}"  >{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label> Charge</label>
                                    <input type="text" class="form-control allow_only_mobile_number" value="" id="charge" name="charge">
                            
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label>Quantity</label>
                                    <input type="text" class="form-control allow_only_mobile_number" value="1" id="quantity" name="quantity">
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label>Net Amt</label>
                                    <input type="number" class="form-control" value="" readonly id="net_charge" name="net_charge" required>
                                
                                </div>
                                <div class="col-lg-1 col-md-2 col-sm-1 col-xs-1">
                                    <label>&nbsp;</label><br>
                                    <button type="submit" class="btn btn-info m-r-20">Add</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                    </div>
                </form>
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable show_manual_services">
                            
                        </div>
                    </div>
                </div>
                
                <div class="table-scrollable">
                    <form method="POST" action="javascript:void(0)" id="save_services_form" 
                    data-url="{{ route('ipd_manual_services.store') }}"
                    data-token="{{ csrf_token() }}"
                    class="d-flex justify-content-end mt-3">
                        @csrf
                        <input type="hidden" name="ipid" id="hidden_ipid" value="{{$results->ip_id}}">
                        <input type="hidden" name="services" id="hidden_services">
                        <!-- <button type="submit" class="btn btn-info m-r-20" id="store_ipd_manual_service">Save All Services</button> -->
                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="clear_all_services">Clear</a>&nbsp;
                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="submit_all">Submit</a>
                    </form>
                </div>
                <br>
            </div>
        </div>
    </div>
</div>
@endsection()