@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Report';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> Report</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">Department </label>
                                        <div class="col-lg-3 col-md-3">
                                        <input type="text" class="form-control" value="pharmacy">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Item
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control  sale_item_name" 
                                            value="{{@$post_data['sale_item_name']}}">
                                            <input type="hidden" name="item_id" id="item_id" class=" form-control item_id">
                                            <div class="form-group row show_items_name"></div>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Date
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control mdl-textfield__input" name="search_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-8 col-md-8"></div>
                                      
                                        <div class="col-lg-4 col-md-4">
                                            <div style="float:right;">
                                                <button type="submit" class="btn btn-info m-r-20" >Submit</button>
                                                <a href="javascript:void(0)" class="btn btn-default" onclick="print_function('sale_print_receipt')">Print</a>
                                                <a href="javascript:void(0)" class="btn btn-info m-r-20">Excel</a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Type	</th>
                                        <th nowrap> Item Name		 </th>
                                        <th nowrap> Genric Name	 </th>
                                        <th nowrap> VEN </th>
                                        <th nowrap> Drugs Type		 </th>
                                        <th nowrap> Packing	 </th>
                                        <th nowrap> Batch Code </th>
                                        <th nowrap> Exp Date</th>
                                        <th nowrap> Tax	 </th>
                                        <th nowrap> Qty	</th>
                                        <th nowrap> PTR/Qty </th>
                                        <th nowrap> MRP(Strip/Pkt) </th>
                                        <th nowrap> Amount(PTRxQty)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1;
                                        if(count($results)>0){
                                            foreach($results as $result){
                                    ?>
                                    <tr>
                                        <td>{{$i++;}}
                                        <td>OP</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{@get_ph_item_master($result->item_id)->ph_generic_name}}</td>
                                        <td>{{@get_ph_item_master($result->item_id)->ven_name}}</td>
                                        <td>{{@get_ph_item_master($result->item_id)->ph_schdule_drug_name}}</td>
                                        <td>{{$result->item_unit}}</td>
                                        <td>{{$result->batch_no}}</td>
                                        <td>{{$result->exp_date}}</td>
                                        <td>{{$result->item_tax}}</td>
                                        <td>{{$result->loose_qty}}</td>
                                        <td>{{$result->ptr}}</td>
                                        <td>{{$result->mrp}}</td>
                                        <td>N/A</td>
                                    </tr>
                                    <?php } } else{?>
                                    <tr>
                                        <td colspan="14">No Data Found</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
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
<br><br>
<br><br>
@endsection()
