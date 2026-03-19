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
                <form action="{{url('store/transaction/intra-store/'.$page_data['indent']->id.'/store-issue-against-request/'.$page_data['indent']->time_stamps)}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	PR No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="indent_request_no" id="indent_request_no" onchange="location = this.value;">
                                                    <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['indents'] as $indent)
                                                    <option value="{{url('store/transaction/intra-store/'.$indent->id.'/issue-against-request/'.$indent->time_stamps)}}" <?php if(@$page_data['indent']->id==$indent->id){echo 'selected';}?>
                                                    
                                                    
                                                    
                                                    {{$indent->id}}">{{$indent->request_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Issue Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="date_of_request" id="date" value="<?php if(@$page_data['indent']->date_of_request){echo @$page_data['indent']->date_of_request;}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">PR Reference No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['indent']->refrance_no}}" readonly>
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Date Of Request
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['indent']->created_at}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Issue Reference No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="issue_refrance_no">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Intra Store
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['indent']->intra_store_name}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-10 col-md-10">
                                            <input type="text" class="form-control" name="remarks" value="{{$page_data['indent']->remarks}}">
                                        </div>
                                        
                                    </div>

                                   
                                </div> 
                            </div>
                        </div>
                    </div>
                    <!-- close grn detail form -->
                    <!-- grn form for add item -->
                    <div class="card-body">
                        <div>
                            
                            <div>
                                @php 
                                    $i=1;
                                @endphp
                                @if($page_data['indent']==true)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Item Type</th>
                                                <th nowrap> Issue Unit</th>
                                                <th nowrap> Store Stock Qty</th>
                                                <th nowrap> Intra Stock Qty</th>
                                                <th nowrap> Request Qty</th>
                                                <th nowrap> Pending Qty</th>
                                                <th nowrap> Issued Qty</th>
                                                <th nowrap> Issue Qty</th>
                                                <th nowrap> Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            @foreach(@$page_data['indent_carts'] as $indent_cart)
                                            <?php 
                                                $main_stock = DB::table('store_grn_batches')->where(['item_id'=>$indent_cart->item_id])->first();
                                                // $intra_stock = DB
                                            ?>
                                            
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$indent_cart->item_name}}</td>
                                                <td>{{get_store_item_master_by_id($indent_cart->item_id)->item_type_name}}</td>
                                                <td>{{get_store_item_master_by_id($indent_cart->item_id)->store_unit_name}}</td>
                                                <td>{{$main_stock->total_quantity}}</td>
                                                <td>0</td>
                                                <td>{{$indent_cart->request_qty}}</td>
                                                <td>{{$indent_cart->request_qty}}</td>
                                                <td>0</td>
                                                
                                                <td>
                                                <input type="hidden" id="request_qty_{{$indent_cart->id}}" value="{{$indent_cart->request_qty}}">
                                                    <input type="text" class="form-control approve_qty" name="approve_qty_{{$indent_cart->id}}" data-indent_id="{{$indent_cart->id}}" style="width:100px;" value="0">
                                                </td>
                                                <td>{{get_store_item_master_by_id($indent_cart->item_id)->item_type_name}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    
                                </div>
                                <br>
                                @endif
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-8 col-md-8"></div>
                                        <label class="col-lg-2 col-md-2 control-label">	
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <button type="reset" class="btn btn-info m-r-20">Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </form>
                <hr>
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
                                <?php if($results==true){foreach($results as $result){ ?>
                                <tr class="odd gradeX">
                                    <td>{{++$i}}</td>
                                    <td>{{$result->intra_store_name}}</td>
                                    <td>{{$result->request_no}}</td>
                                    <td>{{$result->date_of_request}}</td>
                                    <td>{{$result->created_at}}</td>
                                    <td>{{$result->approve_remarks}}</td>
                                    <td>{{$result->approve_by_name}}</td>
                                    <td>
                                        <a href="{{url('store/transaction/intra-store/'.$result->id.'/direct-issue-invoice/'.$result->time_stamps)}}" target="blank" class="btn btn-info m-r-20">Print</a>
                                    </td>
                                </tr>

                                <?php } }?>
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
