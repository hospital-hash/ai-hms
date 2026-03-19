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
                                        @include('search_filters.from_date')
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
                                        <label class="col-lg-2 col-md-2 control-label">	Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="store_id">
                                                <option value="">All</option>
                                                @foreach($page_data['intra_store'] as $intra_store)
                                                    <option value="{{@$intra_store->id}}" <?php if($post_data['store_id']==$intra_store->id){ echo 'selected';}?> >{{@$intra_store->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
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
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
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
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Department </th>
                                        <th nowrap> Item </th>
                                        <th nowrap> Batch</th>
                                        <th nowrap> Formula Name </th>
                                        <th nowrap> Unit </th>
                                        <th nowrap> Expiry </th>
                                        <th nowrap> MRP </th>
                                        <th nowrap> Lose MRP </th>
                                        <th nowrap> Pack PTR </th>
                                        <th nowrap> Lose PTR </th>
                                        <!-- <th nowrap> Pack Qty </th> -->
                                        <th nowrap> Loose Qty</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        if(count($results)>0)
                                        {
                                        $j=1; 
                                        $totalMrp = 0; $totalPPtr=0; $totalLPtr=0; $totalLty=0; $totalPQty=0;
                                        foreach($results as $result){
                                            $department = [];//DB::table('ph_intra_stores')->select('id','name')->where(['id'=>$result->dep_batch_intra_store_id])->first();
                                            if($result->loose_qty>0){
                                                
                                                $loose_ptr = ($result->dep_batch_ptr/$result->dep_batch_unit)*$result->loose_qty;
                                                $loose_mrp = ($result->dep_batch_mrp/$result->dep_batch_unit)*$result->loose_qty;
                                                
                                                
                                                
                                                $totalMrp += $result->dep_batch_mrp; 
                                                $totalPPtr += $result->dep_batch_ptr; 
                                                $totalLPtr += $loose_ptr;//$result->dep_batch_ptr; 
                                                $totalLMrp += $loose_mrp;//$result->dep_batch_ptr; 
                                                $totalLty += $result->loose_qty; 
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->ph_intra_stores_name}}</td>
                                        <td nowrap>{{$result->dep_batch_item_name}}</td>
                                        <td nowrap>{{$result->dep_batch_batch_no}}</td>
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
                                        <td nowrap><span style="float:right;">{{$result->dep_batch_unit}}</span></td>
                                        <td nowrap>{{$result->expiry_date}}</td>
                                        <td nowrap><span style="float:right;"><strong>{{$result->dep_batch_mrp}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{$loose_mrp}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{$result->dep_batch_ptr}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{$loose_ptr}}</strong></span></td>
                                        <td nowrap><span style="float:right;"><strong>{{$result->loose_qty}}</strong></span></td>
                                    </tr>
                                    <?php } } ?>
                                    <tr>
                                        <td colspan="6" align="center"></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong style="float:right;">{{number_format($totalMrp,2)}}</strong></td>
                                        <td><strong style="float:right;">{{number_format($totalLMrp,2)}}</strong></td>
                                        <td><strong style="float:right;">{{number_format($totalPPtr,2)}}</strong></td>
                                        <td><strong style="float:right;">{{number_format($totalLPtr,2)}}</strong></td>
                                        <td><strong style="float:right;">{{number_format($totalLty)}}</strong></td>
                                    </tr>
                                
                                    <?php }else{ ?>
                                    <tr>
                                        <td colspan="13" align="center">No Data Found</td>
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
@endsection()
