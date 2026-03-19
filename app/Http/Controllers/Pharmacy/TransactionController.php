<?php

namespace App\Http\Controllers\Pharmacy;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy\Ph_item_master;
use App\Models\Pharmacy\Ph_item_type_master;
use App\Models\Pharmacy\Ph_unit_master;
use App\Models\Pharmacy\Ph_company_master;
use App\Models\Pharmacy\Ph_vendor_master;
use App\Models\Pharmacy\Ph_grn_purchase_session_cart;
use App\Models\Pharmacy\Ph_grn_purchase_cart;
use App\Models\Pharmacy\Ph_grn_purchase;
use App\Models\Pharmacy\Ph_grn_batches;
use App\Models\Pharmacy\Ph_grn_return;
use App\Models\Pharmacy\Ph_grn_return_cart;
use App\Models\Pharmacy\Ph_grn_return_session_cart;
use App\Models\Pharmacy\Ph_batch_transaction;
use App\Models\Pharmacy\Ph_department_wise_stock;


use Dompdf\Dompdf;
use PDF;
use QRCode;


error_reporting(0);
class TransactionController extends Controller
{
    function direct_grn_purchase(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Direct GRN Purchase", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master','delete_url'=>'delete-item-type-master');
        $results = Ph_item_type_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('pharmacy/direct_grn_purchase',['results'=>$results,'page_data'=>$page_data]);
    }
    // function get_item_by_item_name(Request $request)
    // {
    //     $output = '';
    //     $data = $request->all();
    //     $items = Ph_item_master::select('id','name','unit','ph_category_id')->where('name','LIKE','%'.$data['item_name'].'%')->get();
    //     $output .= '
    //         <table class="table-hover table-checkable order-column full-width"
    //         id="example4" style="height: 200px; display: inline-block;  overflow: auto;">
    //         <thead>
    //             <tr class="theade_tr_style">
    //                 <th> Sr.No.</th>
    //                 <th> Item Name </th>
    //                 <th> Unit </th>
    //                 <th> Category </th>
    //                 <th> SyQty. </th>
    //                 <th> Rack </th>
    //             </tr>
    //         </thead>
    //         <tbody>';
    //         $i=1;
    //         foreach($items as @$item){
    //         $output .= '
    //             <tr class="odd gradeX">
    //                 <td>'.$i++.'</td>
    //                 <td><a href="javascript:void(0)" onClick="get_item_row('.@$item->id.')" class="get_item_row" 
    //                 data-item_id="'.@$item->id.'" 
    //                 data-item_name="'.@$item->name.'"
    //                 data-item_unit="'.@$item->unit.'"
    //                 data-item_category="'.@$item->ph_category_id.'"
    //                 >'.@$item->name.'</a></td>
    //                 <td>'.@$item->unit.'</td>
    //                 <td>'.@$item->ph_category_id.'</td>
    //                 <td>0</td>
    //                 <td></td>
    //             </tr>';
    //         }
    //         $output .= '
    //         </tbody>
    //     </table>';
    //     echo $output;
        
    // }
    
