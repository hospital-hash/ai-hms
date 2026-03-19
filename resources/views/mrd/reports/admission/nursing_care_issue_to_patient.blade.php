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
                            <form method="post" action="{{url($page_data['search_url'].'/'.$type)}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.ipd.ipdPatient')
                                    </div>
                                    <div class="form-group row">
                                        @if($type=='rejected')
                                            <label class="col-lg-4 col-md-4"> 
                                                <input type="hidden" class="select_class" name="post_status">
                                            </label>
                                         @else
                                            <label class="col-lg-2 col-md-2"> Status</label>
                                            <div class="col-lg-2 col-md-2">
                                                <select class="select_class" name="post_status">
                                                    <option value="">All</option>
                                                    <option value="pending" @if($post_data['post_status'] == 'pending') selected @endif>Pending</option>
                                                    <option value="accept" @if($post_data['post_status'] == 'accept') selected @endif>Accept</option>
                                                    <option value="reject" @if($post_data['post_status'] == 'reject') selected @endif>Reject</option>
                                                </select>
                                            </div>
                                         @endif
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                            @if($type=='rejected')
                                            
                                            <a href="{{url('mrd/reports/admission/nursing-care-issue-to-patient')}}" class="btn btn-info m-r-20">Back</a>
                                            @else
                                            <a href="{{url('mrd/reports/admission/nursing-care-issue-to-patient/rejected')}}" class="btn btn-info m-r-20">Rejected Report</a>
                                            @endif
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
                                        <th nowrap> Requisition No </th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> IPID</th>
                                        <th nowrap> Patient Name</th>
                                        <th nowrap> Doctor Name</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Ward/ Bed</th>
                                        <th nowrap> Medicine Name</th>
                                        <th nowrap> Batch No. </th>
                                        <th nowrap> Unit </th>
                                        <th nowrap> Dosage </th>
                                        <th nowrap> Days</th>
                                        <th nowrap> Req Qty. </th>
                                        <th nowrap> Issue Qty. </th>
                                        <th nowrap> Pack PTR </th>
                                        <th nowrap> Loose PTR </th>
                                        <th nowrap> Pack Mrp </th>
                                        <th nowrap> Loose Mrp </th>
                                        <th nowrap> Remarks </th>
                                        <th nowrap> Status</th>
                                        <th nowrap> User</th>
                                        <th nowrap> Created At </th>
                                        @if($type=='rejected')
                                        <th nowrap> Ph Receive</th>
                                        <th nowrap> Return By</th>
                                        <th nowrap> Return Date</th>
                                        @endif
                                        <!-- <th nowrap> Action </th> -->
                                    </tr>
                                </thead>
                                <tbody id="cart_tbody">
                                    <?php 
                                        $i = 1;$loose_ptr_amount = $total_pack_ptr = $total_loose_ptr = $total_pack_mrp = $total_loose_mrp = 0;
                                        if(count($results)>0){
                                        foreach(@$results as $result){
                                            $batchMrp = is_numeric($result->phGrnBatch->mrp ?? null) ? $result->phGrnBatch->mrp : 0;
                                            $loose_ptr_amount = (@$result->phGrnBatch->ptr/$result->phGrnBatch->unit) * $result->issue_quantity;
                                            $loose_mrp_amount = ($batchMrp / $result->phGrnBatch->unit) * $result->issue_quantity;
                                            
                                            $total_pack_ptr += $result->phGrnBatch->ptr;
                                            $total_loose_ptr += $loose_ptr_amount;
                                            $total_pack_mrp += $batchMrp;
                                            $total_loose_mrp += $loose_mrp_amount;

                                    ?>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->NursingCareIpdPharmacy->order_no}}</td>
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
                                        <td nowrap>{{$result->phGrnBatch->unit}}</td>
                                        <td nowrap>{{$result->dosage}}</td>
                                        <td nowrap align="right">{{number_format($result->days,2)}}</td>
                                        <td nowrap align="right">{{number_format($result->quantity,2)}}</td>
                                        <td nowrap align="right">{{number_format($result->issue_quantity,2)}}</td>
                                        <td nowrap align="right">{{number_format($result->phGrnBatch->ptr,2)}}</td>
                                        <td nowrap align="right">{{($result->issue_quantity>0) ? number_format($loose_ptr_amount,2) : 0}}</td>
                                        <td nowrap align="right">{{ $batchMrp  }}  </td>

                                        <td nowrap align="right">{{number_format($loose_mrp_amount,2)}}</td>
                                        <td nowrap>{{$result->remarks}}</td>
                                        <td nowrap>{{($result->status==1) ? 'Pending' : $result->post_status}}</td>
                                        <td nowrap>{{$result->posted_by_name}}</td>
                                        <td nowrap>{{$result->posted_at}}</td>
                                        @if($type=='rejected')
                                        <td nowrap>{{($result->return_status==0) ? 'Not Receive' : 'Received'}}</td>
                                        <td nowrap>{{$result->return_receive_by_name}}</td>
                                        <td nowrap>{{$result->return_receive_date}}</td>
                                        @endif
                                        <!-- <td nowrap>
                                            <a href="{{url('mrd/transaction/admission/'.$result->uid.'/nursing-care-invoice')}}" class="btn btn-info m-r-20">Print</a>
                                        </td>  -->
                                    </tr>
                                    
                                    <?php  } ?>
                                    <tr>
                                        <td colspan="14"><strong></strong></td>
                                        <td><strong>Total</strong></td>
                                        <td align="right"><strong>{{ number_format($total_pack_ptr) }}</strong></td>
                                        <td align="right"><strong>{{ number_format($total_loose_ptr) }}</strong></td>
                                        <td align="right"><strong>{{ number_format($total_pack_mrp) }}</strong></td>
                                        <td align="right"><strong>{{ number_format($total_loose_mrp) }}</strong></td>
                                    </tr>
                                    <?php } else{?>
                                    <tr>
                                        <td colspan="18" align="center">No Data Found </td>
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
