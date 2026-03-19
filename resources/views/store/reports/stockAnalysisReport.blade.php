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
                                      
                                        <label class="col-lg-2 col-md-2 control-label">To Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        @include('search_filters.store.itemMaster')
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
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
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
                                        <th>Sr. No.</th>
                                        <th> Item Name		 </th>
                                        <th> Batch No		 </th>
                                        <th> Opening Balance </th>
                                        <th> Purchase Receive</th>
                                        <th> Purchase Return</th>
                                        <th> Issue Item	</th>
                                        <th> Issue Return </th>
                                        <th> Total </th>
                                        <th> Ageing </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $j=1; ?>
                                    @forelse($results as $result)
                                    <?php 
                                        $lastPurchase = DB::table('store_direct_grn_purchase_carts')->select('created_at')->where(['item_id'=>$result->item_id])->orderBy('id','desc')->first();
                                    ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{$result->batch_no}}</td>
                                        <td align="right" nowrap>{{round($result->opening_balance)}}.00</td>
                                        <td align="right" nowrap>{{round($result->purchase_receive)}}.00</td>
                                        <td align="right" nowrap>{{round($result->purchase_return)}}.00</td>
                                        <td align="right" nowrap>{{round($result->issue_item)}}.00</td>
                                        <td align="right" nowrap>{{round($result->issue_return)}}.00</td>
                                        <td align="right" nowrap>{{$result->purchase_receive + ( $result->purchase_receive + $result->issue_return)  - ($result->purchase_return + $result->issue_item)}}.00</td>
                                        <td nowrap>{{@$lastPurchase->created_at}}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" align="center">No Item Available Yet.</td>
                                    </tr>
                                    @endforelse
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
