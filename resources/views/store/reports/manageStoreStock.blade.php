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
                        <form method="post" action="{{url('store/report/general/search-store-stock')}}" id="save_grn_purchase_cart" autocomplete="off">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <!-- @include('search_filters.payment_mode') -->
                                    <label class="col-lg-2 col-md-2 control-label">Item Name</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="itemname" required />
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <br>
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
                                            <th>Sr. No.</th>
                                            <th> Item Name	 </th>
                                            <th> Unit	 </th>
                                            <th> Batch No	</th>
                                            <th> Company Name	</th>
                                            <th> Sr. No	</th>
                                            <th> Model No	</th>
                                            <th> Quantity</th>
                                            <!-- <th> Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $j=1; ?>
                                        @forelse($results as $result)
                                        <form method="post" action="{{url('store/report/general/manage-store-stock')}}">
                                        @csrf
                                        <tr>
                                            <td>{{$j++}}</td>
                                            <td>{{$result->item_name}}</td>
                                            <td>{{$result->item_unit_name}}</td>
                                            <td>{{$result->batch_no}}</td>
                                            <td>
                                                <input type="hidden" name="row_id" value="{{$result->id}}">
                                                <select class="form-control store_company_code" id="store_company_code" name="company_name" data-row_id="{{$result->id}}" data-url="{{url('store/report/general/update-batch-stock')}}">
                                                    <option value="">All</option>
                                                    <?php 
                                                        $companies = DB::table('store_company_masters')->select('code','name')->where('status',1)->orderBy('name')->get();
                                                        
                                                        foreach($companies as $company){?>
                                                    <option value="{{@$company->code}}" <?php if(@$result->company_id==@$company->code){echo 'selected';}?> >{{$company->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control sr_no" style="width:150px" name="sr_no" value="{{$result->sr_no}}" data-row_id="{{$result->id}}" data-url="{{url('store/report/general/update-batch-stock')}}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control store_batch_model_no" style="width:150px" name="store_batch_model_no" value="{{$result->model_no}}" data-row_id="{{$result->id}}" data-url="{{url('store/report/general/update-batch-stock')}}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control total_quantity" style="width:150px" name="total_quantity" value="{{$result->total_quantity}}" data-row_id="{{$result->id}}" data-url="{{url('store/report/general/update-batch-stock')}}"></td>
                                            <!-- <td><button type="submit" class="btn btn-info m-r-20">Submit</button></td> -->
                            
                                        </tr>
                                        </form>
                                        @empty
                                        <tr>
                                            <td colspan="7" align="center">No Item Available Yet.</td>
                                        </tr>
                                        @endforelse
                                        
                                    </tbody>
                                    
                                </table>
                            </div>
                            <br>
                            {{ $results->links() }}
                        
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
