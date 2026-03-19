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
                    <form method="post" action="{{url('pharmacy/transaction/intra-store/store-approval-requisition')}}" id="store_pharmacy_sale" class="submit_form">
                        @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Requisition No <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-4 col-md-4">
                                        <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                            <option value="">~~ Select One ~~</option>
                                            <?php foreach($results as $result){?>
                                            <option value="{{url('pharmacy/transaction/intra-store/'.$result->requisition_no.'/get-request-requisition/'.$result->id)}}" <?php if(@$id==$result->id){echo 'selected';}?> >{{$result->requisition_no}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Date  <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="bill_date" readonly="readonly" value="{{@$page_data['result_row']->created_at}}" id="bill_date">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Intra Store <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="intra_store_name" readonly="readonly" value="{{@$page_data['result_row']->intra_store_name}}" id="intra_store_name">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">User   <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="user_name" readonly="readonly" value="{{@$page_data['result_row']->user_name}}" id="user_name" placeholder="user_name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Remarks   <span class="required_asterisk">*</span>
                                    </label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="remarks" id="remarks" value="{{@$page_data['result_row']->remarks}}" readonly="readonly">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Purpose of Request <span class="required_asterisk">*</span></label>
                                    <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="purpose_of_req" id="purpose_of_req" value="{{@$page_data['result_row']->purpose_of_request}}" readonly="readonly">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="table-scrollable">
                                <?php 
                                    $output = '';
                                    if(count(@$page_data['store_results'])>0)
                                    {?>
                                        
                                            <table class="table table-striped table-hover full-width"
                                            id="example4">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th> Sr No	 </th>
                                                    <th> Item </th>
                                                    <th> Unit </th>
                                                    <th> Category </th>
                                                    <th> Batch </th>
                                                    <th> Exp Date </th>
                                                    <th>Strip </th>
                                                    <th> Verify Qty </th>
                                                    <!-- <th> Loose Qty </th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                    <?php
                                            $i=1;
                                            foreach($page_data['store_results'] as $get_sale_session_cart){
                                            
                                    ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i}}</td>
                                                    <td>{{$get_sale_session_cart->item_name}}</td>
                                                    <td>{{$get_sale_session_cart->item_unit}}</td>
                                                    <td>{{$get_sale_session_cart->item_category}}</td>
                                                    <td>{{$get_sale_session_cart->batch_no}}</td>
                                                    <td>{{$get_sale_session_cart->exp_date}}</td>
                                                    <td>
                                                        <input type="hidden" name="request_id" value="{{$page_data['result_row']->requisition_no}}">
                                                        <input type="hidden" name="id" value="{{$page_data['result_row']->id}}">
                                                        <input type="hidden" name="order_id_{{$i}}" value="{{$get_sale_session_cart->order_id}}">
                                                        <input type="hidden" value="{{$get_sale_session_cart->req_pack_quantity}}" id="current_req_pack_qty_{{$i}}">
                                                        <input type="text" value="{{$get_sale_session_cart->req_pack_quantity}}" class="form-control current_strip"  data-row_id="{{$i}}" style="width: 30%;" name="current_strip_{{$i}}">
                                                    </td>
                                                    <td>{{$get_sale_session_cart->req_loose_quantity}}</td>
                                                </tr>
                                            <?php $i++; }?>
                                            <tr>
                                                <td align="center" colspan="6">
                                                    
                                                </td>
                                                <td>
                                                    <label for="verify_requisition">Verify Requisition</label>
                                                    <input type="radio" checked name="status" value="verify_requisition" id="verify_requisition"> &nbsp;&nbsp;&nbsp;&nbsp;
                                                    <label for="reject_requisition">Reject Requisition</label>
                                                    <input type="radio" name="status" value="reject_requisition" id="reject_requisition"> 
                                                </td>
                                                <td>
                                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>';
                                        
                                    <?php } ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- open form here -->
        <!-- close form here -->
    </div>
</div>
@endsection()
