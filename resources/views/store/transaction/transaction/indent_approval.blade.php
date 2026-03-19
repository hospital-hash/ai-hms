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
                <form action="{{url('store/transaction/intra-store/'.$page_data['indent']->id.'/store-indent-approval/'.$page_data['indent']->time_stamps)}}" method="post">
                @csrf
                    <div class="card">
                        <!-- grn detail form -->
                        <div class="card-body">
                            <div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Request No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="indent_request_no" id="indent_request_no" onchange="location = this.value;">
                                                    <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['indents'] as $indent)
                                                    <option value="{{url('store/transaction/intra-store/'.$indent->id.'/indent-approval/'.$indent->time_stamps)}}" <?php if(@$page_data['indent']->id==$indent->id){echo 'selected';}?>
                                                    {{$indent->id}}">{{$indent->request_no}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text"  class="form-control mdl-textfield__input" name="date_of_request"  value="{{@$page_data['indent']->intra_store_name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Requested By
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text"  class="form-control mdl-textfield__input" name="date_of_request" value="{{@$page_data['indent']->created_by_name}}" readonly>
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Date of Request
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" required class="form-control mdl-textfield__input" name="date_of_request" id="date" value="<?php if(@$page_data['indent']->date_of_request){echo @$page_data['indent']->date_of_request;}else{echo date('d-m-Y',time());}?>" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Indent Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly value="{{$page_data['indent']->remarks}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" required>
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        
                                        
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
                                                <th nowrap> Item Qty</th>
                                                <th nowrap> Approve Qty</th>
                                                <th nowrap> Action </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            @foreach(@$page_data['indent_carts'] as $indent_cart)
                                            
                                            <tr>
                                                <td>{{$i++}}</td>
                                                <td>{{$indent_cart->item_name}}</td>
                                                <td>
                                                    <input type="hidden" id="request_qty_{{$indent_cart->id}}" value="{{$indent_cart->request_qty}}">
                                                    {{$indent_cart->request_qty}}</td>
                                                <td>
                                                    <input type="text" class="form-control approve_qty" name="approve_qty_{{$indent_cart->id}}" data-indent_id="{{$indent_cart->id}}" style="width:100px;" value="{{$indent_cart->request_qty}}">
                                                </td>
                                                <td>
                                                    <a href="{{url('store/transaction/intra-store/'.$page_data['indent']->id.'/'.$indent_cart->id.'/remove-request-item/'.$page_data['indent']->time_stamps)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                        <i class="fa fa-trash-o "></i>
                                                    </a>
                                                    
                                                </td>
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
