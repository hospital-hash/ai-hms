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
                            <form method="post" action="" id="intraStoreReturn" autocomplete="off" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Type
                                        </label>
                                        <div class="col-lg-8 col-md-8">
                                            <input type="radio" name="issue_type" checked value="Pharmacy">&nbsp; Pharmacy &nbsp; &nbsp; &nbsp; 
                                            <input type="radio" name="issue_type" disabled value="Kits">&nbsp; Kits 
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <a href="{{url('pharmacy/transaction/intra-store/intra-store-return-report')}}" class="btn btn-info m-r-20" style="float:right;">Search</a>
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
                                                @forelse($page_data['pharmacy_intra_store'] as $pharmacy_intra_store)
                                                <option value="{{$pharmacy_intra_store->id}}">{{$pharmacy_intra_store->name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <br><br>
                                    <div class="row">
                                        <div class="table-scrollable">
                                            <table class="table table-striped table-hover full-width">
                                                <thead>
                                                    <tr class="theade_tr_style">
                                                        <th> Sr No	 </th>
                                                        <th> Item </th>
                                                        <th> Unit </th>
                                                        <th> Category </th>
                                                        <th> Batch </th>
                                                        <th> Exp Date </th>
                                                        <th>MRP </th>
                                                        <th> Pack Qty </th>
                                                        <th> Loose Qty </th>
                                                        <th> SGST</th>
                                                        <th> CGST </th>
                                                        <th> Tax Amt </th>
                                                        <th> Amt </th>
                                                        <th>  </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="odd gradeX">
                                                        <td>1</td>
                                                        <td>
                                                            <input type="hidden" name="store_id" class="store_id" required>
                                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control pharmacy_purchase_sale_input intra_store_item_name" style="width:250px;">
                                                            <input type="hidden" name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_unit" id="item_unit" class="form-control  pharmacy_purchase_sale_input item_unit" readonly style="width:35px">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_category" id="item_category" class="form-control pharmacy_purchase_sale_input item_category" readonly style="width: 75px;">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="batch_no" id="batch_no" class="form-control pharmacy_purchase_sale_input batch_no" style="width: 75px;"  readonly>
                                                            <input type="hidden" name="batch_id" class="batch_id">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="exp_date" id="exp_date" class="form-control pharmacy_purchase_sale_input exp_date" placeholder="DD/YYYY" required style="width: 143px;" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_mrp" id="item_mrp" class="form-control pharmacy_purchase_sale_input item_mrp" placeholder="MRP" readonly>
                                                        </td>
                                                        
                                                        <td>
                                                            <input type="hidden" value="" class="item_sys_qty" id="item_sys_qty">
                                                            <input type="text" name="pack_quantity" id="store_pack_quantity" class="form-control pharmacy_purchase_sale_input store_pack_quantity" placeholder="Pack Qty">
                                                        </td>
                                                        <td>
                                                        <input type="hidden"  class="form-control pharmacy_purchase_sale_input item_loose_qty">
                                                            <input type="text" name="loose_quantity" id="store_loose_quantity" class="form-control pharmacy_purchase_sale_input store_loose_quantity" placeholder="Loose Qty" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_sgst" id="item_sgst" class="form-control pharmacy_purchase_sale_input item_sgst" placeholder="0" readonly style="width:35px">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_cgst" id="item_cgst" class="form-control pharmacy_purchase_sale_input item_cgst" placeholder="0" readonly style="width:35px">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="sale_tax_amt" id="sale_tax_amt" class="form-control pharmacy_purchase_sale_input sale_tax_amt" placeholder="0" readonly >
                                                        </td>
                                                        <td>
                                                            <input type="text" name="sale_item_amount" id="sale_item_amount" class="form-control pharmacy_purchase_sale_input sale_item_amount" placeholder="0" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="Add"  data-sessionStoreUrl="{{url('pharmacy/transaction/intra-store/store-return-from-department-session-cart')}}">
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="col-md-6 intra_store_items">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <br>
                        <div class="show_issue_item">
                                <?php
                                    $carts = DB::table('ph_intra_store_return_session_carts')->where(['session_id'=>Session::get('intra_store_return')])->get();
                                    if(count($carts)>0){ $i=1;
                                        $base_amt = 0; $tax_amt = 0; $round_of = 0; $net_amount = 0;
                                ?>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th> Sr No	 </th>
                                                <th> Item </th>
                                                <th> Unit </th>
                                                <th> Category </th>
                                                <th> Batch </th>
                                                <th> Exp Date </th>
                                                <th> MRP </th>
                                                <th> Loose Qty </th>
                                                <th> SGST</th>
                                                <th> CGST </th>
                                                <th> Tax Amt </th>
                                                <th> Amt </th>
                                                <th>  </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($carts as $cart)
                                            @php
                                                @$base_amt += $cart->sale_item_amount;
                                                @$tax_amt += $cart->sale_tax_amt;
                            
                                            @endphp
                                            <tr class="odd gradeX">
                                                <td>{{$i++}}</td>
                                                <td>{{$cart->item_name}}</td>
                                                <td>{{$cart->item_unit}}</td>
                                                <td>{{$cart->item_category}}</td>
                                                <td>{{$cart->batch_no}}</td>
                                                <td>{{$cart->exp_date}}</td>
                                                <td>{{$cart->item_mrp}}</td>
                                                <td>{{$cart->loose_quantity}}</td>
                                                <td>{{$cart->item_sgst}}</td>
                                                <td>{{$cart->item_cgst}}</td>
                                                <td>{{$cart->sale_tax_amt}}</td>
                                                <td>{{$cart->sale_item_amount}}</td>
                                                <td>
                                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 remove_issue_item" data-id="{{$cart->id}}" >Delete</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <?php }
                                    $total_net_amt = @$base_amt + @$tax_amt;
                                ?>
                                <br><br>
                                </form>
                               
                                <div class="row">
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Base Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="base_amount" id="base_amount" readonly required value="{{(is_float(@$base_amt)) ? @$base_amt : @$base_amt.'.00'}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Tax Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="tax_amount" id="tax_amount" readonly required value="{{(is_float(@$tax_amt)) ? @$tax_amt : @$tax_amt.'.00'}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Round off  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="round_of" id="round_of" readonly required value="{{substr($total_net_amt, 2)}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class=" col-lg-8  col-lg-8"></div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Net Amount  </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input class="form-control" name="net_amount" id="net_amount" readonly required value="{{(is_float(@$total_net_amt)) ? @$total_net_amt : @$total_net_amt.'.00'}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-intra-store-return')}}" id="" autocomplete="off" class="submit_form">
                            @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <div class=" col-lg-9  col-lg-9"></div>
                                        <label class=" col-lg-1  col-lg-1 control-label"> </label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <input type="hidden" name="store_id" class="store_id" required>
                                            <button type="reset" style="float:right;" class="btn btn-info m-r-20">Reset</button>
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Save</button>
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
<br><br>
@endsection()
