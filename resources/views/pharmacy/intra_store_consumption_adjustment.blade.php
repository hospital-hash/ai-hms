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
                            <form method="post" action="{{url($page_data['store_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Adjust. Type </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select name="adjustment_type" class="form-control">
                                            <option selected="selected" value="adjustment">Adjustment</option>
                                            <!-- <option value="loss">Loss</option>
                                            <option value="breakage">Breakage</option> -->
                                            <option value="consumption">Consumption</option>
                                        </select>
                                        </div>
                                        <label class=" col-lg-2  col-lg-2 control-label">Store</label>
                                        <div class=" col-lg-2  col-lg-2">
                                            <select name="intra_store_id" id="intra_store_id" class="select_class">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    $stores = DB::table('ph_intra_stores')->where(['status'=>null])->get();
                                                ?>
                                                @foreach($stores as $store)
                                                <option value="{{$store->id}}">{{$store->name}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="store_id" class="store_id" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Dep. Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="department_type" value="OP">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Item Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class="form-control intra_store_item_name">
                                            <input type="hidden" name="item_id" id="item_id" class=" form-control item_id">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="adjustment_date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Batch
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="batch_no" id="batch_no" class="form-control  batch_no" readonly>
                                            <input type="hidden" name="batch_id" class="batch_id">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-12 col-md-12 intra_store_items">

                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Exp Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="exp_date" id="exp_date" class="form-control  exp_date" placeholder="DD/YYYY" required readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	PTR
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control item_ptr" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	MRP
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="item_mrp" id="item_mrp" class="form-control  item_mrp" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	System Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden"  class="form-control  item_sys_qty">
                                            <input type="text" name="loose_quantity" id="item_sys_qty" class="form-control  item_sys_qty" readonly>
                                        </div>
                                        <!-- <label class="col-lg-2 col-md-2 control-label">	Loose Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden"  class="form-control  item_loose_qty">
                                            <input type="text" name="loose_quantity" id="store_loose_quantity" class="form-control  store_loose_quantity" placeholder="Loose Qty" readonly>
                                        </div> -->
                                        <label class="col-lg-2 col-md-2 control-label">	Unit
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="item_unit" id="item_unit" class="form-control item_unit" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Category
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="item_category" id="item_category" class="form-control item_category" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Adjust Qty.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control adjustment_quantity allow_only_mobile_number" name="adjustment_quantity" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2" required>
                                            <input type="text" class="form-control remarks" name="remarks">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>                
                        </div>
            
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
