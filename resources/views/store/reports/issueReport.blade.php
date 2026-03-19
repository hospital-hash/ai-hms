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
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt">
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
                                        <th>Sr. No.</th>
                                        <th> Request No	</th>
                                        <th> Request Date</th>
                                        <th> Batch No</th>
                                        <th> Serial No</th>
                                        <th> Issue Date</th>
                                        <th> Department</th>
                                        <th> Item Name	</th>
                                        <th> Item Type	</th>
                                        <th> Qty</th>
                                        <th> Unit	</th>
                                        <th> Asset Type	</th>
                                        <th> Ptr/Qty.	</th>
                                        <th> GST %	</th>
                                        <th> GST Amt.	</th>
                                        <th> Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j = 1; 
                                        // 1. Initialize all totals to 0 to prevent "Undefined Variable" errors
                                        $total_item_amount = 0;
                                        $total_ptr_amount = 0;
                                        $total_tax_amount = 0;

                                        foreach($results as $result) {
                                            // 2. Fetch data with safety checks
                                            $dep_batch = DB::table('store_grn_batches')
                                                ->select('item_id','batch_no','ptr_amt','tax_amt','sr_no')
                                                ->where(['item_id' => $result->item_id, 'batch_no' => $result->batch_no])
                                                ->first();

                                            $item = DB::table('store_item_masters')
                                                ->select('id','assets','item_type_name')
                                                ->where(['id' => $result->item_id])
                                                ->first();

                                            // 3. Cast values to float/int and use ?? 0 to handle NULL/Empty values
                                            $issue_qty = (float)($result->issue_quantity ?? 0);
                                            $ptr_amt   = (float)($dep_batch->ptr_amt ?? 0);
                                            $tax_perc  = (float)($dep_batch->tax_amt ?? 0);

                                            // 4. Perform calculations safely
                                            $item_amount = $issue_qty * $ptr_amt;
                                            $tax_amt_on_ptr_amt = ($item_amount * $tax_perc) / 100;

                                            // 5. Update Totals
                                            $total_item_amount += $item_amount;
                                            $total_ptr_amount  += $ptr_amt;
                                            $total_tax_amount  += $tax_amt_on_ptr_amt;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->request_no}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->batch_no}}</td>
                                        <td nowrap>{{ $dep_batch->sr_no ?? '' }}</td>
                                        <td nowrap>{{ is_numeric($result->issue_date) ? date('Y-m-d h:i:s', $result->issue_date) : $result->issue_date }}</td>
                                        <td nowrap>{{$result->intra_store_name}}</td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{ $item->item_type_name ?? 'N/A' }}</td>
                                        <td nowrap>{{$issue_qty}}</td>
                                        <td nowrap>{{$result->item_unit_name}}</td>
                                        <td nowrap>{{ (isset($item->assets) && $item->assets == 'no') ? 'Non-Assets' : 'Assets' }}</td>
                                        
                                        <td nowrap align="right">{{ number_format($ptr_amt, 2) }}</td>
                                        <td nowrap align="right">{{ number_format($tax_perc, 2) }}%</td>
                                        <td nowrap align="right">{{ number_format($tax_amt_on_ptr_amt, 2) }}</td>
                                        <td nowrap align="right">{{ number_format($item_amount + $tax_amt_on_ptr_amt, 2) }}</td>
                                    </tr>
                                    <?php } ?>

                                    <tr style="background-color: #f9f9f9; font-weight: bold;">
                                        <td colspan="11"></td>
                                        <td align="right">Total</td>
                                        <td align="right">{{ number_format($total_ptr_amount, 2) }}</td>
                                        <td></td>
                                        <td align="right">{{ number_format($total_tax_amount, 2) }}</td>
                                        <td align="right">{{ number_format($total_item_amount + $total_tax_amount, 2) }}</td>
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
