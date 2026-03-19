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
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <small style="color:red">date comming form discharge date</small>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            <?php if($post_data){?>
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        foreach($post_data as $key => $data){
                                            if($key!='_token' && $data!=''){
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$data}}" readonly>
                                    </div> 
                                        <?php } } ?>
                                </div>
                            </div>
                            <?php }?>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Company	 </th>
                                        <th nowrap>Total Patient </th>
                                        <th nowrap>Total Billing</th>
                                        <th nowrap>Total Discount</th>
                                        <th nowrap>Total Receive</th>
                                        <th nowrap>Total OutStanding</th>
                                        <th nowrap>Total Write Off	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                        foreach($page_data['results'] as $result){
                                            $total_patient += $result['total_patient'];
                                            $total_bill += $result['total_bill'];
                                            $total_discount += $result['total_discount'];
                                            $total_paid += $result['total_paid'];
                                            $total_out_standing += $result['total_out_standing'];
                                            $total_write_off += $result['total_write_off'];

                                    ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>{{$result['company']}}</td>
                                      <td nowrap>{{$result['total_patient']}}</td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_bill'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_discount'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_paid'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_out_standing'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_write_off'],2)}}</strong></td>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="1"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($total_patient,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_bill,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_discount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_paid,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_out_standing,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_write_off,2)}}</span></td>
                                    </tr>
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