    function get_item_by_id(Request $request)
    {
        $data = $request->all();
        $response = array();
        $result = Ph_item_master::where('id',$data['item_id'])->first();
        $igst = $result->sgst + $result->cgst;
        $response = [
            'status'=>200,
            'data' => $result,
            'igst' => $igst,
            'msg'=>'Valid data'
        ];
        return json_encode($response);
    }
    function store_grn_purchase_cart(Request $request)
    {
        if($data = $request->all())
        {
            if(empty($request->session()->get('grn_session_cart')))
            {
                $request->session()->put('grn_session_cart', mt_rand(00000000,99999999));
                $grn_session_cart = $request->session()->get('grn_session_cart');
            }
            else
            {
                $grn_session_cart = $request->session()->get('grn_session_cart');
            }
            $get_grn_session_cart = Ph_grn_purchase_session_cart::where(['item_name'=>$data['item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no'],'exp_date'=>$data['exp_date'],'cart_session_id'=>$grn_session_cart])->first();
            if($get_grn_session_cart)
            {
                $message = 'Data Already Inserted.';
                //return redirect()->back()->with('error',"Data Already Inserted.");
            }
            else
            {
                $get_grn_session_cart_batch_no = Ph_grn_purchase_session_cart::where(['batch_no'=>$data['batch_no'], 'cart_session_id'=>$grn_session_cart])->first();
                if($get_grn_session_cart_batch_no==true)
                {
                    return redirect()->back()->with('error',"This batch already Inserted.");
                }
                else
                {
                    ##########  check batch no is dublicate or not
                    $batch_qry = Ph_grn_batches::where(['batch_no'=>$data['batch_no']])->first();
                    if($batch_qry==true)
                    {
                        $batch_with_item = Ph_grn_batches::where(['item_name'=>$data['item_name'],'item_id'=>$data['item_id'],'batch_no'=>$data['batch_no']])->first();
                        if($batch_with_item==true)
                        {
                            if($batch_with_item->ptr==$data['item_ptr'] && $batch_with_item->mrp==$data['item_mrp'])
                            {
                                $db = new Ph_grn_purchase_session_cart;
                                $db->cart_session_id = $grn_session_cart;
                                $db->item_name = $data['item_name'];
                                $db->item_id = $data['item_id'];
                                $db->item_unit = $data['item_unit'];
                                $db->item_category = $data['item_category'];
                                $db->batch_no = $data['batch_no'];
                                $db->exp_date = $data['exp_date'];
                                $db->item_mrp = $data['item_mrp'];
                                $db->item_sale_rs = $data['item_sale_rs'];
                                $db->item_grn_qty = $data['item_grn_qty'];
                                $db->item_fr_qty = $data['item_fr_qty'];
                                $db->item_ptr = $data['item_ptr'];
                                $db->discount_percent = round($data['discount_percent'],2);
                                $db->discount_amount = $data['discount_amount'];
                                $db->item_sgst = $data['item_sgst'];
                                $db->item_cgst = $data['item_cgst'];
                                $db->item_igst = $data['item_igst'];
                                $db->item_base = $data['item_base'];
                                $db->item_tax_amt = $data['item_tax_amt'];
                                $db->item_amount = $data['item_amount'];
                                $response = $db->save();
                                if($response)
                                {
                                    $message = 'Item Added Successfully.';
                                }
                                else
                                {
                                    $message = 'Item Not Added Successfully.';
                                }
                            }
                            else
                            {
                                $message = 'Invalid Batch MRP or PTR Amount.';
                            }
                        }
                        else
                        {
                            $message = 'This batch already exist with another item.';
                            //return redirect()->back()->with('error',"This batch already exist with another item.");
                        }
                    }
                    else
                    {
                        $db = new Ph_grn_purchase_session_cart;
                        $db->cart_session_id = $grn_session_cart;
                        $db->item_name = $data['item_name'];
                        $db->item_id = $data['item_id'];
                        $db->item_unit = $data['item_unit'];
                        $db->item_category = $data['item_category'];
                        $db->batch_no = $data['batch_no'];
                        $db->exp_date = $data['exp_date'];
                        $db->item_mrp = $data['item_mrp'];
                        $db->item_sale_rs = $data['item_sale_rs'];
                        $db->item_grn_qty = $data['item_grn_qty'];
                        $db->item_fr_qty = $data['item_fr_qty'];
                        $db->item_ptr = $data['item_ptr'];
                        $db->discount_percent = round($data['discount_percent'],2);
                        $db->discount_amount = $data['discount_amount'];
                        $db->item_sgst = $data['item_sgst'];
                        $db->item_cgst = $data['item_cgst'];
                        $db->item_igst = $data['item_igst'];
                        $db->item_base = $data['item_base'];
                        $db->item_tax_amt = $data['item_tax_amt'];
                        $db->item_amount = $data['item_amount'];
                        $response = $db->save();
                        if($response)
                        {
                            $message = "Item Added successfully.";
                            //return redirect()->back()->with('success',"Item Added successfully.");
                        }
                        else
                        {
                            $message = "Item not Added successfully.";
                            //return redirect()->back()->with('error',"Item not Added successfully.");
                        }
                    }  
                } 
            }
            echo $message;
        }
    } 
    function edit_pharmacy_grn_session_cart_item(Request $request, $session_cart_id)
    {
        $page_data = get_current_page_data();
        $grn_session_cart = $request->session()->get('grn_session_cart');
        $qry = Ph_grn_purchase_session_cart::where(['id'=>$session_cart_id, 'cart_session_id'=>$grn_session_cart])->first();
        $results = Ph_item_type_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        if($qry==true)
        {
            return view('pharmacy/direct_grn_purchase',['results'=>$results,'page_data'=>$page_data,'session_cart_id'=>$session_cart_id,'qry'=>$qry]);
        }
        else
        {
            return redirect()->back()->with('error',"Invalid URL");
        }  
    }
    function update_pharmacy_grn_session_cart_item(Request $request, $session_cart_id)
    {
        $grn_session_cart = $request->session()->get('grn_session_cart');
        $qry = Ph_grn_purchase_session_cart::where(['id'=>$session_cart_id, 'cart_session_id'=>$grn_session_cart])->first();
        if($data = $request->post())
        {
            $batch_qry = Ph_grn_batches::where(['batch_no'=>$data['batch_no']])->first();
            if($qry->item_id==$data['item_id'])
            {
                if($batch_qry->ptr==$data['item_ptr'] && $batch_qry->mrp==$data['item_mrp'])
                {
                    $db['item_name'] = $data['item_name'];
                    $db['item_id'] = $data['item_id'];
                    $db['item_unit'] = $data['item_unit'];
                    $db['item_category'] = $data['item_category'];
                    $db['batch_no'] = $data['batch_no'];
                    $db['exp_date'] = $data['exp_date'];
                    $db['item_mrp'] = $data['item_mrp'];
                    $db['item_sale_rs'] = $data['item_sale_rs'];
                    $db['item_grn_qty'] = $data['item_grn_qty'];
                    $db['item_fr_qty'] = $data['item_fr_qty'];
                    $db['item_ptr'] = $data['item_ptr'];
                    $db['discount_percent'] = round($data['discount_percent'],2);
                    $db['discount_amount'] = $data['discount_amount'];
                    $db['item_sgst'] = $data['item_sgst'];
                    $db['item_cgst'] = $data['item_cgst'];
                    $db['item_igst'] = $data['item_igst'];
                    $db['item_base'] = $data['item_base'];
                    $db['item_tax_amt'] = $data['item_tax_amt'];
                    $db['item_amount'] = $data['item_amount'];
                    Ph_grn_purchase_session_cart::where(['id'=>$session_cart_id, 'cart_session_id'=>$grn_session_cart])->update($db);
                    return redirect("pharmacy/transaction/purchase/direct-grn-purchase")->with("success","Item Update Successfully.");
                }
                else
                {
                    return redirect()->back()->with('error',"Invalid Batch MRP or PTR Amount.");
                }
            }
            else
            {
                return redirect()->back()->with('error',"You can not change Item Name");
            }
        }
        
    }
    function remove_grn_session_cart(Request $request,$id)
    {
        $data = $request->all();
        $grn_session_cart = $request->session()->get('grn_session_cart');
        Ph_grn_purchase_session_cart::where('id',$id)->delete();
        return redirect()->back()->with('success',"item removed successfully.");
    }
    function save_grn_purchase_cart(Request $request)
    {
        if($post_data = $request->all())
        {
            // dd($post_data);
            // store_daily_pharmacy_stock();
            $checkStock = Ph_grn_purchase::where(['invoice_number'=>$post_data['invoice_number']])->first();
            if($checkStock==true)
            {
                return redirect()->back()->with('error',"Invoice Number Already Exist.");
                die();
            }
            if($grn_session_cart_data = $request->session()->get('grn_session_cart'))
            {
                $recipt_no = 'DCGR'.time(); 
                $totalNetAmt = 0; $totalBasePrice = 0;
                $transaction_qry = DB::transaction(function () use ($request, $post_data, $grn_session_cart_data, $recipt_no) {
                    ##########  get array from grn cart table
                    $grn_session_carts = Ph_grn_purchase_session_cart::where(['cart_session_id'=>$grn_session_cart_data])->get();
                    $grn_no = get_last_row_increment_number('DCGR', 'ph_grn_purchases');
                    foreach($grn_session_carts as $grn_session_cart)
                    {
                        $totalNetAmt += @$grn_session_cart->item_amount;
                        $totalBasePrice += @$grn_session_cart->item_base;
                        ########## get item row 
                        @$item = Ph_item_master::where(['id'=>$grn_session_cart->item_id,'name'=>$grn_session_cart->item_name])->first();
                        ########## get batch row
                        $batch = Ph_grn_batches::where(['item_id'=>$grn_session_cart->item_id, 'batch_no'=>$grn_session_cart->batch_no])->first();
                        @$sys_qty = $grn_session_cart->item_grn_qty + $grn_session_cart->item_fr_qty;
                        ##########  insert data in grn purchase cart
                        $db_cart = new Ph_grn_purchase_cart;
                        $db_cart->receipt_no = @$recipt_no;
                        $db_cart->grn_no = $grn_no;//@$post_data['grn_no'];
                        $db_cart->add_date = @$post_data['add_date'];
                        $db_cart->vendor_id = @$post_data['vendor_id'];
                        $db_cart->invoice_number = @$post_data['invoice_number'];
                        $db_cart->item_type = 'purchase';
                        $db_cart->order_id = mt_rand(0000,9999).time();
                        $db_cart->item_id = @$grn_session_cart->item_id;
                        $db_cart->item_name = @$grn_session_cart->item_name;
                        $db_cart->hsn_code = @$item->hns_code;
                        $db_cart->department_id = '';
                        $db_cart->ph_schdule_drug_id = @$item->ph_schdule_drug_id;
                        $db_cart->ph_schdule_drug_name = @$item->ph_schdule_drug_name;
                        $db_cart->ph_packaging_id = @$item->ph_packaging_id;
                        $db_cart->ph_packaging_name = @$item->ph_packaging_name;
                        $db_cart->item_unit = @$grn_session_cart->item_unit;
                        $db_cart->item_category = @$grn_session_cart->item_category;
                        $db_cart->batch_no = @$grn_session_cart->batch_no;
                        $db_cart->exp_date = @$grn_session_cart->exp_date;
                        $db_cart->item_mrp = @$grn_session_cart->item_mrp;
                        $db_cart->item_sale_rs = @$grn_session_cart->item_sale_rs;
                        $db_cart->item_grn_qty = @$grn_session_cart->item_grn_qty;
                        $db_cart->item_fr_qty = @$grn_session_cart->item_fr_qty;
                        $db_cart->prev_batch_sys_qty = @$batch->sys_qty;
                        $db_cart->prev_batch_loose_qty = @$batch->loose_qty;
                        $db_cart->batch_sys_qty = @$sys_qty;
                        $db_cart->batch_loose_qty = @$grn_session_cart->item_unit * @$sys_qty;
                        $db_cart->next_batch_sys_qty = @$batch->sys_qty + @$sys_qty;
                        $db_cart->next_batch_loose_qty = @$batch->loose_qty + (@$grn_session_cart->item_unit * @$sys_qty);
                        $db_cart->item_ptr = @$grn_session_cart->item_ptr;
                        $db_cart->discount_percent = @$grn_session_cart->discount_percent;
                        $db_cart->discount_amount = @$grn_session_cart->discount_amount;
                        $db_cart->item_sgst = @$grn_session_cart->item_sgst;
                        $db_cart->item_cgst = @$grn_session_cart->item_cgst;
                        $db_cart->item_igst = @$grn_session_cart->item_igst;
                        $db_cart->item_base = @$grn_session_cart->item_base;
                        $db_cart->item_tax_amt = @$grn_session_cart->item_tax_amt;
                        $db_cart->item_amount = @$grn_session_cart->item_amount;
                        $db_cart->center_code = Auth()->User()->center_code;
                        $db_cart->created_by_id = Auth()->User()->id;
                        $db_cart->created_by_name = Auth()->User()->name;
                        $db_cart->timestamp = time();
                        $db_cart->save();
                        
                        if(!$batch)
                        {
                            ########## if batch empty then insert data
                            $db_batch = new Ph_grn_batches;
                            $db_batch->item_id = @$grn_session_cart->item_id;
                            $db_batch->item_name = @$grn_session_cart->item_name;
                            $db_batch->batch_no = @$grn_session_cart->batch_no;
                            $db_batch->unit = @$grn_session_cart->item_unit;
                            $db_batch->category = @$item->ph_category_id;
                            $db_batch->mrp = @$grn_session_cart->item_mrp;
                            $db_batch->sale_rs = @$grn_session_cart->item_sale_rs;
                            $db_batch->sys_qty = @$sys_qty;
                            $db_batch->loose_qty = round(@$grn_session_cart->item_unit * @$sys_qty);
                            $db_batch->expiry_date = @$grn_session_cart->exp_date;
                            $db_batch->ptr = @$grn_session_cart->item_ptr;
                            $db_batch->save();
                            $batch_lst_id = DB::getPdo()->lastInsertId();
                        }
                        else
                        {
                            ########## if batch not empty then update data
                            // $db_batch_update['item_id'] = @$grn_session_cart->item_id;
                            // $db_batch_update['item_name'] = @$grn_session_cart->item_name;
                            // $db_batch_update['batch_no'] = @$grn_session_cart->batch_no;
                            // $db_batch_update['unit'] = @$grn_session_cart->item_unit;
                            // $db_batch_update['category'] = @$grn_session_cart->item_category;
                            // $db_batch_update['mrp'] = @$grn_session_cart->item_mrp;
                            // $db_batch_update['sale_rs'] = @$grn_session_cart->item_sale_rs;
                            $db_batch_update['sys_qty'] = @$batch->sys_qty + @$sys_qty;
                            $db_batch_update['loose_qty'] = @$batch->loose_qty + (@$grn_session_cart->item_unit * @$sys_qty);
                            // $db_batch_update['expiry_date'] = @$grn_session_cart->exp_date;
                            // $db_batch_update['ptr'] = @$grn_session_cart->item_ptr;
                            $batch_lst_id = @$batch->id;
                            Ph_grn_batches::where('id',@$batch->id)->update($db_batch_update);
                        } 
                        ########## variable for batch transactions & department wise stock
                        if(@$batch->loose_qty==NULL)
                        {
                            $batch_qty = 0;
                        }
                        else
                        {
                            $batch_qty = @$batch->loose_qty;
                        }
                        $today_date = date('d-m-Y');
                        $loose_quantity = @$grn_session_cart->item_unit * @$sys_qty;
                        $transaction_type = 'grn_purchase';
                        $transaction_id = $recipt_no;
                        $batch_id = @$batch_lst_id;
                        $batch_no = @$grn_session_cart->batch_no;
                        $item_id = @$grn_session_cart->item_id;
                        $item_name = @$grn_session_cart->item_name;
                        $item_unit = @$grn_session_cart->item_unit;
                        $category = @$item->ph_category_id;
                        $ptr = @$grn_session_cart->item_ptr;
                        $mrp = @$grn_session_cart->item_mrp;
                        $exp_date = @$grn_session_cart->exp_date;
                        $add_date = $today_date;
                        $add_time = date("h:i:s A");
                        $credit_qty = @$loose_quantity;
                        $debit_qty = 0;
                        $balance_qty = @$batch->loose_qty + @$loose_quantity;
                        $item_tax = @$grn_session_cart->item_igst;
                        $discount_percent = @$grn_session_cart->discount_percent;
                        $discount_amount = @$grn_session_cart->discount_amount;
                        ########## store data in ph batch transaction
                        store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                        ##########  check today stock quantity is available
                        $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($item_id,$batch_id,$batch_no);
                        // DB::table('ph_daily_stocks')->where(['item_id'=>$item_id,'batch_id'=>$batch_id,'batch_no'=>$batch_no])->first();
                        if($todayStock)
                        {
                            ##########  update daily pharmacy stock quantity
                            $current_date = date('d-m-Y');
                            $total_amount = @$grn_session_cart->item_grn_qty * $grn_session_cart->item_mrp;
                            $ph_daily_stock['purchase_quantity'] = $todayStock->purchase_quantity + $loose_quantity;
                            $ph_daily_stock['purchase_quantity_total_amount'] = $todayStock->purchase_quantity_total_amount + $total_amount;
                            $ph_daily_stock['closing_quantity'] = $loose_quantity + $todayStock->closing_quantity;
                            $ph_daily_stock['closing_quantity_total_amount'] = $total_amount + $todayStock->closing_quantity_total_amount;
                            DB::table('ph_daily_stocks')->where(['item_id'=>$item_id,'batch_id'=>$batch_id,'batch_no'=>$batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                        }
                        ########## check department wise stock today availabe or not
                        $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$grn_session_cart->item_id,'batch_no'=>$grn_session_cart->batch_no,'add_date'=>$today_date])->first();
                        if($dep_stock_row)
                        {
                            ########## update data in department wise stock
                            $dep_stock_update['loose_qty'] = $balance_qty;
                            $dep_stock_update['ptr'] = $ptr;
                            $dep_stock_update['mrp'] = $mrp;
                            $dep_stock_update['item_tax'] = $item_tax;
                            $dep_stock_update['discount_percent'] = $discount_percent;
                            $dep_stock_update['discount_amount'] = $discount_amount;
                            Ph_department_wise_stock::where(['item_id'=>$grn_session_cart->item_id,'batch_no'=>$grn_session_cart->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                        }
                        else
                        {
                            ########## insert data in department wise stock
                            store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                        }
                        
                    }
                    // genrate qr code for opd consultation
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/grn_purchase/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                    ########## insert data in grn purchase bill.
                    $db_grn_purchase = new Ph_grn_purchase;
                    $db_grn_purchase->receipt_no = $recipt_no;
                    $db_grn_purchase->qr_code = $qrcode;
                    $db_grn_purchase->voucher_type = $post_data['voucher_type'];
                    $db_grn_purchase->grn_no = $grn_no;
                    $db_grn_purchase->add_date = $post_data['add_date'];
                    $db_grn_purchase->payment_mode = $post_data['payment_mode'];
                    $db_grn_purchase->vendor_id = $post_data['vendor_id'];
                    $db_grn_purchase->invoice_number = $post_data['invoice_number'];
                    $db_grn_purchase->invoice_date = $post_data['invoice_date'];
                    $db_grn_purchase->due_date = $post_data['due_date'];
                    $db_grn_purchase->implant_for_ipid = $post_data['implant_for_ipid'];
                    $db_grn_purchase->receiver_id = $post_data['receiver_id'];
                    $db_grn_purchase->receiver_name = $post_data['receiver_name'];
                    $db_grn_purchase->base_price = $totalBasePrice;
                    $db_grn_purchase->tax_amount = $post_data['tax_amount'];
                    $db_grn_purchase->payable_amount = $totalNetAmt;
                    $db_grn_purchase->remarks = $post_data['remarks'];
                    $db_grn_purchase->paid_amount = $post_data['paid_amount'];
                    $db_grn_purchase->tcs_percent = ($post_data['tcs_percent']) ? '0.10' : '0';
                    $db_grn_purchase->after_bill_discount_amt = $post_data['after_bill_discount'];
                    $db_grn_purchase->other_amount = $post_data['other_amount'];
                    $db_grn_purchase->round_of = $post_data['round_of'];
                    $db_grn_purchase->total_amount = ($post_data['other_amount'] +$totalNetAmt) - $post_data['after_bill_discount'];
                    $db_grn_purchase->payment_mode = @$post_data['payment_mode'];
                    $db_grn_purchase->bank_id = @$post_data['bank_id'];
                    $db_grn_purchase->cheque_date = @$post_data['cheque_date'];
                    $db_grn_purchase->check_number = @$post_data['check_number'];
                    $db_grn_purchase->online_payment_type_id = @$post_data['online_payment_type_id'];
                    $db_grn_purchase->online_card_number = @$post_data['online_card_number'];
                    $db_grn_purchase->online_bank_id = @$post_data['online_bank_id'];
                    $db_grn_purchase->online_reference_no = @$post_data['online_reference_no'];
                    $db_grn_purchase->center_code = Auth()->User()->center_code;
                    $db_grn_purchase->created_by_id = Auth()->User()->id;
                    $db_grn_purchase->created_by_name = Auth()->User()->name;
                    $db_grn_purchase->timestamp = time();
                    $db_grn_purchase->save();
                    $last_ins_id = DB::getPDO()->lastInsertId();
                    ########## delete all data from grn sesion cart
                    Ph_grn_purchase_session_cart::where(['cart_session_id'=>$grn_session_cart_data])->delete();
                    $request->session()->forget('grn_session_cart');
                    return true;
                });
                if($transaction_qry==true)
                {
                    $other_url = 'grn-purchase-print/'.$recipt_no;
                    return redirect()->back()->with(['success'=>'Item Purchased Successfully.','other_url'=>$other_url]);
                }
                else
                {
                    return redirect()->back()->with('error',"Item not added Yet.");
                }
                
                
            }
            else
            {
                return redirect()->back()->with('error',"No data Selected. cart is empty.");
            }
        }
    }
    function grn_pruchase_detail(Request $request,$receipt_id)
    {
        $page_data = array("page_title" => "Direct GRN Purchase", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = Ph_grn_purchase::where(['receipt_no'=>$receipt_id])->first();
        return view('pharmacy/grn_pruchase_detail',['result'=>$result,'page_data'=>$page_data,'receipt_id'=>$receipt_id]);
    }
    function grn_pruchase_print(Request $request,$receipt_id)
    {
        $page_data = array("page_title" => "Direct GRN Purchase", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = Ph_grn_purchase::where(['receipt_no'=>$receipt_id])->first();
        return view('pharmacy/grn_pruchase_print',['result'=>$result]);
    }
    function grn_purchase_download_receipt(Request $request,$receipt_id="")
    {
        $page_data = array("page_title" => "Direct GRN Purchase", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = Ph_grn_purchase::where(['receipt_no'=>$receipt_id])->first();
        ##########  code for view pdf
        // $dompdf->loadHtml(view('opd/opd_consultation_receipt',['result'=>$result]));
        // $dompdf->setPaper('A4', 'portrait');   // set pdf size
        // $dompdf->render();      //  render html as pdf
        // $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
        // return view('opd/opd_consultation_receipt');
        ##########  code for download pdf
        $dompdf = new Dompdf();
        $pdf_view = PDF::loadview('pharmacy/grn_purchase_receipt',['result'=>$result,'receipt_id'=>$receipt_id,'result'=>$result]);
        $name_pdf = $receipt_id;
        return $pdf_view->download($name_pdf.".pdf");
    }
    function grn_purchase_view_receipt(Request $request,$receipt_id="")
    {
        $page_data = array("page_title" => "Direct GRN Purchase", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = Ph_grn_purchase::where(['receipt_no'=>$receipt_id])->first();
        ##########  code for view pdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml(view('pharmacy/grn_purchase_receipt',['result'=>$result]));
        $dompdf->setPaper('A4', 'portrait');   // set pdf size
        $dompdf->render();      //  render html as pdf
        $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
        return view('pharmacy/grn_purchase_receipt');
        ##########  code for download pdf
        // $pdf_view = PDF::loadview('opd/opd_service_receipt',['result'=>$result,'opid'=>$opid,'opd_services'=>$opd_services,'opd_service_carts'=>$opd_service_carts]);
        // $name_pdf = $opid;
        // return $pdf_view->download($name_pdf.".pdf");
    }
    function grn_return(Request $request)
    {
        // echo "Grn Return is Under Developement, Kindly Wait!!!"; die();
        $page_data = array("page_title" => "GRN Return", "page_url" => "pharmacy/transaction/puchase/grn-return",'store_url'=>'pharmacy/transaction/puchase/grn-return','delete_url'=>'delete-item-type-master');
        if($post_data = $request->all())
        {
            if($request->search=='search')
            {
                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
             
                $results = Ph_grn_return::whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','ASC')->get();
                return view('pharmacy/grn_return',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                // check session id is exist or not
                if(empty($request->session()->get('grn_return_cart')))
                {
                    // if not exist then cretate session id for grn return
                    $request->session()->put('grn_return_cart', mt_rand(00000000,99999999));
                    $grn_return_cart = $request->session()->get('grn_return_cart');
                }
                else
                {
                    // if exit then use again
                    $grn_return_cart = $request->session()->get('grn_return_cart');
                }
                for($i=0; $i<count($post_data['grn_id']); $i++)
                {
                    // get row for grn return session table
                    $get_grn_return_session_cart = Ph_grn_return_session_cart::where(['grn_purchase_id'=>$post_data['grn_id'][$i],'session_id'=>$grn_return_cart])->first();
                    // check if session id & grn purcase cart is exit 
                    if($get_grn_return_session_cart)
                    {
                        // if grn purchase id inserted, do not insert cart
                    }
                    else
                    {
                        // if grn purchase id not inserted, insert grn purchase data in session table
                        $db = new Ph_grn_return_session_cart;
                        $db->session_id = $grn_return_cart;
                        $db->grn_purchase_id = $post_data['grn_id'][$i];
                        $db->grn_receipt_no = $post_data['grn_receipt_no'];
                        $db->grn_exp = $post_data['grn_exp'];
                        $db->grn_vendor_id = $post_data['grn_vendor'];
                        $db->timestamp = time();
                        $db->save();
                    }
                    
                }
                return redirect()->back()->with('session',"Item Added successfully.");
            }
        }
        else
        {
            $results = array();
            return view('pharmacy/grn_return',['results'=>$results,'page_data'=>$page_data]);
        }
        
    }
    function remove_grn_return_session_cart_item()
    {
        $grn_return_cart = session()->get('grn_return_cart');
        $return_carts = DB::table('ph_grn_return_session_carts')->where('session_id',$grn_return_cart)->delete();
        return redirect('pharmacy/transaction/puchase/grn-return');
    }
    function get_grn_return_data(Request $request)
    {
        $data = $request->all();
        $grn_cart = Ph_grn_purchase_cart::query();
        // if($data['grn_rec_no'] != '')
        // {
        //     $grn_cart->where(['grn_no'=>$data['grn_rec_no']]);
        // }
        if($data['grn_exp'] != '')
        {
            $grn_cart->where(['exp_date'=>$data['grn_exp']]);
        }
        $results = $grn_cart->where(['vendor_id'=>$data['grn_vendor'],'grn_no'=>$data['grn_rec_no']])->orderBy('id','DESC')->get();
        if(count($results)>0)
        {
            $output = '';
            $output .= '
                <form method="post" action="">
                <input type="hidden" name="_token" value="'.csrf_token().'" />
                <input type="hidden" name="grn_receipt_no" value="'.$data['grn_rec_no'].'">
                <input type="hidden" name="grn_exp" value="'.$data['grn_exp'].'">
                <input type="hidden" name="grn_vendor" value="'.$data['grn_vendor'].'">
                <table class="table table-striped table-hover full-width" id="example4">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap> Sr. No	 </th>
                            <th nowrap> Vendor Name	 </th>
                            <th nowrap> PO Type	 </th>
                            <th nowrap> Voucher</th>
                            <th nowrap>Invoice No	 </th>
                            <th nowrap> Item </th>
                            <th nowrap> Unit </th>
                            <th nowrap> Rack </th>
                            <th nowrap> Category</th>
                            <th nowrap> Batch </th>
                            <th nowrap>Expiry	 </th>
                            <th nowrap> MRP </th>
                            <th nowrap> Sale Rs. </th>
                            <th nowrap> P Qty. </th>
                            <th nowrap> Rm P Qty</th>
                            <th nowrap> Fr Qty </th>
                            <th nowrap> Rm Fr Qty</th>
                            <th nowrap> PTR </th>
                            <th nowrap> Dis% </th>
                            <th nowrap> DisVal </th>
                            <th nowrap> sgst%</th>
                            <th nowrap> cgst% </th>
                            <th nowrap> igst% </th>
                            <th nowrap> Base</th>
                            <th nowrap> Tax Amt </th>
                            <th nowrap> Amt₹ </th>
                        </tr>
                    </thead>
                    <tbody>';
                    $i=1;
                    foreach($results as $result){
                        if($result->item_grn_qty!=0)
                        {
                        $vendor = Ph_vendor_master::where(['id'=>$result->vendor_id])->first();
                        $batch = DB::table('ph_grn_batches')->where('item_id',$result->item_id)->first();
                        $total_loose_qty = $result->item_unit * $result->item_grn_qty;
                        $batch_loose_qty = $batch->loose_qty;
                        $pack_qty = ($batch_loose_qty * $result->item_grn_qty) / $total_loose_qty;
            $output .='
                        <tr class="odd gradeX">
                            <td nowrap><input type="checkbox" name="grn_id[]" value="'.$result->id.'"></td>
                            <td nowrap>'.$vendor->name.'</td>
                            <td nowrap>OP</td>
                            <td nowrap>'.$result->receipt_no.'</td>
                            <td nowrap>'.$result->invoice_number.'</td>
                            <td nowrap>'.$result->item_name.'</td>
                            <td nowrap>1x'.$result->item_unit.'</td>
                            <td nowrap></td>
                            <td nowrap>'.$result->item_category.'</td>
                            <td nowrap>'.$result->batch_no.'</td>
                            <td nowrap>'.$result->exp_date.'</td>
                            <td nowrap>'.$result->item_mrp.'</td>
                            <td nowrap>'.$result->item_sale_rs.'</td>
                            <td nowrap>'.$result->item_grn_qty.'</td>';
                            if($result->item_grn_qty < round($pack_qty) )
                            {
                                $rm_q_qty = $result->item_grn_qty;
                            }
                            else
                            {
                                $rm_q_qty = round($pack_qty,2);
                            }
            $output .=       '<td>'.$rm_q_qty.'</td>
                            <td nowrap>'.$result->item_fr_qty.'</td>
                            <td nowrap>0</td>
                            <td nowrap>'.$result->item_ptr.'</td>
                            <td nowrap>'.$result->discount_percent.'</td>
                            <td nowrap>'.$result->discount_amount.'</td>
                            <td nowrap>'.$result->item_sgst.'</td>
                            <td nowrap>'.$result->item_cgst.'</td>
                            <td nowrap>'.$result->item_igst.'</td>
                            <td nowrap>'.$result->item_base.'</td>
                            <td nowrap>'.$result->item_tax_amt.'</td>
                            <td nowrap>'.$result->item_amount.'</td>
                        </tr>';
                    } }
            $output .='
                    </tbody>
                </table>
                <input type="submit" name="add_btn" id="add_btn" class="btn btn-info m-r-20" value="Add">
                </form>';
            echo $output;
        }
        else
        {
            echo "data not avaibale";
        }
    }
    function save_grn_return(Request $request)
    {
        if($post_data = $request->all())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data) 
            {
                $grn_return_cart = $request->session()->get('grn_return_cart');
                $all_grn_return = $post_data['purchase_item_id'];
                $return_flag=0;
                for($i=0; $i<count($all_grn_return); $i++)
                {
                    //  variable for insert grn return
                    $purchase_receipt_no = $post_data['purchase_receipt_number'];
                    $return_receipt_no = get_last_row_increment_number('DCGR', 'ph_grn_returns');//'DCGR'.time();
                    $invoiceNo = get_last_row_increment_number('INVOICE', 'ph_grn_returns');//'DCGR'.time();
                    $return_base_price = 0;
                    $return_discount = 0;
                    $return_texamt = 0;
                    $return_payable_amt = 0;
                    $query = Ph_grn_return_session_cart::where(['grn_purchase_id'=>$all_grn_return[$i],'session_id'=>$grn_return_cart])->first();
                    
                    if($query)
                    {
                        ########## get grn purchase cart details row wise for grn return
                        $get_grn_purchase = Ph_grn_purchase_cart::where(['id'=>$query->grn_purchase_id])->first();
                        ########## calculate pending purchase item quantity
                        //  get batch by item id
                        $batch = Ph_grn_batches::where(['item_id'=>$get_grn_purchase->item_id,'batch_no'=>$get_grn_purchase->batch_no])->first();
                        $return_loose_qty = $get_grn_purchase->item_unit * $post_data['return_quantity'][$i];
                        $return_fr_loose_qty = $get_grn_purchase->item_unit * $post_data['fr_return_quantity'][$i];
                        $current_batch = $batch->loose_qty;
                        $net_batch = $current_batch - ($return_loose_qty + $return_fr_qty);
                        ///////////////////////////////////////////////////
                        $total_loose_qty = $get_grn_purchase->item_unit * $get_grn_purchase->item_grn_qty;
                        $batch_loose_qty = $batch->loose_qty;
                        $pack_qty = ($batch_loose_qty * $get_grn_purchase->item_grn_qty) / $total_loose_qty;
                        
                        // check return quantity is less then purchase quantity
                        if($get_grn_purchase->item_grn_qty < $post_data['return_quantity'][$i])
                        {
                            // if quantity is more then purchase quantity then invalid quanity
                            echo 'Invalid Quantity';
                        }
                        else
                        {
                            if($post_data['return_quantity'][$i]>0)
                            {
                                $return_flag=1;
                                // variable for insert grn return cart
                                $base_price = $get_grn_purchase->item_ptr * $post_data['return_quantity'][$i];
                                $discount = ($base_price*$get_grn_purchase->discount_percent)/100;
                                $base_price_after_discount = $base_price - $discount;
                                $tax_amt = ($base_price_after_discount * $get_grn_purchase->item_igst)/100;
                                $item_amount = $base_price_after_discount + $tax_amt;
                                //  variable for insert grn return
                                $purchase_receipt_no = $get_grn_purchase->receipt_no;
                                $return_base_price += $base_price_after_discount;
                                $return_discount += $discount;
                                $return_texamt += $tax_amt;
                                $return_payable_amt += $item_amount;
                                // if quantity is less then purchase quantity then insert data
                                $return_cart = new Ph_grn_return_cart;
                                $return_cart->purhase_receipt_no = $purchase_receipt_no;
                                $return_cart->return_receipt_no = $return_receipt_no;
                                $return_cart->order_id = time();
                                $return_cart->add_date = date("d-m-Y");
                                $return_cart->vendor_id = $get_grn_purchase->vendor_id;
                                $return_cart->party_to_return = $post_data['party_to_return'];
                                $return_cart->invoice_number = $invoiceNo;
                                $return_cart->item_type = $get_grn_purchase->item_type;
                                $return_cart->item_id = $get_grn_purchase->item_id;
                                $return_cart->item_name = $get_grn_purchase->item_name;
                                $return_cart->hsn_code = $get_grn_purchase->hsn_code;
                                $return_cart->department_id = $get_grn_purchase->department_id;
                                $return_cart->ph_schdule_drug_id = $get_grn_purchase->ph_schdule_drug_id;
                                $return_cart->ph_schdule_drug_name = $get_grn_purchase->ph_schdule_drug_name;
                                $return_cart->ph_packaging_id = $get_grn_purchase->ph_packaging_id;
                                $return_cart->ph_packaging_name = $get_grn_purchase->ph_packaging_name;
                                $return_cart->item_unit = $get_grn_purchase->item_unit;
                                $return_cart->item_category = $get_grn_purchase->item_category;
                                $return_cart->batch_no = $get_grn_purchase->batch_no;
                                $return_cart->exp_date = $get_grn_purchase->exp_date;
                                $return_cart->item_mrp = $get_grn_purchase->item_mrp;
                                $return_cart->item_sale_rs = $get_grn_purchase->item_sale_rs;
                                $return_cart->purchase_item_grn_qty = $get_grn_purchase->item_grn_qty;
                                $return_cart->return_item_grn_qty = $post_data['return_quantity'][$i];
                                $return_cart->purchase_item_fr_qty = $get_grn_purchase->item_fr_qty;
                                $return_cart->return_item_fr_qty = $post_data['fr_return_quantity'][$i];
                                $return_cart->item_ptr = $get_grn_purchase->item_ptr;
                                $return_cart->discount_percent = $get_grn_purchase->discount_percent;
                                $return_cart->discount_amount = $discount;
                                $return_cart->item_sgst = $get_grn_purchase->item_sgst;
                                $return_cart->item_cgst = $get_grn_purchase->item_cgst;
                                $return_cart->item_igst = $get_grn_purchase->item_igst;
                                $return_cart->item_base = $base_price_after_discount;
                                $return_cart->item_tax_amt = $tax_amt;
                                $return_cart->item_amount = $item_amount;
                                $return_cart->user_id = Auth()->User()->id;
                                $return_cart->user_name = Auth()->User()->name;
                                $return_cart->save();
                                // update grn purchase cart data pack & loose quantity
                                $returnGrnLooseQty = $post_data['return_quantity'][$i] * $get_grn_purchase->item_unit;
                                $returnFrLooseQty = $post_data['fr_return_quantity'][$i] * $get_grn_purchase->item_unit;
                                $returnLooseQty = $returnGrnLooseQty + $returnFrLooseQty;
                                $returnPackQty = $post_data['return_quantity'][$i] + $post_data['fr_return_quantity'][$i];
                                $InsPC['item_grn_qty'] = $get_grn_purchase->item_grn_qty - $post_data['return_quantity'][$i];
                                $InsPC['item_fr_qty'] = $get_grn_purchase->item_fr_qty - $post_data['fr_return_quantity'][$i];
                                $InsPC['batch_sys_qty'] = $get_grn_purchase->batch_sys_qty - $post_data['return_quantity'][$i];
                                $InsPC['batch_loose_qty'] = $get_grn_purchase->batch_loose_qty - $returnLooseQty;
                                Ph_grn_purchase_cart::where(['id'=>$query->grn_purchase_id])->update($InsPC);
                                
                                // update batch after insert grn cart return
                                
                                $batchPackQty = $batch->sys_qty;
                                $batchLooseQty = $batch->loose_qty;
                                
                                $currentPackQty = $batchPackQty - $returnPackQty;
                                $currentLooseQty = $batchLooseQty - $returnLooseQty;
                                
                                update_global_ph_grn_batches_data($get_grn_purchase->item_id,$batch->id,$get_grn_purchase->batch_no,$currentPackQty, $currentLooseQty);
                                
                                //  get current stock as per date
                                $todayStock = MasterPharmacyController::get_today_stock_as_per_current_date($get_grn_purchase->item_id,$batch->id,$get_grn_purchase->batch_no);
                                if($todayStock)
                                {
                                    ##########  update daily pharmacy stock quantity
                                    $current_date = date('d-m-Y');
                                    $total_amount = $get_grn_purchase->item_mrp * $returnLooseQty;

                                    $ph_daily_stock['purchase_return_quantity'] = $todayStock->purchase_return_quantity + $returnLooseQty;
                                    $ph_daily_stock['purchase_return_quantity_total_amount'] = $todayStock->purchase_return_quantity_total_amount + $total_amount;
                                    $ph_daily_stock['closing_quantity'] = $todayStock->closing_quantity - $returnLooseQty;
                                    $ph_daily_stock['closing_quantity_total_amount'] = $todayStock->closing_quantity_total_amount - $total_amount;
                                    DB::table('ph_daily_stocks')->where(['item_id'=>$get_grn_purchase->item_id,'batch_id'=>$batch->id,'batch_no'=>$get_grn_purchase->batch_no,'current_date'=>$current_date])->update($ph_daily_stock);
                                }
                                ########## variable for batch transactions & department wise stock
                                $today_date = date('d-m-Y');
                                $transaction_type = 'grn_return';
                                $transaction_id = $return_receipt_no;
                                $batch_id = $batch->id;
                                $batch_no = $get_grn_purchase->batch_no;
                                $item_id = $get_grn_purchase->item_id;
                                $item_name = $get_grn_purchase->item_name;
                                $item_unit = $get_grn_purchase->item_unit;
                                $category = $get_grn_purchase->item_category;
                                $ptr = $get_grn_purchase->item_ptr;
                                $mrp = $get_grn_purchase->item_mrp;
                                $exp_date = $get_grn_purchase->exp_date;
                                $add_date = $today_date;
                                $add_time = date("h:i:s A");
                                $credit_qty = 0;
                                $debit_qty = $returnLooseQty;
                                $balance_qty = $currentLooseQty;
                                $item_tax = $get_grn_purchase->item_igst;
                                $discount_percent = @$get_grn_purchase->discount_percent;
                                $discount_amount = @$discount;
                                ########## store data in ph batch transaction
                                store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty);
                                ########## check department wise stock today availabe or not
                                $dep_stock_row = Ph_department_wise_stock::where(['item_id'=>$get_grn_purchase->item_id,'batch_no'=>$get_grn_purchase->batch_no,'add_date'=>$today_date])->first();
                                if($dep_stock_row)
                                {
                                    ########## update data in department wise stock
                                    $dep_stock_update['loose_qty'] = $balance_qty;
                                    $dep_stock_update['ptr'] = $ptr;
                                    $dep_stock_update['mrp'] = $mrp;
                                    $dep_stock_update['item_tax'] = $item_tax;
                                    $dep_stock_update['discount_percent'] = $discount_percent;
                                    $dep_stock_update['discount_amount'] = $discount_amount;
                                    Ph_department_wise_stock::where(['item_id'=>$get_grn_purchase->item_id,'batch_no'=>$get_grn_purchase->batch_no,'add_date'=>$today_date])->update($dep_stock_update);
                                }
                                else
                                {
                                    ########## insert data in department wise stock
                                    store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date);
                                }
                            }
                        }
                    }
                    else
                    {
                        echo "not insert data<br>";
                    }
                }
                if($return_flag==1)
                {

                    
                    // genrate qr code for grn returns
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode = $qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/grn_return/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                    ##########  insert grn return
                    $grn_return = new Ph_grn_return;
                    $grn_return->purhase_receipt_no = $purchase_receipt_no;
                    $grn_return->return_receipt_no = $return_receipt_no;
                    $grn_return->qr_code = $qrcode;
                    $grn_return->add_date = date("d-m-Y");
                    $grn_return->vendor_id = $post_data['vendor_id'];
                    $grn_return->party_to_return_id = $post_data['party_to_return'];
                    $grn_return->base_price = $return_base_price;
                    $grn_return->discount_amt = $return_discount;
                    $grn_return->tax_amt = $return_texamt;
                    $grn_return->round_of = '';
                    $grn_return->payable_amount = $return_payable_amt;
                    $grn_return->user_id = Auth()->User()->id;
                    $grn_return->user_name = Auth()->User()->name;
                    $grn_return->remarks = '';
                    $grn_return->timestamp = time();
                    $grn_return->save();
                }
                Ph_grn_return_session_cart::where(['session_id'=>$grn_return_cart])->delete();
                $request->session()->forget('grn_return_cart');
                
                $other_url = url("pharmacy/transaction/puchase/".$grn_return->id."/grn-return-invoice/".$grn_return->timestamp);
                return $response = [
                    'code' => 200,
                    'msg'=> 'GRN Return Successfully.',
                    'status' => 'success',
                    'other_url'=>$other_url
                ];
            });
            if($transaction_qry['code']==200)
            {
                return redirect()->back()->with(['success'=>"GRN Return Successfully.","other_url"=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
        }
    }
    function grn_return_invoice(Request $request,$id,$time_stmp)
    {
        $page_data = get_current_page_data();
        $result = Ph_grn_return::where(['id'=>$id,'timestamp'=>$time_stmp])->first();
        return view('pharmacy/grn_return_invoice',['result'=>$result]);
    }
    
}
?>
