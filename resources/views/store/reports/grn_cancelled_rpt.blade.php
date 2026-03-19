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
                                        <label class='col-md-2' id="grn_no">Status</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All</option>
                                                <option value="1">Cacelled</option>
                                                <option value="2">Approved</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.vendorMaster')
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
                                        <th> GRN No</th>
                                        <th> Vendor</th>
                                        <th> Invoice No	</th>
                                        <th> Challan No	</th>
                                        <th> PTR Amt	</th>
                                        <th> Receiver</th>
                                        <th>Status</th>
                                        <th>User	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td nowrap>{{$result->updated_at}}</td>
                                        <td nowrap>{{$result->grn_number}}</td>
                                        <td nowrap>{{$result->vendor_name}}</td>
                                        <td nowrap>{{$result->invoice_no}}</td>
                                        <td nowrap>{{$result->challan_no}}</td>
                                        <td nowrap align="right"><strong>{{number_format($result->total_ptr_amt + $result->total_ptr_tax_amt)}}.00</strong></td>
                                        <td nowrap>{{$result->receiver_name}}</td>
                                        <td nowrap>
                                            <?php 
                                                echo ($result->cancellation_status==1) ? 'Cancelled' : '';
                                                echo ($result->cancellation_status==2) ? 'Approved' : '';
                                               
                                            ?>
                                        </td>
                                        <td nowrap>{{$result->cancelled_by_name}}</td>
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
