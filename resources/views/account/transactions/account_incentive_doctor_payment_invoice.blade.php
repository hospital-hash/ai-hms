
<?php error_reporting(0);?>
    <hr>
        <h3 style="text-align:center">Doctor Share</h3>
    <hr>
    <table style=" width:100%;">
        <tbody>        
        <tr>
                <td width="20%" ><strong>Receipt No</strong><td>
                <td width="30%" >: {{$page_data['row']->bill_no}}<td>
                <td width="20%" ><strong>Month/ Year</strong><td>
                <td width="30%" >: 
                    {{ \Carbon\Carbon::createFromDate(
                        $page_data['row']->incentiveDoctorIncentive->year,
                        $page_data['row']->incentiveDoctorIncentive->month,
                        1
                    )->format('F / Y') }}

                <td>
            </tr>
             <tr>
                <td width="20%" ><strong>Doctor</strong><td>
                <td width="30%" >: {{$page_data['row']->doctor_name}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{$page_data['row']->created_at}}<td>
            </tr>
            {{--
            <tr>
                <td width="20%" ><strong>Cheque Date</strong><td>
                <td width="30%" >: {{$page_data['row']->cheque_date}}<td>
                <td width="20%" ><strong>Cheque No</strong><td>
                <td width="30%" >: {{$page_data['row']->check_number}}<td>
            </tr> --}}
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td style="border-right: 1px solid; border-left: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>Sr. No.</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>UHID</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>IPID</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>Patient</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>DOA</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid; border-top: 1px solid;"><strong>DOD</strong></td>
            
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Company</strong></td> -->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Doctor</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Department</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Hospi Amt</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Phar Amt	</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Implt Amt</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Incentive Amt</strong></td>-->
        </tr>
        <?php 
            foreach(@$page_data['row']['incentiveDoctorIncentiveCarts'] as $result){
                if($result->status==3 && $result->account_incentive_doctor_payment_id==$page_data['row']->id){
                $total_hospital_amount += $result->ipd_hospital_amt;
                $total_pharmacy_amount += $result->ipd_pharmacy_amt;
                $total_implant_amount += $result->ipd_implant_amt;
                $total_commission_amount += $result->total_commission_amount;
                
        ?>
        <tr>
            <td style="border-right: 1px solid;  border-left: 1px solid; border-bottom: 2px solid;">{{++$i}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->uhid}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->ipid_opid}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{@$result->patient_name}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{get_ipd_consultation_row_by_ipid($result->ipid_opid)->created_at}}</td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;">{{date("Y-m-d H:i:s",get_ipd_consultation_row_by_ipid($result->ipid_opid)->update_timestamp)}}</td>
        </tr>
        <?php  } }?>
        <tr>
            <td style="border-right: 1px solid; border-left: 1px solid; border-bottom: 1px solid;" colspan="7" align="right"></td>
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{round($total_hospital_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{round($total_pharmacy_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{round($total_implant_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{round($total_commission_amount)}}.00</td>-->
            
        </tr>
        
    </table>
    <br><?php //echo "<pre>"; print_r($page_data['row']);?>
    <table style=" width:30%; float:right;">
        <!--<tr>-->
        <!--    <td>Hospital Bill</td>-->
        <!--    <td align="right"><strong>{{number_format($page_data['row']->total_hospital_amt,2)}}</strong></td>-->
        <!--</tr>-->
        <!--<tr>-->
        <!--    <td>Pharmacy Bill</td>-->
        <!--    <td align="right"><strong>{{number_format($page_data['row']->total_pharmacy_amt,2)}}</strong></td>-->
        <!--</tr>-->
        <!--<tr>-->
        <!--    <td>Implant Bill</td>-->
        <!--    <td align="right"><strong>{{number_format($page_data['row']->total_implant_amt,2)}}</strong></td>-->
        <!--</tr>-->
        <!--<tr>-->
        <!--    <td>Total Bill</td>-->
        <!--    <td align="right"><strong>{{number_format(($page_data['row']->total_hospital_amt + $page_data['row']->total_pharmacy_amt + $page_data['row']->total_implant_amt),2)}}</strong></td>-->
        <!--</tr>-->
        <!-- <tr>
            <td>Paid Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_paid_amt,2)}}</strong></td>
        </tr> -->
        <!--<tr>-->
        <!--    <td>TDS Amount</td>-->
        <!--    <td align="right"><strong>{{number_format($page_data['row']->total_tds_amount,2)}}</strong></td>-->
        <!--</tr>-->
        <!-- <tr>
            <td>Refund Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_refund_amount,2)}}</strong></td>
        </tr> -->
        <!-- <tr>
            <td>OutStanding</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_due_amt,2)}}</strong></td>
        </tr> -->
        <!--<tr>-->
        <!--    <td>Net Collection Amt</td>-->
        <!--    <td align="right"><strong>{{number_format($page_data['row']->total_due_amt,2)}}</strong></td>-->
        <!--</tr>-->
        <?php $tdsAmt = ($page_data['row']->settle_incentive_commission_amount * $page_data['row']->tds_percent)/100;?>
        <tr>
            <td>Total Share Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_incentive_commission_amount + $page_data['row']->total_free_patient_commission_amt + $page_data['row']->other_commission_amount + $page_data['row']->total_personal_incentive_amount + $page_data['row']->total_inter_department_incentive_amount + $page_data['row']->total_operative_incentive_amount)}}.00</strong></td>
        </tr>
        <tr>
            <td>Settle Share Amount</td>
            <td align="right"><strong>{{number_format(($page_data['row']->settle_incentive_commission_amount))}}.00</strong></td>
        </tr>
        <tr>
            <td>TDS</td>
            <td align="right"><strong>{{number_format(($tdsAmt))}}.00</strong></td>
        </tr>
        <tr>
            <!-- <td>Final Incentive Amount</td> -->
             <td>Cheque Amount</td>
            <td align="right"><strong>{{number_format(($page_data['row']->settle_incentive_commission_amount - $tdsAmt))}}.00</strong></td>
        </tr>
    </table>
