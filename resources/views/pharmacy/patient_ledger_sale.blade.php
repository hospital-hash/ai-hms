@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Module ID </label>
                                        <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="module_id"  id="module_id">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Patient
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                        <input type="text" class="form-control" name="patient_name"  id="patient_name">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Type
                                        </label>
                                        <div class="col-lg-4 col-md-4">
                                            <select class="form-control" name="issue_type">
                                                <option value="">All</option>
                                                <option value="pharmacy_issue">Pharmacy</option>
                                                <option value="intra_store_issue">Intra Store Issue</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-4 col-md-4 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Search</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                        
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image())}}">
                                </div>
                            </div>
                            <?php if(count($response['issue'])>0){?>
                            <h5>Intra Store Issue to Patient</h5>
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Patient </th>
                                        <th> ID</th>
                                        <th> Patient Address</th>
                                        <th> Company</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    <?php 
                                        $i=1; 
                                            foreach($response['issue'] as $issue)
                                            {
                                                $ic=0;
                                                $issueCarts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['receipt_no'=>$issue->receipt_no])->get();
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$issue->patient_name}}</td>
                                        <td>{{$issue->ip_id}}</td>
                                        <td>{{$issue->patient_addr}}</td>
                                        <td>{{$issue->company_name}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td colspan="4">
                                            <div class="table-scrollable">
                                                <table class="table table-striped table-hover full-width">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th> Sr No	 </th>
                                                            <th> Voucher No	 </th>
                                                            <th> Voucher Date	</th>
                                                            <th> Item Name	</th>
                                                            <th> Batch No	</th>
                                                            <th> Exp Date		</th>
                                                            <th> Qty	</th>
                                                            <th> Tax Amt		</th>
                                                            <th> Total	</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($issueCarts as $issueCart){?>
                                                        <tr>
                                                            <td>{{$ic++}}</td>
                                                            <td>{{$issueCart->receipt_no}}</td>
                                                            <td>{{$issueCart->created_at}}</td>
                                                            <td>{{$issueCart->item_name}}</td>
                                                            <td>{{$issueCart->batch_no}}</td>
                                                            <td>{{$issueCart->exp_date}}</td>
                                                            <td>{{$issueCart->loose_quantity}}</td>
                                                            <td><strong style="float:right;">{{number_format($issueCart->sale_tax_amt,2)}}</strong></td>
                                                            <td><strong style="float:right;">{{number_format($issueCart->sale_item_amount,2)}}</strong></td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <p><br></p>
                            <?php } if(count($response['sale'])>0){?>
                            <h5>Pharmacy Sale</h5>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> Patient </th>
                                        <th> ID</th>
                                        <th> Patient Address</th>
                                        <th> Company</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    <?php 
                                        $s=1; 
                                            foreach($response['sale'] as $sale)
                                            {
                                                $sc=0;
                                                $saleCarts = DB::table('ph_sales_carts')->where(['receipt_no'=>$sale->receipt_no])->get();
                                    ?>
                                    <tr>
                                        <td>{{$s++}}</td>
                                        <td>{{$sale->patient_name}}</td>
                                        <td>{{$sale->opid_ipid}}</td>
                                        <td>{{$sale->address}}</td>
                                        <td>{{$sale->company_id}}</td>
                                        
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td colspan="4">
                                            <div class="table-scrollable">
                                                <table class="table table-striped table-hover full-width">
                                                    <thead>
                                                        <tr class="theade_tr_style">
                                                            <th> Sr No	 </th>
                                                            <th> Voucher No	 </th>
                                                            <th> Voucher Date	</th>
                                                            <th> Item Name	</th>
                                                            <th> Batch No	</th>
                                                            <th> Exp Date		</th>
                                                            <th> Qty	</th>
                                                            <th> Tax Amt		</th>
                                                            <th> Total	</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($saleCarts as $saleCart){?>
                                                        <tr>
                                                            <td>{{$sc++}}</td>
                                                            <td>{{$saleCart->receipt_no}}</td>
                                                            <td>{{$saleCart->created_at}}</td>
                                                            <td>{{$saleCart->item_name}}</td>
                                                            <td>{{$saleCart->batch_no}}</td>
                                                            <td>{{$saleCart->exp_date}}</td>
                                                            <td>{{$saleCart->loose_quantity}}</td>
                                                            <td><strong style="float:right;">{{number_format($saleCart->sale_tax_amt,2)}}</strong></td>
                                                            <td><strong style="float:right;">{{number_format($saleCart->sale_item_amount,2)}}</strong></td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
