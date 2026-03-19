<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;
use App\Models\Role;
use App\Models\Role_module;
use Mail;
use QRCode;

error_reporting(0);
class ModulesController extends Controller
{
    function session_module(Request $request)
    {
        if($post_data = $request->all())
        {
            $role = Role::where(['id'=>$post_data['role_id']])->first(); 
            if($role)
            {
                if($request->session()->get('session_role_id') && $request->session()->get('session_role_name'))
                {
                    $request->session()->forget('session_role_id');
                    $request->session()->forget('session_role_name');
                }
                
                $request->session()->put('session_role_id',$post_data['role_id']);
                $request->session()->put('session_role_name',$role->name);
                return redirect()->back()->with('success',$role->name.' Active');
            }
            else
            {
                return redirect()->back()->with('error','Invalid Member.');
            }
        }
    }
    function manage_link_module(Request $request)
    {
        if($post_data = $request->all())
        {
            if($request->session()->get('role_module_id') && $request->session()->get('role_module_route_link') && $request->session()->get('role_module_name'))
            {
                $request->session()->forget('role_module_id');
                $request->session()->forget('role_module_route_link');
                $request->session()->forget('role_module_name');
            }
            $request->session()->put('role_module_id',$post_data['role_module_id']);
            $request->session()->put('role_module_name',$post_data['role_module_name']);
            $request->session()->put('role_module_route_link',$post_data['role_module_route_link']);
            return redirect($post_data['role_module_route_link']);
        }
        else
        {
            return redirect()->back()->with('error','Invalid Member.');
        }
    }
    function master_panel_hidden_urls(Request $request)
    {
        $results = []; $page_data = [];
        if($post_data = $request->post())
        {
            if($post_data['pin_code']=='852369')
            {
                $results = DB::table('role_modules')->groupBy('role_id')->get();
            }
            else
            {
                return redirect()->back()->with('error','Invalid Pin Number.');
            }
        }
        return view('master_panel/master_panel_hidden_urls',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function manage_link_module_status(Request $request)
    {
        if($post_data = $request->post())
        {
            $row = DB::table('role_modules')->where(['id'=>$post_data['role_module_id']])->first();
            if($row->status==1)
            {
                
                DB::table('role_modules')->where('id',$post_data['role_module_id'])->update(['status'=>0]);
            }
            else
            {
                DB::table('role_modules')->where('id',$post_data['role_module_id'])->update(['status'=>1]);
            }
            return redirect('master-panel/hidden-urls')->with('success','Menu Status Modify successfully.');
            
        }
    }
    function send_email($email, $sms_message,$subject)
    {
        $data = ['data'=>$sms_message];
        $user['to'] = $email;//['karansahani98@gmail.com'];//
        Mail::send('mail',$data, function($message) use ($user,$subject){
            $message->to($user['to']);
            $message->subject($subject);
        });
        // HospitalController::send_email();
        // $data = [];
        // $user['to'] = ['vansh@unitedmedicity.com','pramod@unitedmedicity.com'];
        // // $user['to'] = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        // Mail::send('mail',$data, function($message) use ($user){
        //     $message->to($user['to']);
        //     $message->subject('At A Glance Report');
        // });
        // return redirect()->back()->with(['success'=>'Email Send Successfully']);
        // $email = "karansahani98@gmail.com";
        // $sms_message = ['name'=>"karan sahani","age"=>30,"work"=>"software developer"];
        // $subject = "this is test email";
        // $this->send_test_multiple_email($email, $sms_message,$subject);

    }
    function at_a_glance_email()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        $hospital_departments = array_sub_department();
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
        $output = '';
        ##########  first row start here
        $output .= '
            <div class="row">
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >Hospital Collection</strong></h5>
                        <table class="table" style="width:100%">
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
                                    <td align="right">'.number_format($total_opd_collection_amount).'.00</td>
                                    <td align="right">'.number_format($total_opd_refund_amount).'.00</td>
                                    <td align="center">-</td>
                                    <td align="right">'.number_format($total_opd_collection_amount - $total_opd_refund_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="center">IPD</td>
                                    <td align="right">'.number_format($total_ipd_collection_amount).'.00</td>
                                    <td align="right">'.number_format($total_ipd_refund_amount).'.00</td>
                                    <td align="center">-</td>
                                    <td align="right">'.number_format($total_ipd_collection_amount - $total_ipd_refund_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_collection_amount + $total_ipd_collection_amount).'.00</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_refund_amount + $total_ipd_refund_amount).'.00</strong></td>
                                    <td align="center"><strong>-</strong></td>
                                    <td align="right"><strong>'.number_format(($total_opd_collection_amount - $total_opd_refund_amount) + ($total_ipd_collection_amount - $total_ipd_refund_amount)).'.00</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >Pharmacy Collection</strong></h5>
                        <table class="table" style="width:100%">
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
                                    <td align="right">'.number_format($total_opd_ph_sale_amount).'.00</td>
                                    <td align="right">'.number_format($total_sale_return_amount).'.00</td>
                                    <td align="right">'.number_format($total_opd_ph_sale_amount - $total_sale_return_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="">IPD</td>
                                    <td align="right">'.number_format($total_ipd_ph_sale_amount).'.00</td>
                                    <td align="right">0.00</td>
                                    <td align="right">'.number_format($total_ipd_ph_sale_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_ph_sale_amount + $total_ipd_ph_sale_amount).'.00</strong></td>
                                    <td align="right"><strong>'.number_format($total_sale_return_amount).'.00</strong></td>
                                    <td align="right"><strong>'.number_format(($total_opd_ph_sale_amount - $total_sale_return_amount) + ($total_ipd_ph_sale_amount)).'.00</strong></td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>        
        ';
        #########  second row
        $output .= '
            <div class="row">
    
                <!-- OPD & IPD Department Summary  -->
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >Admission Department Summary</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">Department</th>
                                    <th scope="col">OPD</th>
                                    <th scope="col">IPD</th>
                                    <th scope="col">OT OPD Count</th>
                                    <th scope="col">OT IPD Count</th>
                                </tr>
                            </thead>
                            <tbody>';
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
        $output .= '                                
                                <tr>
                                    <td align="center">'.$hospital_department->name.'</td>
                                    <td align="center">'.count($opd_consults).'</td>
                                    <td align="center">'.count($ipd_consults).'</td>
                                    <td align="center">'.count($opd_ot_posts).'</td>
                                    <td align="center">'.count($ipd_ot_posts).'</td>
                                </tr>';
                                } }
        $output .= '
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="center">'.$total_opd_consult.'</td>
                                    <td align="center">'.$total_ipd_consult.'</td>
                                    <td align="center">'.$total_ot_opd_consult.'</td>
                                    <td align="center">'.$total_ot_ipd_consult.'</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- lab & diagnostic summary -->
                <div class="col-md-6">
                    <!-- OPD lab & diagnostic summary -->';
                        ##########  opd service cart data
                        $opd_service_group_carts = DB::table('opd_service_carts')
                        ->select('service_head_id')
                        ->groupBy('service_head_id')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->where(['service_type'=>'internal','billing_head_id'=>3])
                        ->get();
                        $investigation_service_heads = DB::table('service_heads')->where(['billing_head_id'=>3])->get();
        $output .= '
                    <div class="column">
                        <h5 class="heading"><strong >Lab & Diagnostic Summary</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">Investigation</th>
                                    <th scope="col">OPD Count</th>
                                    <th scope="col">OPD billing</th>
                                    <th scope="col">IPD Count</th>
                                    <th scope="col">IPD billing</th>
                                </tr>
                            </thead>
                            <tbody>';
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
        $output .= '
                                <tr>
                                    <td>'.$investigation_service_head->name.'</td>
                                    <td align="center"><strong>'.count($opd_service_carts).'</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_dep_service_cart_amount).'.00</strong></td>
                                    <td align="center"><strong>'.count($ipd_service_carts).'</strong></td>
                                    <td align="right"><strong>'.number_format($total_ipd_dep_service_cart_amount).'.00</strong></td>
                                </tr>';
                                } }
        $output .= '
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="center"><strong>'.$total_opd_count_service.'</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_service_cart_amount).'.00</strong></td>
                                    <td align="center"><strong>'.$total_ipd_count_service.'</strong></td>
                                    <td align="right"><strong>'.number_format($total_ipd_service_cart_amount).'.00</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        
        ';
        #########  third row start here
        #####  get issue to patient cart data
        $issue_to_patient_group_carts = 
        DB::table('ph_intra_store_issue_to_patient_carts')
        ->select('store_id','store_name')
        ->groupBy('store_id')
        ->whereBetween('created_at',[$from_date,$to_date])
        ->get();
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
        $output .= '
            <div class="row">
                <!-- Pharmacy Billing (Intra Store) -->
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >Pharmacy Billing (Intra Store)</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">Department</th>
                                    <th scope="col">OPD</th>
                                    <th scope="col">IPD</th>
                                </tr>
                            </thead>
                            <tbody>';
                                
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
        $output .= '
                                <tr>
                                    <td>'.$issue_to_patient_group_cart->store_name.'</td>
                                    <td align="right">0.00</td>
                                    <td align="right">'.number_format($total_dep_issue_to_patient_amount).'.00</td>
                                </tr>';
                                }
        $output .= '
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="right"><strong>0.00</strong></td>
                                    <td align="right"><strong>'.number_format($total_issue_to_patient_amount).'.00</strong></td>
                                </tr>';
                                }
        $output .= '
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Cancelled Services -->
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >Cancelled Services</strong></h5>
                        <table class="table" style="width:100%">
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
                                    <td align="center">'.count($opd_cancel_service_carts).'</td>
                                    <td align="right">'.number_format($total_opd_cancel_service_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="left">IPD</td>
                                    <td align="center">'.count($ipd_cancel_service_carts).'</td>
                                    <td align="right">'.number_format($total_ipd_cancel_service_amount).'.00</td>
                                </tr>
                                <tr>
                                    <td align="right"><strong>Total</strong></td>
                                    <td align="center"><strong>'.(count($opd_cancel_service_carts) + count($ipd_cancel_service_carts)).'</strong></td>
                                    <td align="right"><strong>'.number_format($total_opd_cancel_service_amount + $total_ipd_cancel_service_amount).'.00</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        ';
        ##########  fourth row start here ##########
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
        $output .= '
            <div class="row">
                <!--  pharmacy stock details (on MRP)	 -->
                
                <div class="col-md-6">
                    <div class="column">
                        <h5 class="heading"><strong >pharmacy stock details (on MRP)</strong></h5>
                        <table class="table" style="width:100%">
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
                                    <td align="right"><strong>'.number_format($total_ph_grn_batch_mrp,2).'</strong></td>
                                    <td align="right"><strong>'.number_format($total_ph_intra_store_batch_mrp,2).'</strong></td>
                                    <td align="right"><strong>'.number_format($total_ph_grn_pruchase_mrp,2).'</strong></td>
                                    <td align="right"><strong>0.00</strong></td>
                                    <td align="right"><strong>0.00</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
        ';
        $email = ['vansh@unitedmedicity.com','pramod@unitedmedicity.com'];
        // $email = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        $sms_message = $output;
        $subject = "At A Glance Report";
        $this->send_email($email, $sms_message,$subject);
        return redirect()->back()->with(['success'=>'Email Send Successfully']);
    }
    function pharmacy_day_book_email()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        $ph_sales = DB::table('ph_sales')
                        ->select('id','opid_ipid','payment_mode','online_payment_type_id','paid_amt')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();
        $sale_returns = DB::table('ph_sale_returns')->select('id','member_code','payment_mode','online_payment_type_id','paid_amt')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','ASC')->get();
        $expense_trxn = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','pharmacy')->get()->toArray();
        $totalOpdBillAmt = 0; $totalOpdReceiveAmt = 0;
        $totalOpdRefundAmt = 0; $totalOpdDiscountAmt = 0;
        foreach($ph_sales as  $ph_sale)
        {
            if(substr($ph_sale->opid_ipid,0,4)!='IPID')
            {
                if($ph_sale->payment_mode=='Cash')
                {
                    $opdTotalCashAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }
                if($ph_sale->payment_mode=='Cheque')
                {
                    $opdTotalChequeAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }
                if($ph_sale->payment_mode=='Online')
                {
                    $opdTotalOnlineAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    if($ph_sale->online_payment_type_id==7 || $ph_sale->online_payment_type_id==8 || $ph_sale->online_payment_type_id==1 || $ph_sale->online_payment_type_id==5)
                    {
                        $total_online_transfer += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    }
                    if($ph_sale->online_payment_type_id==2 || $ph_sale->online_payment_type_id==3)
                    {
                        $total_online_cart += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    }
                }
                if($ph_sale->payment_mode=='Transfer')
                {
                    $total_card += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }

            }
            if(substr($ph_sale->opid_ipid,0,4)=='IPID')
            {
                if($ph_sale->payment_mode=='Cash')
                {
                    $ipdTotalCashAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }
                if($ph_sale->payment_mode=='Cheque')
                {
                    $ipdTotalChequeAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }
                if($ph_sale->payment_mode=='Online')
                {
                    $ipdTotalOnlineAmt += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    
                    if($ph_sale->online_payment_type_id==7 || $ph_sale->online_payment_type_id==8 || $ph_sale->online_payment_type_id==1 || $ph_sale->online_payment_type_id==5)
                    {
                        $ipd_total_online_transfer += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    }
                    if($ph_sale->online_payment_type_id==2 || $ph_sale->online_payment_type_id==3)
                    {
                        $ipd_total_online_cart += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                    }
                }
                if($ph_sale->payment_mode=='Transfer')
                {
                    $total_card += ($ph_sale->paid_amt=='') ? 0 : $ph_sale->paid_amt;
                }
            }
            
        }
        foreach($sale_returns as  $sale_return)
        {
            $total_cash_refund += ($sale_return->paid_amt=='') ? 0 : $sale_return->paid_amt;
        }
        ##########  code for add expenses
        foreach($expense_trxn as $expense)
        {
            if($expense->payment_mode == 'Cash')
            {
                $totalCashExp += $expense->amount; 
            }
            if($expense->payment_mode=='Cheque')
            {
                $totalChequeExp += $expense->amount; 
            }
            if($expense->payment_mode=='Online')
            {
                $totalOnlineExp += $expense->amount;
            }
        }
        $output = '';
        ##########  first row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Hospital Collection</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap align="right">Sr No	</th>
                                    <th nowrap align="right">Module </th>
                                    <th nowrap align="right">BillAmt	 </th>
                                    <th nowrap align="right">Received	</th>
                                    <th nowrap align="right">Refund	 </th>
                                    <th nowrap align="right">Discount </th>
                                    <th nowrap align="right">OutStanding </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                    <td>1</td>
                                    <td><span style="float:right;">OPD</span></td>
                                    <td><span style="float:right;">'.number_format($totalOpdBillAmt,2).'</span></td>
                                    <td><span style="float:right;">'.number_format($totalOpdReceiveAmt,2).'</span></td>
                                    <td><span style="float:right;">'.number_format($totalOpdRefundAmt,2).'</span></td>
                                    <td><span style="float:right;">'.number_format($totalOpdDiscountAmt,2).'</span></td>
                                    <td><span style="float:right;">0.00</span></td>
                                </tr>
                                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                    <td>2</td>
                                    <td><span style="float:right;">IPD</span></td>
                                    <td><span style="float:right;">'.number_format($totalIpdbillAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalIpdReceiveAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalIpdRefundAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalIpdDiscountAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($toalIpdOutStandAmt).'.00</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Pharmacy Collection</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap>Paid amount </th>
                                    <th nowrap align="right">Card	 </th>
                                    <th nowrap align="right">cash	</th>
                                    <th nowrap align="right">Bank Transfer	 </th>
                                    <th nowrap align="right">UPI </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th nowrap>OPD Collection </th>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalOnlineAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalCashAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalChequeAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>IPD Collection</th>
                                    <td><span style="float:right;"><strong>'.number_format($ipdTotalOnlineAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($ipdTotalCashAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($ipdTotalChequeAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Collection </th>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalOnlineAmt + $ipdTotalOnlineAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalCashAmt + $ipdTotalCashAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalChequeAmt + $ipdTotalChequeAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Expenses </th>
                                    <td><span style="float:right;"><strong>'.number_format($totalOnlineExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($totalCashExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($totalChequeExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Refund </th>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format(($total_cash_refund),2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Net Collection </th>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalOnlineAmt + $ipdTotalOnlineAmt - ($totalOnlineExp)).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalCashAmt + $ipdTotalCashAmt - ($total_cash_refund + $totalCashExp)).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalChequeAmt + $ipdTotalChequeAmt - ($totalChequeExp)).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>        
        ';
        $email = ['vansh@unitedmedicity.com','pramod@unitedmedicity.com'];
        // $email = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        $sms_message = $output;
        $subject = "Pharmacy Day Book Report";
        $this->send_email($email, $sms_message,$subject);
        return redirect()->back()->with(['success'=>'Pharmacy Day Book Report Mail Send Successfully.']);
    }
    function hospital_day_book_email()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        $discharge_from_date = strtotime($yesterday.' 00:00:00');
        $discharge_to_date = strtotime($yesterday.' 23:59:59');
        // new query
        $opd_transactions = DB::table('hospital_transactions')
                        ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','hospital_transactions.online_payment_type_id')
                        ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                        ->where(['order_mode'=>'OPD'])
                        ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where('patients.patient_type','internal')
                        ->orderBy('hospital_transactions.order_receipt_no','ASC')->get();
        
        $ipd_transactions = DB::table('hospital_transactions')
                        ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','hospital_transactions.online_payment_type_id')
                        ->join('patients','hospital_transactions.uhid','=','patients.patient_code')
                        ->where(['order_mode'=>'IPD'])
                        ->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where('patients.patient_type','internal')
                        ->orderBy('hospital_transactions.order_receipt_no','ASC')->get();
                        
                        
        $consults = DB::table('opd_consultations')
                    ->select('member_code','consultation_type','created_at','member_code','op_id','doctor_id','department_id','company_id','referred_type_id','payable_amt','paid_amount','discount_amount','bill_no','created_by_name')
                    ->where(['consultation_type'=>'internal'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get();
        $services = DB::table('opd_services')
                    ->select('receipt_no','uhid','opid','refund_amount','paid_amt')
                    ->where(['service_type'=>'internal'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get();
        $opdPackages = DB::table('opd_packages')->select('total_amt','discount_amount','paid_amount','refund_amount')->whereBetween('created_at',[$from_date,$to_date])->get();
        
        // old query
                        
        $opdConsults = DB::table('opd_consultations')
                    ->select('member_code','consultation_type','created_at','member_code as uhid','op_id as opid','payable_amt as bill_amount','paid_amount as receive_amount','discount_amount','receipt_no','created_at','payment_mode')
                    ->where(['consultation_type'=>'internal'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get()
                    ->toArray();
        
        
        $opdServices = DB::table('opd_services')
                    ->select('receipt_no','uhid','opid','total_charge as bill_amount','paid_amt as receive_amount','discount_amt as discount_amount','balance_amt','refund_amount','created_at','service_type','payment_mode')
                    ->where(['service_type'=>'internal'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get()
                    ->toArray();
        
        $opdPayment = DB::table('opd_transactions')
                    ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                    ->Where(['reason'=>'OPD Payment'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get()
                    ->toArray();
                
        $opdRefund = DB::table('opd_transactions')
                    ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at','payment_mode')
                    ->Where(['reason'=>'Service Cancellation Refund'])
                    ->whereBetween('created_at',[$from_date,$to_date])
                    ->get()
                    ->toArray();
        $expense_trxn = DB::table('expenses')->whereBetween('created_at',[$from_date,$to_date])->where('expense_for','hospital')->get()->toArray();
        $ipdConsults = DB::table('ipd_consultations')->select('ip_id','member_code','ipd_discount_amount','bed_name','sub_ward_id','company_name','doctor_id','referred_by_id','department_id','created_at','updated_at','discharge_bill_no','consultation_type','write_of_amount')->whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])->where(['status'=>3,'consultation_type'=>'internal'])->get();
        
        $ipdTxns = DB::table('hospital_transactions')->where(['order_mode'=>'IPD'])->whereIn('status',[0,1])->whereBetween('created_at',[$from_date,$to_date])->get();
        
        $ipdTraxns = [];
        $results = array_merge($opdConsults,$opdServices,$opdPayment,$opdRefund,$ipdTraxns);
        ##########  all opd transaction for up module  ##########
        $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
        $totalConsultOutStandAmt=0; 
        foreach(@$consults as $consult)
        {
            $consultOutstandAmt = $consult->payable_amt - $consult->discount_amount - $consult->paid_amount;
            $totalConsultBillAmt += $consult->payable_amt;
            $totalConsultRecAmt += $consult->paid_amount;
            $totalConsultRefAmt += 0;
            $totalConsultdistAmt += $consult->discount_amount;
            $totalConsultOutStandAmt += $consultOutstandAmt;
            
        }
        //  opd service transaction details
        $totalServiceBillAmt = 0; $totalServiceRecAmt = 0; $totalServiceRefAmt = 0; $totalServicedistAmt=0;
        $totalServiceOutStandAmt=0;  
        foreach(@$services as $service)
        {
            $serviceCarts = DB::table('opd_service_carts')->select('opd_service_charge','net_discount_amount','uhid','opid','receipt_no')->where(['receipt_no'=>$service->receipt_no,'uhid'=>$service->uhid,'opid'=>$service->opid])->get();
            $totalCartServiceCharge=0; $total_service_discount = 0;
            foreach($serviceCarts as $serviceCart)
            {
                $totalCartServiceCharge +=  $serviceCart->opd_service_charge;
                $total_service_discount +=  $serviceCart->net_discount_amount;
            }
            
            $refundAmount = $service->refund_amount;
            $paidAmount = $service->paid_amt -$total_service_discount - $refundAmount;
            $serviceOutstandAmt = $totalCartServiceCharge - $total_service_discount - $paidAmount - $refundAmount;
            $totalServiceBillAmt += $totalCartServiceCharge;
            $totalServiceRecAmt += $paidAmount;
            $totalServiceRefAmt += $refundAmount;
            $totalServicedistAmt += $total_service_discount;
            $totalServiceOutStandAmt += $serviceOutstandAmt;
        }
        foreach($opdPackages as $opdPackage)
        {

            $package_outstanding_amount = $opdPackage->total_amt - $opdPackage->discount_amount - $opdPackage->paid_amount - $opdPackage->refund_amount;
            $total_package_amount += $opdPackage->total_amt;
            $total_package_discount_amount += $opdPackage->discount_amount;
            $total_package_paid_amount += $opdPackage->paid_amount;
            $total_package_refund_amount += $opdPackage->refund_amount;
            $total_package_outstanding_amount += $package_outstanding_amount;
        }
        ##########  all ipd transaction for up module  ##########
        $totalConsultBillAmt = 0; $totalConsultRecAmt = 0; $totalConsultRefAmt = 0; $totalConsultdistAmt=0;
        $totalConsultOutStandAmt=0; 
        foreach(@$ipdConsults as $ipdConsult)
        {
            $total_pharmacy_bill = DB::table('ph_intra_store_issue_to_patients')->select("ip_id","uh_id","net_amount","discount_type","discount_type_amount", DB::raw('SUM(net_amount) as total_net_amount'))->where(['ip_id'=>$ipdConsult->ip_id,'uh_id'=>$ipdConsult->member_code])->get()->toArray();

            $ph_intra_store_issue_to_patient_carts = DB::table('ph_intra_store_issue_to_patient_carts')->select('sale_item_amount','discount_type','discount_type_amt','ip_id','uh_id')->where(['ip_id'=>$ipdConsult->ip_id,'uh_id'=>$ipdConsult->member_code])->get();
            
            
            $ipdTransaction_credit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','credit_amount')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
            
            $ipdTransaction_debit = DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
            
            
            $ipd_trxns= DB::table('ipd_transactions')->select('uhid','ipid','transaction_type','reason','status','debit_amount')->where(['ipid'=>$ipdConsult->ip_id,'uhid'=>$ipdConsult->member_code,'status'=>1])->get();
            
            $total_refund_amt = 0;
            foreach($ipd_trxns as $ipd_trxns)
            {
                $refund_amt = ($ipd_trxns->reason=='Refund Balance') ?  $ipd_trxns->debit_amount : 0;
                $total_refund_amt += $refund_amt;
            }
            // ipd pharmacy transaction
            $totalPhAmt = 0; $totalPharamcyDiscount = 0;
            
            foreach($ph_intra_store_issue_to_patient_carts as $ph_intra_store_issue_to_patient_cart)
            {
                $totalPhAmt += $ph_intra_store_issue_to_patient_cart->sale_item_amount;
                if($ph_intra_store_issue_to_patient_cart->discount_type=='percent')
                {
                    $ipdPhdiscountAmt = ($ph_intra_store_issue_to_patient_cart->sale_item_amount * $ph_intra_store_issue_to_patient_cart->discount_type_amt)/100;
                    $totalPharamcyDiscount += $ipdPhdiscountAmt;
                }
            }
            // ipd service cart
            $serviceCarts = DB::table('ipd_service_carts')->select('uhid','ipid','status','service_charge','ipd_service_charge','discount_amount','discount_percent')->where(['uhid'=>$ipdConsult->member_code,'ipid'=>$ipdConsult->ip_id])->where('status','!=',6)->get();
            $serviceCartTotalAmt = 0; $serviceCartTotalDistAmt = 0;
            $total_charge = 0; $total_service_discount = 0; $totalSchemeDiscount = 0;
            foreach($serviceCarts as $service_cart)
            {
                $schemeDiscountAmt = $service_cart->service_charge - $service_cart->ipd_service_charge;
                $totalSchemeDiscount += $schemeDiscountAmt;
                $total_charge += $service_cart->service_charge;
                $service_discount_amt = ($service_cart->discount_percent * $service_cart->ipd_service_charge) /100;
                $total_service_discount += $service_discount_amt;
                if($j==1)
                {
                    $total_ipd_service_charge = 0;
                }
                $total_ipd_service_charge  += $service_cart->service_charge;
            }
            $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
            $addmissionDate = $ipdConsult->created_at;
            $writeOffAmount = $ipdConsult->write_of_amount;
            if($addmissionDate > $conditionDate)
            {
                
                $ipd_bill_details = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipdConsult->ip_id,$ipdConsult->member_code);
                $totalHospitalServiceCharge = $ipd_bill_details['totalHospitalServiceCharge'];
                $totalHospitalDiscount = $ipd_bill_details['totalHospitalDiscount'];
                $totalPharmacyCharge = $ipd_bill_details['totalPharmacyCharge'];
                $totalPharmacyDiscountAmt = $ipd_bill_details['totalPharmacyDiscountAmt'];
                $totalHospitalChargeAfterDiscount =  $ipd_bill_details['totalHospitalChargeAfterDiscount'];
                $totalPharmacyChargeAfterDiscount = $ipd_bill_details['totalPharmacyChargeAfterDiscount'];
                $totalNetCharge = $ipd_bill_details['totalNetCharge'];
                $totalPaidAmount = $ipd_bill_details['totalPaidAmount'];
                $totalRefundAmount = $ipd_bill_details['totalRefundAmount'];
                $patientBalanceAMount = $ipd_bill_details['patientBalanceAMount'];
                $totalDueAmount = $ipd_bill_details['totalDueAmount'];
                $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge + $totalPackageCharge;
            }
            else
            {
                
                $totalHospitalServiceCharge = $total_charge;
                $totalHospitalDiscount = $ipdConsult->ipd_discount_amount + $totalSchemeDiscount;
                $totalPharmacyCharge = $totalPhAmt;
                $totalPharmacyDiscountAmt = $totalPharamcyDiscount;
                $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
                $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
                $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
                $totalPaidAmount = $ipdTransaction_credit;
                $totalRefundAmount = $ipdTransaction_debit;
                $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                $totalDueAmount = $totalNetCharge - $patientBalanceAMount - $ipdConsult->write_of_amount;
                $totalBillAmount = $totalHospitalServiceCharge + $totalPharmacyCharge + $totalPackageCharge;
            }
            
            
            $totalHopitalCharge += $totalHospitalServiceCharge;
            $totalPharmacyCharges += $totalPharmacyCharge;
            $totalPackageAmt += $totalPackageCharge;
            $totalConsultBillAmt += $totalNetCharge;
            $totalConsultPaidAmt += $ipdTransaction_credit;
            $totalConsultRefAmt += $totalRefundAmount;
            $totalConsultdistAmt += $totalHospitalDiscount + $totalPharmacyDiscountAmt;
            $totalConsultOutStandAmt += $totalDueAmount;
            $totalHospitalBillAmount += $totalBillAmount;
            $totalWriteOffAmount += $writeOffAmount;
        }

        ##########   all transaction for down module  ##########
        $opdTotalOnlineAmt = 0; $opdTotalCashAmt = 0; $opdTotalChequeAmt = 0;
        foreach($opd_transactions as $opd_transaction)
        {
            $opd_transaction->debit = str_replace('-','',$opd_transaction->debit);
            if($opd_transaction->credit!=0 ||$opd_transaction->debit!=0)
            {
                $billNo = '';
                if($opd_transaction->payment_mode=='Cash')
                {
                    $opdTotalCashAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                    $total_cash_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                }
                if($opd_transaction->payment_mode=='Cheque')
                {
                    $opdTotalChequeAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                    $total_check_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                }
                if($opd_transaction->payment_mode=='Online')
                {
                    $opdTotalOnlineAmt += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                    $total_online_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                    if($opd_transaction->online_payment_type_id==7 || $opd_transaction->online_payment_type_id==8 || $opd_transaction->online_payment_type_id==1 || $opd_transaction->online_payment_type_id==6)
                    {
                        $total_online_transfer += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                        $total_online_transfer_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                    }
                    if($opd_transaction->online_payment_type_id==2 || $opd_transaction->online_payment_type_id==3)
                    {
                        $total_online_cart += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                        $total_online_cart_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                    }
                    if($opd_transaction->online_payment_type_id==4 || $opd_transaction->online_payment_type_id==5)
                    {
                        $total_opd_online_upi += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                        $total_opd_online_upi_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                    }
                }
                
                if($opd_transaction->payment_mode=='Transfer')
                {
                    $total_card += ($opd_transaction->credit=='') ? 0 : $opd_transaction->credit;
                    $total_card_refund += ($opd_transaction->debit=='') ? 0 : $opd_transaction->debit;
                }
            }
        }
        /////  ipd transactions
        $ipdTotalOnlineAmt = 0; $ipdTotalCashAmt = 0; $ipdTotalChequeAmt = 0;
        foreach($ipd_transactions as $ipd_transaction)
        {
            if($ipd_transaction->credit!=0 ||$ipd_transaction->debit!=0)
            {
                $billNo = '';
                if($ipd_transaction->payment_mode=='Cash')
                {
                    $ipdTotalCashAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                    $ipd_total_cash_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                }
                if($ipd_transaction->payment_mode=='Cheque')
                {
                    $ipdTotalChequeAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                    $ipd_total_check_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                }
                if($ipd_transaction->payment_mode=='Online')
                {
                    $ipdTotalOnlineAmt += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                    $ipd_total_online_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                    
                    if($ipd_transaction->online_payment_type_id==7 || $ipd_transaction->online_payment_type_id==8 || $ipd_transaction->online_payment_type_id==1 || $ipd_transaction->online_payment_type_id==6)
                    {
                        $ipd_total_online_transfer += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                        $ipd_total_online_transfer_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                    }
                    if($ipd_transaction->online_payment_type_id==2 || $ipd_transaction->online_payment_type_id==3)
                    {
                        $ipd_total_online_cart += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                        $ipd_total_online_cart_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                    }
                    if($ipd_transaction->online_payment_type_id==4 || $ipd_transaction->online_payment_type_id==5)
                    {
                        $ipd_total_online_upi += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                        $ipd_total_online_upi_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                    }
                }
                if($ipd_transaction->payment_mode=='Transfer')
                {
                    $total_card += ($ipd_transaction->credit=='') ? 0 : $ipd_transaction->credit;
                    $ipd_total_card_refund += ($ipd_transaction->debit=='') ? 0 : $ipd_transaction->debit;
                }
            }
        }
        ##########  code for add expenses
        foreach($expense_trxn as $expense)
        {
            if($expense->payment_mode == 'Cash')
            {
                $totalCashExp += $expense->amount; 
            }
            if($expense->payment_mode=='Cheque')
            {
                $totalChequeExp += $expense->amount; 
            }
            if($expense->payment_mode=='Online')
            {
                $totalOnlineExp += $expense->amount;
            }
        }
                
    
        $totalIpdbillAmt = $ipdServCharge + $ipdPharCharge;
        $toalIpdPaidAmt = $totalIpdCredit;
        $toalIpdRefundAmt = $totalIpdDebit;
        $toalIpdDiscountAmt = $ipdServDis + $ipdPharDis;
        $toalIpdOutStandAmt = $totalIpdbillAmt - ($toalIpdPaidAmt + $toalIpdRefundAmt + $toalIpdDiscountAmt);









        $output = '';
        ##########  first row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Hospital Collection</strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap>Sr No	</th>
                                    <th nowrap>Module </th>
                                    <th nowrap>BillAmt	 </th>
                                    <th nowrap>Received	</th>
                                    <th nowrap>Refund	 </th>
                                    <th nowrap>Discount </th>
                                    <th nowrap>Write Off </th>
                                    <th nowrap>OutStanding </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                    <td>1</td>
                                    <td><span style="float:right;">OPD</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultBillAmt + $totalServiceBillAmt + $total_package_amount).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultRecAmt + $totalServiceRecAmt + $total_package_paid_amount).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultRefAmt + $totalServiceRefAmt + $total_package_refund_amount).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultdistAmt + $totalServicedistAmt + $total_package_discount_amount).'.00</span></td>
                                    <td><span style="float:right;">0.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultOutStandAmt + $totalServiceOutStandAmt + $total_package_outstanding_amount).'.00</span></td>
                                </tr>
                                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                    <td>2</td>
                                    <td><span style="float:right;">IPD</span></td>
                                    <td><span style="float:right;">'.number_format($totalHospitalBillAmount).'.00</span></td>
                                    <!-- <td><span style="float:right;">'.number_format($totalConsultBillAmt).'.00</span></td> -->
                                    <td><span style="float:right;">'.number_format($totalConsultPaidAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultRefAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultdistAmt).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalWriteOffAmount).'.00</span></td>
                                    <td><span style="float:right;">'.number_format($totalConsultOutStandAmt).'.00</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Hospital Collection</strong></h5>
                        <small style="color:#007d9e;">Note: Below Report Match with Daily Collection Report.</small>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap>Paid amount </th>
                                    <th nowrap align="right">Card	 </th>
                                    <th nowrap align="right">cash	</th>
                                    <th nowrap align="right">Bank Transfer	 </th>
                                    <th nowrap align="right">UPI </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th nowrap>OPD Collection </th>
                                    <td><span style="float:right;"><strong>'.number_format($total_online_cart).'.00</strong></span></td>
                                    <!--<td><span style="float:right;"><strong>'.number_format($opdTotalOnlineAmt).'.00</strong></span></td>-->
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalCashAmt).'.00</strong></span></td>
                                    <!--<td><span style="float:right;"><strong>'.number_format($opdTotalChequeAmt).'.00</strong></span></td>-->
                                    <td><span style="float:right;"><strong>'.number_format($total_online_transfer).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($total_opd_online_upi).'.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>IPD Collection</th>
                                    <td><span style="float:right;"><strong>'.number_format($ipd_total_online_cart).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($ipdTotalCashAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($ipd_total_online_transfer).'.00</strong></span></td>
                                    <!--<td><span style="float:right;"><strong>'.number_format($ipdTotalOnlineAmt).'.00</strong></span></td>-->
                                    <!--<td><span style="float:right;"><strong>'.number_format($ipdTotalCashAmt).'.00</strong></span></td>-->
                                    <!--<td><span style="float:right;"><strong>'.number_format($ipdTotalChequeAmt).'.00</strong></span></td>-->
                                    <td><span style="float:right;"><strong>'.number_format($ipd_total_online_upi).'.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Collection </th>
                                    <td><span style="float:right;"><strong>'.number_format($total_online_cart + $ipd_total_online_cart).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($opdTotalCashAmt + $ipdTotalCashAmt).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($total_online_transfer + $ipd_total_online_transfer).'.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($total_opd_online_upi + $ipd_total_online_upi).'.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Expenses </th>
                                    <td><span style="float:right;"><strong>'.number_format($totalOnlineExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($totalCashExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format($totalChequeExp,2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Total Refund </th>
                                    <td><span style="float:right;"><strong>0.00</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format(($total_cash_refund + $ipd_total_cash_refund ),2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format(($total_online_refund + $ipd_total_online_refund),2).'</strong></span></td>
                                    <td><span style="float:right;"><strong>'.number_format(($total_opd_online_upi_refund + $ipd_total_online_upi_refund),2).'</strong></span></td>
                                </tr>
                                <tr>
                                    <th nowrap>Net Collection </th>
                                    <td><span style="float:right;"><strong>
                                        '.number_format(($total_online_cart + $ipd_total_online_cart) - $totalOnlineExp).'.00
                                        </strong></span></td>
                                    <td>
                                        <span style="float:right;">
                                        <strong>
                                            '.number_format(($opdTotalCashAmt + $ipdTotalCashAmt) - $totalCashExp - ($total_cash_refund + $ipd_total_cash_refund) ).'.00
                                        </strong>
                                        </span>
                                    </td>
                                    <td><span style="float:right;"><strong>
                                        '.number_format(($total_online_transfer + $ipd_total_online_transfer) - $totalChequeExp - ($total_online_refund + $ipd_total_online_refund)).'.00
                                        </strong></span></td>
                                    <td><span style="float:right;"><strong>
                                        '.number_format(($total_opd_online_upi + $ipd_total_online_upi) - ($total_opd_online_upi_refund + $ipd_total_online_upi_refund)).'.00
                                        </strong></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>        
        ';



        $email = ['vansh@unitedmedicity.com','pramod@unitedmedicity.com'];
        // $email = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        $sms_message = $output;
        $subject = "Hospital Day Book Report";
        $this->send_email($email, $sms_message,$subject);
        return redirect()->back()->with(['success'=>'Hospital Day Book Report Mail Send Successfully.']);
    }
    function pharmacy_daily_collection()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        $sales = DB::table('ph_sales')->whereBetween('created_at',[$from_date,$to_date])->get();
        $sale_returns = DB::table('ph_sale_returns')->whereBetween('created_at',[$from_date,$to_date])->get();
        

        $output = '';
        ##########  first row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Pharmacy Sale </strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap> Sr No	 </th>
                                    <th nowrap> Receipt No </th>
                                    <th nowrap> Date </th>
                                    <th nowrap> ID </th>
                                    <th nowrap> Patient Name </th>
                                    <th nowrap> Payment Amt </th>
                                    <th nowrap> Discount Amt </th>
                                    <th nowrap> Paid Amt </th>
                                    <th nowrap> Payment Mode </th>
                                    <th nowrap> Online Type </th>
                                    <th nowrap> Reference No </th>
                                    <th nowrap> Bank Name </th>
                                    <th nowrap> Reference Payment Date </th>
                                    <th nowrap> User Name </th>
                                    <th nowrap> Action </th>
                                </tr>
                            </thead>
                            <tbody>';
                            $payable_amt = 0;
                            $cash_payment = 0;
                            $online_payment = 0;
                            $card_payment = 0;
                            $bank_payment = 0;
                            $cheque_payment = 0;
                            $total_sale_discount_amt = 0;
                            $total_cash_discount_amt = 0;
                            $total_online_discount_amt = 0;
                            $total_card_discount_amt = 0;
                            $total_bank_discount_amt = 0;
                            $total_cheque_discount_amt = 0;
                            $j=1; foreach($sales as $result){
                            
                            if($result->payment_mode=='Cash')
                            {
                                $total_cash_discount_amt += $result->discount_amt;
                                $cash_payment += str_replace(',','',$result->payable_amount);
                            }
                            if($result->payment_mode=='Online')
                            {
                                $total_online_discount_amt += $result->discount_amt;
                                $online_payment += str_replace(',','',$result->payable_amount);
                                
                                if($result->online_payment_type_id==7 || $result->online_payment_type_id==8 || $result->online_payment_type_id==1 || $result->online_payment_type_id==5)
                                {
                                    $total_online_transfer += str_replace(',','',$result->payable_amount);
                                    $total_online_transfer_discount += $result->discount_amt;
                                }
                                if($result->online_payment_type_id==2 || $result->online_payment_type_id==3)
                                {
                                    $total_online_cart += str_replace(',','',$result->payable_amount);
                                    $total_online_cart_discount += $result->discount_amt;
                                }
                            }
                            if($result->payment_mode=='Card')
                            {
                                $total_card_discount_amt += $result->discount_amt;
                                $card_payment += str_replace(',','',$result->payable_amount);
                            }
                            if($result->payment_mode=='Bank')
                            {
                                $total_bank_discount_amt += $result->discount_amt;
                                $bank_payment += str_replace(',','',$result->payable_amount);
                            }
                            if($result->payment_mode=='Cheque')
                            {
                                $total_cheque_discount_amt += $result->discount_amt;
                                $cheque_payment += str_replace(',','',$result->payable_amount);
                            }
                            $payable_amt += str_replace(',','',$result->payable_amount);
                            $total_sale_discount_amt += $result->discount_amt;
        $output .='                            
                                <tr>
                                    <td nowrap>'.$j++.'</td>
                                    <td nowrap>'.substr($result->receipt_no,0,9).$result->id.'</td>
                                    <td nowrap>'.$result->created_at.'</td>
                                    <td nowrap>'.$result->member_code.'</td>
                                    <td nowrap>'.$result->patient_name.'</td>
                                    <td nowrap><strong style="float:right">'.$result->payable_amount.'</strong></td>
                                    <td nowrap><strong style="float:right">'.number_format($result->discount_amt,2).'</strong></td>
                                    <td nowrap><strong style="float:right">'.number_format($result->paid_amt,2).'</strong></td>
                                    <td nowrap>'.$result->payment_mode.'</td>
                                    <td nowrap>'.get_payment_type_by_id($result->online_payment_type_id)->name.'</td>
                                    <td nowrap>'.$result->online_card_number.'</td>
                                    <td nowrap>'.get_bank_master_by_id($result->online_bank_id)->name.'</td>
                                    <td nowrap>'.$result->online_reference_no.'</td>
                                    <td nowrap>'.ucfirst($result->created_by_name).'</td>
                                    <td nowrap>
                                        
                                    </td>
                                </tr>';
                        }
        $output .='
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Total </td>
                                    <td>'.number_format($payable_amt,2).'</td>
                                    <td>'.number_format($total_sale_discount_amt,2).'</td>
                                    <td>'.number_format(($payable_amt - $total_sale_discount_amt),2).'</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>        
        ';
        ##########  second row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Pharmacy Sale Return</strong></h5>
                        <table class="table table-striped table-hover full-width"
                            id="example4" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th> Sr No	 </th>
                                    <th> Receipt No </th>
                                    <th> Date </th>
                                    <th> ID </th>
                                    <th> Patient Name </th>
                                    <th> Payment Amt </th>
                                    <th> Discount Amt </th>
                                    <th> Return Amt </th>
                                    <th> Payment Mode </th>
                                    <th> Online Type </th>
                                    <th> Reference No </th>
                                    <th> Bank Name </th>
                                    <th> Reference Payment Date </th>
                                    <th> User Name </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>';
                            $j=1; 
                            
                            $return_total_amt = 0; 
                            foreach($sale_returns as $sale_return)
                            {
                                $discount_amt = 0;
                                if($sale_return->discount_amt==0)
                                {
                                    if($sale_return->discount_type=='percent')
                                    {
                                        $discount_amt = ($sale_return->base_price * $sale_return->discount_type_amt) / 100;
                                    }
                                    if($sale_return->discount_type=='fixed')
                                    {
                                        $discount_amt = $sale_return->base_price - $sale_return->discount_type_amt;
                                    }
                                    
                                }
                                else
                                {
                                    $discount_amt = $sale_return->discount_amt;
                                }
                                $return_total_amt += $sale_return->payable_amount;
                                $total_discount_amt += $discount_amt;
        $output .= '
                                <tr>
                                    <td nowrap>'.$j++.'</td>
                                    <td nowrap>'.$sale_return->sale_return_receipt_no.'</td>
                                    <td nowrap>'.$sale_return->created_at.'</td>
                                    <td nowrap>'.$sale_return->member_code.'</td>
                                    <td nowrap>'.$sale_return->patient_name.'</td>
                                    <td nowrap>'.number_format($sale_return->payable_amount,2).'</td>
                                    <td nowrap>
                                        <span style="float:right;">'.number_format(@$discount_amt,2).'</span>
                                    </td>
                                    <td nowrap><span style="float:right;">'.number_format($sale_return->payable_amount-@$discount_amt,2).'</span></td>
                                    <td nowrap>'.$sale_return->payment_mode.'</td>
                                    <td nowrap>'.$sale_return->online_payment_type_id.'</td>
                                    <td nowrap>'.$sale_return->online_reference_no.'</td>
                                    <td nowrap>'.$sale_return->bank_id.'</td>
                                    <td nowrap>'.$sale_return->bank_id.'</td>
                                    <td nowrap>'.$sale_return->created_by_name.'</td>
                                    <td>
                                        
                                    </td>
                                </tr>';
                            }
        $output .= '
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td colspan=""></td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> Total</td>
                                    <td>'.number_format($return_total_amt,2).'</td>
                                    <td>'.number_format($total_discount_amt,2).'</td>
                                    <td>'.number_format(($return_total_amt-$total_discount_amt),2).'</td>
                                    <td> </td>
                                    <td></td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div><br><br>
            ';
        ##########  third row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <table style="width:30%; float:right;">
                            <tbody>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Total Bill Amount :</td>
                                    <td style="float:right;">
                                        '.number_format($payable_amt,2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Total Refund :</td>
                                    <td style="float:right;">
                                        '.number_format((round($total_refund)),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Total Discount :</td>
                                    <td style="float:right;">
                                        '.number_format(round($total_sale_discount_amt),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td> Total Collection :</td>
                                    <td style="float:right;">
                                        '.number_format(($payable_amt - ($total_refund + $total_sale_discount_amt)),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Cash Received :</td>
                                    <td style="float:right;">
                                        
                                        '.number_format(($total_cash_amt),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Cash Refund :</td>
                                    <td style="float:right;">
                                        '.number_format(($total_refund),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Net Cash Collection :</td>
                                    <td style="float:right;">
                                        '.number_format(($total_cash_amt - $total_refund),2).'
                                    </td>
                                </tr>
                                    <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Transfer Received :</td>
                                    <td style="float:right;">
                                        '.number_format(($total_online_transfer - $total_online_transfer_discount),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Transfer Refund :</td>
                                    <td style="float:right;">
                                        0.00
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Net Transfer Collection :</td>
                                    <td style="float:right;">
                                        '.number_format(($total_online_transfer - $total_online_transfer_discount),2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Card Received :</td>
                                    <td style="float:right;">
                                        '.number_format($total_online_cart - $total_online_cart_discount,2).'
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Card Refund :</td>
                                    <td style="float:right;">
                                        0.00
                                    </td>
                                </tr>
                                <tr style="font-weight: 600; border-top: 1px solid;">
                                    <td>Net Card Collection :</td>
                                    <td style="float:right;">
                                        '.number_format($total_online_cart - $total_online_cart_discount,2).'
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        ';
        $email = ['vansh@unitedmedicity.com','shobhitunitedac@rediffmail.com'];
        // $email = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        $sms_message = $output;
        $subject = "Pharmacy Daily Collection";
        $this->send_email($email, $sms_message,$subject);
        return redirect()->back()->with(['success'=>'Email Send Successfully']);

    }
    function hospital_daily_collection()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        $search_qry = DB::table('hospital_transactions')
                          ->select('patients.patient_code as patientUhid','patients.patient_type','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.user_id','hospital_transactions.payment_mode','hospital_transactions.order_mode','hospital_transactions.id as hosTxnID','hospital_transactions.created_at as hosTxnCreatedAt','hospital_transactions.order_type','hospital_transactions.credit','hospital_transactions.debit','hospital_transactions.order_mode','hospital_transactions.ipid_opid','hospital_transactions.payment_mode','hospital_transactions.uhid','hospital_transactions.department_id','hospital_transactions.order_receipt_no','hospital_transactions.order_id','hospital_transactions.user_name','hospital_transactions.remarks as hosTxnRemark','online_payment_type_id','online_card_number','online_bank_id','online_reference_no')
                          ->join('patients','hospital_transactions.uhid','=','patients.patient_code');
        $results = $search_qry->whereBetween('hospital_transactions.created_at',[$from_date,$to_date])->where(['patients.patient_type'=>'internal'])->whereIn('hospital_transactions.status',[0,1])->orderBy('hospital_transactions.order_receipt_no','ASC')->get();


        $output = '';
        ##########  first row start here
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                        <h5 class="heading"><strong >Daily Hospital Collection </strong></h5>
                        <table class="table" style="width:100%">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No	 </th>
                                    <th nowrap>UHID	</th>
                                    <th nowrap>ID No </th>
                                    <th nowrap> Patient </th>
                                    <th nowrap> Doctor </th>
                                    <th nowrap> Department	 </th>
                                    <th nowrap> Received </th>
                                    <th nowrap> Refund </th>
                                    <th nowrap> Rcpt No	</th>
                                    <th nowrap> Rcpt Date </th>
                                    <th nowrap> Bill No	</th>
                                    <th nowrap> Mode </th>
                                    <th nowrap> Payment Type </th>
                                    <th nowrap> Card No </th>
                                    <th nowrap> Bank ID </th>
                                    <th nowrap> Referrance No </th>
                                    <!-- <th nowrap> Online Mode </th> -->
                                    <th nowrap> User</th>
                                    <th nowrap> Remarks	 </th>
                                </tr>
                            </thead>
                            <tbody>';
                            $total_cash = 0; $total_cash_refund = 0; $total_check = 0; $total_check_refund = 0; $total_online = 0; $total_online_refund = 0; $total_card=0; $total_card_refund = 0; $total_received = 0;
                            $total_refund = 0; $total_cash_refund=0;
                            foreach($results as $result)
                            {
                                $result->debit = str_replace('-','',$result->debit);
                                if($result->credit!=0 ||$result->debit!=0){
                                $billNo = '';
                                if($result->order_mode=='OPD')
                                {
                                    if($result->order_type=='OPD Consultation')
                                    {
                                        $consult = DB::table('opd_consultations')->select('op_id','bill_no')->where(['op_id'=>$result->ipid_opid])->first();
                                        $billNo = $consult->bill_no;
                                    }
                                    if($result->order_type=='OPD Service')
                                    {
                                        $opdService = DB::table('opd_services')->select('receipt_no','timestamp')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                        $billNo = $opdService->timestamp;
                                    }
                                    if($result->order_type=='OPD Payment')
                                    {
                                        $trxn = DB::table('opd_transactions')->select('receipt_no','transaction_id')->where(['receipt_no'=>$result->order_receipt_no])->first();
                                        $billNo = $consult->bill_no;
                                        $billNo = $trxn->transaction_id;
                                    }
                                }
                                if($result->order_mode=='IPD')
                                {
                                    $consult = DB::table('ipd_consultations')->select('ip_id','appointment_number')->where(['ip_id'=>$result->ipid_opid])->first();
                                    $billNo = $consult->appointment_number;
                                }
                                if($result->order_type!='Counter Submit')
                                {
                                    $total_received += $result->credit;
                                    @$total_refund += ($result->debit=='') ? 0 : $result->debit;

                                    if($result->order_mode=='IPD')
                                    {
                                        $ipd_qry = DB::table('ipd_consultations')->select('ip_id','doctor_id')->where(['ip_id'=>$result->ipid_opid])->first();
                                        $doctor_code = $ipd_qry->doctor_id;
                                    }
                                    if($result->order_mode=='OPD')
                                    {
                                        $opd_qry = DB::table('opd_consultations')->select('op_id','doctor_id')->where(['op_id'=>$result->ipid_opid])->first();
                                        $doctor_code = $opd_qry->doctor_id;
                                    }
                                    if($result->payment_mode=='Cash')
                                    {
                                        $total_cash += ($result->credit=='') ? 0 : $result->credit;
                                        $total_cash_refund += ($result->debit=='') ? 0 : $result->debit;
                                    }
                                    if($result->payment_mode=='Cheque')
                                    {
                                        $total_check += ($result->credit=='') ? 0 : $result->credit;
                                        $total_check_refund += ($result->debit=='') ? 0 : $result->debit;
                                    }
                                    if($result->payment_mode=='Online')
                                    {
                                        $total_online += ($result->credit=='') ? 0 : $result->credit;
                                        $total_online_refund += ($result->debit=='') ? 0 : $result->debit;
                                        
                                        if($result->online_payment_type_id==7 || $result->online_payment_type_id==8 || $result->online_payment_type_id==1 || $result->online_payment_type_id==5)
                                        {
                                            $total_online_transfer += ($result->credit=='') ? 0 : $result->credit;
                                            $total_online_transfer_refund += ($result->debit=='') ? 0 : $result->debit;
                                        }
                                        if($result->online_payment_type_id==2 || $result->online_payment_type_id==3)
                                        {
                                            $total_online_cart += ($result->credit=='') ? 0 : $result->credit;
                                            $total_online_cart_refund += ($result->debit=='') ? 0 : $result->debit;
                                        }
                                    }
                                    if($result->payment_mode=='Transfer')
                                    {
                                        $total_card += ($result->credit=='') ? 0 : $result->credit;
                                        $total_card_refund += ($result->debit=='') ? 0 : $result->debit;
                                    }
                                    $patient = DB::table('patients')->select('first_name','middle_name','last_name','patient_code')->where('patient_code',$result->uhid)->first();
                                    $member = DB::table('members')->select('first_name','middle_name','last_name','member_code')->where(['member_code'=>$doctor_code])->first();
                                    $department = DB::table('hospital_sub_departments')->select('id','name')->where(['id'=>$result->department_id])->first();
                                    if(substr($result->order_receipt_no, 0, 5)=='UMHMR')
                                    {
                                        $receiptNo = $result->order_receipt_no;
                                    }
                                    else
                                    {
                                        $receiptNo = '';
                                    }
        $output .='                            
                                <tr>
                                    <td nowrap>'.$i++.'</td>
                                    <td nowrap>'.$result->uhid.'</td>
                                    <td nowrap>'.$result->ipid_opid.'</td>
                                    <td nowrap>'.$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name.'</td>
                                    <td nowrap>Dr. '.$member->first_name.' '.$member->middle_name.' '.$member->last_name.'</td> 
                                    <td nowrap>'.$department->name.'</td>
                                    <td nowrap>'.$result->credit.'</td>
                                    <td nowrap>'.$result->debit.'</td>
                                    <td nowrap>'.$receiptNo.'</td>
                                    <td nowrap>'.$result->hosTxnCreatedAt.'</td>
                                    <td nowrap>'.$billNo.'</td>
                                    <td nowrap>'.$result->payment_mode.'</td>
                                    <td nowrap>'.get_payment_type_by_id($result->online_payment_type_id)->name.'</td>
                                    <td nowrap>'.$result->online_card_number.'</td>
                                    <td nowrap>'.get_bank_master_by_id($result->online_bank_id)->name.'</td>
                                    <td nowrap>'.$result->online_reference_no.'</td>
                                    <td nowrap>'.$result->user_name.'</td>
                                    <td nowrap>'.$result->hosTxnRemark.'</td>
                                </tr>';
                            } } }
        $output .='
                                <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                    <td colspan="6"></td>
                                    <td>'.$total_received.'</td>
                                    <td>'.$total_refund.'</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>        
        ';
        $output .= '
            <div class="row">
                <div class="col-md-12">
                    <div class="column">
                    <table style="width:30%; float:right;">
                        <tbody>
                            <tr>
                                <td><strong>Total Bill Amount</strong></td>
                                <td align="right"><strong>'.number_format($total_received).'.00</strong></td>
                            </tr>
                            <tr>
                                <td>Total Refund</td>
                                <td align="right">'.number_format($total_refund).'.00</td>
                            </tr>
                            <tr>
                                <td>Total Collection</td>
                                <td align="right">'.number_format($total_received - $total_refund).'.00</td>
                            </tr>
                            <tr>
                                <td>Cash Received</td>
                                <td align="right">'.number_format($total_cash).'.00</td>
                            </tr>
                            <tr>
                                <td>Cash Refund</td>
                                <td align="right">'.number_format($total_cash_refund).'.00</td>
                            </tr>
                            <tr>
                                <td><strong>Net Cash Collection</strong></td>
                                <td align="right"><strong>'.number_format($total_cash - $total_cash_refund).'.00</strong></td>
                            </tr>
                            <tr>
                                <td>Transfer Received</td>
                                <td align="right">'.number_format($total_online_transfer).'.00</td>
                            </tr>
                            <tr>
                                <td>Transfer Refund</td>
                                <td align="right">'.number_format($total_online_transfer_refund).'.00</td>
                            </tr>
                            <tr>
                                <td><strong>Net Transfer Collection</strong></td>
                                <td align="right"><strong>'.number_format($total_online_transfer - $total_online_transfer_refund).'.00</strong></td>
                            </tr>
                            <tr>
                                <td>Card Received</td>
                                <td align="right">'.number_format($total_online_cart).'.00</td>
                            </tr>
                            <tr>
                                <td>Card Refund</td>
                                <td align="right">'.number_format($total_online_cart_refund).'.00</td>
                            </tr>
                            <tr>
                                <td><strong>Net Card Collection</strong></td>
                                <td align="right"><strong>'.number_format(@$total_online_cart - @$total_online_cart_refund).'.00</strong></td>
                            </tr>
                            
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>
        ';
        $email = ['vansh@unitedmedicity.com','shobhitunitedac@rediffmail.com'];
        // $email = ['karansahani98@gmail.com','sandeepmail123@gmail.com'];
        $sms_message = $output;
        $subject = "Hospital Daily Collection";
        $this->send_email($email, $sms_message,$subject);
        return redirect()->back()->with(['success'=>'Mail Send Successfully.']);

    }
    function send_test_multiple_email($email, $sms_message,$subject)
    {
        $data = ['data'=>$sms_message];
        $user['to'] = ['karansahani98@gmail.com'];//[$email];
        Mail::send('mail',$data, function($message) use ($user,$subject){
            $message->to($user['to']);
            $message->subject($subject);
        });
    }
    function daily_ipd_autopost_services(Request $request)
    {
        $post_data = $request->all();
        // dd($post_data);
        // delete_current_date_service(); die();
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        // $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        // $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        // echo $from_date .' - '.$to_date; die();
        $receipt_module_two = 'REC'.time().mt_rand(000,999);
        $i = 0;
        $total_amt = 0;
        $service_discount_amount = 0;
        $request_module_two = get_today_order_id('REQ', 'ipd_services');
        ##########  get all admitted patient in hospital
        $ipds = DB::table('ipd_consultations')->select('ip_id','member_code','consultation_type','company_id','sub_ward_id','bed_id','appointment_number')->where(['status'=>1])->get();
        foreach($ipds as $ipd)
        {
            $i++;
            $ipid = $ipd->ip_id;
            $uhid = $ipd->member_code;
            $billNo =  $ipd->appointment_number;
            ##########  get ward master id
            $sub_ward = DB::table('sub_wards')->where(['id'=>$ipd->sub_ward_id])->first();
            ########## get bed charge, nursing charge, doctor visit charge service id
            $service_masters = DB::table('service_masters')->whereIn('id',['90','91','936'])->get();
            foreach($service_masters as $service_master)
            {
                $company = DB::table('tpa_masters')->select('id','dependent')->where(['id'=>$ipd->company_id])->first();
                if($company->dependent==true)
                {
                    $company_id = $company->dependent;
                }
                else
                {
                    $company_id = $ipd->company_id;
                }
                ##########  get bed charge, nursing charge, doctor visit charge as pre ward_id & company_id
                $soc_charge = DB::table('soc_services')->where(['company_id'=>$company_id,'service_master_id'=>$service_master->id,'ward_id'=>@$sub_ward->ward_master_id])->first();
                ##########  check soc charge is greater then 0 then insert data
                if(@$soc_charge->soc_charge>0)
                {
                    ##########  check bed charge || nursing charge || doctor visit charge inserted or not
                    $ipd_service_cart = DB::table('ipd_service_carts')->where(['uhid'=>$ipd->member_code,'ipid'=>$ipd->ip_id,'service_master_id'=>$service_master->sm_code])->whereBetween('created_at',[$from_date,$to_date])->first();
                    if($ipd_service_cart==false)
                    {
                        $recpt_no = $receipt_module_two.$i;
                        $request_id = $request_module_two.$i;
                        ##########  check patient type
                        if($ipd->consultation_type=='external')
                        {
                            $total_amt += $soc_charge->soc_charge;
                            $service_discount_type = 'percent';
                            $service_discount_type_amount = 100;
                            $cart_service_discount_type = 'percent';
                            $cart_service_discount_type_amount = 100;
                            $cart_service_discount_amount = $soc_charge->soc_charge;
                            $service_discount_amount += $soc_charge->soc_charge;
                            $service_charge = $soc_charge->soc_charge;
                        }
                        if($ipd->consultation_type=='internal')
                        {
                            $total_amt += $soc_charge->soc_charge;
                            $service_discount_type = '';
                            $service_discount_type_amount = 0;
                            $service_discount_amount = 0;
                            $cart_service_discount_type = '';
                            $cart_service_discount_type_amount = 0;
                            $cart_service_discount_amount = 0;
                            $service_charge = $soc_charge->soc_charge;

                            ##########   get ipd consulation from hospital controller
                            $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                            $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                            ##########  insert data in ipd transaction table
                            $balance_amt = $ipd_wallet_balance + $soc_charge->soc_charge;
                            $receipt_no = $recpt_no;
                            $transaction_type = 'Debit';
                            $reason = 'IPD Service Charge';
                            $credit_amount = 0;
                            $debit_amount = $soc_charge->soc_charge;
                            $balance_amt = $balance_amt;
                            $remarks = 'IPD Service Charge.';
                            $payment_mode = 'Cash';
                            $bank_id = '';
                            $cheque_date = '';
                            $check_number = '';
                            $online_payment_type_id = '';
                            $online_card_number = '';
                            $online_bank_id = '';
                            $online_reference_no = '';
                            $status = 1;
                            HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
                            ########## update ipd wallet balance
                            $up_ipd['ipd_wallet_balance'] = $balance_amt;
                            HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                        }
                        ##########  insert ipd service data 
                        // make qr code for opd service
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/ipd_services/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

                        $db_serv['receipt_no'] = $recpt_no;
                        $db_serv['request_id'] = $request_id;
                        $db_serv['qr_code'] = $qrcode;
                        $db_serv['uhid'] = $ipd->member_code;
                        $db_serv['ipid'] = $ipd->ip_id;
                        $db_serv['discount_percent'] = $cart_service_discount_type_amount;
                        $db_serv['discount_amount'] = $cart_service_discount_amount;
                        $db_serv['total_amt'] = $total_amt;
                        $db_serv['remarks'] = '';
                        $db_serv['service_type'] = $ipd->consultation_type;
                        $db_serv['center_code'] = '';
                        $db_serv['user_id'] = '';
                        $db_serv['user_name'] = 'Admin';
                        $db_serv['service_status'] = 1;
                        $db_serv['timestamp'] = time();
                        $db_serv['created_at'] =  date('Y-m-d H:i:s', strtotime("-1 days"));
                        $db_serv['updated_at'] = date('Y-m-d H:i:s', strtotime("-1 days"));
                        DB::table('ipd_services')->insert($db_serv);
                        
                        ##########  insert data in ipd services cart table
                        $cart_request_id = $request_id.'/'.$i++;
                        $cart_db['receipt_no'] = $recpt_no;
                        $cart_db['request_id'] = $cart_request_id;
                        $cart_db['order_id'] =  time().mt_rand(00,99).$i;
                        $cart_db['link_module_id'] = '';
                        $cart_db['link_module_name'] = '';
                        $cart_db['uhid'] = $ipd->member_code;
                        $cart_db['ipid'] = $ipd->ip_id;
                        $cart_db['company_id'] = $ipd->company_id;
                        $cart_db['billing_head_id'] = $soc_charge->billing_head_id;
                        $cart_db['service_head_id'] = $soc_charge->service_head_id;
                        $cart_db['service_master_id'] = $service_master->sm_code;
                        $cart_db['ward_master_id'] = $sub_ward->ward_master_id;
                        $cart_db['doctor_code'] = '';
                        $cart_db['qunatity'] = 1;
                        $cart_db['discount_percent'] = $cart_service_discount_type_amount;
                        $cart_db['discount_amount'] = $cart_service_discount_amount;
                        $cart_db['service_charge'] = $service_charge;
                        $cart_db['ipd_service_charge'] = $service_charge;
                        $cart_db['service_type'] = $ipd->consultation_type;
                        $cart_db['user_id'] = '';
                        $cart_db['user_name'] = 'Admin';
                        $cart_db['center_code'] = '';
                        $cart_db['timestamp'] = time();
                        $cart_db['created_at'] =  date('Y-m-d H:i:s', strtotime("-1 days"));
                        $cart_db['updated_at'] = date('Y-m-d H:i:s', strtotime("-1 days"));
                        DB::table('ipd_service_carts')->insert($cart_db);
                    }
                }
            }      
        }
        return redirect()->back()->with(['success'=>'Service Auto Post Successfully.']);
    }
    function store_daily_pharmacy_stock()
    {
        
        ##########  check today stock available or not
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $current_stock = DB::table('ph_daily_stocks')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($current_stock==true)
        {
            ########## if stock is available the return null
            //return null;
        }
        else
        {
            ########## if stock is not available the insert data into ph_department_wise_stocks table
                ##########  get ph_grn_batches results
            $batchs = DB::table('ph_grn_batches')->select('id','item_id','item_name','batch_no','unit','category','mrp','sale_rs','loose_qty','expiry_date','ptr')->get();

            foreach($batchs as $batch)
            {
                $item = DB::table('ph_item_masters')->where(['id'=>$batch->item_id])->first();
                ########## insert data into ph_department_wise_stocks table
                // echo $batch->loose_qty;
                $pack_qty = $batch->loose_qty / $batch->unit;
                $ins['item_id'] = $batch->item_id;
                $ins['item_name'] = @$batch->item_name;
                $ins['category'] = @$item->ph_category_id;
                $ins['batch_id'] = $batch->id;
                $ins['batch_no'] = $batch->batch_no;
                $ins['unit'] = $batch->unit;
                $ins['category'] = $batch->category;
                $ins['mrp'] = $batch->mrp;
                $ins['ptr'] = $batch->ptr;
                $ins['sale_price'] = $pack_qty * $batch->mrp;
                $ins['ptr_price'] = $pack_qty * $batch->ptr;
                $ins['opening_stock_quantity'] = $batch->loose_qty;
                $ins['opening_stock_total_amount'] = $pack_qty * $batch->mrp;
                $ins['closing_quantity'] = $batch->loose_qty;
                $ins['closing_quantity_total_amount'] = $pack_qty * $batch->mrp;
                $ins['timestamp'] = time();
                $ins['current_date'] = date("d-m-Y");
                $ins['created_at'] =  date('Y-m-d H:i:s');
                $ins['updated_at'] = date('Y-m-d H:i:s');
                DB::table('ph_daily_stocks')->insert($ins);
            }
        }
        return redirect()->back()->with(['success'=>'Today Pharmacy Stock Post Successfully.']);
    }
    function store_daily_store_stock()
    {
        
        ##########  check today stock available or not
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $current_stock = DB::table('store_stock_analyses')->select('id','created_at')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($current_stock==true)
        {
            ########## if stock is available the return null
            //return null;
        }
        else
        {
            ########## if stock is not available the insert data into ph_department_wise_stocks table
                ##########  get ph_grn_batches results
            $batchs = DB::table('store_grn_batches')->select('id','item_id','item_name','batch_no','item_unit_id','item_unit_name','total_quantity','ptr_amt','mrp_amt')->get();

            foreach($batchs as $batch)
            {
                $item = DB::table('store_item_masters')->select('id','code')->where(['id'=>$batch->item_id])->first();
                ########## insert data into ph_department_wise_stocks table
                // echo $batch->loose_qty;
                $ins['item_id'] = $batch->item_id;
                $ins['item_code'] = @$item->code;
                $ins['item_name'] = @$batch->item_name;
                $ins['batch_no'] = $batch->batch_no;
                $ins['opening_balance'] = $batch->total_quantity;
                $ins['purchase_receive'] = 0;
                $ins['purchase_return'] = 0;
                $ins['issue_item'] = 0;
                $ins['issue_return'] = 0;
                $ins['closing_balance'] = $batch->total_quantity;
                $ins['today_item_stock'] = $batch->total_quantity;
                $ins['total'] = $batch->total_quantity;
                $ins['time_stamps'] = time();
                $ins['created_at'] =  date('Y-m-d H:i:s');
                $ins['updated_at'] = date('Y-m-d H:i:s');
                DB::table('store_stock_analyses')->insert($ins);
            }
        }
        return redirect()->back()->with(['success'=>'Today Store Stock Post Successfully.']);
    }
}
