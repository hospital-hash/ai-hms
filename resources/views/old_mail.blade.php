
<?php 
    error_reporting(0);
    // $from_date = date("Y-m-d 00:00:00", strtotime($currentDate));
    // $to_date = date("Y-m-d 23:59:59", strtotime($currentDate));
    $yesterday =  date('Y-m-d', strtotime("-1 days"));
    $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
    $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
    $hospital_departments = array_sub_department();

?>
<div class="row">
    <div class="col-md-6">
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
            <h5 class="heading"><strong >Hospital Collection</strong></h5>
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
                        <td align="right">{{number_format($total_opd_collection_amount)}}.00</td>
                        <td align="right">{{number_format($total_opd_refund_amount)}}.00</td>
                        <td align="center">-</td>
                        <td align="right">{{number_format($total_opd_collection_amount - $total_opd_refund_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="center">IPD</td>
                        <td align="right">{{number_format($total_ipd_collection_amount)}}.00</td>
                        <td align="right">{{number_format($total_ipd_refund_amount)}}.00</td>
                        <td align="center">-</td>
                        <td align="right">{{number_format($total_ipd_collection_amount - $total_ipd_refund_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_collection_amount + $total_ipd_collection_amount)}}.00</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_refund_amount + $total_ipd_refund_amount)}}.00</strong></td>
                        <td align="center"><strong>-</strong></td>
                        <td align="right"><strong>{{number_format(($total_opd_collection_amount - $total_opd_refund_amount) + ($total_ipd_collection_amount - $total_ipd_refund_amount))}}.00</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <?php 
            #####  get ph sale data
            $sales = DB::table('ph_sales')
                    ->select('id','member_type','opid_ipid','paid_amt')
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get();
            foreach($sales as $sale)
            {
                if(substr($sale->opid_ipid,0,4)=='IPID' && ($sale->member_type=='uhid_member' || $sale->member_type=='uhid_member_IPD'))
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
            <h5 class="heading"><strong >Pharmacy Collection</strong></h5>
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
                        <td align="">OPD</td>
                        <td align="right">{{number_format($total_opd_ph_sale_amount)}}.00</td>
                        <td align="right">{{number_format($total_sale_return_amount)}}.00</td>
                        <td align="right">{{number_format($total_opd_ph_sale_amount - $total_sale_return_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="">IPD</td>
                        <td align="right">{{number_format($total_ipd_ph_sale_amount)}}.00</td>
                        <td align="right">0.00</td>
                        <td align="right">{{number_format($total_ipd_ph_sale_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_ph_sale_amount + $total_ipd_ph_sale_amount)}}.00</strong></td>
                        <td align="right"><strong>{{number_format($total_sale_return_amount)}}.00</strong></td>
                        <td align="right"><strong>{{number_format(($total_opd_ph_sale_amount - $total_sale_return_amount) + ($total_ipd_ph_sale_amount))}}.00</strong></td>
                    </tr>
                    
                </tbody>
            </table>
        </div>
    </div>
    
</div>

<div class="row">
   
    <!-- OPD & IPD Department Summary  -->
    <div class="col-md-6">
        <div class="column">
            <h5 class="heading"><strong >Admission Department Summary</strong></h5>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Department</th>
                        <th scope="col">OPD</th>
                        <th scope="col">IPD</th>
                        <th scope="col">OT OPD Count</th>
                        <th scope="col">OT IPD Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $total_opd_consult = 0;$total_ipd_consult = 0;
                        $total_ot_opd_consult = 0;$total_ot_ipd_consult = 0;
                        foreach($hospital_departments as $hospital_department){
                            #####  get opd consultation data group by department
                            $opd_consults = DB::table('opd_consultations')
                                            ->select('id','department_id')
                                            ->where(['department_id'=>$hospital_department->id,'consultation_type'=>'internal'])
                                            ->whereBetween('created_at',[$from_date,$to_date])
                                            ->get(); 
                            #####  get opd consultation data group by department
                            $ipd_consults = DB::table('ipd_consultations')
                                            ->select('id','department_id')
                                            ->where(['department_id'=>$hospital_department->id,'consultation_type'=>'internal'])
                                            ->whereBetween('created_at',[$from_date,$to_date])
                                            ->get();
                            #####   get opd ot post data
                            $opd_ot_posts = DB::table('ot_charge_posts')
                                            ->select('id')
                                            ->where(['department_id'=>$hospital_department->id,'charge_post_type'=>'internal','patient_type'=>'opd'])
                                            ->whereBetween('created_at',[$from_date,$to_date])
                                            ->get();
                            #####   get ipd ot post data
                            $ipd_ot_posts = DB::table('ot_charge_posts')
                                            ->select('id')
                                            ->where(['department_id'=>$hospital_department->id,'charge_post_type'=>'internal','patient_type'=>'ipd'])
                                            ->whereBetween('created_at',[$from_date,$to_date])
                                            ->get();
                            if($opd_consults[0]->department_id==$hospital_department->id || $ipd_consults[0]->department_id==$hospital_department->id){
                                $total_opd_consult += count($opd_consults);
                                $total_ipd_consult += count($ipd_consults);
                                $total_ot_opd_consult += count($opd_ot_posts);
                                $total_ot_ipd_consult += count($ipd_ot_posts);
                            
                            
                    ?>      
                    <tr>
                        <td align="center">{{$hospital_department->name}}</td>
                        <td align="center">{{count($opd_consults)}}</td>
                        <td align="center">{{count($ipd_consults)}}</td>
                        <td align="center">{{count($opd_ot_posts)}}</td>
                        <td align="center">{{count($ipd_ot_posts)}}</td>
                    </tr>
                    <?php } } ?>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="center">{{$total_opd_consult}}</td>
                        <td align="center">{{$total_ipd_consult}}</td>
                        <td align="center">{{$total_ot_opd_consult}}</td>
                        <td align="center">{{$total_ot_ipd_consult}}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <!-- lab & diagnostic summary -->
    <div class="col-md-6">
        <!-- OPD lab & diagnostic summary -->
        <?php 
            ##########  opd service cart data
            $opd_service_group_carts = DB::table('opd_service_carts')
            ->select('service_head_id')
            ->groupBy('service_head_id')
            ->whereBetween('created_at',[$from_date,$to_date])
            ->where(['service_type'=>'internal','billing_head_id'=>3])
            ->get();
            $investigation_service_heads = DB::table('service_heads')->where(['billing_head_id'=>3])->get();
        ?>
        <div class="column">
            <h5 class="heading"><strong >Lab & Diagnostic Summary</strong></h5>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Investigation</th>
                        <th scope="col">OPD Count</th>
                        <th scope="col">OPD billing</th>
                        <th scope="col">IPD Count</th>
                        <th scope="col">IPD billing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        foreach($investigation_service_heads as $investigation_service_head){
                            ########## opd service bill details
                            $opd_service_carts = DB::table('opd_service_carts')
                                                    ->select('service_head_id','opd_service_charge')
                                                    ->where(['service_head_id'=>$investigation_service_head->id])
                                                    ->whereBetween('created_at',[$from_date,$to_date])
                                                    ->where(['service_type'=>'internal','billing_head_id'=>3])
                                                    ->get();
                            $total_opd_dep_service_cart_amount=0;
                            foreach($opd_service_carts as $opd_service_cart)
                            {
                                $total_opd_dep_service_cart_amount += $opd_service_cart->opd_service_charge;
                            }
                            $total_opd_count_service += count($opd_service_carts);
                            $total_opd_service_cart_amount += $total_opd_dep_service_cart_amount;
                            ########## ipd service bill details
                            $ipd_service_carts = DB::table('ipd_service_carts')
                                            ->select('service_head_id','ipd_service_charge')
                                            ->where(['service_head_id'=>$investigation_service_head->id])
                                            ->whereBetween('created_at',[$from_date,$to_date])
                                            ->where(['service_type'=>'internal','billing_head_id'=>3])
                                            ->get();
                            $total_ipd_dep_service_cart_amount=0;
                            foreach($ipd_service_carts as $ipd_service_cart)
                            {
                                $total_ipd_dep_service_cart_amount += $ipd_service_cart->ipd_service_charge;
                            }
                            $total_ipd_count_service += count($ipd_service_carts); 
                            $total_ipd_service_cart_amount += $total_ipd_dep_service_cart_amount;
                            if(count($opd_service_carts) > 0 || count($ipd_service_carts) > 0){
                    ?>
                    <tr>
                        <td>{{$investigation_service_head->name}}</td>
                        <td align="center"><strong>{{count($opd_service_carts)}}</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_dep_service_cart_amount)}}.00</strong></td>
                        <td align="center"><strong>{{count($ipd_service_carts)}}</strong></td>
                        <td align="right"><strong>{{number_format($total_ipd_dep_service_cart_amount)}}.00</strong></td>
                    </tr>
                    <?php  } }?>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="center"><strong>{{$total_opd_count_service}}</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_service_cart_amount)}}.00</strong></td>
                        <td align="center"><strong>{{$total_ipd_count_service}}</strong></td>
                        <td align="right"><strong>{{number_format($total_ipd_service_cart_amount)}}.00</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
     
