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
                    <div class="card-body">
                        <div class="card-body" id="bar-parent5">
                            <form method="post" action="{{url('store/transaction/intra-store/store-intra-store-return')}}"  autocomplete="off" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label"> Issue Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="adjustment_date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">From Department</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="intra_store_id" id="intra_store_id" class="select_class" data-url="{{url('pharmacy/removeAlldepartmentSessionCartItem')}}">
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($results as $result)
                                                <option value="{{$result->intra_store_id}}">{{ph_intra_stores_by_id($result->intra_store_id)->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">To Department</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="adjustment_type" class="form-control">
                                                <option value="Store">Store</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br><br>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="form-group row">
                                                <div class="col-lg-2 col-md-2">
                                                    <label>Item</label>
                                                    <input type="text" class="form-control" id="department_item_name" 
                                                    name="department_item_name" 
                                                    data-url="{{url('store/get-department-items-by-item-name')}}">
                                                    <input type="hidden" name="store_item_id" id="store_item_id" value="{{$page_data['row']->item_id}}">
                                                    <input type="hidden" name="store_item_code" id="store_item_code" value="{{$page_data['row']->item_code}}">
                                                    <input type="hidden" name="store_item_unit_id" id="store_item_unit_id" value="{{$page_data['row']->item_unit_id}}">
                                                    <input type="hidden" name="batch_id" id="batch_id" >
                                                    
                                                </div>
                                                <div class="col-lg-2 col-md-2">
                                                    <label>Unit</label>
                                                    <input type="text" class="form-control" name="item_unit_name" id="item_unit_name" readonly value="{{$page_data['row']->item_unit_name}}">
                                                </div>
                                                <div class="col-lg-2 col-md-2">
                                                    <label>Batch No</label>
                                                    <input type="text" class="form-control" name="batch_no" id="batch_no" readonly value="{{$page_data['row']->batch_no}}">
                                                </div>
                                                <div class="col-lg-2 col-md-2">
                                                    <label>Total Quantity</label>
                                                    <input type="text" class="form-control" name="total_quantity" id="total_quantity" readonly value="{{$page_data['row']->total_quantity}}">
                                                </div>
                                                <div class="col-lg-2 col-md-2">
                                                    <label>Return Qty</label>
                                                    <input type="text" class="form-control" name="return_qty" id="return_qty" value="{{$page_data['row']->return_qty}}">
                                                </div>
                                                <div class="col-lg-2 col-md-2">
                                                    <br>
                                                    
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_intra_store_return_session_cart" data-url="{{url('store/transaction/intra-store/intra-store-return-session-cart')}}">Add</a>
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20" id="update_indent_session_cart" data-url="{{url('store/transaction/intra-store/update-indent-session-cart')}}">Update</a>
                                                    <input type="hidden" id="session_cart_id" value="">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-4 col-md-4">
                                                    <div class="department_items">
                                                        
                                                    </div> 
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-8 col-md-8">
                                                    <div class="show_department_batch_item_name">
                                                        
                                                    </div> 
                                                </div>
                                            </div>  
                                        
                                        </div>
                                        <div class="direct_grn_session_data">
                                            @php 
                                                $department_session_cart = Session::get('department_session_cart');
                                                $indent_session_carts = DB::table('store_intra_store_return_session_carts')->where(['session_id'=>@$department_session_cart])->get();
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
                                                            <th nowrap> Batch</th>
                                                            <th nowrap> Quantity</th>
                                                            <th nowrap> Return Qty</th>
                                                            <th nowrap> Action </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    
                                                        @foreach($indent_session_carts as $session_cart)
                                                        
                                                        <tr>
                                                            <td>{{$i++}}</td>
                                                            <td>{{$session_cart->item_name}}</td>
                                                            <td>{{$session_cart->item_unit_name}}</td>
                                                            <td>{{$session_cart->batch_no}}</td>
                                                            <td>{{$session_cart->total_quantity}}</td>
                                                            <td>{{$session_cart->return_qty}}</td>
                                                            <td>
                                                                <!-- <a href="{{url('store/transaction/intra-store/edit-intra-store-return-cart-item/'.$session_cart->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                                    <i class="fa fa-pencil"></i>
                                                                </a> -->
                                                                <a href="{{url('store/transaction/intra-store/remove-intra-store-return-cart/'.$session_cart->id)}}"  class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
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
                        </div>
                        <br>
                       
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
