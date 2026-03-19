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
                            <form method="post" action="{{url('pharmacy/report/general-report/pharmacy-intra-store-batch-transactions')}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Item Name 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="item_name" id="item_name" value="<?php echo @$post_data['item_name'];?>">
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Batch No 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="batch_no" id="batch_no" value="<?php echo @$post_data['batch_no'];?>">
                                        </div>
                                        @include('search_filters.pharmacy.ph_intra_store')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"></label>
                                      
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
                                        <th nowrap> Store Name </th>
                                        <th nowrap> Item Name </th>
                                        <th nowrap> Batch No </th>
                                        <th nowrap> Item Unit </th>
                                        <th nowrap> PTR </th>
                                        <th nowrap> MRP </th>
                                        <th nowrap> Expiry </th>
                                        <th nowrap> Transaction For </th>
                                        <th nowrap> Credit </th>
                                        <th nowrap> Debit </th>
                                        <th nowrap> Date </th>
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0) 
                                        {
                                            $total_credit_quantity = 0; $total_debit_quantity = 0;
                                            foreach(@$results as $result)
                                            {
                                                $total_credit_quantity += $result->credit_qty;
                                                $total_debit_quantity += $result->debit_qty;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->store_name}}</td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{$result->batch_no}}</td>
                                        <td nowrap>{{$result->item_unit}}</td>
                                        <td nowrap>{{$result->ptr}}</td>
                                        <td nowrap>{{$result->mrp}}</td>
                                        <td nowrap>{{$result->exp_date}}</td>
                                        <td nowrap>{{strtoupper(str_replace('_',' ',$result->transaction_type))}}</td>
                                        <td nowrap align="right"><strong>{{number_format($result->credit_qty,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($result->debit_qty,2)}}</strong></td>
                                        <td nowrap>{{$result->add_date}}</td>
                                        
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="7"></td>
                                        <td align="right"><strong>Total</strong></td>
                                        <td align="right"><strong>{{number_format($total_credit_quantity,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_debit_quantity,2)}}</strong></td>
                                    </tr>
                                    <?php } ?>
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
