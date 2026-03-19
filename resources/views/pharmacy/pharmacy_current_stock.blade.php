@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">Item
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                                <input list="browsers" name="item_id" id="item_id" class="select_class" placeholder="All">
                                                <datalist id="browsers">
                                                @foreach($page_data['item'] as $item)
                                                    <option value="{{@$item->name}}" <?php if($post_data['item_id']==$item->name){ echo 'selected';}?>>
                                                @endforeach
                                                </datalist>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            <a href="{{url('pharmacy/report/sale-report/pharmacy-live-stock')}}" style="float:right;" class="btn btn-info m-r-20">Live Stock</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{url(global_hospital_image())}}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Item </th>
                                        <th nowrap> Batch</th>
                                        <th nowrap> Unit </th>
                                        <th nowrap> Formula Name </th>
                                        <th nowrap> Expiry </th>
                                        <th nowrap> MRP </th>
                                        <th nowrap> PTR </th>
                                        <th nowrap> Loose Qty</th>
                                        <th nowrap> MRP (Loose) </th>
                                        <th nowrap> PTR (Loose)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        $totalMrp=0; $totalPtr=0;$totalLooseQty=0;
                                        foreach($results as $result){
                                        if($result->loose_qty>0){
                                        $totalMrp += $result->batch_mrp;
                                        $totalPtr += $result->batch_ptr;
                                        $totalLooseQty += $result->loose_qty;
                                        $packQty = $result->loose_qty / $result->batch_unit;
                                        $mrpLoose = $packQty * $result->batch_mrp;
                                        $ptrLoose = $packQty * $result->batch_ptr;
                                        $totalMrpLoose += $mrpLoose;
                                        $totalPtrLoose += $ptrLoose;
                                        
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->batch_item_name}}</td>
                                        <td nowrap>{{$result->batch_batch_no}}</td>
                                        <td nowrap><span style="float:right;">{{$result->batch_unit}}</span></td>
                                        <td nowrap="nowrap">
                                            <?php
                                                $formulas = explode(', ',@$result->item_ph_generic_name);
                                                for($i=0; $i<count($formulas); $i++)
                                                {
                                                    echo $formulas[$i].'<br>';
                                                }
                                                // print_r($formulas);
                                            ?>
                                        </td>
                                        <td nowrap>{{$result->expiry_date}}</td>
                                        <td nowrap><span style="float:right;"><strong>{{$result->batch_mrp}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{number_format($result->batch_ptr,2)}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{number_format($result->loose_qty,2)}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{number_format($mrpLoose,2)}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{number_format($ptrLoose,2)}}</strong></span></td>
                                    </tr>
                                    <?php } }?>
                                    <tr>
                                        <td colspan="5"></td>
                                        <th>Total</th>
                                        <th><span class="td_align_right">{{number_format(@$totalMrp,2)}}</span> </th>
                                        <th><span class="td_align_right">{{number_format(@$totalPtr,2)}}</span> </th>
                                        <th><span class="td_align_right">{{number_format(@$totalLooseQty,2)}}</span> </th>
                                        <th><span class="td_align_right">{{number_format(@$totalMrpLoose,2)}}</span> </th>
                                        <th><span class="td_align_right">{{number_format(@$totalPtrLoose,2)}}</span> </th>

                                    </tr>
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
@endsection()
