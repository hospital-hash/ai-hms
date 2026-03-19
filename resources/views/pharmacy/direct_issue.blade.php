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
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                       
                        <div class="card-body " id="bar-parent5">
                            <?php if($id){?>
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/update-session-cart-item-direct-issue/'.$id)}}" autocomplete="off" class="submit_form">
                            <?php }else{?>
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-direct-issue')}}" autocomplete="off" class="submit_form">
                            <?php }?>
                            
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="radio" name="issue_type" checked value="Pharmacy">&nbsp; Pharmacy &nbsp; &nbsp; &nbsp; 
                                        <input type="radio" name="issue_type" disabled value="Kits">&nbsp; Kits 
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">Issue No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" readonly class="form-control" name="issue_no" value="DISI{{time()}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label"> Issue Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="adjustment_date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">From Department</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="from_department_id" required class="form-control">
                                                @forelse($page_data['pharmacy_intra_store'] as $pharmacy_intra_store)
                                                <option value="{{$pharmacy_intra_store->id}}">{{$pharmacy_intra_store->name}}</option>
                                                @empty

                                                @endforelse
                                                
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">To Department</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="to_department_id" required class="form-control">
                                                <option value="">~~Select One~~</option>
                                                @forelse($results as $result)
                                                <option value="{{$result->id}}">{{$result->name}}</option>
                                                @empty

                                                @endforelse
                                                
                                            </select>
                                        </div>
                                       
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label">	Item Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="sale_item_name" value="{{$page_data['cart']->item_name}}" autocomplete="off" id="sale_item_name" class="form-control  sale_item_name">
                                            <input type="hidden" name="item_id" value="{{$page_data['cart']->item_id}}" id="item_id" class="item_id">
                                            
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">	Batch
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="batch_no" value="{{$page_data['cart']->batch_no}}" id="batch_no" class="form-control batch_no"  readonly>
                                            <input type="hidden" name="batch_id" value="{{$page_data['cart']->batch_id}}" class="batch_id">
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">	PTR
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control item_ptr" value="{{$page_data['cart']->item_ptr}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-12 col-md-12">
                                            <span class="show_items"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label">	Exp Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" id="exp_date" value="{{$page_data['cart']->exp_date}}" class="form-control exp_date" readonly>
                                        </div>
                                       
                                        <label class="col-lg-2 col-lg-2 control-label">	MRP
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control item_mrp" value="{{$page_data['cart']->item_mrp}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">	Batch Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="item_sys_qty" value="{{$page_data['cart']->item_sys_qty}}" class="form-control item_sys_qty" id="item_sys_qty" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-lg-2 control-label">	Pack Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control pack_qty" name="pack_qty" value="{{$page_data['cart']->pack_qty}}">
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">	Unit
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control item_unit" value="{{$page_data['cart']->item_unit}}" id="item_unit" name="item_unit" readonly>
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">	Issued Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="number" class="form-control issue_quantity" name="issue_quantity" value="{{$page_data['cart']->issue_quantity}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <label class="col-lg-2 col-lg-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" <?php if($id){echo '';}else{echo 'required';}?> class="form-control remarks" name="remarks">
                                        </div>
                                        <label class="col-lg-2 col-lg-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <?php if($id){?>
                                            <button type="submit" class="btn btn-info m-r-20">Update</button>
                                            <?php }else{?>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 add_item_in_cart">Add</a>
                                            <?php }?>
                                        </div>
                                    </div>
                                    
                                    <div class="card" >
                                        <div class="card-body ">
                                            <div class="table-scrollable direct_issue_session_cart">
                                                <table class="table table-striped table-hover full-width"
                                                    id="example4">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th> Item Name </th>
                                                            <th> Batch No </th>
                                                            <th> Exp Date</th>
                                                            <th> PTR </th>
                                                            <th> MRP </th>
                                                            <th> Total Amt </th>
                                                            <th> Batch Qty </th>
                                                            <th> Pack Qty</th>
                                                            <th> Unit </th>
                                                            <th> Issue Qty</th> 
                                                            <th> Action </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="cart_tbody">
                                                        <?php 
                                                             $session_id = Session::get('requisition_session_cart');
                                                             $cart_qrys = DB::table('ph_intra_direct_issue_session_carts')->where('session_id',$session_id)->get();
                                                             $total_amt = 0;
                                                             if(count($cart_qrys)>0){
                                                            foreach($cart_qrys as $cart_qry){
                                                                // $total_amt += $cart_qry->item_ptr*$cart_qry->pack_qty;
                                                                $ptr_amt = $cart_qry->item_ptr*$cart_qry->pack_qty;
                                                                if(get_admin_ph_is_department_issue_schemes_by_id(1)->scheme_type=='percent')
                                                                {
                                                                    $net_ptr_scheme_amt  = ($ptr_amt *  get_admin_ph_is_department_issue_schemes_by_id(1)->scheme_type_amt)/100;
                                                                }
                                                                else
                                                                {
                                                                    $net_ptr_scheme_amt  = get_admin_ph_is_department_issue_schemes_by_id(1)->scheme_type_amt;
                                                                }
                                                                $total_amt += ($net_ptr_scheme_amt + $ptr_amt);
                                                            
                                                        ?>
                                                        <tr class="odd gradeX">
                                                            <td>{{$cart_qry->item_name}}</td>
                                                            <td>{{$cart_qry->batch_no}}</td>
                                                            <td>{{$cart_qry->exp_date}}</td>
                                                            <td>{{$cart_qry->item_ptr}}</td>
                                                            <td>{{$cart_qry->item_mrp}}</td>
                                                            <!--<td>{{get_admin_ph_is_department_issue_schemes_by_id(1)->scheme_type_amt.' '.get_admin_ph_is_department_issue_schemes_by_id(1)->scheme_type}}</td>-->
                                                            <td>{{number_format(($net_ptr_scheme_amt + $ptr_amt),2)}}</td>
                                                            <td>{{$cart_qry->item_sys_qty}}</td>
                                                            <td>{{$cart_qry->pack_qty}}</td>
                                                            <td>{{$cart_qry->item_unit}}</td>
                                                            <td>{{$cart_qry->issue_quantity}}</td>
                                                            <td>
                                                                <a href="{{url('pharmacy/transaction/intra-store/edit-session-cart-item-direct-issue/'.$cart_qry->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                                <i class="fa fa-pencil"></i>
                                                                </a>
                                                                <a href="javascript:void(0)" class="btn btn-danger btn-xs  remove_direct_issue_cart_item" id="remove_direct_issue_cart_item" data-cart_id="{{$cart_qry->id}}">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        
                                                        <?php } ?>
                                                        <tr class="odd gradeX">
                                                            <td colspan="9"></td>
                                                            <td><strong style="float:right">Total Amount</strong></td>
                                                            <td><strong style="float:right">{{round($total_amt)}}.00</strong></td>
                                                        </tr>
                                                        <?php } ?>
                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-lg-1o control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <div class="col-lg-2 col-md-2">
                                            <button type="button" class="btn btn-info m-r-20">Go</button>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
