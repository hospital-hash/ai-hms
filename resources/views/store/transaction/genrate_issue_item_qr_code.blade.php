@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row btn_list">
            <div class="col-md-12">
                <form action="{{url($page_data['page_url'])}}" method="post">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                        <table class="table table-striped table-hover full-width"  id="example4">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No</th>
                                    <th nowrap> Intra Store</th>
                                    <th nowrap> Req. No</th>
                                    <th nowrap> Req. Date</th>
                                    <th nowrap> Issue Date</th>
                                    <th nowrap> Remarks</th>
                                    <th nowrap> User</th>
                                    <th nowrap> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($results==true){foreach($results as $result){ 
                                    $carts = DB::table('store_indent_carts')
                                            ->select('store_indent_carts.id as cart_id','item_id','assets_status')
                                            ->join('store_item_masters','store_indent_carts.item_id','store_item_masters.id')
                                            ->where(['store_indent_carts.request_no'=>$result->request_no])
                                            ->get();
                                    $flag=0;
                                    foreach($carts as $cart)
                                    {
                                        if($cart->assets_status=='applicable')
                                        {
                                            $flag=1;
                                        }
                                    }
                                    if($flag==1){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{++$i}}</td>
                                    <td>{{$result->intra_store_name}} {{count($carts)}}</td>
                                    <td>{{$result->request_no}}</td>
                                    <td>{{$result->date_of_request}}</td>
                                    <td>{{$result->created_at}}</td>
                                    <td>{{$result->approve_remarks}}</td>
                                    <td>{{$result->approve_by_name}}</td>
                                    <td>
                                        <a href="{{url('store/transaction/intra-store/'.$result->id.'/direct-issue-invoice/'.$result->time_stamps)}}" target="blank" class="btn btn-info m-r-20">Print</a>
                                        <a href="{{url('store/transaction/intra-store/'.$result->id.'/save-generate-issue-item-qr-code/'.$result->time_stamps)}}" class="btn btn-info m-r-20">Generate</a>
                                    </td>
                                </tr>

                                <?php } } }?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
