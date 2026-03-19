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
                            <form method="post" action="{{url('opd/reports/daily-collection')}}" id="save_grn_purchase_cart" autocomplete="off">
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
                                        <label class="col-lg-2 col-md-2 control-label">Department 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] as $department)
                                            <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	User
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="payment_mode">
                                                <option value="">All</option>
                                                <option value="cash" <?php if(@$post_data['payment_mode']=='cash'){echo 'selected';}?> >Cash</option>
                                                <option value="cheque" <?php if(@$post_data['payment_mode']=='cheque'){echo 'selected';}?> >Cheque</option>
                                                <option value="online" <?php if(@$post_data['payment_mode']=='online'){echo 'selected';}?> >Online</option>
                                                <option value="transfer" <?php if(@$post_data['payment_mode']=='transfer'){echo 'selected';}?> >Transfer</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="module_type">
                                                <option value="">All</option>
                                                <option value="UHID" <?php if(@$post_data['module_type']=='UHID'){echo 'selected';}?> >UHID</option>
                                                <option value="OPD" <?php if(@$post_data['module_type']=='OPD'){echo 'selected';}?> >OPD</option>
                                                <option value="IPD" <?php if(@$post_data['module_type']=='IPD'){echo 'selected';}?> >IPD</option>
                                            </select>
                                        </div>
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>ID No </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> Received </th>
                                        <th nowrap> Refund </th>
                                        <th nowrap> Rcpt No	</th>
                                        <th nowrap> Rcpt Date </th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Mode </th>
                                        <!-- <th nowrap> Online Mode </th> -->
                                        <th nowrap> User</th>
                                        <th nowrap> Remarks	 </th>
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

                                                
                                                if($result['payment_mode'] == 'Cash')
                                                {
                                                    // echo number_format($receive_amount);
                                                    // echo number_format($result['debit_amount'],2);
                                                    $totalCashPayment += $receive_amount;
                                                    $totalCashRefund += $result['debit_amount'];
                                                }
                                                if($result['payment_mode']=='Cheque')
                                                {
                                                    // echo number_format($receive_amount,2);
                                                    // echo number_format($result['debit_amount'],2);
                                                    $totalChequeRefund += $result['debit_amount'];
                                                    $totalChequePayment += $receive_amount;
                                                }
                                                if($result['payment_mode']=='Online')
                                                {
                                                    // echo number_format($receive_amount,2);
                                                    // echo number_format($result['debit_amount'],2);
                                                    $totalOnlineRefund += $result['debit_amount'];
                                                    $totalOnlinePayment += $receive_amount;
                                                }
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
                                        <td nowrap>{{get_hospital_sub_department_by_id($result['department_id'])->name}}</td>
                                        <td nowrap><span style="float:right">{{number_format($receive_amount,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result['debit_amount'],2)}}</span></td>
                                        <td nowrap>{{$result['receipt_no']}}</td>
                                        <td nowrap>{{substr_replace($result['created_at']," ",19)}}</td>
                                        <td nowrap>{{$result['timestamp']}}</td>
                                        <td nowrap>{{$result['payment_mode']}}</td>
                                        <td nowrap>{{$result['created_by_name'].''.$result['user_name']}}</td>
                                        <td nowrap>{{$result['remarks']}}</td>
                                        
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="6"></td>
                                        <td><span style="float:right">{{number_format($total_received,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($total_refund,2)}}</span></td>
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
                                ?>
                                {{number_format($total_received,2)}}/-</strong>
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
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Net Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(($total_received - $totalRefundAmt),2)}}/-</strong>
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
