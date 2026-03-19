
<?php error_reporting(0);?>
    <table style=" width:100%;">
        <tbody>        
            <tr>
                <td width="20%" ><strong>Order No</strong><td>
                <td width="30%" >: {{$page_data['row']->receipt_no}}<td>
                <td width="20%" ><strong>Date</strong><td>
                <td width="30%" >: {{$page_data['row']->created_at}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Doctor</strong><td>
                <td width="30%" >: {{$page_data['row']->doctor_name}}<td>
                <td width="20%" ><strong>Department</strong><td>
                <td width="30%" >: {{$page_data['row']->department_name}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Month of Incentive</strong><td>
                <td width="30%" >: {{ \DateTime::createFromFormat('!m', $page_data['row']->month)->format('M') }}/ {{$page_data['row']->year}} <td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>UHID</strong> </td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>IPID</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Patient</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>DOA</strong></td>
            <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>DOD</strong></td>
            
            <!-- <td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Company</strong></td> -->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Doctor</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Department</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Hospi Amt</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Phar Amt	</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Implt Amt</strong></td>-->
            <!--<td style="border-right: 1px solid; border-bottom: 2px solid;"><strong>Incentive Amt</strong></td>-->
        </tr>
        <?php 
            $totalShareOperativeShare = $totalOperativeShare = 0;
            foreach(@$page_data['results'] as $result){
                $total_hospital_amount += $result->ipd_hospital_amt;
                $total_pharmacy_amount += $result->ipd_pharmacy_amt;
                $total_implant_amount += $result->ipd_implant_amt;
                $total_commission_amount += $result->total_commission_amount;
                $otCommission = DB::table('incentive_ipd_ot_shares')->where(['type'=>'admitted','ipid'=>$result->ipid_opid])->first();
                if($result->request_type=='admitted')
                {
                    $totalShareOperativeShare += $otCommission->ot_share;
                }
                else
                {
                    $totalOperativeShare += $otCommission->ot_share;
                }
                
        ?>
        <tr>
            <td style="border-right: 1px solid; border-left: 1px solid;">{{@$result->uhid}}</td>
            <td style="border-right: 1px solid;">{{@$result->ipid_opid}}</td>
            <td style="border-right: 1px solid;">{{@$result->patient_name}}</td>
            <td style="border-right: 1px solid;">{{get_ipd_consultation_row_by_ipid($result->ipid_opid)->created_at}}</td>
            <td style="border-right: 1px solid;">{{date("Y-m-d H:i:s",get_ipd_consultation_row_by_ipid($result->ipid_opid)->update_timestamp)}}</td>
            <!-- <td style="border-right: 1px solid;">{{@$result->company_name}}</td> -->
            <!--<td style="border-right: 1px solid;">{{@$result->doctor_name}}</td>-->
            <!--<td style="border-right: 1px solid;">{{@$result->department_name}}</td>-->
            <!--<td style="border-right: 1px solid;" align="right">{{number_format($result->ipd_hospital_amt)}}.00</td>-->
            <!--<td style="border-right: 1px solid;" align="right">{{number_format($result->ipd_pharmacy_amt)}}.00</td>-->
            <!--<td style="border-right: 1px solid;" align="right">{{number_format($result->ipd_implant_amt)}}.00</td>-->
            <!--<td style="border-right: 1px solid;" align="right">{{number_format($result->total_commission_amount)}}.00</td>-->
        </tr>
        <?php }?>
        <tr>
            <td style="border-right: 1px solid; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" colspan="7" align="right"></td>
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{number_format($total_hospital_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{number_format($total_pharmacy_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{number_format($total_implant_amount)}}.00</td>-->
            <!--<td style="border-right: 1px solid; border-top: 1px solid; border-bottom: 1px solid;" align="right">{{number_format($total_commission_amount)}}.00</td>-->
            
        </tr>
        
    </table>
    <br><?php //echo "<pre>"; print_r($page_data['row']);?>
    <table style=" width:30%; float:right;">
        <tr>
           <td>Hospital Bill</td>
           <td align="right"><strong>{{number_format($page_data['row']->total_hospital_amt,2)}}</strong></td>
        </tr>
        <tr>
           <td>Pharmacy Bill</td>
           <td align="right"><strong>{{number_format($page_data['row']->total_pharmacy_amt,2)}}</strong></td>
        </tr>
        <tr>
           <td>Implant Bill</td>
           <td align="right"><strong>{{number_format($page_data['row']->total_implant_amt,2)}}</strong></td>
        </tr>
        <tr>
           <td>Total Bill</td>
           <td align="right"><strong>{{number_format(($page_data['row']->total_bill),2)}}</strong></td>
        </tr>
        <tr>
            <td>Paid Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_paid_amt,2)}}</strong></td>
        </tr>
        <tr>
           <td>TDS Amount</td>
           <td align="right"><strong>{{number_format($page_data['row']->total_tds_amount,2)}}</strong></td>
        </tr>
        <tr>
            <td>Write Off Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_write_off,2)}}</strong></td>
        </tr>
        <tr>
            <td>Refund Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_refund_amount,2)}}</strong></td>
        </tr>
        <tr>
            <td>OutStanding</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_due_amt,2)}}</strong></td>
        </tr>
        <tr>
           <td>Net Collection Amt</td>
           <td align="right"><strong>{{number_format($page_data['row']->total_net_collection,2)}}</strong></td>
        </tr>
        <tr>
            <td>Net Incentive Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->net_incentive,2)}}</strong></td>
        </tr>
        <tr>
            <td>
                @if($page_data['row']->other_commission_amount > 0)
                    <del>Net Janhit Amount</del>
                @else
                    Net Janhit Amount
                @endif
            </td>

            <td align="right">
                @php $settleJanhitAmount = ($page_data['row']->other_commission_amount > 0) ? round($page_data['row']->other_commission_amount) : round($page_data['row']->net_janhit_incentive); @endphp
                <strong>
                    @if($page_data['row']->other_commission_amount > 0)
                        <del>{{ number_format($page_data['row']->net_janhit_incentive, 2) }}</del>
                    @else
                        {{ number_format($page_data['row']->net_janhit_incentive, 2) }}
                    @endif
                </strong>
            </td>
        </tr>

        <tr>
            <td>Manual Janhit</td>
            <td align="right"><strong>{{number_format($page_data['row']->other_commission_amount,2)}}</strong></td>
        </tr>
        <tr>
           <td>Personal Incentive Amount           </td>
           <td align="right"><strong>{{number_format($page_data['row']->total_personal_incentive,2)}}</strong></td>
        </tr>
        <tr>
            <td>Inter Dept Incentive Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_inter_department_incentive,2)}}</strong></td>
        </tr>
        <tr>
            <td>Inter Dept Incentive Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->total_inter_department_incentive,2)}}</strong></td>
        </tr>
        <tr>
            <td>Share Inter Department Surgical Share</td>
            <td align="right"><strong>{{number_format($totalShareOperativeShare,2)}}</strong></td>
        </tr>
        <tr>
            <td>Inter Department Surgical Share</td>
            <td align="right"><strong>{{number_format($totalOperativeShare,2)}}</strong></td>
        </tr>
        
        <tr>
            <td>Original Incentive Amount</td>
            
            <td align="right"><strong>  {{number_format(($page_data['row']->total_incentive + $totalOperativeShare) + ($settleJanhitAmount - $page_data['row']->net_janhit_incentive) ,2)}}</strong></td>
        </tr>
        <tr>
            <td>Settle Incentive Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->settle_admitted_incentive - $totalShareOperativeShare,2)}}</strong></td>
        </tr>
        <tr>
            <td>Settle Personal Incentive Amount</td>
            <td align="right"><strong>{{number_format($page_data['row']->settle_personal_incentive,2)}}</strong></td>
        </tr>
        
        <tr>
           <td>Settle Inter Dept Incentive Amount</td>
           <td align="right"><strong>{{number_format($page_data['row']->settle_inter_department_incentive,2)}}</strong></td>
        </tr>
        <tr>
            <td>Total Settle Incentive Amount</td>
            <td align="right"><strong>{{number_format(($page_data['row']->total_settle_incentive - $totalShareOperativeShare) + ($settleJanhitAmount - $page_data['row']->net_janhit_incentive))}}.00</strong></td>
        </tr>
        
        
