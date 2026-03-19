@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('pharmacy/report/sale/daily-pharmacy-collection')}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">ID <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_id" id="patient_id" value="<?php @$post_data['patient_id'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Payment Mode<span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="payment_mode">
                                            <option value="">All</option>
                                            <option value="Cash">Cash</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Online">Online</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Patient Name<span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_name" id="patient_name" value="<?php @$post_data['patient_name'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	UserName  <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    $users = DB::table('users')->where('status',1)->get();
                                                    foreach($users as $user){
                                                ?>
                                                <option value="<?php echo $user->id;?>"><?php echo ucfirst($user->name);?></option>
                                                <?php }?>   
                                            </select>
                                        </div><br><br>
                                        <label class="col-lg-10 col-md-10 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <!-- <a href="javascript:void(0)" class="btn btn-default">Reset</a> -->
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <?php if(@$post_data){?>
                            <div id="sale_print_receipt">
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
                                            <input type="text" class="form-control"  value="{{$data}}" readonly>
                                        </div> 
                                            <?php } } ?>
                                    </div>
                                </div>
                                <?php }?>
                                <p><strong>Collection</strong></p>
                                
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Receipt No </th>
                                            <th nowrap> Date </th>
                                            <th nowrap> ID </th>
                                            <th nowrap> Patient Name </th>
                                            <th nowrap> Payment Amt </th>
                                            <th nowrap> Discount Amt </th>
                                            <th nowrap> Paid Amt </th>
                                            <th nowrap> Payment Mode </th>
                                            <th nowrap> Online Type </th>
                                            <th nowrap> Reference No </th>
                                            <th nowrap> Bank Name </th>
                                            <th nowrap> Reference Payment Date </th>
                                            <th nowrap> User Name </th>
                                            <th nowrap> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $payable_amt = 0;
                                            $cash_payment = 0;
                                            $online_payment = 0;
                                            $card_payment = 0;
                                            $bank_payment = 0;
                                            $cheque_payment = 0;
                                            $total_sale_discount_amt = 0;
                                            $total_cash_discount_amt = 0;
                                            $total_online_discount_amt = 0;
                                            $total_card_discount_amt = 0;
                                            $total_bank_discount_amt = 0;
                                            $total_cheque_discount_amt = 0;
                                            $j=1; foreach($results as $result){
                                            
                                            if($result->payment_mode=='Cash')
                                            {
                                                $total_cash_discount_amt += $result->discount_amt;
                                                $cash_payment += str_replace(',','',$result->payable_amount);
                                            }
                                            if($result->payment_mode=='Online')
                                            {
                                                $total_online_discount_amt += $result->discount_amt;
                                                $online_payment += str_replace(',','',$result->payable_amount);
                                            }
                                            if($result->payment_mode=='Card')
                                            {
                                                $total_card_discount_amt += $result->discount_amt;
                                                $card_payment += str_replace(',','',$result->payable_amount);
                                            }
                                            if($result->payment_mode=='Bank')
                                            {
                                                $total_bank_discount_amt += $result->discount_amt;
                                                $bank_payment += str_replace(',','',$result->payable_amount);
                                            }
                                            if($result->payment_mode=='Cheque')
                                            {
                                                $total_cheque_discount_amt += $result->discount_amt;
                                                $cheque_payment += str_replace(',','',$result->payable_amount);
                                            }
                                            $payable_amt += str_replace(',','',$result->payable_amount);
                                            $total_sale_discount_amt += $result->discount_amt;
                                        ?>
                                        <tr>
                                            <td nowrap>{{$j++}}</td>
                                            <td nowrap>{{$result->receipt_no}}</td>
                                            <td nowrap>{{$result->bill_date}}</td>
                                            <td nowrap>{{$result->member_code}}</td>
                                            <td nowrap>{{$result->patient_name}}</td>
                                            <td nowrap><strong style="float:right">{{$result->payable_amount}}</strong></td>
                                            <td nowrap><strong style="float:right">{{number_format($result->discount_amt,2)}}</strong></td>
                                            <td nowrap><strong style="float:right">{{number_format($result->paid_amt,2)}}</strong></td>
                                            <td nowrap>{{$result->payment_mode}}</td>
                                            <td nowrap>{{get_payment_type_by_id($result->online_payment_type_id)->name}}</td>
                                            <td nowrap>{{$result->online_card_number}}</td>
                                            <td nowrap>{{get_bank_master_by_id($result->online_bank_id)->name}}</td>
                                            <td nowrap>{{$result->online_reference_no}}</td>
                                            <td nowrap>{{ucfirst($result->created_by_name)}}</td>
                                            <td nowrap>
                                                <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{'../../transaction/sale/grn-sale-print/'.$result->receipt_no.'/'.$result->id}}" target='blank'>Print</a>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        <tr style="font-weight: 600; border-top: 1px solid;">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>Total </td>
                                            <td>{{number_format($payable_amt,2)}}</td>
                                            <td>{{number_format($total_sale_discount_amt,2)}}</td>
                                            <td>{{number_format(($payable_amt - $total_sale_discount_amt),2)}}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br><br>
                                <p><strong>Refund</strong></p>
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th> Sr No	 </th>
                                            <th> Receipt No </th>
                                            <th> Date </th>
                                            <th> ID </th>
                                            <th> Patient Name </th>
                                            <th> Payment Amt </th>
                                            <th> Discount Amt </th>
                                            <th> Return Amt </th>
                                            <th> Payment Mode </th>
                                            <th> Online Type </th>
                                            <th> Reference No </th>
                                            <th> Bank Name </th>
                                            <th> Reference Payment Date </th>
                                            <th> User Name </th>
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $j=1; 
                                            if(count($sale_returns)>0)
                                            {
                                                error_reporting(0);
                                                $return_total_amt = 0; 
                                                foreach($sale_returns as $sale_return)
                                                {
                                                    $discount_amt = 0;
                                                    if($sale_return->discount_amt==0)
                                                    {
                                                        if($sale_return->discount_type=='percent')
                                                        {
                                                            $discount_amt = ($sale_return->base_price * $sale_return->discount_type_amt) / 100;
                                                        }
                                                        if($sale_return->discount_type=='fixed')
                                                        {
                                                            $discount_amt = $sale_return->base_price - $sale_return->discount_type_amt;
                                                        }
                                                        
                                                    }
                                                    else
                                                    {
                                                        $discount_amt = $sale_return->discount_amt;
                                                    }
                                                    $return_total_amt += $sale_return->payable_amount;
                                                    $total_discount_amt += $discount_amt;
                                                    
                                            
                                        ?>
                                        <tr>
                                            <td nowrap>{{$j++}}</td>
                                            <td nowrap>{{$sale_return->sale_return_receipt_no}}</td>
                                            <td nowrap>{{$sale_return->created_at}}</td>
                                            <td nowrap>{{$sale_return->member_code}}</td>
                                            <td nowrap>{{$sale_return->patient_name}}</td>
                                            <td nowrap>{{number_format($sale_return->payable_amount,2)}}</td>
                                            <td nowrap>
                                                <span style="float:right;">{{number_format(@$discount_amt,2)}}</span>
                                            </td>
                                            <td nowrap><span style="float:right;">{{number_format($sale_return->payable_amount-@$discount_amt,2)}}</span></td>
                                            <td nowrap>{{$sale_return->payment_mode}}</td>
                                            <td nowrap>{{$sale_return->online_payment_type_id}}</td>
                                            <td nowrap>{{$sale_return->online_reference_no}}</td>
                                            <td nowrap>{{$sale_return->bank_id}}</td>
                                            <td nowrap>{{$sale_return->bank_id}}</td>
                                            <td nowrap>{{$sale_return->bank_id}}</td>
                                            <td>
                                                <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{'../../transaction/sale/seles-return-print/'.$sale_return->sale_return_receipt_no.'/'.$sale_return->id}}" target='blank'>Print</a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        <tr style="font-weight: 600; border-top: 1px solid;">
                                            <td colspan=""></td>
                                            <td> </td>
                                            <td> </td>
                                            <td> </td>
                                            <td> Total</td>
                                            <td>{{number_format($return_total_amt,2)}}</td>
                                            <td>{{number_format($total_discount_amt,2)}}</td>
                                            <td>{{number_format(($return_total_amt-$total_discount_amt),2)}}</td>
                                            <td> </td>
                                            <td></td>
                                            <td> </td>
                                            <td> </td>
                                            <td> </td>
                                        </tr>
                                        <?php }else{?>
                                        <tr>
                                            <td colspan="24" align="center">No Data Found!</td>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                                <br>
                                <?php $total_refund = $return_total_amt-$total_discount_amt;
                                      $total_cash_amt = $cash_payment - $total_cash_discount_amt; 
                                ?>
                                <div class="table-scrollable print_receipt" style="float: right;width: 25%;">
                                    <table style="width:100%;">
                                        <tbody>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Pharmacy Collection :</td>
                                                <td style="float:right;">
                                                    {{number_format($payable_amt,2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Refund :</td>
                                                <td style="float:right;">
                                                    {{number_format((round($total_refund)),2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Net Collection :</td>
                                                <td style="float:right;">
                                                    @php $net_collection = $payable_amt - ($return_total_amt-$total_discount_amt) @endphp
                                                    {{number_format(round($net_collection), 2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Discount :</td>
                                                <td style="float:right;">
                                                    {{number_format(round($total_sale_discount_amt),2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Cash Received :</td>
                                                <td style="float:right;">
                                                    
                                                    {{number_format(($total_cash_amt),2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Cash Refund :</td>
                                                <td style="float:right;">
                                                    {{number_format(($total_refund),2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Cash :</td>
                                                <td style="float:right;">
                                                    {{number_format(($total_cash_amt - $total_refund),2)}}
                                                </td>
                                            </tr>
                                             <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Online :</td>
                                                <td style="float:right;">
                                                    {{number_format(($online_payment - $total_online_discount_amt),2)}}
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Card :</td>
                                                <td style="float:right;">
                                                    <?php echo (is_float($card_payment)) ? $card_payment : $card_payment.'.00';?>
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Bank Transfer :</td>
                                                <td style="float:right;">
                                                    <?php echo (is_float($bank_payment)) ? $bank_payment : $bank_payment.'.00';?>
                                                </td>
                                            </tr>
                                            <tr style="font-weight: 600; border-top: 1px solid;">
                                                <td>Total Cheque :</td>
                                                <td style="float:right;">
                                                    <?php echo (is_float($cheque_payment)) ? $cheque_payment : $cheque_payment.'.00';?>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
