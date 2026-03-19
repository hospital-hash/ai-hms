@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
                            <form method="post" action="{{url((string) $page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Item
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input list="browsers" name="item_id" id="item_id" class="select_class" placeholder="All">
                                            <datalist id="browsers">
                                            @foreach($page_data['batch_item'] as $batch_item)
                                                <option value="{{@$batch_item->item_name}}">
                                            @endforeach
                                            </datalist>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="store_id">
                                                <option value="">All</option>
                                                @foreach($page_data['intra_store'] as $intra_store)
                                                    <option value="{{@$intra_store->id}}">{{@$intra_store->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">IPID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ip_id" id="ip_id" value="<?php if(@$post_data['ip_id']){echo @$post_data['ip_id'];}?>">
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].'_'.date('d/m/Y :h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{url(global_hospital_image())}}">
                                </div>
                            </div>
                            <h4>Issue to Patient</h4>
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> UHID</th>
                                        <th> Patient</th>
                                        <th> IPID</th>
                                        <th> Department </th>
                                        <th> Item Name </th>
                                        <th> Item Type	</th>
                                        <th> Drug </th>
                                        <th> Unit</th>
                                        <th> HSN</th>
                                        <th> Batch</th>
                                        <th> Exp </th>
                                        <th> Quantity</th>
                                        <th> Pack PTR</th>
                                        <th> Lose PTR</th>
                                        <th> CGST%</th>
                                        <th> CGST₹</th>
                                        <th> SGST%</th>
                                        <th> SGST₹</th>
                                        <th> IGST%</th>
                                        <th> IGST₹</th>
                                        <th> Pack MRP</th>
                                        <th> Lose MRP </th>
                                        <th> Discount% </th>
                                        <th> Dist Amt </th>
                                        <th> Net Amt(Price-Dist) </th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        if(count($results)>0){
                                        $total_quantity=0;$total_price=0;$total_discount_amt=0;$total_net_amt=0;
                                        foreach($results as $result){
                                            $loose_ptr_amount = ($result->batch_ptr/$result->cart_item_unit) * $result->cart_loose_quantity;
                                            $cgst_amt = $result->cart_sale_item_amount * $result->item_cgst/100;
                                            $sgst_amt = $result->cart_sale_item_amount * $result->item_sgst/100;


                                            $total_quantity += $result->cart_loose_quantity;
                                            $total_batch_ptr += $result->batch_ptr;
                                            $total_batch_ptr += $result->batch_ptr;
                                            $total_loose_ptr_amount += $loose_ptr_amount;
                                            $total_cgst_percnet += $result->item_cgst;
                                            $total_cgst_amount += $cgst_amt;
                                            $total_sgst_percnet += $result->item_sgst;
                                            $total_sgst_amount += $sgst_amt;
                                            $total_batch_mrp += $result->batch_mrp;
                                            $total_loose_mrp += $result->cart_sale_item_amount;
                                            $total_discount_percnet += $result->cart_discount_type_amt;
                                            $total_discount_amt += $result->cart_discount_amount;
                                            $total_net_amt += $result->cart_sale_item_amount - $result->cart_discount_amount;
                                            
                                            
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap>{{$result->cart_uh_id}}</td>
                                        <td nowrap>{{$result->issue_patient_name}}</td>
                                        <td nowrap>{{$result->cart_ip_id}}</td>
                                        <td nowrap>{{$result->cart_store_name}}</td>
                                        
                                        
                                        <td nowrap>{{$result->cart_item_name}}</td>
                                        <td nowrap>{{$result->cart_item_type_name}}</td>
                                        <td nowrap>{{$result->cart_ph_schdule_drug_name}}</td>
                                        <td nowrap>{{$result->cart_item_unit}}</td>
                                        <td nowrap>{{$result->item_hns_code}}</td>
                                        <td nowrap>{{$result->cart_batch_no}}</td>
                                        <td nowrap>{{$result->cart_exp_date}}</td>
                                        <td nowrap><span style="float:right">{{$result->cart_loose_quantity}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->batch_ptr,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($loose_ptr_amount,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->item_sgst)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($sgst_amt,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->item_cgst)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($cgst_amt,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->item_sgst+$result->item_cgst)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($sgst_amt+$cgst_amt,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format((float)$result->batch_mrp,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->cart_sale_item_amount,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->cart_discount_type_amt)}}%</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->cart_discount_amount,2)}}</span></td>
                                        <td nowrap><span style="float:right">{{number_format($result->cart_sale_item_amount - $result->cart_discount_amount,2)}}</span></td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td colspan="11"></td>
                                        <td><strong>Total</strong></td>
                                        <td align="right"><strong>{{number_format($total_quantity,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_batch_ptr,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_loose_ptr_amount,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_cgst_percnet)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_cgst_amount,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_sgst_percnet)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_sgst_amount,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_cgst_percnet+$total_sgst_percnet)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_cgst_amount+$total_sgst_amount,2)}}</strong></td>
                                        
                                        <td align="right"><strong>{{number_format($total_batch_mrp,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_loose_mrp,2)}}</strong></td> 
                                        <td align="right"><strong>{{number_format($total_discount_percnet,2)}}</strong></td> 
                                        <td align="right"><strong>{{number_format($total_discount_amt,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_net_amt,2)}}</strong></td>
                                    </tr>
                                    <?php }else{?> 
                                    <tr>
                                        <td colspan="26" align="center"><strong>No Record Found!!!</strong></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                            <h4>Return From Patient</h4>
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
