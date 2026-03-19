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
                                        
                                        @include('search_filters.company')
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <small style="color:red">Date Comming from Discharge Date</small><br><br>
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
                                        <th nowrap>Company Name	 </th>
                                        <th nowrap>Total Patient </th>
                                        <th nowrap>Bill Amount </th>
                                        <th nowrap>Total Receive </th>
                                        <th nowrap>Total OutStanding </th>
                                        <th nowrap>Total Discount </th>
                                        <th nowrap>Total WriteOff </th>
                                        <th nowrap>Total TDS </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                        if($post_data){
                                        $allTotalNetCharge=0; $allTotalPaidAmount=0; $allTotalDueAmount=0; $allTotalDiscount=0; $allTotalTdsAmount=0;
                                        foreach($page_data['results'] as $result){
                                            $DischargeFromDate = strtotime($post_data['from_date'].' 00:00:00');
                                            $DischargeToDate = strtotime($post_data['to_date'].' 23:59:59');
                                            $ipdConsults = DB::table('ipd_consultations')->select('ip_id','member_code','created_at','company_id','consultation_type','update_timestamp')->where(['company_id'=>$result->id,'status'=>3,'consultation_type'=>'internal'])->whereBetween('update_timestamp',[$DischargeFromDate,$DischargeToDate])->get();
                                            if(count($ipdConsults)>0){
                                            $totalNetCharge=0; $totalPaidAmount=0; $totalDueAmount=0; $totalDiscount=0; $totalTdsAmount=0;
                                            foreach($ipdConsults as $ipdConsult)
                                            {
                                                $ipdPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipdConsult->ip_id,$ipdConsult->member_code);
                                                $totalNetCharge += $ipdPatientBill['totalNetCharge'];
                                                $totalPaidAmount += $ipdPatientBill['totalPaidAmount'];
                                                $totalDueAmount += $ipdPatientBill['totalDueAmount'];
                                                $totalDiscount += ($ipdPatientBill['totalHospitalDiscount'] + $ipdPatientBill['totalPharmacyDiscountAmt']);
                                                $write_of_amount += $ipdPatientBill['write_of_amount'];
                                                $totalTdsAmount += $ipdPatientBill['totalTdsAmount'];
                                            }
                                            $allTotalNetCharge += $totalNetCharge;
                                            $allTotalPaidAmount += $totalPaidAmount;
                                            $allTotalDueAmount += $totalDueAmount;
                                            $allTotalDiscount += $totalDiscount;
                                            $allWrite_of_amount += $write_of_amount;
                                            $allTotalTdsAmount += $totalTdsAmount;
                                            $allTotalPatientCount += count($ipdConsults);
                                            
                                    ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>{{$result->credit_compay}}</td>
                                      <td><span style="float:right;">{{count($ipdConsults)}}</span></td>
                                      <td nowrap align="right"><strong>{{number_format($totalNetCharge,2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($totalPaidAmount,2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($totalDueAmount,2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($totalDiscount,2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($write_of_amount,2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($totalTdsAmount,2)}}</strong></td>
                                      
                                    <?php } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="1"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalPatientCount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalNetCharge,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalPaidAmount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalDueAmount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalDiscount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allWrite_of_amount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalTdsAmount,2)}}</span></td>
                                    </tr>
                                    <?php }?>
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
