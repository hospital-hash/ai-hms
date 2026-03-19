@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.company')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.billing_head')
                                        @include('search_filters.service_head')
                                        @include('search_filters.service_master')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.patient_type')
                                        @include('search_filters.opd_ipd_module')
                                        <div class="col-lg-2 col-md-2"></div>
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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image()) }}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Company	</th>
                                        <th nowrap>Order ID	</th>
                                        <th nowrap>receipt_no	</th>
                                        <th nowrap>Ward </th>
                                        <th nowrap> Billing Head		 </th>
                                        <th nowrap> Service Head			 </th>
                                        <th nowrap> Service		 </th>
                                        <th nowrap> Total Qty		 </th>
                                        <th nowrap> Total Amount		</th>
                                        <th nowrap> Discount Amount		</th>
                                        <th nowrap> Paid Amount	{{count(@$results)}}	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        
                                    <?php 
                                        $i=1; 
                                       
                                        // if(count(@$results)>0)
                                        // {
                                            $total_service = 0; $total_amt = 0;
                                            $total_discount = 0; $total_paid_amt = 0;
                                            foreach(@$results as $result)
                                            {
                                                // if(@$result['net_discount_amount']>@$result['opd_service_charge']){
                                                    
                                                if(@$result['ipd_service_charge'])
                                                {
                                                    $discount_amt = @$result['discount_amount'];
                                                    $service_charge = @$result['ipd_service_charge'];
                                                    $paid_amt = @$result['ipd_service_charge'] - @$result['discount_amount'];
                                                }
                                                if(@$result['opd_service_charge'])
                                                {
                                                    $discount_amt = @$result['net_discount_amount'];
                                                    $service_charge = @$result['opd_service_charge'];
                                                    $paid_amt = @$result['opd_service_charge'] - @$result['net_discount_amount'];
                                                }
                                                $total_service += @$result['qunatity'];
                                                $total_discount += @$discount_amt;
                                                $total_paid_amt += @$paid_amt;
                                                $total_amt += @$service_charge;
                                         
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            {{get_company_by_id(@$result['company_id'])->credit_compay}}
                                        </td>
                                        <td>{{@$result['order_id']}}</td>
                                        <td>{{@$result['receipt_no']}}</td>
                                        <td nowrap>
                                            @if($result['ward_master_id'])
                                            {{get_ward_master_by_id(@$result['ward_master_id'])->name}}
                                            @else
                                            OPD
                                            @endif
                                        </td>
                                        <td nowrap>{{get_billing_head(@$result['billing_head_id'])->name}}</td>
                                        <td nowrap>{{get_service_head(@$result['service_head_id'])->name}}</td>
                                         <td nowrap>{{get_service_master_code(@$result['service_master_id'])->service_name}}</td> 
                                        <td nowrap><span class="td_align_right">{{@$result['qunatity']}}</span></td>
                                        <td nowrap><span class="td_align_right">
                                        @if($result['ipd_service_charge'])
                                            {{number_format(@$result['ipd_service_charge'],2)}}
                                        @endif
                                        @if(@$result['opd_service_charge'])
                                            {{number_format(@$result['opd_service_charge'],2)}}
                                        @endif
                                        </span></td>
                                        <td nowrap><span class="td_align_right">{{number_format(@$result['net_discount_amount'],2)}}</span></td>
                                        <td nowrap><span class="td_align_right">
                                        @if($result['ipd_service_charge'])
                                        {{number_format((@$result['ipd_service_charge'] - @$result['discount_amount']),2)}}
                                        @endif
                                        @if(@$result['opd_service_charge'])
                                        {{number_format((@$result['opd_service_charge'] - @$result['net_discount_amount']),2)}}
                                        @endif
                                        </span></td>
                                    </tr>
                                    <?php  } //}?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="7"></td>
                                        
                                        <td>Total</td>
                                        <td><span class="td_align_right">{{@$total_service}}</span></td>
                                        <td><span class="td_align_right">{{number_format(@$total_amt,2)}}</span></td>
                                        <td><span class="td_align_right">{{number_format(@$total_discount,2)}}</span></td>
                                        <td><span class="td_align_right">{{number_format(@$total_paid_amt,2)}}</span></td>
                                        
                                    </tr>
                                
                                
                                    <?php // }else{?>
                                    <!--<tr>-->
                                    <!--    <td colspan="12" align="center">No Data Found!</td>-->
                                    <!--</tr>-->
                                    <?php //}?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
