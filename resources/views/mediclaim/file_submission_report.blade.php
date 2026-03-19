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
                            <?php if($type==''){?>
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <!-- @include('search_filters.company') -->
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <?php }?>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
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
                                        <th nowrap>Approval Amount</th>
                                        <th nowrap>Submitted By</th>
                                        <th nowrap>Submitted At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                                $ipd_consult = DB::table('ipd_consultations')->select('ip_id','company_id','sub_ward_id','discharge_bill_no','member_code','department_id','department_name','created_at','updated_at','discharge_type_id','status','patient_full_name','company_name')->where('ip_id',$result->ipid)->first();
                                                $tracker = DB::table('mediclaim_tpa_trackers')->select('tracker_no','caseId','claimId','approved_amount')->where(['id'=>$result->tracker_id])->first();
                                                $totalAmount += $tracker->approved_amount;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$tracker->tracker_no}}</td>
                                        <td nowrap>{{$tracker->caseId}}</td>
                                        <td nowrap>{{$tracker->claimId}}</td>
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
                                        <td nowrap><strong style="float:right;">{{number_format($tracker->approved_amount,2)}}</strong></td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <!--<td nowrap>-->
                                        <!--    <input type="checkbox" <?php if($check_qry==true){?> disabled  <?php }else{?> name="tpa_traker_id[]" value="{{$result->id}}" <?php }?> >-->
                                        <!--</td>-->
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="9"></td>
                                        <td>Total</td>
                                        <td align="right"><strong>{{number_format($totalAmount,2)}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="12" align="center">No Data Found!</td>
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
