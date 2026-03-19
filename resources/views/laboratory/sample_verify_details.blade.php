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
                        
                        <form method="post" action="{{url($page_data['store_url'])}}" autocomplete="off">
                        @csrf
                        <input type="hidden" class="form-control" name="form_type"  id="form_type" value="done_service" readonly>
                        <input type="hidden" class="form-control" name="receipt_no"  id="receipt_no" value="{{$result_row->receipt_no}}" readonly>
                        <input type="hidden" name="collection_sample_id" value="{{$result_row->collection_sample_id}}">
                        <input type="hidden" name="request_id" value="{{$result_row->request_id}}">
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">UHID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="uhid"  id="uhid" value="{{$result_row->uhid}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">ID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="ipid_opid"  id="ipid_opid" value="{{$result_row->ipid_opid}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">DOA </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name=""  id="created_at" value="{{date('d-m-Y h:m:s')}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Patient </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="patient_name" value="{{get_patient_by_patient_code($result_row->uhid)->title.' '.$result_row->patient_name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="age_gender" value="{{get_patient_by_patient_code($result_row->uhid)->age.' / '.get_gender_by_id(get_patient_by_patient_code($result_row->uhid)->gender_id)->name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="doctor_name" value="Dr. {{get_member_by_code($page_data['consultation']->doctor_id)->first_name.' '.get_member_by_code($page_data['consultation']->doctor_id)->middle_name.' '.get_member_by_code($page_data['consultation']->doctor_id)->last_name}}" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Department </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="department_name" value="{{get_hospital_sub_department_by_id($page_data['consultation']->department_id)->name}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Applicable Tariff </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" id="company_name" value="{{get_company_by_id($page_data['consultation']->company_id)->credit_compay}}" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">TPA/Corporate </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="created_at" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Ward/Bed No </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  id="ward_bed_name" value="<?php if(get_sub_ward_by_id($page_data['consultation']->sub_ward_id)->name == ''){ echo "OPD Ward";}else{ echo get_sub_ward_by_id($page_data['consultation']->sub_ward_id)->name;}?>" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Request No </label>
                                        <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="age_gender"  id="age_gender" value="{{$result_row->request_id}}" readonly>
                                            <input type="hidden" class="form-control" name="age_gender"  id="age_gender" value="{{get_today_order_id('VERIFY', 'lab_sample_verifies')}}" readonly>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="table-scrollable" id="sale_print_receipt">
                                <table class="table table-striped table-hover full-width"  id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Procedure		</th>
                                            <th nowrap> Sample Type	 </th>
                                            <th nowrap> Type </th>
                                            <th nowrap> Collection Date & Time </th>
                                            <th nowrap> Laboratory	 </th>
                                            <th nowrap> Status	 </th>
                                            <th nowrap> Approve Status	</th>
                                            <th nowrap> Reject Remarks </th>
                                            <th nowrap> Modify Date </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if(count($results)>0)
                                            {
                                                foreach($results as $result)
                                                {
                                        ?>
                                        <tr>
                                            <td nowrap="nowrap">{{$i++}}</td>
                                            <td nowrap="nowrap">{{$result->service_name}}</td>
                                            <td nowrap="nowrap">
                                                <input type="hidden" name="cart_receipt_no[]" value="{{$result->receipt_no}}">
                                                <input type="hidden" name="service_order_id[]" value="{{$result->service_order_id}}">
                                                <input type="hidden" name="request_id" value="{{$result->request_id}}">
                                                <input type="hidden" name="collection_order_id[]" value="{{$result->collection_order_id}}">
                                                <input type="hidden" name="cart_collection_sample_id[]" value="{{$result->collection_sample_id}}">
                                                {{$result->sample_type_name}}
                                            </td>
                                            <td nowrap="nowrap">{{$result->sample_source}}</td>
                                            <td nowrap="nowrap">{{$result->created_at}}</td>
                                            <td nowrap="nowrap">{{$result->lab_laboratory_name}}</td>
                                            <td>
                                                <?php if($result->status==2){?>
                                                <select name="sample_status[]" readonly class="form-control sample_status" data-req_id="{{$result_row->request_id}}" data-order_id="{{$result->order_id}}" data-receipt_no="{{$result->receipt_no}}">
                                                    <option value="done" selected>Done</option>
                                                </select> 
                                                <?php }else{ ?>
                                                <select name="sample_status[]" class="form-control sample_status" data-req_id="{{$result_row->request_id}}" data-order_id="{{$result->order_id}}" data-receipt_no="{{$result->receipt_no}}">
                                                    <option value="done">Done</option>
                                                    <option value="pending" selected>Pending</option>
                                                    <option value="cancel">Cancel</option>
                                                </select>  
                                                <?php }?>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td nowrap="nowrap">{{$result->updated_at}}</td>
                                        </tr>
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="25" align-item="center">No Data Found!</td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td></td>
                                            <td>
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="{{url($page_data['back_url'])}}" class="btn btn-default">Back</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
  <!-- open model for add new category -->
<div class="modal fade" id="sample_collection_model" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLongTitle">Cancellation Reason</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="javascript:void(0)" method="post" id="form_sample_1" class="form-horizontal">
            @csrf
            <div class="modal-body">
                <div class="form-body">
                    <div class="form-group row">
                        <label class="control-label col-md-2"> Reason:<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <select name="cancellation_reson" class="form-control cancellation_reson" required>
                                <option value="">~~ Select One ~~</option>
                                <?php 
                                foreach($page_data['cancellation_reasons'] as $value1)
                                {?>
                                <option value="{{$value1->id}}">{{$value1->name}}</option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <input type="hidden" class="form-control" name="form_type"  id="form_type" value="cancel_service" readonly>
                        <input type="hidden" class="form-control" name="uhid"  id="uhid" value="{{$result_row->uhid}}" readonly>
                        <input type="hidden" class="form-control" name="ipid_opid"  id="ipid_opid" value="{{$result_row->ipid_opid}}" readonly>
                        <input type="hidden" name="service_type" value="{{$result_row->service_type}}">
                        <input type="hidden" name="request_id" id="sample_collecion_req_id">
                        <input type="hidden" name="order_id[]" id="sample_collecion_order_id">
                        <input type="hidden" name="service_receipt_no" value="{{$page_data['service']->receipt_no}}">
                        <input type="hidden" name="receipt_no[]" id="sample_collecion_receipt_no">
                        <label class="control-label col-md-2"> Remarks<span class="required"> * </span>
                        </label>
                        <div class="col-md-9">
                            <textarea class="form-control" id="remarks" name="remarks"  placeholder="Reson Remarks" value="" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- close model for add new item type -->
@endsection()
