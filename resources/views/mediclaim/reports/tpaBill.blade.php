@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <!-- open patient information  -->
        <?php //print_r($page_data);?>
        <div class="row">    
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <!-- cancelled tpa trakcer reports -->
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('mediclaim/reports/tpa-bill-report')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.ipd.ipdPatient')
                                    </div>
                                    <div class="form-group row">
                                        <!-- @include('search_filters.payment_mode') -->
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="source" value="transaction">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <small style="color:red">Data Come From Discharge Date</small>
                        </div>
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> IPID</th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> Patient Name </th>
                                        <th nowrap> Company </th>
                                        <th nowrap> Hospi Net Charge (Hospi+Phar) </th>
                                        <th nowrap> TPA Bill Net Charge </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                                // get tpa hoposital bill
                                                $tpaHospital = DB::table('mediclaim_tpa_tracker_service_carts')->where(['ipid'=>$result->ip_id])->sum('ipd_service_charge');
                                                // get tpa pharmacy bill
                                                $tpaPharmacy = DB::table('mediclaim_tpa_tracker_phamacy_carts')->where(['ipid'=>$result->ip_id])->sum('sale_item_amount');
                                                // get hospital bill details
                                                $ipdBillDetails = get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id,$result->member_code);

                                                $totalHospitalCharge += ($ipdBillDetails['totalHospitalChargeAfterDiscount'] + $ipdBillDetails['totalPharmacyChargeAfterDiscount']);
                                                $totalTpaCharge += $tpaHospital + $tpaPharmacy;
                                                if($tpaHospital || $tpaPharmacy){
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->ip_id}}</td>
                                        <td nowrap>{{$result->member_code}}</td>
                                        <td nowrap>{{$result->first_name}} {{$result->middle_name}} {{$result->last_name}} </td>
                                        <td nowrap>{{$result->company_name}}</td>
                                        <td nowrap align="right">
                                            <strong>
                                            {{number_format($ipdBillDetails['totalHospitalChargeAfterDiscount'] + $ipdBillDetails['totalPharmacyChargeAfterDiscount'],2)}}
                                            </strong>
                                        </td>
                                        <td nowrap align="right">
                                            <strong>
                                            {{number_format($tpaHospital + $tpaPharmacy,2)}}
                                            </strong>
                                        </td>
                                    </tr>
                                    <?php } } ?>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap colspan="4"> 	 </th>
                                        <th nowrap>Total </th>
                                        <td nowrap align="right"> </strong>{{number_format($totalHospitalCharge,2)}}</strong> </td>
                                        <td nowrap align="right"> </strong>{{number_format($totalTpaCharge,2)}}</strong> </td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="12" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- close ipd bill details form -->
    </div>
</div>
@endsection()   