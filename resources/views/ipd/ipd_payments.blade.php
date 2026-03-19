@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" class="submit_form" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_date" name="current_date"  id="current_date" readonly required="required" value="<?php echo date('d-M-Y h:i:s A');?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">DOA  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission"  readonly value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid" name="member_code"  id="search_member_code" readonly required="required" value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid" name="ipid" readonly="readonly" id="ipid"  readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control receipt_no"  id="receipt_no"  readonly value="<?php echo 'CACIES/NO/'.time();?>">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Relative's Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control relative_name" name="relative_name"  id="relative_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Credit Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_company" name="ipd_company" id="ipd_company"  readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_code" id="doctor_code" name="doctor_code" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">ward </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pid_patient_ward" id="pid_patient_ward" name="pid_patient_ward" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed Number </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <a href="#" type="submit" class="btn btn-info m-r-20 ipd_payment ipd_payment">Payment</a>
                                    <a href="#" type="submit" class="btn btn-info m-r-20 ipd_refund">Refund</a>
                                    <a href="{{url('ipd/ipd-paymets')}}" type="submit" class="btn btn-info m-r-20">Patient</a>
                                    <a href="#" type="submit" class="btn btn-info m-r-20">Pharmacy</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- close patient information -->
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <!-- <th> Appt. no </th> -->
                                        <th> <input type="text" class="form-control search_ipd_uhid" name="search_ipd_uhid" placeholder="UHID"> </th>
                                        <th>   <input type="text" class="form-control search_ipd_ipid" name="search_ipd_ipid" placeholder="IPID"> </th>
                                        <th> <input type="text" class="form-control search_ipd_patient" name="search_ipd_patient" placeholder="Patient"> </th>
                                        <th> <input type="text" class="form-control search_ipd_company" name="search_ipd_company" placeholder="Company"> </th>
                                        <th><input type="text" class="form-control search_ipd_department" name="search_ipd_department" placeholder="Department"></th>
                                        <!-- <th> Doctor Name </th> -->
                                        <th><input type="text" class="form-control search_ipd_ward_name" name="search_ipd_bedno" placeholder="Ward"></th>
                                        <th><input type="text" class="form-control search_ipd_bedno" name="search_ipd_bedno" placeholder="Bed Number"></th>
                                        <th><input type="text" class="form-control search_ipd_created_at" name="search_ipd_created_at" placeholder="Date"></th>
                                    </tr>
                                </thead>
                                <tbody class="ipd_table_response_data">
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $sub_ward = DB::table('sub_wards')->where('id',$result->sub_ward_id)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap"><a href="javascript:void(0)" class="get_ipd_patient_data add_btn" data-uhid="{{@$result->member_code}}" data-ipid="{{$result->ip_id}}">{{@$result->member_code}}</a></td>
                                        <td nowrap="nowrap">{{@$result->ip_id}}</td>
                                        <td nowrap="nowrap">{{ucwords(get_patient_by_patient_code($result->member_code)->first_name.' '.get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code($result->member_code)->last_name)}}</td>
                                        <!--<td nowrap="nowrap">{{@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>-->
                                        <td nowrap="nowrap">{{@$result->company_name}}</td>
                                        <td nowrap="nowrap">{{@$result->department_name}}</td>
                                        <td nowrap="nowrap">{{@$sub_ward->name}}</td>
                                        <td nowrap="nowrap">{{@$result->bed_name}}</td>
                                        <td nowrap="nowrap">{{@substr($result->created_at,0,10)}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open ipd payment -->
        <div class="col-md-6 col-sm-6 btn_form ipd_payment_form">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="store_balane_in_ipd_payment submit_form">
                        @csrf
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control ipid" name="ipid">
                        <input type="hidden" class="form-control" name="payment_type" value="payment">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-3 control-label">Payment Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number" id="pay_amt" name="pay_amt" required>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Total Charge<br><small>(Hospital + Intrastore Pharmacy)</small></label>
                            <div class="col-sm-6">
                                <span class="total_ipd_charge">0.00</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Discount Amount</label>
                            <div class="col-sm-6">
                                <span class="discount_amount">0.00</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Package Inclusions</label>
                            <div class="col-sm-6">
                                <span class="package_inclusions">0.00</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Received Amount</label>
                            <div class="col-sm-6">
                                <span class="credit_amount">0.00</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword " class="col-sm-6 control-label">Refund Amount</label>
                            <div class="col-sm-6">
                                <span class="debit_amount">0.00</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="horizontalFormPassword" class="col-sm-6 control-label">Remaining Amount</label>
                            <div class="col-sm-6">
                                <span class="remaining_amount">0.00</span>
                            </div>
                        </div> -->
                        @include('modules.paymentMode')
                        <div class="form-group">
                            <div>
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close ipd payment -->
        <!-- open ipd refund -->
        <div class="col-md-6 col-sm-6 ipd_refund_form">
            <div class="card card-box">
                <div class="card-body " id="bar-parent1">
                    <form class="store_balane_in_ipd_payment" class="submit_form">
                        @csrf
                        <input type="hidden" class="form-control uhid" name="uhid">
                        <input type="hidden" class="form-control ipid" name="ipid">
                        <input type="hidden" class="form-control" name="payment_type" value="refund">
                        <div class="form-group row">
                            <label for="pay amount" class="col-sm-3 control-label">Refund Amount</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control allow_only_mobile_number" id="pay_amt" name="pay_amt" required>
                            </div>
                        </div>
                        @include('modules.paymentMode')
                        <div class="form-group">
                            <div>
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                <button type="reset" class="btn btn-default">reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close ipd refund -->
        <div class="row service_charge btn_form">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable ipd_transaction_details">
                            
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
    </div>
</div>
@endsection()