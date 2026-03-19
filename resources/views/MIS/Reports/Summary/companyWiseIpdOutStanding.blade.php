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
                                        @include('search_filters.company')
                                        @if($type=='monthly')
                                        <label class="col-lg-2 col-md-2 control-label">Month</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control searchWithDropDown" name="month">
                                                <option value="">All</option>
                                                <?php
                                                // Array of months
                                                $months = array(
                                                    'January', 'February', 'March', 'April', 'May', 'June', 
                                                    'July', 'August', 'September', 'October', 'November', 'December'
                                                );
                                                
                                                // Loop through the months array
                                                foreach ($months as $index => $month) {
                                                    $monthValue = sprintf('%02d', $index + 1);
                                                    $selected = ($monthValue==$post_data['month']) ? 'selected' : '';
                                                    // Using the index as the value (1 for January, 2 for February, etc.)
                                                    echo "<option value='".$monthValue."' $selected>$month</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        @endif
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
                                        <th nowrap>OutStanding Amount </th>
                                        <th nowrap>Number of Patient </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                        if($post_data){
                                        // $DischargeFromDateTest = strtotime(date("1-01-Y").' 00:00:00');
                                        // $DischargeToDateTest = strtotime(date("31-01-Y").' 23:59:59');
                                        // $ipdConsultsTest = DB::table('ipd_consultations')->select('ip_id','member_code','created_at','company_id')->where(['status'=>3,'consultation_type'=>'internal'])->whereBetween('update_timestamp',[$DischargeFromDateTest,$DischargeToDateTest])->get();
                                        // echo count($ipdConsultsTest);
                                        foreach($page_data['results'] as $result){
                                            if($type=='daily')
                                            {
                                                // // $DischargeFromDate = strtotime(date("d-m-Y").' 00:00:00');
                                                // // $DischargeToDate = strtotime(date("d-m-Y").' 23:59:59');
                                                // $ipdConsults = DB::table('ipd_consultations')->select('ip_id','member_code','created_at','company_id')->where(['company_id'=>$result->id,'status'=>3,'consultation_type'=>'internal'])->get();
                                                
                                            }
                                            else if($type=='monthly')
                                            {
                                                if($post_data['month'])
                                                {
                                                    $month = $post_data['month'];
                                                    $DischargeFromDate = strtotime(date("1-$month-Y").' 00:00:00');
                                                    $DischargeToDate = strtotime(date("31-$month-Y").' 23:59:59');
                                                }
                                                else
                                                {
                                                    $DischargeFromDate = strtotime(date("1-m-Y").' 00:00:00');
                                                    $DischargeToDate = strtotime(date("31-m-Y").' 23:59:59');
                                                }
                                                $ipdConsults = DB::table('ipd_consultations')->select('ip_id','member_code','created_at','company_id')->where(['company_id'=>$result->id,'status'=>3,'consultation_type'=>'internal'])->whereBetween('update_timestamp',[$DischargeFromDate,$DischargeToDate])->get();
                                            }
                                            
                                            if(count($ipdConsults)>0){
                                            
                                            $totalOutStandingAmount=0;
                                            foreach($ipdConsults as $ipdConsult)
                                            {
                                                
                                                $ipdPatientBill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipdConsult->ip_id,$ipdConsult->member_code);
                                                $totalOutStandingAmount += $ipdPatientBill['totalDueAmount'];
                                            }
                                            $allTotalOutStandingAmount += $totalOutStandingAmount;
                                            $allTotalPatientCount += count($ipdConsults);
                                            
                                    ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>{{$result->credit_compay}}</td>
                                      <td nowrap align="right"><strong>{{number_format($totalOutStandingAmount,2)}}</strong></td>
                                      <td><span style="float:right;">{{count($ipdConsults)}}</span></td>
                                    <?php } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="1"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalOutStandingAmount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($allTotalPatientCount,2)}}</span></td>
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
