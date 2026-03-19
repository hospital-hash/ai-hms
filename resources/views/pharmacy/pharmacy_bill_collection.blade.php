@extends('layouts/app')

@section('body_container')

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
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">From Date </label>
                                        
                                        <div class="col-lg-3 col-md-3">
                                        <input type="text"  class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">To Date 
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Receipt No
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="receipt_no" id="receipt_no" value="<?php echo @$post_data['receipt_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"></label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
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
                                        <th> Sr No	 </th>
                                        <th> Receipt No </th>
                                        <th> Member ID </th>
                                        <th> Patient Name </th>
                                        <th> Mobile No </th>
                                        <th> Payable Amount </th>
                                        <th> Created By </th>
                                        <th> Date </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['results'])>0) 
                                        {
                                            foreach(@$page_data['results'] as $result)
                                            {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{$i++}}</td>
                                        <td><a href="{{url('pharmacy/transaction/sale/'.$result->id.'/final-ph-bill-collection/'.$result->timestamp)}}" class="btn btn-info m-r-20">{{$result->receipt_no}}</a></td>
                                        <td>{{$result->opid_ipid}}</td>
                                        <td>{{$result->patient_name}}</td>
                                        <td>{{$result->mobile_no}}</td>
                                        <td>{{number_format($result->payable_amount,2)}}</td>
                                        <td>{{$result->created_by_name}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('pharmacy/transaction/sale/delete-ph-bill-collection/'.$result->id)}}" class="btn btn-info m-r-20" onclick="return confirm('Are you sure you want to Delete?');" >Delete</a>
                                        </td>
                                    </tr>
                                    <?php  } }else{ ?>
                                    <tr>
                                        <td colspan="13">No Data Found!</td>
                                    <tr>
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
