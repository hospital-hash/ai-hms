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
        <?php if(!@$id){?>
        <div class="row btn_form">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Appt. no </th>
                                        <th>  IPID </th>
                                        <th> UHID </th>
                                        <th> Patient Name </th>
                                        <th> Company </th>
                                        <th>Department</th>
                                        <th> Doctor Name </th>
                                        <th>Ward</th>
                                        <th>Bed No</th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $patient = DB::table('patients')->select('patient_code','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $ward = DB::table('sub_wards')->select('id','name')->where('id',$result->sub_ward_id)->first();
                                        $bed = DB::table('bed_masters')->where(['id'=>$result->bed_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->appointment_number}}</td>
                                        <td>{{@$result->ip_id}}</td>
                                        <td>{{@$result->member_code}}</td>
                                        <td>{{@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td>{{@$company->credit_compay}}</td>
                                        <td>{{@$dept->name}}</td>
                                        <td>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                        <td>{{@$ward->name}}</td>
                                        <td>{{@$bed->bed_number}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <form method="post" action="{{url('ipd/ipd_consultation_receipt')}}">
                                        @csrf
                                        <td>
                                            <input type="hidden" name="ipid" value="{{$result->ip_id}}">
                                            <input type="hidden" name="id" value="{{$result->id}}">
                                            <button type="submit" class="btn btn-primary btn-xs">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </td>
                                        </form>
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
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_list';}?> ">
            <?php error_reporting(0);?>
            <div class="col-md-22 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <a href="{{url('ipd/search-ipd-patients')}}" class="btn btn-info m-r-20">Search Patient</a>
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Appt. No. <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="appt_number" readonly="readonly" id="appt_number" placeholder="Appointment Mumber " value="<?php echo mt_rand(00000000,9999999999);?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="UHID " required="required" value="<?php if($row->member_code){ echo $row->member_code ;}else{ '';}?>">
                                </div>
                                <?php 
                                    $start_date = date('Y-m-d').' 00:00:00'; 
                                    $end_date =  date('Y-m-d').' 23:59:59';
                                    $total_consultation = DB::table('ipd_consultations')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
                                    if(count($total_consultation)>0)
                                    {
                                        $opid_no = count($total_consultation)+1;
                                    }
                                    else
                                    {
                                        $opid_no = 1;
                                    }
                                ?>
                                <label class="col-lg-2 col-md-2 control-label">IPID  <span class="required_asterisk">*</span>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="ipid" readonly="readonly" id="opid" placeholder="OPID " value="<?php echo 'IPID/'.date('dmy').'/0'.$opid_no; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">First Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control first_name" name="first_name"  id="first_name" placeholder="First Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Middle Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control middle_name" name="middle_name"   id="middle_name" placeholder="Middle Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Last Name  <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control last_name" name="last_name" id="last_name" placeholder="Last Name " readonly >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Email ID <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control email" name="email" id="email" placeholder="Enter Email ID" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Mobile Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mobile" name="mobile" id="mobile" placeholder="Mobile Number" readonly >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id" name="gender"  readonly>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->name){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Age <span class="required_asterisk">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder=" Age "readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Address  </label>
                                    
                                <div class="col-lg-6 col-md-6">
                                    <input type="text" class="form-control local_address" name="local_address" id="local_address"  placeholder="Contact Address" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Area </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control area" id="area" name="area" placeholder="Area"  readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Pin Code  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pin_code" id="pin_code" name="pin_code"   placeholder="Pin Code"  readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_name" id="attendant_name"  name="attendant_name" placeholder="Attendant's Name" >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant with Patient  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_with_patient" id="attendant_with_patient" name="attendant_with_patient" placeholder="Attendant with Patient" >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Address  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_address" id="attendant_address" name="attendant_address" placeholder="Attendant's Address" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Mobile  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_mobile" id="attendant_mobile" name="attendant_mobile" placeholder="Attendant's Mobile" >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Attendant's Email  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control attendant_email" id="attendant_email"  name="attendant_email" placeholder="Attendant Email" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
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
                                    <input type="text" class="form-control ref_letter_no" id="ref_letter_no"  name="ref_letter_no" placeholder="Ref Letter No" >
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Id Card No  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control id_card_no" id="id_card_no"  name="id_card_no" placeholder="ID Card Number" >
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
                                <label class="col-lg-2 col-md-2 control-label">Ward </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control sub_ward_id" id="sub_ward_id" name="sub_ward_id" required>
                                        <option value="">~~ Select Ward ~~</option>
                                        <?php 
                                            $sub_wards = DB::table('sub_wards')->select('id','name')->where('status',1)->get();
                                            foreach($sub_wards as $sub_ward){
                                        ?>
                                        <option value="{{$sub_ward->id}}"  >{{$sub_ward->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed No. </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control bed_id" id="bed_id" name="bed_id" required>
                                    <option value="">~~ Select Bed ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Chargeable Tariff  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" name="chargeable_tariff">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Treating Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control treating_doctor" id="treating_doctor" name="treating_doctor" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            $doctors = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where(['status'=>1,'member_role'=>1])->get();
                                            foreach($doctors as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}"  >{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">MLC </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control mlc" id="mlc" name="mlc">
                                        <option value="True">True</option>
                                        <option value="False">False</option>
                                    </select>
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
                                <label class="col-lg-2 col-md-2 control-label">Chief Complain  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control chief_complain_id" id="chief_complain_id" name="chief_complain_id">
                                        <option value="">~~ Select Chief Complain ~~</option>
                                        <?php 
                                            $chiefs = DB::table('chief_complains')->select('id','name')->where('status',1)->get();
                                            foreach($chiefs as $chief){
                                        ?>
                                        <option value="{{$chief->id}}"  >{{$chief->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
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
    </div>
</div>
@endsection()