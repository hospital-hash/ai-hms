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
                                        @include('modules/ipd/get_ipid_patient_on_key_up')
                                        @include('search_filters/marketing/marketing_pro_master')
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <form method="post" action="{{url('marketing/transaction/store-final-submit-referral')}}">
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
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <th nowrap>Trxn & Time	 </th>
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
                                        if(count($results)>0)
                                        {
                                        $i=0; 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$results as $result)
                                            {
                                                if($result->service_type=='opd')
                                                {

                                                }
                                                if($result->service_type=='ipd')
                                                {
                                                    $consult = DB::table('ipd_consultations')->select('member_code','ip_id','updated_at')->where('ip_id',$result->ipid_opid)->first();
                                                    $ipd_bill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ipid_opid,$consult->member_code);
                                                }
                                                if($result->level_three_user_id!=null){
                                                    $totalHopitalCharge += round($ipd_bill['totalHospitalServiceCharge']);
                                                    $totalPharmacyCharges += round($ipd_bill['totalPharmacyCharge']);
                                                    $totalPackageAmt += round($ipd_bill['totalPackageCharge']);
                                                    $totalConsultBillAmt += round($ipd_bill['totalNetCharge']);
                                                    $totalConsultPaidAmt += round($ipd_bill['totalPaidAmount']);
                                                    $totalConsultRefAmt += round($ipd_bill['totalRefundAmount']);
                                                    $totalConsultdistAmt += round($ipd_bill['totalHospitalDiscount'] + $ipd_bill['totalPharmacyDiscountAmt']);
                                                    $totalConsultOutStandAmt += number_format($ipd_bill['totalDueAmount']);
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <td nowrap>Dr. {{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{$consult->updated_at}}</td>
                                      <td nowrap>{{$result->updated_at}}</td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalHospitalServiceCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalPharmacyCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalPackageCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalNetCharge'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalPaidAmount'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalHospitalDiscount'] + $ipd_bill['totalPharmacyDiscountAmt'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{round($ipd_bill['totalRefundAmount'])}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($ipd_bill['totalDueAmount'])}}.00</strong></td>
                                      <td nowrap>
                                            <select class="select_class pro_id" name="pro_id[]" id="pro_id" style="width:100%" data-row_id="{{$i}}" data-url="{{url('marketing/get-referral-doctor-by-proid')}}" >
                                                <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['pro'] as $pro)
                                                <option value="{{@$pro->id}}" @if($result->marketing_pro_id==$pro->id) selected @endif>{{$pro->name}}</option>
                                            @endforeach
                                            </select>
                                        </td>
                                        <td nowrap>
                                            <select class="select_class referral_master_id referral_master_id_{{$i}}" name="referral_master_id[]" id="referral_master_id" required style="width:100%">
                                            <?php if($result->referral_master_id){?>
                                                <option value="{{@$result->referral_master_id}}">{{$result->referral_master_name}}</option>
                                            <?php } else {?>
                                                <option value="">~~ Select One ~~</option>
                                            <?php }?>
                                            </select>
                                        </td>
                                        <td nowrap>
                                            <select class="select_class" name="level_four_status[]" id="level_four_status">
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
                                    <?php $i++; } }?>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td><span style="float:right;"><strong>Total</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalHopitalCharge)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalPharmacyCharges)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalPackageAmt)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalConsultBillAmt)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalConsultPaidAmt)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalConsultdistAmt)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalConsultRefAmt)}}.00</strong></span></td>
                                        <td><span style="float:right;"><strong>{{round($totalConsultOutStandAmt)}}.00</strong></span></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><span style="float:right;"><strong>{{round($totalNetCommissionAmount)}}.00</strong></span></td>
                                        <td></td>
                                    </tr>
                                    <?php }else{ ?>
                                    <tr>
                                        <td colspan="15"> No Data Found.</td>
                                    </tr>
                                    <?php }?>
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
