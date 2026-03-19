@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"></div>
                </div>
                
            </div>
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-8 col-sm-8">
                <div class="card card-box">
                    <div class="card-head">
                        <header><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Detail';}?></header>
                        <div class="pull-right" style="margin: 10px 10px -10px -0px;">
                            <form method="post" action="{{url('opd/opd-service-receipt')}}" class="pull-right"">
                                @csrf
                                <a href="{{url('opd/opd_service_print/'.$opd_services->id)}}" target="blank" class="btn btn-xs btn-circle btn-primary pull-right" transliterator_list_ids="Print"><i class="fa fa-print" aria-hidden="true"></i></a>
                                <input type="hidden" name="opid" value="{{$opd_services->opid}}">
                                <input type="hidden" name="id" value="{{$result->id}}">
                                <button type="submit" class="btn btn-xs btn-circle btn-success pull-right">
                                    <i class="fa fa-download" aria-hidden="true"></i>
                                </button>
                                <!-- <a href="" class="btn btn-xs btn-circle btn-success pull-right" title="download"><i class="fa fa-download" aria-hidden="true"></i></a> -->
                                <a href="{{url('opd/opd-services')}}" class="btn btn-xs btn-circle btn-info pull-right" title="Back"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>&nbsp;
                            </form>
                            
                        </div>
                        
                        
                    </div>
                    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; " >
                        <tbody>
                            <tr>
                                <td >
                                    <div class="logo-sec">
                                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png"  style="height: 70px; width: auto; margin-top: 5px;">
                                    </div>
                                </td>
                                <td>
                                    <div class="logo-sec">
                                        <img src="{{ url(website_setting()->assets.'/qr_code/opd_services/'.$opd_services->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
                                    </div>
                                </td>
                                
                            </tr>
                        
                            <tr>
                                <td width="80%">{{@get_consultation_type($result->consultation_id)->name}} CHARGE</td>
                                <td  width="20%"><td>
                            </tr>
                        </tbody>
                    </table>
                    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
                        <tbody>        
                            <tr>
                                <td width="20%" >Bill No<td>
                                <td width="30%" >: {{$result->appointment_number}}<td>
                                <td width="20%" >Date<td>
                                <td width="30%" >: {{$opd_services->created_at}}<td>
                            </tr>
                            <tr>
                                <td width="20%">UHID<td>
                                <td width="30%">: {{$result->member_code}}<td>
                                <td width="20%">Receipt No.<td>
                                <td width="30%">:{{$opd_services->receipt_no}}<td>
                            </tr>
                            <tr>
                                <td width="25%">OPID<td>
                                <td width="25%">: {{$result->op_id}}<td>
                                <td width="25%">Department/ Unit<td>
                                <td width="25%">: 
                                {{ucfirst(get_hospital_sub_department_by_id($result->department_id)->name)}}/
                                {{get_doctor_unit_by_id($result->doctor_unit_id)->unit_name}}    
                                <td>
                            </tr>
                            <tr>
                                <td width="25%">Patient <td>
                                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->title.' '.ucwords(get_patient_by_patient_code($result->member_code)->first_name.' '.get_patient_by_patient_code($result->member_code)->middle_name.' '.get_patient_by_patient_code($result->member_code)->last_name)}}<td>
                                <td width="25%">Doctor<td>
                                <td width="25%">: Dr. {{ucwords(get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name)}}<td>
                            </tr>
                            <tr>
                                <td width="25%">Age/Gender<td>
                                <td width="25%">: {{get_patient_by_patient_code($result->member_code)->no_of_month_or_year.' '.get_patient_by_patient_code($result->member_code)->month_year}}/ {{get_gender_by_id($result->gender)->name}}<td>
                                <td width="25%">License Number<td>
                                <td width="25%">: N/A<td>
                            </tr>
                            <tr>
                                <td width="25%">Mobile<td>
                                <td width="25%">: {{$result->mobile}}<td>
                                <td width="25%">Qualification<td>
                                <td width="25%">: N/A<td>
                            </tr>
                            <tr>
                                <td width="25%">Company<td>
                                <td width="25%">: {{get_company_by_id($result->company_id)->credit_compay}}<td>
                                <td width="25%"><td>
                                <td width="25%"><td>
                            </tr>
                            <tr>
                                <td width="25%">Referred Type<td>
                                <td width="25%">: {{get_referral_types($result->referred_type_id)->name}}<td>
                                <td width="25%">Referred By<td>
                                <td width="25%">: {{get_referral_by_masters($result->referred_by_id)->name}}<td>
                            </tr>
                            <tr>
                                <td width="25%">Address<td>
                                <td width="25%">: {{$result->local_address}}<td>
                                <td width="25%">Chief Complain<td>
                                <td width="25%">:{{get_chief_complain_by_id($result->chief_complain_id)->name}} <td>
                            </tr>
                        </tbody>
                    </table>
                    <table style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
                        <!-- <tr>
                            <td colspan="2" style="border-right: 1px solid; border-bottom: 2px solid;">SERVICE DETAILS</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid; width:20%">Advance</td>
                        </tr> -->
                        <tr>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Billing Head</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Service Head</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Services</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Quantity</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Discount</td>
                            <td style="border-right: 1px solid; border-bottom: 2px solid;">Charge</td>
                        </tr>
                        <?php foreach($opd_service_carts as $opd_service_cart){?>
                        <tr>
                            <td style="border-right: 1px solid;">{{get_billing_head($opd_service_cart->billing_head_id)->name}}</td>
                            <td style="border-right: 1px solid;">{{get_service_head($opd_service_cart->service_head_id)->name}}</td>
                            <td style="border-right: 1px solid;">{{get_service_master($opd_service_cart->service_master_id)->service_name}}</td>
                            <td style="border-right: 1px solid;">{{ $opd_service_cart->qunatity }}</td>
                            <td style="border-right: 1px solid;">00</td>
                            <td style="border-right: 1px solid;">{{ $opd_service_cart->opd_service_charge }}</td>
                        </tr>
                        <?php }?>
                        <tr>
                            <td colspan="4" style="border-right: 1px solid; border-top: 1px solid;"></td>
                            <td style="border-right: 1px solid; border-top: 1px solid;">Total Amount</td>
                            <td style="border-right: 1px solid; border-top: 1px solid;">{{$opd_services->total_amt}}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="border-right: 1px solid;"></td>
                            <td style="border-right: 1px solid;">Discount Amount</td>
                            <td style="border-right: 1px solid;">{{$opd_services->discount_amt}}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="border-right: 1px solid;"></td>
                            <td style="border-right: 1px solid;">Total Charge</td>
                            <td style="border-right: 1px solid;">{{$opd_services->total_charge}}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="border-right: 1px solid;"></td>
                            <td style="border-right: 1px solid;">Paid Amount</td>
                            <td style="border-right: 1px solid;">{{$opd_services->paid_amt}}</td>
                        </tr>
                        <tr>
                            <td style="border-bottom: 1px solid;">Remarks</td>
                            <td style="border-bottom: 1px solid;">{{$opd_services->remarks}}</td>
                            <td colspan="2" style="border-right: 1px solid; border-bottom: 1px solid;"></td>
                            <td style="border-right: 1px solid; border-bottom: 1px solid;">Balance Amount</td>
                            <td style="border-right: 1px solid; border-bottom: 1px solid;">{{$opd_services->balance_amt}}</td>
                        </tr>
                       
                        <tr>
                            <td colspan="3" style="border-right: 1px solid; border-bottom: 2px solid;">
                                
                            </td>
                            <td colspan="2" style=" border-bottom: 2px solid; "> In Words(Rs) : 
                            {{convertnumberTowords($opd_services->paid_amt)}}
                            </td>
                            <td  style=" border-bottom: 2px solid;"></td>
                        </tr>
                        <tr>
                            <td colspan="4">Note: Please Bring this out patient card on next visit.</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()