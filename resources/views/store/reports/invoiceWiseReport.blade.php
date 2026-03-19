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
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No.</th>
                                        <th> Invoice No.</th>
                                        <th> GRN No	</th>
                                        <th> Vendor	</th>
                                        <th> Item</th>
                                        <th> Item Unit</th>
                                        <th> PTR Amt	</th>
                                        <th> Tax Amount	</th>
                                        <th> Net Amount	</th>
                                        <th> User	</th>
                                        <th> Date</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){
                                            foreach($results as $result)
                                            {
                                            $total_ptr += $result->ptr_total_amt;
                                            $total_tax += $result->ptr_tax_amt;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->invoice_no}}</td>
                                        <td nowrap>{{$result->grn_number}}</td>
                                        <td nowrap>{{$result->vendor_name}}</td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{$result->item_unit_name}}</td>
                                        <td nowrap align="right">{{number_format($result->ptr_total_amt,2)}}</td>
                                        <td nowrap align="right">{{number_format($result->ptr_tax_amt,2)}}</td>
                                        <td nowrap align="right">{{number_format(($result->ptr_total_amt + $result->ptr_tax_amt),2)}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td align="right" colspan="6"><strong>Total</strong></td>
                                        <td align="right"><strong>{{number_format($total_ptr,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_tax,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format(($total_ptr+$total_tax),2)}}</strong></td>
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
