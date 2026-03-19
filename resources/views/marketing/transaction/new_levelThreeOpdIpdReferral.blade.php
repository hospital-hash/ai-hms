@extends('layouts/app')

@section('body_container')
<?php 
    error_reporting(0);
    use App\Http\Controllers\HospitalController;

?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('marketing/transaction/store-level-three-referral ')}}">
                            @csrf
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
                                        <!--<th nowrap>Doctor	</th>-->
                                        <!--<th nowrap>Department	 </th>-->
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <th nowrap>Hospi Amt	 </th>
                                        <th nowrap>Phar Amt	 </th>
                                        <th nowrap>Pack Amt	 </th>
                                        <th nowrap>BillAmt	 </th>
                                        <th nowrap>Paid	</th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                        <th nowrap>
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            PRO Members 
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        </th>
                                        <th nowrap>Referral Doctor </th>
                                        <th nowrap>
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            Status
                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                                        </th>
                                        <th nowrap>Commission Amt </th>
                                        <th nowrap>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=0; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$results as $result)
                                            {
                                                $patient = DB::table('patients')->select('patient_code','title','first_name','middle_name','last_name')->where(['patient_code'=>$result->uhid])->first();
                                                if($result->service_type=='opd')
                                                {

                                                }
                                                if($result->service_type=='ipd')
                                                {
                                                    $ipid = $result->ipid_opid;
                                                    $uhid = $result->uhid;
                                                    $consult = DB::table('ipd_consultations')->select('member_code','ip_id','created_at','updated_at','company_name','ipd_discount_amount')->where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
                                                    $patient_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $uhid);
                                                    
                                                }
                                                if($result->level_three_user_id==null){
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name}}</td>
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <!--<td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>-->
                                      <!--<td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>-->
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{$consult->updated_at}}</td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalHospitalServiceCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalPharmacyCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalPackageCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalNetCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalPaidAmount'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalHospitalDiscount'] + $patient_bill_detail['totalPharmacyDiscountAmt'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($patient_bill_detail['totalRefundAmount'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($patient_bill_detail['totalDueAmount'])}}.00</strong></td>
                                      <td nowrap>
                                            <select class="select_class" name="pro_id[]" id="pro_id" required style="width:100%" >
                                                <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['pro'] as $pro)
                                                <option value="{{@$pro->id}}" @if($result->marketing_pro_id==$pro->id) selected @endif>{{$pro->name}}</option>
                                            @endforeach
                                            </select>
                                        </td>
                                        <td nowrap>
                                            <select class="select_class" name="referral_master_id[]" id="referral_master_id" required style="width:100%">
                                                <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['referral'] as $referral)
                                                <option value="{{@$referral->id}}" @if($result->referral_master_id==$referral->id) selected @endif>{{$referral->name}}</option>
                                            @endforeach
                                            </select>
                                        </td>
                                        <td nowrap>
                                            <select class="select_class" name="level_three_status[]" id="level_three_status">
                                                <option value="">~~ Select One ~~</option>
                                                <option value="accept" @if($result->level_one_status=="accept") selected @endif>Accept</option>
                                                <option value="reject" @if($result->level_one_status=="reject") selected @endif>Reject</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="commission_amt[]" value="{{$result->net_commission_amount}}" class="form-control">
                                        </td>
                                        <td>
                                            <input type="hidden" name="uhid[]" value="{{$consult->member_code}}">
                                            <input type="hidden" name="ipid_opid[]" value="{{$consult->ip_id}}">
                                            <input type="hidden" name="refComId[]" value="{{$result->id}}">
                                            <input type="checkbox" name="selected_rows[]" value="{{$i}}">
                                        </td>
                                    </tr>
                                    <?php $i++; } } ?>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                        </from>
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
