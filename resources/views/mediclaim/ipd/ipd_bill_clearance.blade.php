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
                                        @include('search_filters.hospital_sub_departments')
                                        <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="ipid" id="ipid" value="{{$post_data['ipid']}}">
                                        </div>
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> Bed / Ward	 </th>
                                        <th nowrap> Company		 </th>
                                        <th nowrap> Doctor	 </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> DOA & Time		</th>
                                        <th nowrap> Hospi Amt		</th>
                                        <th nowrap> Hospi Dis		 </th>
                                        <th nowrap> Pkg Amt		</th>
                                        <th nowrap> Pkg Dis		 </th>
                                        <th nowrap> Phar Amt	 </th>
                                        <th nowrap> Phar Dis		 </th>
                                        <th nowrap> Bill Amt		 </th>
                                        <th nowrap> Paid Amt		</th>
                                        <th nowrap> Refund Amt		 </th>
                                        <th nowrap> TDS Amt		</th>
                                        <th nowrap> Write Off		 </th>
                                        <th nowrap> OutStanding		</th>
                                        <!-- <th nowrap> Bill Date		 </th>
                                        <th nowrap> Bill No			 </th>
                                        <th nowrap> Days		 </th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($response_data)>0)
                                        {
                                            $ha=0;$hd=0;$pa=0;$pd=0;$ba=0;$pa=0; $ra=0;$woa=0;$osa=0;
                                            foreach($response_data as $response)
                                            {
                                                $ha+= round($response['hospital_amount']);
                                                $hd+= round($response['hospital_discount']);
                                                $pc+= round($response['packageCharge']);
                                                $pd+= round($response['packageDiscount']);
                                                $pa+= round($response['pharmacy_amount']);
                                                $pd+= round($response['pharmacy_discount']);
                                                $ba+= round($response['bill_amount']);
                                                $pa+= round($response['paid_amount']); 
                                                $ra+= round($response['refund_amount']);
                                                $tds+= round($response['write_off_amount']);
                                                $woa+= round($response['totalTdsAmount']);
                                                $osa+= round($response['outstanding_amount']);
                                                $appt_number = str_replace('/','_',$response['appointment_number']);
                                                if($response['outstanding_amount']!=0){
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$response['uhid']}}</td>
                                        <td nowrap><a target="blank" href="{{url('/ipd/transaction/ipd-bill-payment/'.$appt_number)}}">{{$response['ipid']}}</a></td>
                                        <td nowrap>{{$response['patient_name']}}</td>
                                        <td nowrap>{{$response['bed']}}/ {{$response['ward']}}</td>
                                        <td nowrap>{{$response['company']}}</td>
                                        <td nowrap>{{$response['doctor']}}</td>
                                        <td nowrap>{{$response['department']}}</td>
                                        <td nowrap>{{$response['doa']}}</td>
                                        <td nowrap align="right"><strong>{{round($response['hospital_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['hospital_discount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['packageCharge'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['packageDiscount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['pharmacy_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['pharmacy_discount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['bill_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['paid_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['refund_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['totalTdsAmount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['write_off_amount'])}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($response['outstanding_amount'])}}.00</strong></td>

                                        
                                        
                                    </tr>
                                    <?php } } ?>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td align="right"><strong>Total: </strong></td>
                                        <td align="right"><strong>{{round($ha)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($hd)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($pa)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($pd)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($ba)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($ap)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($ra)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($tds)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($woa)}}.00 </strong></td>
                                        <td align="right"><strong>{{round($osa)}}.00 </strong></td>
                                    </tr>
                                
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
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
