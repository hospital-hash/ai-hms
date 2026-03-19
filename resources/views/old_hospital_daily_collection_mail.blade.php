<?php 
    error_reporting(0);
    $yesterday =  date('Y-m-d', strtotime("-1 days"));
    $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
    $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
    $results =  DB::table('hospital_transactions')
                ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','online_payment_type_id','online_card_number','online_bank_id','online_reference_no')
                ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])
                ->where(['patients.patient_type'=>'internal'])
                ->whereIn('hospital_transactions.status',[0,1])
                ->orderBy('hospital_transactions.order_receipt_no','ASC')->get();     
?>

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
                $total_refund = 0;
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
                    if($result->order_type!='Counter Submit')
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
                        if($result->payment_mode=='Online')
                        {
                            $total_online += ($result->credit=='') ? 0 : $result->credit;
                            $total_online_refund += ($result->debit=='') ? 0 : $result->debit;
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
<br><br>
<table style="width:30%; float:right;">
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
            <td>{{$total_received - $total_refund}}</td>
        </tr>
        <tr>
            <td>Total Refund</td>
            <td>{{$total_refund}}</td>
        </tr>
        <!-- <tr>
            <td>Net Collection</td>
            <td>{{round(@$net_amt - @$return_net_amt,2)}}</td>
        </tr> -->
        
    </tbody>
</table>