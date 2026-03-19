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
                            //<form method="post" action="{{ strval(url($page_data['search_url'])) }}" id="save_grn_purchase_cart">
                            // <form method="post" action="{{ isset($page_data['search_url']) ? url($page_data['search_url']) : '' }}" id="save_grn_purchase_cart">


                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.pharmacy.ph_item_master')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.pharmacy.ph_intra_store')
                                        <label class="col-lg-2 col-md-2 control-label">Issue Type 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control issue_type" name="issue_type"  id="issue_type">
                                                <option value="">Select One</option>
                                                <option value="direct">Direct</option>
                                                <option value="Issue Againest Issue">Requested</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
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
                                        <th nowrap> Department </th>
                                        <th nowrap> Batch</th>
                                        <th nowrap> Unit </th>
                                        <th nowrap> Expiry </th>
                                        <th nowrap> MRP </th>
                                        <th nowrap>Loose MRP </th>
                                        <th nowrap> PTR </th>
                                        <th nowrap>Loose PTR </th>
                                        <th nowrap> Qty </th>
                                        <th nowrap> Issue Type </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Created At </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; $total_mrp = 0; $total_ptr = 0; $total_qty = 0;
                                        foreach($results as $result){
                                            $loose_mrp = ($result->loose==0) ? 0 : ($result->mrp/$result->item_unit)*$result->loose;
                                            $loose_ptr = ($result->loose==0) ? 0 : ($result->ptr/$result->item_unit)*$result->loose;
                                            
                                            $total_loose_mtr += $loose_mrp;
                                            $total_loose_ptr += $loose_ptr;
                                            $total_mrp += $result->mrp;
                                            $total_ptr += $result->ptr;
                                            $total_qty += $result->loose;
                                            $issue = DB::table('ph_intra_store_request_against_issues')->select('requisition_no','type')->where(['requisition_no'=>$result->requisition_no])->first();
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{$result->intra_store_name}}</td>
                                        <td nowrap>{{$result->batch_no}}</td>
                                        <td nowrap><span style="float:right;">{{$result->item_unit}}</span></td>
                                        <td nowrap>{{$result->exp_date}}</td>
                                        <td nowrap><span style="float:right;">{{number_format((float) $result->mrp,2)}}</span></td>
                                        <td nowrap><span style="float:right;">{{number_format((float) $loose_mrp,2)}}</span></td>
                                        <td nowrap><span style="float:right;">{{number_format((float) $result->ptr,2)}}</span></td>
                                        <td nowrap><span style="float:right;">{{number_format((float) $loose_ptr,2)}}</span></td>
                                        <td nowrap><span style="float:right;">{{number_format((float) $result->loose,2)}}</span></td>
                                        <td nowrap>{{$issue->type}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="5"></td>
                                        <td><strong>Total</storng></td>
                                        <td><strong>{{number_format((float) $total_mrp,2)}}</storng></td>
                                        <td><strong>{{number_format((float) $total_loose_mtr,2)}}</storng></td>
                                        <td><strong>{{number_format((float) $total_ptr,2)}}</storng></td>
                                        <td><strong>{{number_format((float) $total_loose_ptr,2)}}</storng></td>
                                        <td><strong>{{number_format((float) $total_qty,2)}}</storng></td>
                                        <td colspan="3"></td>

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
