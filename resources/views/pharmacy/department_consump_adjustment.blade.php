@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); //echo $post_data['to_date'];  dd($post_data); ?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Adjt Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="adjust_type">
                                                <option value="">All</option>
                                                <option value="adjustment" <?php if($post_data['adjust_type']=='adjustment'){echo "selected";}?> >Adjustment</option>
                                                <option value="consumption" <?php if($post_data['adjust_type']=='consumption'){echo "selected";}?>>Consumption</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Item Name   
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="sale_item_name" autocomplete="off" id="sale_item_name" class=" form-control sale_item_name" value="<?php if(@$post_data['sale_item_name']){ echo @$post_data['sale_item_name'];}?>">
                                            <input type="hidden"  name="item_id" id="item_id" class=" form-control pharmacy_purchase_sale_input item_id" value="<?php if(@$post_data['item_id']){ echo @$post_data['item_id'];}?>" >
                                            <span class="show_items_name">
                                            </span>
                                        </div>
                                        @include('search_filters.users')
                                        <?php if($type=='department'){?>
                                        @include('search_filters.pharmacy/ph_intra_store')
                                        <?php }?>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
                            <div id="excel_export_data">
                                <?php if($post_data){?>
                                <div class="row">
                                    <div class="form-group row">
                                        <?php
                                            foreach($post_data as $key => $data){
                                                if($key!='_token' && $data!=''){
                                        ?>
                                        <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  value="{{$data}}" readonly>
                                        </div> 
                                            <?php } } ?>
                                    </div>
                                </div>
                                <?php }?>
                                <?php if($results){?>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"
                                        id="example4">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap>Adjustment Type	</th>
                                                <th nowrap>Department Name	</th>
                                                <th nowrap> Item Name </th>
                                                <th nowrap> Unit</th>
                                                <th nowrap> Batch No	 </th>
                                                <th nowrap> Exp. Date	 </th>
                                                <th nowrap> Adjust Qty.	 </th>
                                                <th nowrap> User Name</th>
                                                <th nowrap> Date </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $j=1; 
                                                if(count($results)>0)
                                                {
                                                    foreach($results as $result)
                                                    {
                                            ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$result['adjustment_type']}} </td>
                                                <td nowrap>{{$result['department']}} </td>
                                                <td nowrap>{{$result['item_name']}} </td>
                                                <td nowrap>{{$result['unit']}} </td>
                                                <td nowrap>{{$result['batch_no']}} </td>
                                                <td nowrap>{{$result['expiry_date']}} </td>
                                                <td nowrap>{{$result['adjustment_qty']}} </td>
                                                <td nowrap>{{$result['user_name']}} </td>
                                                <td nowrap>{{$result['created_at']}} </td>
                                            </tr>
                                            <?php } ?>
                                           
                                            <?php }else{?>
                                            <tr>
                                                <td colspan="24" align="center">No Data Found!</td>
                                            </tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php ?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
