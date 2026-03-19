@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){ error_reporting(0);?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    @include('search_filters/pharmacy/ph_intra_store')
                                    <label class="col-lg-2 col-md-2 control-label">Month </label>
                                    
                                    <div class="col-lg-2 col-md-2">
                                        <select class="select_class" name="month">
                                            <option value="">~~ All ~~ </option>
                                            <?php
                                                $months = array('01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug', '09' => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec');
                                                foreach($months as $num => $month){
                                            ?>
                                            <option value="{{$num}}" <?php if($post_data['month']==$num){echo "selected";}?>>{{$month}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Year 
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="select_class" name="year">
                                            <!-- <option value="">~~ All ~~ </option> -->
                                            <?php
                                                $years = array();    
                                                for ($y = 2000, $now = '2099'; $y <= $now; ++$y) {
                                            ?>
                                            <option value="{{$y}}" <?php if($post_data['year']==$y){echo "selected";}?>>{{$y}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-9 col-md-9 control-label"> </label>
                                    
                                    
                                    <div class="col-lg-3 col-md-3">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                        @include('modules/buttons/excel')
                                    </div>
                                </div>
                            </div>
                        </form>
                        <br>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Department Name </th>
                                        <th> Item Name </th>
                                        <th> Item Code </th>
                                        <th> Batch No </th>
                                        <th> Expiry </th>
                                        <th> Unit </th>
                                        <th> Category </th>
                                        <th> Loose PTR </th>
                                        <th> Loose MRP </th>
                                        <th> Loose Qty </th>
                                        <!-- <th> Status </th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        
                                        $totalLoosePtr = 0; $totalLooseMrp=0; $totalLooseQty=0;
                                        $i=1; 
                                        if(count($results)>0){foreach($results as $result)
                                            {
                                            // $exp_date = date("Ym", strtotime($result->expiry_date));
                                            $exp_date = str_replace('-','',$result->expiry_date);
                                            $expYear = substr($exp_date,0,4);
                                            $current_date = date("Ym", strtotime($date));
                                            
                                            ########## if month & year both are selected
                                            if($post_data['month']!='' && $post_data['year']!='')
                                            {
                                                if($exp_date==$post_data['year'].$post_data['month'])
                                                {
                                                    $rowid = $result->id;
                                                }
                                            }
                                            if($post_data['year']!='' && $post_data['month']=='')
                                            {
                                                if($expYear==$post_data['year'])
                                                {
                                                    $rowid = $result->id;
                                                }
                                            }
                                            if($rowid==$result->id){
                                                if($result->loose_qty>0){
                                                $packQty = $result->loose_qty / $result->unit;
                                                $loosePtr = ($result->ptr / $result->unit)*$packQty;
                                                $looseMrp = ($result->mrp / $result->unit)*$packQty;
                                                // get all total amount
                                                $totalLoosePtr += round($loosePtr);
                                                $totalLooseMrp += round($looseMrp); 
                                                $totalLooseQty += $result->loose_qty;
                                    ?>

                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->intra_store_name}}</td>
                                        <td nowrap="nowrap">{{@$result->item_name}}</td>
                                        <td nowrap="nowrap">{{@$result->item_id}}</td>
                                        <td nowrap="nowrap">{{@$result->batch_no}}</td>
                                        <td nowrap="nowrap">{{@$result->expiry_date}}</td>
                                        <td nowrap="nowrap">{{@$result->unit}}</td>
                                        <td nowrap="nowrap">{{@get_ph_category_master_by_id(@$result->category)->name}}</td>
                                        <td nowrap="nowrap"><strong style="float:right;"> {{number_format($loosePtr,2)}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right;">{{number_format($looseMrp,2)}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right;">{{@$result->loose_qty}}.00</strong></td>
                                        <!-- <td nowrap="nowrap">
                                            <form method="post" action="{{url('pharmacy/master/ph-batch-status')}}">
                                            @csrf
                                                <input type="hidden" name="id" value="{{@$result->id}}">
                                                <?php 
                                                    if(@$result->status==1)
                                                    {
                                                        $class = 'label label-sm label-success';
                                                        $class_name = 'Active';
                                                     }
                                                     else
                                                     {
                                                         $class="label label-sm label-danger";
                                                         $class_name = 'Inactive';
                                                     }
                                                ?>
                                                <button type="submit" class="{{$class}}">{{$class_name}}</button>
                                            </form>
                                        </td> -->
                                    </tr>
                                    <?php } } } ?>
                                    <tr>
                                        <td colspan="7"></td>
                                        <td nowrap="nowrap"><strong style="float:right;">Total</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right;">{{round($totalLoosePtr)}}.00</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right;">{{round($totalLooseMrp)}}.00</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right;">{{round($totalLooseQty)}}.00</strong></td>
                                    </tr>

                                
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="11" align="center"><span>No Data Found!!!</span></td>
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
       
    </div>
</div>
@endsection()
