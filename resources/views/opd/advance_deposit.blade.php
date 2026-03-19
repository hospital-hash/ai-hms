@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <!-- open form here --> 
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="UHID " required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" placeholder="OPID" readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="Receipt Number" readonly value="<?php echo 'OP/REC/NO/'.time();?>">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id"  readonly>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control department_id" id="department_id" name="department_id" readonly>
                                    <!-- <select class="form-control department_id" id="department_id" name="department_id" required readonly>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                            foreach($departments as $department){
                                        ?>
                                        <option value="{{$department->id}}"  >{{$department->name}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                    <!-- <select class="form-control company_id" id="company_id" name="company_id" required readonly>
                                        <option value="">~~ Select Company ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                            foreach($companys as $company){
                                        ?>
                                        <option value="{{$company->id}}"  >{{$company->credit_compay}}</option>
                                        <?php }?>
                                    </select> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control payment_mode" name="payment_mode" id="payment_mode" placeholder=" payment_mode "readonly>
                                </div>
                                
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control member_code" id="member_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Outsider Doct</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control outsider_doctor" id="outsider_doctor" placeholder=" outsider_doctor "readonly>
                                    <!-- <input type="text" class="form-control outsider_doctor" id="outsider_doctor" placeholder=" outsider_doctor "readonly> -->
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                    <!-- <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" required> -->
                                        <!-- <option value="">~~ Select Type ~~</option> -->
                                        <?php 
                                            // $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                            // foreach($referral_types as $referral_type){
                                        ?>
                                        <!-- <option value="">~~ Select Referred Type ~~</option> -->
                                        <?php //}?>
                                    <!-- </select> -->
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Payments</button>
                                    <a href="{{url('opd/opd-payments')}}" class="btn btn-default">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <!-- <th nowrap> Appt. no </th> -->
                                        <th nowrap>  
                                            <input type="text" name="search_opid" placeholder="OPID" class="form-control search_opid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_uhid" placeholder="UHID" class="form-control search_uhid"> 
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_patient_name" placeholder="Patient Name " class="form-control search_patient_name">
                                        </th>
                                        <th nowrap> 
                                            <input type="text" name="search_company_name" placeholder="Company" class="form-control search_company_name"> 
                                        </th>
                                        <!-- <th nowrap>Department</th>
                                        <th nowrap> Doctor Name </th>
                                        <th nowrap>Consultation type & fee</th> -->
                                        <!-- <th>Payable Amt</th>
                                        <th>Paid Amt</th>
                                        <th>Pending Amt</th> -->
                                        <th nowrap> 
                                            <input type="text" name="search_create_at" placeholder="Addmisstion" class="form-control search_create_at">  
                                        </th>
                                        <!-- <th> Status </th> -->
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $patient = DB::table('patients')->select('patient_code','title','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $consult = DB::table('consultation_types')->select('id','name')->where('id',$result->consultation_id)->first();
                                        $doc_charge = DB::table('doctor_charge_masters')->where(['company_id'=>$result->company_id,'member_code'=>$result->doctor_id,'doc_consultations_id'=>$result->consultation_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <!-- <td nowrap>{{@$result->appointment_number}}</td> -->
                                        <td nowrap><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="{{@$result->op_id}}">{{@$result->op_id}}</a></td>
                                        <td nowrap>{{@$result->member_code}}</td>
                                        <td nowrap>{{@$patient->title.' '.@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td nowrap>{{@$company->credit_compay}}</td>
                                        <!-- <td nowrap>{{@$dept->name}}</td>
                                        <td nowrap>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                        <td nowrap>{{@$consult->name.' & '.@$doc_charge->consultation_fee}}</td> -->
                                        <!-- <td>{{@$result->payable_amt}}</td>
                                        <td>{{@$result->paid_amount}}</td>
                                        <td>{{@$result->pending_amount}}</td> -->
                                        <td nowrap>{{@$result->created_at}}</td>
                                        <!-- <td nowrap>
                                            <?php $get_opd_services = DB::table('opd_services')->select('uhid','opid')->where(['uhid'=>@$result->member_code,'opid'=>@$result->op_id])->first();
                                            if($get_opd_services){?>
                                            <form method="post" action="{{url('/opd/opd-service-details/')}}">
                                            @csrf
                                            <input type="hidden" name="opid" value="{{@$result->op_id}}">
                                            <button type="submit"  class="btn btn-primary btn-xs">
                                                <i class="fa fa-eye"></i></button>
                                            </form>
                                            <?php }else{?>
                                            <a href="javascript:void(0)"  class="btn btn-primary btn-xs">N/A</a>
                                            <?php }?>
                                        </td> -->
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        
        <!-- open charge here -->
        <div class="col-md-4 col-sm-4 btn_form">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="form-horizontal" action="" method="post">
                        @csrf
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control opid" name="opid">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-4 control-label">Payment Amount</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" id="pay_amt" name="pay_amt" placeholder="Payment Amount" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-4 control-label">Remarks</label>
                            <div class="col-sm-8">
                                <textarea name="remarks" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close charge here -->
        <!-- Large Model -->
					<div class="modal fade" id="largeModel" tabindex="-1" role="dialog"
						aria-labelledby="exampleModalLabel" aria-hidden="true">
						<div class="modal-dialog modal-lg" role="document">
							<div class="modal-content" style="width: 1200px;    margin-left: -180px;">
								<div class="modal-header" style="background-color:#007d9e;height: 30px;">
									<h4 class="modal-title opd_discount_btn" id="exampleModalLabel" style="color:white;">Discount</h4>
									<button type="button" class="btn-close" data-bs-dismiss="modal"
										aria-label="Close" style="color:white;"></button>
								</div>
								<div class="modal-body">
                                <div class="card-body ">
                                    <div class="table-scrollable opd_service_list">
                                        
                                    </div>
                                </div>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-primary">Save</button>
								</div>
							</div>
						</div>
					</div>
					<!-- Fluid Model -->
    </div>
</div>
@endsection()