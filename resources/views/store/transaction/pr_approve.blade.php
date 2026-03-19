@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{url('store/transaction/purchase/pr-approve-status')}}" autocomplete="off">
                        @csrf
                            <div class="card-body" id="bar-parent5">
                                <div class="row">              
                                        <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> PR No.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                                <select class="select_class" name="pr_no" onchange="location= this.value;">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['results'] as $result)
                                                <option value="{{url('store/transaction/purchase/'.$result->id.'/pr-approve/'.$result->timestamp)}}" <?php if($result->id==$page_data['row']->id){ echo 'selected';}?> >{{$result->pr_no}}</option>
                                                @endforeach()
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            {{$page_data['row']->request_date}}
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Requester
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            {{strtoupper($page_data['row']->created_by_name)}}
                                        </div>
                                    </div>
                                    
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Remark/Purcahase
                                        </label>
                                        <div class="col-lg-10 col-md-10">
                                                <input type="text" class="form-control" name="remarks" readonly value="{{$page_data['row']->remarks}}">
                                        </div>
                                    </div>
                                </div>
                                </div>   
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"  id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                            <th nowrap> Sr. No.     </th>
                                            <th nowrap> Item        </th>
                                            <th nowrap> Batch        </th>
                                            <th nowrap> Unit     </th>
                                            <th nowrap> Quantity </th>
                                            <th nowrap> Request Reason </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if($page_data['carts'])
                                        {
                                            foreach($page_data['carts'] as $cart)
                                            {
                                        ?>
                                        <tr align="center">
                                            <td>{{$i++}}</td>
                                            <td>{{$cart->item_name}}</td>
                                            <td>{{$cart->batch_no}}</td>
                                            <td>{{get_store_store_unit_master_by_id(get_store_item_master_by_id($cart->item_id)->store_unit_id)->name}}</td>
                                            <td>{{$cart->request_qty}}</td>
                                            <td>{{$cart->request_reason}}</td>
                                        </tr>
                                        <?php } }?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-body" id="bar-parent5">
                                <div class="row">              
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="request_id" value="{{$id}}">
                                            <input type="hidden" name="timestamps" value="{{$timestamp}}">
                                            <input type="submit" name="status" value="Approve" class="btn btn-info m-r-20"/>
                                            <input type="submit" name="status" value="Reject" class="btn btn-info m-r-20"/>
                                        </div>
                                    </div>
                                    
                                </div>   
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
