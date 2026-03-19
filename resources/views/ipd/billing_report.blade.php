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
                            <form method="post" action="" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">UHID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control search_member_code" name="search_member_code"  id="search_member_code" value="{{@$post_data['search_member_code']}}">
                                            <!-- <span class="patient_list"></span> -->
                                        </div>
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control register_date" name="register_date" id="register_date" readonly value="{{@$post_data['register_date']}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">DOB 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control dob" name="dob" id="dob" readonly value="{{@$post_data['dob']}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Patient Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control patient_name" name="patient_name" id="patient_name" readonly value="{{@$post_data['patient_name']}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Age
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control age" name="age" id="age" readonly value="{{@$post_data['age']}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Gender
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control gender" name="gender" id="gender" readonly value="{{@$post_data['gender']}}">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" name="action" value="patient_visit" class="btn btn-info m-r-20">Patient Visit</button>
                                            <button type="submit" name="action" value="bill_details" class="btn btn-info m-r-20">Bill Details</button>
                                            <button type="submit" name="action" value="mrd" class="btn btn-info m-r-20">MRD</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                       
                        <div class="table-scrollable" id="sale_print_receipt" 
                        style="width: 100%; height: 500px;  overflow: scroll;"
                        >
                        <?php if(@$post_data['action']=='patient_visit'){?>
                            OPD Details
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>OPID	</th>
                                        <th nowrap>Date</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Company	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['opd'])>0)
                                        {
                                            foreach(@$results['opd'] as $opd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$opd->op_id}}</td>
                                        <td nowrap>{{$opd->created_at}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($opd->department_id)->name}}</td>
                                        <td nowrap>
                                        Dr. {{get_member_by_code($opd->doctor_id)->first_name.' '.get_member_by_code($opd->doctor_id)->middle_name.' '.get_member_by_code($opd->doctor_id)->last_name}}
                                        </td>
                                        <td nowrap>{{get_company_by_id($opd->company_id)->credit_compay}}</td>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            IPD Details
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>IPID	</th>
                                        <th nowrap>DOA</th>
                                        <th nowrap>DOD</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Stay Days </th>
                                        <th nowrap> Company	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['ipd'])>0)
                                        {
                                            foreach(@$results['ipd'] as $ipd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$ipd->ip_id}}</td>
                                        <td nowrap>{{$ipd->created_at}}</td>
                                        <td nowrap>{{$ipd->update_timestamp}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($ipd->department_id)->name}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($ipd->doctor_id)->first_name.' '.get_member_by_code($ipd->doctor_id)->middle_name.' '.get_member_by_code($ipd->doctor_id)->last_name}}</td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>{{get_company_by_id($ipd->company_id)->credit_compay}}</td>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        <?php }?>
                        <?php if(@$post_data['action']=='bill_details'){?>
                            OP Detail
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Bill No	</th>
                                        <th nowrap>Bill Date</th>
                                        <th nowrap>OPID	</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Company	 </th>
                                        <th nowrap> Action	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['opd_service'])>0)
                                        {
                                            foreach(@$results['opd_service'] as $opd_service)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$opd_service->receipt_no}}</td>
                                        <td nowrap>{{$opd_service->created_at}}</td>
                                        <td nowrap>{{$opd_service->opid}}</td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>N/A </td>
                                        <td nowrap>{{get_company_by_id($opd_service->company_id)->credit_compay}}</td>
                                        <td nowrap><a target="blank" class="btn btn-info m-r-20" href="{{url('opd/opd_service_print/'.$opd_service->id)}}">Print</a>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="8" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            Payment Detail
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Receipt No	</th>
                                        <th nowrap>Receipt Date</th>
                                        <th nowrap>OPID	</th>
                                        <th nowrap>Paid Amount	</th>
                                        <th nowrap>Refund Amount	</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Company	 </th>
                                        <th nowrap> Action	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                     $i=1; 
                                        foreach(@$results['opd_service'] as $opd_service)
                                        {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$opd_service->receipt_no}}</td>
                                        <td nowrap>{{$opd_service->created_at}}</td>
                                        <td nowrap>{{$opd_service->opid}}</td>
                                        <td nowrap>{{$opd_service->paid_amt}}</td>
                                        <td nowrap>0.00 </td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>N/A </td>
                                        <td nowrap>{{get_company_by_id($opd_service->company_id)->credit_compay}}</td>
                                        <td nowrap><a target="blank" class="btn btn-info m-r-20" href="{{url('opd/opd_service_print/'.$opd_service->id)}}">Print</a></td>
                                    <?php }?>
                                    <?php 
                                        if(count(@$results['opd'])>0)
                                        {
                                            foreach(@$results['opd'] as $opd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$opd->receipt_no}}</td>
                                        <td nowrap>{{$opd->created_at}}</td>
                                        <td nowrap>{{$opd->op_id}}</td>
                                        <td nowrap>{{$opd->paid_amount}}</td>
                                        <td nowrap>0.00</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($opd->department_id)->name}}</td>
                                        <td nowrap>
                                        Dr. {{get_member_by_code($opd->doctor_id)->first_name.' '.get_member_by_code($opd->doctor_id)->middle_name.' '.get_member_by_code($opd->doctor_id)->last_name}}
                                        </td>
                                        <td nowrap>{{get_company_by_id($opd->company_id)->credit_compay}}</td>
                                        <td nowrap><a target="blank" class="btn btn-info m-r-20" href="{{url('opd/opd_consultation_print/'.$opd->id)}}">Print</a>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            IPD Details
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Bill No		</th>
                                        <th nowrap>DOA</th>
                                        <th nowrap>DOD</th>
                                        <th nowrap>IPID	</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Stay Days </th>
                                        <th nowrap> Company	 </th>
                                        <th nowrap>	 </th>
                                        <th nowrap>	 </th>
                                        <th nowrap>	 </th>
                                        <th nowrap>	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['ipd'])>0)
                                        {
                                            foreach(@$results['ipd'] as $ipd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$ipd->discharge_bill_no}}</td>
                                        <td nowrap>{{$ipd->created_at}}</td>
                                        <td nowrap>{{$ipd->update_timestamp}}</td>
                                        <td nowrap>{{$ipd->ip_id}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($ipd->department_id)->name}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($ipd->doctor_id)->first_name.' '.get_member_by_code($ipd->doctor_id)->middle_name.' '.get_member_by_code($ipd->doctor_id)->last_name}}</td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>{{get_company_by_id($ipd->company_id)->credit_compay}}</td>
                                        <td>
                                            <a target="blank" class="btn btn-info m-r-20" href="javascript:void(0)">Discharge Bill</a>
                                        </td>
                                        <td>
                                            <a target="blank" class="btn btn-info m-r-20" href="javascript:void(0)">Details Bill</a>
                                        </td>
                                        <td>
                                            <a target="blank" class="btn btn-info m-r-20" href="javascript:void(0)">Interim Bill</a>
                                        </td>
                                        <td>
                                            <a target="blank" class="btn btn-info m-r-20" href="javascript:void(0)">Pharmacy Bill</a>
                                        </td>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            IPD Payment
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Receipt No</th>
                                        <th nowrap>Discount</th>
                                        <th nowrap>Received Amt	</th>
                                        <th nowrap>Refund Amt	</th>
                                        <th nowrap>Transaction Date	 </th>
                                        <th>Print</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['ipd_transaction'])>0)
                                        {
                                            foreach(@$results['ipd_transaction'] as $ipd_transaction)
                                            {
                                                if($ipd_transaction->reason=='Add Balance' || $ipd_transaction->reason=='Refund Balance'){
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$ipd_transaction->receipt_no}}</td>
                                        <td nowrap>{{$ipd_transaction->discount_amt}}</td>
                                        <td nowrap>{{$ipd_transaction->credit_amount}}</td>
                                        <td nowrap>{{$ipd_transaction->debit_amount}}</td>
                                        <td nowrap>{{$ipd_transaction->created_at}}</td>
                                        <td>
                                            <a target="blank" class="btn btn-info m-r-20" href="{{url('ipd/transaction/ipd-payment-receipt/'.$ipd_transaction->receipt_no)}}">Print</a>
                                        </td>
                                    <?php } } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        <?php }?>
                        <?php if(@$post_data['action']=='mrd'){?>
                            OPD Details
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>OPID	</th>
                                        <th nowrap>Date</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Company	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['opd'])>0)
                                        {
                                            foreach(@$results['opd'] as $opd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap><a href="javascript:void(0)">{{$opd->op_id}}</a></td>
                                        <td nowrap>{{$opd->created_at}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($opd->department_id)->name}}</td>
                                        <td nowrap>
                                        Dr. {{get_member_by_code($opd->doctor_id)->first_name.' '.get_member_by_code($opd->doctor_id)->middle_name.' '.get_member_by_code($opd->doctor_id)->last_name}}
                                        </td>
                                        <td nowrap>{{get_company_by_id($opd->company_id)->credit_compay}}</td>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            IPD Details
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>IPID	</th>
                                        <th nowrap>DOA</th>
                                        <th nowrap>DOD</th>
                                        <th nowrap>Department </th>
                                        <th nowrap> Doctor </th>
                                        <th nowrap> Stay Days </th>
                                        <th nowrap> Company	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results['ipd'])>0)
                                        {
                                            foreach(@$results['ipd'] as $ipd)
                                            {
                                    ?>
                                    <tr>
                                       
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap><a href="javascript:void(0)">{{$ipd->ip_id}}</a></td>
                                        <td nowrap>{{$ipd->created_at}}</td>
                                        <td nowrap>{{$ipd->update_timestamp}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($ipd->department_id)->name}}</td>
                                        <td nowrap>Dr. {{get_member_by_code($ipd->doctor_id)->first_name.' '.get_member_by_code($ipd->doctor_id)->middle_name.' '.get_member_by_code($ipd->doctor_id)->last_name}}</td>
                                        <td nowrap>N/A</td>
                                        <td nowrap>{{get_company_by_id($ipd->company_id)->credit_compay}}</td>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="6" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        <?php }?>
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
