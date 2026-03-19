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
                <form action="{{url('store/transaction/store/'.$page_data['row']->id.'/store-intra-store-receive/'.$page_data['row']->uid)}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Return No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="retunr_receive_id" id="retunr_receive_id" onchange="location = this.value;">
                                                    <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['results'] as $rec)
                                                    <option value="{{url('store/transaction/store/'.$rec->id.'/intra-store-receive/'.$rec->uid)}}" <?php if(@$page_data['row']->id==$rec->id){echo 'selected';}?>
                                                    {{$rec->id}}">{{$rec->return_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="{{$page_data['row']->created_at}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">From Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{$page_data['row']->from_depatment_name}}">
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	User
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['row']->created_by_name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" required name="remarks" value="{{$page_data['indent']->remarks}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	To Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="Intra Store" readonly>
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
                                @if($page_data['carts']==true)
                                <br>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width"  id="example4">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap> Item</th>
                                                <th nowrap> Batch No</th>
                                                <th nowrap> Item Type</th>
                                                <th nowrap> Issue Unit</th>
                                                <th nowrap> Store Stock Qty</th>
                                                <th nowrap> Return Qty.</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            @foreach(@$page_data['carts'] as $cart)
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$cart->item_name}}</td>
                                                <td>{{$cart->batch_no}}</td>
                                                <td>{{get_store_item_master_by_id($cart->item_id)->item_type_name}}</td>
                                                <td>{{get_store_item_master_by_id($cart->item_id)->store_unit_name}}</td>
                                                <td>{{$cart->total_qty}}</td>
                                                <td>{{$cart->return_qty}}</td>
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
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
