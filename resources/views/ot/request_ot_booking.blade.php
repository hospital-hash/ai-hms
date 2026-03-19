@extends('layouts/app')

@section('body_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>

        {{-- ======================================================= --}}
        {{-- FLASH MESSAGES: success / warning / error               --}}
        {{-- ======================================================= --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert"
                 style="border-left:5px solid #28a745; background:#d4edda; color:#155724; padding:14px 18px; margin-bottom:15px; border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <strong><i class="fa fa-check-circle"></i> Success!</strong>
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible" role="alert"
                 style="border-left:5px solid #f0ad4e; background:#fff3cd; color:#856404; padding:14px 18px; margin-bottom:15px; border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <strong><i class="fa fa-exclamation-triangle"></i> Warning!</strong>
                {{ session('warning') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert"
                 style="border-left:5px solid #dc3545; background:#f8d7da; color:#721c24; padding:14px 18px; margin-bottom:15px; border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <strong><i class="fa fa-times-circle"></i> Error!</strong>
                {{ session('error') }}
            </div>
        @endif
        {{-- ======================================================= --}}

        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif

        @if(count($results['ipdPackages'])>0)
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-10 col-md-10 control-label">
                            </label>
                            <div class="col-lg-2 col-md-2">
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-scrollable" id="sale_print_receipt">
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No    </th>
                                    <th nowrap> UHID  </th>
                                    <th nowrap> IPID  </th>
                                    <th nowrap> Applicable Date	  </th>
                                    <th nowrap> End Date </th>
                                    <th nowrap> Department Name	</th>
                                    <th nowrap> Bill Head   </th>
                                    <th nowrap> Package  </th>
                                    <th nowrap> User  </th>
                                    <th nowrap> Created At  </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    foreach(@$results['ipdPackages'] as $ipdPackage)
                                    {        
                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>{{$ipdPackage->uhid}}</td>
                                    <td nowrap><a href="{{url('ot/transaction/request-ot-booking/'.$ipdPackage->id)}}">{{$ipdPackage->ipid}}</a></td>
                                    <td nowrap>{{$ipdPackage->applicable_date}}</td>
                                    <td nowrap>{{$ipdPackage->end_date}}</td>
                                    <td nowrap>{{$ipdPackage->department_name}}</td>
                                    <td nowrap>{{$ipdPackage->billing_head_master_name}}</td>
                                    <td nowrap>{{$ipdPackage->mediclaim_surgical_package_name}}</td>
                                    <td nowrap>{{$ipdPackage->created_by_name}}</td>
                                    <td nowrap>{{$ipdPackage->created_at}}</td>
                                </tr>
                                <?php } ?>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form method="post" action="<?php $packageId = $results['ipdPackage']->id; if(@$id){?> {{url('ot/transaction/'.$id.'/update-request-ot-booking/'.$timestamps)}} <?php }else{ ?> {{url('ot/transaction/store-ot-request-booking/'.$packageId)}} <?php }?>" enctype='multipart/form-data' id="{{$results['ipdPackage']->id}}">
            @csrf
            <div class="row" >
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <?php if(!$results['ipdPackage']){
                                      $code = "OT";
                                ?>
                                <label class="col-lg-2 col-md-2 control-label">Patient Type  
                                </label>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <select class="select_class" id="patient_type" name="patient_type" required>
                                        <option value="">~~ Select One ~~</option>
                                        <option value="ipd" @if($results['rows']->patient_type=='ipd') selected @endif>IPD Patient</option>
                                        <option value="opd" @if($results['rows']->patient_type=='opd') selected @endif>OPD Patient</option>
                                        <option value="general" @if($results['rows']->patient_type=='general') selected @endif>General Patient</option>
                                    </select>
                                </div>
                                <?php }else{ $code = "PACKAGE";}?>
                                <label class="col-lg-2 col-md-2 control-label">Schedule Date/Time  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="date" value="<?php if(@$results['rows']->schedule_date){echo @$results['rows']->schedule_date;}else{echo date('d-m-Y',time());}?>">
                                </div>

                                <label class="col-lg-2 col-md-2 control-label">Schedule Number  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control schedule_number" name="schedule_number"  id="schedule_number" readonly required="required" value="<?php if(@$results['rows']->schedule_no){echo @$results['rows']->schedule_no;}else{echo get_today_order_id($code,'ot_request_ot_bookings');}?>" autocomplete="off">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="{{($results['rows']->uhid) ? $results['rows']->uhid : $results['ipdPackage']['ipdConsultationByIpid']->member_code}}" autocomplete="off">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid_opid" name="ipid_opid" id="ipid_opid" value="{{($results['rows']->ipid_opid) ? $results['rows']->ipid_opid : $results['ipdPackage']['ipdConsultationByIpid']->ip_id}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">DOA</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doa" value="{{($results['rows']->doa) ? $results['rows']->doa : $results['ipdPackage']['ipdConsultationByIpid']->created_at}}" id="doa" readonly>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" readonly value="{{($results['rows']->patient_name) ? $results['rows']->patient_name : $results['ipdPackage']['ipdConsultationByIpid']->patient_full_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age"  id="age" readonly value="{{($results['rows']->age_gender) ? $results['rows']->age_gender : $results['ipdPackage']['ipdConsultationByIpid']->age}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" name="company_name" id="company_name" readonly value="{{($results['rows']->company_name) ? $results['rows']->company_name : $results['ipdPackage']['ipdConsultationByIpid']->company_name}}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_name" id="doctor_name" name="doctor_name" readonly value="{{($results['rows']->doctor_name) ? $results['rows']->doctor_name : $results['ipdPackage']['ipdConsultationByIpid']->company_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Department/Unit </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_unit" id="department_unit" name="department_unit" readonly value="{{($results['rows']->department_name) ? $results['rows']->department_name : $results['ipdPackage']['ipdConsultationByIpid']->department_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ward_bed" name="ward_bed" id="ward_bed" readonly value="<?php if($results['rows']->sub_ward_name){?>{{$results['rows']->sub_ward_name.' / '.$results['rows']->bed_name}} 
                                    <?php }else{?>{{$results['ipdPackage']['ipdConsultationByIpid']['subWard']->name}} / {{$results['ipdPackage']['ipdConsultationByIpid']->bed_name}}<?php }?> ">
                                </div>
                            </div> 

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Address  </label>
                                <div class="col-lg-10 col-md-2">
                                    <textarea class="form-control address" name="address"  id="address" readonly>{{($results['rows']->address) ? $results['rows']->address : $results['ipdPackage']['ipdConsultationByIpid']->local_address}}</textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Balance  </label>
                                <div class="col-lg-10 col-md-2">
                                    <textarea class="form-control balance_amount" name="balance_amount"  id="balance_amount" readonly>{{$results['rows']->balance}}</textarea>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Date of Operation  
                </label>
                <div class="col-lg-2 col-md-2">
                    <input type="text" class="form-control mdl-textfield__input" name="date_of_operation"  id="date" value="<?php if(@$results['rows']->date_of_operation){echo @$results['rows']->date_of_operation;}else{echo date('d-m-Y',time());}?>">
                </div>
                
                <label class="col-lg-2 col-md-2 control-label">OT Type <span style="color:red;">*</span> </label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <select class="select_class" id="ot_type_id" name="ot_type_id" required>
                        <option value="">~~Select One~~</option>
                        @foreach($results['ot_master'] as $ot_master)
                        <option value="{{$ot_master->id}}" @if($results['rows']->ot_type==$ot_master->id) selected @endif>{{$ot_master->name}}</option>
                        @endforeach
                    </select>
                </div>   
                <label class="col-lg-2 col-md-2 control-label">Pac Type <span style="color:red;">*</span> </label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <select class="select_class" id="pac_type" name="pac_type" required>
                        <option value="">~~Select One~~</option>
                        <option value="Under-LA" @if($results['rows']->pac_type=='Under-LA') selected @endif>Under LA</option>
                        <option value="FIT" @if($results['rows']->pac_type=='FIT') selected @endif>FIT</option>
                    </select>
                </div>              
            </div>

            <div style="width: 100%; padding:10px; border: 1px solid #ccc; display:none;" id="labour_room">
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label for="baby_weight">Weight</label>
                        <input type="text" class="form-control" name="baby_weight"  id="baby_weight"> 
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label for="birth_date">Birth Date</label>
                        <input type="text" class="form-control birth_date" name="birth_date" id="date" value="{{date('d-m-Y',time())}}"> 
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label for="birth_time">Time(24 Hrs)</label>
                        <input type="time" class="form-control birth_time" name="birth_time"  id="birth_time"> 
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                        <label for="baby_gender">Baby Gender</label>
                        <select class="select_class" name="baby_gender"  id="baby_gender">
                            <option value="">~~ Select One ~~</option>
                            @foreach($results['genders'] as $gender)
                            <option value="{{$gender->id}}">{{$gender->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label for="delivery_type">Delivery Type</label>
                        <select class="select_class" name="delivery_type"  id="delivery_type">
                            <option value="">~~ Select One ~~</option>
                            @foreach($results['deliveryType'] as $delType)
                            <option value="{{$delType->id}}">{{$delType->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label for="birth_type">Birth Type</label>
                        <select class="select_class" name="birth_type"  id="birth_type">
                            <option value="">~~ Select One ~~</option>
                            @foreach($results['birthTypes'] as $birthType)
                            <option value="{{$birthType->id}}">{{$birthType->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                        <br>
                        <input type="button" value="Add" class="btn btn-info m-r-20" id="add_labour_room" data-url="{{url('ot/transaction/store-ot-booking-ot-types')}}"> 
                    </div>
                </div>
            </div>

            <div class="demo_ot_types">
            <?php if(count(@$results['otTypes'])>0){?>
                <br>
                <table class="table table-striped table-hover full-width">
                    <thead>
                        <tr class="theade_tr_style" style="font-size: 12px;">
                            <th nowrap> Sr No    </th>
                            <th nowrap> Weight  </th>
                            <th nowrap> Birth Date  </th>
                            <th nowrap> Birth Time(24 Hrs)	  </th>
                            <th nowrap> Baby Gender	 </th>
                            <th nowrap> Delivery Type	</th>
                            <th nowrap> Birth Type   </th>
                            <th nowrap> Delete  </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $i=1; 
                            foreach(@$results['otTypes'] as $otType)
                            {        
                        ?>
                        <tr>
                            <td nowrap>{{$i++}}</td>
                            <td nowrap>{{$otType->weight}}</td>
                            <td nowrap>{{$otType->birth_date}}</td>
                            <td nowrap>{{$otType->birth_time}}</td>
                            <td nowrap>{{$otType->gender_name}}</td>
                            <td nowrap>{{$otType->delivery_type_name}}</td>
                            <td nowrap>{{$otType->birth_type_name}}</td>
                            <td nowrap><a href="javascript:void(0)" data-id="{{$otType->id}}" class="btn btn-info m-r-20 deleteDemoOtType" data-url="{{url('ot/transaction/delete-demo-ot-type')}}">Delete</a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <br/>
            <?php }?>
            </div>
           
            <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Type of Surgery  <span style="color:red;">*</span></label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                <label for="cold">Cold</label>&nbsp;&nbsp;<input type="radio" name="type_of_surgery" id="cold" @if($results['rows']->type_of_surgery=="Cold") checked @endif required value="Cold">  
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                <label for="Emergency">Emergency</label>&nbsp;&nbsp;<input type="radio" name="type_of_surgery" required value="Emergency" id="Emergency" @if($results['rows']->type_of_surgery=="Emergency") checked @endif>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Surgery <span style="color:red;">*</span></label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="Major">Major</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="Major" id="Major" @if($results['rows']->surgery=="Major") checked @endif>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="Minor">Minor</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="Minor" id="Minor" @if($results['rows']->surgery=="Minor") checked @endif>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="DayCare">Day Care</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="DayCare" id="DayCare" @if($results['rows']->surgery=="DayCare") checked @endif>
                </div>
            </div>
            
            <div class="row">
                <?php if($results['ipdPackage']){?>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Package </label>
                        <input type="text" readonly value="{{$results['ipdPackage']->mediclaim_surgical_package_name}}" class="form-control">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Package Price</label>
                        {{-- ============================================================= --}}
                        {{-- Rate indicator: highlight in red if package price is 0 or null --}}
                        {{-- ============================================================= --}}
                        @php $pkgPrice = $results['ipdPackage']->package_price ?? 0; @endphp
                        <input type="text" readonly
                               value="{{ $pkgPrice }}"
                               class="form-control"
                               style="{{ ($pkgPrice == 0 || $pkgPrice == '') ? 'border:2px solid #dc3545; background:#fff3cd; color:#856404; font-weight:bold;' : '' }}">
                        @if($pkgPrice == 0 || $pkgPrice == '')
                            <small style="color:#dc3545; font-weight:bold;">
                                <i class="fa fa-exclamation-triangle"></i>
                                Rate is ₹0 — please confirm the rate.
                            </small>
                        @endif
                        {{-- ============================================================= --}}
                    </div>
                <?php }else{?>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Surgery Type <span class="required_asterisk">*</span></label>
                    <input type="text" name="soc_service_head_by_name" id="soc_service_head_by_name" data-sources="ot" class="form-control soc_service_head_by_name" required autocomplete="off" value="{{$results['rows']->service_head_name}}">
                    <input type="hidden" name="service_head_id" id="soc_service_head_id" class="form-control soc_service_head_id" required value="{{$results['rows']->service_head_id}}">
                    <span class="soc_service_head_data"></span>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Surgery <span class="required_asterisk">*</span></label>
                    <input type="text" name="soc_service_master_by_name_or_service_head_id" id="soc_service_master_by_name_or_service_head_id" data-sources="ot" class="form-control soc_service_master_by_name_or_service_head_id" required autocomplete="off" value="{{$results['rows']->service_master_name}}">
                    <input type="hidden" name="service_master_id" id="service_master_id" class="form-control service_master_id" required value="{{$results['rows']->service_master_code}}">
                    <span class="soc_service_master_data"></span>
                </div>

                {{-- ================================================================= --}}
                {{-- SURGERY RATE CONFIRMATION FIELD                                   --}}
                {{-- Always visible. Shows fetched rate. Red highlight when rate is 0  --}}
                {{-- ================================================================= --}}
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" id="surgery_rate_wrapper">
                    <label>Surgery Rate (₹) <span style="color:red;">*</span></label>
                    <input type="text"
                           id="surgery_rate_field"
                           name="soc_service_charge"
                           class="form-control"
                           readonly
                           placeholder="Rate will appear here..."
                           value="{{ $results['rows']->soc_service_charge ?? '' }}"
                           style="{{ (isset($results['rows']->soc_service_charge) && ($results['rows']->soc_service_charge == 0 || $results['rows']->soc_service_charge == '')) ? 'border:2px solid #dc3545; background:#fff3cd; color:#856404; font-weight:bold;' : 'background:#f5f5f5;' }}">
                    <div id="surgery_rate_msg" style="margin-top:4px;">
                        @if(isset($results['rows']->soc_service_charge) && ($results['rows']->soc_service_charge == 0 || $results['rows']->soc_service_charge == ''))
                            <small style="color:#dc3545; font-weight:bold;">
                                <i class="fa fa-exclamation-triangle"></i>
                                Rate is ₹0 — please confirm before saving.
                            </small>
                        @elseif(isset($results['rows']->soc_service_charge) && $results['rows']->soc_service_charge > 0)
                            <small style="color:#28a745; font-weight:bold;">
                                <i class="fa fa-check-circle"></i>
                                Rate confirmed.
                            </small>
                        @else
                            <small style="color:#6c757d;">
                                Select Surgery Type &amp; Surgery to load rate.
                            </small>
                        @endif
                    </div>
                </div>
                {{-- ================================================================= --}}
                <?php }?>

                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Name of the Surgeon <span class="required_asterisk">*</span></label>
                    <select class="select_class searchWithDropDown" id="surgon_doctor_code" name="surgon_doctor_code" required>
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['doctor'] as $surgen_doctor)
                        <option value="{{$surgen_doctor->member_code}}" @if($results['rows']->surgon_doctor_code==$surgen_doctor->member_code) selected @endif>{{$surgen_doctor->first_name.' '.$surgen_doctor->middle_name.' '.$surgen_doctor->last_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Anesthesia</label>
                    <select class="select_class" id="anesthesia" data-url="{{url('ot/ot-anesthesia-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        <option value="General" @if($results['rows']->anesthesia=="General") selected @endif>General</option>
                        <option value="Local" @if($results['rows']->anesthesia=="Local") selected @endif>Local</option>
                        <option value="Spinal" @if($results['rows']->anesthesia=="Spinal") selected @endif>Spinal</option>
                        <option value="NORA" @if($results['rows']->anesthesia=="NORA") selected @endif>NORA</option>
                        <option value="CNB" @if($results['rows']->anesthesia=="CNB") selected @endif>CNB</option>
                        <option value="NGA+CNB" @if($results['rows']->anesthesia=="GA+CNB") selected @endif>GA+CNB</option>
                        <option value="MAC" @if($results['rows']->anesthesia=="MAC") selected @endif>MAC</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Anesthetist</label>
                    <input type="text" name="get_doctor_by_doctor_name" id="get_doctor_by_doctor_name" data-source="anesthesist" class="form-control get_doctor_by_doctor_name" autocomplete="off">
                    <div class="anesthesist_doctor_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Equipment</label>
                    <input type="text" name="get_ot_equipment_by_name" id="get_ot_equipment_by_name" class="form-control get_ot_equipment_by_name" autocomplete="off">
                    <div class="equipment_data"></div>
                </div>                             
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="anesthesia_data">
                        <?php if($anesthesia_data = Session::get('anesthesia_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th>
                                    <th> Name </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($anesthesia_data as $anesthesia_key => $anesthesia){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{$anesthesia['anesthesia']}}</td>
                                    <td>
                                        <input type="hidden" name="anesthesia[]" value="{{$anesthesia['anesthesia']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$anesthesia_key}}" class="btn btn-info m-r-20 anesthesia_remove" data-url="{{url('ot/ot-anesthesia-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="anesthesist_doctor_code_data">
                        <?php if($anesthesist_doctor_code_data = Session::get('anesthesist_doctor_code_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th>
                                    <th> Name </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($anesthesist_doctor_code_data as $anesthesist_doctor_code_key => $anesthesist_doctor_code){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->first_name}}
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->middle_name}}
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->last_name}}
                                    </td>
                                    <td>
                                        <input type="hidden" id="anesthesist_doctor_code" name="anesthesist_doctor_code[]" value="{{$anesthesist_doctor_code['anesthesist_doctor_code']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$anesthesist_doctor_code_key}}" class="btn btn-info m-r-20 anesthesia_doctor_code_remove" data-url="{{url('ot/ot-anesthesist-doctor-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="equipment_id_data">
                        <?php if($equipment_id_data = Session::get('equipment_id_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th>
                                    <th> Name </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($equipment_id_data as $equipment_id_key => $equipment_id){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{get_ot_ot_equipment_by_id($equipment_id['equipment_id'])->name}}</td>
                                    <td>
                                        <input type="hidden" id="equipment_id" name="equipment_id[]" value="{{$equipment_id['equipment_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$equipment_id_key}}" class="btn btn-info m-r-20 equipment_id_remove" data-url="{{url('ot/ot-equipment-id-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div>                             
            </div>

            <div class="row">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label for="start_time">Start Time (24 Hours)</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" value="{{$results['rows']->start_time}}">
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label for="end_time">Approximately Hours</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" value="{{$results['rows']->end_time}}">
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Second Surgeon</label>
                    <input type="text" name="get_doctor_by_doctor_name" id="get_doctor_by_doctor_name" data-source="asistant" class="form-control get_doctor_by_doctor_name" autocomplete="off">
                    <div class="asistant_doctor_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Scrub Nurse</label>
                    <input type="text" name="user_name" id="user_name" data-source="scrubNurse" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" autocomplete="off">
                    <div class="scrubNurse_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Circulatory  </label>
                    <input type="text" name="user_name" id="user_name" data-source="circulatory" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" autocomplete="off">
                    <div class="circulatory_data"></div>
                </div>  
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>O.T.Technician</label>
                    <input type="text" name="user_name" id="user_name" data-source="ottechnician" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" autocomplete="off">
                    <div class="ottechnician_data"></div>
                </div>                           
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="asistant_surgeon_doctor_data">
                        <?php if($asistant_surgeon_doctor_code_data = Session::get('asistant_surgeon_doctor_code_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th><th> Name </th><th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($asistant_surgeon_doctor_code_data as $asistant_surgeon_doctor_code_key => $asistant_surgeon_doctor_code){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->first_name}} {{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->middle_name}} {{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->last_name}}</td>
                                    <td>
                                        <input type="hidden" name="asistant_surgeon_doctor_code[]" value="{{$asistant_surgeon_doctor_code['asistant_surgeon_doctor_code']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$asistant_surgeon_doctor_code_key}}" class="btn btn-info m-r-20 asistant_surgeon_doctor_code_remove" data-url="{{url('ot/ot-asistant-surgeon-doctor-code-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="surub_nurse_user_id_data">
                        <?php if($surub_nurse_user_id_data = Session::get('surub_nurse_user_id_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th><th> Name </th><th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($surub_nurse_user_id_data as $surub_nurse_user_id_key => $surub_nurse_user_id){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{get_user_by_id($surub_nurse_user_id['surub_nurse_user_id'])->name}} </td>
                                    <td>
                                        <input type="hidden" name="surub_nurse_user_id[]" value="{{$surub_nurse_user_id['surub_nurse_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$surub_nurse_user_id_key}}" class="btn btn-info m-r-20 surub_nurse_user_id_remove" data-url="{{url('ot/ot-surub-nurse-user-id-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="circulatory_user_id_data">
                        <?php if($circulatory_user_id_data = Session::get('circulatory_user_id_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th><th> Name </th><th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($circulatory_user_id_data as $circulatory_user_id_key => $circulatory_user_id){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{get_user_by_id($circulatory_user_id['circulatory_user_id'])->name}} </td>
                                    <td>
                                        <input type="hidden" name="circulatory_user_id[]" value="{{$circulatory_user_id['circulatory_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$circulatory_user_id_key}}" class="btn btn-info m-r-20 circulatory_user_id_remove" data-url="{{url('ot/ot-circulatory-user-id-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="technical_user_id_data">
                        <?php if($technical_user_id_data = Session::get('technical_user_id_data')){ ?>
                        <br>
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th></th><th> Name </th><th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($technical_user_id_data as $technical_user_id_key => $technical_user_id){ ?>
                                <tr class="odd gradeX">
                                    <td></td>
                                    <td>{{get_user_by_id($technical_user_id['technical_user_id'])->name}} </td>
                                    <td>
                                        <input type="hidden" name="technical_user_id[]" value="{{$technical_user_id['technical_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$technical_user_id_key}}" class="btn btn-info m-r-20 technical_user_id_remove" data-url="{{url('ot/ot-technical-user-id-session-data')}}" data-send_type="remove">Remove</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php } ?>
                    </div>
                </div>                           
            </div>

            <br>
            <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Booking Type  
                </label>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <input type="radio" name="booking_type" value="Confirm" @if($results['rows']->booking_type==1) checked @endif> &nbsp;Confirm&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="radio" name="booking_type" value="Tentative" @if($results['rows']->booking_type==0) checked @endif> &nbsp;Tentative
                </div>
            </div>

            <div class="form-group row">
                <div class="col-lg-2 col-md-1 col-sm-1 col-xs-1 offset-sm-1 offset-sm-10" align="right">
                    <button type="submit" class="btn btn-info m-r-20">Save</button>
                    <a href="{{url('ot/transaction/reset-request-ot-booking')}}" class="btn btn-info m-r-20">Reset</a>
                </div>
            </div>
        </form>

        <div class="table-scrollable" id="sale_print_receipt">
        <table class="table table-striped table-hover full-width" id="excel_export_data">
            <thead>
                <tr class="theade_tr_style" style="font-size: 12px;">
                    <th nowrap> Sr No    </th>
                    <th nowrap>Schedule No.   </th>
                    <th nowrap>UHID  </th>
                    <th nowrap>ID/OPID </th>
                    <th nowrap>Booking Date </th>
                    <th nowrap>Booking Type    </th>
                    <th nowrap>Schedule Date  </th>
                    <th nowrap>Start Time </th>
                    <th nowrap>End Time  </th>
                    <th nowrap>Approximately Hours </th>
                    <th nowrap>OT No. </th>
                    <th nowrap>Patient </th>
                    <th nowrap>Canceled </th>
                    <th nowrap>Reason </th>
                    <th nowrap>Edit </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $i=1; 
                    if(count(@$results['ot_req_booking'])>0)
                    {
                        foreach(@$results['ot_req_booking'] as $result)
                        {
                ?>
                <tr>
                    <td nowrap>{{$i++}}</td>
                    <td nowrap>{{$result->schedule_no}}</td>
                    <td nowrap>{{$result->uhid}}</td>
                    <td nowrap>{{$result->ipid_opid}}</td>
                    <td nowrap>{{$result->created_at}}</td>
                    <td nowrap>{{strtoupper($result->patient_type)}}</td>
                    <td nowrap>{{$result->schedule_date}}</td>
                    <td nowrap>{{$result->start_time}}</td>
                    <td nowrap>{{$result->end_time}}</td>
                    <td nowrap>{{$result->ot_type_name}}</td>
                    <td nowrap>{{$result->schedule_no}}</td>
                    <td nowrap>{{$result->patient_name}}</td>
                    {{-- ================================================= --}}
                    {{-- Show rate-zero warning badge in the listing table  --}}
                    {{-- ================================================= --}}
                    <td nowrap>
                        @if(isset($result->soc_service_charge) && ($result->soc_service_charge == 0 || $result->soc_service_charge == ''))
                            <span class="badge" style="background:#f0ad4e; color:#fff; padding:3px 7px; border-radius:3px; font-size:11px;">
                                <i class="fa fa-exclamation-triangle"></i> Rate ₹0
                            </span>
                        @endif
                    </td>
                    {{-- ================================================= --}}
                    <td nowrap></td>
                    <td nowrap><a href="{{url('ot/transaction/'.$result->id.'/edit-request-ot-booking/'.$result->time_stamp)}}" class="btn btn-info m-r-20">Edit</a></td>
                </tr>
                <?php } ?>
                <?php }else{?>
                <tr>
                    <td colspan="25" align="center">No Data Found!</td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
    </div>
    
</div>

<script>
    // =========================================================
    // Scroll to booking form
    // =========================================================
    var dynamicId = "{{$results['ipdPackage']->id }}";
    if (dynamicId) {
        var target = document.getElementById(dynamicId);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // =========================================================
    // Auto-dismiss flash messages after 6 seconds
    // =========================================================
    setTimeout(function () {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (alert) {
            alert.style.transition = 'opacity 0.8s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 800);
        });
    }, 6000);

    // =========================================================
    // SURGERY RATE FETCH & CONFIRMATION FIELD
    // Watches: service_master_id (hidden) for changes.
    // When a surgery is selected via the autocomplete, the hidden
    // input #service_master_id gets updated. We watch that and
    // also watch service_head_id to trigger a rate lookup.
    //
    // Route expected: GET /ot/get-surgery-rate?service_head_id=X&service_master_id=Y
    // Response JSON : { rate: 1500.00 }  OR  { rate: 0 }
    //
    // If you don't have that route yet, the field simply shows 0
    // with the warning so users are alerted.
    // =========================================================
    function updateSurgeryRateField(rate) {
        var field   = document.getElementById('surgery_rate_field');
        var msgBox  = document.getElementById('surgery_rate_msg');
        if (!field) return;

        rate = parseFloat(rate) || 0;
        field.value = rate.toFixed(2);

        if (rate === 0) {
            // Red warning — rate is zero
            field.style.border      = '2px solid #dc3545';
            field.style.background  = '#fff3cd';
            field.style.color       = '#856404';
            field.style.fontWeight  = 'bold';
            msgBox.innerHTML = '<small style="color:#dc3545; font-weight:bold;">'
                             + '<i class="fa fa-exclamation-triangle"></i> '
                             + 'Rate is \u20B90 \u2014 please confirm the rate before saving.'
                             + '</small>';
        } else {
            // Green confirmed
            field.style.border      = '1px solid #ced4da';
            field.style.background  = '#f5f5f5';
            field.style.color       = '#155724';
            field.style.fontWeight  = 'bold';
            msgBox.innerHTML = '<small style="color:#28a745; font-weight:bold;">'
                             + '<i class="fa fa-check-circle"></i> Rate confirmed: \u20B9' + rate.toFixed(2)
                             + '</small>';
        }
    }

    function fetchSurgeryRate() {
        var serviceHeadId   = document.getElementById('soc_service_head_id')   ? document.getElementById('soc_service_head_id').value   : '';
        var serviceMasterId = document.getElementById('service_master_id')      ? document.getElementById('service_master_id').value      : '';
        var field           = document.getElementById('surgery_rate_field');
        var msgBox          = document.getElementById('surgery_rate_msg');

        if (!serviceHeadId || !serviceMasterId) {
            // Not enough data yet — reset field
            if (field) {
                field.value            = '';
                field.style.border     = '1px solid #ced4da';
                field.style.background = '#f5f5f5';
                field.style.color      = '#333';
                field.style.fontWeight = 'normal';
            }
            if (msgBox) {
                msgBox.innerHTML = '<small style="color:#6c757d;">Select Surgery Type &amp; Surgery to load rate.</small>';
            }
            return;
        }

        // Show loading state
        if (field)  field.value = 'Loading...';
        if (msgBox) msgBox.innerHTML = '<small style="color:#6c757d;"><i class="fa fa-spinner fa-spin"></i> Fetching rate...</small>';

        // AJAX call to your rate endpoint
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '{{ url("ot/get-surgery-rate") }}?service_head_id=' + serviceHeadId + '&service_master_id=' + serviceMasterId, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var res = JSON.parse(xhr.responseText);
                        updateSurgeryRateField(res.rate !== undefined ? res.rate : 0);
                    } catch (e) {
                        updateSurgeryRateField(0);
                    }
                } else {
                    // Endpoint not available — show 0 with warning
                    updateSurgeryRateField(0);
                }
            }
        };
        xhr.send();
    }

    // Watch the hidden service_master_id field for changes
    // (your autocomplete sets this when user picks a surgery)
    var serviceMasterObserver = new MutationObserver(function (mutations) {
        mutations.forEach(function (m) {
            if (m.type === 'attributes' && m.attributeName === 'value') {
                fetchSurgeryRate();
            }
        });
    });
    var smInput = document.getElementById('service_master_id');
    if (smInput) {
        serviceMasterObserver.observe(smInput, { attributes: true });

        // Also listen for direct input/change events fired by autocomplete scripts
        smInput.addEventListener('change', fetchSurgeryRate);
        smInput.addEventListener('input',  fetchSurgeryRate);
    }

    // Also watch service_head_id in case it changes
    var shInput = document.getElementById('soc_service_head_id');
    if (shInput) {
        shInput.addEventListener('change', fetchSurgeryRate);
        shInput.addEventListener('input',  fetchSurgeryRate);
    }

    // On page load: if values are already set (edit mode), trigger fetch
    document.addEventListener('DOMContentLoaded', function () {
        var smVal = document.getElementById('service_master_id') ? document.getElementById('service_master_id').value : '';
        var shVal = document.getElementById('soc_service_head_id') ? document.getElementById('soc_service_head_id').value : '';
        if (smVal && shVal) {
            fetchSurgeryRate();
        }
    });
    // =========================================================
</script>
@endsection()