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
                                        @include('search_filters.users')
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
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
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>OPID </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> Discount	 </th>
                                        <th nowrap> Approved By	 </th>
                                        <th nowrap> Remarks </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_discount = 0;
                                            foreach($results as $result)
                                            {
                                                $total_discount += $result->total_discount_amt;
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->opid_ipid}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{get_patient_by_patient_code($result->uhid)->first_name.' '.get_patient_by_patient_code($result->uhid)->middle_name.' '.get_patient_by_patient_code($result->uhid)->last_name}}</td>
                                        <td nowrap>{{$result->total_discount_amt}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->remark}}</td>
                                       </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="4"></td>
                                        <td>Total</td>
                                        <td>{{$total_discount}}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                        <table class="" id="example4" style="width:40%; float:right;">
                            <tbody>
                                <tr>
                                    <td>Total Cash</td>
                                    <td>{{$total_cash}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cash Refund</td>
                                    <td>{{$total_cash_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cheque</td>
                                    <td>{{$total_check}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cheque Refund</td>
                                    <td>{{$total_check_refund}}</td>
                                </tr>
                                <tr>
                                    <td>other online transfer</td>
                                    <td>{{$total_online}}</td>
                                </tr>
                                <tr>
                                    <td>other online transfer Refund</td>
                                    <td>{{$total_online_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Card</td>
                                    <td>{{$total_card}}</td>
                                </tr>
                                <tr>
                                    <td>Total Card Refund</td>
                                    <td>{{$total_card_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Received</td>
                                    <td>{{$total_received}}</td>
                                </tr>
                                <tr>
                                    <td>Total Refund</td>
                                    <td>{{$total_refund}}</td>
                                </tr>
                            </tbody>
                        </table>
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
