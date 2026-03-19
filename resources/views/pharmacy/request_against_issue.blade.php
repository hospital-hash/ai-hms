@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif  
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <form method="post" action="{{url('pharmacy/transaction/intra-store/store-request-issue')}}" id="store_pharmacy_sale" class="submit_form">
                        @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Requisition No <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-4 col-md-4">
                                        <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                            <option value="">~~ Select One ~~</option>
                                            <?php foreach($results as $result){?>
                                            <option value="{{url('pharmacy/transaction/intra-store/'.$result->requisition_no.'/get-request-against-issue/'.$result->id)}}" <?php if(@$id==$result->id){echo 'selected';}?> >{{$result->requisition_no}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Department <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="intra_store_name" readonly="readonly" value="{{@$page_data['result_row']->intra_store_name}}" id="intra_store_name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Date  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="bill_date" readonly="readonly" value="{{@$page_data['result_row']->created_at}}" id="bill_date">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Request Date  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="bill_date" readonly="readonly" value="{{@$page_data['result_row']->created_at}}" id="bill_date">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Issue By  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <select class="form-control" required name="issue_by_id"  id="issue_by_id">
                                            <option value="">~~ Select One ~~</option>
                                            <?php foreach(get_users_array() as $user){?>
                                            <option value="{{$user->id}}"  >{{$user->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Requested By   <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="user_name" readonly="readonly" value="{{@$page_data['result_row']->user_name}}" id="user_name" placeholder="user_name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Issue No   <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="remarks" id="remarks" value="<?php echo global_hospital_pharmacy_receipt_no();?>" readonly="readonly">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="table-scrollable">
                                <?php 
                                    // print_r($page_data['result_row']->intra_store_id);
                                    $output = '';
                                    if(count(@$page_data['store_results'])>0)
                                    {?>
                                        
                                            <table class="table table-striped table-hover full-width"
                                            id="example4">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Item </th>
                                                    
                                                    <th> Category </th>
                                                    <th> Batch </th>
                                                    <th> Exp Date </th>
                                                    <th> PTR </th>
                                                    <th> MRP </th>
                                                    <th> Dept Curt Los Qty </th>
                                                    <th> Ph Curt los Qty </th>
                                                    <th> Req Qty(Loose) </th>
                                                    <th> Req Qty(Strip) </th>
                                                    <th> Appr. Qty(Strip) </th>
                                                    <th> Pack Qty </th>
                                                    <th> Unit </th>
                                                    <th>Loose </th>
                                                    <th> Pending Strip </th>
                                                    <!-- <th> Loose Qty </th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                    <?php
                                            $i=1;
                                            foreach($page_data['store_results'] as $get_sale_session_cart){
                                                $batch = DB::table('ph_grn_batches')->where(['batch_no'=>$get_sale_session_cart->batch_no])->first();
                                                $deprtBatch = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$page_data['result_row']->intra_store_id,'batch_no'=>$get_sale_session_cart->batch_no])->first();
                                    ?>
                                                <tr class="odd gradeX">
                                                    <td nowrap="nowrap">{{$i}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->item_name}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->item_category}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->batch_no}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->exp_date}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->ptr}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->mrp}}</td>
                                                    <td nowrap="nowrap">{{($deprtBatch->loose_qty) ? $deprtBatch->loose_qty:0}}</td>
                                                    <td nowrap="nowrap">{{@$batch->loose_qty}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->req_loose_quantity}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->req_pack_quantity}}</td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->approve_pack_quantity}}</td>
                                                    <td nowrap="nowrap">
                                                        <?php if($batch->loose_qty>=$get_sale_session_cart->req_loose_quantity){?>
                                                        <input type="hidden" name="id" value="{{$id}}">
                                                        <input type="hidden" name="req_no" value="{{$req_id}}">
                                                        <input type="hidden" name="order_id_{{$i}}" value="{{$get_sale_session_cart->order_id}}">
                                                        <input type="hidden" name="cart_row_id_{{$i}}" value="{{$get_sale_session_cart->id}}">
                                                        <input type="hidden"  id="approve_loose_qty_{{$i}}" value="{{$get_sale_session_cart->approve_loose_quantity}}">
                                                        <input type="hidden"  id="batch_loose_qty_{{$i}}" value="{{$batch->loose_qty}}">
                                                        <input type="hidden"  id="item_unit{{$i}}" value="{{$get_sale_session_cart->item_unit}}">
                                                        <input type="text" required name="pack_quantity_{{$get_sale_session_cart->order_id}}" data-row_id="{{$i}}" class="form-control pack_qantity" style="width: 80%;">
                                                        <?php }else{?>
                                                            <input type="text" class="form-control pack_qantity" style="width: 80%;" readonly>
                                                        <?php }?>
                                                    </td>
                                                    <td nowrap="nowrap">{{$get_sale_session_cart->item_unit}}</td>
                                                    <td nowrap="nowrap">
                                                        <input type="text" class="form-control" style="width: 100%;" readonly id="loose_qty_{{$i}}" name="loose_qty_{{$get_sale_session_cart->order_id}}">
                                                    </td>
                                                    <td nowrap="nowrap">
                                                        <input type="text" class="form-control" style="width: 50%;" readonly id="pending_strip_{{$i}}" name="pending_strip_{{$get_sale_session_cart->order_id}}">
                                                    </td>
                                                </tr>
                                            <?php $i++; }?>
                                            <tr>
                                                <td align="center" colspan="14">
                                                    
                                                </td>
                                                
                                                <td>
                                                    <button type="submit" class="btn btn-info m-r-20">Save</button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        
                                    <?php } ?>
                            </div>
                        </div>
                    </form>
                    <div class="card-body " id="bar-parent5">
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Go</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        <!-- close form here -->
    </div>
</div>
@endsection()
