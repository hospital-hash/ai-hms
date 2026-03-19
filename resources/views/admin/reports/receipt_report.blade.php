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
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                    </div>
                                    <!-- <div class="form-group row">
                                        <label for="Module_type" class="col-lg-2 col-md-2 control-label">Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="Module_type"  id="Module_type">
                                                <option value="">~~ All ~~</option>
                                                <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                                <option value="IPD" <?php if($postData['receipt_type']=='IPD'){ echo 'selected';}?> >IPD</option>
                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <!-- <th nowrap>TYPE	 </th> -->
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>ID </th>
                                        <th nowrap>Receipt No </th>
                                        <th nowrap>BillAmt	 </th>
                                        <th nowrap>Received	</th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>OutStanding </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        $totalBillAmt = 0; $totalRecAmt = 0; $totalRefAmt = 0; $totalDisAmt = 0; $totalOutAmt = 0;
                                        foreach(@$results as $result){
                                        $outStandingAmt = $result->bill_amount - ($result->receive_amount + $result->refund_amount + $result->discount_amount);
                                        if($outStandingAmt<0)
                                        {
                                            $outStandingAmt = 0;
                                        }
                                        else
                                        {
                                            $outStandingAmt = $outStandingAmt;
                                        }

                                        $totalBillAmt += $result->bill_amount; 
                                        $totalRecAmt += $result->receive_amount; 
                                        $totalRefAmt += $result->refund_amount; 
                                        $totalDisAmt += $result->discount_amount; 
                                        $totalOutAmt += $outStandingAmt;
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i++}}</td>
                                      <td nowrap>{{$result->uhid}}</td>
                                      <td nowrap>{{$result->opid}}{{$result->ipid}}</td>
                                      <td nowrap>{{$result->receipt_no}}</td>
                                      <td nowrap><strong style="float:right;">{{number_format($result->bill_amount,2)}}</strong></td>
                                      <td nowrap><strong style="float:right;">{{number_format($result->receive_amount,2)}}</strong></td>
                                      <td nowrap><strong style="float:right;">{{number_format($result->refund_amount,2)}}</strong></td>
                                      <td nowrap><strong style="float:right;">{{number_format($result->discount_amount,2)}}</strong></td>
                                      <td nowrap><strong style="float:right;">{{number_format($outStandingAmt,2)}}</strong></td>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="3"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($totalBillAmt,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($totalRecAmt,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($totalRefAmt,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($totalDisAmt,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($totalOutAmt,2)}}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
