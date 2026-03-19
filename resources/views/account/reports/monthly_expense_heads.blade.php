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
                            <form method="post" action="{{url('account/reports/cumulative-monthly-expense/'.$type.'-monthly-expense')}}"  autocomplete="off">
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
                            <h4>{{$type}} Monthly Expense </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No    </th>
                                        <th nowrap> Expense Head</th>
                                        <th nowrap> Amount </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                if($type=='hospital')
                                                {
                                                    $hospital_exps = DB::table('expenses')
                                                    ->where(['expense_head_name'=>$result->expense_head_name])
                                                    ->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1,'expense_for'=>$type])->get();
                                                    $hospital_exp_amt=0;
                                                    foreach($hospital_exps as $hospital_exp)
                                                    {
                                                        $hospital_exp_amt += $hospital_exp->amount;
                                                    }
                                                }
                                                if($type=='pharmacy')
                                                {
                                                    
                                                }
                                                $total_expense_amount += $hospital_exp_amt; 
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->expense_head_name}}</td>
                                        <td nowrap align="right">{{number_format($hospital_exp_amt,2)}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td></td>
                                        <td colspan="">Total</td>
                                        <td align="right"><strong>{{number_format($total_expense_amount,2)}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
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
