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
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-head">
                        <header><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Detail';}?></header>
                        <div class="pull-right" style="margin: 10px 10px -10px -0px;">
                            <form method="post" action="{{url('opd/opd_consultation_receipt')}}" class="pull-right"">
                                @csrf
                                <a href="{{url('pharmacy/transaction/purchase/grn-purchase-print/'.$receipt_id)}}" target="blank" class="btn btn-xs btn-circle btn-primary pull-right" transliterator_list_ids="Print"><i class="fa fa-print" aria-hidden="true"></i></a>
                                <input type="hidden" name="opid" value="{{$result->op_id}}">
                                <input type="hidden" name="id" value="{{$result->id}}">
                                <!-- <button type="submit" class="btn btn-xs btn-circle btn-success pull-right">
                                    <i class="fa fa-download" aria-hidden="true"></i>
                                </button> -->
                                <a href="{{url('pharmacy/transaction/purchase/grn-purchase-download/'.$receipt_id)}}" class="btn btn-xs btn-circle btn-success pull-right" title="download"><i class="fa fa-download" aria-hidden="true"></i></a>
                                <a href="{{url('pharmacy/transaction/purchase/direct-grn-purchase')}}" class="btn btn-xs btn-circle btn-info pull-right" title="Back"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>&nbsp;
                            </form>
                            
                        </div>
                        
                        
                    </div>
                    
                    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; " >
                        <tbody>
                            <tr>
                                
                                <td style="width:30%;">
                                    <div class="logo-sec">
                                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/receipt_header.png"  style="height: 70px; width: auto; margin-top: 5px;">
                                    </div>
                                </td>
                                <td style="width:10%;"></td>
                                <td style="width:10%;"></td>
                                <td style="width:30%;">
                                    <div class="logo-sec">
                                        <img src="{{ url(website_setting()->assets.'/qr_code/grn_purchase/'.$result->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
                                    </div>
                                </td>
                                <td style="width:20%;"></td>
                                
                            </tr>
                        
                            <tr>
                                <td width="10%">Date From : {{$result->invoice_date}} </td>
                                <td width="10%"></td>
                                
                                <td width="50%"><h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GST Purchase & Return Report</h3></td>
                                <td width="30%">Date To : {{$result->due_date}}</td>
                                <td width="10%"></td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table table-bordered" style=" width:100%; cellspacing:0; border:1px solid #000000;" id="example4">
                        <thead>
                            <tr class="">
                                <th style="border-right:1px solid #000000;"> Sr. No	 </th>
                                <th style="border-right:1px solid #000000;"> Receipt No	 </th>
                                <th style="border-right:1px solid #000000;"> Purchase Date </th>
                                <th style="border-right:1px solid #000000;"> Particulars </th>
                                <th style="border-right:1px solid #000000;"> UOM </th>
                                <th style="border-right:1px solid #000000;"> Description </th>
                                <th style="border-right:1px solid #000000;"> Invoice No </th>
                                <th style="border-right:1px solid #000000;">Invoice Date </th>
                                <th style="border-right:1px solid #000000;"> Vendor </th>
                                <th style="border-right:1px solid #000000;"> Vendor GST No </th>
                                <th style="border-right:1px solid #000000;"> HSN Code </th>
                                <th style="border-right:1px solid #000000;"> Batch No </th>
                                <th style="border-right:1px solid #000000;"> Expiry </th>
                                <th style="border-right:1px solid #000000;"> Qty </th>
                                <th style="border-right:1px solid #000000;"> PTR ₹</th>
                                <th style="border-right:1px solid #000000;"> Rate </th>
                                <th style="border-right:1px solid #000000;"> Total </th>
                                <th style="border-right:1px solid #000000;"> Discount </th>
                                <th style="border-right:1px solid #000000;"> Taxable </th>
                                <th style="border-right:1px solid #000000;"> CGST Rate % </th>
                                <th style="border-right:1px solid #000000;"> Amount ₹ </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1;
                                $ptr = 0;
                                $total = 0;
                                $discount = 0;
                                $tax_amt = 0;
                                $cgst_amt = 0;
                                $grn_carts = DB::table('ph_grn_purchase_carts')->where('receipt_no',$result->receipt_no)->get();
                                foreach($grn_carts as $grn_cart){
                                $base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
                                $ptr += $grn_cart->item_ptr;
                                $total += $grn_cart->item_amount;
                                $discount += $grn_cart->discount_amount;
                                $tax_amt += $grn_cart->item_amount;
                                $cgst_amt += $base_price * $grn_cart->item_cgst /100;
                            ?>
                            <tr class="odd gradeX">
                                <td>{{$i++}}</td>
                                <td>{{$grn_cart->receipt_no}}</td>
                                <td>{{$grn_cart->created_at}}</td>
                                <td>{{$grn_cart->item_name}}</td>
                                <td>1x{{get_ph_item_master($grn_cart->id)->unit}}</td>
                                <td>{{get_ph_packageing_master($grn_cart->item_category)->name}}</td>
                                <td>{{$result->invoice_number}}</td>
                                <td>{{$result->invoice_date}}</td>
                                <td>{{get_ph_vendor_master($result->vendor_id)->name}}</td>
                                <td>{{get_ph_vendor_master($result->vendor_id)->gst_no}}</td>
                                <td>{{get_ph_item_master($grn_cart->id)->hns_code}}</td>
                                <td>{{$grn_cart->batch_no}}</td>
                                <td>{{$grn_cart->exp_date}}</td>
                                <td>{{$grn_cart->item_grn_qty}}</td>
                                <td>{{$grn_cart->item_ptr}}</td>
                                <td>{{$grn_cart->item_ptr}}</td>
                                <td>{{$grn_cart->item_amount}}</td>
                                <td>{{$grn_cart->discount_amount}}</td>
                                <td>{{$grn_cart->item_amount}}</td>
                                <td>{{$grn_cart->item_cgst}}</td>
                                <td>{{$base_price * $grn_cart->item_cgst /100}}</td>
                            </tr>
                            <?php }?>
                            <tr class="odd gradeX">
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{$ptr}}</td>
                                <td>{{$total}}</td>
                                <td>{{$discount}}</td>
                                <td>{{$tax_amt}}</td>
                                <td></td>
                                <td>{{$cgst_amt}}</td>
                            </tr>
                        </tbody>
                    <table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()