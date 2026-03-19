@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
                    <form action="{{url('store/transaction/purchase/store-purchase-requisition')}}" method="post">
                        @csrf()
                        <div class="card-body">
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <input type="radio" class="" name="value" value="">PR
                                            <input type="radio" class="" name="value" value="">Auto PR
                                        </div> 
                                    </div>
                                        <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label"> PR No. <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                                <input type="text" class="form-control" required name="value" value="<?php echo 'CRP'.time();?>" readonly="readonly">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label"> Date <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" required name="value" value="<?php echo date('d-m-Y');?>"  readonly="readonly">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label"> Intra Store <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                                <select class="select_class" name="intra_store_id" required="required">
                                                <option value="">~~Select One~~</option>
                                                @foreach($page_data['intra_store'] as $intra_store)
                                                <option value="{{$intra_store->id}}">{{$intra_store->name}}</option>
                                                @endforeach()
                                            </select>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                                <th nowrap> Item    </th>
                                                <th nowrap> Item Code        </th>
                                                <!-- <th nowrap> Batch</th> -->
                                                <th nowrap> Stock Qty     </th>
                                                <th nowrap> Dep Req Qty </th>
                                                <th nowrap> Qty</th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Request Reason </th>
                                                <th nowrap>Add</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr align="center">
                                                <td>
                                                    <input type="text" class="form-control" id="store_item_name" name="store_item_name" autocomplete="off" data-url="{{url('store/get-store-item-by-item-name')}}">
                                                    <input type="hidden" name="store_item_id" id="store_item_id">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="store_item_code" id="store_item_code" readonly="readonly">
                                                    <input type="hidden" autocomplete="off" class="form-control" name="batch_no" id="batch_no" value="" readonly>
                                                </td>
                                                <!-- <td>
                                                    <input type="text" autocomplete="off" class="form-control" name="batch_no" id="batch_no" value="" readonly>
                                                </td> -->
                                                <td><input type="text" class="form-control" name="" id="item_stock" readonly="readonly"></td>
                                                <td><input type="text" class="form-control" name="dep_stock_qty" id="dep_stock_qty" readonly="readonly"></span></td>
                                                <td><input type="text" class="form-control" name="request_qty" id="request_qty"></td>
                                                <td><input type="text" id="item_unit_name"  class="form-control" readonly style="width:100px;"></td>
                                                <td>
                                                    <select class="select_class" name="request_reason" id="request_reason">
                                                    <option value="">~~Select One~~</option>
                                                    <option value="stock">Stock</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="consumption">Consumption</option>
                                                    </select>
                                                </td>
                                                
                                                <td>
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" id="store_purchase_req_in_session_cart" data-url="{{url('store/transaction/purchase/store_purchase_req_in_session_cart')}}">Add</a> 
                                                    
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" id="update_request_btn" data-url="{{url('store/transaction/purchase/update_per_req_session_cart')}}">Update</a>
                                                    <input type="hidden" id="session_cart_id" value="">
                                                </td>
                                            </tr>
                                            <?//php } }?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6 show_store_item_name">
                                                    
                                </div>
                            </div><br>
                            <div class="return_response_div">
                                @php 
                                    $purchase_request_session_id = Session::get('purchase_request_session_id');
                                    $pr_req_session_carts = DB::table('store_purchase_requisition_session_carts')->where(['session_id'=>$purchase_request_session_id])->get();
                                @endphp
                                @if(count($pr_req_session_carts) > 0)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Item Code</th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Stock Qty.</th>
                                                <th nowrap> Dep Req. Qty.</th>
                                                <th nowrap> Req. Qty.</th>
                                                <th nowrap> Company</th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i=1; @endphp
                                            @foreach($pr_req_session_carts as $session_cart)
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$session_cart->item_name}}</td>
                                                <td>{{$session_cart->item_code}}</td>
                                                <td>{{get_store_item_master_by_id($session_cart->item_id)->store_unit_name}}</td>
                                                <td>{{$session_cart->stock_qty}}</td>
                                                <td>{{$session_cart->dep_req_qty}}</td>
                                                <td>{{$session_cart->request_qty}}</td>
                                                <td>{{$session_cart->request_reason}}</td>
                                                <td>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" onclick="return confirm('want to update!')" data-post_url="{{url('store/transaction/purchase/edit_pur_req_item')}}" class="btn btn-primary btn-xs edit_pur_req_item">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" class="btn btn-danger btn-xs remove_per_req_session_cart" data-post_url="{{url('store/transaction/purchase/remove_per_req_session_cart')}}" onclick="return confirm('want to delete!')">
                                                        <i class="fa fa-trash-o "></i>
                                                    </a>
                                                    
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    
                                </div>
                                <br>
                                @endif
                            </div>
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-1 col-md-1 control-label"> Employee
                                    </label>
                                    <div class="col-lg-3 col-md-3">{{strtoupper(Auth()->User()->name)}}</div>
                                    <label class="col-lg-1 col-md-1 control-label"> 
                                    </label>
                                    <div class="col-lg-3 col-md-3"> </div>
                                    <label class="col-lg-1 col-md-1 control-label">Remarks
                                    </label>
                                    <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="remarks" required="required">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-10 offset-sm-10" align="right">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="{{$page_data['page_url']}}" class="btn btn-info m-r-20">Reset</a>
                                    </div>  
                                </div>
                                
                            </div><br>
                            
                            <div class="table-scrollable" id="sale_print_receipt">
                                <table class="table table-striped table-hover full-width"  id="example4" width="300px">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                            <th nowrap>Sr.No.    </th>
                                            <th nowrap> PR No.        </th>
                                            <th nowrap> Purchase Requested Date     </th>
                                            <!-- <th nowrap>Edit</th> -->
                                            <th nowrap> Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if(count($page_data['pre_reqs'])>0)
                                        {
                                            foreach($page_data['pre_reqs'] as $result)
                                            {
                                        ?>
                                        <tr align="center">
                                            <td>{{$i++}}</td>
                                            <td>{{$result->pr_no}}</td>
                                            <td>{{$result->request_date}}</td>
                                            
                                            <!-- <td>
                                                <a harf="javascript:void(0)" class="btn btn-info m-r-20">Edit</button>       
                                            </td> -->
                                            <td>
                                                <a href="{{url('store/transaction/purchase/'.$result->id.'/purchase-requisition-invoice/'.$result->timestamp)}}" class="btn btn-info btn-xs" onclick="return confirm('want to Delete!')">
                                                    Delete
                                                </a>
                                                <a href="{{url('store/transaction/purchase/'.$result->id.'/purchase-requisition-invoice/'.$result->timestamp)}}" target="blank" class="btn btn-info btn-xs">
                                                    Print
                                                </a>
                                            
                                            </td>
                                        </tr>
                                        <?php } }?>
                                    </tbody>
                                </table>
                            </div>
                        </div>           
                    </form>
                               

                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
