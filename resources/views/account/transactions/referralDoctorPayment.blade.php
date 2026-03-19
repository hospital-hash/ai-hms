@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">PRO Member</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control pro_master_id searchWithDropDown" id="pro_master_id" name="pro_master_id">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    $pros = DB::table('marketing_pro_masters')->select('id','name')->where('status',1)->get();
                                                    foreach($pros as $pro){
                                                ?>
                                                <option value="{{$pro->id}}" @if($post_data['pro_master_id']==$pro->id) selected @endif >{{$pro->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id">
                                                <option value="">~~ Select Type ~~</option>
                                                <?php 
                                                    $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                                    foreach($referral_types as $referral_type){
                                                ?>
                                                <option value="{{$referral_type->id}}" @if($post_data['referral_type_id']==$referral_type->id) selected @endif >{{$referral_type->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class  searchWithDropDown" name="referral_master_id" id="referral_master_id">
                                                <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['referral'] as $referral)
                                                <option value="{{@$referral->id}}"  @if($post_data['referral_master_id']==$referral->id) selected @endif>{{$referral->name}}</option>
                                            @endforeach
                                            </select>
                                        </div>
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Status </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control status" id="status" name="status">
                                                <option value="">~~ All ~~</option>
                                                <option value="accept" @if($post_data['status']=="accept") selected @endif> Accept</option>
                                                <option value="reject" @if($post_data['status']=="reject") selected @endif> Reject</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-5 col-md-5 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <form method="post" action="{{url('account/transaction/store-referral-doctor-payment')}}" class="submit_form">
                            @csrf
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
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>UHID	 </th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Patient </th>
                                        <th nowrap>Company </th>
                                        <th nowrap>Doctor	</th>
                                        <th nowrap>Department	 </th>
                                        <th nowrap>DOA & Time </th>
                                        <th nowrap>DOD & Time	 </th>
                                        <th nowrap>Hospi Amt	 </th>
                                        <th nowrap>Phar Amt	 </th>
                                        <th nowrap>BillAmt	 </th>
                                        <th nowrap>Paid	</th>
                                        <th nowrap>Discount </th>
                                        <th nowrap>Refund	 </th>
                                        <th nowrap>OutStanding </th>
                                        <th nowrap> PRO Members </th>
                                        <th nowrap>Doctor </th>
                                        <th nowrap>Status</th>
                                        <th nowrap>Commission Amt </th>
                                        <th nowrap>Date </th>
                                        <th nowrap>User </th>
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
                                            $totalConsultOutStandAmt=0; $totalNetCommissionAmt = 0;
                                            foreach(@$results as $result)
                                            {
                                                $qry = DB::table('account_referral_doctor_payment_carts')->where(['mark_opd_ipd_ref_comm_id'=>$result->id])->first();
                                                if($qry==false)
                                                {
                                                if($result->service_type=='opd')
                                                {

                                                }
                                                if($result->service_type=='ipd')
                                                {
                                                    // $consult = DB::table('ipd_consultations')->select('ip_id','company_id','sub_ward_id','discharge_bill_no','member_code','company_name','doctor_id','bed_name','department_id','created_at','updated_at')->where('ip_id',$result->ipid_opid)->first();
                                                    $consult = DB::table('ipd_consultations')->where('ip_id',$result->ipid_opid)->first();
                                                    // ipd service cart
                                                    $serviceCarts = DB::table('ipd_service_carts')->select('uhid','ipid','status','ipd_service_charge','discount_amount','discount_percent')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id])->where('status','!=',6)->get();
                                                    $serviceCartTotalAmt = 0; $serviceCartTotalDistAmt = 0;
                                                    foreach($serviceCarts as $serviceCart)
                                                    {
                                                        $serviceCartTotalAmt += $serviceCart->ipd_service_charge;
                                                        $total_discount_amt = ($serviceCart->discount_percent * $serviceCart->ipd_service_charge) /100;
                                                        $serviceCartTotalDistAmt += $total_discount_amt;
                                                    }
                                                    // ipd transaction
                                                    $transactions = DB::table('ipd_transactions')->select('uhid','ipid','status','reason','credit_amount','debit_amount')->where(['uhid'=>$consult->member_code,'ipid'=>$consult->ip_id,'status'=>1])->get();
                                                    $trxnTotalCredit = 0; $trxnTotalDebit = 0;
                                                    foreach($transactions as $transaction)
                                                    {
                                                        if($transaction->reason=='Add Balance')
                                                        {
                                                            $trxnTotalCredit += $transaction->credit_amount;
                                                        }
                                                        if($transaction->reason=='Refund Balance')
                                                        {
                                                            $trxnTotalDebit += $transaction->debit_amount;
                                                        }
                                                        
                                                        
                                                    }
                                                    // ipd pharmacy bill
                                                    $pharmacyTrxns = DB::table('ph_intra_store_issue_to_patients')
                                                                    ->select("ip_id","uh_id","net_amount")
                                                                    ->where(['ip_id'=>$consult->ip_id,'uh_id'=>$consult->member_code])
                                                                    ->get();
                                                    $pharmacyAmt = 0; $pharmacyDiscountAmt = $consult->ipd_pharmacy_discount_amount;
                                                    foreach($pharmacyTrxns as $pharmacyTrxn)
                                                    {
                                                        $pharmacyAmt += $pharmacyTrxn->net_amount;
                                                        // $pharmacyDiscountAmt += $pharmacyTrxn->discount_amount;
                                                    }
                                                    // total charge
                                                    $totalBillCharge = $serviceCartTotalAmt + $pharmacyAmt;
                                                    $serviceCartTotalDistAmt = ($serviceCartTotalDistAmt>0) ? ($serviceCartTotalDistAmt - $trxnTotalCredit) : 0;
                                                    // calculate outstanding amount
                                                    $hospital_due_amount = $totalBillCharge - ($serviceCartTotalDistAmt + ($trxnTotalCredit - $trxnTotalDebit) + $pharmacyDiscountAmt);
                                                    $pharmacy_due_amount = $pharmacyAmt - $pharmacyDiscountAmt;
                                                    $consultOutStandAmt = $hospital_due_amount + $pharmacy_due_amount;
                                                    if($consultOutStandAmt>0)
                                                    {
                                                        $consultOutStandAmt = $consultOutStandAmt;
                                                    }
                                                    else
                                                    {
                                                        $consultOutStandAmt = '0.00';
                                                    }
                                                    $totalHopitalCharge += $serviceCartTotalAmt;
                                                    $totalPharmacyCharge += $pharmacyAmt;
                                                    $totalConsultBillAmt += $totalBillCharge;
                                                    $totalConsultPaidAmt += $trxnTotalCredit;
                                                    $totalConsultRefAmt += 0;
                                                    $totalConsultdistAmt += $serviceCartTotalDistAmt + $pharmacyDiscountAmt;
                                                    $totalConsultOutStandAmt += $consultOutStandAmt;
                                                }
                                                $totalNetCommissionAmt +=$result->net_commission_amount;
                                    ?>
                                    <tr>
                                      <td nowrap>{{$i}}</td>
                                      <td nowrap>{{$consult->member_code}}</td>
                                      <td nowrap>{{$consult->ip_id}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_patient_code($consult->member_code)->first_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->middle_name.' '.get_patlent_selected_rows_by_patient_code($consult->member_code)->last_name}}</td>
                                      <td nowrap>{{$consult->company_name}}</td>
                                      <td nowrap>{{get_patlent_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_patlent_selected_rows_by_member_code($consult->doctor_id)->last_name}}</td>
                                      <td nowrap>{{get_hospital_sub_department_by_id($consult->department_id)->name}}</td>
                                      <td nowrap>{{$consult->created_at}}</td>
                                      <td nowrap>{{$consult->updated_at}}</td>
                                      <td nowrap><strong style="float:right">{{number_format($serviceCartTotalAmt)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($pharmacyAmt)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($totalBillCharge)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($trxnTotalCredit)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($serviceCartTotalDistAmt + $pharmacyDiscountAmt)}}.00</strong></td>
                                      <td nowrap><strong style="float:right">0.00</strong></td>
                                      <td nowrap><strong style="float:right">{{number_format($consultOutStandAmt)}}.00
                                          <!--{{$serviceCartTotalAmt.' - '.$serviceCartTotalDistAmt.' - '.$serviceCartTotalAmt.' - '.$trxnTotalCredit.' - '.$trxnTotalDebit}}.00-->
                                          </strong></td>
                                      <td nowrap>{{strtoupper($result->marketing_pro_name)}}</td>
                                      <td nowrap>{{strtoupper($result->referral_master_name)}}</td>
                                      <td nowrap>{{strtoupper($result->level_three_status)}}</td>
                                      <td nowrap><strong style="float:right">{{number_format($result->net_commission_amount)}}.00
                                      <td nowrap>{{$result->level_four_created_at}}</td>
                                      <td nowrap>{{$result->level_four_user_name}}</td>
                                      <td nowrap>
                                            <?php if($post_data['referral_master_id'] != '') {?>
                                            <input type="checkbox" name="marketing_opd_ipd_referral_commission_id[]" value="{{$result->id}}">
                                            <?php }else{ ?>
                                            <strong>Please Select Referred By</strong>
                                            <?php }?>
                                        </td>
                                    </tr>
                                    <?php $i++; } }?>
                                    <tr>
                                        <td colspan="18"></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong style="float:right">{{number_format($totalNetCommissionAmt)}}.00</strong></td>
                                    </tr>
                                
                                
                                    <?php }else{ ?>
                                    <tr>
                                        <td colspan="22" align="center">No Data Found!!!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <?php 
                            if($post_data['referral_master_id']){
                                $referral = DB::table('referral_by_masters')->where(['id'=>$post_data['referral_master_id']])->first();
                        ?>
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Account Holder Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" value="{{$referral->account_holder_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Account Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" value="{{$referral->account_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Branch</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" value="{{$referral->branch}}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">IFSC Code</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" value="{{$referral->ifsc_code}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UPI No</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control" value="{{$referral->upi_no}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group row">
                                <div class="form-group row">
                                    <label class="col-lg-3 col-md-3 control-label">Payment Mode</label>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="radio" name="payment_mode" class="cash_mode" value="Cash" id="Cash" required="required">  <label for="Cash">Cash </label>&nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="payment_mode" class="upi_mode" value="UPI" id="upi_mode"> <label for="upi_mode">UPI</label> &nbsp;&nbsp;&nbsp;
                                        <input type="radio" name="payment_mode" class="online_mode" value="Online" id="Online"> <label for="Online">Online</label> &nbsp;&nbsp;&nbsp;
                                        <!--<input type="radio" name="payment_mode" class="cheque_mode" value="Cheque" id="Cheque">  <label for="Cheque">Cheque</label> &nbsp;&nbsp;&nbsp;-->
                                        
                                    </div>
                                </div>
                                <?php //echo "<pre>";print_r($referral);?>
                                <div class="form-group row payment_mode_upi">
                                    <label class="col-lg-2 col-md-2 control-label">Payment Type</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control online_payment_type_id" id="online_payment_type_id" name="upi_online_payment_type_id"  readonly>
                                            <option value="">~~ Select Type ~~</option>
                                            <?php 
                                                $payment_types = DB::table('payment_types')->where(['status'=>1,'mode_type'=>'upi'])->get();
                                                foreach($payment_types as $payment_type){
                                            ?>
                                            <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">UPI Number</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control upi_number" name="upi_number" id="upi_number">
                                    </div>
                                </div>
                                <div class="form-group row payment_mode_cheque">
                                    <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control bank_id" id="bank_id" name="bank_id">
                                            <option value="">~~ Select Bank ~~</option>
                                            <?php 
                                                $banks = DB::table('bank_masters')->where('status',1)->get();
                                                foreach($banks as $bank){
                                            ?>
                                            <option value="{{$bank->id}}" <?php if(@$row->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Cheque Date </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text"  class="form-control mdl-textfield__input cheque_date" id="date" name="cheque_date" value="{{date('d-m-Y',time())}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Check Number  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control check_number" name="check_number" id="check_number">
                                    </div>
                                </div>
                                <div class="form-group row payment_mode_online">
                                    <label class="col-lg-2 col-md-2 control-label">Payment Type</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control online_payment_type_id" id="online_payment_type_id" name="online_payment_type_id"  readonly>
                                            <option value="">~~ Select Type ~~</option>
                                            <?php 
                                                $payment_types = DB::table('payment_types')->where(['status'=>1,'mode_type'=>'online'])->get();
                                                foreach($payment_types as $payment_type){
                                            ?>
                                            <option value="{{$payment_type->id}}" <?php if(@$row->online_payment_type_id==$payment_type->name){echo 'selected';}?> >{{$payment_type->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Card Number </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control online_card_number" name="online_card_number" id="online_card_number">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Bank Name</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control online_bank_id online_bank_id" id="online_bank_id" name="online_bank_id"  readonly>
                                            <option value="">~~ Select Bank ~~</option>
                                            <?php 
                                                $banks = DB::table('bank_masters')->where('status',1)->get();
                                                foreach($banks as $bank){
                                            ?>
                                            <option value="{{$bank->id}}" <?php if(@$referral->bank_id==$bank->id){echo 'selected';}?> >{{$bank->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Reference No  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control online_reference_no" name="online_reference_no" id="online_reference_no">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">IFSC Code  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control ifsc_code" name="ifsc_code" id="ifsc_code" value="{{$referral->ifsc_code}}" readonly>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <?php }?>
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                        </from>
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
