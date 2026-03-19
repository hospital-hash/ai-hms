@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <div class="row">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">D.O.A.  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control date_of_admission" name="date_of_admission" readonly="readonly" id="date_of_admission"  readonly value="">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">D.O.D.  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control current_date" name="current_date"  id="current_date" readonly required="required" value="<?php echo date('d-M-Y h:i:s A');?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bill No.  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control bill_no" name="bill_no"  id="bill_no" readonly required="required" value="<?php echo "IPD/DIS/".time();?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control uhid search_member_code" name="member_code"  id="search_member_code" readonly required="required" value="">
                                    <input type="hidden" value="ipd" class="service_type">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">IPID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipid service_id" name="ipid" readonly="readonly" id="ipid" readonly value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_patient_name" name="patient_name"  id="patient_name" readonly>
                                </div>
                                
                                <label class="col-lg-2 col-md-2 control-label">Gender & Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control gender_age" name="gender_age"  id="gender_age" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ward </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pid_patient_ward" id="pid_patient_ward" name="pid_patient_ward" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_depratment" id="ipd_depratment" name="ipd_depratment" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doctor_name" id="doctor_name" name="doctor_name" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_company_name" name="ipd_company_name" id="ipd_company_name" readonly>
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Bed Number </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control ipd_bed_no" id="ipd_bed_no" name="ipd_bed_no" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <a href="#" class="btn btn-info m-r-20 bill_details">Bill Details</a>
                                    <a href="#" class="btn btn-info m-r-20 discharge_bill">Discharge Bill</a>
                                    <a href="#" class="btn btn-info m-r-20 pharmacy_bill">Pharmacy</a>
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20 ipd_patient">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- close patient information -->
        <div class="row btn_list patient_list">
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
        <!-- open patient Service details -->
        <div class="row service_charge btn_form btn_form_ipd_service_details">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable ipd_service_details">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close petient Service details -->
        <!-- open patient transaction details -->
        <div class="row service_charge btn_form btn_form_ipd_transaction_details">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable ipd_transaction_details">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close petient transaction details -->
        <!-- open pharmacy intra store issue to patient details -->
        <div class="row service_charge btn_form_ipd_pharamcy_details">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable ipd_pharamcy_details">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close pharmacy intra store issue to patient details -->
        <!-- open ipd bill details form -->
        <div class="form-group row bill_details_form">
            <div class="col-md-4 col-sm-4"></div>
            <div class="col-md-4 col-sm-4"></div>
            <div class="col-md-4 col-sm-4">
                <div class="">
                    <div class="card-body" id="bar-parent1">
                        <form class="">
                            @csrf
                            <input type="hidden" class="form-control uhid" name="uhid">
                            <input type="hidden" class="form-control ipid" name="ipid">
                            <input type="hidden" class="form-control" name="payment_type" value="payment">
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Approved Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control approve_amt" id="approve_amt" name="approve_amt" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Hospital Charge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control hospital_charge" id="hospital_charge" name="hospital_charge" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Hospital Discount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control hospital_discount" id="hospital_discount" name="hospital_discount"  readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Pharmacy Charge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control pharmacy_charge" id="pharmacy_charge" name="pharmacy_charge"  readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Pharmacy Discount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control pharmacy_discount" id="pharmacy_discount" name="pharmacy_discount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Package Inclusions</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control package_inclusions" id="package_inclusions" name="package_inclusions" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Package Discount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control package_discount" id="package_discount" name="package_discount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Net Package</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control net_package_amount" id="net_package_amount" name="net_package_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">NetCharge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control service_netcharge" id="service_netcharge" name="service_netcharge" readonly required>
                                </div>
                            </div>
                            <div class="form-group row tpa_approve_amount">
                                <label for="pay amount" class="col-sm-6 control-label"> Approve Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control tpa_approve_amount" id="tpa_approve_amount" name="tpa_approve_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Paid Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control ipd_paid_amount" id="ipd_paid_amount" name="ipd_paid_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Refund</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control total_ipd_refund_amt" id="total_ipd_refund_amt" name="total_ipd_refund_amt" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Due Amount</label>
                                <div class="col-sm-6">
                                    <input type="number" class="form-control ipd_due_amount" id="ipd_due_amount" name="ipd_due_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group">
                                <div>
                                    <a href="javascript:void(0)" style="float:right;" class="btn btn-info m-r-20 print_ipd_discharge_bill">Print</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- close ipd bill details form -->
        <!-- open ipd discharge bill form -->
        <div class="form-group row btn_form discharge_bill_form">
            <div class="col-md-4 col-sm-4"></div>
            <div class="col-md-4 col-sm-4"></div>
            <div class="col-md-4 col-sm-4">
                <div class="">
                    <div class="card-body" id="bar-parent1">
                        <form action="{{url('ipd/transaction/discharge-ipd-patient')}}" method="post">
                            @csrf
                            <input type="hidden" class="form-control uhid" name="uhid">
                            <input type="hidden" class="form-control ipid" name="ipid">
                            <input type="hidden" class="form-control" name="payment_type" value="payment">
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Discharge Type <span class="required_asterisk">*</span></label>
                                <div class="col-sm-6">
                                <select class="select_class" required="required">
                                        <option value="">~~ Select One ~~</option>
                                    <?php 
                                        $discharge_types = DB::table('mrd_discharge_types')->where('status',1)->get();
                                        foreach($discharge_types as $discharge_type)
                                        {
                                            echo '<option value="'.$discharge_type->code.'">'.$discharge_type->name.'</option>';
                                        }
                                    ?> 
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Discharge Without Summary</label>
                                <div class="col-sm-6">
                                    <input type="checkbox" class="discharge_without_summary" id="discharge_without_summary" name="discharge_without_summary">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Type</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control admission_type" id="admission_type" name="admission_type" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Total Charge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control hospital_charge" id="hospital_charge" name="hospital_charge" readonly required>
                                </div>
                            </div>
                            <div class="form-group row ipd_discharge_row">
                                <label for="horizontalFormPassword" class="col-sm-6 control-label">
                                    <a href="javascript:void(0)" class="ipd_discount" data-bs-toggle="modal" data-bs-target="#largeModel_ipd">Discount</a>
                                    <small style="color:red" class="discount_msg"></small>
                                    <!-- <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#largeModel">Large</a> -->
                                </label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control hospital_discount" id="hospital_discount" name="hospital_discount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Pharmacy Charge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control pharmacy_charge" id="pharmacy_charge" name="pharmacy_charge"  readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Pharmacy Discount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control pharmacy_discount" id="pharmacy_discount" name="pharmacy_discount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Package Inclusions</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control package_inclusions" id="package_inclusions" name="package_inclusions" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Package Discount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control package_discount" id="package_discount" name="package_discount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Net Package</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control net_package_amount" id="net_package_amount" name="net_package_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">NetCharge</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control service_netcharge" id="service_netcharge" name="service_netcharge" readonly required>
                                </div>
                            </div>
                            <div class="form-group row tpa_approve_amount">
                                <label for="pay amount" class="col-sm-6 control-label"> Approve Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control tpa_approve_amount" id="tpa_approve_amount" name="tpa_approve_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Paid Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control ipd_paid_amount" id="ipd_paid_amount" name="ipd_paid_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Refund</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control total_ipd_refund_amt" id="total_ipd_refund_amt" name="total_ipd_refund_amt"  readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Due Amount</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control ipd_due_amount" id="ipd_due_amount" name="ipd_due_amount" readonly required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label">Remarks</label>
                                <div class="col-sm-6">
                                    <textarea class="form-control remarks" id="remarks" name="remarks" required></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="pay amount" class="col-sm-6 control-label"></label>
                                <div class="col-sm-6">
                                    <input type="submit" class="btn btn-info m-r-20" value="Discharge Now">
                                    <a href="{{$page_data['page_url']}}"  class="btn btn-info m-r-20">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>        
        <!-- close ipd discharge bill form -->
         <!-- Discount Model -->
         <div class="modal fade" id="largeModel_ipd" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content" style="width: 1200px;    margin-left: -180px;">
                    <div class="modal-header" style="background-color:#007d9e;height: 30px;">
                        <h4 class="modal-title opd_discount_btn" id="exampleModalLabel" style="color:white;">IPD Discount</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close" style="color:white;"></button>
                    </div>
                    <div class="modal-body">
                    <div class="card-body ">
                        <div class="table-scrollable ipd_service_list">
                            
                        </div>
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>
        </div>
		<!-- Discount Model -->
    </div>
</div>
@endsection()