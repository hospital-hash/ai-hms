@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <!-- <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Search Patient <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div> -->
                        </div>
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Appt. no </th>
                                        <th>  OPID </th>
                                        <th> UHID </th>
                                        <th> Patient Name </th>
                                        <th> Company </th>
                                        <th>Department</th>
                                        <th> Doctor Name </th>
                                        <th>Consultation type & fee</th>
                                        <th>Payable Amt</th>
                                        <th>Paid Amt</th>
                                        <th>Pending Amt</th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <!-- <th> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $patient = DB::table('patients')->select('patient_code','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                        $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                        $consult = DB::table('consultation_types')->select('id','name')->where('id',$result->consultation_id)->first();
                                        $doc_charge = DB::table('doctor_charge_masters')->where(['company_id'=>$result->company_id,'member_code'=>$result->doctor_id,'doc_consultations_id'=>$result->consultation_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->appointment_number}}</td>
                                        <td><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="{{@$result->op_id}}">{{@$result->op_id}}</a></td>
                                        <td>{{@$result->member_code}}</td>
                                        <td>{{@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                        <td>{{@$company->credit_compay}}</td>
                                        <td>{{@$dept->name}}</td>
                                        <td>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                        <td>{{@$consult->name.' & '.@$doc_charge->consultation_fee}}</td>
                                        <td>{{@$result->payable_amt}}</td>
                                        <td>{{@$result->paid_amount}}</td>
                                        <td>{{@$result->pending_amount}}</td>
                                        <td>{{@$result->created_at}}</td>
                                       
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
       <!-- open charge here -->
        <div class="row service_charge">
            <div class="col-md-12">
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable opd_cart_list">
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th>Receipt No.</th>
                                            <th> Company </th>
                                            <th> Billing Head </th>
                                            <th> Service Head </th>
                                            <th> Service </th>
                                            <th> Doctor </th>
                                            <th> Quantity</th>
                                            <th> Charge </th>
                                            
                                            <!-- <th>Net Charge</th> --> 
                                            <th> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        <?php 
                                            $total_amt = 0;
                                            $opd_carts = DB::table('opd_service_carts')->where('opid',$opid)->get();
                                            $i=1; if(count($opd_carts)>0){foreach($opd_carts as $opd_cart){
                                            $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$opd_cart->company_id)->first();
                                            $billing = DB::table('billing_head_masters')->select('id','name')->where('id',$opd_cart->billing_head_id)->first();
                                            $service_head = DB::table('service_heads')->select('id','name')->where('id',$opd_cart->service_head_id)->first();
                                            $service_master = DB::table('service_masters')->select('id','service_name')->where('id',$opd_cart->service_master_id)->first();
                                            $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$opd_cart->doctor_code)->first();
                                            
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{$i++}}</td>
                                            <td>{{$opd_cart->receipt_no}}</td>
                                            <td>{{$company->credit_compay}}</td>
                                            <td>{{$billing->name}}</td>
                                            <td>{{$service_head->name}}</td>
                                            <td>{{$service_master->service_name}}</td>
                                            <td>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td>
                                            <td>{{$opd_cart->qunatity}}</td>
                                            <td>{{$opd_cart->opd_service_charge}}</td>
                                            <input type="hidden" class="sum_total_amt" value="<?php $total_amt += $opd_cart->opd_service_charge;?>" >
                                            
                                            
                                            <td>
                                                <a href="javascript:void(0)"   class="btn btn-danger btn-xs remove_opd_cart" id="remove_opd_cart" data-cart_id="{{$opd_cart->id}}">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Total Amount</td>
                                            <td><input type="text" class="form-control"  value="{{$total_amt}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Paid Amount</td>
                                            <td><input type="text" class="form-control"  value="{{$opd_services->paid_amt}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Balance Amount</td>
                                            <td><input type="text" class="form-control"  value="{{$opd_services->balance_amt}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="8"></td>
                                            <td>Payment Mode</td>
                                            <td><input type="text" class="form-control"  value="{{$opd_services->payment_mode}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td>Remarks</td>
                                            <td colspan="5"><input type="text" class="form-control"  value="{{$opd_services->remarks}}"  readonly></td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="9"></td>
                                            <td colspan="2">
                                                <button type="button" class="btn btn-info m-r-20">Print</button>
                                                <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <!-- close charge here -->
    </div>
</div>
@endsection()