</div>
<div class="row">
    
    <!-- Pharmacy Billing (Intra Store) -->
    <div class="col-md-6">
        <?php 
            #####  get issue to patient cart data
            $issue_to_patient_group_carts = 
            DB::table('ph_intra_store_issue_to_patient_carts')
            ->select('store_id','store_name')
            ->groupBy('store_id')
            ->whereBetween('created_at',[$from_date,$to_date])
            ->get();
        ?>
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
                    <?php
                        $total_issue_to_patient_amount = 0;
                        if(count($issue_to_patient_group_carts)>0){
                            foreach($issue_to_patient_group_carts as $issue_to_patient_group_cart){
                                $issue_to_patient_carts = 
                                DB::table('ph_intra_store_issue_to_patient_carts')
                                ->select('store_id','store_name','sale_item_amount')
                                ->where(['store_id'=>$issue_to_patient_group_cart->store_id])
                                ->whereBetween('created_at',[$from_date,$to_date])
                                ->get();
                                $total_dep_issue_to_patient_amount = 0;
                                foreach($issue_to_patient_carts as $issue_to_patient_cart)
                                {
                                    $total_dep_issue_to_patient_amount += $issue_to_patient_cart->sale_item_amount;
                                }
                                $total_issue_to_patient_amount += $total_dep_issue_to_patient_amount;
                    ?>
                    <tr>
                        <td>{{$issue_to_patient_group_cart->store_name}}</td>
                        <td align="right">0.00</td>
                        <td align="right">{{number_format($total_dep_issue_to_patient_amount)}}.00</td>
                    </tr>
                    <?php }?>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="right"><strong>0.00</strong></td>
                        <td align="right"><strong>{{number_format($total_issue_to_patient_amount)}}.00</strong></td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Cancelled Services -->
    <div class="col-md-6">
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
                        <td align="">OPD</td>
                        <td align="center">{{count($opd_cancel_service_carts)}}</td>
                        <td align="right">{{number_format($total_opd_cancel_service_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="left">IPD</td>
                        <td align="center">{{count($ipd_cancel_service_carts)}}</td>
                        <td align="right">{{number_format($total_ipd_cancel_service_amount)}}.00</td>
                    </tr>
                    <tr>
                        <td align="right"><strong>Total</strong></td>
                        <td align="center"><strong>{{count($opd_cancel_service_carts) + count($ipd_cancel_service_carts)}}</strong></td>
                        <td align="right"><strong>{{number_format($total_opd_cancel_service_amount + $total_ipd_cancel_service_amount)}}.00</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="row">
    <!--  pharmacy stock details (on MRP)	 -->
    <?php
        ##########  get pharmacy current stock
        $ph_grn_batchs = DB::table('ph_grn_batches')->select('mrp','loose_qty','unit')->where('loose_qty','>',0)->get();
        foreach($ph_grn_batchs as $ph_grn_batch)
        {
            $ph_grn_batch_pack_qty = $ph_grn_batch->loose_qty / $ph_grn_batch->unit;
            $ph_grn_batch_mrp = $ph_grn_batch_pack_qty * $ph_grn_batch->mrp;
            $total_ph_grn_batch_mrp += $ph_grn_batch_mrp;
        }
        ##########  get intra store current stock
        $ph_intra_store_batchs = DB::table('ph_intra_store_batch_stocks')->select('mrp','loose_qty','unit')->where('loose_qty','>',0)->get();
        foreach($ph_intra_store_batchs as $ph_intra_store_batch)
        {
            $ph_intra_store_batch_pack_qty = $ph_intra_store_batch->loose_qty / $ph_intra_store_batch->unit;
            $ph_intra_store_batch_mrp = $ph_intra_store_batch_pack_qty * $ph_intra_store_batch->mrp;
            $total_ph_intra_store_batch_mrp += $ph_intra_store_batch_mrp;
        }
        ##########  get intra store current stock
        $ph_grn_purchase_carts = DB::table('ph_grn_purchase_carts')->select('item_tax_amt','item_amount')->whereBetween('created_at',[$from_date,$to_date])->get();
        foreach($ph_grn_purchase_carts as $ph_grn_purchase_cart)
        {
            $total_ph_grn_pruchase_mrp = $ph_grn_purchase_cart->item_amount;
        }
    ?>
    <div class="col-md-6">
        <div class="column">
            <h5 class="heading"><strong >pharmacy stock details (on MRP)</strong></h5>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Pharmacy Stock</th>
                        <th scope="col">intra store stock</th>
                        <th scope="col">Pharmacy Purchage </th>
                        <th scope="col">Pharmacy Expiry </th>
                        <th scope="col">intrastore expiry </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td align="right"><strong>{{number_format($total_ph_grn_batch_mrp,2)}}</strong></td>
                        <td align="right"><strong>{{number_format($total_ph_intra_store_batch_mrp,2)}}</strong></td>
                        <td align="right"><strong>{{number_format($total_ph_grn_pruchase_mrp,2)}}</strong></td>
                        <td align="right"><strong>0.00</strong></td>
                        <td align="right"><strong>0.00</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
</div>
<div class="row">
    <!-- Transport -->
    <!-- <div class="col-md-6">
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
    </div> -->
    <!-- Biomedical -->
    <!-- <div class="col-md-6">
        <div class="column">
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
        </div>
    </div> -->
</div>