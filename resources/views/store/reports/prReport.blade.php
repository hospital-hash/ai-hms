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
                            <form method="post" action="{{url($page_data['search_url'])}}">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.store.intraStoreDepartment')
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
                            <table class="table table-striped table-hover full-width"
                                    id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>Sr. No.</th>
                                        <th> PR No</th>
                                        <th> PR Date</th>
                                        <th> Department</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=0; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            <a href="javascript:void()" class="plus_billing_head" data-billing_head_id="<?php echo $result->pr_no;?>" >
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                        <td>{{$result->pr_no}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{$result->intra_store_name}}</td>
                                        <!-- ########## code for purchase requisition cart -->
                                        <?php $carts = DB::table('store_purchase_requisition_carts')->where(['pr_no'=>$result->pr_no])->get();
                                        if(count($carts)>0){?>
                                        <tr style="display:none" id="service_head_model_<?php echo $result->pr_no;?>">
                                            <td></td>
                                            <td colspan="4">
                                            <div class="table-scrollable">
                                                <!-- ####################################################
                                                                    table for purchase requisition cart
                                                #######################################################-->
                                                <table class="table-hover table-checkable order-column full-width"
                                                    id="example4">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th> Item </th>
                                                            <th> Required Qty </th>
                                                            <th> Stock Qty	 </th>
                                                            <th> Dep Req Qty</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                            
                                                            foreach($carts as $cart){
                                                        ?>
                                                        <tr>
                                                            <td>{{$cart->item_name}}</td>
                                                            <td>{{$cart->request_qty}}</td>
                                                            <td>{{$cart->stock_qty}}</td>
                                                            <td>{{$cart->dep_req_qty}}</td>
                                                        </tr>
                                                        <?php }?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            </td>
                                            <td></td>
                                        </tr>
                                        <?php } $i++?>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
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
