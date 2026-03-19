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
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.company')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.payment_mode')
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Company Name </th>
                                        <th nowrap>Submit Number</th>
                                        <th nowrap>Module ID </th>
                                        <th nowrap> Settlement</th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Payment Mode</th>
                                        <th nowrap> Bank Name</th>
                                        <th nowrap> Ref No/ UPI No</th>
                                        <th nowrap> Cheque Date	</th>
                                        <th nowrap> Online Mode</th>
                                        <th nowrap> Card No	 </th>
                                        <th nowrap> Submission Amt </th>
                                        <th nowrap> Paid Amt</th>
                                        <th nowrap> TDS</th>
                                        <th nowrap> Total Deduction	</th>
                                        <th nowrap> Created By	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            $claim_amt = 0; $hospital_paid=0; $hospital_ded=0; $pharmacy_paid=0; $pharmacy_ded =0;
                                            foreach(@$results as $result)
                                            {
                                                $tracker = DB::table('mediclaim_tpa_trackers')->select('tracker_no','estimate_amount')->where(['id'=>$result->tracker_id])->first();
                                                $claim_amt += $tracker->estimate_amount;
                                                $hospital_paid += $result->hospital_paid;
                                                $hospital_ded += $result->hospital_deducation;
                                                $pharmacy_paid += $result->pharmacy_paid;
                                                $pharmacy_ded += $result->pharmacy_deducation;
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap>{{$result->bifercation_no}}</td>
                                        <!-- <td nowrap>{{$result->uhid}}</td> -->
                                        <td nowrap>{{$result->opid_ipid}}</td>
                                        <td nowrap>
                                            {{get_patient_selected_row_by_patient_code($result->uhid)->first_name}}
                                            {{get_patient_selected_row_by_patient_code($result->uhid)->middle_name}}
                                            {{get_patient_selected_row_by_patient_code($result->uhid)->last_name}}
                                        </td>
                                        
                                        <td nowrap>{{$tracker->tracker_no}}</td>
                                        <!-- <td nowrap>{{$result->payment_mode}}</td> -->
                                        <td nowrap>{{get_bank_master_by_id($result->bank_id)->name}}</td>
                                        <td nowrap>{{$result->upi_number}}</td>
                                        <td nowrap>{{$result->cheque_date}}</td>
                                        <td nowrap>{{$result->online_payment_type_id}}</td>
                                        <td nowrap>{{$result->online_card_number}}</td>
                                        <td nowrap><strong style="float:right">{{$tracker->estimate_amount}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$result->hospital_paid}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$result->hospital_deducation}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$result->pharmacy_paid}}.00</strong></td>
                                        <td nowrap><strong style="float:right">{{$result->pharmacy_deducation}}.00</strong></td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="11"></td>
                                        
                                        <td>Total</td>
                                        <td><span class="td_align_right">{{@$claim_amt}}.00</span></td>
                                        <td><span class="td_align_right">{{round($hospital_paid)}}.00</span></td>
                                        <td><span class="td_align_right">{{round($hospital_ded)}}.00</span></td>
                                        <td><span class="td_align_right">{{round($pharmacy_paid)}}.00</span></td>
                                        <td><span class="td_align_right">{{round($pharmacy_ded)}}.00</span></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="8" align="center">No Data Found!</td>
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
