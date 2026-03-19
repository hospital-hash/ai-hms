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
        <form method="post" action="<?php if(@$id){?> {{url('ot/transaction/'.$id.'/update-request-ot-booking/'.$timestamps)}} <?php }else{ ?> {{url('ot/transaction/store-ot-request-booking')}} <?php }?>" enctype='multipart/form-data'>
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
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
                                <label class="col-lg-2 col-md-2 control-label">Schedule Date/Time  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="date" value="<?php if(@$results['rows']->schedule_date){echo @$results['rows']->schedule_date;}else{echo date('d-m-Y',time());}?>">
                                </div>

                                <label class="col-lg-2 col-md-2 control-label">Schedule Number  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control schedule_number" name="schedule_number"  id="schedule_number" readonly required="required" value="<?php if(@$results['rows']->schedule_no){echo @$results['rows']->schedule_no;}else{echo get_today_order_id('OT','ot_request_ot_bookings');}?>" autocomplete="off">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="{{$results['rows']->uhid}}" autocomplete="off">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid_opid" name="ipid_opid" id="ipid_opid" value="{{$results['rows']->ipid_opid}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">DOA</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doa" value="{{$results['rows']->doa}}" id="doa" readonly>
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" readonly value="{{$results['rows']->patient_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age"  id="age" readonly value="{{$results['rows']->age_gender}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" name="company_name" id="company_name" readonly value="{{$results['rows']->company_name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_name" id="doctor_name" name="doctor_name" readonly value="{{$results['rows']->doctor_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Department/Unit </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_unit" id="department_unit" name="department_unit" readonly value="{{$results['rows']->department_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ward_bed" name="ward_bed" id="ward_bed" readonly value="{{$results['rows']->sub_ward_name.' / '.$results['rows']->bed_name}}">
                                </div>
                                
                            </div> 

                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Address  </label>
                                <div class="col-lg-10 col-md-2">
                                    <textarea class="form-control address" name="address"  id="address" readonly>{{$results['rows']->address}}</textarea>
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
                
                <label class="col-lg-2 col-md-2 control-label">OT Type <span style="color:red;">*</sapn> </label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <select class="select_class" id="ot_type_id" name="ot_type_id" required>
                        <option value="">~~Select One~~</option>
                        @foreach($results['ot_master'] as $ot_master)
                        <option value="{{$ot_master->id}}" @if($results['rows']->ot_type==$ot_master->id) selected @endif>{{$ot_master->name}}</option>
                        @endforeach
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
                        <input type="text" class="form-control birth_date" name="birth_date"  class="form-control mdl-textfield__input" name="date_of_operation"  id="date" value="{{date('d-m-Y',time())}}"> 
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
                <label class="col-lg-2 col-md-2 control-label">Type of Surgery  <span style="color:red;">*</sapn></label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                <label for="cold">Cold</label>&nbsp;&nbsp;<input type="radio" name="type_of_surgery" id="cold" @if($results['rows']->type_of_surgery=="Cold") checked @endif required value="Cold">  
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                <label for="Emergency">Emergency</label>&nbsp;&nbsp;<input type="radio" name="type_of_surgery" required value="Emergency" id="Emergency" @if($results['rows']->type_of_surgery=="Emergency") checked @endif>
                </div>

            </div>

            <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Surgery <span style="color:red;">*</sapn></label>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="Major">Major</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="Major" id="Major" @if($results['rows']->surgery=="Major") checked @endif>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="Minor">Minor</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="Minor" id="Minor" @if($results['rows']->surgery=="Minor") checked @endif>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                     <label for="Minor">Day Care</label>&nbsp;&nbsp;<input type="radio" name="surgery" required value="DayCare" id="DayCare" @if($results['rows']->surgery=="DayCare") checked @endif>
                </div>

            </div>
            
            <div class="row">
                
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Surgery Type <span class="required_asterisk">*</span></label>
                    <!-- <select class="select_class service_head_id" name="service_head_id" id="service_head_id" data-url="{{url('opd/get_service_masters_by_service_head_id')}}">
                        <option value="">All</option>
                        <?php 
                            // if(@$post_data['billing_head_id'] != null)
                            // {
                            //     // $service_heads = DB::table('service_heads')->where(['status'=>1,'billing_head_id'=>@$post_data['billing_head_id']])->get();
                            // }
                            // else
                            // {
                            //     $service_heads = DB::table('service_heads')->where(['status'=>1,'link_services'=>5])->get();
                            // }
                            // foreach($service_heads as $service_head){?>
                        <option value="{{@$service_head->id}}" @if($results['rows']->service_head_id==$service_head->id) selected @endif >{{$service_head->name}}</option>
                        <?php //}?>
                    </select> -->
                    <input type="text" name="soc_service_head_by_name" id="soc_service_head_by_name" data-sources="ot" class="form-control soc_service_head_by_name" required autocomplete="off">
                    <input type="hidden" name="service_head_id" id="soc_service_head_id" class="form-control soc_service_head_id" required>
                    <span class="soc_service_head_data"></span>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Surgery <span class="required_asterisk">*</span></label>
                    <!-- <select class="select_class service_master_id" id="service_master_id" required name="service_master_id">
                    @if($results['rows']->service_master_code)
                    <option value="{{$results['rows']->service_master_code}}" selected>{{$results['rows']->service_master_name}}</option>
                    @else
                    <option value="">All</option>
                    @endif
                    <?php 
                        // if(@$post_data['service_head_id'] != null)
                        // {
                        //     $service_masters = DB::table('service_masters')->where(['status'=>1,'service_head_id'=>@$post_data['service_head_id']])->get();
                        // }
                        // else
                        // {
                        //     // $service_masters = DB::table('service_masters')->where('status',1)->get();
                        // }
                        // foreach($service_masters as $service_masters){?>
                    <option value="{{@$service_masters->sm_code}}" <?php if(@$post_data['service_master_id']==@$service_masters->sm_code){echo 'selected';}?> >{{$service_masters->service_name}}</option>
                    <?php //}?>
                </select> -->
                <input type="text" name="soc_service_master_by_name_or_service_head_id" id="soc_service_master_by_name_or_service_head_id" data-sources="ot" class="form-control soc_service_master_by_name_or_service_head_id" required autocomplete="off">
                <input type="hidden" name="service_master_id" id="service_master_id" class="form-control service_master_id" required>
                <span class="soc_service_master_data"></span>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <label>Name of the Surgeon <span class="required_asterisk">*</span></label>
                    <select class="select_class searchWithDropDown" id="surgon_doctor_code" name="surgon_doctor_code" required>
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['doctor'] as $surgen_doctor)
                        <option value="{{$surgen_doctor->member_code}}" @if($results['rows']->surgon_doctor_code==$surgen_doctor->member_code) selected @endif>{{$surgen_doctor->first_name.' '.$surgen_doctor->middle_name.' '.$surgen_doctor->last_name}}</option>
                        @endforeach
                    </select>
                </div>
                <!-- <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1 offset-sm-1">
                    <br/>
                    <button type="button" class="btn btn-info m-r-20" id="add_surgery" data-url="{{url('ot/transaction/store-demo-request-surgery')}}">Add</button>
                </div> -->
                                            
            </div>
            <!-- <div class="demo_ot_surgery" >
            <?php //if(count(@$results['surgeryTypes'])>0){?>
                <br>
                <div class="row" style="width: 67%;">
                    <table class="table table-striped table-hover full-width">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Sr No    </th>
                                <th nowrap> Surgery Type  </th>
                                <th nowrap> Surgery  </th>
                                <th nowrap> Surgeon	Name  </th>
                                <th nowrap> Delete  </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                foreach(@$results['surgeryTypes'] as $surgeryType)
                                {        
                            ?>
                            <tr>
                                <td nowrap>{{$i++}}</td>
                                <td nowrap>{{$surgeryType->service_head_name}}</td>
                                <td nowrap>{{$surgeryType->service_master_name}}</td>
                                <td nowrap>Dr. {{$surgeryType->surgen_doctor_name}}</td>
                            
                                <td nowrap><a href="javascript:void(0)" data-id="{{$surgeryType->id}}" class="btn btn-info m-r-20 deleteDemoOtType" data-url="{{url('ot/transaction/delete-demo-ot-type')}}">Delete</a></td>
                            </tr>
                            <?php } ?>
                            
                        </tbody>
                    </table>
                </div>
                <br/>
            <?php //}?>
            </div> -->
            
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Anesthesia</label>
                    <select class="select_class" id="anesthesia" data-url="{{url('ot/ot-anesthesia-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        <option value="General" @if($results['rows']->anesthesia=="General") selected @endif>General</option>
                        <option value="Local" @if($results['rows']->anesthesia=="Local") selected @endif>Local</option>
                        <option value="Spinal" @if($results['rows']->anesthesia=="Spinal") selected @endif>Spinal</option>
                        <option value="Central Neuraxial block" @if($results['rows']->anesthesia=="Central Neuraxial block (CNB)") selected @endif>CNB</option>
                        <option value="Regional Block + Nerve Block" @if($results['rows']->anesthesia=="Regional Block + Nerve Block") selected @endif>RB+NB</option>
                        <option value="Monitored Anaesthesia Care" @if($results['rows']->anesthesia=="Monitored Anaesthesia Care") selected @endif>MAC+Day Care</option>
                        <option value="Non-Operating Room Anaesthesis" @if($results['rows']->anesthesia=="Non-Operating Room Anaesthesis") selected @endif>NORA</option>
                        <option value="Anaesthesia+central Neuraxial Blocks" @if($results['rows']->anesthesia=="General Anaesthesia+central Neuraxial Blocks") selected @endif>GA+CNB</option>
                        <option value="Other" @if($results['rows']->anesthesia=="Other") selected @endif>Other</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Anesthetist</label>
                    <!-- <select class="select_class" id="anesthesist_doctor_code" data-url="{{url('ot/ot-anesthesist-doctor-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['doctor'] as $surgen_doctor)
                        <option value="{{$surgen_doctor->member_code}}" @if($results['rows']->anesthetist_doctor_code==$surgen_doctor->member_code) selected @endif>{{$surgen_doctor->first_name.' '.$surgen_doctor->middle_name.' '.$surgen_doctor->last_name}}</option>
                        @endforeach
                    </select> -->
                    <input type="text" name="get_doctor_by_doctor_name" id="get_doctor_by_doctor_name" data-source="anesthesist" class="form-control get_doctor_by_doctor_name" autocomplete="off">
                    <div class="anesthesist_doctor_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Equipment</label>
                    <!-- <select class="select_class" id="equipment_id"  data-url="{{url('ot/ot-equipment-id-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['equipment'] as $equipment)
                        <option value="{{$equipment->id}}" @if($results['rows']->equipment_id==$equipment->id) selected @endif>{{$equipment->name}}</option>
                        @endforeach
                    </select> -->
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
                                <?php 
                                    foreach($anesthesia_data as $anesthesia_key => $anesthesia){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$ane}}</td>
                                    <td>{{$anesthesia['anesthesia']}}</td>
                                    <td>
                                    <input type="hidden" name="anesthesia[]" value="{{$anesthesia['anesthesia']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$anesthesia_key}}" class="btn btn-info m-r-20 anesthesia_remove" data-url="{{url('ot/ot-anesthesia-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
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
                                <?php 
                                    foreach($anesthesist_doctor_code_data as $anesthesist_doctor_code_key => $anesthesist_doctor_code){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$adc}}</td>
                                    <td>
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->first_name}}
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->middle_name}}
                                        {{get_member_by_code($anesthesist_doctor_code['anesthesist_doctor_code'])->last_name}}
                                    </td>
                                    <td>
                                    <input type="hidden" id="anesthesist_doctor_code" name="anesthesist_doctor_code[]" value="{{$anesthesist_doctor_code['anesthesist_doctor_code']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$anesthesist_doctor_code_key}}" class="btn btn-info m-r-20 anesthesia_doctor_code_remove" data-url="{{url('ot/ot-anesthesist-doctor-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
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
                                <?php 
                                    foreach($equipment_id_data as $equipment_id_key => $equipment_id){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$adc}}</td>
                                    <td>
                                        {{get_ot_ot_equipment_by_id($equipment_id['equipment_id'])->name}}
                                        
                                    </td>
                                    <td>
                                    <input type="hidden" id="equipment_id" name="equipment_id[]" value="{{$equipment_id['equipment_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$equipment_id_key}}" class="btn btn-info m-r-20 equipment_id_remove" data-url="{{url('ot/ot-equipment-id-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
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
                    <!-- <select class="select_class" id="asistant_surgeon_doctor_code"  data-url="{{url('ot/ot-asistant-surgeon-doctor-code-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['doctor'] as $surgen_doctor)
                        <option value="{{$surgen_doctor->member_code}}" @if($results['rows']->assistant_surgon==$surgen_doctor->member_code) selected @endif>{{$surgen_doctor->first_name.' '.$surgen_doctor->middle_name.' '.$surgen_doctor->last_name}}</option>
                        @endforeach                        
                    </select> -->
                    <input type="text" name="get_doctor_by_doctor_name" id="get_doctor_by_doctor_name" data-source="asistant" class="form-control get_doctor_by_doctor_name" autocomplete="off">
                    <div class="asistant_doctor_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Scrub Nurse</label>
                    <!-- <select class="select_class" id="surub_nurse_user_id" data-url="{{url('ot/ot-surub-nurse-user-id-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['user'] as $user)
                        <option value="{{$user->id}}" @if($results['rows']->scrub_nurse==$user->id) selected @endif>{{$user->name}}</option>
                        @endforeach
                    </select> -->
                    <input type="text" name="user_name" id="user_name" data-source="scrubNurse" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" autocomplete="off">
                    <div class="scrubNurse_data"></div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>Circulatory  </label>
                    <!-- <select class="select_class" id="circulatory_user_id" name="circulatory_user_id[]" data-url="{{url('ot/ot-circulatory-user-id-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['user'] as $user)
                        <option value="{{$user->id}}" @if($results['rows']->circulatory_nurse==$user->id) selected @endif>{{$user->name}}</option>
                        @endforeach
                    </select> -->
                    <input type="text" name="user_name" id="user_name" data-source="circulatory" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" autocomplete="off">
                    <div class="circulatory_data"></div>
                </div>  

                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <label>O.T.Technician</label>
                    <!-- <select class="select_class" id="technical_user_id" data-url="{{url('ot/ot-technical-user-id-session-data')}}" data-send_type="add">
                        <option value="">~~ Select One ~~</option>
                        @foreach($results['user'] as $user)
                        <option value="{{$user->id}}"  @if($results['rows']->ot_technician==$user->id) selected @endif>{{$user->name}}</option>
                        @endforeach
                    </select> -->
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
                                    <th></th>
                                    <th> Name </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    foreach($asistant_surgeon_doctor_code_data as $asistant_surgeon_doctor_code_key => $asistant_surgeon_doctor_code){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$ane}}</td>
                                    <td>{{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->first_name}} {{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->middle_name}} {{get_member_by_code($asistant_surgeon_doctor_code['asistant_surgeon_doctor_code'])->last_name}}</td>
                                    <td>
                                    <input type="hidden" name="asistant_surgeon_doctor_code[]" value="{{$asistant_surgeon_doctor_code['asistant_surgeon_doctor_code']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$asistant_surgeon_doctor_code_key}}" class="btn btn-info m-r-20 asistant_surgeon_doctor_code_remove" data-url="{{url('ot/ot-asistant-surgeon-doctor-code-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="surub_nurse_user_id_data">
                        <?php if($surub_nurse_user_id_data = Session::get('surub_nurse_user_id_data')){ ?>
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
                                <?php 
                                    foreach($surub_nurse_user_id_data as $surub_nurse_user_id_key => $surub_nurse_user_id){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$ane}}</td>
                                    <td>{{get_user_by_id($surub_nurse_user_id['surub_nurse_user_id'])->name}} </td>
                                    <td>
                                    <input type="hidden" name="surub_nurse_user_id[]" value="{{$surub_nurse_user_id['surub_nurse_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$surub_nurse_user_id_key}}" class="btn btn-info m-r-20 surub_nurse_user_id_remove" data-url="{{url('ot/ot-surub-nurse-user-id-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="circulatory_user_id_data">
                        <?php if($circulatory_user_id_data = Session::get('circulatory_user_id_data')){ ?>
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
                                <?php 
                                    foreach($circulatory_user_id_data as $circulatory_user_id_key => $circulatory_user_id){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$ane}}</td>
                                    <td>{{get_user_by_id($circulatory_user_id['circulatory_user_id'])->name}} </td>
                                    <td>
                                    <input type="hidden" name="circulatory_user_id[]" value="{{$circulatory_user_id['circulatory_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$circulatory_user_id_key}}" class="btn btn-info m-r-20 circulatory_user_id_remove" data-url="{{url('ot/ot-circulatory-user-id-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
                    </div>
                </div> 
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <div class="technical_user_id_data">
                        <?php if($technical_user_id_data = Session::get('technical_user_id_data')){ ?>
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
                                <?php 
                                    foreach($technical_user_id_data as $technical_user_id_key => $technical_user_id){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$ane}}</td>
                                    <td>{{get_user_by_id($technical_user_id['technical_user_id'])->name}} </td>
                                    <td>
                                    <input type="hidden" name="technical_user_id[]" value="{{$technical_user_id['technical_user_id']}}">
                                        <a href="javascript:void(0)" data-remove_key="{{$technical_user_id_key}}" class="btn btn-info m-r-20 technical_user_id_remove" data-url="{{url('ot/ot-technical-user-id-session-data')}}" data-send_type="remove">Remove</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br><br><br><br>
                        <?php  } ?>
                    </div>
                </div>                           
            </div>
            <br>
                <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">Booking Type  
                </label>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <input type="radio" name="booking_type" value="Confirm" @if($results['rows']->booking_type==1) checked @endif> &nbsp;Confirm</radio>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="radio" name="booking_type" value="Tentative" @if($results['rows']->booking_type==0) checked @endif> &nbsp;Tentative</radio>
                </div>
            </div>
            <div class="form-group row">
                    <div class="col-lg-2 col-md-1 col-sm-1 col-xs-1 offset-sm-1 offset-sm-10" align="right">
                    <button type="submit" class="btn btn-info m-r-20">Save</button>
                    <a href="{{url('ot/transaction/reset-request-ot-booking')}}" class="btn btn-info m-r-20">Reset</a>
                </div>
            </div>
        </form>
        <form method="post" action="{{url('ot/transaction/request-ot-booking')}}"  enctype='multipart/form-data' autocomplete="off">
            @csrf
                <br>
                <div class="form-group row">
                <label class="col-lg-2 col-md-2 control-label">From Date  
                </label>
                <div class="col-lg-2 col-md-2">
                    <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                </div>
                <label class="col-lg-2 col-md-2 control-label">To Date 
                </label>
                <div class="col-lg-2 col-md-2">
                    <input type="text" class="form-control mdl-textfield__input" name="to_date"  id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                </div>
                <div class="col-lg-2 col-md-1 col-sm-1 col-xs-1">
                <button type="submit" class="btn btn-info m-r-20">Search</button>
                </div>
            </div>
        </form><br>
        <div class="table-scrollable" id="sale_print_receipt">
        <table class="table table-striped table-hover full-width"  id="excel_export_data">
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
                    <td nowrap></td>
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
@endsection()