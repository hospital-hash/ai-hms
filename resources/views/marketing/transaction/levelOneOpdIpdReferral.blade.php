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
                            <form method="get" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.doctors')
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
                                    </div>
                                    <div class="form-group row">
                                        @include('modules/ipd/get_ipid_patient_on_key_up')
                                        <label class="col-lg-4 col-md-4 control-label">	  </label>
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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <small style="color:red;">Data Search from Addmission Date. </small><small><?php if($role!='master'){?>The patient will remain there only for 72 hours after admission. <?php }?> </small>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Patient </th>
                                        <!--<th nowrap>Bed / Ward </th>-->
                                        <th nowrap>Company </th>
                                        <!--<th nowrap>Doctor	</th>-->
                                        <!--<th nowrap>Referral By	 </th>-->
                                        <th nowrap>Department	 </th>
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <!--<th nowrap>Bill Date </th>-->
                                        <!--<th nowrap>Bill No </th>-->
                                        <th nowrap>
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            PRO Members 
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        </th>
                                        <th nowrap>Referral Doctor </th>
                                        <th nowrap>Doctor Mobile </th>
                                        <th nowrap>
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            Status
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                        </th>
                                        <th nowrap>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$consults as $consult)
                                            {
                                                $refCommission = DB::table('marketing_opd_ipd_referral_commissions')->select('ipid_opid')->where(['ipid_opid'=>$consult->ip_id])->first();
                                                if($refCommission==false){
                                                    $referral = DB::table('referral_by_masters')->select('member_code','id','name','marketing_pro_id','marketing_pro_name')->where(['member_code'=>$consult->referred_by_id])->first();
                                            $admissionDate = substr($consult->created_at,0,10);
                                            $admissionDate = date('Y-m-d', strtotime($admissionDate. ' + 3 days'));
                                            if($admissionDate >= date('Y-m-d', time()) || $role=='master'){
                                            
                                    ?>
                                    <form method="post" action="{{url('marketing/transaction/store-level-one-referral')}}">
                                        @csrf
                                    <tr <?php if($admissionDate >= date('Y-m-d', time())){echo ""; }else{?> class="btn-warning" <?php }?> >
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>  {{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <!--<td nowrap>{{$consult->bed_name}} / {{get_sub_ward_by_id($consult->sub_ward_id)->name}}</td>-->
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <!--<td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>-->
                                      <!--<td nowrap>{{get_referral_by_masters($consult->referred_by_id)->name}}</td>-->
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{date("Y-m-d H:i:s",$consult->update_timestamp)}}</td>
                                      <!--<td nowrap>{{$consult->updated_at}}</td>-->
                                      <!--<td nowrap>{{$consult->discharge_bill_no}}</td>-->
                                      <td nowrap>
                                            <select class="select_class pro_id" name="pro_id" id="pro_id" required style="width:100%" data-row_id="{{$i}}" data-url="{{url('marketing/get-referral-doctor-by-proid')}}" >
                                                <?php //if($consult->referred_by_id){?>
                                                <!--<option value="{{$referral->marketing_pro_id}}">{{$referral->marketing_pro_name}}</option>-->
                                                <?php //}else{?>
                                                <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['pro'] as $pro)
                                                <option value="{{@$pro->id}}" @if($result->marketing_pro_id==$pro->id) selected @endif>{{$pro->name}} </option>
                                            @endforeach
                                                <?php //}?>
                                            </select>
                                        </td>
                                        <td nowrap>
                                            <select class="select_class referral_master_id referral_master_id_{{$i}}" name="referral_master_id" id="referral_master_id" required style="width:100%">
                                                <?php if($consult->referred_by_id){?>
                                                <option value="{{$referral->id}}">{{$referral->name}}</option>
                                                <?php }else{?>
                                                <option value="">~~ Select One ~~</option>
                                                <?php }?>
                                            </select>
                                        </td>
                                        <td nowrap> <span id="doctor_mobile_{{$i}}"></span></td>
                                        <td nowrap>
                                            <select class="select_class" name="level_one_status" id="level_one_status" required>
                                                <option value="">~~ Select One ~~</option>
                                                <option value="accept">Accept</option>
                                                <option value="reject">Reject</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="hidden" name="uhid" value="{{$consult->member_code}}">
                                            <input type="hidden" name="ipid_opid" value="{{$consult->ip_id}}">
                                            <button type="submit" href="javascript:void(0)" id="addRow"
                                            class="btn btn-info btn-circle">Submit</button>
                                        </td>
                                    </tr>
                                    </form>
                                    <?php } } } ?>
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
