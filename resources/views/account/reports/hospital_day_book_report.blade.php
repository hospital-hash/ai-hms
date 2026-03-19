@extends('layouts/app')

@section('body_container')
<?php 
    error_reporting(0);
    use App\Http\Controllers\HospitalController;
?>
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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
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
                                        <!-- <label class="col-lg-2 col-md-2 control-label">Department 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] as $department)
                                            <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            @endforeach
                                        </select>
                                        </div> -->
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        <div class="table-scrollable" id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
                                <?php if($post_data){?>
                                <div class="row">
                                    <div class="form-group row">
                                        <?php
                                            foreach($post_data as $key => $data){
                                                if($key!='_token' && $data!=''){
                                        ?>
                                        <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  value="{{$data}}" readonly />
                                        </div> 
                                            <?php } } ?>
                                    </div>
                                </div>
                                <?php }?> 
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap>Sr No	</th>
                                            <th nowrap>Module </th>
                                            <th nowrap>BillAmt	 </th>
                                            <!-- <th nowrap>Receivable Amount</th> -->
                                            <th nowrap>Received	</th>
                                            <th nowrap>Refund	 </th>
                                            <th nowrap>Discount </th>
                                            <th nowrap>Write Off </th>
                                            <th nowrap>OutStanding </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                            ##########     opd summary calculation     #########
                                            $i=1; 
                                            ##########    match record with opd wise bill report   ##########
                                            // opd consultation transaction details 
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$consults as $consult)
                                            {
                                                $consultOutstandAmt = $consult->payable_amt - $consult->discount_amount - $consult->paid_amount;
                                                $totalConsultBillAmt += $consult->payable_amt;
                                                $totalConsultRecAmt += $consult->paid_amount;
                                                $totalConsultRefAmt += 0;
                                                $totalConsultdistAmt += $consult->discount_amount;
                                                $totalConsultOutStandAmt += $consultOutstandAmt;
                                                
                                            }
                                            //  opd service transaction details
                                            $totalServiceBillAmt = 0; $totalServiceRecAmt = 0; $totalServiceRefAmt = 0; $totalServicedistAmt=0;
                                            $totalServiceOutStandAmt=0;  
                                            foreach(@$services as $service)
                                            {
                                                $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no')->where(['receipt_no'=>$service->receipt_no,'uhid'=>$service->uhid,'opid'=>$service->opid])->get();
                                                $totalCartServiceCharge=0; $total_service_discount = 0;
                                                foreach($serviceCarts as $serviceCart)
                                                {
                                                    $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                                                    $total_service_discount +=  $serviceCart->net_discount_amount;
                                                }
                                                
                                                $refundAmount = $service->refund_amount;
                                                $paidAmount = $service->paid_amt -$total_service_discount - $refundAmount;
                                                $serviceOutstandAmt = $totalCartServiceCharge - $total_service_discount - $paidAmount - $refundAmount;
                                                $totalServiceBillAmt += $totalCartServiceCharge;
                                                $totalServiceRecAmt += $paidAmount;
                                                $totalServiceRefAmt += $refundAmount;
                                                $totalServicedistAmt += $total_service_discount;
                                                $totalServiceOutStandAmt += $serviceOutstandAmt;
                                            }
                                            foreach($opdPackages as $opdPackage)
                                            {

                                                $package_outstanding_amount = $opdPackage->total_amt - $opdPackage->discount_amount - $opdPackage->paid_amount - $opdPackage->refund_amount;
                                                $total_package_amount += $opdPackage->total_amt;
                                                $total_package_discount_amount += $opdPackage->discount_amount;
                                                $total_package_paid_amount += $opdPackage->paid_amount;
                                                $total_package_refund_amount += $opdPackage->refund_amount;
                                                $total_package_outstanding_amount += $package_outstanding_amount;
                                            }
                                        ?>
                                        
                                        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                            <td>1</td>
                                            <td><span style="float:right;">OPD</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultBillAmt + $totalServiceBillAmt + $total_package_amount)}}.00</span></td>
                                            <!-- <td><span style="float:right;">{{number_format($totalConsultBillAmt + $totalServiceBillAmt + $total_package_amount - ($totalConsultdistAmt + $totalServicedistAmt + $total_package_discount_amount))}}.00</span></td> -->
                                            <td><span style="float:right;">{{number_format($totalConsultRecAmt + $totalServiceRecAmt + $total_package_paid_amount)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultRefAmt + $totalServiceRefAmt + $total_package_refund_amount)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultdistAmt + $totalServicedistAmt + $total_package_discount_amount)}}.00</span></td>
                                            <td><span style="float:right;">0.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultOutStandAmt + $totalServiceOutStandAmt + $total_package_outstanding_amount)}}.00</span></td>
                                        </tr>
                                        <!-- module for ipd -->
                                        <?php 
                                            ##########  code for ipd wise tranactions
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; 
                                            foreach(@$ipdConsults as $ipdConsult)
                                            {
                                                {{-- $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount","discount_type","discount_type_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$ipdConsult->ip_id,'uh_id'=>$ipdConsult->member_code])->get()->toArray(); --}}

                                                {{-- $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','discount_type_amt','ip_id','uh_id')->where(['ip_id'=>$ipdConsult->ip_id,'uh_id'=>$ipdConsult->member_code])->get(); --}}
                                                
                                                
                                                $ipdTransaction_credit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','credit_amount')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
                                                
                                                $ipdTransaction_debit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
                                                
                                                
                                                $ipd_trxns= DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['ipid'=>$ipdConsult->ip_id,'uhid'=>$ipdConsult->member_code,'status'=>1])->get();
                                                
                                                $total_refund_amt = 0;
                                                foreach($ipd_trxns as $ipd_trxns)
                                                {
                                                    $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
                                                    $total_refund_amt += $refund_amt;
                                                }
                                                // ipd pharmacy transaction
                                                $totalPhAmt = 0; $totalPharamcyDiscount = 0;
                                                
                                                {{-- foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
                                                {
                                                    $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                                                    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                                                    {
                                                        $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                                                        $totalPharamcyDiscount += $ipdPhdiscountAmt;
                                                    }
                                                } --}}
                                                // ipd service cart
                                                {{-- $serviceCarts = DB::table('ipd_service_carts')->select('uhid','ipid','status','service_charge','ipd_service_charge','discount_amount','discount_percent')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id])->where('status','!=',6)->get();
                                                $serviceCartTotalAmt = 0; $serviceCartTotalDistAmt = 0;
                                                $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
                                                foreach($serviceCarts as $service_cart)
                                                {
                                                    $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                                                    $totalSchemeDiscount += $schemeDiscountAmt;
                                                    $total_charge += $service_cart->service_charge;
                                                    $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                                                    $total_service_discount += $service_discount_amt;
                                                    if($j==1)
                                                    {
                                                        $total_ipd_service_charge = 0;
                                                    }
                                                    $total_ipd_service_charge  += $service_cart->service_charge;
                                                } --}}
                                                $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
                                                $addmissionDate = $ipdConsult->created_at;
                                                $writeOffAmount = $ipdConsult->write_of_amount;
                                                if($addmissionDate > $conditionDate)
                                                {
                                                   
                                                    $ipd_bill_details = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipdConsult->ip_id,$ipdConsult->member_code);
                                                    $totalHospitalServiceCharge = $ipd_bill_details['totalHospitalServiceCharge'];
                                                    $totalHospitalDiscount = $ipd_bill_details['totalHospitalDiscount'];
                                                    $ipdPackageCharge = $ipd_bill_details['totalPackageCharge'];
                                                    $ipdPackageDiscount = $ipd_bill_details['totalPackageDiscount'];
                                                    $totalPharmacyCharge = $ipd_bill_details['totalPharmacyCharge'];
                                                    $totalPharmacyDiscountAmt = $ipd_bill_details['totalPharmacyDiscountAmt'];
                                                    $totalHospitalChargeAfterDiscount =  $ipd_bill_details['totalHospitalChargeAfterDiscount'];
                                                    $totalPharmacyChargeAfterDiscount = $ipd_bill_details['totalPharmacyChargeAfterDiscount'];
                                                    $totalNetCharge = $ipd_bill_details['totalNetCharge'];
                                                    $totalPaidAmount = $ipd_bill_details['totalPaidAmount'];
                                                    $totalRefundAmount = $ipd_bill_details['totalRefundAmount'];
                                                    $patientBalanceAMount = $ipd_bill_details['patientBalanceAMount'];
                                                    $totalDueAmount = $ipd_bill_details['totalDueAmount'];
                                                    $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge + $totalPackageCharge;
                                                }
                                                else
                                                {
                                                    
                                                    $totalHospitalServiceCharge = $total_charge;
                                                    $totalHospitalDiscount = $ipdConsult->ipd_discount_amount + $totalSchemeDiscount;
                                                    $totalPharmacyCharge = $totalPhAmt;
                                                    $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
                                                    $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
                                                    $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
                                                    $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
                                                    $totalPaidAmount = $ipdTransaction_credit;
                                                    $totalRefundAmount = $ipdTransaction_debit;
                                                    $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                                                    $totalDueAmount = $totalNetCharge - $patientBalanceAMount - $ipdConsult->write_of_amount;
                                                    $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge + $totalPackageCharge;
                                                }
                                                
                                                
                                                $totalHopitalCharge += $totalHospitalServiceCharge;
                                                $totalPharmacyCharges += $totalPharmacyCharge;
                                                $totalPackageAmt += $totalPackageCharge;
                                                $totalConsultBillAmt += $totalNetCharge;
                                                $totalConsultPaidAmt += $totalPaidAmount;//$ipdTransaction_credit;
                                                $totalConsultRefAmt += $totalRefundAmount;
                                                $totalConsultdistAmt += $totalHospitalDiscount + $totalPharmacyDiscountAmt + $ipdPackageDiscount;
                                                $totalConsultOutStandAmt += $totalDueAmount;
                                                $totalHospitalBillAmount += $totalBillAmount;
                                                $totalWriteOffAmount += $writeOffAmount;
                                            }
                                            
                                        ?>
                                        <!-- <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                            <td>2</td>
                                            <td><span style="float:right;">IPD</span></td>
                                            <td><span style="float:right;">{{number_format($totalIpdbillAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultBillAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($toalIpdPaidAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($toalIpdRefundAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($toalIpdDiscountAmt)}}.00</span></td>
                                            
                                            <td><span style="float:right;">{{number_format($toalIpdOutStandAmt)}}.00</span></td>
                                        </tr> -->
                                        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                            <td>2</td>
                                            <td><span style="float:right;">IPD</span></td>
                                            <td><span style="float:right;">{{number_format($totalHospitalBillAmount)}}.00</span></td>
                                            <!-- <td><span style="float:right;">{{number_format($totalHospitalBillAmount - $totalConsultdistAmt)}}.00</span></td> -->
                                            <!-- <td><span style="float:right;">{{number_format($totalConsultBillAmt)}}.00</span></td> -->
                                            <td><span style="float:right;">{{number_format($totalConsultPaidAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultRefAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultdistAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalWriteOffAmount)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($totalConsultOutStandAmt)}}.00</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7">&nbsp;</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <small style="color:#007d9e;">Note: Below Report Match with Daily Collection Report.</small>
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap>Paid amount </th>
                                            <th nowrap>Card	 </th>
                                            <th nowrap>cash	</th>
                                            <th nowrap>Bank Transfer	 </th>
                                            <th nowrap>UPI </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                            ##########     opd summary calculation     #########
                                            // $i=1; 
                                            // $totalBillAmt = 0; $totalRecAmt = 0; $totalRefAmt = 0; $totalDisAmt = 0; $totalOutAmt = 0;
                                            // $opdTotalCashAmt = 0; $opdTotalOnlineAmt = 0; $opdTotalChequeAmt = 0;
                                            // foreach(@$results as $result)
                                            // {
                                            //     $outStandingAmt = $result->bill_amount - ($result->receive_amount + $result->refund_amount + $result->discount_amount);
                                            //     if($outStandingAmt<0)
                                            //     {
                                            //         $outStandingAmt = 0;
                                            //     }
                                            //     else
                                            //     {
                                            //         $outStandingAmt = $outStandingAmt;
                                            //     }

                                            //     $totalBillAmt += $result->bill_amount; 
                                            //     $totalRecAmt += $result->receive_amount; 
                                            //     $totalRefAmt += $result->refund_amount; 
                                            //     $totalDisAmt += $result->discount_amount; 
                                            //     $totalOutAmt += $outStandingAmt;
                                            //     if($result->payment_mode=='Cash')
                                            //     {
                                            //         $opdTotalCashAmt += $result->receive_amount;
                                            //     }
                                            //     if($result->payment_mode=='Online')
                                            //     {
                                            //         $opdTotalOnlineAmt += $result->receive_amount;
                                            //     }
                                            //     if($result->payment_mode=='Cheque')
                                            //     {
                                            //         $opdTotalChequeAmt += $result->receive_amount;
                                            //     }
                                            // }
                                            ##########    match record with opd daily collection   ##########
                                            /////  opd transactions
                                            $opdTotalOnlineAmt = 0; $opdTotalCashAmt = 0; $opdTotalChequeAmt = 0;
                                            {{-- dd($opd_transactions); --}}
                                            foreach($opd_transactions as $opd_transaction)
                                            {
                                                $opd_transaction->debit = str_replace('-','',$opd_transaction->debit);
                                                if($opd_transaction->credit!=0 ||$opd_transaction->debit!=0)
                                                {
                                                    $billNo = '';
                                                    if($opd_transaction->payment_mode=='Cash')
                                                    {
                                                        $opdTotalCashAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                        $total_cash_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                    }
                                                    if($opd_transaction->payment_mode=='Cheque')
                                                    {
                                                        $opdTotalChequeAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                        $total_check_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                    }
                                                    if($opd_transaction->payment_mode=='Online')
                                                    {
                                                        $opdTotalOnlineAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                        $total_online_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                        if($opd_transaction->online_payment_type_id==7 || $opd_transaction->online_payment_type_id==8 || $opd_transaction->online_payment_type_id==1 || $opd_transaction->online_payment_type_id==6)
                                                        {
                                                            $total_online_transfer += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                            $total_online_transfer_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                        }
                                                        if($opd_transaction->online_payment_type_id==2 || $opd_transaction->online_payment_type_id==3)
                                                        {
                                                            $total_online_cart += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                            $total_online_cart_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                        }
                                                        if($opd_transaction->online_payment_type_id==4 || $opd_transaction->online_payment_type_id==5 || $opd_transaction->online_payment_type_id==9 || $opd_transaction->online_payment_type_id==10 || $opd_transaction->online_payment_type_id==11)
                                                        {
                                                            $total_opd_online_upi += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                            $total_opd_online_upi_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                        }
                                                    }
                                                    if($opd_transaction->payment_mode=='UPI')
                                                    {
                                                        $total_opd_upi_mode_payment += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                        $total_opd_upi_mode_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                    }
                                                    
                                                    if($opd_transaction->payment_mode=='Transfer')
                                                    {
                                                        $total_card += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                                                        $total_card_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                                                    }
                                                }
                                            }
                                            /////  ipd transactions
                                            $ipdTotalOnlineAmt = 0; $ipdTotalCashAmt = 0; $ipdTotalChequeAmt = 0;
                                            foreach($ipd_transactions as $ipd_transaction)
                                            {
                                                // echo $ipd_transaction->payment_mode;
                                                // echo "<br>";
                                                if($ipd_transaction->timestamp=='UMHMB813575')
                                                {
                                                    echo "hello test";
                                                }
                                                if($ipd_transaction->credit!=0 ||$ipd_transaction->debit!=0)
                                                {
                                                    $billNo = '';
                                                    if($ipd_transaction->payment_mode=='Cash')
                                                    {
                                                        $ipdTotalCashAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                        $ipd_total_cash_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                    }
                                                    if($ipd_transaction->payment_mode=='Cheque')
                                                    {
                                                        $ipdTotalChequeAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                        $ipd_total_check_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                    }
                                                    if($ipd_transaction->payment_mode=='Online')
                                                    {
                                                        $ipdTotalOnlineAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                        $ipd_total_online_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                        if($ipd_transaction->online_payment_type_id==7 || $ipd_transaction->online_payment_type_id==8 || $ipd_transaction->online_payment_type_id==1 || $ipd_transaction->online_payment_type_id==6)
                                                        {
                                                            
                                                            $ipd_total_online_transfer += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                            $ipd_total_online_transfer_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                        }
                                                        if($ipd_transaction->online_payment_type_id==2 || $ipd_transaction->online_payment_type_id==3)
                                                        {
                                                            $ipd_total_online_cart += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                            $ipd_total_online_cart_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                        }
                                                        if($ipd_transaction->online_payment_type_id==4 || $ipd_transaction->online_payment_type_id==5 || $ipd_transaction->online_payment_type_id==9 || $ipd_transaction->online_payment_type_id==10 || $ipd_transaction->online_payment_type_id==11)
                                                        {
                                                            $ipd_total_online_upi += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                            $ipd_total_online_upi_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                        }
                                                    }
                                                    if($ipd_transaction->payment_mode=='UPI')
                                                    {
                                                        $total_ipd_upi_mode_payment += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                        $total_ipd_upi_mode_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                    }
                                                    if($ipd_transaction->payment_mode=='Transfer')
                                                    {
                                                        $total_card += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                                                        $ipd_total_card_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                                                    }
                                                }
                                            }
                                    
                                        ?>
                                        
                                    
                                        <!-- module for ipd -->
                                        <?php 
                                            ##########  code for add expenses
                                            foreach($expense_trxn as $expense)
                                            {
                                                if($expense->payment_mode == 'Cash')
                                                {
                                                    $totalCashExp += $expense->amount; 
                                                }
                                                if($expense->payment_mode=='Cheque')
                                                {
                                                    $totalChequeExp += $expense->amount; 
                                                }
                                                if($expense->payment_mode=='Online')
                                                {
                                                    $totalOnlineExp += $expense->amount;
                                                }
                                            }
                                                    
                                        
                                            $totalIpdbillAmt = $ipdServCharge + $ipdPharCharge;
                                            $toalIpdPaidAmt = $totalIpdCredit;
                                            $toalIpdRefundAmt = $totalIpdDebit;
                                            $toalIpdDiscountAmt = $ipdServDis + $ipdPharDis;
                                            $toalIpdOutStandAmt = $totalIpdbillAmt - ($toalIpdPaidAmt + $toalIpdRefundAmt + $toalIpdDiscountAmt);


                                            
                                        ?>
                                        <tr>
                                            <th nowrap>OPD Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_cart)}}.00</strong></span></td>
                                            <!--<td><span style="float:right;"><strong>{{number_format($opdTotalOnlineAmt)}}.00</strong></span></td>-->
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt)}}.00</strong></span></td>
                                            <!--<td><span style="float:right;"><strong>{{number_format($opdTotalChequeAmt)}}.00</strong></span></td>-->
                                            <td><span style="float:right;"><strong>{{number_format($total_online_transfer)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_opd_online_upi + $total_opd_upi_mode_payment)}}.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>IPD Collection</th>
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_cart)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_transfer)}}.00</strong></span></td>
                                            <!--<td><span style="float:right;"><strong>{{number_format($ipdTotalOnlineAmt)}}.00</strong></span></td>-->
                                            <!--<td><span style="float:right;"><strong>{{number_format($ipdTotalCashAmt)}}.00</strong></span></td>-->
                                            <!--<td><span style="float:right;"><strong>{{number_format($ipdTotalChequeAmt)}}.00</strong></span></td>-->
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_upi + $total_ipd_upi_mode_payment)}}.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Total Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_cart + $ipd_total_online_cart)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt + $ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_transfer + $ipd_total_online_transfer)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format(($total_opd_online_upi + $total_opd_upi_mode_payment) + ($ipd_total_online_upi + $total_ipd_upi_mode_payment))}}.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Total Expenses </th>
                                            <td><span style="float:right;"><strong>{{number_format($totalOnlineExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($totalCashExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($totalChequeExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Total Refund </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format(($total_cash_refund + $ipd_total_cash_refund ),2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format(($total_online_refund + $ipd_total_online_refund),2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format((($total_opd_online_upi_refund + $total_opd_upi_mode_refund) + ($ipd_total_online_upi_refund + $total_ipd_upi_mode_refund)),2)}}</strong></span></td>
                                        </tr>
                                        
                                        
                                        <!--<tr>-->
                                        <!--    <th nowrap>Salary </th>-->
                                        <!--    <td><span style="float:right;"><strong>0.00</strong></span></td>-->
                                        <!--    <td><span style="float:right;"><strong>0.00</strong></span></td>-->
                                        <!--    <td><span style="float:right;"><strong>0.00</strong></span></td>-->
                                        <!--    <td><span style="float:right;"><strong>0.00</strong></span></td>-->
                                        <!--</tr>-->
                                        <tr>
                                            <th nowrap>Net Collection </th>
                                            <td><span style="float:right;"><strong>
                                                {{number_format(($total_online_cart + $ipd_total_online_cart) - $totalOnlineExp)}}.00
                                                </strong></span></td>
                                            <td>
                                                <span style="float:right;">
                                                <strong>
                                                    {{number_format(($opdTotalCashAmt + $ipdTotalCashAmt) - $totalCashExp - ($total_cash_refund + $ipd_total_cash_refund) )}}.00
                                                </strong>
                                                </span>
                                            </td>
                                            <td><span style="float:right;"><strong>
                                                {{number_format(($total_online_transfer + $ipd_total_online_transfer) - $totalChequeExp - ($total_online_refund + $ipd_total_online_refund))}}.00
                                                </strong></span></td>
                                            <td><span style="float:right;"><strong>
                                                {{number_format((($total_opd_online_upi + $total_opd_upi_mode_payment) + ($ipd_total_online_upi + $total_ipd_upi_mode_payment)) - (($total_opd_online_upi_refund + $total_opd_upi_mode_refund) + ($ipd_total_online_upi_refund + $total_ipd_upi_mode_refund)))}}.00
                                                </strong></span></td>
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
@endsection()
