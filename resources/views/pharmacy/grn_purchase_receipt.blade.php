<!DOCTYPE html>
<html>
<head>
<title>{{website_setting()->title}} || {{$page_data['page_title']}}</title>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    font-size:12px;
    color:#000;
    margin:20px;
}

/* ================= HEADER ================= */

.header-wrapper{
    width:100%;
    border-bottom:2px solid #000;
    padding-bottom:10px;
    margin-bottom:15px;
}

.header-table{
    width:100%;
    border-collapse:collapse;
}

.header-table td{
    vertical-align:middle;
}

.report-title{
    text-align:center;
    font-size:18px;
    font-weight:bold;
    letter-spacing:0.5px;
}

.date-row{
    margin-top:5px;
    font-size:12px;
}

/* ================= REPORT TABLE ================= */

.report-table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.report-table thead{
    background:#f4f4f4;
}

.report-table th{
    padding:7px 5px;
    font-size:11px;
    font-weight:bold;
    border:1px solid #000;
    text-align:center;
}

.report-table td{
    padding:6px 5px;
    font-size:11px;
    border:1px solid #bbb;
}

.report-table tbody tr:nth-child(even){
    background:#fafafa;
}

.text-center{ text-align:center; }
.text-right{ text-align:right; }

/* ================= TOTAL ROW ================= */

.total-row td{
    font-weight:bold;
    background:#eeeeee;
    border:1px solid #000;
}

/* Print Friendly */
@media print{
    body{ margin:0; }
}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->

<div class="header-wrapper">

<table class="header-table">
<tr>
    <td width="25%">
        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png" 
        style="height:70px;">
    </td>

    <td width="50%" class="report-title">
        GST PURCHASE & RETURN REPORT
    </td>

    <td width="25%" class="text-right">
        <img src="{{ url(website_setting()->assets.'/qr_code/grn_purchase/'.$result->qr_code)}}" 
        style="height:70px;">
    </td>
</tr>
</table>

<div class="date-row">
    <strong>Date From :</strong> {{$result->invoice_date}}
    <span style="float:right;">
        <strong>Date To :</strong> {{$result->due_date}}
    </span>
</div>

<div style="clear:both;"></div>

</div>

<!-- ================= REPORT TABLE ================= -->

<table class="report-table">
<thead>
<tr>
    <th>Sr</th>
    <th>Receipt No</th>
    <th>Purchase Date</th>
    <th>Particulars</th>
    <th>UOM</th>
    <th>Description</th>
    <th>Invoice No</th>
    <th>Invoice Date</th>
    <th>Vendor</th>
    <th>Vendor GST</th>
    <th>HSN</th>
    <th>Batch</th>
    <th>Expiry</th>
    <th>Qty</th>
    <th>PTR ₹</th>
    <th>Rate</th>
    <th>Total</th>
    <th>Discount</th>
    <th>Taxable</th>
    <th>CGST %</th>
    <th>Amount ₹</th>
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

$grn_carts = DB::table('ph_grn_purchase_carts')
                ->where('receipt_no',$result->receipt_no)
                ->get();

foreach($grn_carts as $grn_cart){

$base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;

$ptr += $grn_cart->item_ptr;
$total += $grn_cart->item_amount;
$discount += $grn_cart->discount_amount;
$tax_amt += $grn_cart->item_amount;
$cgst_amt += $base_price * $grn_cart->item_cgst /100;
?>

<tr>
    <td class="text-center">{{$i++}}</td>
    <td>{{$grn_cart->receipt_no}}</td>
    <td>{{$grn_cart->created_at}}</td>
    <td>{{$grn_cart->item_name}}</td>
    <td class="text-center">1x{{get_ph_item_master(@$grn_cart->id)->unit}}</td>
    <td>{{@get_ph_packageing_master(@$grn_cart->item_category)->name}}</td>
    <td>{{$result->invoice_number}}</td>
    <td>{{$result->invoice_date}}</td>
    <td>{{get_ph_vendor_master($result->vendor_id)->name}}</td>
    <td>{{get_ph_vendor_master($result->vendor_id)->gst_no}}</td>
    <td class="text-center">{{get_ph_item_master($grn_cart->id)->hns_code}}</td>
    <td class="text-center">{{$grn_cart->batch_no}}</td>
    <td class="text-center">{{$grn_cart->exp_date}}</td>
    <td class="text-right">{{$grn_cart->item_grn_qty}}</td>
    <td class="text-right">{{$grn_cart->item_ptr}}</td>
    <td class="text-right">{{$grn_cart->item_ptr}}</td>
    <td class="text-right">{{$grn_cart->item_amount}}</td>
    <td class="text-right">{{$grn_cart->discount_amount}}</td>
    <td class="text-right">{{$grn_cart->item_amount}}</td>
    <td class="text-right">{{$grn_cart->item_cgst}}</td>
    <td class="text-right">{{$base_price * $grn_cart->item_cgst /100}}</td>
</tr>

<?php } ?>

<tr class="total-row">
    <td colspan="15" class="text-right">TOTAL</td>
    <td class="text-right">{{$ptr}}</td>
    <td class="text-right">{{$total}}</td>
    <td class="text-right">{{$discount}}</td>
    <td class="text-right">{{$tax_amt}}</td>
    <td></td>
    <td class="text-right">{{$cgst_amt}}</td>
</tr>

</tbody>
</table>

</body>
</html>
