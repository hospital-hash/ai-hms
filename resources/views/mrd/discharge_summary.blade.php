@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if($check_summary)
            this patient discharge summary has been final submited.
        @endif
        <div class="row">
            <div class="col-md-12" style="border:1px solid;">
                <div>
                <?php 
                    $session_type =  Session::get('mrd_patient_type');
                    $mrd_session_id = Session::get('mrd_patient_id');
                    if($session_type=='ipd')
                    {
                        $rows = DB::table('ipd_consultations')->where(['ip_id'=>$mrd_session_id])->first();
                    }
                    if($session_type=='opd')
                    {
                        $rows = DB::table('opd_consultations')->where(['op_id'=>$mrd_session_id])->first();
                    }
                    $check_summary = DB::table('mrd_discharge_summaries')->where(['uhid'=>Session::get('patient_uhid'),'opid_ipid'=>Session::get('mrd_patient_id'),'status'=>0])->first();
                    
                ?>
                    @include('mrd.global_patient_details_for_mrd')
                    @if($mrd_session_id !='' )
                    <div> 
                        <div class="col-md-12 col-sm-12">
                        <div class="card card-box">
                            
                            <form method="post" action="{{url('mrd/transaction/discharge/save-discharge-summary')}}" enctype='multipart/form-data'autocomplete="off">
                            @csrf
                                <input type="hidden" name="uhid" value="{{Session::get('patient_uhid')}}">
                                <input type="hidden" name="ipid_opid" value="{{Session::get('mrd_patient_id')}}">
                                <input type="hidden" name="service_type" value="{{$session_type}}">
                                
                                <div class="card-body " id="bar-parent5">
                                    <div class="row">
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Date of Discharge <span class="required_asterisk">*</span>
                                            </label>
                                            <div class="col-lg-3 col-md-3">
                                                <input type="text" class="form-control mdl-textfield__input" name="date_of_discharge" required  id="date" value="<?php if(@$check_summary->date_of_discharge){echo @$check_summary->date_of_discharge;}else{echo date('d-m-Y',time());}?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">New Born Baby</label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control mdl-textfield__input new_born_baby_date" name="new_born_baby_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                            </div>
                                            <div class="col-lg-1 col-md-1">
                                                <input type="time" class="form-control new_born_baby_time" name="new_born_baby_time"  id="new_born_baby_time" value="">
                                            </div>
                                            <label class="col-lg-1 col-md-1 control-label">Gender </label>
                                            <div class="col-lg-1 col-md-1">
                                                <select class="form-control baby_gender_id" id="baby_gender_id">
                                                    @foreach(array_genders() as $gender)
                                                    <option value="{{$gender->id}}">{{$gender->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-3 col-md-3">
                                                <a href="javascript:void(0)" id="store_baby_info" class="btn btn-info">Add </a>
                                            </div>
                                        </div>
                                        <div class="baby_info">
                                            <?php
                                            if($check_summary)
                                            {
                                                $drug_advices = DB::table('mrd_discharge_summary_babies')->where(['mrd_discharge_summary_id'=>$check_summary->id,'status'=>1])->get();
                                            }
                                            else
                                            {
                                                $drug_advices = DB::table('mrd_discharge_summary_babies')->where(['session_id'=>Session::get('baby_info_session_id'),'status'=>0])->get();
                                            }
                                            $i=1;
                                            ?>
                                            @if(count(@$drug_advices)>0)
                                            <br>
                                            <div class="table-scrollable" style="width: 62%;">
                                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                                    <thead>
                                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                                            <th nowrap> Sr No	 </th>
                                                            <th nowrap>Date	</th>
                                                            <th nowrap>Time </th>
                                                            <th nowrap>Gender </th>
                                                            <th nowrap>Action </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($drug_advices as $drug_advice)
                                                        <tr>
                                                            <td>{{$i++}}</td>
                                                            <td nowrap>{{$drug_advice->date}}</td>
                                                            <td nowrap>{{$drug_advice->time}}</td>
                                                            <td nowrap>{{$drug_advice->gender_name}}</td>
                                                            <td nowrap><a href="javascript:void"  class="btn btn-info remove_baby_info" data-id="{{$drug_advice->id}}">Delete</a></td>
                                                        </tr>
                                                    @endforeach
                                                        </tbody>
                                                </table>
                                            </div><br>
                                           @endif
                                        
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Final Diagnosis
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <input type="text" class="form-control final_diagnosis" name="final_diagnosis" id="final_diagnosis" placeholder="" value="{{@$check_summary->final_diagnosis}}">
                                            </div>
                                            
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Chief Complain 
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#chief_complain">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="chief_complain_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    $cc = 0;
                                                    @foreach(get_mrd_chief_complains() as $chief_complain)
                                                    <option 
                                                        value="{{$chief_complain->id}}" 
                                                        <?php 
                                                            if(in_array($chief_complain->id,explode(', ', @$check_summary->chief_complain_id)))
                                                            {
                                                                echo 'selected';
                                                            }
                                                        ?>
                                                        >
                                                        {{$chief_complain->name}}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="chief_complain_text">{{@$check_summary->chief_complain_text}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Present Complains  
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#present_complains">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="present_complain_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_present_complaints() as $present_complain)
                                                    <option 
                                                        value="{{$present_complain->id}}"
                                                        <?php 
                                                            if(in_array($present_complain->id,explode(', ', @$check_summary->present_complaints_id)))
                                                            {
                                                                echo 'selected';
                                                            }
                                                        ?>
                                                    >{{$present_complain->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="present_complain_text">{{@$check_summary->present_complaints_text}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Medical History  
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#medical_history">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="medical_history_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_medical_histories() as $medical_history)
                                                    <option 
                                                        value="{{$medical_history->id}}"
                                                        <?php 
                                                            if(in_array($medical_history->id,explode(', ', @$check_summary->medical_history_id)))
                                                            {
                                                                echo 'selected';
                                                            }
                                                        ?>
                                                        
                                                    >{{$medical_history->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="medical_history_text">{{@$check_summary->medical_history_text}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Surgical History   
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#surgical_history">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="surgical_history[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_surgical_histories() as $surgical_history)
                                                    <option value="{{$surgical_history->id}}"
                                                    <?php 
                                                        if(in_array($surgical_history->id,explode(', ', @$check_summary->surgical_history_id)))
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$surgical_history->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="surgical_history_text">{{@$check_summary->surgical_history_text}}</textarea>
                                            </div> 
                                        </div>                                       
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">L.M.P.  
                                            </label>
                                            <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control mdl-textfield__input" name="lmp"  id="date" value="<?php if(@$check_summary->lmp){echo @$check_summary->lmp;}?>">
                                            </div>
                                            <label class="col-lg-1 col-md-1 control-label">EDD </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" id="edd" value="{{@$check_summary->edd}}" name="edd"/>
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Gravida/PARA </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" id="para" value="{{@$check_summary->gravida_para}}" name="para"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Family History   
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#family_history">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="family_history_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_family_histories() as $family_history)
                                                    <option value="{{$family_history->id}}"
                                                    <?php 
                                                        if(in_array($family_history->id,explode(', ', @$check_summary->family_history_id)))
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$family_history->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="family_history_text">{{@$check_summary->family_history_text}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Developemnt History
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="development_history">{{@$check_summary->development_history}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Vaccination Details
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="vaccination_details">{{@$check_summary->vaccination_details}}</textarea>
                                            </div> 
                                        </div>
                                        


                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Known Allergies
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="known_aliergies" name="known_aliergies">{{@$check_summary->known_allergies}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Any Other Significant Information
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" id="significant_info" name="significant_info">{{@$check_summary->all_other_signficant_location}}</textarea>
                                            </div> 
                                        </div>
                                        
                                    <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Local Examination    
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#local_examination">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="local_examination_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_local_examinations() as $local_examination)
                                                    <option value="{{$local_examination->id}}"
                                                    <?php 
                                                        if(in_array($local_examination->id,explode(', ', @$check_summary->local_examination_id)))
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$local_examination->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="local_examination_text">{{@$check_summary->local_examination_text}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Operative Note
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="operative_note" name="operative_note">{{@$check_summary->operative_note_text}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Courses During Hospital Stay
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="course_during_hopsital_days" name="course_during_hopsital_days">{{@$check_summary->course_during_hopsital_days}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Treatment Given     
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#treatment_given">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="treatment_given_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_treatment_givens() as $treatment_given)
                                                    <option value="{{$treatment_given->id}}"
                                                    <?php 
                                                        if(in_array($treatment_given->id,explode(', ', @$check_summary->treatment_given_id)))
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$treatment_given->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="treatment_given_text">{{@$check_summary->treatment_given_text}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Investigation
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="investigation_text">{{@$check_summary->investigation}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Operative Details
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="operative_details">{{@$check_summary->operative_details}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Radiology Notes
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="radiology_notes">{{@$check_summary->radiology_note}}</textarea>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Nature Of Discharge <span class="required_asterisk">*</span></label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="discharge_type_id">
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_discharge_types() as $discharge_type)
                                                    <option value="{{$discharge_type->id}}"
                                                    <?php 
                                                        if($discharge_type->id==@$check_summary->nature_of_discharge)
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$discharge_type->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Advice On Discharge     
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#advance_discharge">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                            </label>
                                            <div class="col-lg-6 col-md-6">
                                                <select class="form-control" name="advance_on_discharge_id[]" multiple>
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_advance_on_discharges() as $aod)
                                                    <option value="{{$aod->id}}"
                                                    <?php 
                                                        if(in_array($aod->id,explode(', ', @$check_summary->advaice_on_discharge_id)))
                                                        {
                                                            echo 'selected';
                                                        }
                                                    ?>
                                                    >{{$aod->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <textarea class="form-control" name="advance_on_discharge_text">{{@$check_summary->advaice_on_discharge_text}}</textarea>
                                            </div> 
                                        </div>
                                        <div class="col-lg-12 col-md-12"><strong>Drug Advice</strong></div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Medicine  
                                            </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control batch_item_name" name="item_name" id="batch_item_name" value="{{@$row->re_order_level_1}}">
                                                <input type="hidden" name="batch_item_id" id="batch_item_id" class="batch_item_id">
                                                <span class="show_batch_items"></span>
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Advice 
                                                
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#drug_advice">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>

                                            </label>
                                            <div class="col-lg-2 col-md-2">
                                                <select class="form-control drug_advice_id" id="drug_advice_id">
                                                    <option value="">~~ Select Item ~~</option>
                                                    @foreach(get_mrd_drug_advice() as $drug_advice)
                                                    <option value="{{$drug_advice->id}}">{{$drug_advice->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Duration </label>
                                            <div class="col-lg-1 col-md-1">
                                                <select class="form-control duration_session" name="duration_session" id="duration_session">
                                                    <option value="Day">Day</option>
                                                    <option value="Week">Week</option>
                                                    <option value="Month">Month</option>
                                                </select>
                                            </div>
                                            <div class="col-lg-1 col-md-1">
                                                
                                                <input type="text" class="form-control duration_time" name="duration_time" id="duration_time" value="{{@$row->re_order_level_1}}">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                                <div class="col-md-1 offset-sm-11" align="right">
                                                <a href="javascript:void(0)" class="btn btn-info" id="store_drug_advice" >Add<a>
                                            </div>
                                        </div>
                                        <div class="drug_advice_reponse">
                                        <?php
                                            if($check_summary)
                                            {
                                                $drug_advices = DB::table('mrd_discharge_summary_drug_advices')->where(['mrd_discharge_summary_id'=>$check_summary->id,'status'=>1])->get();
                                            }
                                            else
                                            {
                                                $drug_advices = DB::table('mrd_discharge_summary_drug_advices')->where(['session_id'=>Session::get('drug_adv_session_id'),'status'=>0])->get();
                                            }
                                            $j=1;
                                        ?>
                                            
                                            
                                            @if(count(@$drug_advices)>0)
                                            <br>
                                            <div class="table-scrollable">
                                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                                    <thead>
                                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                                            <th nowrap> Sr No	 </th>
                                                            <th nowrap>Item Name	</th>
                                                            <th nowrap>Advice </th>
                                                            <th nowrap>Duration </th>
                                                            <th nowrap>Action </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($drug_advices as $drug_advice)
                                                        <tr>
                                                            <td>{{$j++}}</td>
                                                            <td nowrap>{{$drug_advice->item_name}}</td>
                                                            <td nowrap>{{$drug_advice->drug_adv_name}}</td>
                                                            <td nowrap>{{$drug_advice->duragion_session.' '.$drug_advice->duragion_time}}</td>
                                                            <td nowrap><a href="javascript:void"  class="btn btn-info remove_drug_advice" data-id="{{$drug_advice->id}}">Delete</a></td>
                                                        </tr>
                                                    @endforeach
                                                        </tbody>
                                                </table>
                                            </div><br>
                                           @endif
                                        
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Diet Advice
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <input type="text" class="form-control" id="diet_advance" name="diet_advance" value="{{@$check_summary->diet_advice}}">
                                                
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-lg-2 col-md-2 control-label">Other Information
                                            </label>
                                            <div class="col-lg-10 col-md-10">
                                                <input type="text" class="form-control" id="other_information" name="other_information" value="{{@$check_summary->other_information}}">
                                            </div> 
                                        </div>

                                        <div class="form-group row">
                                            <!-- <label class="col-lg-2 col-md-2 control-label">Follow-Up  
                                            </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control" name="follow_up" id="follow_up" value="{{@$check_summary->follow_up}}">
                                            </div> -->
                                            <label class="col-lg-2 col-md-2 control-label">Follow-Up Date </label>
                                            <div class="col-lg-2 col-md-2">
                                                <input type="text" class="form-control mdl-textfield__input" name="follow_up_date" required  id="date" value="<?php if(@$check_summary->follow_up_date){echo @$check_summary->follow_up_date;}else{echo date('d-m-Y',time());}?>">
                                            </div>
                                        
                                        </div>
                                    </div>
                                    <input type="hidden" name="discharge_summary_id" class="discharge_summary_id" value="{{@$check_summary->id}}">
                                    <div class="form-group row">
                                        <div class="col-md-3 offset-sm-9">
                                            
                                            <input type="submit" class="btn btn-info" value="Save">
                                            <a href="{{url('mrd/transaction/discharge/'.$check_summary->id.'/final-submit/'.$check_summary->timestamp)}}" onClick="return confirm('Are you sure want to Final Submit!!!')" class="btn btn-info">Final Submit</a>
                                            <?php
                                                if($check_summary->id){
                                                $print_url = url($check_summary->id.'mrd/transaction/discharge/'.$check_summary->timestamp);?>
                                            <a href="javascript:void(0)" class="btn btn-info"  onclick="window.open('<?php echo $check_summary->id.'/discharge-summary-print/'.$check_summary->timestamp;?> ', 'thePopup', 'width=950,height=650')">Print</a>
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                       
                   </div>    
                   @endif   
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

<!-- open model for add new category -->
<div class="modal fade" id="date_of_discharge" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Item Master</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-item-type-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="name"  placeholder="Item Type Name" value="{{@$row->name}}" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Prefix<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="prefix" name="prefix"  placeholder="Item Prefix" value="{{@$row->prefix}}" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new item type -->
<!-- open model for add new generic -->
<div class="modal fade" id="new_born_baby" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Generic</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('pharmacy/store-generic-master')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Generic Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="generic_name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new generic -->
<!-- open model for add new company -->
<div class="modal fade" id="chief_complain" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Chief Complain</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-chief-complain')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" class="form-control" id="name" name="name"  placeholder=" Name" value="{{@$row->company_name}}" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new company -->
<!-- open model for add new package -->
<div class="modal fade" id="present_complains" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Present Complains</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-present-complain')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new package -->
<!-- open model for add new category -->
<div class="modal fade" id="medical_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Medical History</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-medical-history')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->
<!-- open model for add new category -->
<div class="modal fade" id="surgical_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Sugrical History</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-surgical-history')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->  
<!-- open model for add new category -->
<div class="modal fade" id="family_history" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Family History</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-family-history')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category --> 
<!-- open model for add new category -->
<div class="modal fade" id="local_examination" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Local Examination</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store-local-examination')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category -->   
<!-- open model for add new treatment_given -->
<div class="modal fade" id="treatment_given" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Treatment Given</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store_treatment_given')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new category --> 
<!-- open model for add new advance_discharge -->
<div class="modal fade" id="drug_advice" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Advice On Discharge</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store_advice_discharge')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new advance_discharge -->  
<!-- open model for add new drug_advice -->
<div class="modal fade" id="drug_advice" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Add New Drug Advice</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="{{url('mrd/store_drug_advice')}}" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-3"> Name<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <input type="text" name="name" required  class="form-control" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new drug_advice -->  
@endsection()
