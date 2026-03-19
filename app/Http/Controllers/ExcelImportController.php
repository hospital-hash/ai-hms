<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;


class ExcelImportController extends Controller
{
    ######################################################################
    ###############  controllers for pharmacy bulk upload  ###############
    ######################################################################
    function pharmacy_purchase_bulk_upload()
    {
        $i=0;
        $demoCarts = DB::table('demo_ph_grn_purchase_carts')->get();
        //dd($demoCarts);    //total item group by 2464
        $recipt_no = time().mt_rand(000,999);
        $grn_no = 'DCGR1668838972';
        $vendor_id = 1;
        $invoice_number = 'UNI'.mt_rand(0000000000,9999999999);
        foreach($demoCarts as $demoCart)
        {
            // check item is exist or not
            $item=DB::table('ph_item_masters')->where(['name'=>$demoCart->item_name])->first();
            $purchase_cart = DB::table('ph_grn_purchase_carts')->where(['item_name'=>$demoCart->item_name])->first();
            if($item==true)
            {
                // insert data in grn purchase cart table
                // $purchase_cart = DB::table('ph_grn_purchase_carts')->where(['item_name'=>$demoCart->item_name])->first();
                // if($purchase_cart==true)
                // {
                //     // insert batch item if item is dublicate
                //     // check item is availabe or in stock
                //     $batch = DB::table('ph_grn_batches')->where(['item_name'=>$purchase_cart->item_name,'batch_no'=>$purchase_cart->batch_no])->first();
                //     if($batch==true)
                //     {
                //         //echo $i++.' update data';
                //         // update data grn batch table
                //     }
                //     else
                //     {
                //         //echo $i++.' insert data';
                //         // insert data grn batch table
                //         $batchDB['item_id'] = @$purchase_cart->item_id;
                //         $batchDB['item_name'] = @$purchase_cart->item_name;
                //         $batchDB['batch_no'] = @$purchase_cart->batch_no;
                //         $batchDB['unit'] = @$purchase_cart->item_unit;
                //         $batchDB['category'] = @$purchase_cart->item_category;
                //         $batchDB['mrp'] = @$purchase_cart->item_mrp;
                //         $batchDB['sale_rs'] = @$purchase_cart->item_mrp;
                //         $batchDB['sys_qty'] = @$purchase_cart->item_grn_qty + $purchase_cart->item_fr_qty;
                //         $batchDB['loose_qty'] = @$purchase_cart->batch_loose_qty;
                //         $batchDB['expiry_date'] = @$purchase_cart->exp_date;
                //         $batchDB['ptr'] = @$purchase_cart->item_ptr;
                //         $batchDB['timestamp'] = time();
                //         $batchDB['created_at'] =  date('Y-m-d H:i:s');
                //         $batchDB['updated_at'] = date('Y-m-d H:i:s');
                //         DB::table('ph_grn_batches')->insert($batchDB);
                //     }

                // }
                // else
                // {
                    // insert data in grn purchase cart table
                    $GrnpurDB['receipt_no'] = @$recipt_no;
                    $GrnpurDB['order_id'] = mt_rand(0000,9999).time().$i++;
                    $GrnpurDB['grn_no'] = @$grn_no;
                    $GrnpurDB['add_date'] = date("d-m-Y",time());
                    $GrnpurDB['vendor_id'] = $vendor_id;
                    $GrnpurDB['invoice_number'] = $invoice_number;
                    $GrnpurDB['item_type'] = 'purchase';
                    
                    $GrnpurDB['item_id'] = @$item->id;
                    $GrnpurDB['item_name'] = @$item->name;
                    $GrnpurDB['hsn_code'] = @$item->hns_code;
                    $GrnpurDB['department_id'] = '';
                    $GrnpurDB['ph_schdule_drug_id'] = @$item->ph_schdule_drug_id;
                    $GrnpurDB['ph_schdule_drug_name'] = @$item->ph_schdule_drug_name;
                    $GrnpurDB['ph_packaging_id'] = @$item->ph_packaging_id;
                    $GrnpurDB['ph_packaging_name'] = @$item->ph_packaging_name;
                    $GrnpurDB['item_unit'] = @$item->unit;
                    $GrnpurDB['item_category'] = @$item->ph_category_id;
                    $GrnpurDB['batch_no'] = @$demoCart->batch_no;
                    $GrnpurDB['exp_date'] = @$demoCart->exp_date;
                    $GrnpurDB['item_mrp'] = @$demoCart->item_mrp;
                    $GrnpurDB['item_sale_rs'] = @$demoCart->item_mrp;
                    $GrnpurDB['item_grn_qty'] = @$demoCart->item_grn_qty;
                    $GrnpurDB['item_fr_qty'] = @$demoCart->item_fr_qty;
                    $GrnpurDB['prev_batch_sys_qty'] = @$demoCart->batch_sys_qty;
                    $GrnpurDB['prev_batch_loose_qty'] = @$demoCart->batch_loose_qty;
                    $GrnpurDB['batch_sys_qty'] = @$demoCart->batch_sys_qty;
                    $GrnpurDB['batch_loose_qty'] = @$demoCart->batch_loose_qty;
                    $GrnpurDB['next_batch_sys_qty'] = @$demoCart->batch_sys_qty;
                    $GrnpurDB['next_batch_loose_qty'] = @$demoCart->batch_loose_qty;
                    $GrnpurDB['item_ptr'] = @$demoCart->item_ptr;
                    $GrnpurDB['discount_percent'] = @$demoCart->discount_percent;
                    $GrnpurDB['discount_amount'] = @$demoCart->discount_amount;
                    $GrnpurDB['item_sgst'] = @$item->item;
                    $GrnpurDB['item_cgst'] = @$item->cgst;
                    $GrnpurDB['item_igst'] = @$item->igst;
                    $GrnpurDB['item_base'] = @$demoCart->item_amount;
                    $GrnpurDB['item_tax_amt'] = @$item->igst;
                    $GrnpurDB['item_amount'] = @$demoCart->item_amount;
                    $GrnpurDB['center_code'] = Auth()->User()->center_code;
                    $GrnpurDB['created_by_id'] = Auth()->User()->id;
                    $GrnpurDB['created_by_name'] = Auth()->User()->name;
                    $GrnpurDB['timestamp'] = time();
                    DB::table('ph_grn_purchase_carts')->insert($GrnpurDB);
                    
                    ##########  insert data into batch table
                    // check item is availabe or in stock
                    $batch = DB::table('ph_grn_batches')->where(['item_name'=>$demoCart->item_name,'batch_no'=>$demoCart->batch_no])->first();
                    if($batch==true)
                    {
                        //echo $i++.' update data';
                        // update data grn batch table
                    }
                    else
                    {
                        //echo $i++.' insert data';
                        // insert data grn batch table
                        $batchDB['item_id'] = @$item->id;
                        $batchDB['item_name'] = @$item->name;
                        $batchDB['batch_no'] = @$demoCart->batch_no;
                        $batchDB['unit'] = @$item->unit;
                        $batchDB['category'] = @$item->ph_category_id;
                        $batchDB['mrp'] = @$demoCart->item_mrp;
                        $batchDB['sale_rs'] = @$demoCart->item_mrp;
                        $batchDB['sys_qty'] = @$demoCart->batch_sys_qty;
                        $batchDB['loose_qty'] = @$demoCart->batch_loose_qty;
                        $batchDB['expiry_date'] = @$demoCart->exp_date;
                        $batchDB['ptr'] = @$demoCart->item_ptr;
                        $batchDB['timestamp'] = time();
                        $batchDB['created_at'] =  date('Y-m-d H:i:s');
                        $batchDB['updated_at'] = date('Y-m-d H:i:s');
                        DB::table('ph_grn_batches')->insert($batchDB);
                    }
                    
                    ##########  insert data into batch transaction table
                    // $today_date = date('d-m-Y');
                    // $loose_quantity = @$grn_session_cart->item_unit * @$sys_qty;
                    // $transaction_type = 'grn_purchase';
                    // $transaction_id = $recipt_no;
                    // $batch_id = @$batch_lst_id;
                    // $batch_no = @$grn_session_cart->batch_no;
                    // $item_id = @$grn_session_cart->item_id;
                    // $item_name = @$grn_session_cart->item_name;
                    // $item_unit = @$grn_session_cart->item_unit;
                    // $category = @$grn_session_cart->item_category;
                    // $ptr = @$grn_session_cart->item_ptr;
                    // $mrp = @$grn_session_cart->item_mrp;
                    // $exp_date = @$grn_session_cart->exp_date;
                    // $add_date = $today_date;
                    // $add_time = date("h:i:s A");
                    // $credit_qty = @$loose_quantity;
                    // $debit_qty = 0;
                    // $balance_qty = @$batch->loose_qty + @$loose_quantity;
                    // $item_tax = @$grn_session_cart->item_igst;
                    // $discount_percent = @$grn_session_cart->discount_percent;
                    // $discount_amount = @$grn_session_cart->discount_amount;
                    // ########## store data in ph batch transaction
                    // store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                    ##########  store data in department wise stock
                    // store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                    
                // }
            }
        }
    }
    function pharmacy_intra_store_bulk_upload()
    {
        $i=0;
        $demoCarts = DB::table('demo_ph_intra_store_batch_stocks')->get();
        //dd($demoCarts);    //total item group by 2464
        $recipt_no = time().mt_rand(000,999);
        $grn_no = 'DCGR1668838972';
        $vendor_id = 1;
        $invoice_number = 'UNI'.mt_rand(0000000000,9999999999);
        foreach($demoCarts as $demoCart)
        {
            $item=DB::table('ph_item_masters')->where(['name'=>$demoCart->item_name])->first();
            if($item==true)
            {
                $department_wise_stock = DB::table('ph_intra_store_batch_stocks')->where(['intra_store_id'=>$demoCart->intra_store_id,'item_id'=>$item->id,'batch_no'=>$demoCart->batch_no])->first();
                if($department_wise_stock)
                {
                    // do nothing
                }
                else
                {
                    // insert data
                    $ins_db['intra_store_id'] = $demoCart->intra_store_id;
                    $ins_db['intra_store_name'] = $demoCart->intra_store_name;
                    $ins_db['item_id'] = $item->id;
                    $ins_db['item_name'] = $item->name;
                    $ins_db['batch_no'] = $demoCart->batch_no;
                    $ins_db['unit'] = $item->unit;
                    $ins_db['category'] = $item->ph_category_id;
                    $ins_db['mrp'] = $demoCart->mrp;
                    $ins_db['sale_rs'] = $demoCart->sale_rs;
                    $ins_db['sys_qty'] = $demoCart->sys_qty;
                    $ins_db['loose_qty'] = $demoCart->loose_qty;
                    $ins_db['expiry_date'] = $demoCart->expiry_date;
                    $ins_db['ptr'] = $demoCart->ptr;
                    $ins_db['timestamp'] = time();
                    $ins_db['created_at'] =  date('Y-m-d H:i:s');
                    $ins_db['updated_at'] = date('Y-m-d H:i:s');
                    DB::table('ph_intra_store_batch_stocks')->insert($ins_db);
                }
                
            }
        }
    }
    ######################################################################
    ##############  controllers for HrPayrole bulk update  ###############
    ######################################################################
    function member_bulk_upload()
    {
        $demoMembers = DB::table('demo_members')->get();
        foreach ($demoMembers as $demoMember)
        {
            $department = DB::table('hospital_sub_departments')->where(['name'=>$demoMember->department_id])->first();
            $designation = DB::table('designation_masters')->where(['name'=>$demoMember->designation_id])->first();
            $ins['member_role'] = 1;
            $ins['member_code'] = $demoMember->member_code;
            $ins['member_type'] = $demoMember->member_type;
            $ins['title'] = $demoMember->title;
            $ins['first_name'] = $demoMember->first_name;
            $ins['dob'] = $demoMember->dob;
            $ins['mobile'] = $demoMember->mobile;
            $ins['other_mobile'] = $demoMember->other_mobile;
            $ins['department_id'] = @$department->id;
            $ins['designation_id'] = @$designation->id;
            $ins['member_type'] = $demoMember->member_type;
            $ins['status'] =   1;
            $ins['center_code'] = Auth()->User()->center_code;
            $ins['user_id'] = Auth()->User()->id;
            $ins['user_name'] = Auth()->User()->name;
            $ins['timestamp'] = time();
            $ins['created_at'] =  date('Y-m-d H:i:s');
            $ins['updated_at'] = date('Y-m-d H:i:s');
            DB::table('members')->insert($ins);
        }
    }
    function modify_dplicare_uhid()
    {
        $uhids = DB::table('patients')->select('appt_no','id')->groupBy('appt_no')->havingRaw('count(appt_no) > 1')->get();
        echo count($uhids);
        $output = '
            <table class="table" style="width:100%">
              <thead>
                <tr>
                  <th>sr</th>  
                  <th>id</th>
                  <th>UHID</th>
                </tr>
              </thead>
              <tbody>
        ';
        $i=1;
        foreach($uhids as $uhid)
        {
            $patient = DB::table('patients')->where('id',$uhid->id)->first();
            $new_patient_code = $patient->appt_no.'-';
            // DB::table('patients')->where('id',$patient->id)->update(['appt_no'=>$new_patient_code]);
            $output .= '
                
                    <tr>
                      <td>'.$i++.'</td>
                      <td>'.$uhid->id.'</td>
                      <td>'.$patient->appt_no.'</td>
                    </tr>
                  
            ';
        }
        $output .='</tbody>
                </table>';
        echo $output;
    }
    function modify_dplicare_opid()
    {
        $opids = DB::table('opd_consultations')->select('appointment_number','id')->groupBy('appointment_number')->havingRaw('count(appointment_number) > 1')->get();
        echo count($opids);
        $output = '
            <table class="table" style="width:100%">
              <thead>
                <tr>
                  <th>sr</th>  
                  <th>id</th>
                  <th>UHID</th>
                </tr>
              </thead>
              <tbody>
        ';
        $i=1;
        foreach($opids as $opid)
        {
            $qry = DB::table('opd_consultations')->select('id','appointment_number')->where('id',$opid->id)->first();
            $newcode = $qry->appointment_number.' &nbsp;&nbsp;&nbsp;';
            DB::table('opd_consultations')->where('id',$qry->id)->update(['appointment_number'=>$newcode]);
            $output .= '
                
                    <tr>
                      <td>'.$i++.'</td>
                      <td>'.$opid->id.'</td>
                      <td>'.$opid->appointment_number.'</td>
                    </tr>
                  
            ';
        }
        $output .='</tbody>
                </table>';
        echo $output;
    }
    function get_pharmacy_current_stock()
    {
        $batchs = DB::table('ph_grn_batches')->get();
        $output = '
            <table class="table" width="100%">
              <thead>
                <tr>
                  <td>#</td>
                  <td>Item Name</td>
                  <td>Batch No</td>
                  <td>Loose Qty</td>
                </tr>
              </thead>
              <tbody>
                
                
              
        ';
        $i=0;
        foreach($batchs as $batch)
        {
            if(strpos($batch->loose_qty,'-')!==false)
            {
                $batch_qty = trim($batch->loose_qty,"-");
                // DB::table('ph_grn_batches')->where(['id'=>$batch->id])->update(['loose_qty'=>$batch_qty]);
                
                $output .= '
                    <tr>
                      <td>'.$batch->id.'</td>
                      <td>'.$batch->item_name.'</td>
                      <td>'.$batch->batch_no.'</td>
                      <td>'.$batch->loose_qty.'</td>
                    </tr>
                ';
            }
        }
        $output .= '
                </tbody>
            </table>
        ';
        echo $output;
    }
    function ipd_soc_discount_ward_company_wise()
    {
        $i=1;
        $wards = DB::table('sub_wards')->where(['ward_master_id'=>1])->get();
        foreach($wards as $ward)
        {
            
            $services = DB::table('ipd_service_carts')
                        ->select('ipd_service_carts.company_id as service_company_id','ipd_service_charge','ipd_service_carts.id as service_cart_id','ipd_service_carts.ipid as  service_cart_ipid','ipd_consultations.sub_ward_id as ipd_sub_ward_id')
                        ->join('ipd_consultations','ipd_service_carts.ipid','=','ipd_consultations.ip_id')
                        ->where(['ipd_consultations.company_id'=>50,'ipd_consultations.sub_ward_id'=>$ward->id])->get();
            foreach($services as $service)
            {
                if($service->ipd_service_charge>0)
                {
                    // echo $i++.' - ';
                    // echo $service->service_cart_id;
                    // echo "<br>";
                    // DB::table('ipd_service_carts')->where(['id'=>$service->service_cart_id])->update(['ipd_service_charge'=>0]);
                }
                
            }
            // echo count($services);
            // echo '<br>';
        }
              
        // dd($wards);
    }
    function manage_ph_grn_batches_expiry()
    {
        $monthArray = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
        $i=1;
        $results = DB::table('ph_grn_batches')->get();
        foreach($results as $result)
        {
            ##########  first condition
            $month = substr($result->expiry_date, 0, 3);
            $year = substr($result->expiry_date, 4, 5);
            echo $result->id.' - '.$result->expiry_date.'<br>';
            // echo $result->id.' - 20'.$year.'-'.date("m", strtotime($month)).'<br>';
            // echo $i++.' - '.$result->expiry_date.' - '.substr($result->expiry_date, 0, 3).' - '.substr($result->expiry_date, 4, 5).'<br>';
            ##########  second condition
            $month = substr($result->expiry_date, 0, 3);
            if(in_array($month,$monthArray))
            {
                $newExpDate =  '20'.$year.'-'.date("m", strtotime($month));
                // echo $result->id.' - '.$newExpDate;
                // echo "<br>";
                // DB::table('ph_grn_batches')->where(['id'=>$result->id])->update(['expiry_date'=>$newExpDate]);
                // echo $i++.' - '.$result->id.' - '.$result->expiry_date.'<br>';
            }
        }
        // dd($qry);
    }
    function manage_ph_intra_store_grn_batches_expiry()
    {
        $monthArray = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
           
        $results = DB::table('ph_intra_store_batch_stocks')->orderBy('id','DESC')->get();
        $output = '
            <table class="table" style="width:100%">
                <thead>
                <tr>
                    <td></td>
                    <td>intra store name</td>
                    <td>Item Name</td>
                    <td>Exp Date</td>
                    <td>Modify Date</td>
                    
                </tr>
                </thead>
                <tbody>';
                foreach($results as $result){
                $month = substr($result->expiry_date, 0, 3);
                $year = substr($result->expiry_date, 4, 5);
                $result->id.' - '.$result->expiry_date.'<br>';
                $newExpDate =  '20'.$year.'-'.date("m", strtotime($month));
                // if(in_array($month,$monthArray))
                // {
                    // DB::table('ph_intra_store_batch_stocks')->where(['id'=>$result->id])->update(['expiry_date'=>$newExpDate]);
        $output .='
                <tr>
                    <td>'.@$i++.'</td>
                    <td>'.$result->intra_store_name.'</td>
                    <td>'.$result->item_name.'</td>
                    <td>'.$result->expiry_date.'</td>
                    <td>'.$newExpDate.'</td>
                </tr>';
                }
        $output .='
                </tbody>
            </table>';
            echo $output;
            die();
    }
    
}
