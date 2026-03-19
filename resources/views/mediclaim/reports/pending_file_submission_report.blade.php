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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        <!-- @include('search_filters.company') -->
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body ">
                                    <div class="table-scrollable">
                                        <table class="table table-striped table-hover full-width"
                                            id="excel_export_data">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th nowrap>Sr. No.</th>
                                                    <th nowrap>Tracker No. </th>
                                                    <th nowrap>Case ID</th>
                                                    <th nowrap>Claim ID</th>
                                                    <th nowrap>IPID</th>
                                                    <th nowrap>UHID </th>
                                                    <th nowrap>Patient</th>
                                                    <th nowrap>Company </th>
                                                    <th nowrap>Admission Date</th>
                                                    <!--<th nowrap>Hospital Charge</th>-->
                                                    <!--<th nowrap>Pharmacy Charge </th>-->
                                                    <!--<th nowrap>Package Inclusion</th>-->
                                                    <!--<th nowrap>Total Before Dist</th>-->
                                                    <!--<th nowrap>Dist % </th>-->
                                                    <!--<th nowrap>Discount ₹</th>-->
                                                    <th nowrap>Discharge Date</th>
                                                    <th nowrap>Approve Amount</th>
                                                    <!--<th nowrap>Action</th>-->
                                                </tr>
                                            </thead>
                                            <tbody id="cart_tbody">
                                                <?php 
                                                    if(count($page_data['results'])>0)
                                                    {
                                                        
                                                        $i=1;
                                                        foreach($page_data['results'] as $result)
                                                        {
                                                            $check_qry = DB::table('mediclaim_file_submission_carts')->select('id')->where(['tracker_id'=>$result->id])->first();
                                                            //  get ipd consultation row
                                                            $ipd_consult = DB::table('ipd_consultations')->select('ip_id','company_id','sub_ward_id','discharge_bill_no','member_code','department_id','department_name','created_at','updated_at','discharge_type_id','status','patient_full_name','company_name')->where('ip_id',$result->ipid)->first();
                                                            //  get hospital bill information
                                                            $hospitalBills = [];//DB::table('mediclaim_tpa_tracker_service_carts')->select('ipid','uhid','ipd_service_charge')->where(['ipid'=>$result->ipid,'uhid'=>$result->uhid])->get();
                                                            $total_hospital_bill_amount = 0;
                                                            foreach($hospitalBills as $hospitalBill)
                                                            {
                                                                $total_hospital_bill_amount += $hospitalBill->ipd_service_charge;
                                                            }
                                                            // get pharmacy bill information
                                                            $pharmacyBills = [];//DB::table('mediclaim_tpa_tracker_phamacy_carts')->select('ipid','uhid','sale_item_amount')->where(['ipid'=>$result->ipid,'uhid'=>$result->uhid])->get();
                                                            $total_pharmacy_bill_amount = 0;
                                                            foreach($pharmacyBills as $pharmacyBill)
                                                            {
                                                                $total_pharmacy_bill_amount += $pharmacyBill->sale_item_amount;
                                                            }
                                                            // get ipd tap package
                                                            $packages = [];//DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$result->uhid, 'ipid'=>$result->ipid])->orderBy('billing_head_master_name')->where('status','!=',2)->get();
                                                            $totalPackageCharge = 0;
                                                            foreach($packages as $package)
                                                            {
                                                                $totalPackageCharge += $package->package_price;
                                                            }
                                                            $total_discount_amount = 0;
                                                            if($check_qry==false){
                                                                $totalAmount += $result->approved_amount;
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td nowrap>{{$i++}}</td>
                                                    <td nowrap>{{$result->tracker_no}}</td>
                                                    <td nowrap>{{$result->caseId}}</td>
                                                    <td nowrap>{{$result->claimId}}</td>
                                                    <td nowrap>{{$result->ipid}}</td>
                                                    <td nowrap>{{$result->uhid}}</td>
                                                    <td nowrap>{{$ipd_consult->patient_full_name}}</td>
                                                    <td nowrap>{{$ipd_consult->company_name}}</td>
                                                    <td nowrap>{{$result->created_at}}</td>
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($total_hospital_bill_amount,2)}}</strong></td>-->
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($total_pharmacy_bill_amount,2)}}</strong></td>-->
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($totalPackageCharge,2)}}</strong></td>-->
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($total_discount_amount,2)}}</strong></td>-->
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($total_discount_amount)}} %</strong></td>-->
                                                    <!--<td nowrap><strong style="float:right;">{{number_format($total_discount_amount,2)}}</strong></td>-->
                                                    <td nowrap>{{$ipd_consult->updated_at}}</td>
                                                    <td nowrap><strong style="float:right;">{{number_format($result->approved_amount,2)}}</strong></td>
                                                </tr>
                                                <?php } } ?>
                                                <tr>
                                                    <td colspan="9"></td>
                                                    <td>Total</td>
                                                    <td align="right"><strong>{{number_format($totalAmount,2)}}</strong></td>
                                                </tr>
                                                <?php }else{?>
                                                <tr>
                                                    <td colspan="15" align="center">No Data Found</td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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
