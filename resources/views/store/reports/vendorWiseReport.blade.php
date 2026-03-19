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
                                        @include('search_filters.store.vendorMaster')
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>Sr. No.</th>
                                        <th nowrap> Invoice Date	</th>
                                        <th nowrap> Invoice No	</th>
                                        <th nowrap> GRN No	</th>
                                        <th nowrap> Vendor Name	</th>
                                        <th nowrap> Total Amount	</th>
                                        <th nowrap> Extra Amount	</th>
                                        <!--<th nowrap> Net Amount	</th>-->
                                        <th nowrap> GRN Date</th>
                                        <th nowrap> User	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $j=1; 
                                    if(count($results)>0){
                                        $totalExtraAmount = 0;
                                    foreach($results as $result){
                                    
                                        $total_amount += $result->total_ptr_amt;
                                        $total_tax_amount += $result->total_ptr_tax_amt;
                                        $total_discount_amt += $result->on_bill_discount_in_rupees;
                                        $totalExtraAmount += $result->total_extra_amount;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->invoice_date}}</td>
                                        <td nowrap>{{$result->invoice_no}}</td>
                                        <td nowrap>{{$result->grn_number}}</td>
                                        <td nowrap>{{$result->vendor_name}}</td>
                                        <td nowrap align="right"><strong>{{number_format((($result->total_ptr_amt + $result->total_ptr_tax_amt) - $result->on_bill_discount_in_rupees + $result->total_extra_amount),2)}}</strong></td>
                                        {{-- <td nowrap align="right"><strong>{{number_format($result->total_extra_amount,2)}}</strong></td> --}}
                                        <!--<td nowrap align="right"><strong>{{number_format(($result->total_amount + $result->total_ptr_tax_amt),2)}}</strong></td>-->
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="5" align="right">Total</td>
                                        <td nowrap align="right"><strong>{{number_format(($total_amount + $totalExtraAmount + $total_tax_amount - $total_discount_amt),2)}}</strong></td>
                                        {{-- <td nowrap align="right"><strong>{{number_format($totalExtraAmount,2)}}</strong></td> --}}
                                        <!--<td nowrap align="right"><strong>{{number_format(($total_amount + $total_tax_amount),2)}}</strong></td>-->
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
