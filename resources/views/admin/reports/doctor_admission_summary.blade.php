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
                                        @include('search_filters.doctors')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.opd_ipd_module')
                                        <label class="col-lg-6 col-md-6 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <small style="color:#007d9e;">please check from admission date</small>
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
                                        <th nowrap>Doctor	 </th>
                                        <th nowrap>Department 	 </th>
                                        <th nowrap>Total OPD </th>
                                        <th nowrap>Total IPD </th>
                                        <th nowrap>Total Bill	 </th>
                                        <th nowrap>Total Discount	</th>
                                        <th nowrap>Total Paid	 </th>
                                        <th nowrap>Total Out Standing	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                        foreach($page_data['results'] as $result){
                                            $opd_count += $result['opd_count'];
                                            $ipd_count += $result['ipd_count'];
                                            $total_bill += $result['total_bill'];
                                            $total_discount += $result['total_discount'];
                                            $total_paid += $result['total_paid'];
                                            $total_out_standing += $result['total_out_standing'];
                                    ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>Dr. {{$result['doctor']}}</td>
                                      <td nowrap>{{$result['department_name']}}</td>
                                      <td nowrap>{{$result['opd_count']}}</td>
                                      <td nowrap>{{$result['ipd_count']}}</td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_bill'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_discount'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_paid'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_out_standing'],2)}}</strong></td>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="2"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($opd_count,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($ipd_count,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_bill,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_discount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_paid,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_out_standing,2)}}</span></td>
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
