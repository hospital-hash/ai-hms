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
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.ipd.ipdPatient')
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> IPID</th>
                                        <th nowrap> Patient Name</th>
                                        <th nowrap> Doctor Name</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Ward/ Bed</th>
                                        <th nowrap> Medicine Name</th>
                                        <th nowrap> Batch No. </th>
                                        <th nowrap> Dosage </th>
                                        <th nowrap> Days</th>
                                        <th nowrap> Req Qty. </th>
                                        <th nowrap> Issue Qty. </th>
                                        <th nowrap> special Instruction </th>
                                        <th nowrap> Remarks </th>
                                        <th nowrap> User</th>
                                        <th nowrap> Created At </th>
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody id="cart_tbody">
                                    <?php 
                                        $i = 1;
                                        if(count($results)>0){
                                        foreach(@$results as $result){
                                    ?>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->ipdConsultation->member_code}}</td>
                                        <td nowrap>{{$result->ipdConsultation->ip_id}}</td>
                                        <td nowrap>
                                            {{$result->ipdConsultation->patient->title}}
                                            {{$result->ipdConsultation->patient->first_name}}
                                            {{$result->ipdConsultation->patient->middle_name}}
                                            {{$result->ipdConsultation->patient->last_name}}
                                        </td>
                                        <td nowrap>
                                            {{$result->ipdConsultation->admittedDoctor->title}}
                                            {{$result->ipdConsultation->admittedDoctor->first_name}}
                                            {{$result->ipdConsultation->admittedDoctor->middle_name}}
                                            {{$result->ipdConsultation->admittedDoctor->last_name}}
                                        </td>
                                        <td nowrap>{{$result->ipdConsultation->department_name}}</td>
                                        <td nowrap>{{$result->ipdConsultation->subWard->name}}/{{$result->ipdConsultation->bed->bed_number}}</td>
                                        <td nowrap>{{$result->ph_item_name}}</td>
                                        <td nowrap>{{$result->batch_no}}</td>
                                        <td nowrap>{{$result->dosage}}</td>
                                        <td nowrap>{{$result->days}}</td>
                                        <td nowrap>{{$result->quantity}}</td>
                                        <td nowrap>{{$result->issue_quantity}}</td>
                                        <td nowrap>{{$result->special_instruction}}</td>
                                        <td nowrap>{{$result->remarks}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <!-- <td nowrap>
                                            <a href="{{url('mrd/transaction/admission/'.$result->uid.'/nursing-care-invoice')}}" class="btn btn-info m-r-20">Print</a>
                                        </td>  -->
                                    </tr>
                                    
                                    <?php  } } else{?>
                                    <tr>
                                        <td colspan="15" align="center">No Data Found </td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
