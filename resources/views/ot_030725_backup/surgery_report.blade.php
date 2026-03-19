@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.doctors')
                                        @include('search_filters.opd_ipd_module')
                                        <label class="col-lg-2 col-md-2 control-label">Surgery Type  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control service_head_id" name="service_head_id" id="service_head_id">
                                                <option value="">All</option>
                                                <?php 
                                                    if(@$post_data['billing_head_id'] != null)
                                                    {
                                                        // $service_heads = DB::table('service_heads')->where(['status'=>1,'billing_head_id'=>@$post_data['billing_head_id']])->get();
                                                    }
                                                    else
                                                    {
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'link_services'=>5])->get();
                                                    }
                                                    foreach($service_heads as $service_head){?>
                                                <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Surgery  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control service_master_id" id="service_master_id" name="service_master_id">
                                                <option value="">All</option>
                                                <?php 
                                                    if(@$post_data['service_head_id'] != null)
                                                    {
                                                        $service_masters = DB::table('service_masters')->where(['status'=>1,'service_head_id'=>@$post_data['service_head_id']])->get();
                                                    }
                                                    else
                                                    {
                                                        // $service_masters = DB::table('service_masters')->where('status',1)->get();
                                                    }
                                                    
                                                    foreach($service_masters as $service_masters){?>
                                                <option value="{{@$service_masters->sm_code}}" <?php if(@$post_data['service_master_id']==@$service_masters->sm_code){echo 'selected';}?> >{{$service_masters->service_name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">OT Type  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="ot_type" class="form-control">
                                                <option value="">All</option>
                                                <option value="Minor">Miner</option>
                                                <option value="Major">Major</option>
                                                <option value="DayCare">DayCare</option>
                                            </select>
                                        </div>
                                        @include('search_filters.hospital_sub_departments')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>IPID	 </th>
                                        <th nowrap>Date </th>
                                        <th nowrap>Patient </th>
                                        <th nowrap>Age/Sex		 </th>
                                        <th nowrap>Address	 </th>
                                        <th nowrap>Doctor </th>
                                        <th nowrap>Surgeon  </th>
                                        <th nowrap>Asistant Surgeon </th>
                                        <th nowrap>Nurse </th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>Surgery Type	 </th>
                                        <th nowrap>Surgery	 </th>
                                        <th nowrap>Op Source </th>
                                        <th nowrap>OT Type	 </th>
                                        <th nowrap>Diagnosis </th>
                                        <th nowrap>Patient Type </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            $total_amount = 0;
                                            foreach(@$results as $result)
                                            {
                                                $dateOfOperation = date("Y-m-d", strtotime($result->date_of_operation));
                                                
                                                $startDate = date("Y-m-d", strtotime($post_data['from_date']));
                                                $endDate = date("Y-m-d", strtotime($post_data['to_date']));
                                                
                                               
                                                
                                                if($dateOfOperation >= $startDate && $dateOfOperation <= $endDate)
                                                {
                                                $opd_consult = DB::table('opd_consultations')->select('op_id','chief_complain_id')->where('op_id',$result->ipid_opid)->first();
                                                $ipd_consult = DB::table('ipd_consultations')->select('ip_id','provisional_diagnosis')->where('ip_id',$result->ipid_opid)->first();
                                                $patient = DB::table('patients')->select('age','gender_id','local_address')->where(['patient_code'=>$result->uhid])->first();
                                                $req_ot_booking = DB::table('ot_request_ot_bookings')->select('surgon_doctor_code','surgery','anesthesia','assistant_surgon','equipment_id','circulatory_nurse')->where(['schedule_no'=>$result->schedule_no])->first();
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{++$sr}}</td>
                                        <td nowrap>{{@$result->uhid}}</td>
                                        <td nowrap>{{@$result->ipid_opid}}</td>
                                        <td nowrap>{{@$result->date_of_operation}}</td>
                                        <td nowrap>{{@$result->patient_name}}</td>
                                        <td nowrap>{{$patient->age}} / {{get_gender_by_id($patient->gender_id)->name}}</td>
                                        <td nowrap>{{$patient->local_address}}</td>
                                        <td nowrap>Dr. {{@$result->doctor_name}}</td>
                                        <td nowrap>Dr. {{get_member_selected_rows_by_member_code(@$req_ot_booking->surgon_doctor_code)->first_name}}</td>
                                        <td nowrap>
                                            <?php 
                                                $assistant_surgon_ary = explode(',',$req_ot_booking->assistant_surgon);
                                                for($i=0; $i<count($assistant_surgon_ary); $i++)
                                                {   
                                                    echo get_member_selected_rows_by_member_code($assistant_surgon_ary[$i])->first_name.' '.get_member_selected_rows_by_member_code($assistant_surgon_ary[$i])->middle_name.' '.get_member_selected_rows_by_member_code($assistant_surgon_ary[$i])->last_name.', ';
                                                }
                                            ?>
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                $nurse_arry = explode(',',$req_ot_booking->circulatory_nurse);
                                                for($na=0; $na<count($nurse_arry); $na++)
                                                {   
                                                    echo get_user_by_id($nurse_arry[$na])->name.', ';
                                                }
                                            ?>
                                        </td>
                                        <td nowrap>{{@$result->department_name}}</td>
                                        <td nowrap>{{@$result->service_head_name}}</td>
                                        <td nowrap>{{@$result->service_master_name}}</td>
                                        <td nowrap>{{@$result->type_of_surgery}}</td>
                                        <td nowrap>{{@$result->surgery}}</td>
                                        <td nowrap>
                                            {{get_ipd_provisional_diagnoses_row_by_id(get_ipd_consultations_by_id(@$result->ipid_opid)->provisional_diagnosis)->name}}
                                            {{get_chief_complain_by_id($opd_consult->chief_complain_id)->name}}
                                        </td>
                                        <td nowrap>{{(@$result->charge_post_type=='internal') ? 'Urban' : 'Rural'}}</td>
                                        
                                    </tr> 
                                    <?php  } } }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
