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
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Store Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="intra_store_id">
                                                <option value="">All</option>
                                                @foreach($results['store'] as $store)
                                                <option value="{{@$store->id}}">{{@$store->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Users
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                @foreach($results['user'] as $user)
                                                <option value="{{@$user->id}}">{{@$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-6 col-md-6 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt"  >
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Department </th>
                                        <th> Gross Amt</th>
                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; $total_amt = 0;
                                        if(count($results['response'])>0)
                                        {
                                            foreach($results['response'] as $response)
                                            {
                                                $total_amt += $response->total_mrp;
                                        ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$response->intra_store_name}}</td>
                                        <td><span style="float:right">{{number_format($response->total_mrp,2)}}</span></td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong style="float:right">{{number_format($total_amt,2)}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr><td colspan="3"> No Data Found</td></tr>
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
