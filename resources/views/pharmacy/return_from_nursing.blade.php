@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); //echo $post_data['to_date'];  dd($post_data); ?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('pharmacy/report/intra-store/ph-return-from-nursing')}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">	Type</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="type">
                                                <option value="all">All</option>
                                                <option value="return_from_patient">Return From Patient</option>
                                                <option value="reject_from_patient">Reject From Patient</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-md-10">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>        
                                    </div>
                                    <div class="form-group row">
                                        <!-- <div class="col-lg-3 col-md-3">
                                            
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div> -->
                                    </div>
                                    
                                    <div class="form-group row ">

                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="sale_print_receipt">
                            @include('printModule.reportPrintHeader')
                            <div id="excel_export_data">
                                <?php if($post_data){?>
                                <div class="row">
                                    <div class="form-group row">
                                        <?php
                                            foreach($post_data as $key => $data){
                                                if($key!='_token' && $data!=''){
                                        ?>
                                        <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control"  value="{{$data}}" readonly>
                                        </div> 
                                            <?php } } ?>
                                    </div>
                                </div>
                                <?php }?>
                                <div class="table-scrollable">
                                    <table class="table table-striped table-hover full-width">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <th nowrap> Sr No	 </th>
                                                <th nowrap>Request No	</th>
                                                <th nowrap> IPID	 </th>
                                                <th nowrap> UHID	 </th>
                                                <th nowrap> Patient Name</th>
                                                <th nowrap> Ward Name	</th>
                                                <th nowrap> Bed No </th>
                                                <th nowrap> Created At </th>
                                                <th nowrap> Created By </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $j=1; foreach($patients as $patient){ ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$patient->receipt_no}}</td>
                                                <td nowrap>{{$patient->ip_id}}</td>
                                                <td nowrap>{{$patient->uh_id}}</td>
                                                <td nowrap>{{$patient->patient_name}}</td>
                                                <td nowrap>{{$patient->ipdConsultation->subWard->name}}</td>
                                                <td nowrap>{{$patient->ipdConsultation->bed_name}}</td>
                                                <td nowrap>{{$patient->created_at}}</td>
                                                <td nowrap>{{$patient->created_by_name}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="10">
                                                    <table class="table table-striped table-hover full-width">
                                                        <thead>
                                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                                <th nowrap> Sr No	 </th>
                                                                <th nowrap>Item Name	</th>
                                                                <th nowrap>Item Unit	 </th>
                                                                <th nowrap>Batch No	 </th>
                                                                <th nowrap>Expiry</th>
                                                                <th nowrap>MRP	</th>
                                                                <th nowrap>PTR </th>
                                                                <th nowrap>Return Quantity </th>
                                                                <th nowrap> Created At </th>
                                                                <th nowrap> Created By </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody style="font-size: 12px;">
                                                            <?php $k=1; foreach($patient->issueToPatientCarts as $cart){?>
                                                            <tr>
                                                                <td nowrap>{{$k++}}</td>
                                                                <td nowrap>{{$cart->item_name}}</td>
                                                                <td nowrap>{{$cart->item_unit}}</td>
                                                                <td nowrap>{{$cart->batch_no}}</td>
                                                                <td nowrap>{{$cart->exp_date}}</td>
                                                                <td nowrap>{{round($cart->item_mrp)}}.00</td>
                                                                <td nowrap>{{round($cart->item_ptr)}}.00</td>
                                                                <td nowrap>{{$cart->return_loose_quantity}}</td>
                                                                <td nowrap>{{$cart->created_at}}</td>
                                                                <td nowrap>{{$cart->created_by_name}}</td>
                                                            </tr>
                                                            <?php }?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                            <?php foreach($nursings as $nursing){ ?>
                                            <tr>
                                                <td nowrap>{{$j++}}</td>
                                                <td nowrap>{{$nursing->order_no}}</td>
                                                <td nowrap>{{$nursing->ipdConsultation->ip_id}}</td>
                                                <td nowrap>{{$nursing->ipdConsultation->member_code}}</td>
                                                <td nowrap>{{$nursing->ipdConsultation->patient_full_name}}</td>
                                                <td nowrap>{{$nursing->ipdConsultation->subWard->name}}</td>
                                                <td nowrap>{{$nursing->ipdConsultation->bed_name}}</td>
                                                <td nowrap>{{$nursing->created_at}}</td>
                                                <td nowrap>{{$nursing->created_by_name}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="10">
                                                    <table class="table table-striped table-hover full-width">
                                                        <thead>
                                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                                <th nowrap> Sr No	 </th>
                                                                <th nowrap>Item Name	</th>
                                                                <th nowrap>Item Unit	 </th>
                                                                <th nowrap>Batch No	 </th>
                                                                <th nowrap>Expiry</th>
                                                                <th nowrap>MRP	</th>
                                                                <th nowrap>PTR </th>
                                                                <th nowrap>Return Quantity </th>
                                                                <th nowrap> Created At </th>
                                                                <th nowrap> Created By </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody style="font-size: 12px;">
                                                            <?php $k=1; foreach($nursing->NursingCareIpdPharmacyCart as $cart){?>
                                                            <tr>
                                                                <td nowrap>{{$k++}}</td>
                                                                <td nowrap>{{$cart->ph_item_name}}</td>
                                                                <td nowrap>{{$cart->phGrnBatch->unit}}</td>
                                                                <td nowrap>{{$cart->phGrnBatch->batch_no}}</td>
                                                                <td nowrap>{{$cart->phGrnBatch->expiry_date}}</td>
                                                                <td nowrap>{{round($cart->item_mrp)}}.00</td>
                                                                <td nowrap>{{round($cart->item_ptr)}}.00</td>
                                                                <td nowrap>{{$cart->issue_quantity}}</td>
                                                                <td nowrap>{{$cart->posted_by_name}}</td>
                                                                <td nowrap>{{$cart->posted_at}}</td>
                                                            </tr>
                                                            <?php }?>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php ?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
