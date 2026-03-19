@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
<?php error_reporting(0);?>

    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; " >
        <tbody>
            <tr>
                <td >
                    <div class="logo-sec">
                        <img src="{{url(website_setting()->assets.'/assets/img/United_medicity.png')}}"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td>
                    <div class="logo-sec">
                
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tbody>        
            <tr>
                </td colspan="4"><span style="font-size:20px;  align-item:center;">Counter Collection Statement User Wise</span></h4>
            </tr>
            <tr>
                <td width="10%" >User <td>
                <td width="10%" >: {{@$result->user_name}}<td>
                <td width="40%"></td>
                <td width="20%" >From Submission Date<td>
                <td width="20%" >: {{@$result->from_date}}<td>
            </tr>
            <tr>
                <td width="10%">Statement No<td>
                <td width="10%">: {{@$result->statment_no}}<td>
                <td width="40%"></td>
                <td width="20%">To Submission Date.<td>
                <td width="20%">:{{@$result->to_date}}<td>
            </tr>
            <tr>
                <td width="10%">Emp Name<td>
                <td width="10%">: {{@$result->user_name}}<td>
                <td width="40%"></td>
                <td width="20%"><td>
                <td width="20%"><td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tr>
            <td><strong>Type</strong></td>
            <td><strong>Cash</strong></td>
            <td><strong>Cheque</strong></td>
            <td><strong>Credit Card</strong></td>
            <td><strong>Debit Card</strong></td>
            <td><strong>IMPS</strong></td>
            <td><strong>NEFT</strong></td>
            <td><strong>Google Pay</strong></td>
        </tr>
        <tr>
            <td>OPD</td>
            <td>
                <?php
                    $opd_cash = DB::table('hospital_transactions')
                    ->select("*", DB::raw('SUM(credit) as total_cash_credit, SUM(debit) as total_cash_debit'))
                    ->where(['counter_statement_no'=>$result->statment_no,'payment_mode'=>'Cash'])
                    ->where('ipid_opid','LIKE','%OPID/%')
                    ->get();
                    echo number_format($opd_cash[0]->total_cash_credit - $opd_cash[0]->total_cash_debit).'.00';
                ?>
            </td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
        </tr>
        <tr>
            <td>Walk-in</td>
            <td>
                <?php
                    $walk_cash = DB::table('hospital_transactions')
                    ->select("*", DB::raw('SUM(credit) as total_cash_credit, SUM(debit) as total_cash_debit'))
                    ->where(['counter_statement_no'=>$result->statment_no,'payment_mode'=>'Cash'])
                    ->where('ipid_opid','LIKE','%WP/%')
                    ->get();
                    echo number_format($walk_cash[0]->total_cash_credit - $walk_cash[0]->total_cash_debit ).'.00';
                ?>
            </td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
        </tr>
        <tr>
            <td>IPD</td>
            <td>
                <?php
                    $ipd_cash = DB::table('hospital_transactions')->
                    select("*", DB::raw('SUM(credit) as total_cash_credit, SUM(debit) as total_cash_debit'))
                    ->where(['counter_statement_no'=>$result->statment_no,'payment_mode'=>'Cash'])
                    ->where('ipid_opid','LIKE','%IPID/%')
                    ->get();
                    echo number_format($ipd_cash[0]->total_cash_credit - $ipd_cash[0]->total_cash_debit).'.00';
                ?>
            </td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
        </tr>
        <tr>
            <td>UHID</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
            <td>0.00</td>
        </tr>
        <tr>
            <td><strong>Total</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
            <td><strong>0.00</strong></td>
        </tr>
    </table>
    <br><br>
    <table class="table" style=" width:100%;" >
        <tbody>
            <tr>
                <td colspan="4">
                    <div class="logo-sec">
                        Cash Deonomination
                    </div>
                </td>                
            </tr>
            <?php 
                $funds = DB::table('ph_counter_funds')->where('statment_no',$result->statment_no)->get();
                $total = 0;
                foreach($funds as $fund)
                {
                    
                    if($fund->amounts!=0){
                        $total += $fund->amounts; 
            ?>
            <tr>
                <td><?php echo $fund->denominations;?>.00</td>
                <td>x</td>
                <td><?php echo $fund->numbers;?></td>
                <td style="float:right;"><?php echo $fund->amounts;?>.00</td>
                <td width="60%"></td>
            </tr>
            <?php }  }?>
            <tr>
                <td style="border-top:1px solid #000000;"></td>
                <td style="border-top:1px solid #000000;"></td>
                <td style="border-top:1px solid #000000;"></td>
                <td style="border-top:1px solid #000000; float:right;"><?php echo $total;?>.00</td>
                <td width="60%"></td>
            </tr>
            <tr>
                <td><strong>We have received cash Rs. :</strong></td>
                <td></td>
                <td></td>
                <td style="float:right;"><?php echo $total;?>.00</td>
                <td width="60%"></td>
            </tr>
            <tr>
                <td> <strong>Date :</strong></td>
                <td></td>
                <td></td>
                <td style="float:right;"><?php echo $result->bill_date;?></td>
                <td width="60%"></td>
            </tr>
            <tr>
                <td><strong>Amount In Words : </strong></td>
                <td></td>
                <td></td>
                <td style="float:right;"><?php echo convertnumberTowords($total);?> RUPEES ONLY</td>
                <td width="60%"></td>
            </tr>
            <tr>
                <td><br><br></td>
                <td><br><br></td>
                <td><br><br></td>
                <td><br><br></td>
                <td><br><br></td>
            </tr>
            <tr>
                <td>Cashier Signature</td>
                <td></td>
                <td></td>
                <td></td>
                <td style="float:right;">{{@$result->user_name}}</td>
            </tr>
        </tbody>
    </table>
@endsection()