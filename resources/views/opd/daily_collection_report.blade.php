@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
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
                                        @include('search_filters.from_time_picker')
                                        @include('search_filters.to_date')
                                        @include('search_filters.to_time_picker')
                                    </div>
                                    <div class="form-group row">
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
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="payment_mode">
                                                <option value="">All</option>
                                                <option value="cash" <?php if(@$post_data['payment_mode']=='cash'){echo 'selected';}?> >Cash</option>
                                                <option value="upi" <?php if(@$post_data['payment_mode']=='upi'){echo 'selected';}?> >UPI</option>
                                                <option value="online" <?php if(@$post_data['payment_mode']=='online'){echo 'selected';}?> >Online</option>
                                                <option value="cheque" <?php if(@$post_data['payment_mode']=='cheque'){echo 'selected';}?> >Cheque</option>
                                                <option value="transfer" <?php if(@$post_data['payment_mode']=='transfer'){echo 'selected';}?> >Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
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
                                        <label class="col-lg-6 col-md-6 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <h4>Daily Collection </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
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
                                        <th nowrap> Payment Type </th>
                                        <th nowrap> Card No </th>
                                        <th nowrap> Bank ID </th>
                                        <th nowrap> Referrance No </th>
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
                                            $total_refund = 0; $total_cash_refund=0;
                                            foreach($results as $result)
                                            {
                                                $result->debit = str_replace('-','',$result->debit);
                                                if($result->credit!=0 ||$result->debit!=0){
                                                $billNo = '';
                                                if($result->order_mode=='OPD')
                                                {
                                                    if($result->order_type=='OPD Consultation')
                                                    {
                                                        $consult = DB::table('opd_consultations')->select('op_id','bill_no')->where(['op_id'=>$result->ipid_opid])->first();
                                                        $billNo = $consult->bill_no;
                                                    }
                                                    if($result->order_type=='OPD Service')
                                                    {
                                                        $opdService = DB::table('opd_services')->select('receipt_no','timestamp')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                                        $billNo = $opdService->timestamp;
                                                    }
                                                    if($result->order_type=='OPD Payment')
                                                    {
                                                        $trxn = DB::table('opd_transactions')->select('receipt_no','transaction_id')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                                        $billNo = $consult->bill_no;
                                                        $billNo = $trxn->transaction_id;
                                                    }
                                                }
                                                if($result->order_mode=='IPD')
                                                {
                                                    $consult = DB::table('ipd_consultations')->select('ip_id','appointment_number')->where(['ip_id'=>$result->ipid_opid])->first();
                                                    $billNo = $consult->appointment_number;
                                                }
                                                if($result->order_type!='Counter Submit' && $result->order_type!='Payment Cancellation')
                                                {
                                                    $total_received += $result->credit;
                                                    @$total_refund += ($result->debit=='') ? 0 : $result->debit;

                                                    if($result->order_mode=='IPD')
                                                    {
                                                        $ipd_qry = DB::table('ipd_consultations')->select('ip_id','doctor_id')->where(['ip_id'=>$result->ipid_opid])->first();
                                                        $doctor_code = $ipd_qry->doctor_id;
                                                    }
                                                    if($result->order_mode=='OPD')
                                                    {
                                                        $opd_qry = DB::table('opd_consultations')->select('op_id','doctor_id')->where(['op_id'=>$result->ipid_opid])->first();
                                                        $doctor_code = $opd_qry->doctor_id;
                                                    }
                                                    if($result->payment_mode=='Cash')
                                                    {
                                                        $total_cash += ($result->credit=='') ? 0 : $result->credit;
                                                        $total_cash_refund += ($result->debit=='') ? 0 : $result->debit;
                                                    }
                                                    if($result->payment_mode=='Cheque')
                                                    {
                                                        $total_check += ($result->credit=='') ? 0 : $result->credit;
                                                        $total_check_refund += ($result->debit=='') ? 0 : $result->debit;
                                                    }
                                                    if($result->payment_mode=='UPI')
                                                    {
                                                        $total_upi += ($result->credit=='') ? 0 : $result->credit;
                                                        $total_upi_refund += ($result->debit=='') ? 0 : $result->debit;
                                                    }
                                                    if($result->payment_mode=='Online')
                                                    {
                                                        $total_online += ($result->credit=='') ? 0 : $result->credit;
                                                        $total_online_refund += ($result->debit=='') ? 0 : $result->debit;
                                                        
                                                        if($result->online_payment_type_id==7 || $result->online_payment_type_id==8 || $result->online_payment_type_id==1 || $result->online_payment_type_id==6)
                                                        {
                                                            $total_online_transfer += ($result->credit=='') ? 0 : $result->credit;
                                                            $total_online_transfer_refund += ($result->debit=='') ? 0 : $result->debit;
                                                        }
                                                        if($result->online_payment_type_id==2 || $result->online_payment_type_id==3)
                                                        {
                                                            $total_online_cart += ($result->credit=='') ? 0 : $result->credit;
                                                            $total_online_cart_refund += ($result->debit=='') ? 0 : $result->debit;
                                                        }
                                                        if($result->online_payment_type_id==4 || $result->online_payment_type_id==5 || $result->online_payment_type_id==9 || $result->online_payment_type_id==10 || $result->online_payment_type_id==11)
                                                        {
                                                            $total_online_upi += ($result->credit=='') ? 0 : $result->credit;
                                                            $total_online_upi_refund += ($result->debit=='') ? 0 : $result->debit;
                                                        }
                                                    }
                                                    if($result->payment_mode=='Transfer')
                                                    {
                                                        $total_card += ($result->credit=='') ? 0 : $result->credit;
                                                        $total_card_refund += ($result->debit=='') ? 0 : $result->debit;
                                                    }
                                                    $patient = DB::table('patients')->select('first_name','middle_name','last_name','patient_code')->where('patient_code',$result->uhid)->first();
                                                    $member = DB::table('members')->select('first_name','middle_name','last_name','member_code')->where(['member_code'=>$doctor_code])->first();
                                                    $department = DB::table('hospital_sub_departments')->select('id','name')->where(['id'=>$result->department_id])->first();
                                                    if(substr($result->order_receipt_no, 0, 5)=='UMHMR')
                                                    {
                                                        $receiptNo = $result->order_receipt_no;
                                                    }
                                                    else
                                                    {
                                                        $receiptNo = '';
                                                    }
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name}}</td>
                                        <td nowrap>Dr. {{$member->first_name.' '.$member->middle_name.' '.$member->last_name}}</td> 
                                        <td nowrap>{{$department->name}}</td>
                                        <td nowrap>{{$result->credit}}</td>
                                        <td nowrap>{{$result->debit}}</td>
                                        <td nowrap>{{$receiptNo}}</td>
                                        <td nowrap>{{$result->hosTxnCreatedAt}}</td>
                                        <td nowrap>{{$billNo}}</td>
                                        <td nowrap>{{$result->payment_mode}}</td>
                                        <td nowrap>{{get_payment_type_by_id($result->online_payment_type_id)->name}}</td>
                                        <td nowrap>{{$result->online_card_number}}</td>
                                        <td nowrap>{{get_bank_master_by_id($result->online_bank_id)->name}}</td>
                                        <td nowrap>{{$result->online_reference_no}}</td>
                                        <td nowrap>{{$result->user_name}}</td>
                                        <td nowrap>{{$result->hosTxnRemark}}</td>
                                    </tr>
                                    <?php } } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="6"></td>
                                        <td>{{$total_received}}</td>
                                        <td>{{$total_refund}}</td>
                                        <td></td>
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <h4>Receipt Cancellation </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>ID No </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	 </th>
                                        <!-- <th nowrap> Received </th> -->
                                        <th nowrap> Cancellation Amt </th>
                                        <th nowrap> Rcpt No	</th>
                                        <th nowrap> Rcpt Date </th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Mode </th>
                                        <th nowrap> Payment Type </th>
                                        <th nowrap> Card No </th>
                                        <th nowrap> Bank ID </th>
                                        <th nowrap> Referrance No </th>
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
                                            $total_cancelled_amt=0;
                                            foreach($results as $result)
                                            {
                                                $result->debit = str_replace('-','',$result->debit);
                                                if($result->credit!=0 ||$result->debit!=0){
                                                $billNo = '';
                                                if($result->order_mode=='OPD')
                                                {
                                                    if($result->order_type=='OPD Consultation')
                                                    {
                                                        $consult = DB::table('opd_consultations')->select('op_id','bill_no')->where(['op_id'=>$result->ipid_opid])->first();
                                                        $billNo = $consult->bill_no;
                                                    }
                                                    if($result->order_type=='OPD Service')
                                                    {
                                                        $opdService = DB::table('opd_services')->select('receipt_no','timestamp')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                                        $billNo = $opdService->timestamp;
                                                    }
                                                    if($result->order_type=='OPD Payment')
                                                    {
                                                        $trxn = DB::table('opd_transactions')->select('receipt_no','transaction_id')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                                        $billNo = $consult->bill_no;
                                                        $billNo = $trxn->transaction_id;
                                                    }
                                                }
                                                if($result->order_mode=='IPD')
                                                {
                                                    $consult = DB::table('ipd_consultations')->select('ip_id','appointment_number')->where(['ip_id'=>$result->ipid_opid])->first();
                                                    $billNo = $consult->appointment_number;
                                                }
                                                if($result->order_type=='Payment Cancellation')
                                                {
                                                    $total_received += $result->credit;
                                                    @$total_refund += ($result->debit=='') ? 0 : $result->debit;

                                                    if($result->order_mode=='IPD')
                                                    {
                                                        $ipd_qry = DB::table('ipd_consultations')->select('ip_id','doctor_id')->where(['ip_id'=>$result->ipid_opid])->first();
                                                        $doctor_code = $ipd_qry->doctor_id;
                                                    }
                                                    if($result->order_mode=='OPD')
                                                    {
                                                        $opd_qry = DB::table('opd_consultations')->select('op_id','doctor_id')->where(['op_id'=>$result->ipid_opid])->first();
                                                        $doctor_code = $opd_qry->doctor_id;
                                                    }
                                                    
                                                    $patient = DB::table('patients')->select('first_name','middle_name','last_name','patient_code')->where('patient_code',$result->uhid)->first();
                                                    $member = DB::table('members')->select('first_name','middle_name','last_name','member_code')->where(['member_code'=>$doctor_code])->first();
                                                    $department = DB::table('hospital_sub_departments')->select('id','name')->where(['id'=>$result->department_id])->first();
                                                    if(substr($result->order_receipt_no, 0, 5)=='UMHMR')
                                                    {
                                                        $receiptNo = $result->order_receipt_no;
                                                    }
                                                    else
                                                    {
                                                        $receiptNo = '';
                                                    }

                                                    $total_cancelled_amt += $result->debit;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name}}</td>
                                        <td nowrap>Dr. {{$member->first_name.' '.$member->middle_name.' '.$member->last_name}}</td> 
                                        <td nowrap>{{$department->name}}</td>
                                        <!-- <td nowrap>{{$result->credit}}</td> -->
                                        <td nowrap>{{$result->debit}}</td>
                                        <td nowrap>{{$receiptNo}}</td>
                                        <td nowrap>{{$result->hosTxnCreatedAt}}</td>
                                        <td nowrap>{{$billNo}}</td>
                                        <td nowrap>{{$result->payment_mode}}</td>
                                        <td nowrap>{{get_payment_type_by_id($result->online_payment_type_id)->name}}</td>
                                        <td nowrap>{{$result->online_card_number}}</td>
                                        <td nowrap>{{get_bank_master_by_id($result->online_bank_id)->name}}</td>
                                        <td nowrap>{{$result->online_reference_no}}</td>
                                        <td nowrap>{{$result->user_name}}</td>
                                        <td nowrap>{{$result->hosTxnRemark}}</td>
                                    </tr>
                                    <?php } } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="5"></td>
                                        <td></td>
                                        <td>{{$total_cancelled_amt}}</td>
                                        <td></td>
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br><br>
                            <table style="width:30%; float:right;">
                                <tbody>
                                    <tr>
                                        <td><strong>Total Bill Amount</strong></td>
                                        <td align="right"><strong>{{number_format($total_received)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Total Refund</td>
                                        <td align="right">{{number_format($total_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>Total Collection</td>
                                        <td align="right">{{number_format($total_received - $total_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>Cash Received</td>
                                        <td align="right">{{number_format($total_cash)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>Cash Refund</td>
                                        <td align="right">{{number_format($total_cash_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Net Cash Collection</strong></td>
                                        <td align="right"><strong>{{number_format($total_cash - $total_cash_refund)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Transfer Received</td>
                                        <td align="right">{{number_format($total_online_transfer)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>Transfer Refund</td>
                                        <td align="right">{{number_format($total_online_transfer_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Net Transfer Collection</strong></td>
                                        <td align="right"><strong>{{number_format($total_online_transfer - $total_online_transfer_refund)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Card Received</td>
                                        <td align="right">{{number_format($total_online_cart)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>Card Refund</td>
                                        <td align="right">{{number_format($total_online_cart_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Net Card Collection</strong></td>
                                        <td align="right"><strong>{{number_format(@$total_online_cart - @$total_online_cart_refund)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td>UPI Received</td>
                                        <td align="right">{{number_format($total_upi + $total_online_upi)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td>UPI Refund</td>
                                        <td align="right">{{number_format($total_upi_refund + $total_online_upi_refund)}}.00</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Net UPI Collection</strong></td>
                                        <td align="right"><strong>{{number_format(($total_upi + $total_online_upi) - ($total_upi_refund + $total_online_upi_refund))}}.00</strong></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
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
