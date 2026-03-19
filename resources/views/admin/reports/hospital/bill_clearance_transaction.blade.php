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
                                @include('search_filters.company')
                                
                            </div>
                            <div class="form-group row">
                                <label for="module" class="col-lg-2 col-md-2 control-label">Moduel  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="module"  id="module">
                                        <option value="">~~ All ~~</option>
                                        <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                        <option value="ipd" <?php if($postData['receipt_type']=='ipd'){ echo 'selected';}?> >IPD</option>
                                    </select>
                                </div>
                                <div class="col-lg-6 col-md-6"></div>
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Module	 </th>
                                        <th nowrap> ID	 </th>
                                        <th nowrap> UHID	 </th>
                                        <th nowrap> Patient Name </th>
                                        <th nowrap> Company	 </th>
                                        <th nowrap> Case Id	 </th>
                                        <th nowrap> Claim Id	 </th>
                                        <th nowrap> Write off 	 </th>
                                        <th nowrap> OutStanding Amt </th>
                                        <th nowrap> Receive Amt </th>
                                        <!-- <th> TDS % </th>
                                        <th> TDS Amt </th> -->
                                        <th nowrap>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($page_data['results'])
                                    @foreach($page_data['results'] as $result)
                                    <?php
                                        //$total_write_off += $result->write_off_amt;
                                        //$total_out_standing_amount += $result->out_standing_amount;
                                        //$total_payment_receive += $result->payment_receive;
                                        //$total_tds_percent += $result->tds_percent;
                                        //$total_tds_amount += $result->tds_amount;
                                        $total_write_off += floatval($result->write_off_amt);
                                        $total_out_standing_amount += floatval($result->out_standing_amount);
                                        $total_payment_receive += floatval($result->payment_receive);
                                        $total_tds_percent += floatval($result->tds_percent);
                                        $total_tds_amount += floatval($result->tds_amount);
                                    ?>
                                    <tr>
                                        <td nowrap>{{$result->module}}</td>
                                        <td nowrap>{{$result->opid_ipid}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{get_patient_selected_row_by_patient_code($result->uhid)->first_name.' '.get_patient_selected_row_by_patient_code($result->uhid)->middle_name.' '.get_patient_selected_row_by_patient_code($result->uhid)->last_name}}</td>
                                        <td nowrap>{{get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap>{{round($result->write_off_amt)}}</td>
                                        <td nowrap>{{$result->out_standing_amount}}</td>
                                        <td nowrap>{{$result->caseId}}</td>
                                        <td nowrap>{{$result->claimId}}</td>
                                        <td nowrap>{{$result->payment_receive}}</td>
                                        <!-- <td>{{$result->tds_percent}}</td>
                                        <td>{{$result->total_tds_amount}}</td> -->
                                        <td nowrap>{{$result->created_by_name}}</td>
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
