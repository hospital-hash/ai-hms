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
                                            <input type="text" name="grn_no" id="grn_no" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.vendorMaster')
                                        <label class='col-md-2' id="status">GRN No</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="status" id="status" class="select_class">
                                                <option value="">All</option>
                                                <option value="purchase">Purchase</option>
                                                <option value="cancel">Cancel</option>
                                            </select>
                                        </div>
                                        <label class='col-md-2' id="grn_type">GRN Type</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="grn_type" id="grn_type" class="select_class">
                                                <option value="">All</option>
                                                <option value="NULL">Grn with PO</option>
                                                <option value="GRN">Direct Grn</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.item_type_master')
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"
                                    id="example4">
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
                                        <th> Free Qty</th>
                                        <th>Item Prize	</th>
                                        <th> Total	</th>
                                        <th> GRN No	</th>
                                        <th> Po No</th>
                                        <th> Grn Type</th>
                                        <th> Status</th>
                                        <th>Get No</th>
                                        <th>Last Pur Date	</th>
                                        <th>Last Pur Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                            $grn = DB::table('store_direct_grn_purchases')->where('grn_number',@$result->grn_number)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td>{{$result->created_by_name}}</td>
                                        <td>{{$result->vendor_name}}</td>
                                        <td>{{$result->invoice_no}}</td>
                                        <td>{{$grn->challan_no}}</td>
                                        <td>{{$grn->challan_date}}</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{get_store_item_master_by_id($result->item_id)->item_type_name}}<td>{{$result->free_qty}}</td>
                                        <td>{{$result->ptr_total_amt}}</td>
                                        <td>{{$result->ptr_total_amt + $result->tax_amt}}</td>
                                        <td>{{$result->grn_number}}</td>
                                        <td>{{$result->po_no}}</td>
                                        <td></td>
                                        <td>{{$result->grn_type}}</td>
                                        <td>
                                            <?php 
                                                echo ($result->status==0) ? 'Pending' : '';
                                                echo ($result->status==1) ? 'Purchase' : '';
                                               
                                            ?>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <?php } }else{?>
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
