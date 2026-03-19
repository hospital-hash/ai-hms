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
                            <form method="post" action="{{url('account/reports/daily-statment/'.$type.'-account-statment')}}" id="save_grn_purchase_cart" autocomplete="off">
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
                                        <label class="col-lg-2 col-md-2 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <h4>{{strtoupper($type)}} COLLECTION </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No    </th>
                                        <th nowrap> Statment No </th>
                                        <th nowrap> User Name </th>
                                        <th nowrap> From Date </th>
                                        <th nowrap> To Date </th>
                                        <!-- <th nowrap> Mode </th> -->
                                        <th nowrap> Cash    </th>
                                        <th nowrap> Online </th>
                                        <th nowrap> Check   </th>
                                        <th nowrap> Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['collections'])>0)
                                        {
                                            $total_cash = 0; $total_check = 0; $total_online = 0; 
                                            foreach($page_data['collections'] as $collection)
                                            {
                                                $total_cash += $collection->total_cash_deposit;
                                                $total_check += $collection->total_cheque_deposit;
                                                $total_online += $collection->total_online_deposit;
                                               
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$collection->statment_no}}</td>
                                        <td nowrap>{{$collection->user_name}}</td>
                                        <td nowrap>{{$collection->from_date}}</td>
                                        <td nowrap>{{$collection->to_date}}</td>
                                        <td nowrap>{{$collection->total_cash_deposit}}</td>
                                        <td nowrap>{{$collection->total_cheque_deposit}}</td>
                                        <td nowrap>{{$collection->total_online_deposit}}</td>
                                        <td nowrap>{{$collection->created_at}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="5"></td>
                                        <td><span style="float:right">{{number_format($total_cash,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($total_check,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($total_online,2)}}</span></td>
                                        <td></td>
                                        
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            <h4>{{strtoupper($type)}} EXPENSE</h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No    </th>
                                        <th nowrap> Expense Head    </th>
                                        <th nowrap> Narrations </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> Mode </th>
                                        <th nowrap> Cash    </th>
                                        <th nowrap> Check   </th>
                                        <th nowrap> Online Trxn </th>
                                        <th nowrap> User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['expense_trxn'] )>0)
                                        {
                                            foreach($page_data['expense_trxn'] as $expense)
                                            {
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{@$expense->expense_head_name}}</td>
                                        <td nowrap>{{$expense->narration}}</td>
                                        <td nowrap>{{$expense->date}}</td>
                                        <td nowrap>{{$expense->payment_mode}}</td>
                                        <td nowrap>
                                            <span style="float:right">
                                                <?php 
                                                    if($expense->payment_mode == 'Cash')
                                                    {
                                                        echo number_format($expense->amount,2);
                                                        $totalCashExp += $expense->amount; 
                                                    }
                                                ?>
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($expense->payment_mode=='Cheque')
                                                {
                                                    echo number_format($expense->amount,2);
                                                    $totalChequeExp += $expense->amount; 
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td nowrap>
                                            <span style="float:right">
                                            <?php 
                                                if($expense->payment_mode=='Online')
                                                {
                                                    echo number_format($expense->amount,2);
                                                    $totalOnlineExp += $expense->amount;
                                                }
                                            ?> 
                                            </span>
                                        </td>
                                        <td>{{$expense->created_by_name}}</td>
                                        
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="4"></td>
                                        <td>Total</td>
                                        <td><span style="float:right">{{number_format($totalCashExp,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalChequeExp,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($totalOnlineExp,2)}}</span></td>
                                        <td></td>
                                        
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <br><br>
                        <div class="row">
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cash Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($total_cash,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cash Expense  :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalCashExp,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cash in Hand	:</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(($total_cash - $totalCashExp),2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cheque Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($total_check,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Cheque Expense     :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalChequeExp,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Online Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($total_online,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Online Expense :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format($totalOnlineExp,2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Total Online in Hand :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">{{number_format(($total_online - $totalOnlineExp),2)}}/-</strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Net All Collection :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">
                                    <?php 
                                        $total_all_collection = $total_cash + $total_check + $total_online;
                                        echo number_format($total_all_collection,2).'/-';
                                    ?>
                                </strong>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"><strong style="float: right">Net All Expense :</strong>
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <strong style="float: right">
                                    <?php 
                                        $total_all_expense = $totalCashExp + $totalChequeExp + $totalOnlineExp;
                                        echo number_format($total_all_expense,2).'/-';
                                    ?>
                                </strong>
                                </div>
                            </div>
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
