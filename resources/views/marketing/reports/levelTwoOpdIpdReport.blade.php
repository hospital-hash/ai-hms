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
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">PRO Member</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control pro_master_id" id="pro_master_id" name="pro_master_id">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    $pros = DB::table('marketing_pro_masters')->select('id','name')->where('status',1)->get();
                                                    foreach($pros as $pro){
                                                ?>
                                                <option value="{{$pro->id}}" @if($post_data['pro_master_id']==$pro->id) selected @endif >{{$pro->name}}</option>
                                                <?php }?>
                                            </select>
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
                                                <option value="{{$referral_type->id}}" @if($post_data['referral_type_id']==$referral_type->id) selected @endif >{{$referral_type->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id">
                                                <?php 
                                                    $referral = DB::table('referral_by_masters')->select('id','name')->where(['member_code'=>$post_data['referred_by_master_id']])->first();
                                                    if($referral)
                                                    {
                                                ?>
                                                <option value="{{$referral->member_code}}">{{$referral->name}}</option>
                                                <?php }else{ ?>
                                                <option value="">~~ Select Referred By ~~</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Status </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control status" id="status" name="status">
                                                <option value="">~~ All ~~</option>
                                                <option value="accept" @if($post_data['status']=="accept") selected @endif> Accept</option>
                                                <option value="reject" @if($post_data['status']=="reject") selected @endif> Reject</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-5 col-md-5 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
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
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Patient </th>
                                        <th nowrap>Company </th>
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <th nowrap>Date </th>
                                        <th nowrap>PRO Member </th>
                                        <th nowrap>Referral Doctor </th>
                                        <th nowrap>Status</th>
                                        <th nowrap>User </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        if(count($results)>0)
                                        {
                                        $i=1; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$results as $result)
                                            {
                                                if($result->service_type=='opd')
                                                {

                                                }
                                                if($result->service_type=='ipd')
                                                {
                                                    $consult = DB::table('ipd_consultations')->select('ip_id','company_id','sub_ward_id','discharge_bill_no','member_code','company_name','doctor_id','bed_name','department_id','created_at','updated_at')->where('ip_id',$result->ipid_opid)->first();
                                                }
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{$consult->updated_at}}</td>
                                      <td nowrap>{{$result->level_one_created_at}}</td>
                                      <td nowrap>{{strtoupper($result->marketing_pro_name)}}</td>
                                      <td nowrap>{{strtoupper($result->referral_master_name)}}</td>
                                      <td nowrap>{{strtoupper($result->level_one_status)}}</td>
                                      <td nowrap>{{strtoupper($result->level_one_user_name)}}</td>
                                    </tr>
                                    <?php $i++;  } }else{ ?>
                                    <tr>
                                        <td colspan="15" align="center">No Data Found!!!</td>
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
