@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Receive From Nursing</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Pharmacy</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Transaction</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Intra Store</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active">Receive From Nursing</li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')        
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row">
            <?php error_reporting(0);?>
            <form method="post" action="{{url('pharmacy/transaction/intra-store/store-pharmacy-receive-from-patient/'.$type.'/'.$result_row->id.'/'.$requestNo)}}" enctype='multipart/form-data'>
                @csrf
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">                    
                            <label class="col-lg-2 col-md-2 control-label">Return No  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control" name="request_no"  id="request_no" onchange="location = this.value;">
                                    <option value="">~~ Select One ~~</option>
                                    <?php foreach($results as $result){?>
                                    <!-- <option value="{{url('pharmacy/transaction/intra-store/pharmacy-receive-from-patient/'.$result['type'].'/'.$result['id'].'/'.$result['receipt_no'])}}" <?php if(@$result_row->id==$result['id']){echo 'selected';}?> >{{$result['receipt_no']}}</option> -->
                                     <option value="{{url('pharmacy/transaction/intra-store/pharmacy-receive-from-patient/'.$result['type'].'/'.$result['id'].'/'.$result['receipt_no'])}}"
                                        @if(@$result_row->id == $result['id']) selected @endif>
                                        {{$result['receipt_no']}}
                                    </option>
                                    <?php }?>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Return Date  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{@$result_row->created_at}}">
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label"> @if($result_row->id) {{ucfirst($type)}} @endif  </label>
                            <div class="col-lg-2 col-md-2">
                                <a href="{{url('pharmacy/report/intra-store/ph-return-from-nursing')}}"target="blank" class="btn btn-info m-r-20">Report</a>
                                <a href="{{url('pharmacy/transaction/intra-store/pharmacy-receive')}}"  class="btn btn-info m-r-20">Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <?php if($result_row){?>
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr.	 </th>
                                        <th> Item Name </th>
                                        <th> Unit</th>
                                        <th> Batch </th>
                                        <th> Loose Qty </th>
                                        <th> Exp </th>
                                        <th> MRP</th>
                                        <th> Total Amt </th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1;  foreach($carts as $cart){?>
                                    <tr>
                                        <td>
                                            {{$i++}}
                                            <input type="hidden" name="cart_id[]" value="{{$cart->id}}">
                                        </td>
                                        <td>{{ $type == 'patient' ? $cart->item_name : $cart->ph_item_name }}</td>
                                        <td>{{ $type == 'patient' ? $cart->item_unit : get_ph_batch_by_batch_no_batch_id($cart->batch_no)->unit }}</td>
                                        <td>{{ $type == 'patient' ? $cart->batch_no : $cart->batch_no }}</td>
                                        <td>{{ $type == 'patient' ? $cart->return_loose_quantity : $cart->issue_quantity }}</td>
                                        <td>{{ $type == 'patient' ? $cart->exp_date : get_ph_batch_by_batch_no_batch_id($cart->batch_no)->expiry_date }}</td>
                                        <td>{{ $type == 'patient' ? $cart->item_mrp : get_ph_batch_by_batch_no_batch_id($cart->batch_no)->mrp }}</td>
                                        <td>{{ number_format($type == 'patient' ? $cart->sale_item_amount : get_ph_batch_by_batch_no_batch_id($cart->batch_no)->mrp, 2) }}</td>
                                    </tr>
                                    <?php }?>
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group row">                    
                   <label class="col-lg-10 col-md-10 control-label">  </label>
                    <div class="col-lg-2 col-md-2">
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <?php }?>
        </form>

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()