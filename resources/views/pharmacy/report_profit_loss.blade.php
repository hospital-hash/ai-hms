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
                                        <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <br>
                                        <label class="col-lg-10 col-md-10 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image())}}">
                                </div>
                            </div>
                            <?php if(count(@$page_data['sale'])>0){?>
                            <h5>Pharmacy Sale</h5>
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Particulars </th>
                                        <th> Amount</th>
                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        $total_sale = 0; 
                                        foreach($page_data['sale'] as $sale)
                                        { 
                                            $total_sale += $sale->sale_item_amount;
                                    ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$sale->item_name}}</td>
                                        <td><span style="float:right">{{number_format($sale->sale_item_amount,2)}}</span></td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td></td>
                                        <th><span class="td_align_right">Total</span></th>
                                        <th><strong style="float:right">{{number_format($total_sale,2)}}</strong></th>
                                    </tr>
                                </tbody>
                            </table>
                            <?php } ?>
                            
                            <?php if(count(@$page_data['purchase'])>0){?>
                            <h5>Pharmacy Purchase</h5>
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Particulars </th>
                                        <th> Amount</th>
                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        $total_purchase = 0;
                                        foreach($page_data['purchase'] as $purchase)
                                        {
                                            $total_purchase += $purchase->item_amount;
                                    ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$purchase->item_name}}</td>
                                        <td><span style="float:right">{{number_format($purchase->item_amount,2)}}</span></td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td></td>
                                        <th><span class="td_align_right">Total</span></th>
                                        <th><strong style="float:right">{{number_format($total_purchase,2)}}</strong></th>
                                    </tr>
                                </tbody>
                            </table>
                            <?php } ?>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <!-- <div class="row">
                                <div class="form-group row">
                                    <br>
                                    <label class="col-lg-10 col-md-10 control-label"></label>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                        <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                    </div>
                                </div>
                            </div> -->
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
