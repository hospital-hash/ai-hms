@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Pharmacy Receive</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Pharmacy</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Transaction</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="#">Intra Store</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active">Pharmacy Receive</li>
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
            <form method="post" action="{{url('pharmacy/transaction/intra-store/'.$result_row->id.'/store-pharmacy-receive/'.$result_row->request_no)}}" enctype='multipart/form-data'>
                @csrf
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                        <div class="form-group row">                    
                            <div>
                                <a href="javascript:void(0)" id="intra_store_return" class="btn btn-info m-r-20">Intra Store Return</a> &nbsp;
                                <a href="{{url('pharmacy/transaction/intra-store/pharmacy-receive-from-patient/nursing')}}" class="btn btn-info m-r-20">Nursing Return</a> &nbsp;
                                <a href="{{url('pharmacy/transaction/intra-store/intra-store-return-report')}}" target="blank" class="btn btn-info m-r-20">Report</a>
                            </div>
                        </div>
                    <div class="card-body" id="bar-parent10" style="display:none">
                        <div class="form-group row">                    
                            <label class="col-lg-2 col-md-2 control-label">Issue No  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control" name="request_no"  id="request_no" onchange="location = this.value;">
                                    <option value="">~~ Select One ~~</option>
                                    <?php foreach($results as $result){?>
                                    <option value="{{url('pharmacy/transaction/intra-store/'.$result->id.'/pharmacy-receive/'.$result->request_no)}}" <?php if(@$result_row->id==$result->id){echo 'selected';}?> >{{$result->request_no}}</option>
                                    <?php }?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Issue Date  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{@$result_row->created_at}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">From Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" value="{{@$result_row->store_name}}" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">To Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" value="Pharmacy" readonly>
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
                                        <th> Pack Qty </th>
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
                                        <td>{{$cart->item_name}}</td>
                                        <td>{{$cart->item_unit}}</td>
                                        <td>{{$cart->batch_no}}</td>
                                        <td>{{$cart->return_pack_quantity}}</td>
                                        <td>{{$cart->exp_date}}</td>
                                        <td>{{$cart->item_mrp}}</td>
                                        <td>{{$cart->sale_item_amount}}</td>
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
<script>
    document.getElementById("intra_store_return").addEventListener("click", function () {
        let el = document.getElementById("bar-parent10");
        if (el.style.display === "none") {
            el.style.display = "block";
            this.innerHTML = "Back";
        } else {
            el.style.display = "none";
            this.innerHTML = "Intra Store Return"; 
        }
    });

</script>
@endsection()