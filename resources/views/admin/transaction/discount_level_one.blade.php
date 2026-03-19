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
                <form method="post" action="" enctype='multipart/form-data'>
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
                                        <option value="{{url('admin/transaction/approval/'.$result->id.'/discount-detail-for-approval/'.$result->timestamp)}}" <?php if(@$id==$result->id){echo 'selected';}?> >{{$result->opid_ipid}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="request_by" readonly="readonly" value="{{ucfirst(@$result_row->created_by_name)}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="remarks"  id="remarks" placeholder="remarks" readonly value="{{@$page_data['opdService']->remarks}}{{@$result_row->remark}}">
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
                                        get_patient_by_patient_code(@$result_row->uhid)->age.'/ '.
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
                                    <input type="text" class="form-control" placeholder="Department"readonly value="{{@get_hospital_sub_department_by_id($consultation->department_id)->name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Doctor" readonly value="Dr. {{get_member_by_code($consultation->doctor_id)->first_name.' '.get_member_by_code($consultation->doctor_id)->middle_name.' '.get_member_by_code($consultation->doctor_id)->last_name}}">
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
                            <?php 
                                if($result_row->service_type=='OPD'){
                                    $total_scheme_discount = $page_data['opdService']->scheme_discount_amt;
                            ?>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No	 </th>
                                        <th> Bill No </th>
                                        <th> UHID</th>
                                        <th> OPID </th>
                                        <th> Total Charge </th>
                                        <th> Paid Amt</th>
                                        <th> Discount % </th>
                                        <th> Discount ₹</th>
                                        <th> Balance Amt</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                    <tr>
                                        <td>1</td>
                                        <td>{{$page_data['opdService']->timestamp.$page_data['opdService']->id}}{{$page_data['opdPackage']->bill_no}}</td>
                                        <td>{{$page_data['opdService']->uhid}}{{$page_data['opdPackage']->uhid}}</td>
                                        <td>{{$page_data['opdService']->opid}}{{$page_data['opdPackage']->opid}}</td>
                                        <td>
                                            <?php 
                                                $total_amount = ($page_data['opdService']->total_amt) ? $page_data['opdService']->total_amt : $page_data['opdPackage']->total_amt;
                                                echo number_format($total_amount).'.00';
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $total_paid_amount = ($page_data['opdService']->paid_amt) ? $page_data['opdService']->paid_amt : $page_data['opdPackage']->paid_amount;
                                                echo number_format($total_paid_amount).'.00';
                                            ?>
                                        </td>
                                        <td>
                                            {{number_format($result_row->discount_percent)}}%
                                        </td>
                                        <td>
                                            {{number_format($result_row->total_discount_amt,2)}}
                                        </td>
                                        <td>
                                            <?php 
                                                $balance_amount = ($page_data['opdService']->balance_amt) ? $page_data['opdService']->balance_amt : ($page_data['opdPackage']->total_amt - $result_row->total_discount_amt);
                                                echo number_format($balance_amount).'.00';
                                            ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <?php }?>
                            <?php if($result_row->service_type=='IPD'){?>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Bill No	 </th>
                                        <th> UHID </th>
                                        <th> IPID</th>
                                        <th> Paid Amt </th>
                                        <th> Total Charge </th>
                                        <th> Discount %</th>
                                        <th> Discount Amt </th>
                                        <th> Balance Amt </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $cart_service_codes = (explode(", ",$result_row->cart_service_order_id));
                                        $total_discount_amt = 0; $i=1;
                                        $total_scheme_discount = 0;
                                        $total_service_charge = 0;
                                        $ipd_transaction_credit = DB::table('ipd_transactions')->where(['uhid'=>$consultation->member_code,'ipid'=>$consultation->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance'])->sum('credit_amount');
                                        foreach($cart_service_codes as $cart_service_code){
                                        if($result_row->service_type=='OPD')
                                        {
                                            $service_cart = DB::table('opd_service_carts')->where('order_id',$cart_service_code)->first();
                                            $service_charge = $service_cart->opd_service_charge;
                                            $discount_amt = round($service_cart->net_discount_amount,2);
                                            $scheme_discount = $service_cart->scheme_discount;
                                        }
                                        if($result_row->service_type=='IPD')
                                        {
                                            if($result_row->service_name=='package')
                                            {
                                                $package_cart = DB::table('ipd_tpa_pacakage_carts')->where('order_id',$cart_service_code)->first();
                                                $total_service_charge += $package_cart->package_price;
                                                $service_charge = $package_cart->package_price;
                                                $discount_amt = round($package_cart->discount_amount,2);
                                                $scheme_discount = 0;
                                            }
                                            else
                                            {
                                                $service_cart = DB::table('ipd_service_carts')->select('ipd_service_charge','discount_amount','service_charge','service_master_id')->where('order_id',$cart_service_code)->first();
                                                $total_service_charge += $service_cart->service_charge;
                                                $service_charge = $service_cart->service_charge;
                                                $discount_amt = round($service_cart->discount_amount,2);
                                                $scheme_discount = $service_cart->service_charge- $service_cart->ipd_service_charge;
                                            }
                                            
                                        }
                                        
                                        $total_discount_amt += $discount_amt;
                                        $total_scheme_discount += $scheme_discount;
                                    
                                        }
                                        if($result_row->service_name=='package' && $result_row->service_type=='IPD')
                                        {
                                            $totalOtCharge = 0;
                                        }
                                        else
                                        {
                                            ##########  ipd ot booking details & charges 
                                            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount')->where(['uhid'=>$consultation->member_code,'ipid_opid'=>$consultation->ip_id,'status'=>1])->get();
                                            foreach($otChargeCarts as $otChargeCart)
                                            {
                                                $totalOtCharge += $otChargeCart->ot_service_charge_amount;
                                            }
                                        }
                                        
                                     ?>
                                    <tr>
                                        <td>{{$consultation->appointment_number}} {{$result_row->service_name}}</td>
                                        <td>{{$consultation->member_code}}</td>
                                        <td>{{$consultation->ip_id}}</td>
                                        <td>{{round($ipd_transaction_credit)}}.00</td>
                                        <td>{{round($total_service_charge + $totalOtCharge)}}.00</td>
                                        <td>{{$result_row->discount_percent}}%</td>
                                        <td>{{round($result_row->total_discount_amt)}}.00</td>
                                        <td>{{round(($total_service_charge + $totalOtCharge) - $result_row->total_discount_amt)}}.00</td>
                                    </tr>
                                   
                                </tbody>
                            </table>
                            <?php }?>
                        </div>
                    </div>
                    <form method="post" action="{{url($page_data['store_url'])}}" enctype='multipart/form-data'> 
                        @csrf
                        <input type="hidden" name="id" value="{{$id}}">
                        <input type="hidden" name="timestamp" value="{{$timestamp}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4">
                                    <span style="color:red;"></span>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Scheme Discount(Rs) </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="scheme_discount" value="{{@$total_scheme_discount}}" name="scheme_discount" required class="form-control" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Manual Discount(Rs) </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="manual_discount" value="{{round($result_row->total_discount_amt)}}.00" name="manual_discount" required class="form-control" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8">
                                    <span style="color:red;"></span>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Manual Discount(%) </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" id="manual_discount_percent" value="{{$result_row->discount_percent}}%" name="manual_discount_percent" required class="form-control" readonly>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-5 col-md-5">
                                    <span style="color:red;">Discount still not approved.</span>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">Remarks </label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" id="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-lg-1 col-md-1">
                                    Level 1 Status
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <span style="color:red;">Pending</span>
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    Remarks
                                </div>
                                <div class="col-lg-3 col-md-3">
                                    @if($result_row->service_type=='IPD')
                                    <span style="color:red;">{{ $result_row->remark }}</span>
                                    @else
                                    <span style="color:red;">{{@$page_data['opdService']->remarks}}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3 col-md-3"></div>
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
                                        $link_url = '';
                                        if($result_row->service_type=='OPD')
                                        {
                                            $opid = $result->opid_ipid; 
                                            $opd_where['op_id'] = $result->opid_ipid;
                                            $opd_column = array('op_id','id','timestamp');
                                            
                                            $id = get_row_with_where_condition_with_selected_column('opd_consultations',$opd_where,$opd_column)->id;
                                            $timestamp =  get_row_with_where_condition_with_selected_column('opd_consultations',$opd_where,$opd_column)->timestamp;
                                            // $link_url = url("opd/receipt/$id/discharge-bill-receipt/$timestamp");
                                            $serviceId = $page_data['opdService']->id;
                                            $link_url = url("/opd/opd_service_print/".$serviceId);
                                        }
                                        if($result_row->service_type=='IPD')
                                        {
                                            $ipd_where['ip_id'] = $result_row->opid_ipid;
                                            $ipd_column = array('ip_id','id','timestamp');
                                            
                                            $id = get_row_with_where_condition_with_selected_column('ipd_consultations',$ipd_where,$ipd_column)->id;
                                            $timestamp =  get_row_with_where_condition_with_selected_column('ipd_consultations',$ipd_where,$ipd_column)->timestamp;
                                            $new_uhid = str_replace('/','_',$result_row->uhid);
                                            $new_ipid = str_replace('/','_',$result_row->opid_ipid);
                                            $link_url = url("ipd/ipd-discharge-bill-print/$new_uhid/$new_ipid");
                                        }
                                            
                                    ?>
                                    
                                    <button type="submit" class="btn btn-info m-r-20"> Submit</button>&nbsp;&nbsp;
                                    <a onclick="window.open('<?php echo $link_url; ?>', 'mywindow', 'location=0,status=0,scrollbars=0,width=1000,height=600');" class="btn btn-info m-r-20">View Bill </a>&nbsp;&nbsp;
                                    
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