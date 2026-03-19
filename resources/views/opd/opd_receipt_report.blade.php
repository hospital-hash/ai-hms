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
                                        @include('search_filters.patient_type')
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
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>OPID </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> Receipt Date		 </th>
                                        <th nowrap> Receipt No		 </th>
                                        <th nowrap> Receipt Type	 </th>
                                        <th nowrap> Payment Mode		</th>
                                        <th nowrap> Bank Name		 </th>
                                        <th nowrap> Trans./Cheque.No		</th>
                                        <th nowrap> Received Amt		</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; $total_amount = 0;
                                        if(count(@$results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                                if($result['paid_amount']!=0 || $result['paid_amt']!=0)
                                                {
                                                if($result['paid_amount'])
                                                {
                                                    $receive_amt = $result['paid_amount']; 
                                                }
                                                if($result['paid_amt'])
                                                {
                                                    $receive_amt = $result['paid_amount']; 
                                                }
                                                $total_amount += $receive_amt;
                                                if(substr($result['receipt_no'], 0, 5)=='UMHMR')
                                                {
                                                    $receiptNo = $result['receipt_no'];
                                                }
                                                else
                                                {
                                                    $receiptNo = '';
                                                }
                                    ?>
                                    <tr>
                                    <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            <?php 
                                                echo @$result['uhid'] ? @$result['uhid'] : '';
                                                echo @$result['member_code'] ? @$result['member_code'] : '';
                                            ?>
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                echo @$result['opid'] ? @$result['opid'] : '';
                                                echo @$result['op_id'] ? @$result['op_id'] : '';
                                            ?>
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                $member_code = @$result['uhid'] ? @$result['uhid'] : @$result['member_code'];
                                            ?>
                                            {{
                                                @get_patient_by_patient_code($member_code)->title.' '.@get_patient_by_patient_code($member_code)->first_name.' '.
                                                @get_patient_by_patient_code($member_code)->middle_name.' '.
                                                @get_patient_by_patient_code($member_code)->last_name
                                            }}
                                        </td>
                                            <td nowrap>{{substr($result['created_at'],0,10)}}
                                            </td>
                                        <td nowrap>{{@$receiptNo}}</td>
                                        <td nowrap></td>
                                        <td nowrap>{{$result['payment_mode']}}</td>
                                        <td nowrap>{{$result['bank_id']}}</td>
                                        <td nowrap>{{$result['check_number']}}</td>
                                        <td nowrap><span style="float:right;">{{$result['paid_amount'].$result['paid_amt']}}.00</span></td>
                                    </tr>
                                    <?php } }?>
                                    <tr>
                                        <td colspan="9" align="center"></td>
                                        <td><strong>Total Amount</strong></td>
                                        <td><strong style="float:right;">{{number_format($total_amount)}}.00</strong></td>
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
