@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Doctor</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="get_doctor_by_doctor_name" id="get_doctor_by_doctor_name" data-source="account" value="{{@$page_data['row']->doctor_name}}" class="form-control get_doctor_by_doctor_name" autocomplete="off">
                                            <input type="hidden" name="doctor_id" class="doctor_id" value="{{@$page_data['row']->doctor_id}}">
                                            <div class="doctor_list"></div>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Order Number</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="order_number"  id="order_number" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    foreach($page_data['results'] as $result){
                                                ?>
                                                <option value="{{url('account/transaction/'.$result->uid.'/incentive-doctor-payment/'.$result->id)}}" <?php if(@$page_data['row']->id==$result->id){echo 'selected';}?> >{{$result->receipt_no}}</option>
                                                <?php  } ?>
                                            </select>
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control" value="{{$page_data['row']->created_at}}">
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                        @if($page_data['row'])
                        <!-- <form method="post" action="{{url('account/transaction/'.$page_data['row']->uid.'/store-incentive-doctor-payment/'.$page_data['row']->id)}}" class="submit_form" autocomplete="off"> -->
                        <form method="post" action="{{url('account/transaction/'.$page_data['row']->uid.'/incentive-doctor-payment/'.$page_data['row']->time_stamps)}}" class="submit_form" autocomplete="off">
                            @csrf
                        <div class="table-scrollable" id="sale_print_receipt">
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
                                        <!-- <th nowrap>Order No </th>
                                        <th nowrap>Doctor </th>
                                        <th nowrap>Net Bill </th>
                                        <th nowrap>Incentive Amt </th>
                                        <th nowrap>Incentive % </th>
                                        <th nowrap>Write off Amt </th>
                                        <th nowrap>Implt Amt </th>
                                        <th nowrap>Net Bill After Ded </th>
                                        <th nowrap>Incentive After Ded </th>
                                        <th nowrap>Paid Incentive </th> -->
                                        <th nowrap>Month/Year    </th>
                                        <th nowrap>Original Share    </th>
                                        <th nowrap>Deductions (writeoff) </th>
                                        <th nowrap>Operative Share </th>
                                        {{-- <th nowrap>Net Share </th>                                       --}}
                                        <th nowrap>Payable Incentive </th>
                                        <th nowrap>TDS % </th>
                                        <th nowrap>Net Payment </th>
                                        <th nowrap>Pending payment </th>
                                        <th nowrap>User</th>
                                        <th nowrap>Created At</th>
                                        <!-- <th nowrap>Action</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                    $incentivePercent = ($page_data['row']->total_bill != 0) ? round($page_data['row']->total_incentive / $page_data['row']->total_bill, 2) : 0;
                                    @endphp

                                    

                                    <tr>
                                        <td nowrap>1

                                        @foreach($page_data['patientIncentive'] as $cart)
                                            <input type="hidden" name="ipid_opid[]" value="{{$cart['ipid_opid']}}">
                                            <input type="hidden" name="cartUuid[]" value="{{$cart['uid']}}"> 
                                        @endforeach
                                        
                                        </td>
                                        @php
                                            $monthName = '';
                                            if ($date = \DateTime::createFromFormat('!m', $page_data['row']->month)) {
                                                $monthName = $date->format('F');
                                            }
                                            $settleJanhitAmount =
                                                ($page_data['row']->other_commission_amount > 0)
                                                    ? round($page_data['row']->other_commission_amount)
                                                    : round($page_data['total_free_patient_total_charge_for_incentive']);
                                        @endphp
                                        <td nowrap>{{ $monthName }}/ {{$page_data['row']->year}} {{$settleJanhitAmount}}</td>
                                        <!-- <td nowrap>{{$page_data['row']->receipt_no}}</td>
                                        <td nowrap>{{$page_data['row']->doctor_name}}</td>
                                        <td nowrap>{{round($page_data['row']->total_bill)}}.00</td>
                                        <td nowrap>{{round($page_data['row']->total_incentive)}}.00</td>
                                        <td nowrap>{{$incentivePercent}}</td>
                                        <td nowrap>{{round($page_data['row']->total_write_off)}}.00</td>
                                        <td nowrap>{{round($page_data['row']->total_implant_amt)}}.00</td>
                                        <td nowrap>{{round($page_data['row']->total_bill - $page_data['row']->total_write_off)}}.00</td>
                                        <td nowrap>{{round($page_data['row']->total_net_collection * $incentivePercent)}}.00</td>
                                        <td nowrap>{{round($page_data['row']->account_total_incentive)}}.00</td> -->
                                        <!-- old condition modify by sandeep pandey -->
                                        <!-- <td nowrap>{{round($page_data['row']->total_commission_amount)}}.00</td> -->
                                         @php $generalPatientShare = $page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive; 
                                         $generalPatientShare = max(0, $generalPatientShare);
                                         @endphp
                                        <td nowrap>
                                        {{round($generalPatientShare + $page_data['totalOperativeShare'] + $settleJanhitAmount + $page_data['totalPersonalIncAmount'] + $page_data['totalInterDeptIncAmount'])}}.00  
                                           <span style="display:none">
                                            - {{$generalPatientShare}}
                                            - {{$page_data['totalOperativeShare']}}
                                            - {{$settleJanhitAmount}}
                                            - {{$page_data['totalPersonalIncAmount']}}
                                            - {{$page_data['totalInterDeptIncAmount']}}
                                                    </span>

                                        </td>
                                        <td nowrap>{{round($page_data['total_write_of_amount'])}}.00</td>
                                        <td nowrap>{{round($page_data['totalOperativeShare'])}}.00</td>
                                        {{-- <td nowrap>{{ round(max(0, $page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive)) }}.00</td> --}}
                                        <td nowrap>{{round($page_data['netShareAmount'] + $settleJanhitAmount - $page_data['total_free_patient_total_charge_for_incentive'])}}.00</td>
                                        <td nowrap>
                                            <input type="hidden" id="total_commission_amount" value="{{round($page_data['netShareAmount'] + $settleJanhitAmount - $page_data['total_free_patient_total_charge_for_incentive'])}}">
                                            <input type="text" name="incentive_tds_percent" id="incentive_tds_percent" style="width:100px" class="form-control allow_only_mobile_number">
                                        </td>
                                        <td nowrap>
                                            <input type="text" name="net_incentive_amount" id="net_incentive_amount" readonly style="width:100px" class="form-control" value="{{round($page_data['netShareAmount'] + $settleJanhitAmount - $page_data['total_free_patient_total_charge_for_incentive'])}}.00">
                                        </td>
                                        <td nowrap>{{ round(max(0, $page_data['row']->total_commission_amount - $page_data['row']->account_total_incentive)) }}.00</td>
                                        <td nowrap>{{$page_data['row']->created_by_name}}</td>
                                        <td nowrap>{{$page_data['row']->created_at}}</td>
                                        <!-- <td nowrap> -->
                                            <!-- <a target="_blank" class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('incentive/transaction/'.$page_data['row']->uid.'/account-incentive-voucher')}}">Print</a> -->
                                            <!-- <a target="_blank"  class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('account/transaction/'.$page_data['row']->uid.'/account-incentive-doctor-payment-invoice/'.$page_data['row']->id)}}">Print</a> -->
                                        <!-- </td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="row">
                            <div class="form-group row">
                                @include('modules.paymentMode')
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label"></label>
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                        </from>
                        @endif()
                    </div>
                </div>
                <!-- <div class="card-body ">
                    <div class="card-body " id="bar-parent5">
                        <form method="post" action="{{url('account/reports/incentive-doctor-payment')}}" autocomplete="off">
                            @csrf
                            <input type="hidden" name="search_from" value="transaction">
                            <div class="row">
                                <div class="form-group row">
                                
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-10 col-md-10 control-label">	  </label>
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
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <table class="table table-striped table-hover full-width"  id="excel_export_data">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No	 </th>
                                    <th nowrap>Order No	</th>
                                    <th nowrap>Doctor Name </th>
                                    <th nowrap> Total Incentive </th>
                                    <th nowrap> Settle Incentive </th>
                                    <th nowrap> TDS Amt.	</th>
                                    <th nowrap> Net Incentive Amt </th>
                                    <th nowrap> Payment Mode </th>
                                    <th nowrap> Bank Name </th>
                                    <th nowrap> Check Date </th>
                                    <th nowrap> Check No. </th>
                                    <th nowrap> User </th>
                                    <th nowrap> Create At	</th>
                                    <th nowrap> Action	</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if($results)
                                    {
                                        foreach($results as $result)
                                        {
                                            $settle_incentive_amount = $result->settle_incentive_commission_amount;
                                            $tds_amount_on_settle_incentive = ($settle_incentive_amount * $result->tds_percent) /100;
                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>
                                        {{$result->bill_no}}
                                    </td>
                                    <td nowrap>{{$result->doctor_name}}</td>
                                    <td nowrap align="right"><strong>{{round($result->total_incentive_commission_amount)}}.00</strong></td>
                                    <td nowrap align="right"><strong>{{round($result->settle_incentive_commission_amount)}}.00</strong></td>
                                    <td nowrap align="right"><strong>{{round($tds_amount_on_settle_incentive)}}.00</strong></td>
                                    <td nowrap align="right"><strong>{{round($result->settle_incentive_commission_amount - $tds_amount_on_settle_incentive)}}.00</strong></td>
                                    <td nowrap >{{$result->payment_mode}}</td>
                                    <td nowrap >{{get_bank_master_by_id($result->bank_id)->name}}</td>
                                    <td nowrap >{{$result->cheque_date}}</td>
                                    <td nowrap >{{$result->check_number}}</td>
                                    <td nowrap>{{$result->payment_by_name}}</td>
                                    <td nowrap>{{$result->payment_date}}</td>
                                    <td>
                                        <a target="_blank"  class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('account/transaction/'.$result->uid.'/account-incentive-doctor-payment-invoice/'.$result->id)}}">Print</a>
                                    </td>
                                </tr>
                                <?php } ?>
                                <?php }else{?>
                                <tr>
                                    <td colspan="13" align="center">No Data Found!</td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    <br>
                </div> -->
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
