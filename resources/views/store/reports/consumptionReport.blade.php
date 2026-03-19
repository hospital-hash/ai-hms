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
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.intraStoreDepartment')
                                        @include('search_filters.store.itemMaster')
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>Sr. No.</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Item Name	</th>
                                        <th nowrap> Batch No	</th>
                                        <th nowrap> Item Type	</th>
                                        <th nowrap> Item Unit	</th>
                                        <th nowrap> Consumption Qty</th>
                                        <th nowrap> PTR/QTY	</th>
                                        <th nowrap> TAX %	</th>
                                        <th nowrap> TAX	INR</th>
                                        <th nowrap> Net Amount	</th>
                                        <th nowrap> Consumption Date</th>
                                        <th nowrap> User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $j=1;
                                    if(count($results)>0){
                                    foreach($results as $result){
                                        $net_ptr_amt = $result->sgb_ptr_amt * $result->consumption_qty;
                                        $tax_amount = ($net_ptr_amt * $result->tax_amt)/100;
                                        
                                        $total_tax_amt += $tax_amount; 
                                        $total_consump_qty += $result->consumption_qty;
                                        $total_ptr_amt += $result->sgb_ptr_amt;
                                        $total_ptr_with_consump_amt += ($net_ptr_amt + $tax_amount);
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->depatment_name}}</td>
                                        <td nowrap>{{$result->sdc_item_name}}</td>
                                        <td nowrap>{{$result->sgb_batch_no}}</td>
                                        <td nowrap>{{$result->item_type_name}}</td>
                                        <td nowrap>{{$result->store_unit_name}}</td>
                                        <td nowrap align="right"><strong>{{number_format($result->consumption_qty,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($result->sgb_ptr_amt,2)}}</strong></td>
                                        <td nowrap>{{$result->tax_amt}} %</td>
                                        <td nowrap align="right"><strong>{{number_format($tax_amount,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format(($net_ptr_amt + $tax_amount),2)}}</strong></td>
                                        <td nowrap>{{$result->sdc_created_at}}</td>
                                        <td nowrap>{{$result->sdc_created_by_name}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <th colspan="5"></th>
                                        <th>Total</th>
                                        <td nowrap align="right"><strong>{{number_format($total_consump_qty,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($total_ptr_amt,2)}}</strong></td>
                                        <td nowrap></td>
                                        <td nowrap align="right"><strong>{{number_format($total_tax_amt,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format(($total_ptr_with_consump_amt),2)}}</strong></td>
                                        
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="12" align="center">No Item Available Yet.</td>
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
