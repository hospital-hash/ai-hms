@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle','INDOOR PATIENT BILL')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);

$total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$result->ip_id,'uh_id'=>$result->member_code])->get()->toArray();
$ipd_transaction_credit = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(credit_amount) as total_credit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Add Balance','status'=>1])->get()->toArray();
$ipd_transaction_debit = DB::table('ipd_transactions')->select("ipid","uhid","credit_amount","reason", DB::raw('SUM(debit_amount) as total_debit_amount'))->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'reason'=>'Refund Balance','status'=>1])->get()->toArray();
$ipd_trxns= DB::table('ipd_transactions')->where(['ipid'=>$result->ip_id,'uhid'=>$result->member_code,'status'=>1])->get();

$total_refund_amt = 0;
foreach($ipd_trxns as $ipd_trxn)
{
    // $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
    // $total_refund_amt += $refund_amt;
    $refund_amt = ($ipd_trxn->reason=='Refund Balance') ?  $ipd_trxn->debit_amount : 0;
    $tds_credit_amount = ($ipd_trxn->credit_amount * $ipd_trxn->tds_percnet)/100;
    
    $total_refund_amt += $refund_amt;
    $total_tds_credit_amount += $tds_credit_amount;
}

$discharge_status = "In Patient Not Discharge";

?>
    <table class="table" style=" width:100%;">
        <tbody>        
            <tr>
                <td width="25%" >Bill No</td>
                <td width="25%" >: {{($result->status==1)? $discharge_status :$result->discharge_bill_no}}</td>
                <td width="25%" >Bill Date</td>
                <td width="25%" >: {{($result->status==1)? $discharge_status :$result->updated_at}}</td>
            </tr>
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->member_code}}</td>
                <td width="25%">IPID</td>
                <td width="25%">: {{$result->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ucwords($result->first_name.' '.$result->middle_name.' '.$result->last_name)}}</td>
                <td width="25%">Age/ Gender</td>
                <td width="25%">: {{$result->age}}/ {{get_gender_by_id($result->gender)->name}}</td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{get_maritals_by_id(get_patient_by_patient_code($result->member_code)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">:{{get_ipd_patient_types_row_by_id($result->patient_type)->name}} </td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="50%" colspan="3">: {{get_patient_by_patient_code($result->member_code)->local_address}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Name</td>
                <td width="25%">: {{$result->attendant_name}}</td>
                <td width="25%">Attendant's Mobile</td>
                <td width="25%">: {{$result->attendant_mobile}}</td>
            </tr>
            <tr>
                <td width="25%">Attendant's Address	</td>
                <td width="50%" colspan="3">: {{$result->member_code->attendant_address}}</td>
            </tr>
            <tr>
                <td width="25%">Guardian </td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_of}}</td>
                <td width="25%">Guardian Name</td>
                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->guardian_name}}</td>
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}</td>
                <td width="25%">Room/ Bed</td>
                <td width="25%">: {{get_sub_ward_by_id($result->sub_ward_id)->name}} / {{$result->bed_name}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor</td>
                <td width="25%">: {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}</td>
                <td width="25%">Department/ Unit</td>
                <td width="25%">: {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}</td>
            </tr>
            <tr>
                <td width="25%">Doctor Qualification</td>
                <td width="25%">: </td>
                <td width="25%">Discharge By</td>
                <td width="25%">: {{($result->status==1)? $discharge_status :strtoupper($result->discharge_user_name)}}</td>
                
            </tr>
            <tr>
                <td width="25%">DOA</td>
                <td width="25%">: {{$result->created_at}}</td>
                <td width="25%">DOD</td>
                <td width="25%">: {{($result->status==1)? $discharge_status :date("Y-m-d H:i:s",$result->update_timestamp)}}</td>
            </tr>
            <tr>
                <td width="25%">Religion</td>
                <td width="25%">: {{get_religions_by_id(get_patient_by_patient_code($result->ref_letter_no)->religion_id)->name}}</td>
                <td width="25%">TYPE OF DISCHARGE</td>
                <td width="25%">: {{get_mrd_discharge_types_by_id($result->discharge_type_id)->name}}</td>
            </tr>
        </tbody>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <th align="left">Sr No</th>
            <th style="width:10%">Date</th>
            <th align="left">Code</th>
            <th align="left">Service Name</th>
            <th style="width:20%"><span style="float:right">Rate </span></th>
            <th style="width:10%"><span style="float:right">Qty</span></th>
            <th style="width:10%" align="left"><span style="float:right">Net Charge</span></th>
        </tr>
        <?php 
            $i=1;
            $total_charge = 0; $total_discount_amt = 0;
            foreach($page_data['service'] as $service){
            $service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_id'=>$service->billing_head_id])->where('status','!=',6)->get();
        ?>
      
        <tr>
            <td>{{$i++}}</td>
            <td><strong>{{get_billing_head($service->billing_head_id)->name}}</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                        <?php $j=1; //$total_ipd_service_charge = 0;?>
                        @foreach($service_carts as $service_cart)
                        <?php 
                            $total_charge += $service_cart->ipd_service_charge;
                            // $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                            $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                            $total_discount_amt += $service_discount_amt;//$service_cart->discount_amount;
                            if($j==1)
                            {
                                $total_ipd_service_charge = 0;
                            }
                            $total_ipd_service_charge  += $service_cart->ipd_service_charge;

                        ?>
                        <tr>
                            <th style="width:10%">{{$j++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($service_cart->created_at,0,10)))}}</td>
                            <td style="width:10%">{{$service_cart->service_master_id}}</td>
                            <td style="width:30%">
                                {{get_service_master_code($service_cart->service_master_id)->service_name}} 
                                <?php 
                                    if($service_cart->service_master_id=='PROC00090' || $service_cart->service_master_id=='PROC00930' || $service_cart->service_master_id=='PROC00091')
                                    {
                                        echo ' - ('.get_ward_master_by_id($service_cart->ward_master_id)->name.')';
                                    }
                                ?>
                            </td>
                            <td style="width:10%"><span style="float:right">{{number_format($service_cart->service_charge,2)}}</span></td>
                            <td style="width:10%"><span style="float:right">{{$service_cart->qunatity}}</span></td>
                            <td style="width:10%"><span style="float:right">{{number_format($service_cart->ipd_service_charge,2)}}</span></td>
                        </tr>
                        @endforeach()
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($total_ipd_service_charge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php }?>
        <?php 
            $packages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_master_id')->orderBy('billing_head_master_name')->where('status','!=',2)->get();
            $totalPackageCharge = 0;
            foreach($packages as $package){
                $childPackages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid, 'ipid'=>$ipid,'billing_head_master_id'=>$package->billing_head_master_id])->orderBy('mediclaim_surgical_package_name')->where('status','!=',2)->get();
        ?>
        <tr>
            <td>{{$i++}}</td>
            <td><strong>{{$package->billing_head_master_name}}</strong></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="7">
                <table style="width:100%">
                    <tbody>
                        <?php $k=1; //$total_ipd_service_charge = 0;?>
                        @foreach($childPackages as $childPackage)
                        <?php 
                            $totalPackageCharge += $childPackage->package_price;
                            if($k==1)
                            {
                                $total_group_package_charge = 0;
                            }
                            $total_group_package_charge  += $childPackage->package_price;

                        ?>
                        <tr>
                            <th style="width:10%">{{$k++}}</th>
                            <td style="width:10%">{{date("d-M-Y", strtotime(substr($childPackage->created_at,0,10)))}}</td>
                            <td style="width:10%">{{$childPackage->mediclaim_surgical_package_code}}</td>
                            <td style="width:30%">{{$childPackage->mediclaim_surgical_package_name}}</td>
                            <td style="width:10%"><span style="float:right">{{number_format($childPackage->package_price,2)}}</span></td>
                            <td style="width:10%"><span style="float:right">1</span></td>
                            <td style="width:10%"><span style="float:right">{{number_format($childPackage->package_price,2)}}</span></td>
                        </tr>
                        @endforeach()
                        <tr>
                            
                            <td colspan="5"></td>
                            <td><strong style="float:right;">Total</strong></td>
                            <td><strong style="float:right;">{{number_format($total_group_package_charge,2)}}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
        <?php }?>







        <?php 
            // $total_discount_amt = ($total_discount_amt>0) ? ($total_discount_amt + $result->ipd_discount_amount) : 0;
            $total_discount_amt = $total_discount_amt + $result->ipd_discount_amount;
            $total_bll_amt = $total_charge + $total_pharmacy_bill[0]->total_net_amount;
            $total_bll_discount = $total_discount_amt + $result->ipd_pharmacy_discount_amount;
            $totalWriteOfAmount = $result->write_of_amount;
        ?>
    </table>
    <hr>
    <table style=" width:100%;">
        <tr>
            <td width="70%"><strong>Operator: </strong>{{strtoupper(Auth()->User()->name)}}</td>
            <td width="20%" align="right"><strong>Hospital Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($total_charge)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Hopsital Discount</strong></td>
            <td width="10%">: <span style="float:right">{{round($total_discount_amt)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Medicine & Pharmacy Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($total_pharmacy_bill[0]->total_net_amount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Pharmacy Discount</strong></td>
            <td width="10%">: <span style="float:right">{{round($result->ipd_pharmacy_discount_amount,2)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Package Inclusions</strong></td>
            <td width="10%">: <span style="float:right">{{round($totalPackageCharge,2)}}.00</span></td>
        </tr>
        <?php if($totalWriteOfAmount!=0){?>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Write Of Amount</strong></td>
            <td width="10%">: <span style="float:right">{{round($totalWriteOfAmount)}}.00</span></td>
        </tr>
        <?php }?>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>TDS Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round($total_tds_credit_amount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Paid Amount</strong></td>
            <td width="10%">: <span style="float:right">
            {{round($ipd_transaction_credit[0]->total_credit_amount - $total_tds_credit_amount)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Net Charge</strong></td>
            <td width="10%">: <span style="float:right">{{round(($total_bll_amt - $total_bll_discount))}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Refund</strong></td>
            <td width="10%">: <span style="float:right">{{round($total_refund_amt)}}.00</span></td>
        </tr>
        <tr>
            <td width="70%"><strong></td>
            <td width="20%" align="right"><strong>Due Amount</strong></td>
            <td width="10%">: <span style="float:right">
                <!-- {{number_format(($result->ipd_wallet_balance + $result->ipd_pharmacy_wallet_balance),2)}} -->
                <?php 
                    $hospital_due_amount = $total_charge - ($total_discount_amt + ($ipd_transaction_credit[0]->total_credit_amount - $ipd_transaction_debit[0]->total_debit_amount) - $total_tds_credit_amount);
                    $pharmacy_due_amount = $total_pharmacy_bill[0]->total_net_amount - $result->ipd_pharmacy_discount_amount;
                    // $net_due_amount = $hospital_due_amount + $pharmacy_due_amount;
                    $net_due_amount = $hospital_due_amount + $pharmacy_due_amount - $totalWriteOfAmount;
                    if($net_due_amount>0)
                    {
                        $net_due_amount = $net_due_amount;
                    }
                    else
                    {
                        $net_due_amount = '0.00';
                    }
                    echo round($net_due_amount).'.00';//number_format($net_due_amount - $totalWriteOfAmount).'.00';
                    // echo number_format($net_due_amount - $totalWriteOfAmount).'.00';
                ?>
            </span></td>
        </tr>
    </table>
@endsection()