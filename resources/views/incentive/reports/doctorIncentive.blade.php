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
                                        @if($type=='monthYear')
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

                                        @else
                                            @include('search_filters.from_date')
                                            @include('search_filters.to_date')
                                        @endif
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

                                        <th nowrap>Total Bill	</th>
                                        <th nowrap> TDS Amt.	</th>
                                        <th nowrap> Write Off	</th>
                                        <th nowrap> Refund	 </th>
                                        <th nowrap> Hospital Amount	 </th>
                                        <th nowrap> Hospital Discount	 </th>
                                        <th nowrap> Pharmacy Amount </th>
                                        <th nowrap> Pharmacy Discount </th>
                                        <th nowrap> Implant Amount	</th>
                                        <th nowrap> Implant Discount	</th>
                                        <th nowrap> Due Amount	</th>
                                        <th nowrap> Net Collection </th>
                                        <th nowrap> Net Incentive </th>
                                        <th nowrap> Personal Incentive </th>
                                        <th nowrap> Inter Department </th>
                                        <th nowrap> Total Incentive </th>
                                        <th nowrap> Settle Admitted Incentive </th>
                                        <th nowrap> Settle Personal Incentive </th>
                                        <th nowrap> Settle InterDepartment Incentive </th>
                                        <th nowrap> Total Personal Incentive </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Create At	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $total_paid_amt += $result->total_paid_amt;
                                                $total_tds_amount += $result->total_tds_amount;
                                                $total_refund_amount += $result->total_refund_amount;
                                                $total_hospital_amt += $result->total_hospital_amt;
                                                $total_hospital_discount += $result->total_hospital_discount;
                                                $total_pharmacy_amt += $result->total_pharmacy_amt;
                                                $total_pharmacy_discount += $result->total_pharmacy_discount;
                                                $total_implant_amt += $result->total_implant_amt;
                                                $total_implant_discount += $result->total_implant_discount;
                                                $total_due_amt += $result->total_due_amt;
                                                $total_commission_amount += $result->total_commission_amount;
                                                $total_free_patient_commission_amt += $result->total_free_patient_commission_amt;
                                                $total_other_commission_amount += $result->other_commission_amount;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            <a target="_blank" href="{{url('incentive/transaction/'.$result->uid.'/doctor-incentive-invoice/'.$result->time_stamps)}}">{{$result->receipt_no}}</a>
                                        </td>
                                        <td nowrap>{{$result->doctor_name}}</td>
                                        <td nowrap align="right"><strong>{{round($result->total_bill)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_tds_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_write_off)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_refund_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_hospital_amt)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_hospital_discount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_pharmacy_amt)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_pharmacy_discount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_implant_amt)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_implant_discount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_due_amt)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_net_collection)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->net_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_personal_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_inter_department_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->total_settle_incentive - $result->total_ot_incentive_share_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_admitted_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_personal_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_inter_department_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($result->settle_personal_incentive)}}.00</strong></td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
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
                        <!-- <div class="form-group row">
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Hospital Bill
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_hospital_amt - $total_hospital_discount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Pharmacy Bill
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_pharmacy_amt - $total_pharmacy_discount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Implant Bill
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_implant_amt - $total_implant_discount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Total Bill
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format(($total_hospital_amt + $total_pharmacy_amt + $total_implant_amt) - ($total_hospital_discount + $total_pharmacy_discount + $total_implant_discount))}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Paid Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_paid_amt)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                TDS Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_tds_amount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Refund Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_refund_amount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                OutStanding
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_due_amt)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Net Collection Amt
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_patient_total_charge_for_incentive)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Net Incentive Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">
                                    {{number_format($total_commission_amount)}}.00
                                </strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Net Janhit Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_free_patient_commission_amt - $total_other_commission_amount)}}.00</strong>
                            </div>
                            <label class="col-lg-8 col-md-8 control-label">	  </label>
                            <div class="col-lg-2 col-md-2">
                                Total Incentive Amount
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <strong style="float:right;">{{number_format($total_commission_amount + ($total_free_patient_commission_amt - $total_other_commission_amount))}}.00</strong>
                            </div>
                        </div> -->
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
