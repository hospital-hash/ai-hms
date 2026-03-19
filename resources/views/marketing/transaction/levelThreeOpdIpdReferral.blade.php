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
                                        <th nowrap>DOD & Time </th>
                                        <th nowrap>Trxn Date & Time	 </th>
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
                                                if($result->level_three_user_id==null){
                                                if($result->service_type=='opd')
                                                {

                                                }
                                                if($result->service_type=='ipd')
                                                {
                                                    $consult = DB::table('ipd_consultations')->select('member_code','ip_id','updated_at','company_id')->where('ip_id',$result->ipid_opid)->first();
                                                    $ipd_bill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ipid_opid,$consult->member_code);
                                                    $marketingCommission = DB::table('marketing_company_wise_doctor_commissions')->where(['tpa_master_id'=>$consult->company_id])->first();
                                                    ////////// calculate ipd commission amount  /////////
                                                    $medicineCharge = $ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge'];
                                                    $medicineCharge = ($marketingCommission->medicine==1) ? $medicineCharge : 0;
                                                    $implantCharge = $ipd_bill['total_pharmacy_implant_charge'];
                                                    $implantCharge = ($marketingCommission->implant==1) ? $implantCharge : 0;
                                                    $patientPaidAmt = $ipd_bill['totalPaidAmount'] + $ipd_bill['totalTdsAmount'];
                                                    $calculateAmount = $ipd_bill['totalNetCharge'] - ($medicineCharge + $implantCharge);//($patientPaidAmt + $ipd_bill['totalDueAmount']) - ($ipd_bill['totalRefundAmount'] + $medicineCharge + $implantCharge);
                                                    if($marketingCommission->paid_free_status=='Paid')
                                                    {
                                                        $commissionAmount = ($calculateAmount*$marketingCommission->commission_percent)/100;
                                                        $commissionStatus = '';
                                                    }
                                                    else
                                                    {
                                                        $commissionAmount = $marketingCommission->commission_percent;
                                                        $commissionStatus = '';
                                                    }
                                                }
                                                
                                                
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{get_company_by_id($consult->company_id)->credit_compay}}</td>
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
                                      <td nowrap>{{$result->marketing_pro_name}}</td>
                                      <td nowrap>{{$result->referral_master_name}}</td>
                                      <td nowrap>{{$result->level_two_status}}</td>
                                        <td>
                                            <input type="hidden" name="pro_id[]" id="pro_id" value="{{$result->marketing_pro_id}}">
                                            <input type="hidden" name="referral_master_id[]" id="referral_master_id" value="{{$result->referral_master_id}}">
                                            <input type="hidden" name="level_three_status[]" id="level_three_status" value="{{$result->level_two_status}}">
                                            <!-- <input type="text" name="commission_amt[]"  value="{{$result->net_commission_amount}}" class="form-control"> -->
                                            <input type="text" name="commission_amt[]"readonly <?php echo $commissionStatus;?> value="{{round($commissionAmount)}}" class="form-control">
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
