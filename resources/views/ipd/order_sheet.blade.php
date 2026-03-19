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
                    <div class="card-body">
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Type  </label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control link_module_id" id="link_module_id" name="link_module_id" required>
                                <option value="">~~ Select Ward ~~</option>
                                <?php 
                                    $modules = DB::table('link_modules')->select('id','name')->where('status',1)->get();
                                    foreach($modules as $module){
                                ?>
                                <option value="{{$module->id}}">{{$module->name}}</option>
                                <?php }?>
                            </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipid" name="ipid" id="ipid" placeholder="IPID"  value="">
                                <div class="ipd_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control uhid" name="uhid"  id="uhid" readonly required="required" value="">
                            </div>
                            
                            
                        </div>
                        <div class="form-group row">
                            
                            <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control ipd_patient_name" name="ipd_patient_name"  id="ipd_patient_name" placeholder="Patient Name " readonly>
                            </div>
                            
                            <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Admission Date  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control admission_date" name="admission_date"  id="admission_date" readonly required="required" value="">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-10 col-md-10 control-label"> </label>
                            <div class="col-lg-2 col-md-2">
                                <button type="button" href="javascript:void(0)" class="btn btn-info m-r-20">print</button>
                                <button type="reset" href="javascript:void(0)" class="btn btn-info m-r-20">Reset</button>
                            </div>
                        </div>
                    </div>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Request No		</th>
                                        <th nowrap>Date & Time	 </th>
                                        <th nowrap> Billing Head	 </th>
                                        <th nowrap> Service Name	 </th>
                                        <th nowrap> Department	 </th>
                                        <th nowrap> Qty </th>
                                        <th nowrap> Ward Name	 </th>
                                        <th nowrap> User	</th>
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
