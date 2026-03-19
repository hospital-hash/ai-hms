@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">ID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                        <option value="">~~ Select One ~~</option>
                                        <?php foreach($results as $result){?>
                                        <option value="{{url('admin/transaction/approval/'.$result->id.'/refund-approval-detail/'.$result->timestamp)}}" <?php if(@$id==$result->id){echo 'selected';}?> >{{$result->opid_ipid}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$result_row->created_by_name)}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">UHID  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="uhid"  id="uhid" placeholder="UHID" readonly value="{{@$result_row->uhid}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">D.O.A </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="doa"  id="doa" placeholder="D.O.A " value="{{@$result_row->created_at}}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="Guardian Name" value="{{get_patient_by_patient_code(@$result_row->uhid)->guardian_name}}" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="patient_name" readonly placeholder="Patient Name" value="{{
                                        get_patient_by_patient_code(@$result_row->uhid)->title.' '.
                                        get_patient_by_patient_code(@$result_row->uhid)->first_name.' '.
                                        get_patient_by_patient_code(@$result_row->uhid)->middle_name.' '.
                                        get_patient_by_patient_code(@$result_row->uhid)->last_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Age/Sex </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Age/Sex" value="{{
                                        get_patient_by_patient_code(@$result_row->uhid)->days.' '.
                                        get_patient_by_patient_code(@$result_row->uhid)->no_of_month_or_year.' '.
                                        get_patient_by_patient_code(@$result_row->uhid)->month_year.' / '.
                                        get_gender_by_id(get_patient_by_patient_code(@$result_row->uhid)->gender_id)->name
                                    }}" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">	Ward/Bed </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Ward/Bed" readonly value="">
                                </div>
                                
                            </div>         
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Department"readonly value="{{get_hospital_sub_department_by_id(get_patient_by_patient_code(@$result_row->uhid)->department_id)->name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Doctor" readonly value="Self">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Company </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" value="{{get_company_by_id(get_patient_by_patient_code(@$result_row->uhid)->scheme_id)->credit_compay}}">
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <?php if($id){?>
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No	 </th>
                                        <th> Refund Amount ₹ </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{$result_row->total_refund_amt}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><br>
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No	 </th>
                                        <th> Service Name </th>
                                        <th> Net Charge	 </th>
                                        <th> Quantity </th>
                                        <th> Remarks </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if($result_row->service_mode=='service')
                                    {
                                        $cart_service_codes = (explode(", ",$result_row->cart_service_order_id));
                                        $total_refund_amt = 0;
                                    ?>
                                    @forelse($cart_service_codes as $cart_service_code)
                                    <?php
                                        $service_cart = DB::table('opd_service_carts')->where('cancellation_order_id',$cart_service_code)->first();
                                        $total_refund_amt += $service_cart->opd_service_charge;
                                    ?>
                                    <tr>
                                        <td>1</td>
                                        <td>{{get_service_master_code($service_cart->service_master_id)->service_name}}</td>
                                        <td>{{$service_cart->opd_service_charge}}</td>
                                        <td>{{$service_cart->qunatity}}</td>
                                        <td>{{$service_cart->cancellation_remarks}}</td>
                                    </tr>
                                    @empty

                                    @endforelse
                                    <?php }if($result_row->service_mode=='package'){
                                         $package = DB::table('opd_packages')->where(['receipt_no'=>$result_row->service_receipt_no])->first();
                                    ?>
                                        <tr>
                                        <td>1</td>
                                        <td>{{get_mediclaim_define_packages_row_by_id($package->define_package_id)->package_name}}</td>
                                        <td>{{$package->paid_amount}}</td>
                                        <td>1</td>
                                        <td>{{$result_row->remark}}</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'> 
                        @csrf
                        <input type="hidden" name="id" value="{{$id}}">
                        <input type="hidden" name="timestamp" value="{{$timestamp}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label"> </label>
                                <label class="col-lg-1 col-md-1 control-label">Status: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">Pending</span>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="refund_amt" value="{{$result_row->total_refund_amt}}" name="refund_amt" required class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label"> </label>
                                <label class="col-lg-1 col-md-1 control-label">Request By: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:red;">{{$result_row->created_by_name}}</span>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" id="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-9 col-md-9">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Status </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="radio" name="approve_status" checked value="approved" > Approved &nbsp;&nbsp;
                                    <input type="radio" name="approve_status" required value="reject" > Reject &nbsp;&nbsp;
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8">
                                    

                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <?php 
                                        $opid = $result->opid_ipid; 
                                        $opd_where['op_id'] = $result->opid_ipid;
                                        $opd_column = array('op_id','id','timestamp');
                                        
                                        $id = get_row_with_where_condition_with_selected_column('opd_consultations',$opd_where,$opd_column)->id;
                                        $timestamp =  get_row_with_where_condition_with_selected_column('opd_consultations',$opd_where,$opd_column)->timestamp;
                                        $link_url = url("opd/receipt/$id/discharge-bill-receipt/$timestamp");
                                        $printUrl = '#';
                                        if($result_row->service_type=='OPD')
                                        {
                                            $opdService = DB::table('opd_services')->where(['receipt_no'=>$result_row->service_receipt_no,'opid'=>$result_row->opid_ipid])->first();
                                            $printUrl = url("opd/opd_service_print/$opdService->id");
                                        }
                                        if($result_row->service_type=='IPD')
                                        {
                                            
                                        }
                                    ?>
                                    <button type="submit" class="btn btn-info m-r-20"> Submit</button>&nbsp;&nbsp;
                                    <a onclick="window.open('<?php echo $printUrl; ?>', 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');" class="btn btn-info m-r-20">View Bill </a>&nbsp;&nbsp;
                                    <!-- <a href="#" class="btn btn-info m-r-20">View Bill </a> -->
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <?php }?>

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()