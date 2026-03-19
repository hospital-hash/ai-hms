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
                            <form method="post" action="{{url('ipd/reports/ipd-details-bills')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="ipid" value="<?php if(@$post_data['ipid']){echo @$post_data['ipid'];}else{echo '';}?>">
                                        </div>    
                                    
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <!-- <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a> -->
                                        </div>
                                    </div>
                                    
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable">
                            Payment Details
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>Sr No</th>
                                        <th nowrap> Receipt No	 </th>
                                        <th nowrap> Total Charge </th>
                                        <th nowrap> Received Amt </th>
                                        <th nowrap> Refund Amt </th>
                                        <th nowrap> Transaction Date </th>
                                        <th nowrap>Bank Name	</th>
                                        <th nowrap>Reference No</th>
                                        <th nowrap>Payment Mode	</th>
                                        <th nowrap>User	</th>
                                        <th nowrap>Action	</th>
                                    </tr>
                                </thead>
                                <tbody id="cart_tbody">
                                <?php 
                                    $i=1;
                                    $total_debit = 0; $discount_amt = 0; $total_credit = 0;
                                    foreach($page_data['trxns'] as $trxns)
                                    {
                                        if($trxns->reason=='Add Balance' || $trxns->reason=='Refund Balance'){
                                        $refund_amt = ($trxns->reason=='IPD Service Charge') ? 0 : $trxns->debit_amount;
                                        $total_refund_amount += ($trxns->reason=='Refund Balance') ? $trxns->debit_amount : 0;
                                ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$trxns->receipt_no}}</td>
                                        <td nowrap>0.00</td>
                                        <td nowrap><span style="float: right">{{number_format($trxns->credit_amount - $tds_credit_amount)}}.00</span></td>
                                        <td nowrap><span style="float: right">{{number_format($refund_amt)}}.00</span></td>
                                        <td nowrap>{{$trxns->created_at}}</td>
                                        <td nowrap></td>
                                        <td nowrap>{{$trxns->reference_no}}</td>
                                        <td nowrap>{{$trxns->payment_mode}}</td>
                                        <td nowrap>{{strtoupper($trxns->user_name)}}</td>
                                        <td nowrap><a href="{{url('/ipd/transaction/ipd-payment-receipt/'.$trxns->receipt_no.'/'.$trxns->id)}}" target="blank" class="btn btn-info m-r-20">Print</a></td>
                                    </tr>
                                <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Bill No	 </th>
                                        <th nowrap>DOD Date/Time	 </th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td nowrap>1</td>
                                        <td nowrap>
                                            {{$result->member_code}}
                                            <input type="hidden" class="ipid" value="{{$result->ip_id}}">
                                            <input type="hidden" class="uhid" value="{{$result->member_code}}">
                                        </td> 
                                        <td nowrap>{{$result->ip_id}}</td>
                                        <td nowrap>{{$result->discharge_bill_no}}</td>
                                        <td nowrap>{{date("Y-m-d H:i:s",$result->update_timestamp)}}</td>
                                       
                                        <td nowrap>
                                            <?php 
                                                $date = substr($result->ip_id,5,2);
                                                $month = substr($result->ip_id,7,2);
                                                $year = '20'.substr($result->ip_id,9,2);
                                                $conditionDate = date("Y-m-d", strtotime('31-12-2023'));
                                                $addmissionDate = substr($result->created_at,0,10);
                                                if(true){
                                            ?>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_ipd_discharge_bill">Detail Bill</a>
                                            <?php }else{?>
                                            <a href="https://umcarchive.hospicares.in/ipd/ipd-discharge-bill-print/{{str_replace('/','_',$result->member_code)}}/{{str_replace('/','_',$result->ip_id)}}" target="_blank" class="btn btn-info m-r-20 print_ipd_discharge_bill">Detail Bill</a>
                                            <?php }?>
                                        </td>
                                        <td nowrap>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 pharmacy_detail_bill_invoice">Phamacy Bill</a>
                                        </td>
                                        <td nowrap>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 dischage_bill_invoice">Discharge Bill</a>
                                        </td>
                                        <td nowrap>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 discharge_slip_invoice">Discharge Slip</a>
                                        </td>
                                        <?php 
                                            $dischargeSummary = DB::table('mrd_discharge_summaries')->where(['uhid'=>$result->member_code,'opid_ipid'=>$result->ip_id])->first();
                                            if($dischargeSummary==true){
                                            $print_url = url($dischargeSummary->id.'mrd/transaction/discharge/'.$dischargeSummary->timestamp);
                                        ?>
                                        <td nowrap>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20" onclick="window.open('<?php echo '../../mrd/transaction/discharge/'.$dischargeSummary->id.'/discharge-summary-print/'.$dischargeSummary->timestamp;?> ', 'thePopup', 'width=950,height=650')">Discharge Summary</a>
                                        </td>
                                        <?php }?>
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
