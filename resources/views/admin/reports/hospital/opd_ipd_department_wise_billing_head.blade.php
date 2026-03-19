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
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                @include('search_filters.hospital_sub_departments')
                                
                            </div>
                            <div class="form-group row">
                                <!-- <label for="module" class="col-lg-2 col-md-2 control-label">Moduel  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="module"  id="module">
                                        <option value="">~~ All ~~</option>
                                        <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                        <option value="ipd" <?php if($postData['receipt_type']=='ipd'){ echo 'selected';}?> >IPD</option>
                                    </select>
                                </div> -->
                                <div class="col-lg-10 col-md-10"></div>
                                <div class="col-lg-2 col-md-2">
                                    @include('modules.buttons.submit')
                                    @include('modules.buttons.print')
                                    @include('modules.buttons.excel')
                                 
                                </div>
                            </div>
                           
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <h4>Opd Patient Bill Details</h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Department	 </th>
                                        <th> Patient	 </th>
                                        <?php
                                            $billing_heads = DB::table('billing_head_masters')->where(['status'=>1])->get();
                                            foreach($billing_heads as $billing_head){
                                        ?>
                                        <th>{{$billing_head->name}}</th>
                                        <?php }?>
                                        <th> Total Billing Head	 </th>
                                        <th> Pharmacy</th>
                                        <th> Implant </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($opd_results)
                                    @foreach($opd_results as $opd_result)
                                    <tr>
                                        <td>{{$opd_result['department_name']}}</td>
                                        <td>{{$opd_result['total_patient_count']}}</td>
                                        @php $total_opd_billing_head_amount = 0; @endphp
                                        @foreach($opd_result['service_cart_details'] as $opd_cart)
                                        @php 
                                            $total_opd_billing_head_amount += $opd_cart['total_service_amount'];
                                        @endphp
                                        <td align="right"><strong>{{number_format($opd_cart['total_service_amount'])}}.00</storng></td>
                                        @endforeach
                                        <td align="right"><strong>{{number_format($total_opd_billing_head_amount)}}.00</storng></td>
                                        <td align="right"><strong>0.00</storng></td>
                                        <td align="right"><strong>0.00</storng></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="12" align="center"> No Data Found </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                            <br><br>
                            <h4>Ipd Patient Bill Details</h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Department	 </th>
                                        <th> Patient	 </th>
                                        <?php
                                            $billing_heads = DB::table('billing_head_masters')->where(['status'=>1])->get();
                                            foreach($billing_heads as $billing_head){
                                        ?>
                                        <th>{{$billing_head->name}}</th>
                                        <?php }?>
                                        <th> Total Billing Head	 </th>
                                        <th> Pharmacy</th>
                                        <th> Implant </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($ipd_results)
                                    @foreach($ipd_results as $ipd_result)
                                    <tr>
                                        <td>{{$ipd_result['department_name']}}</td>
                                        <td>{{$ipd_result['total_patient_count']}}</td>
                                        @php $total_ipd_billing_head_amount = 0; @endphp
                                        @foreach($ipd_result['service_cart_details'] as $ipd_cart)
                                        @php 
                                            $total_ipd_billing_head_amount += $ipd_cart['total_service_amount'];
                                        @endphp
                                        <td align="right"><strong>{{number_format($ipd_cart['total_service_amount'])}}.00</storng></td>
                                        @endforeach
                                        <td align="right"><strong>{{number_format($total_ipd_billing_head_amount)}}.00</storng></td>
                                        <td align="right"><strong>{{number_format($ipd_result['total_pharmacy_amount'])}}.00</storng></td>
                                        <td align="right"><strong>{{number_format($ipd_result['total_pharmacy_implant_amount'])}}.00</storng></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="12" align="center"> No Data Found </td>
                                    </tr>
                                    @endif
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
<br><br>
<br><br>
<br><br>
@endsection()