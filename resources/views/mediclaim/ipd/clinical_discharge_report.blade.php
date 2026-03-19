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
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] as $department)
                                            <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	User
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="payment_mode">
                                                <option value="">All</option>
                                                <option value="cash" <?php if(@$post_data['payment_mode']=='cash'){echo 'selected';}?> >Cash</option>
                                                <option value="cheque" <?php if(@$post_data['payment_mode']=='cheque'){echo 'selected';}?> >Cheque</option>
                                                <option value="online" <?php if(@$post_data['payment_mode']=='online'){echo 'selected';}?> >Online</option>
                                                <option value="transfer" <?php if(@$post_data['payment_mode']=='transfer'){echo 'selected';}?> >Transfer</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="module_type">
                                                <option value="">All</option>
                                                <option value="UHID" <?php if(@$post_data['module_type']=='UHID'){echo 'selected';}?> >UHID</option>
                                                <option value="OPD" <?php if(@$post_data['module_type']=='OPD'){echo 'selected';}?> >OPD</option>
                                                <option value="IPD" <?php if(@$post_data['module_type']=='IPD'){echo 'selected';}?> >IPD</option>
                                            </select>
                                        </div>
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
                                        <th nowrap>ID No </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> Received </th>
                                        <th nowrap> Refund </th>
                                        <th nowrap> Rcpt No	</th>
                                        <th nowrap> Rcpt Date </th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Mode </th>
                                        <!-- <th nowrap> Online Mode </th> -->
                                        <th nowrap> User</th>
                                        <th nowrap> Remarks	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_cash = 0; $total_cash_refund = 0; $total_check = 0; $total_check_refund = 0; $total_online = 0; $total_online_refund = 0; $total_card=0; $total_card_refund = 0; $total_received = 0;
                                            $total_refund = 0;
                                            foreach($results as $result)
                                            {
                                                $total_received += $result->credit;
                                                @$total_refund += ($result->debit=='') ? 0 : $result->debit;

                                                if($result->order_mode=='IPD')
                                                {
                                                    $ipd_qry = DB::table('ipd_consultations')->select('ip_id','doctor_id')->where(['ip_id'=>$result->ipid_opid])->first();
                                                    $doctor_code = $ipd_qry->doctor_id;
                                                }
                                                if($result->order_mode=='OPD')
                                                {
                                                    $opd_qry = DB::table('opd_consultations')->select('op_id','doctor_id')->where(['op_id'=>$result->ipid_opid])->first();
                                                    $doctor_code = $opd_qry->doctor_id;
                                                }
                                                if($result->payment_mode=='Cash')
                                                {
                                                    $total_cash += ($result->credit=='') ? 0 : $result->credit;
                                                    $total_cash_refund += ($result->debit=='') ? 0 : $result->debit;
                                                }
                                                if($result->payment_mode=='Cheque')
                                                {
                                                    $total_check += ($result->credit=='') ? 0 : $result->credit;
                                                    $total_check_refund += ($result->debit=='') ? 0 : $result->debit;
                                                }
                                                if($result->payment_mode=='Online')
                                                {
                                                    $total_online += ($result->credit=='') ? 0 : $result->credit;
                                                    $total_online_refund += ($result->debit=='') ? 0 : $result->debit;
                                                }
                                                if($result->payment_mode=='Transfer')
                                                {
                                                    $total_card += ($result->credit=='') ? 0 : $result->credit;
                                                    $total_card_refund += ($result->debit=='') ? 0 : $result->debit;
                                                }
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{get_patient_by_patient_code($result->uhid)->first_name.' '.get_patient_by_patient_code($result->uhid)->middle_name.' '.get_patient_by_patient_code($result->uhid)->last_name}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($doctor_code)->first_name.' '.get_member_by_code($doctor_code)->middle_name.' '.get_member_by_code($doctor_code)->last_name}}</td> 
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{$result->credit}}</td>
                                        <td nowrap>{{$result->debit}}</td>
                                        <td nowrap>{{$result->order_receipt_no}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->order_id}}</td>
                                        <td nowrap>{{$result->payment_mode}}</td>
                                        <!-- <td nowrap>{{$result->payment_mode}}</td> -->
                                        <td nowrap>{{$result->user_name}}</td>
                                        <td nowrap>{{$result->remarks}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="6"></td>
                                        <td>{{$total_received}}</td>
                                        <td>{{$total_refund}}</td>
                                        <td></td>
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        
                        <table class="" id="example4" style="width:40%; float:right;">
                            <tbody>
                                <tr>
                                    <td>Total Cash</td>
                                    <td>{{$total_cash}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cash Refund</td>
                                    <td>{{$total_cash_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cheque</td>
                                    <td>{{$total_check}}</td>
                                </tr>
                                <tr>
                                    <td>Total Cheque Refund</td>
                                    <td>{{$total_check_refund}}</td>
                                </tr>
                                <tr>
                                    <td>other online transfer</td>
                                    <td>{{$total_online}}</td>
                                </tr>
                                <tr>
                                    <td>other online transfer Refund</td>
                                    <td>{{$total_online_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Card</td>
                                    <td>{{$total_card}}</td>
                                </tr>
                                <tr>
                                    <td>Total Card Refund</td>
                                    <td>{{$total_card_refund}}</td>
                                </tr>
                                <tr>
                                    <td>Total Received</td>
                                    <td>{{$total_received}}</td>
                                </tr>
                                <tr>
                                    <td>Total Refund</td>
                                    <td>{{$total_refund}}</td>
                                </tr>
                                <!-- <tr>
                                    <td>Net Collection</td>
                                    <td>{{round(@$net_amt - @$return_net_amt,2)}}</td>
                                </tr> -->
                                
                            </tbody>
                        <table>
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
@endsection()
