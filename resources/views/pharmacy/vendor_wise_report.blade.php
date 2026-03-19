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
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text"  class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">GRN No 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="grn_no" id="grn_no" value="<?php echo @$post_data['grn_no'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Invoice No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="invoice_no" value="<?php echo @$post_data['invoice_no'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Vendor 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="vendor_id">
                                                <option value="">All</option>
                                                <?php 
                                                $vendors = DB::table('ph_vendor_masters')->where('status',1)->get();
                                                foreach($vendors as $vendor){
                                                ?>
                                                <option value="{{@$vendor->id}}" <?php if(@$post_data['vendor_id']==@$vendor->id){echo 'selected';}?> >{{$vendor->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Txn Type  
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="transaction_type">
                                                <option value="">All</option>
                                                <option value="direct_grn" <?php if(@$post_data['transaction_type']=='direct_grn'){echo 'selected';}?>>Direct GRN</option>
                                                <option value="indent_grn" <?php if(@$post_data['transaction_type']=='indent_grn'){echo 'selected';}?>>Indent Through GRN</option>
                                            </select>
                                        </div>
                                        <br><br>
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
                            @include('printModule.reportPrintHeader')
                            <?php if($post_data){?>
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        foreach($post_data as $key => $data){
                                            if($key!='_token' && $data!=''){
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$data}}" readonly>
                                    </div> 
                                        <?php } } ?>
                                </div>
                            </div>
                            <?php }?>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <!-- <th nowrap> PO Type </th> -->
                                        <th nowrap> Invoice Date </th>
                                        <th nowrap> Invoice No </th>
                                        <th nowrap> GRN No </th>
                                        <th nowrap> Vendor </th>
                                        <th nowrap> Total Amt </th>
                                        <th nowrap> User </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0) 
                                        {
                                            foreach(@$results as $result)
                                            {
                                                $total_amount += $result->payable_amount;
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->invoice_number}}</td>
                                        <td nowrap>{{$result->grn_no}}</td>
                                        <td nowrap>{{ucfirst(@get_ph_vendor_master($result->vendor_id)->name)}}</td>
                                       
                                        <td nowrap>
                                        <span style="float:right">
                                            <!--round($result->payable_amount,2)-->
                                            <strong>{{number_format($result->payable_amount,2)}}</strong>
                                        </span>
                                        </td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                       
                                    </tr>
                                    
                                    <?php  } ?>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td align="right"><strong>Total</stong></td>
                                        <td align="right"><strong>{{number_format($total_amount,2)}}</strong></td>
                                    </tr>
                                    <?php }else{ ?>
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
