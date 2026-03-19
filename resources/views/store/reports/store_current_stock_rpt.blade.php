@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.store.itemMaster')
                                        @include('search_filters.store.item_type_master')
                                        <label class="col-lg-2 col-md-2 control-label">Assets</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="assets" class="form-control">
                                                <option value="" >All</option>
                                                <option value="yes" <?php if($post_data['assets']=='yes'){echo 'selected';}?> >Yes</option>
                                                <option value="no" <?php if($post_data['assets']=='no'){echo 'selected';}?> >No</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No.</th>
                                        <th> Item Name</th>
                                        <th> Item Unit</th>
                                        <th> Batch/ Sr. No.</th>
                                        <th> Item Type</th>
                                        <th> Assets Status</th>
                                        <th> Model</th>
                                        <th> Company	</th>
                                        <th> Quantity	</th>
                                        <th> Ptr Amt	</th>
                                        <th> Ptr tax %	</th>
                                        <th> Ptr tax INR	</th>
                                        <th> Net Ptr Amt	</th>
                                        <!--<th> Net Ptr Tax Amt	</th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0){
                                            foreach($results as $result){ 
                                                if($result->total_quantity>0){ 
                                                    $ptrAmt = ($result->ptr_amt) ? $result->ptr_amt : 0;
                                                    $taxAmt = ($result->tax_amt) ? $result->tax_amt : 0;
                                                    $net_ptr = $result->total_quantity*$ptrAmt;
                                                    $tax_on_net_ptr = ($net_ptr*$taxAmt)/100;
                                                    
                                                    $total_qty += $result->total_quantity;
                                                    $total_prt += $ptrAmt;
                                                    $total_tax_amt += $tax_on_net_ptr;
                                                    $total_net_ptr += $net_ptr + $tax_on_net_ptr;
                                                    
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td nowrap>{{$result->sim_item_name}}</td>
                                        <td nowrap>{{$result->item_unit_name}}</td>
                                        <td nowrap>{{$result->batch_no}} <?php echo ($result->batch_no) ? '/ '.$result->batch_no : '';?></td>
                                        <td nowrap>{{$result->sim_item_type_name}}</td>
                                        <td nowrap>{{($result->sim_assets=="yes") ? 'Yes' : "No"}}</td>
                                        <td nowrap>{{$result->model_no}}</td>
                                        <td nowrap>{{$result->sim_company_name}}</td>
                                        <td align="right"><strong>{{number_format($result->total_quantity)}}.00</strong></td>
                                        <td align="right"><strong>{{number_format($ptrAmt,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($taxAmt)}}%</strong></td>
                                        <td align="right"><strong>{{round($tax_on_net_ptr)}}.00</strong></td>
                                        <td align="right"><strong>{{round($net_ptr + $tax_on_net_ptr)}}.00</strong></td>
                                        <!--<td align="right"><strong>{{round($tax_on_net_ptr)}}.00</strong></td>-->
                                        
                                    </tr>
                                    <?php } } ?> 
                                    <tr>
                                        <td colspan="7"></td>
                                        <td align="right"><strong>Total</strong></td>
                                        <td align="right"><strong>{{round($total_qty)}}.00</strong></td>
                                        <td align="right"><strong>{{round($total_prt)}}.00</strong></td>
                                        <td align="right"></td>
                                        <td align="right"><strong>{{round($total_tax_amt)}}.00</strong></td>
                                        <td align="right"><strong>{{round($total_net_ptr)}}.00</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="19"><span>No Data Added Yet!!!</span></td>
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
