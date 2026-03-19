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
                            <form method="post" action="{{url($page_data['page_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Month</label>
                                            <div class="col-lg-2 col-md-2">
                                                <select class="form-control" required name="month" id="incentiveMonth">
                                                    <option value="">All</option>
                                                    <?php
                                                    // Array of months
                                                    $months = array(
                                                        'January', 'February', 'March', 'April', 'May', 'June', 
                                                        'July', 'August', 'September', 'October', 'November', 'December'
                                                    );
                                                    
                                                    // Loop through the months array
                                                    foreach ($months as $index => $month) {
                                                        $monthValue = sprintf('%02d', $index + 1);
                                                        $selected = ($monthValue==$post_data['month']) ? 'selected' : '';
                                                        echo "<option value='".$monthValue."' $selected>$month</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <label class="col-lg-2 col-md-2 control-label">Years</label>
                                            <div class="col-lg-2 col-md-2">
                                                <select class="form-control" required name="year" id="incentiveYear">
                                                    <option value="">All</option>
                                                    <?php
                                                    // Array of months
                                                    $years = array(
                                                        '2020', '2021', '2022', '2023', '2024', '2025', 
                                                        '2026','2027','2028','2029'
                                                    );
                                                    // Loop through the months array
                                                    foreach ($years as $index => $year) {
                                                        $selected = ($year==$post_data['year']) ? 'selected' : '';
                                                        echo "<option value='".$year."' $selected>$year</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        @include('search_filters.doctors_with_input')
                                    </div>
                                    <div class="form-group row">
                                        <!-- @include('search_filters.hospital_sub_departments') -->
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
                                        <th nowrap> Net Incentive Paid Amt </th>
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
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $net_incentive_amount = $result->total_commission_amount + $result->settle_incentive_commission_amount;
                                                $tds_amount_on_net_incentive = ($net_incentive_amount * $result->tds_percent) /100;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            {{$result->bill_no}}
                                        </td>
                                        <td nowrap>{{$result->doctor_name}}</td>
                                        <td nowrap align="right"><strong>{{round($result->total_incentive_commission_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_incentive_commission_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($tds_amount_on_net_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_incentive_commission_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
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
                                    <!-- <tr>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">Incentive Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($net_incentive_amount)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">TDS Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($tds_amount_on_net_incentive)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">Total Incentive Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($net_incentive_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
                                    </tr> -->
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="13" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <br>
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
