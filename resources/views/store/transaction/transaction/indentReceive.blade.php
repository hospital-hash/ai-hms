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
                <form action="{{url('store/transaction/intra-store/'.$page_data['indent']->id.'/store-indent-receive/'.$page_data['indent']->time_stamps)}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Request No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="indent_request_no" id="indent_request_no" onchange="location = this.value;">
                                                    <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['indents'] as $indent)
                                                    <option value="{{url('store/transaction/intra-store/'.$indent->id.'/indent-receive/'.$indent->time_stamps)}}" <?php if(@$page_data['indent']->id==$indent->id){echo 'selected';}?>
                                                    {{$indent->id}}">{{$indent->request_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Intra Store
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['indent']->intra_store_name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Date Of Request
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" value="{{$page_data['indent']->created_at}}" readonly>
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-10 col-md-10">
                                            <input type="text" class="form-control" name="remarks" required value="">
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
                                                <th nowrap> Batch No</th>
                                                <th nowrap> Receive Qty	</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            @foreach(@$page_data['indent_carts'] as $indent_cart)
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$indent_cart->item_name}}</td>
                                                <td>{{$indent_cart->batch_no}}</td>
                                                <td>{{$indent_cart->approve_qty}}</td>
                                                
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
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Receive</button>
                                        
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
