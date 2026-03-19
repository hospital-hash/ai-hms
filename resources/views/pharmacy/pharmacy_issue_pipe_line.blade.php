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
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">Request No 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="request_no" id="request_no" value="<?php echo @$post_data['request_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Issue Type 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="issue_type">
                                                <option value="">All</option>
                                                <option value="request">Requested</option>
                                                <option value="direct">Direct</option>
                                            </select>
                                        </div>
                                        @include('search_filters.pharmacy.ph_intra_store')
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Issue Type </th>
                                        <th nowrap> Request No </th>
                                        <th nowrap> Department </th>
                                        <th nowrap> Request By </th>
                                        <th nowrap> Issue By </th>
                                        <th nowrap> Issue No </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Date </th>
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0) 
                                        {
                                            foreach(@$results as $result)
                                            {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->type}}</td>
                                        <td nowrap>{{$result->requisition_no}}</td>
                                        <td nowrap>{{$result->to_department_name}}</td>
                                        <td nowrap>{{$result->request_by_name}}</td>
                                        <td nowrap>{{$result->issue_by_name}}</td>
                                        <td nowrap>{{$result->issue_no}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <!-- <td nowrap>
                                            <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{'../transaction/purchase/grn-purchase-print/'.$result->receipt_no}}" target='blank'>Print</a>
                                        </td> -->
                                    </tr>
                                    <?php 
                                        $carts = DB::table('ph_intra_store_request_against_issue_carts')->where('issue_no',$result->issue_no)->get();
                                        if(count($carts)>0) 
                                        { 
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td colspan="11">
                                            <!-- child table for grn purchase cart -->
                                            <div class="table-scrollable">
                                                <table class="table-hover table-checkable order-column full-width" id="example4">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th nowrap> Sr No	 </th>
                                                            <th nowrap> Item Name </th>
                                                            <th nowrap> Unit </th>
                                                            <th nowrap> Category </th>
                                                            <th nowrap> Batch </th>
                                                            <th nowrap> Exp Date </th>
                                                            <th nowrap> MRP </th>
                                                            <th nowrap> PTR </th>
                                                            <th nowrap> Issue Pack Qty </th>
                                                            <th nowrap> Issue Los Qty </th>
                                                            
                                                            <th nowrap> User </th>
                                                            <th nowrap> Created At </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $j=1; foreach($carts as $cart){?>
                                                        <tr>
                                                            <td nowrap>{{$j++}}</td>
                                                            <td nowrap>{{$cart->item_name}}</td>
                                                            <td nowrap>{{$cart->item_unit}}</td>
                                                            <td nowrap>{{$cart->item_category}}</td>
                                                            <td nowrap>{{$cart->batch_no}}</td>
                                                            <td nowrap>{{$cart->exp_date}}</td>
                                                            <td nowrap>{{$cart->mrp}}</td>
                                                            <td nowrap>{{$cart->ptr}}</td>
                                                            <td nowrap>{{$cart->pack_qty}}</td>
                                                            <td nowrap>{{$cart->loose}}</td>
                                                            <td nowrap>{{$cart->created_by_name}}</td>
                                                            <td nowrap>{{$cart->created_at}}</td>
                                                        </tr>
                                                        <?php }?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- close child table for grn purchase cart -->
                                        </td>
                                    </tr>
                                    <?php } } }else{ ?>
                                    <tr>
                                        <td colspan="13">No Data Found!</td>
                                    <tr>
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
