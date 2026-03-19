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
                                        <label class='col-md-2' id="grn_no">GRN No</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="grn_no" id="grn_no" value="{{$post_data['grn_no']}}" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.vendorMasterWithCode')
                                        <label class='col-md-2' id="grn_type">GRN Type</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="grn_type" id="grn_type" class="select_class">
                                                <option value="">All</option>
                                                <option value="NULL">Grn with PO</option>
                                                <option value="GRN">Direct Grn</option>
                                            </select>
                                        </div>
                                        @include('search_filters.store.item_type_master')
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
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
                                        <th> Sr. No.</th>
                                        <th> Date</th>
                                        <th> Vendor</th>
                                        <th> Invoice No	</th>
                                        <th> Invoice Date	</th>
                                        <th> Challan No	</th>
                                        <th> Challan Date</th>
                                        <th> Item</th>
                                        <th> Item Type</th>
                                        <th> Unit</th>
                                        <th> Qty</th>
                                        <th>Item Prize	</th>
                                        <th> Tax (%)	</th>
                                        <th> Tax (INR)	</th>
                                        <th> Total	</th>
                                        <th> GRN No	</th>
                                        <th> Po No</th>
                                        <th> Grn Type</th>
                                        <th> Status</th>
                                        <th>Get No</th>
                                    </tr>
                                </thead>
                                <tbody>
                                                <?php 
                                                    $i = 1; 
                                                    // Initialize totals to 0 to prevent "Undefined variable" errors
                                                    $total_qty = 0; 
                                                    $total_ptr_amt = 0; 
                                                    $total_net_ptr_amt = 0; 
                                                    $total_tax_amount = 0;

                                                    if(count($results) > 0) {
                                                        foreach($results as $result) {
                                                            // Cast to float immediately to ensure math works and number_format doesn't crash
                                                            $qty = (float)($result->rquired_qty ?? 0);
                                                            $ptr = (float)($result->ptr_amt ?? 0);
                                                            $tax_val = (float)($result->ptr_tax_amt ?? 0);
                                                            $net_ptr = (float)($result->ptr_total_amt ?? 0);

                                                            $total_qty += $qty;
                                                            $total_ptr_amt += $ptr;
                                                            $total_tax_amount += $tax_val;
                                                            $total_net_ptr_amt += $net_ptr;
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td>{{$i++}}</td>
                                                    <td nowrap>{{$result->cart_created_at}}</td>
                                                    <td nowrap>{{$result->sdgpc_vendor_name}}</td>
                                                    <td nowrap>{{$result->sdgpc_invoice_no}}</td>
                                                    <td nowrap>{{$result->invoice_date}}</td>
                                                    <td nowrap>{{$result->challan_no}}</td>
                                                    <td nowrap>{{$result->challan_date}}</td>
                                                    <td nowrap>{{$result->sim_item_name}}</td>
                                                    <td nowrap>{{$result->item_type_name}}</td>
                                                    <td nowrap>{{$result->item_unit_name}}</td>
                                                    
                                                    <td nowrap align="right"><strong>{{ number_format($qty, 2) }}</strong></td>
                                                    <td nowrap align="right"><strong>{{ number_format($ptr, 2) }}</strong></td>
                                                    <td nowrap align="right"><strong>{{ number_format((float)($result->tax_amt ?? 0), 2) }} %</strong></td>
                                                    <td nowrap align="right"><strong>{{ number_format($tax_val, 2) }}</strong></td>
                                                    <td nowrap align="right"><strong>{{ number_format($net_ptr + $tax_val, 2) }}</strong></td>
                                                    
                                                    <td nowrap>{{$result->sdgpc_grn_number}}</td>
                                                    <td nowrap>{{$result->sdgpc_po_no}}</td>
                                                    <td nowrap>{{$result->sdgpc_grn_type}}</td>
                                                    <td nowrap>
                                                        <?php 
                                                            if($result->cancellation_status == 2) echo 'Cancelled';
                                                            else echo ($result->sdgpc_status == 0) ? 'Pending' : 'Purchased';
                                                        ?>
                                                    </td>
                                                    <td>{{$result->gate_no}}</td>
                                                </tr>
                                                <?php } ?>

                                                <tr style="background-color: #f9f9f9;">
                                                    <td colspan="9"></td>
                                                    <td align="right"><strong>Total</strong></td>
                                                    <td align="right"><strong>{{ number_format($total_qty, 2) }}</strong></td>
                                                    <td align="right"><strong>{{ number_format($total_ptr_amt, 2) }}</strong></td>
                                                    <td></td>
                                                    <td align="right"><strong>{{ number_format($total_tax_amount, 2) }}</strong></td>
                                                    <td align="right"><strong>{{ number_format($total_net_ptr_amt + $total_tax_amount, 2) }}</strong></td>
                                                    <td colspan="5"></td>
                                                </tr>

                                                <?php } else { ?>
                                                <tr>
                                                    <td colspan="20" align="center"><span>No Data Added Yet!!!</span></td>
                                                </tr>
                                                <?php } ?>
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
