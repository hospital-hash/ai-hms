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
                            <form method="post" action="{{url('opd/reports/daily-account-statment')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <h4>Hospital Collection </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> UHID	</th>
                                        <th nowrap> ID No </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Mode </th>
                                        <th nowrap> Cash	</th>
                                        <th nowrap> Cash Refund </th>
                                        <th nowrap> Check	</th>
                                        <th nowrap> Check Refund	</th>
                                        <th nowrap> Online Trxn </th>
                                        <th nowrap> Online Refund </th>
                                        <!-- <th nowrap> User</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_cash = 0; $total_cash_refund = 0; $total_check = 0; $total_check_refund = 0; $total_online = 0; $total_online_refund = 0; $total_card=0; $total_card_refund = 0; $total_received = 0;
                                            $total_refund = 0; $receive_amount = 0;

                                            foreach($results as $result)
                                            {
                                                ##########   get all receive amount
                                                if($result['paid_amount'])
                                                {
                                                    $receive_amount = $result['paid_amount'];
                                                }
                                                if($result['paid_amt'])
                                                {
                                                    $receive_amount = $result['paid_amt'];
                                                }
                                                if($result['credit_amount'])
                                                {
                                                    $receive_amount = $result['credit_amount'];
                                                }
                                                
                                                $total_received += $receive_amount;
                                                @$total_refund += $result['debit_amount'];
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result['member_code'].' '.$result['uhid']}}</td>
                                        <td nowrap>{{$result['op_id'].' '.$result['opid'].' '.$result['ipid']}}</td>
                                        <td nowrap>
                                            {{get_patient_by_patient_code($result['member_code'])->first_name.' '.get_patient_by_patient_code($result['member_code'])->middle_name.' '.get_patient_by_patient_code($result['member_code'])->last_name}}
                                            {{get_patient_by_patient_code($result['uhid'])->first_name.' '.get_patient_by_patient_code($result['uhid'])->middle_name.' '.get_patient_by_patient_code($result['uhid'])->last_name}}
                                        </td>
                                        <td nowrap>
                                            {{get_member_by_code($result['doctor_id'])->first_name.' '.get_member_by_code($result['doctor_id'])->middle_name.' '.get_member_by_code($result['doctor_id'])->last_name}}
                                        </td> 
                                        <td nowrap>{{$result['payment_mode']}}</td>
                                        <td nowrap>
                                            <span style="float:right">
                                                <?php 
                                                    if($result['payment_mode'] == 'Cash')
                                                    {
                                                        echo number_format($receive_amount);
                                                        $totalCashPayment += $receive_amount;

                                                    }
                                                ?>
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($result['payment_mode'] == 'Cash')
                                                {
                                                    echo number_format($result['debit_amount'],2);
                                                    $totalCashRefund += $result['debit_amount'];

                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($result['payment_mode']=='Cheque')
                                                {
                                                    echo number_format($receive_amount,2);
                                                    $totalChequePayment += $receive_amount;
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($result['payment_mode']=='Cheque')
                                                {
                                                    echo number_format($result['debit_amount'],2);
                                                    $totalChequeRefund += $result['debit_amount'];
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($result['payment_mode']=='Online')
                                                {
                                                    echo number_format($receive_amount,2);
                                                    $totalOnlinePayment += $receive_amount;
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($result['payment_mode']=='Online')
                                                {
                                                    echo number_format($result['debit_amount'],2);
                                                    $totalOnlineRefund += $result['debit_amount'];
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="6"></td>
                                        <td><span style="float:right">{{number_format($totalCashPayment,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalCashRefund,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalChequePayment,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalChequeRefund,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalOnlinePayment,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalOnlineRefund,2)}}</span></td>
                                        
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            <h4>Hospital Expense</h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Expense Head	</th>
                                        <th nowrap> Narrations </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> Mode </th>
                                        <th nowrap> Cash	</th>
                                        <th nowrap> Check	</th>
                                        <th nowrap> Online Trxn </th>
                                        <th nowrap> User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['expense_trxn'] )>0)
                                        {
                                            foreach($page_data['expense_trxn'] as $expense)
                                            {
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$expense['expense_head_name']}}</td>
                                        <td nowrap>{{$expense['narration']}}</td>
                                        <td nowrap>{{$expense['date']}}</td>
                                        <td nowrap>{{$expense['payment_mode']}}</td>
                                        <td nowrap>
                                            <span style="float:right">
                                                <?php 
                                                    if($expense['payment_mode'] == 'Cash')
                                                    {
                                                        echo number_format($expense['amount'],2);
                                                        $totalCashExp += $expense['amount']; 
                                                    }
                                                ?>
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($expense['payment_mode']=='Cheque')
                                                {
                                                    echo number_format($expense['amount'],2);
                                                    $totalChequeExp += $expense['amount']; 
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($expense['payment_mode']=='Online')
                                                {
                                                    echo number_format($expense['amount'],2);
                                                    $totalOnlineExp += $expense['amount']; 
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td>{{$expense['created_by_name']}}</td>
                                        
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="4"></td>
                                        <td>Total</td>
                                        <td><span style="float:right">{{number_format($totalCashExp,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalChequeExp,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalOnlineExp,2)}}</span></td>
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
                        <br><br>
                        <div class="row">
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cash :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalCashPayment,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cash Refund	:</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalCashRefund,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cheque :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalChequePayment,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cheque Refund	 :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalChequeRefund,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">other online transfer :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalOnlinePayment,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">other online transfer Refund :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalOnlineRefund,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Card	 :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">0.00/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Card Refund :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">0.00/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Received	 :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">
                                <?php 
                                    $totalReceiveAmt = $totalCashPayment + $totalChequePayment + $totalOnlinePayment;
                                    $totalRefundAmt = $totalCashRefund + $totalChequeRefund + $totalOnlineRefund;
                                    $totalExpense = $totalCashExp + $totalChequeExp + $totalOnlineExp;
                                ?>
                                {{number_format($totalReceiveAmt,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Refund	 :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(@$totalRefundAmt,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Expense	 :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(@$totalExpense,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Net Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(($totalReceiveAmt - ($totalRefundAmt + $totalExpense)),2)}}/-</strong>
                                </div>
                            </div>
                            
                        </div>
                        <?php }?>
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
