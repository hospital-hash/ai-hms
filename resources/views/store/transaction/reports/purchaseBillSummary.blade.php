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
                        <div class="table-scrollable print_receipt" id="sale_print_receipt">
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
                                        <th>Sr. No.</th>
                                        <th> Vendor Name</th>
                                        <th> GRN No	</th>
                                        <th> Date	</th>
                                        <th> Challan No</th>
                                        <th> Grand Total</th>
                                        <th> Discount</th>
                                        <th> Tax	</th>
                                        <th> Freight</th>
                                        <th> R/O Val</th>
                                        <th> Net Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $j=1; ?>
                                    @forelse($results as $result)
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$result->vendor_name}}</td>
                                        <td>{{$result->grn_number}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{$result->challan_no}}</td>
                                        <td><span style="float:right;">{{number_format($result->total_amount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($result->on_bill_discount_in_rupees + $result->total_discount_amt,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($result->tex_amount,2)}}</span></td>
                                        <td>0.00</td>
                                        <td>0.00</td>
                                        <td><span style="float:right;">{{number_format($result->payable_amount,2)}}</span></td>
                                        
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="12" align="center">No Item Available Yet.</td>
                                    </tr>
                                    @endforelse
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
