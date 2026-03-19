@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle','At A Glance Report')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/ipd_consultation/'.@$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css">
<style>
* {
  box-sizing: border-box;
}

/* Create two equal columns that floats next to each other */
.column {
  float: left;
  width: 50%;
  padding: 10px;
  height: 100px; 
  /* Should be removed. Only for demonstration */
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
/* css for table border */
.table, td, th {
  border: 1px solid;
}

.table {
  width: 100%;
  border-collapse: collapse;
}
/* css for all heading */
.heading{
    text-align: center;
}
</style>
<?php 
    error_reporting(0);
    $from_date = date("Y-m-d 00:00:00", strtotime($currentDate));
    $to_date = date("Y-m-d 23:59:59", strtotime($currentDate));

?>
<div class="row">
<!-- code for opd ipd recive amount -->
<?php 
###########  get data from opd >> report >> daily collection report ##########
$dailyCollections = DB::table('hospital_transactions')
                ->select('hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid')
                ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where(['patients.patient_type'=>'internal'])->whereIn('hospital_transactions.status',[0,1])->get();
foreach($dailyCollections as $dailyCollection)
{
    if($dailyCollection->order_mode=='OPD')
    {
        $total_opd_collection_amount += $dailyCollection->credit;
        $total_opd_refund_amount += $dailyCollection->debit;
    }
    if($dailyCollection->order_mode=='IPD')
    {
        $total_ipd_collection_amount += $dailyCollection->credit;
        $total_ipd_refund_amount += $dailyCollection->debit;
    }
}


?>
  <div class="column">
    <h5 class="heading"><strong >OPD IPD Recived Amount</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Role</th>
                <th scope="col">Collection</th>
                <th scope="col">Refund</th>
                <th scope="col">Expenses</th>
                <th scope="col">Net</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">OPD</td>
                <td align="center">{{number_format($total_opd_collection_amount)}}.00</td>
                <td align="center">{{number_format($total_opd_refund_amount)}}.00</td>
                <td align="center">-</td>
                <td align="center">{{number_format($total_opd_collection_amount - $total_opd_refund_amount)}}.00</td>
            </tr>
            <tr>
                <td align="center">IPD</td>
                <td align="center">{{number_format($total_ipd_collection_amount)}}.00</td>
                <td align="center">{{number_format($total_ipd_refund_amount)}}.00</td>
                <td align="center">-</td>
                <td align="center">{{number_format($total_ipd_collection_amount - $total_ipd_refund_amount)}}.00</td>
            </tr>
        </tbody>
    </table>
  </div>
  <!-- OPD lab & diagnostic summary -->
  <?php 
        ##########  opd service cart data
        $opd_service_group_carts = DB::table('opd_service_carts')
        ->select('service_head_id')
        ->groupBy('service_head_id')
        ->whereBetween('created_at',[$from_date,$to_date])
        ->where(['service_type'=>'internal'])
        ->get();
    ?>
  <div class="column">
    <h5 class="heading"><strong >OPD Lab & Diagnostic Summary</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Investigation</th>
                <th scope="col">OPD Count</th>
                <th scope="col">OPD billing</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($opd_service_group_carts as $opd_service_group_cart)
                {
                    
                    $opd_service_carts = DB::table('opd_service_carts')
                                        ->select('service_head_id','opd_service_charge')
                                        ->where(['service_head_id'=>$opd_service_group_cart->service_head_id])
                                        ->whereBetween('created_at',[$from_date,$to_date])
                                        ->where(['service_type'=>'internal'])
                                        ->get();
                    $total_opd_service_cart_amount=0;
                    foreach($opd_service_carts as $opd_service_cart)
                    {
                        $total_opd_service_cart_amount += $opd_service_cart->opd_service_charge;
                    }
            ?>  
            <tr>
                <td align="center">{{get_service_head($opd_service_group_cart->service_head_id)->name}}</td>
                <td align="center">{{count($opd_service_carts)}}</td>
                <td align="center">{{number_format($total_opd_service_cart_amount)}}.00</td>
            </tr>
            <?php }?>
        </tbody>
    </table>
  </div>
  <!-- OPD & IPD Department Summary -->
<?php
    ##########  get ot data depratment wise  ##########
    $ot_posts = DB::table('ot_charge_posts')
                ->select('id','service_head_id','service_head_name')
                ->groupBy('service_head_id')
                ->whereBetween('created_at',[$from_date,$to_date])
                ->where(['charge_post_type'=>'internal'])
                ->get();
?>
  <div class="column">
    <h5 class="heading"><strong >OPD & IPD Department Summary</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Department</th>
                <th scope="col">OPD</th>
                <th scope="col">IPD</th>
                <th scope="col">Surgery/Procedure</th>
                <th scope="col">Billing</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($ot_posts as $ot_post){
                $posts = DB::table('ot_charge_posts')
                        ->select('id','patient_type','total_ot_charge_amt')
                        ->where(['service_head_id'=>$ot_post->service_head_id])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->where(['charge_post_type'=>'internal'])
                        ->get();
                        $ipd_ot = 0; $opd_ot=0; $total_ot_charge=0;
                foreach($posts  as $post)
                {
                    $total_ot_charge += $post->total_ot_charge_amt;
                    
                    if($post->patient_type=='ipd')
                    {
                        $ipd_ot++;
                        
                    }
                    if($post->patient_type=='opd')
                    {
                        $opd_ot++;
                    }
                }
            ?>
            <tr>
                <td align="center">{{$ot_post->service_head_name}}</td>
                <td align="center">{{$opd_ot}}</td>
                <td align="center">{{$ipd_ot}}</td>
                <td align="center">-</td>
                <td align="center">{{round($total_ot_charge)}}.00</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
  </div>
  <!-- IPD lab & diagnostic summary -->
  <?php 
        ##########  ipd service cart data
        $ipd_service_group_carts = DB::table('ipd_service_carts')
        ->select('service_head_id')
        ->groupBy('service_head_id')
        ->whereBetween('created_at',[$from_date,$to_date])
        ->where(['service_type'=>'internal'])
        ->get();
        
    ?>
  <div class="column">
    <h5 class="heading"><strong >IPD Lab & Diagnostic Summary</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Investigation</th>
                <th scope="col">IPD Count</th>
                <th scope="col">IPD billing</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                foreach($ipd_service_group_carts as $ipd_service_group_cart)
                {
                    
                    $ipd_service_carts = DB::table('ipd_service_carts')
                                        ->select('service_head_id','ipd_service_charge')
                                        ->where(['service_head_id'=>$ipd_service_group_cart->service_head_id])
                                        ->whereBetween('created_at',[$from_date,$to_date])
                                        ->where(['service_type'=>'internal'])
                                        ->get();
                    $total_ipd_service_cart_amount=0;
                    foreach($ipd_service_carts as $ipd_service_cart)
                    {
                        $total_ipd_service_cart_amount += $ipd_service_cart->ipd_service_charge;
                    }
            ?>  
            <tr>
                <td align="center">{{get_service_head($ipd_service_group_cart->service_head_id)->name}}</td>
                <td align="center">{{count($ipd_service_carts)}}</td>
                <td align="center">{{number_format($total_ipd_service_cart_amount)}}.00</td>
            </tr>
            <?php }?>
        </tbody>
    </table>
  </div>
  <!-- <div class="column">
    <h5 class="heading"><strong >Biomedical</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Pending Complaints</th>
                <th scope="col">New Complaints</th>
                <th scope="col">Resolved today</th>
                <th scope="col">CMC renewal Pending</th>
                <th scope="col">Date of expiry</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">Bacteriology</td>
                <td align="center">-</td>
                <td align="center">-</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div> -->
  <!-- Cancelled Services -->
  <?php 
        ##########  opd cancel services
        $opd_cancel_service_carts = DB::table('opd_service_carts')
        ->select('id','service_type','opd_service_charge')
        ->whereBetween('created_at',[$from_date,$to_date])
        ->where('cancellation_receipt_no','!=',null)
        ->where(['service_type'=>'internal'])
        ->get();
        foreach($opd_cancel_service_carts as $opd_cancel_service_cart)
        {
            $total_opd_cancel_service_amount += $opd_cancel_service_cart->opd_service_charge;
        }
        ##########  ipd cancel services
        $ipd_cancel_service_carts = DB::table('ipd_service_carts')
        ->select('id','service_type','ipd_service_charge')
        ->whereBetween('created_at',[$from_date,$to_date])
        ->where('cancellation_receipt_no','!=',null)
        ->where(['service_type'=>'internal'])
        ->get();
        foreach($ipd_cancel_service_carts as $ipd_cancel_service_cart)
        {
            $total_ipd_cancel_service_amount += $ipd_cancel_service_cart->ipd_service_charge;
        }
    ?>
  <div class="column">
    <h5 class="heading"><strong >Cancelled Services</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Patient Type</th>
                <th scope="col">Count</th>
                <th scope="col">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">OPD</td>
                <td align="center">{{count($opd_cancel_service_carts)}}</td>
                <td align="center">{{number_format($total_opd_cancel_service_amount)}}.00</td>
            </tr>
            <tr>
                <td align="center">IPD</td>
                <td align="center">{{count($ipd_cancel_service_carts)}}</td>
                <td align="center">{{number_format($total_ipd_cancel_service_amount)}}.00</td>
            </tr>
        </tbody>
    </table>
  </div>

  <div class="column">
    <h5 class="heading"><strong >Deleted Services</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Patient Type</th>
                <th scope="col">Count</th>
                <th scope="col">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">OPD</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
            <tr>
                <td align="center">IPD</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div>
  <!-- pharmacy sale & return records -->
  <?php 
        #####  get ph sale data
        $sales = DB::table('ph_sales')
                ->select('id','member_type','opid_ipid','paid_amt')
                ->whereBetween('created_at',[$from_date,$to_date])
                ->get();
        foreach($sales as $sale)
        {
            if(substr($sale->opid_ipid,0,4)=='IPID' && $sale->member_type=='uhid_member')
            {
                $total_ipd_ph_sale_amount += $sale->paid_amt;
            }
            else
            {
                $total_opd_ph_sale_amount += $sale->paid_amt;
            }
        }
        #####  get ph sale return data
        $sale_returns = DB::table('ph_sale_returns')
                ->select('id','paid_amt')
                ->whereBetween('created_at',[$from_date,$to_date])
                ->get();
        foreach($sale_returns as $sale_return)
        {
            $total_sale_return_amount += $sale_return->paid_amt;
        }
    ?>
  <div class="column">
    <h5 class="heading"><strong >Pharmacy</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Department</th>
                <th scope="col">Paid</th>
                <th scope="col">Refund</th>
                <th scope="col">Net</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">OPD</td>
                <td align="center">{{number_format($total_opd_ph_sale_amount)}}.00</td>
                <td align="center">{{number_format($total_sale_return_amount)}}.00</td>
                <td align="center">{{number_format($total_opd_ph_sale_amount - $total_sale_return_amount)}}.00</td>
            </tr>
            <tr>
                <td align="center">IPD</td>
                <td align="center">{{number_format($total_ipd_ph_sale_amount)}}.00</td>
                <td align="center">0.00</td>
                <td align="center">{{number_format($total_ipd_ph_sale_amount)}}.00</td>
            </tr>
        </tbody>
    </table>
  </div>

  <div class="column">
    <h5 class="heading"><strong >Pharmacy Billing (Intra Store)</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Department</th>
                <th scope="col">OPD</th>
                <th scope="col">IPD</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">Bacteriology</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div>

  <div class="column">
    <h5 class="heading"><strong >MRD Report</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Department</th>
                <th scope="col">Completed Files</th>
                <th scope="col">Incomplete Files</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">Bacteriology</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div>
  
  <div class="column">
    <h5 class="heading"><strong >Laundry</strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Main store Stock</th>
                <th scope="col">Intrastore Stock</th>
                <th scope="col">Dirty Stock</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td align="center">-</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div>

  <div class="column">
    <h5 class="heading"><strong >Transport </strong></h5>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Vehicle no.</th>
                <th scope="col">Distance Travelled</th>
                <th scope="col">Purpose of visit</th>
                <th scope="col">Diesel Consumption</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td align="center">1</td>
                <td align="center">-</td>
                <td align="center">-</td>
                <td align="center">-</td>
                <td align="center">-</td>
            </tr>
        </tbody>
    </table>
  </div>
</div>
@endsection()