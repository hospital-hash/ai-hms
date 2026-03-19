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
                                        @include('search_filters.payment_mode')
                                        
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
                        <?php if(@$post_data){?>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-1 col-md-1 control-label">To</label>
                                    <div class="col-lg-3 col-md-3">
                                        ................................................<br>................................................   
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-12 col-md-12">
                                         find the cheque No. (....................)  attached dated ......................... for transfer for the month of ......................... of Rs-<span id="netCommissionAmt"></span>/- The details for transfer are given below.						
						            </div>
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <!--<th nowrap>Bill No	</th>-->
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Account Holder	</th>
                                        <th nowrap>Amount </th>
                                        <th nowrap> Account No </th>
                                        <th nowrap> IFSC Code	</th>
                                        <th nowrap> Bank </th>
                                        <th nowrap> Mode </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                              $referralDcotor = get_referral_by_masters($result->referral_master_id);  
                                              if(true){
                                                $totalCommissionAmt += $result->referralDoctorPaymentCart->sum('total_commission_amt');
                                                // if($referralDcotor->account_no){
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <!--<td nowrap>{{$result->receipt_no}}</td>-->
                                        <td nowrap>{{$referralDcotor->name}}</td>
                                        <td nowrap>{{$referralDcotor->account_holder_name}}</td>
                                        <td nowrap align="right"><strong>{{number_format($result->referralDoctorPaymentCart->sum('total_commission_amt'))}}.00</strong></td>
                                        <td nowrap>{{$referralDcotor->account_no}}</td>
                                        <td nowrap>{{$referralDcotor->ifsc_code}}</td>
                                        <td nowrap>{{$referralDcotor->bank_name}}</td>
                                        <td nowrap>{{$result->payment_mode}}</td>
                                    </tr>
                                    <?php } } //} ?>
                                    <tr>
                                        <input type="hidden" id="totalCommissionAmt" value="{{number_format($totalCommissionAmt)}}.00">
                                        <td nowrap ></td>
                                        <td nowrap ></td>
                                        <td nowrap align="right"><strong>Total</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($totalCommissionAmt)}}.00</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <?php }?>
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
<script>
    setTimeout(function() {
        const totalCommissionAmt = $("#totalCommissionAmt").val();
        $('#netCommissionAmt').html(totalCommissionAmt);
      }, 5000);
</script>
@endsection()


