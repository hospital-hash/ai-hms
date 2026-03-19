@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('admin/transaction/manage-opd/manage-patient')}}" id="save_grn_purchase_cart">
                        @csrf
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="patient_role">UHID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="patient_role" id="patient_role" value="{{@$post_data['patient_role']}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="first_name">First Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="first_name" id="first_name" value="{{@$post_data['first_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="middle_name">Middle Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="middle_name" id="middle_name" value="{{@$post_data['middle_name']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="last_name">Last Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="last_name" id="last_name" value="{{@$post_data['last_name']}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Gender</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="gnder_id" name="gnder_id">
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@  $post_data['gender_id']==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Marital Status  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="marital_id" name="marital_id"   >
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $maritals = DB::table('maritals')->where('status',1)->get();
                                            foreach($maritals as $marital){
                                        ?>
                                        <option value="{{$marital->id}}" <?php if(@  $post_data['marital_id']==$marital->id){echo 'selected';}?> >{{$marital->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Country 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="country_id" class="form-control select_country">
                                        <?php $countries = DB::table('countries')->get();?>
                                        <option value="">~~ Select One ~~</option>
                                        <?php foreach($countries as $country){?>
                                        <option value="<?php echo $country->id;?>" <?php if($post_data['country_id']==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">                          
                                <label class="col-lg-2 col-md-2 control-label">State 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_state" name="state_id" id="state-dropdown">
                                    <?php 
                                        $stateResults = DB::table('states')->where('country_id',101)->get();
                                    ?>
                                        <option value="">~~ Select State ~~</option>
                                        <?php 
                                            foreach($stateResults as $stateResult){    
                                        ?>
                                        <option value="{{$stateResult->id}}" <?php if($post_data['state_id']==$stateResult->id){ echo 'selected';} ?>  >{{$stateResult->name}}</option>
                                        <?php  }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">City 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_city" name="city_id" id="city-dropdown">
                                        <?php 
                                        $cityResults = DB::table('cities')->where('state_id',38)->get();
                                        ?>
                                        <option value="">~~ Select City ~~</option>
                                        <?php 
                                            foreach($cityResults as $cityResult){    
                                        ?>
                                        <option value="{{$cityResult->id}}" <?php if($post_data['city_id']==$cityResult->id){ echo 'selected';} ?> >{{$cityResult->name}}</option>
                                        <?php  }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Area
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_area" name="area" id="area-dropdown">
                                        <?php 
                                        $city_qry = DB::table('cities')->where('id', $post_data['city_id'])->first();
                                        if($city_qry){
                                        ?>
                                        <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                        <?php }else{?>
                                        <option value="">~~ Select Area ~~</option>
                                        <?php }?>
                                    </select>
                                
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Company 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="scheme_id" id="scheme_id" class="form-control">
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $schemes = DB::table('tpa_masters')->where('status',1)->get();
                                            foreach($schemes as $scheme){
                                        ?>
                                        <option value="{{$scheme->id}}" <?php if(@$post_data['scheme_id']==$scheme->id){echo 'selected';}?> >{{$scheme->credit_compay}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Email ID
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="email" name="email" value="{{@$post_data['email']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="mobile">Mobile 1 
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number" id="mobile" name="mobile" value="{{@  $post_data['mobile']}}" maxlength="10">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Mobile 2
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number" id="other_mobile"  name="other_mobile" maxlength="10"  value="{{@  $post_data['other_mobile']}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID Type
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="id_type"  name="id_type">
                                        <option value="">~~ Select ID Type ~~ </option>
                                        <?php 
                                            $id_types = DB::table('id_types')->where('status',1)->get();
                                            foreach($id_types as $id_type){
                                        ?>
                                        <option value="{{$id_type->id}}" <?php if(@$post_data['id_type']==$id_type->id){echo 'selected';}?> >{{$id_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID Number
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="id_number"  name="id_number"  value="{{@$post_data['id_number']}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label">
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <button type="reset" class="btn btn-info m-r-20">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{url(global_hospital_image())}}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> Action </th>
                                        <th nowrap>OPD</th>
                                        <th nowrap>IPD</th>
                                        <th nowrap>Pharmacy</th>
                                        <th nowrap>Appointment</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>Type</th>
                                        <th nowrap> First Name </th>
                                        <th nowrap> Middle Name </th>
                                        <th nowrap> Last Name </th>
                                        <th nowrap>  Sex </th>
                                        <th nowrap>  Marital </th>
                                        <th nowrap> Area </th>
                                        <th nowrap> City </th>
                                        <th nowrap> State </th>
                                        <th nowrap> Country </th>
                                        <th nowrap> Email </th>
                                        <th nowrap> Mobile 1 </th>
                                        <th nowrap> Mobile 2</th>
                                        <th nowrap> Company </th>
                                        <th nowrap> ID Number </th>
                                        <th nowrap> Create At </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                            $encrypt = global_encryptString($result->patient_code);
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>
                                            <a href="{{url('opd/patient-update/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-info btn-circle add_btn">
                                              Edit
                                            </a>
                                        </td>
                                        <td nowrap><a href="{{url('opd/'.$result->id.'/opd-consultation/'.$encrypt)}}"><strong>OPD</strong></a></td>
                                        <td nowrap><a href="{{url('ipd/'.$result->id.'/ipd-consultation/'.$encrypt)}}"><strong>IPD</strong></a></td>
                                        <td nowrap><a href="#"><strong>Pharmacy</strong></a></td>
                                        <td nowrap><a href="#"><strong>Appointment</strong></a></td>
                                        <td nowrap>{{@$result->patient_code}}</td>
                                        <td nowrap>{{@strtoupper($result->patient_type)}}</td>
                                        <td nowrap>{{@$result->first_name}}</td>
                                        <td nowrap>{{@@$result->middle_name}}</td>
                                        <td nowrap>{{@@$result->last_name}}</td>
                                        <td nowrap>{{@get_gender_by_id($result->gender_id)->name}} </td>
                                        <td nowrap>{{@get_gender_by_id($result->gender_id)->name}} </td>
                                        <td nowrap>{{@get_city_by_id($result->city_id)->name}}</td>
                                        <td nowrap>{{@get_city_by_id($result->city_id)->name}}</td>
                                        <td nowrap>{{@get_state_by_id($result->state_id)->name}}</td>
                                        <td nowrap>{{@get_country_by_id($result->country_id)->name}}</td>
                                        <td nowrap>{{@$result->email}}</td>
                                        <td nowrap>{{@$result->mobile}}</td>
                                        <td nowrap>{{@$result->mobile}}</td>
                                        <td nowrap>{{@get_company_by_id($result->scheme_id)->credit_compay}}</td>
                                        <td nowrap>{{@$result->created_by_name}}</td>
                                        <td nowrap>{{@$result->created_at}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="21" align="center"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()