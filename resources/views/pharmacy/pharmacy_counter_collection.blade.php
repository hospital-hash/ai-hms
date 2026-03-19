@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>

        @include('return_response_msessage')
        <?php error_reporting(0); if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date <span class="required_asterisk">*</span></label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image())}}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>Sr. No.</th>
                                        <th> Statement No	 </th>
                                        <th> From Date	 </th>
                                        <th> To Date	 </th>
                                        <th> User Name </th>
                                        <th>Cash Deposited</th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; foreach($results as $result){
                                            $transactions = DB::table('ph_counter_accounts')->where('counter_statement_no',$result->statment_no)->get();
                                    ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$result->statment_no}}</td>
                                        <td>{{$result->from_date}}</td>
                                        <td>{{$result->to_date}}</td>
                                        <td>{{ucfirst($result->user_name)}}</td>
                                        <td>{{$result->total_cash_deposit}}</td>
                                        <td>
                                            <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('/pharmacy/report/general-report/'.$result->id.'/pharmacy-counter-collection-invoice/'.$result->timestamp)}}" target='blank'>Print</a>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                        <td colspan="7">
                                            <table class="table table-striped table-hover full-width" id="example4">
                                                <thead>
                                                    <tr class="theade_tr_style">
                                                        <th>Sr. No.</th>
                                                        <th> Statement No	 </th>
                                                        <th> Reason	 </th>
                                                        <th> Receipt No	 </th>
                                                        <th> Sale </th>
                                                        <th> Sale Return</th>
                                                        <th> Payment Mode</th>
                                                        <th> Date </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $k=1;// foreach($transactions as $trxn){?>
                                                    <tr>
                                                        <td>{{$k++}}</td>
                                                        <td>{{$trxn->counter_statement_no}}</td>
                                                        <td>{{$trxn->order_type}}</td>
                                                        <td>{{$trxn->order_receipt_no}}</td>
                                                        <td>{{$trxn->credit}}</td>
                                                        <td>{{$trxn->debit}}</td>
                                                        <td>{{$trxn->payment_mode}}</td>
                                                        <td>{{$trxn->created_at}}</td>
                                                    </tr>
                                                    <?php //}?>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr> -->
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
