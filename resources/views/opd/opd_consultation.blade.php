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
        
        <div class="row <?php if(@$id){echo "btn_form";}else{echo '';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" class="submit_form" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                <a href="{{url('opd/patient-list')}}" class="btn btn-info m-r-20">Patient List</a>
                <a href="{{url('opd/transaction/patient-search')}}" class="btn btn-info m-r-20">Patient Search</a>
                <a href="{{url('hospital/transaction/manage-OpdConsultation-token')}}" class="btn btn-info m-r-20">Manage Appt. (Token)</a>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Appt. No. <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                <?php 
                                    $start_date = date('Y-m-d').' 00:00:00'; 
                                    $end_date =  date('Y-m-d').' 23:59:59';
                                    $total_consultation = DB::table('opd_consultations')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
                                    if(count($total_consultation)>0)
                                    {
                                        $opid_no = count($total_consultation)+1;
                                        $apt_no = count($total_consultation)+1;
                                    }
                                    else
                                    {
                                        $opid_no = 1;
                                        $apt_no = 1;
                                    }
                                ?>
                                    <input type="hidden" name="receipt_no" value="<?php echo 'OPDRCPT/'.date('dmy').'/000'.$apt_no; ?>">
                                    <input type="hidden" name="bill_no" value="<?php echo 'CACCS/'.date('dmy').'/000'.$apt_no; ?>">
                                    <input type="text" class="form-control" name="appt_number" readonly="readonly" id="appt_number" value="<?php echo get_today_order_id('OPDCONST', 'opd_consultations'); ?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" required="required" value="{{$page_data['patient']->patient_code}}">
                                </div>
                               
                                <label class="col-lg-2 col-md-2 control-label">OPID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid" readonly="readonly" id="opid" value="<?php echo get_today_order_id('OPID', 'opd_consultations'); ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control first_name" name="first_name"  id="first_name" readonly value="{{$page_data['patient']->first_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Middle Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control middle_name" name="middle_name"   id="middle_name"  readonly value="{{$page_data['patient']->middle_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control last_name" name="last_name" id="last_name"  readonly value="{{$page_data['patient']->last_name}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Email ID <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control email" name="email" id="email"  readonly  value="{{$page_data['patient']->email}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Mobile Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mobile" name="mobile" id="mobile" readonly value="{{$page_data['patient']->mobile}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id" name="gender"  readonly>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$page_data['patient']->gender_id==$gender->id){echo 'selected';}?>  >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Age <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" value="{{$page_data['patient']->age}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Address  </label>
                                    
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control local_address" name="local_address" id="local_address" value="{{$page_data['patient']->local_address}}"  readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Area </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control area" id="area" name="area"  readonly value="{{$page_data['patient']->area}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Pin Code  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pin_code" id="pin_code" name="pin_code" value="{{$page_data['patient']->pin_code}}"    readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control company_id" id="company_id" name="company_id" required>
                                        <option value="">~~ Select Company ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                            foreach($companys as $company){
                                        ?>
                                        <option value="{{$company->id}}"  >{{$company->credit_compay}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ref Letter No  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ref_letter_no" id="ref_letter_no"  name="ref_letter_no">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Id Number  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control id_card_no" id="id_card_no"  name="id_card_no" readonly  value="{{$page_data['patient']->id_number}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control department_id" id="department_id" name="department_id" required>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                            foreach($departments as $department){
                                        ?>
                                        <option value="{{$department->id}}"  >{{$department->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control member_code" id="member_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Unit  </label>
                                <div class="col-lg-2 col-md-2">
                                <select class="form-control doctor_unit_id" id="doctor_unit_id" name="doctor_unit_id" readonly required>
                                        <option value="">~~ Doctor Unit ~~</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Consultation </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control consultation_id" id="consultation_id" name="consultation_id" required>
                                        <option value="">~~ Doctor Consultation ~~</option>
                                        <?php 
                                            $consultations = DB::table('consultation_types')->select('id','name')->where('status',1)->get();
                                            foreach($consultations as $consultation){
                                        ?>
                                        <option value="{{$consultation->id}}"  >{{$consultation->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Consulting Fee </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" id="consulting_fee">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Fee Discount  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" id="fee_discount">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Payable Amt. </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" id="after_discount_fee">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Paid Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="paid_amount" id="paid_amount" required>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="remarks" id="remarks">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                        <option value="">~~ Select Type ~~</option>
                                        <?php 
                                            $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                            foreach($referral_types as $referral_type){
                                        ?>
                                        <option value="{{$referral_type->id}}"  >{{$referral_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                        <option value="">~~ Select Referred By ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="chief_complain_id">Chief Complain
                                    <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#chief_complain_model">
                                        <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                    </a>
                                    </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control chief_complain_id searchWithDropDown" id="chief_complain_id" name="chief_complain_id" required>
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $chiefs = DB::table('chief_complains')->select('id','name')->where('status',1)->get();
                                            foreach($chiefs as $chief){
                                        ?>
                                        <option value="{{$chief->id}}"  >{{$chief->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="first_document_name">Document First</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="first_document_name" id="first_document_name" placeholder="Document Name">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <input type="file" class="form-control first_document" id="first_document" name="first_document">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="second_document_name">Document Second</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="second_document_name" id="second_document_name" placeholder="Document Name">
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <input type="file" class="form-control second_document" id="second_document" name="second_document">
                                </div>
                            </div>
                            @include('modules.paymentMode')
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open model for chief complain -->
        <div class="modal fade" id="chief_complain_model" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Chief Complain</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('opd/store-chief-complain')}}" method="post" id="form_sample_1" class="form-horizontal submit_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-body">
                            <div class="form-group row">
                                <label class="control-label col-md-2"> Name<span class="required"> * </span>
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
        <!-- close model for chief complain -->
    </div>
</div>
@endsection()