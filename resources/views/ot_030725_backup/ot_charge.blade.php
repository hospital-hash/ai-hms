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
        <form method="post" action="{{url('ot/transaction/'.$charge_id.'/post-ot-charge/'.$timestamps)}}" enctype='multipart/form-data'>
            @csrf
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">
                                <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <a href="javascript:void(0)" class="btn btn-info m-r-20">Go</a>
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Date  
                            </label>
                            <div class="col-lg-1 col-md-1">
                                <input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                            </div>
                                <div class="col-lg-1 col-md-1"><input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php echo date('h:i:s',time());?> ">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">  </label>
                            <div class="col-lg-2 col-md-2">
                                
                            </div>
                            <label class="col-lg-2 col-md-2 control-label"></label>
                            <div class="col-lg-2 col-md-2">
                                
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label"> DOA 
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control doa" name="doa"  id="doa" readonly required="required" value="{{$results['booking_detail']->doa}}" autocomplete="off">
                        
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control UHID" name="UHID" readonly="readonly" id="UHID" readonly value="{{$results['booking_detail']->uhid}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">ID </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ID"  id="receipt_no" readonly value="{{$results['booking_detail']->ipid_opid}}">
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            
                            <label class="col-lg-2 col-md-2 control-label">Patient Name  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" readonly value="{{$results['booking_detail']->patient_name}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Guardian Name  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control Guardian Name" name="Guardian Name"  id="Guardian Name" value="Guardian Name" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control age" name="age" id="age" readonly value="{{$results['booking_detail']->age_gender}}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control Department" name="Department" id="Department" readonly value="{{$results['booking_detail']->department_name}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Credit Company </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control Company" name="Company" id="Company" readonly value="{{$results['booking_detail']->company_name}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control Doctor" name="Doctor" id="Doctor" readonly value="{{$results['booking_detail']->doctor_name}}">
                            </div>
                            
                        </div>         
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Patient Class </label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control patient_class" id="patient_class" name="patient_class" >
                                    <option value="">~~ Select One ~~</option>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Bed No.</label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control Bed No." name="Bed No." id="Bed No." readonly value="{{$results['booking_detail']->bed_name}}">
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- open charge here -->
        <div class="row service_charge">
            <div class="col-md-12">
            
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Emr.</label><br>
                        <input type="checkbox">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Grade</label>
                        <select class="select_class" id="ot_grade" name="ot_grade">
                            <option value="">~~ Select~~</option>
                            @foreach($results['grades'] as $grade)
                            <option value="{{$grade->id}}">{{$grade->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Type</label>
                        <select class="select_class" id="ot_type" name="ot_type">
                            <option value="">~~ Select One ~~</option>
                            @foreach($results['types'] as $type)
                            <option value="{{$type->id}}">{{$type->name}}</option>
                            @endforeach
                        </select>
                    
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Service Head </label>
                        <select class="form-control" disabled>
                            <option value="">~~ Select One ~~</option>
                            
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Service</label>
                        <input type="text" class="form-control" readonly>
            
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Date<span class="required_asterisk">*</span></label>
                        <input type="text" class="form-control mdl-textfield__input new_date_of_operation" name="date_of_operation"  id="date" value="<?php if(@$post_data['date_of_operation']){echo @$post_data['date_of_operation'];}else{echo date('d-m-Y',time());}?>">
                    </div>
                    </div>
                    
                    
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Doctor</label>
                        <select class="form-control"  disabled>
                            <option value="">~~ Select One ~~</option>
                            
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Charge</label>
                        <input type="number" class="form-control" readonly>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Per(%)</label>
                        <select class="form-control" disabled>
                            <option value="">~~ Select One ~~</option>
                            
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label>Net</label>
                        <input type="number" class="form-control" value="" readonly>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                        <label><br><br></label>
                        <a href="javascript:void(0);" class="btn btn-info m-r-20" id="modify_charge_master_for_post_ot">Update</a>
                    </div>
                </div>
                <p></p>
                <!-- session services open -->
                <!--  ot service charge -->
                @if($charge_id && $timestamps)
                <div class="card" >
                    <div class="card-body ">
                    <div class="table-scrollable" id="sale_print_receipt">
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No    </th>
                                    <th nowrap>Type   </th>
                                    <th nowrap>Grade  </th>
                                    <th nowrap>Service Head	 </th>
                                    <th nowrap>Service </th>
                                    <th nowrap>Service Date	    </th>
                                    <th nowrap>Doctor  </th>
                                    <th nowrap>Qty</th>
                                    <th nowrap>Net Amount	  </th>
                                    <!-- <th nowrap>Edit </th> -->
                                    <th nowrap>Delete </th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                <tr>
                                    <td nowrap>1</td>
                                    <td nowrap>{{$results['booking_detail']->type}}</td>
                                    <td nowrap>{{$results['booking_detail']->grade}}</td>
                                    <td nowrap>{{$results['ot_charge']->service_head_name}}</td>
                                    <td nowrap>{{$results['ot_charge']->service_name}}</td>
                                    <td nowrap><span class="date_of_operation">{{$results['booking_detail']->date_of_operation}}</span></td>
                                    <td nowrap>Dr. {{$results['booking_detail']->doctor_name}}</td>
                                    <td nowrap>1</td>
                                    <td nowrap>{{$results['ot_charge']->total_amount}}</td>
                                    <!-- <td nowrap>
                                        <a href="javascript:void(0);" class="btn btn-info m-r-20">Edit</a>
                                    </td> -->
                                    <td nowrap>
                                        <a href="javascript:void(0);" class="btn btn-info m-r-20">Delete</a>
                                    </td>
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                Brakup
                <div class="card" >
                    <div class="card-body">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No    </th>
                                        <th nowrap>Type   </th>
                                        <th nowrap>Service Head	  </th>
                                        <th nowrap>Service </th>
                                        <th nowrap>Service Date </th>
                                        <th nowrap>Doctor</th>
                                        <th nowrap>Charge  </th>
                                        <th nowrap>Qty</th>
                                        <!-- <th nowrap>Edit </th> -->
                                        <th nowrap>Delete </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            foreach(@$results['ot_charge_cart'] as $charge_cart)
                                            {
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>Primary</td>
                                        <td nowrap>{{$charge_cart->ot_service_head_name}}</td>
                                        <td nowrap>{{$charge_cart->ot_service_name}}</td>
                                        <td nowrap><span class="date_of_operation">{{$results['booking_detail']->date_of_operation}}</td>
                                        <td nowrap>Dr. {{$results['booking_detail']->doctor_name}}</td>
                                        <td nowrap>{{$charge_cart->ot_service_charge_amount}}</td>
                                        <td nowrap>1</td>
                                        <!-- <td nowrap>
                                            <a href="javascript:void(0);" class="btn btn-info m-r-20">Edit</a>
                                        </td> -->
                                        <td nowrap>
                                            <a href="javascript:void(0);" class="btn btn-info m-r-20">Delete</a>
                                        </td>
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
                    <div class="row">
                        <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">                            
                            <a  href="{{url('ot/transaction/ot-charge')}}" class="btn btn-info m-r-20" style="float:right;">Reset</a>&nbsp;&nbsp;
                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Save</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            
                        </div>               
                    </div>
                </div>
                
                @endif
                <!-- ot service charge -->
                <div class="card">
                    <div class="card-body ">
                    <div class="table-scrollable" id="sale_print_receipt">
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No    </th>
                                    <th nowrap>Schedule No.   </th>
                                    <th nowrap>UHID  </th>
                                    <th nowrap>ID </th>
                                    <th nowrap>Booking Date </th>
                                    <th nowrap>Booking Type    </th>
                                    <th nowrap>Schedule Date  </th>
                                    <th nowrap>Start Time </th>
                                    <th nowrap>End Time  </th>
                                    <th nowrap>Approximately Hours </th>
                                    <th nowrap>OT No. </th>
                                    <th nowrap>Patient </th>
                                    <th nowrap>Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if(count(@$results)>0)
                                    {
                                        foreach(@$results['ot_req_booking'] as $ot_req_booking)
                                        {
                                            $ward = '';
                                            if($ot_req_booking->patient_type=='ipd')
                                            {
                                                $ward = get_sub_ward_by_id(get_ipd_consultation_row_by_ipid($ot_req_booking->ipid_opid)->sub_ward_id)->ward_master_id;
                                                $ward_name = get_ward_master_by_id($ward)->name;
                                            }
                                            if($ot_req_booking->patient_type=='opd')
                                            {
                                                $ward = 14;
                                                $ward_name = 'OPD';
                                            }
                                            
                                            $service_master_id = get_service_master_code($ot_req_booking->service_master_code)->id;
                                            $company = get_company_by_id($ot_req_booking->company_id);
                                            if($company->dependent==null ||$company->dependent=='')
                                            {
                                                $companyID = $ot_req_booking->company_id;
                                            }
                                            else
                                            {
                                                $companyID = $company->dependent;
                                            }
                                            $soc_service_charge = DB::table('soc_services')->where(['company_id'=>$companyID,'service_head_id'=>$ot_req_booking->service_head_id,'service_master_id'=>$service_master_id,'ward_id'=>$ward])->whereIn('billing_head_id',[4,5])->first();
                                            
                                            $ot_charge = DB::table('ot_charge_masters')->where(['company_id'=>$companyID,'ward_id'=>$ward, 'service_head_id'=>$ot_req_booking->service_head_id,'service_id'=>$ot_req_booking->service_master_code])->first();                                        

                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>{{$ot_req_booking->schedule_no}}</td>
                                    <td nowrap>{{$ot_req_booking->uhid}}</td>
                                    <td nowrap>
                                        @if($ot_charge)
                                        <a href="{{url('ot/transaction/'.$ot_req_booking->id.'/ot-detail/'.$ot_req_booking->time_stamp)}}"><strong>{{$ot_req_booking->ipid_opid}}</strong></a>
                                        @else
                                        <a href="javascript:void(0)" class="bifercation_info"
                                        data-company="{{$ot_req_booking->company_name}}"
                                        data-ward="{{$ward_name}}"
                                        data-service_head="{{$ot_req_booking->service_head_name}}"
                                        data-service_master="{{$ot_req_booking->service_master_name}}"
                                        data-soc_charge="{{$soc_service_charge->soc_charge}}.00"
                                        data-bs-toggle="modal" data-bs-target="#bifercation_model"><strong>{{$ot_req_booking->ipid_opid}}</strong></a>
                                        
                                        @endif
                                    </td>
                                    <td nowrap>{{$ot_req_booking->created_at}}</td>
                                    <td nowrap>{{strtoupper($ot_req_booking->patient_type)}}</td>
                                    <td nowrap>{{$ot_req_booking->date_of_operation}}</td>
                                    <td nowrap>{{$ot_req_booking->start_time}}</td>
                                    <td nowrap>{{$ot_req_booking->end_time}}</td>
                                    <td nowrap>{{$ot_req_booking->ot_type_name}}</td>
                                    <td nowrap>{{$ot_req_booking->ot_type_name}}</td>
                                    <td nowrap>{{$ot_req_booking->patient_name}}</td>
                                    <td nowrap>
                                        <a href="javascript:void(0);"
                                           class="btn btn-info m-r-20 cancel_request_booking_id"
                                           data-bs-toggle="modal" data-bs-target="#cancel_request_booking_id"
                                           data-row_id="{{$ot_req_booking->id}}"
                                           data-request_ipid_opid="{{$ot_req_booking->ipid_opid}}"
                                           >Cancel</a>
                                    </td>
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
                <!-- session services close -->
            </div>
        </form>
        <!-- close charge here -->

        <!-- <div class="row">
            <div class="col-md-12">
                <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                        <span id="ContentPlaceHolder1_lblSchedule">Posted OT</span>
                    <table class="table table-striped table-hover full-width"
                        id="example4">
                        <thead>
                            <tr class="theade_tr_style">
                                
                                <th nowrap>  
                                    <input type="text" name="search_opid" class="form-control search_opid"> 
                                </th>
                                <th nowrap> 
                                    <input type="text" name="search_uhid" class="form-control search_uhid"> 
                                </th>
                                <th nowrap> 
                                    <input type="text" name="search_patient_name" class="form-control search_patient_name">
                                </th>
                                <th nowrap> 
                                    <input type="text" name="search_company_name" class="form-control search_company_name"> 
                                </th>
                                    <th nowrap> 
                                    <input type="text" name="search_company_name" class="form-control search_company_name"> 
                                </th>
                                <th nowrap> 
                                    <input type="text" name="search_create_at" class="form-control search_create_at">  
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                // $i=1; 
                                // if(count($page_data['postOts'])>0)
                                // {
                                //     foreach($page_data['postOts'] as $postOts)
                                //     {
                            ?>
                            <tr>
                                <td nowrap>{{$postOts->uhid}}</td>
                                <td nowrap>{{$postOts->ipid_opid}}</td>
                                <td nowrap>{{$postOts->patient_name}}</td>
                                <td nowrap>{{$postOts->company_name}}</td>
                                <td nowrap>{{$postOts->bed_name}}</td>
                                <td nowrap>{{$postOts->created_at}}</td>
                            </tr>
                            <?php //} ?>
                            <?php //}else{?>
                            <tr>
                                <td colspan="25" align="center">No Data Found!</td>
                            </tr>
                            <?php //}?>
                        </tbody>
                        
                    </table>
                </div>
            </div>
        </div> -->
        <!-- open model for bifercation -->
        <div class="modal fade" id="bifercation_model" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="margin-right: 708px">
                <div class="modal-content" style="width:1000px;">
                    <div class="modal-body" style="width:1000px;">
                        <div class="form-body" style="margin-top: -35px; margin-bottom: -45px;">
                            <div class="form-group row">
                                <div class="col-lg-6 col-md-6">
                                    <label>Company Name</label>
                                    <strong id="company_name"></strong>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <label>Ward</label>
                                    <strong id="ward"></strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6 col-md-6">
                                    <label>Service Name</label>
                                    <strong id="service_name"></strong>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <label>Service Head</label>
                                    <strong id="service_head"></strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-6 col-md-6">
                                    <label>Posted Package Charge</label>
                                    <strong id="posted_package_charge">0.00</strong>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <label>SOC Charge</label>
                                    <strong id="soc_charge"></strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <strong style="color:red;font-weight:bold;">Package Charge and SOC Charge Must be same. Please Set it before Posting your Package.</strong>
                            </div>
                            <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">Close</button>-->
                            <!--<div class="form-group row">-->
                            <!--    <button type="button" class="btn-close" data-bs-dismiss="modal">Close</button>-->
                            <!--</div>-->
                            <!--<button type="button" class="btn-close" data-dismiss="modal">Close</button>-->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="" class="btn btn-info m-r-20" id="modify_charge_master_for_post_ot">Close</a>
                        <!--<button type="submit" class="btn btn-primary">Save</button>-->
                    </div>
                </div>
            </div>
        </div>
        <!-- close model for bifercation -->
        <!-- open model for cancel request ot booking -->
        <div class="modal fade" id="cancel_request_booking_id" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Request OT Booking cancellation</h5>
              </div>
              <div class="modal-body">
                <form method="post" action="{{url('ot/transaction/cancel-request-ot-booking')}}">
                @csrf
                  <div class="form-group">
                    <label for="request_ipid_opid" class="col-form-label">IPID</label>
                    <input type="text" class="form-control" id="request_ipid_opid" name="request_ipid_opid" readonly>
                    <input type="hidden" name="request_row_id" id="request_row_id">
                  </div>
                  <div class="form-group">
                    <label for="remarks" class="col-form-label">Remarks</label>
                    <textarea class="form-control" id="remarks" name="remarks" required></textarea>
                  </div>
                  <div class="form-group">
                    <button type="submit" class="btn btn-info m-r-20" id="modify_charge_master_for_post_ot">Submit</button>
                  </div>
                </form>
              </div>
              <div class="modal-footer">
                <a href="" class="btn btn-primary" id="modify_charge_master_for_post_ot">Close</a>
                
              </div>
            </div>
          </div>
        </div>
        <!-- close model for cancel request ot booking -->
    </div>
</div>
@endsection()