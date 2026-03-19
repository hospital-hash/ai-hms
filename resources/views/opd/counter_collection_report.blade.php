@extends('layouts/app')

@section('body_container')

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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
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
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table-hover table-checkable order-column full-width" id="example4">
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
                                    <?php $j=1; foreach($results as $result){?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$result->statment_no}}</td>
                                        <td>{{$result->from_date}}</td>
                                        <td>{{$result->to_date}}</td>
                                        <td>{{ucfirst($result->user_name)}}</td>
                                        <td>{{$result->total_cash_deposit}}</td>
                                        <td>
                                            <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('opd/report/counter-collection-print/'.$result->id)}}" target='blank'>Print</a>
                                        </td>
                                    </tr>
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
