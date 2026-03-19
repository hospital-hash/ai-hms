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
                        <form method="post" action="{{url('mediclaim/reports/tpa-bill-amount/'.$type)}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <!-- @include('search_filters.payment_mode') -->
                                        @include('search_filters.company')
                                        <div class="col-lg-3 col-md-3">
                                            <input type="hidden" name="source" value="transaction">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                        </form>
                        <div class="card-body " id="bar-parent5">
                            <small style="color:red">Data Come From Discharge Date</small>
                        </div>
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <h4>{{ucfirst($type)}} Tpa Bill Report</h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> IPID</th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> Patient Name </th>
                                        <th nowrap> Mobile </th>
                                        <th nowrap> Company </th>
                                        <th nowrap> Created At </th>
                                        <th nowrap> Discharge Date </th>
                                        <th nowrap> Bill Amount </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                                $ipdTrxn = get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id,$result->member_code);
                                                $totalBillAmt =  $ipdTrxn['totalHospitalServiceCharge'] + $ipdTrxn['totalPharmacyCharge'];
                                                $netBillAmt += $totalBillAmt; 
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->ip_id}}</td>
                                        <td>{{$result->member_code}}</td>
                                        <td>{{$result->first_name}} {{$result->middle_name}} {{$result->last_name}} </td>
                                        <td>{{$result->mobile}}</td>
                                        <td>{{$result->company_name}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{date('Y-d-m h:i:s',$result->update_timestamp)}}</td>
                                        <td align="right">{{number_format($totalBillAmt)}}</td>
                                    </tr>
                                    
                                    <?php } ?>
                                    <tr>
                                        <td colspan="7"></td>
                                        <td align="right"><strong>Total</strong></td>
                                        <td align="right"><strong>{{number_format($netBillAmt)}}</strong></td>
                                    </tr>
                                    <?php }else{ ?>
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