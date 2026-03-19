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
                                            <th nowrap>Received	</th>
                                            <th nowrap>Refund	 </th>
                                            <th nowrap>Discount </th>
                                            <th nowrap>OutStanding </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                            ##########     opd summary calculation     #########
                                            $i=1; 
                                            $totalBillAmt = 0; $totalRecAmt = 0; $totalRefAmt = 0; $totalDisAmt = 0; $totalOutAmt = 0;
                                            $opdTotalCashAmt = 0; $opdTotalOnlineAmt = 0; $opdTotalChequeAmt = 0;
                                            foreach(@$results as $result)
                                            {
                                                $outStandingAmt = $result->bill_amount - ($result->receive_amount + $result->refund_amount + $result->discount_amount);
                                                if($outStandingAmt<0)
                                                {
                                                    $outStandingAmt = 0;
                                                }
                                                else
                                                {
                                                    $outStandingAmt = $outStandingAmt;
                                                }

                                                $totalBillAmt += $result->bill_amount; 
                                                $totalRecAmt += $result->receive_amount; 
                                                $totalRefAmt += $result->refund_amount; 
                                                $totalDisAmt += $result->discount_amount; 
                                                $totalOutAmt += $outStandingAmt;
                                                if($result->payment_mode=='Cash')
                                                {
                                                    $opdTotalCashAmt += $result->receive_amount;
                                                }
                                                if($result->payment_mode=='Online')
                                                {
                                                    $opdTotalOnlineAmt += $result->receive_amount;
                                                }
                                                if($result->payment_mode=='Cheque')
                                                {
                                                    $opdTotalChequeAmt += $result->receive_amount;
                                                }
                                            }
                                    
                                        ?>
                                        
                                        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                            <td>1</td>
                                            <td><span style="float:right;">OPD</span></td>
                                            <td><span style="float:right;">{{number_format($totalBillAmt,2)}}</span></td>
                                            <td><span style="float:right;">{{number_format($totalRecAmt,2)}}</span></td>
                                            <td><span style="float:right;">{{number_format($totalRefAmt,2)}}</span></td>
                                            <td><span style="float:right;">{{number_format($totalDisAmt,2)}}</span></td>
                                            <td><span style="float:right;">{{number_format($totalOutAmt,2)}}</span></td>
                                        </tr>
                                        <!-- module for ipd -->
                                        <?php 
                                            $totalIpdCredit = 0; $totalIpdDebit = 0;
                                            $Ipids = array();
                                            $ipdTotalCashAmt = 0; $ipdTotalOnlineAmt = 0; $ipdTotalChequeAmt =0;
                                            foreach($ipdTxns as $ipdTxn)
                                            {
                                                $Ipids[] = $ipdTxn->ipid_opid;
                                                $totalIpdCredit += $ipdTxn->credit;
                                                $totalIpdDebit += $ipdTxn->debit;
                                                
                                                if($ipdTxn->payment_mode=='Cash')
                                                {
                                                    $ipdTotalCashAmt += $ipdTxn->credit;
                                                }
                                                if($ipdTxn->payment_mode=='Online')
                                                {
                                                    $ipdTotalOnlineAmt += $ipdTxn->credit;
                                                }
                                                if($ipdTxn->payment_mode=='Cheque')
                                                {
                                                    $ipdTotalChequeAmt += $ipdTxn->credit;
                                                }
                                            }
                                            // calculate hospital charge
                                            $arrayIpids = array_unique($Ipids);
                                            $ipdServCharge = 0; $ipdServDis = 0; $ipdPharCharge = 0; $ipdPharDis = 0;
                                            foreach($arrayIpids as $ipid)
                                            {
                                                #########  calculate ipd services charges
                                                $service_carts = DB::table('ipd_service_carts')->select('service_charge','ipd_service_charge','discount_percent')->where(['ipid'=>$ipid])->where('status','!=',6)->whereBetween('created_at',[$from_date,$to_date])->get();
                                                $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
                                                foreach($service_carts as $service_cart)
                                                {
                                                    $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                                                    $totalSchemeDiscount += $schemeDiscountAmt;
                                                    $total_charge += $service_cart->service_charge;
                                                    $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                                                    $total_service_discount += $service_discount_amt;
                                                }
                                                $ipdServCharge += $total_charge;
                                                $ipdServDis += $total_service_discount;
                                                ########## ipd pharmacy transaction
                                                $totalPhAmt = 0; $totalPharamcyDiscount = 0;
                                                $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$ipid])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
                                                {
                                                    $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                                                    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                                                    {
                                                        $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                                                        $totalPharamcyDiscount += $ipdPhdiscountAmt;
                                                    }
                                                }
                                                $ipdPharCharge += $totalPhAmt;
                                                $ipdPharDis += $totalPharamcyDiscount;
                                            }
                                            $totalIpdbillAmt = $ipdServCharge + $ipdPharCharge;
                                            $toalIpdPaidAmt = $totalIpdCredit;
                                            $toalIpdRefundAmt = $totalIpdDebit;
                                            $toalIpdDiscountAmt = $ipdServDis + $ipdPharDis;
                                            $toalIpdOutStandAmt = $totalIpdbillAmt - ($toalIpdPaidAmt + $toalIpdRefundAmt + $toalIpdDiscountAmt);
                                            
                                        ?>
                                        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                            <td>2</td>
                                            <td><span style="float:right;">IPD</span></td>
                                            <td><span style="float:right;">{{number_format($totalIpdbillAmt)}}.00</span></td>
                                            <!-- <td><span style="float:right;">{{number_format($totalConsultBillAmt)}}.00</span></td> -->
                                            <td><span style="float:right;">{{number_format($toalIpdPaidAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($toalIpdRefundAmt)}}.00</span></td>
                                            <td><span style="float:right;">{{number_format($toalIpdDiscountAmt)}}.00</span></td>
                                            
                                            <td><span style="float:right;">{{number_format($toalIpdOutStandAmt)}}.00</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7">&nbsp;</td>
                                        </tr>
                                    </tbody>
                                </table>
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
                                            $i=1; 
                                            $totalBillAmt = 0; $totalRecAmt = 0; $totalRefAmt = 0; $totalDisAmt = 0; $totalOutAmt = 0;
                                            $opdTotalCashAmt = 0; $opdTotalOnlineAmt = 0; $opdTotalChequeAmt = 0;
                                            foreach(@$results as $result)
                                            {
                                                $outStandingAmt = $result->bill_amount - ($result->receive_amount + $result->refund_amount + $result->discount_amount);
                                                if($outStandingAmt<0)
                                                {
                                                    $outStandingAmt = 0;
                                                }
                                                else
                                                {
                                                    $outStandingAmt = $outStandingAmt;
                                                }

                                                $totalBillAmt += $result->bill_amount; 
                                                $totalRecAmt += $result->receive_amount; 
                                                $totalRefAmt += $result->refund_amount; 
                                                $totalDisAmt += $result->discount_amount; 
                                                $totalOutAmt += $outStandingAmt;
                                                if($result->payment_mode=='Cash')
                                                {
                                                    $opdTotalCashAmt += $result->receive_amount;
                                                }
                                                if($result->payment_mode=='Online')
                                                {
                                                    $opdTotalOnlineAmt += $result->receive_amount;
                                                }
                                                if($result->payment_mode=='Cheque')
                                                {
                                                    $opdTotalChequeAmt += $result->receive_amount;
                                                }
                                            }
                                    
                                        ?>
                                        
                                    
                                        <!-- module for ipd -->
                                        <?php 
                                            $totalIpdCredit = 0; $totalIpdDebit = 0;
                                            $Ipids = array();
                                            $ipdTotalCashAmt = 0; $ipdTotalOnlineAmt = 0; $ipdTotalChequeAmt =0;
                                            foreach($ipdTxns as $ipdTxn)
                                            {
                                                $Ipids[] = $ipdTxn->ipid_opid;
                                                $totalIpdCredit += $ipdTxn->credit;
                                                $totalIpdDebit += $ipdTxn->debit;
                                                
                                                if($ipdTxn->payment_mode=='Cash')
                                                {
                                                    $ipdTotalCashAmt += $ipdTxn->credit;
                                                }
                                                if($ipdTxn->payment_mode=='Online')
                                                {
                                                    $ipdTotalOnlineAmt += $ipdTxn->credit;
                                                }
                                                if($ipdTxn->payment_mode=='Cheque')
                                                {
                                                    $ipdTotalChequeAmt += $ipdTxn->credit;
                                                }
                                            }
                                            // calculate hospital charge
                                            $arrayIpids = array_unique($Ipids);
                                            $ipdServCharge = 0; $ipdServDis = 0; $ipdPharCharge = 0; $ipdPharDis = 0;
                                            foreach($arrayIpids as $ipid)
                                            {
                                                #########  calculate ipd services charges
                                                $service_carts = DB::table('ipd_service_carts')->select('service_charge','ipd_service_charge','discount_percent')->where(['ipid'=>$ipid])->where('status','!=',6)->whereBetween('created_at',[$from_date,$to_date])->get();
                                                $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
                                                foreach($service_carts as $service_cart)
                                                {
                                                    $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                                                    $totalSchemeDiscount += $schemeDiscountAmt;
                                                    $total_charge += $service_cart->service_charge;
                                                    $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                                                    $total_service_discount += $service_discount_amt;
                                                }
                                                $ipdServCharge += $total_charge;
                                                $ipdServDis += $total_service_discount;
                                                ########## ipd pharmacy transaction
                                                $totalPhAmt = 0; $totalPharamcyDiscount = 0;
                                                $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$ipid])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
                                                {
                                                    $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                                                    if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                                                    {
                                                        $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                                                        $totalPharamcyDiscount += $ipdPhdiscountAmt;
                                                    }
                                                }
                                                $ipdPharCharge += $totalPhAmt;
                                                $ipdPharDis += $totalPharamcyDiscount;
                                            }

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
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalOnlineAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalChequeAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>IPD Collection</th>
                                            <td><span style="float:right;"><strong>{{number_format($ipdTotalOnlineAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipdTotalChequeAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Total Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalOnlineAmt + $ipdTotalOnlineAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt + $ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalChequeAmt + $ipdTotalChequeAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Expenses amount total </th>
                                            <td><span style="float:right;"><strong>{{number_format($totalOnlineExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($totalCashExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($totalChequeExp,2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Refund amount total </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format(($totalRefAmt + $toalIpdRefundAmt),2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <!-- <tr>
                                            <th nowrap>Marketing </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        
                                        <tr>
                                            <th nowrap>Consultancy </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        
                                        <tr>
                                            <th nowrap>Ambulance </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        
                                        <tr>
                                            <th nowrap>TA DA </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        
                                        <tr>
                                            <th nowrap>Misc </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        
                                        <tr>
                                            <th nowrap>Salary </th>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr> -->
                                        <tr>
                                            <th nowrap>Net Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalOnlineAmt + $ipdTotalOnlineAmt - ($totalOnlineExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt + $ipdTotalCashAmt - ($totalRefAmt + $toalIpdRefundAmt + $totalCashExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalChequeAmt + $ipdTotalChequeAmt - ($totalChequeExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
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
