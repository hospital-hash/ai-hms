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
                                <!--<table class="table table-striped table-hover full-width"  id="excel_export_data">-->
                                <!--    <thead>-->
                                <!--        <tr class="theade_tr_style" style="font-size: 12px;">-->
                                <!--            <th nowrap>Sr No	</th>-->
                                <!--            <th nowrap>Module </th>-->
                                <!--            <th nowrap>BillAmt	 </th>-->
                                <!--            <th nowrap>Received	</th>-->
                                <!--            <th nowrap>Refund	 </th>-->
                                <!--            <th nowrap>Discount </th>-->
                                <!--            <th nowrap>OutStanding </th>-->
                                <!--        </tr>-->
                                <!--    </thead>-->
                                <!--    <tbody>-->
                                        
                                <!--        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">-->
                                <!--            <td>1</td>-->
                                <!--            <td><span style="float:right;">OPD</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalOpdBillAmt,2)}}</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalOpdReceiveAmt,2)}}</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalOpdRefundAmt,2)}}</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalOpdDiscountAmt,2)}}</span></td>-->
                                <!--            <td><span style="float:right;">0.00</span></td>-->
                                <!--        </tr>-->
                                        <!-- module for ipd -->
                                <!--        <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">-->
                                <!--            <td>2</td>-->
                                <!--            <td><span style="float:right;">IPD</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalIpdbillAmt)}}.00</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalIpdReceiveAmt)}}.00</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalIpdRefundAmt)}}.00</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($totalIpdDiscountAmt)}}.00</span></td>-->
                                <!--            <td><span style="float:right;">{{number_format($toalIpdOutStandAmt)}}.00</span></td>-->
                                <!--        </tr>-->
                                <!--        <tr>-->
                                <!--            <td colspan="7">&nbsp;</td>-->
                                <!--        </tr>-->
                                <!--    </tbody>-->
                                <!--</table>-->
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
                                            $totalOpdBillAmt = 0; $totalOpdReceiveAmt = 0;
                                            $totalOpdRefundAmt = 0; $totalOpdDiscountAmt = 0;
                                            foreach($ph_sales as  $ph_sale)
                                            {
                                                if(substr($ph_sale->opid_ipid,0,4)!='IPID')
                                                {
                                                    if($ph_sale->payment_mode=='Cash')
                                                    {
                                                        $opdTotalCashAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }
                                                    if($ph_sale->payment_mode=='Cheque')
                                                    {
                                                        $opdTotalChequeAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }
                                                    if($ph_sale->payment_mode=='Online')
                                                    {
                                                        $opdTotalOnlineAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        if($ph_sale->online_payment_type_id==7 || $ph_sale->online_payment_type_id==8 || $ph_sale->online_payment_type_id==1)
                                                        {
                                                            $total_online_transfer += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                        if($ph_sale->online_payment_type_id==2 || $ph_sale->online_payment_type_id==3)
                                                        {
                                                            $total_online_cart += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                        if($ph_sale->online_payment_type_id==4 || $ph_sale->online_payment_type_id==5)
                                                        {
                                                            echo $total_opd_online_upi += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                    }
                                                    if($ph_sale->payment_mode=='Transfer')
                                                    {
                                                        $total_card += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }

                                                }
                                                if(substr($ph_sale->opid_ipid,0,4)=='IPID')
                                                {
                                                    if($ph_sale->payment_mode=='Cash')
                                                    {
                                                        $ipdTotalCashAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }
                                                    if($ph_sale->payment_mode=='Cheque')
                                                    {
                                                        $ipdTotalChequeAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }
                                                    if($ph_sale->payment_mode=='Online')
                                                    {
                                                        $ipdTotalOnlineAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        
                                                        if($ph_sale->online_payment_type_id==7 || $ph_sale->online_payment_type_id==8 || $ph_sale->online_payment_type_id==1)
                                                        {
                                                            $ipd_total_online_transfer += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                        if($ph_sale->online_payment_type_id==2 || $ph_sale->online_payment_type_id==3)
                                                        {
                                                            $ipd_total_online_cart += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                        if($ph_sale->online_payment_type_id==4 || $ph_sale->online_payment_type_id==5)
                                                        {
                                                            $ipd_total_online_upi += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                        }
                                                    }
                                                    if($ph_sale->payment_mode=='Transfer')
                                                    {
                                                        $total_card += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                                                    }
                                                }
                                                
                                            }
                                            foreach($sale_returns as  $sale_return)
                                            {
                                                $total_cash_refund += ($sale_return->paid_amt=='') ? 0 : $sale_return->paid_amt;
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
                                        ?>
                                        <tr>
                                            <th nowrap>OPD Collection </th>
                                            <!--<td><span style="float:right;"><strong>{{number_format($opdTotalOnlineAmt)}}.00</strong></span></td>-->
                                            <td><span style="float:right;"><strong>{{number_format($total_online_cart)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_transfer)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_opd_online_upi)}}.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>IPD Collection</th>
                                            <!--<td><span style="float:right;"><strong>{{number_format($ipdTotalOnlineAmt)}}.00</strong></span></td>-->
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_cart)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_transfer)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($ipd_total_online_upi)}}.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Total Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_cart + $ipd_total_online_cart)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt + $ipdTotalCashAmt)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_transfer + $ipd_total_online_transfer)}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_opd_online_upi + $ipd_total_online_upi)}}.00</strong></span></td>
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
                                            <td><span style="float:right;"><strong>{{number_format(($total_cash_refund),2)}}</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                            <td><span style="float:right;"><strong>0.00</strong></span></td>
                                        </tr>
                                        <tr>
                                            <th nowrap>Net Collection </th>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_cart + $ipd_total_online_cart - ($totalOnlineExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($opdTotalCashAmt + $ipdTotalCashAmt - ($total_cash_refund + $totalCashExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_online_transfer + $ipd_total_online_transfer - ($totalChequeExp))}}.00</strong></span></td>
                                            <td><span style="float:right;"><strong>{{number_format($total_opd_online_upi + $ipd_total_online_upi)}}.00</strong></span></td>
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
