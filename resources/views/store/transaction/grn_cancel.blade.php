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
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Grn Number
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="grn_number" value="<?php echo @$post_data['grn_number'];?>" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Vendor Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="<?php echo @$page_data['row']->vendor_name;?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="<?php echo @$page_data['row']->created_at;?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </form>
                        </div>
                        <?php if($page_data['carts']){?>
                        <form method="post" action="{{url('store/transaction/store/store-grn-cancel')}}" id="save_grn_purchase_cart" autocomplete="off">
                            @csrf
                            
                            <input type="hidden" name="grn_no" value="{{@$post_data['grn_number']}}">
                            <div class="table-scrollable" id="sale_print_receipt">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Item Name		</th>
                                            <th nowrap> Unit	 </th>
                                            <th nowrap> Batch </th>
                                            <th nowrap> Model </th>
                                            <th nowrap> Exp		</th>
                                            <th nowrap> Company	 </th>
                                            <th nowrap> Quantity </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            foreach($page_data['carts'] as $result)
                                            {
                                        ?>
                                        <tr>
                                            <td>{{$i++}}</td>
                                            <td>{{$result->item_name}}</td>
                                            <td>{{$result->item_unit_name}}</td>
                                            <td>{{$result->batch_no}}</td>
                                            <td>{{$result->model_no}}</td>
                                            <td>{{$result->exp_date}}</td>
                                            <td>{{$result->company_name}}</td>
                                            <td>{{$result->rquired_qty + $result->free_qty}}</td>
                                        </tr>
                                        <?php  }?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <div class="form-group row">
                                <label class="col-lg-11 col-md-11 control-label"> 
                                </label>
                                <div class="col-lg-1 col-md-1">
                                    <button type="submit" class="btn btn-info m-r-20">Cancel Grn</button>
                                </div>
                            </div>
                        </form>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
