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
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:15px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <?php if($id){?>
                            <form method="post" action="{{url('pharmacy/transaction/sale/update-sale-session-cart-item/'.$id)}}">
                            <?php }else{?>
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/intra-batch-stock')}}">
                            <?php }?>
                                @csrf
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th> Intra Store </th>
                                            <th> Item </th>
                                            <th> Unit </th>
                                            <th> Batch </th>
                                            <th> Exp Date </th>
                                            <th>PTR </th>
                                            <th> MRP </th>
                                            <th> Pack Qty </th>
                                            <th> Loose Qty </th>
                                            <th>  </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>
                                                <select class="form-control" name="intra_store_id" required>
                                                    <option value="">Select One</option>
                                                    @foreach($page_data['pharmacy_intra_store'] as $intraStore)
                                                    <option value="{{$intraStore->id}}">{{$intraStore->name}}</option>
                                                    @endforeach()
                                                </select>
                                            </td>
                                            <td>
                                                
                                                <input type="text" name="item_name" autocomplete="off" autofill="off" id="item_name" value="{{$qry->item_name}}" class=" form-control pharmacy_purchase_sale_input item_name" required style="width:100px;">
                                                <input type="hidden" name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="{{$qry->item_id}}">
                                            </td>
                                            <td>
                                                <input type="text" name="item_unit" value="{{$qry->item_unit}}" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly required style="width:35px">
                                            </td>
                                            <td>
                                                <input type="text" name="batch_no" value="{{$qry->batch_no}}" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" required style="width: 75px;">
                                            </td>
                                            <td>
                                                <input type="month" name="exp_date" id="exp_date" value="{{$qry->exp_date}}" class="form-control pharmacy_purchase_sale_input exp_date" required style="width: 143px;">
                                            </td>
                                            <td>
                                                <input type="text" name="item_ptr" id="item_ptr" value="{{$qry->item_ptr}}" class="form-control pharmacy_purchase_sale_input item_ptr" required>
                                            </td>
                                            <td>
                                                <input type="text" name="item_mrp" id="item_mrp" value="{{$qry->item_mrp}}" class="form-control pharmacy_purchase_sale_input item_mrp"  required>
                                            </td>
                                            <td>
                                                <input type="text" name="pack_qty" id="pack_qty" value="{{$qry->pack_qty}}" class="form-control pharmacy_purchase_sale_input pack_qty" required>
                                            </td>
                                            <td>
                                                <input type="text" name="loose_qty" id="loose_qty" value="{{$qry->loose_qty}}" class="form-control pharmacy_purchase_sale_input loose_qty" required>
                                            </td>
                                            <td nowrap>
                                                <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="<?php if($session_cart_id){ echo 'Update';}else{ echo 'Add';}?>">
                                                
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="col-md-6 show_items">

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()
