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
                <form action="{{url('store/transaction/intra-store/store-indent')}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Request No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo str_replace('/','',get_today_order_id('SIN','store_indents'));?>" required readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Reference No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" required name="refrance_no" value="<?php echo str_replace('/','',get_today_order_id('SINO','store_indents'));?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Date of Request
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" required class="form-control mdl-textfield__input" name="date_of_request" id="date" value="<?php if(@$post_data['date_of_request']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Intra Store
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="intra_store_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['departments'] as $department)
                                                <?php 
                                                    $user_wise_right = DB::table('ph_intra_store_user_wise')->where(['user_id'=>Auth()->User()->id,'intra_store_id'=>$department->id])->first();
                                                    if($user_wise_right){
                                                ?>  
                                                <option value="{{$department->id}}">{{$department->name}}</option>
                                                <?php }?>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" required>
                                        </div>
                                        
                                        
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <!-- close grn detail form -->
                    <!-- grn form for add item -->
                    <div class="card-body">
                        <div>
                            <div class="row">
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2">
                                        <label>Item</label>
                                        <input type="text" class="form-control store_item_name" id="batch_quantity_by_item_name" name="store_item_name" data-url="{{url('store/get-batch-total-quantity-by-item-id-name')}}">
                                        <input type="hidden" name="issue_type" id="issue_type" value="indent">
                                        <input type="hidden" name="store_item_id" id="store_item_id">
                                        <input type="hidden" name="store_item_code" id="store_item_code">
                                        <input type="hidden" name="store_item_unit_id" id="store_item_unit_id">
                                        <input type="hidden" name="batch_id" id="batch_id">
                                        
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Unit</label>
                                        <input type="text" class="form-control" name="item_unit_name" id="item_unit_name" readonly>
                                    </div>
                                    <!-- <div class="col-lg-2 col-md-2">
                                        <label>Batch No</label>
                                        <input type="text" class="form-control" name="batch_no" id="batch_no" readonly>
                                    </div> -->
                                    <div class="col-lg-2 col-md-2">
                                        <label>Store Stock</label>
                                        <input type="text" class="form-control" name="total_quantity" id="total_quantity" readonly>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <label>Request Qty</label>
                                        <input type="text" class="form-control" name="request_qty" id="request_qty">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <br>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_indent_session_cart" data-url="{{url('store/transaction/intra-store/store-indent-session-cart')}}">Add</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20" id="update_indent_session_cart" data-url="{{url('store/transaction/intra-store/update-indent-session-cart')}}">Update</a>
                                        <input type="hidden" id="session_cart_id" value="">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="show_batch_item_name">
                                            
                                        </div> 
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <div class="col-lg-8 col-md-8">
                                        <div class="show_store_batch_item_name">
                                            
                                        </div> 
                                    </div>
                                </div> -->
                               
                            </div>
                            <div class="direct_grn_session_data">
                                @php 
                                    $indent_session_id = Session::get('indent_session_id');
                                    $indent_session_carts = DB::table('store_indent_session_carts')->where(['session_id'=>@$indent_session_id])->get();
                                    $i=1;
                                @endphp
                                @if(count($indent_session_carts) > 0)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Unit</th>
                                                <!-- <th nowrap> Batch</th> -->
                                                <th nowrap> Quantity</th>
                                                <th nowrap> Request Qty</th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            @foreach($indent_session_carts as $session_cart)
                                            
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$session_cart->item_name}}</td>
                                                <td>{{$session_cart->item_unit_name}}</td>
                                                <!-- <td>{{$session_cart->batch_no}}</td> -->
                                                <td>{{$session_cart->total_quantity}}</td>
                                                <td>{{$session_cart->request_qty}}</td>
                                                <td>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" onclick="return confirm('want to update!')" data-post_url="{{url('store/transaction/intra-store/edit_indent_session_cart_item')}}" class="btn btn-primary btn-xs edit_indent_cart_item">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="javascript:void(0)" data-session_id="{{$session_cart->id}}" class="btn btn-danger btn-xs remove_store_direct_grn_cart_item" data-post_url="{{url('store/transaction/intra-store/remove_store_direct_grn_cart_item')}}" onclick="return confirm('want to delete!')">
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
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <button type="reset" class="btn btn-info m-r-20">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </form>
                <form action="{{url($page_data['page_url'])}}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <table class="table table-striped table-hover full-width"  id="example4">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No</th>
                                    <th nowrap> Intra Store</th>
                                    <th nowrap> Req. No</th>
                                    <th nowrap> Req. Date</th>
                                    <th nowrap> Issue Date</th>
                                    <th nowrap> Remarks</th>
                                    <th nowrap> User</th>
                                    <th nowrap> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($results==true){foreach($results as $result){ ?>
                                <tr class="odd gradeX">
                                    <td>{{++$i}}</td>
                                    <td>{{$result->intra_store_name}}</td>
                                    <td>{{$result->request_no}}</td>
                                    <td>{{$result->date_of_request}}</td>
                                    <td>{{$result->created_at}}</td>
                                    <td>{{$result->remarks}}</td>
                                    <td>{{$result->created_by_name}}</td>
                                    <td>
                                        <a href="{{url('store/transaction/intra-store/'.$result->id.'/indent-invoice/'.$result->time_stamps)}}" target="blank" class="btn btn-info m-r-20">Print</a>
                                    </td>
                                </tr>

                                <?php } }?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
