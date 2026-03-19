<?php

namespace App\Http\Controllers\Store\Transaction;

use App\Http\Controllers\Store\MasterStoreController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use QRCode;

use App\Models\Store\{
    Store_item_master,
    Store_item_type_master,
    Store_store_unit_master,
    Store_unit_converter_master,
    Store_company_master,
    Store_rack,
    Store_vendor_type_master,
    Store_vendor_master,
    Store_tax_master,
    StoreDirectGrnSessionCart,
    StoreDirectGrnPurchase,
    StoreDirectGrnPurchaseCart,
    StoreGrnBatch,
    StoreGrnBatchTransaction,
    StoreReleasePoCart,
    StoreReleasePo,
    Store_intra_store_return,
    Store_intra_store_return_cart
};
use App\Models\{
    User,
};
error_reporting(0);
class Store extends MasterStoreController
{
    function grn(Request $request, $id='', $timestamp='')
    {
        $page_data = get_current_page_data();
        $page_data['release_po'] = StoreReleasePo::where(['status'=>0])->get();
        $page_data['users'] = User::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        $row = StoreReleasePo::where(['id'=>$id,'time_stamps'=>$timestamp,'status'=>0])->first();
        if($row==true)
        {
            $row = StoreReleasePo::where(['id'=>$id,'time_stamps'=>$timestamp])->first();
            $page_data['release_po_cart'] = StoreReleasePoCart::where(['receipt_no'=>$row->receipt_no])->get();
            return view('store/transaction/grn',['page_data'=>$page_data,'row'=>$row]);
        }
        else
        {
            return view('store/transaction/grn',['page_data'=>$page_data]);
        } 
    }
    function store_grn_purchase(Request $request)
    {
        $post_data = $request->post();
        $response = [];
        
        $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            ##########  check session data exist or not 
            if(@$post_data['total_cart']>0 || @$post_data['total_cart']=='')
            {
                $rel_po = StoreReleasePo::where(['po_no'=>$post_data['po_no']])->first();
                $grn_no = 'CDSRV'.time();
                $total_ptr_amt = 0; $total_mrp_amt = 0; $total_discount_amt = 0;
                $total_ptr_tax = 0; $total_mrp_tax = 0;
                for($j=1; $j<=$post_data['total_cart']; $j++)
                {
                    $rel_po_cart = StoreReleasePoCart::where(['order_id'=>$post_data['order_id_'.$j]])->first();
                    if($rel_po_cart==true)
                    {
                        StoreReleasePoCart::where(['order_id'=>$post_data['order_id_'.$j]])->update(['status'=>1]);
                        $net_ptr_amt = $post_data['grn_require_qty_'.$j] * $rel_po_cart->ptr_price;
                        $net_mrp_amt = $post_data['grn_require_qty_'.$j] * $rel_po_cart->mrp_price;
                        $ptr_tax_amt = ($net_ptr_amt * $rel_po_cart->gst_tax_percent) /100;
                        $mrp_tax_amt = ($net_mrp_amt * $rel_po_cart->gst_tax_percent) /100;
                        if($rel_po_cart->ptr_discount_type=='percent')
                        {
                            $ptr_discount_amt = ($net_ptr_amt * $rel_po_cart->ptr_discount_type_amt) /100;
                        }
                        if($rel_po_cart->ptr_discount_type=='fixed')
                        {
                            $ptr_discount_amt = $rel_po_cart->ptr_discount_type_amt;
                        }
                        $tax_on_discunt_amt = ($ptr_discount_amt * $rel_po_cart->gst_tax_percent) /100;
                        $total_ptr_amt += $net_ptr_amt;
                        $total_mrp_amt += $net_mrp_amt;
                        $total_discount_amt += $ptr_discount_amt;
                        $total_ptr_tax_amt += $ptr_tax_amt;
                        $total_mrp_tax_amt += $mrp_tax_amt;

                        $db = new StoreDirectGrnPurchaseCart;
                        $db->grn_number = $grn_no;
                        $db->invoice_no = $post_data['invoice_no'];
                        $db->po_no = $post_data['po_no'];
                        $db->vendor_id = $rel_po->vendor_code;
                        $db->vendor_name = $rel_po->vendor_name;
                        $db->receiver_id = $post_data['receiver_id'];
                        $db->receiver_name = get_user_by_id($post_data['receiver_id'])->id;
                        $db->order_id = time().$i++;
                        $db->item_id = $rel_po_cart->item_id;
                        $db->item_code = get_store_item_master_by_id($rel_po_cart->item_id)->code;
                        $db->item_name = $rel_po_cart->item_name;
                        $db->item_unit_id = $rel_po_cart->unit_id;
                        $db->item_unit_name = $rel_po_cart->unit_name;
                        $db->batch_no = $post_data['batch_no_'.$j];
                        $db->model_no = $post_data['model_no_'.$j];
                        $db->exp_date = $post_data['exp_date_'.$j];
                        $db->company_id = $post_data['company_code_'.$j];
                        $db->company_name = get_store_company_master_by_code($post_data['company_code_'.$j])->name;
                        $db->request_qty = $post_data['grn_request_qty_'.$j];
                        $db->rquired_qty = $post_data['grn_require_qty_'.$j];
                        $db->free_qty = $post_data['grn_free_qty_'.$j];
                        $db->ptr_amt = $rel_po_cart->ptr_price;
                        $db->mrp_amt = $rel_po_cart->mrp_price;
                        $db->tax_on_ptr = $rel_po_cart->tax_on_ptr;
                        $db->tax_on_mrp = $rel_po_cart->tax_on_mrp;
                        $db->discount_type = $rel_po_cart->ptr_discount_type;
                        $db->discount_type_amt = $rel_po_cart->ptr_discount_type_amt;
                        $db->discount_amt = $ptr_discount_amt;
                        $db->tax_on_disount = $tax_on_discunt_amt;
                        $db->tax_id = $rel_po_cart->gst_tax_percent;
                        $db->ptr_total_amt = $net_ptr_amt; 
                        $db->ptr_tax_amt = $ptr_tax_amt;
                        $db->ptr_net_amt = ($net_mrp_amt + $ptr_discount_amt) - ($tax_on_discunt_amt -$ptr_tax_amt);
                        $db->mrp_total_amt = $net_mrp_amt;
                        $db->mrp_tax_amt = $mrp_tax_amt;
                        $db->mrp_net_amt = $net_mrp_amt + $mrp_tax_amt;
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->center_code = Auth()->User()->center_code;
                        $db->status = 0;
                        $db->grn_type = 'GRN';                             
                        $db->timestamp = time();
                        $db->save();
                    }
                }
                
                $after_discount_bill_amt = $total_ptr_amt - $total_discount_amt;
                $on_bill_discount_in_rupees = 0;
                if($post_data['on_bill_discount_percent']!=null)
                {
                    $on_bill_discount_in_rupees = ($after_discount_bill_amt * $post_data['on_bill_discount_percent'])/100;
                }
                $after_on_bill_discount_total_amt = ($after_discount_bill_amt - $on_bill_discount_in_rupees) + $post_data['extra_amount'];
                StoreReleasePo::where(['po_no'=>$post_data['po_no']])->update(['status'=>1]);
                $qr_code_name = time().mt_rand(00,99);
                $qrcode=$qr_code_name.'.png';
                $path= website_setting()->assets.'/qr_code/store_grn_purchase/'.$qr_code_name.'.png';
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                $dbI = new StoreDirectGrnPurchase;
                $dbI->grn_number = $grn_no;
                $dbI->qr_code = $qrcode;
                $dbI->invoice_date = $post_data['invoice_date'];
                $dbI->invoice_no = $post_data['invoice_no'];
                $dbI->po_no = $post_data['po_no'];
                $dbI->vendor_id = $rel_po->vendor_code;
                $dbI->vendor_name = $rel_po->vendor_name;
                $dbI->gate_no = $post_data['gate_number'];
                $dbI->challan_no = $post_data['challan_no'];
                $dbI->challan_date = $post_data['challan_date'];
                $dbI->receiver_id = $post_data['receiver_id'];
                $dbI->receiver_name = get_user_by_id($post_data['receiver_id'])->name;
                $dbI->total_ptr_amt = $total_ptr_amt;
                $dbI->total_mrp_amt = $total_mrp_amt;
                $dbI->total_discount_amt = $total_discount_amt;
                $dbI->total_ptr_tax_amt = $total_ptr_tax_amt;
                $dbI->total_mrp_tax_amt = $total_mrp_tax_amt;
                $dbI->on_bill_discount_in_percent = $post_data['on_bill_discount_percent'];
                $dbI->on_bill_discount_in_rupees =  $post_data['on_bill_discount_rupees'];;
                $dbI->extra_flight = $post_data['flight'];
                $dbI->extra_transport = $post_data['transport'];
                $dbI->extra_fuel = $post_data['fule'];
                $dbI->extra_other = $post_data['others'];
                $dbI->total_extra_amount = $post_data['extra_amount'];
                $dbI->round_of = '';
                $dbI->credit_note = '';
                $dbI->payable_amount =  $after_on_bill_discount_total_amt;
                $dbI->payment_type = $post_data['payment_type'];
                $dbI->due_amount =  $after_on_bill_discount_total_amt;
                $dbI->created_by_id = Auth()->User()->id;
                $dbI->created_by_name = Auth()->User()->name;
                $dbI->center_code = Auth()->User()->center_code;
                $dbI->time_stamps = time();
                $dbI->grn_type = 'GRN';
                $dbI->status = 0;
                $ins_qry = $dbI->save();
                return $response = [
                    'status' => 200,
                    'msg'=> 'Item Purchase Successfully.',
                    'grn_no'=>$grn_no,
                    'last_id'=>$dbI->id,
                ];
            }
            else
            {
                return $response = [
                    'status' => 201,
                    'msg'=> 'No Item Added yet.',
                ];
            }
        });
        if($transaction_qry['status']==200)
        {
            $other_url = $transaction_qry['grn_no'].'/direct-grn-invoice/'.$transaction_qry['last_id'];
            return redirect('store/transaction/store/grn')->with(['success'=>'Item Purchased Successfully.','other_url'=>$other_url]);
        }
        else
        {
            return redirect()->back()->with('error',"Item not added Yet.");
        }
        
    }
    function direct_grn(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['taxes'] = Store_tax_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['vendors'] = Store_vendor_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['users'] = User::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        if($postData = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($postData['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($postData['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($postData['grn_no']!='')
            {
                $query->where(['grn_number'=>$postData['grn_no']]);
            }
            if($postData['vendor_code']!='')
            {
                $query->where(['vendor_id'=>$postData['vendor_code']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/transaction/direct_grn',['results'=>$results,'page_data'=>$page_data,'post_data'=>$postData]);
        }
        else
        {
            return view('store/transaction/direct_grn',['results'=>$results,'page_data'=>$page_data]);
        }
        
    }
    function reset_direct_grn(Request $request)
    {
        StoreDirectGrnSessionCart::where(['session_id'=>$request->session()->get('store_direct_grn_session_id')])->delete();
        return redirect('store/transaction/store/direct-grn');
    }

    // ==========================================
    // STEP 1: Save item to session cart (Add button)
    // WARRANTY FIELDS ADDED HERE
    // ==========================================
    function store_direct_grn_in_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            ##########  check session data exist or not 
            if(empty($request->session()->get('store_direct_grn_session_id')))
            {
                $request->session()->put('store_direct_grn_session_id', mt_rand(00000000,99999999));
                $store_direct_grn_session_id = $request->session()->get('store_direct_grn_session_id');
            }
            else
            {
                $store_direct_grn_session_id = $request->session()->get('store_direct_grn_session_id');
            }
            $store_unit = get_store_store_unit_master_by_id($data['store_item_unit_id']);
            $store_item = get_store_item_master_by_id($data['store_item_id']);
            if($store_unit==false || $store_item==false)
            {
                echo "Invalid Item name or Item unit. please try again.";
            }
            else
            {
                $session_cart_row = StoreDirectGrnSessionCart::where(['session_id'=>$store_direct_grn_session_id,'item_id'=>$data['store_item_id'],'batch_no'=>$data['batch_no']])->first();
                if($session_cart_row==true)
                {
                    echo "This item already inserted into cart";
                }
                else
                {
                    $item_id = $data['store_item_id'];
                    $item_code = get_store_item_master_by_id($data['store_item_id'])->code;
                    $batch_no = $data['batch_no'];

                    $batch = DB::table('store_grn_batches')->where(['batch_no'=>$batch_no])->first();
                    if($batch==true && $batch->item_id!=$item_id)
                    {
                        echo "This Batch Already Exists with Another Item.";
                    }
                    else
                    {
                        $ptr_total_amt = $data['required_qty'] * $data['ptr_price'];
                        $mrp_total_amt = $data['required_qty'] * $data['mrp_price'];
                        $ptr_discount_amt = 0; $ptr_tax_amt = 0;
                        if($data['discount_type']=='percent')
                        {
                            $ptr_discount_amt = ($ptr_total_amt * $data['discount_type_amt'])/100;
                        }
                        if($data['discount_type']=='fixed')
                        {
                            $ptr_discount_amt = $data['discount_type_amt'];
                        }
                        $tax_percent = get_store_tax_masters_by_item_id($data['tax_id'])->name;
                        if($data['tax_id']!='' && $data['tax_on_ptr']=='on')
                        {
                            $ptr_tax_amt = ($ptr_total_amt * $tax_percent)/100;
                        }
                        if($data['tax_id']!='' && $data['tax_on_mrp']=='on')
                        {
                            $mrp_tax_amt = ($mrp_total_amt * $tax_percent)/100;
                        }

                        // ===== WARRANTY: parse start date & expiry date (dd-mm-yyyy → Y-m-d) =====
                        $warranty_start = null;
                        $warranty_expiry = null;
                        if (!empty($data['warranty_start_date'])) {
                            $d = DateTime::createFromFormat('d-m-Y', $data['warranty_start_date']);
                            $warranty_start = $d ? $d->format('Y-m-d') : null;
                        }
                        if (!empty($data['warranty_expiry_date'])) {
                            $d = DateTime::createFromFormat('d-m-Y', $data['warranty_expiry_date']);
                            $warranty_expiry = $d ? $d->format('Y-m-d') : null;
                        }
                        // ========================================================================

                        $db = new StoreDirectGrnSessionCart;
                        $db->session_id = $store_direct_grn_session_id;
                        $db->item_id = $data['store_item_id'];
                        $db->item_code = get_store_item_master_by_id($data['store_item_id'])->code;
                        $db->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                        $db->item_unit_id = $data['store_item_unit_id'];
                        $db->item_unit_name = strtoupper(get_store_store_unit_master_by_id($data['store_item_unit_id'])->name);
                        $db->batch_no = $data['batch_no'];
                        $db->model_no = $data['model_no'];
                        $db->exp_date = $data['exp_date'];
                        $db->company_id = $data['item_company_code'];
                        $db->company_name = strtoupper(get_store_company_master_by_code($data['item_company_code'])->name);
                        $db->rquired_qty = $data['required_qty'];
                        $db->free_qty = $data['free_qty'];
                        $db->ptr_amt = $data['ptr_price'];
                        $db->mrp_amt = $data['mrp_price'];
                        $db->tax_on_ptr = $data['tax_on_ptr'];
                        $db->tax_on_mrp = $data['tax_on_mrp'];
                        $db->discount_type = $data['discount_type'];
                        $db->discount_type_amt = $data['ptr_discount_type_amt'];
                        $db->discount_amt = $data['ptr_discount_amount'];
                        $db->tax_on_disount = $data['tax_on_discount'];
                        $db->tax_id = $data['tax_id'];
                        $db->tax_amt =  $tax_percent;
                        $db->ptr_total_amt = $ptr_total_amt;
                        $db->ptr_tax_amt = $ptr_tax_amt;
                        $db->ptr_net_amt = $ptr_total_amt + $ptr_tax_amt;
                        $db->mrp_total_amt = $mrp_total_amt;
                        $db->mrp_tax_amt = $mrp_tax_amt;
                        $db->mrp_net_amt = $mrp_total_amt + $mrp_tax_amt;
                        // ===== WARRANTY FIELDS (NEW) =====
                        $db->warranty_months      = !empty($data['warranty_months']) ? intval($data['warranty_months']) : null;
                        $db->warranty_type        = !empty($data['warranty_type']) ? $data['warranty_type'] : null;
                        $db->warranty_start_date  = $warranty_start;
                        $db->warranty_expiry_date = $warranty_expiry;
                        $db->warranty_remarks     = !empty($data['warranty_remarks']) ? $data['warranty_remarks'] : null;
                        // =================================
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->center_code = Auth()->User()->center_code;
                        $db->timestamp = time();
                        $db->save();
                        echo "Item Added Successfully";
                    }
                }
            }
        }
    }

    function edit_store_direct_grn_cart_item(Request $request)
    {
        $data = $request->post();
        $row = StoreDirectGrnSessionCart::where(['id'=>$request->post('request_id')])->first();
        $response = [
            'status' => 200,
            'data'=>$row,
            'msg'=>'valid data'
        ];
        return json_encode($response);
    }

    // ==========================================
    // STEP 2: Update item in session cart (Update button)
    // WARRANTY FIELDS ADDED HERE
    // ==========================================
    function update_direct_grn_in_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            $store_unit = get_store_store_unit_master_by_id($data['store_item_unit_id']);
            $store_item = get_store_item_master_by_id($data['store_item_id']);
            if($store_unit==false || $store_item==false)
            {
                echo "Invalid Item name or Item unit. please try again.";
            }
            else
            {
                $store_direct_grn_session_id = $request->session()->get('store_direct_grn_session_id');
                $session_cart_row = '';
                if($session_cart_row==true)
                {
                    echo "This item already inserted into cart";
                }
                else
                {
                    $ptr_total_amt = $data['required_qty'] * $data['ptr_price'];
                    $mrp_total_amt = $data['required_qty'] * $data['mrp_price'];
                    $ptr_discount_amt = 0; $ptr_tax_amt = 0;
                    if($data['discount_type']=='percent')
                    {
                        $ptr_discount_amt = ($ptr_total_amt * $data['discount_type_amt'])/100;
                    }
                    if($data['discount_type']=='fixed')
                    {
                        $ptr_discount_amt = $data['discount_type_amt'];
                    }
                    $tax_percent = get_store_tax_masters_by_item_id($data['tax_id'])->name;
                    if($data['tax_id']!='' && $data['tax_on_ptr']=='on')
                    {
                        $ptr_tax_amt = ($ptr_total_amt * $tax_percent)/100;
                    }
                    if($data['tax_id']!='' && $data['tax_on_mrp']=='on')
                    {
                        $mrp_tax_amt = ($mrp_total_amt * $tax_percent)/100;
                    }
                    $net_amount = $data['required_qty'] * $data['ptr_price'];
                    $discount_amt = 0;
                    if($data['discount_type']=='percent')
                    {
                        $discount_amt = ($net_amount * $data['ptr_discount_type_amt'])/100;
                    }
                    if($data['discount_type']=='fixed')
                    {
                        $discount_amt = $data['ptr_discount_type_amt'];
                    }

                    // ===== WARRANTY: parse dates for update =====
                    $warranty_start = null;
                    $warranty_expiry = null;
                    if (!empty($data['warranty_start_date'])) {
                        $d = DateTime::createFromFormat('d-m-Y', $data['warranty_start_date']);
                        $warranty_start = $d ? $d->format('Y-m-d') : null;
                    }
                    if (!empty($data['warranty_expiry_date'])) {
                        $d = DateTime::createFromFormat('d-m-Y', $data['warranty_expiry_date']);
                        $warranty_expiry = $d ? $d->format('Y-m-d') : null;
                    }
                    // ============================================

                    $db['item_id'] = $data['store_item_id'];
                    $db['item_code'] = get_store_item_master_by_id($data['store_item_id'])->code;
                    $db['item_name'] = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                    $db['item_unit_id'] = $data['store_item_unit_id'];
                    $db['item_unit_name'] = strtoupper(get_store_store_unit_master_by_id($data['store_item_unit_id'])->name);
                    $db['batch_no'] = $data['batch_no'];
                    $db['model_no'] = $data['model_no'];
                    $db['exp_date'] = $data['exp_date'];
                    $db['company_id'] = $data['item_company_code'];
                    $db['company_name'] = strtoupper(get_store_company_master_by_code($data['item_company_code'])->name);
                    $db['rquired_qty'] = $data['required_qty'];
                    $db['free_qty'] = $data['free_qty'];
                    $db['ptr_amt'] = $data['ptr_price'];
                    $db['mrp_amt'] = $data['mrp_price'];
                    $db['tax_on_ptr'] = $data['tax_on_ptr'];
                    $db['tax_on_mrp'] = $data['tax_on_mrp'];
                    $db['tax_on'] = $data['tax_on'];
                    $db['discount_type'] = $data['discount_type'];
                    $db['discount_type_amt'] = $data['discount_type_amt'];
                    $db['discount_amt'] = $discount_amt;
                    $db['tax_on_disount'] = $data['tax_on_discount'];
                    $db['tax_id'] = $data['tax_id'];
                    $db['tax_amt'] =  $tax_percent;
                    $db['total_tax_amount'] = '';
                    $db['net_amount'] =  $net_amount;
                    $db['ptr_total_amt'] = $ptr_total_amt;
                    $db['ptr_tax_amt'] = $ptr_tax_amt;
                    $db['ptr_net_amt'] = $ptr_total_amt + $ptr_tax_amt;
                    $db['mrp_total_amt'] = $mrp_total_amt;
                    $db['mrp_tax_amt'] = $mrp_tax_amt;
                    $db['mrp_net_amt'] = $mrp_total_amt + $mrp_tax_amt;
                    // ===== WARRANTY FIELDS (NEW) =====
                    $db['warranty_months']      = !empty($data['warranty_months']) ? intval($data['warranty_months']) : null;
                    $db['warranty_type']        = !empty($data['warranty_type']) ? $data['warranty_type'] : null;
                    $db['warranty_start_date']  = $warranty_start;
                    $db['warranty_expiry_date'] = $warranty_expiry;
                    $db['warranty_remarks']     = !empty($data['warranty_remarks']) ? $data['warranty_remarks'] : null;
                    // =================================
                    StoreDirectGrnSessionCart::where(['id'=>$data['session_cart_id']])->update($db);
                    echo "Item update Successfully";
                }
            }
        }
    }

    function remove_store_direct_grn_cart_item(Request $request)
    {
        StoreDirectGrnSessionCart::where(['id'=>$request->post('request_id')])->delete();
        echo "Item removed Successfully";
    }

    // ==========================================
    // STEP 3: Final submit — copy session cart to purchase cart
    // WARRANTY FIELDS ADDED HERE
    // ==========================================
    function store_direct_grn_purchase(Request $request)
    {
        $post_data = $request->post();
        $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            $store_direct_grn_session_id = $request->session()->get('store_direct_grn_session_id');
            $results = StoreDirectGrnSessionCart::where(['session_id'=>$store_direct_grn_session_id])->get();
            $row = StoreDirectGrnPurchase::where(['invoice_no'=>$post_data['invoice_no'],'vendor_id'=>$post_data['vendor_code']])->first();
            if($row->status==1 && $row->cancellation_status==0)
            {
                return $response = [
                    'status' => 202,
                    'msg'=> 'Invoice Number Already Exists',
                ];
            }
            else if($row->status==1 && $row->cancellation_status==1)
            {
                return $response = [
                    'status' => 202,
                    'msg'=> 'Invoice Number go for Approval',
                ];
            }
            else
            {
                if(count($results)>0)
                {
                    $grn_no = 'CDSRV'.time();
                    $i=1; $gross_amt = 0; $discount_amt = 0; $tax_amt = 0; $total_amt = 0;
                    $total_ptr_amt = 0; $total_mrp_amt = 0; $total_mrp_tax_amt = 0;
                    $total_ptr_tax_amt = 0;
                    foreach($results as $result)
                    {
                        ##########  insert data store direct grn purchase cart table
                        $db = new StoreDirectGrnPurchaseCart;
                        $db->grn_number = $grn_no;
                        $db->invoice_no = $post_data['invoice_no'];
                        $db->vendor_id = $post_data['vendor_code'];
                        $db->vendor_name = @get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                        $db->receiver_id = $post_data['receiver_id'];
                        $db->receiver_name = get_user_by_id($post_data['receiver_id'])->id;
                        $db->order_id = time().$i++;
                        $db->item_id = $result->item_id;
                        $db->item_code = $result->item_code;
                        $db->item_name = $result->item_name;
                        $db->item_unit_id = $result->item_unit_id;
                        $db->item_unit_name = $result->item_unit_name;
                        $db->batch_no = $result->batch_no;
                        $db->model_no = $result->model_no;
                        $db->exp_date = $result->exp_date;
                        $db->company_id = $result->company_id;
                        $db->company_name = $result->company_name;
                        $db->rquired_qty = $result->rquired_qty;
                        $db->free_qty = $result->free_qty;
                        $db->ptr_amt = $result->ptr_amt;
                        $db->mrp_amt = $result->mrp_amt;
                        $db->tax_on = $result->tax_on;
                        $db->tax_on_ptr = $result->tax_on_ptr;
                        $db->tax_on_mrp = $result->tax_on_mrp;
                        $db->discount_type = $result->discount_type;
                        $db->discount_type_amt = $result->discount_type_amt;
                        $db->discount_amt = $result->discount_amt;
                        $db->tax_on_disount = $result->tax_on_disount;
                        $db->tax_id = $result->tax_id;
                        $db->tax_amt = get_store_tax_masters_by_item_id($result->tax_id)->name;
                        $db->ptr_total_amt = $result->ptr_total_amt;
                        $db->ptr_tax_amt = $result->ptr_tax_amt;
                        $db->ptr_net_amt = $result->ptr_net_amt;
                        $db->mrp_total_amt = $result->mrp_total_amt;
                        $db->mrp_tax_amt = $result->mrp_tax_amt;
                        $db->mrp_net_amt = $result->mrp_net_amt;
                        $db->total_tax_amount = $result->total_tax_amount;
                        $db->net_amount = $result->net_amount;
                        $db->grn_type = 'DIRECT GRN';
                        // ===== WARRANTY FIELDS (NEW) — copied from session cart =====
                        $db->warranty_months      = $result->warranty_months;
                        $db->warranty_type        = $result->warranty_type;
                        $db->warranty_start_date  = $result->warranty_start_date;
                        $db->warranty_expiry_date = $result->warranty_expiry_date;
                        $db->warranty_remarks     = $result->warranty_remarks;
                        // =============================================================
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->center_code = Auth()->User()->center_code;
                        $db->timestamp = time();
                        $db->save();

                        ########### check batch item exist or not
                        $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($result->item_id,$result->item_code,$result->batch_no);
                        $total_quantity = 0;
                        if($batch==true)
                        {
                            $quantity = $result->rquired_qty + $result->free_qty;
                            $total_quantity = $batch->total_quantity + $quantity;
                            $dbBatchUp['total_quantity'] = $total_quantity;
                            StoreGrnBatch::where(['item_id'=>$result->item_id, 'item_code'=>$result->item_code,'batch_no'=>$result->batch_no])->update($dbBatchUp);
                        }
                        else
                        {
                            $total_quantity = $result->rquired_qty + $result->free_qty;
                            $dbBatch = new StoreGrnBatch;
                            $dbBatch->item_id = $result->item_id;
                            $dbBatch->item_code = $result->item_code;
                            $dbBatch->item_name = $result->item_name;
                            $dbBatch->item_unit_id = $result->item_unit_id;
                            $dbBatch->item_unit_name = $result->item_unit_name;
                            $dbBatch->batch_no = $result->batch_no;
                            $dbBatch->model_no = $result->model_no;
                            $dbBatch->exp_date = $result->exp_date;
                            $dbBatch->company_id = $result->company_id;
                            $dbBatch->company_name = $result->company_name;
                            $dbBatch->total_quantity = $total_quantity;
                            $dbBatch->ptr_amt = $result->ptr_amt;
                            $dbBatch->mrp_amt = $result->mrp_amt;
                            $dbBatch->tax_id = $result->tax_id;
                            $dbBatch->tax_amt = $result->tax_amt;
                            $dbBatch->save();
                        }
                        $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch($result->item_id, $result->item_code,$result->batch_no);
                        if($item_stock==true)
                        {
                            $dbStock['item_id'] = $result->item_id;
                            $dbStock['batch_no'] = $result->batch_no;
                            $dbStock['opening_balance'] = $item_stock->opening_balance;
                            $dbStock['purchase_receive'] = $item_stock->purchase_receive + $result->rquired_qty + $result->free_qty;
                            $dbStock['purchase_return'] = $item_stock->purchase_return;
                            $dbStock['issue_item'] = $item_stock->issue_item;
                            $dbStock['issue_return'] = $item_stock->issue_return;
                            $this->update_data_in_store_item_stock($dbStock);
                        }
                        else
                        {
                            $dbStock['item_id'] = $result->item_id;
                            $dbStock['batch_no'] = $result->batch_no;
                            $dbStock['opening_balance'] = 0;
                            $dbStock['purchase_receive'] = $total_quantity;
                            $dbStock['purchase_return'] = $item_stock->purchase_return;
                            $dbStock['issue_item'] = $item_stock->issue_item;
                            $dbStock['issue_return'] = $item_stock->issue_return;
                            $this->insert_data_in_store_item_stock($dbStock);
                        }
                        $dbBatchTrxn['transaction_by'] = 'Direct Grn Purchase';
                        $dbBatchTrxn['reason'] = 'add item into item by direct grn purchase';
                        $dbBatchTrxn['item_id'] = $result->item_id;
                        $dbBatchTrxn['batch_no'] = $result->batch_no;
                        $dbBatchTrxn['model_no'] = $result->model_no;
                        $dbBatchTrxn['exp_date'] = $result->exp_date;
                        $dbBatchTrxn['company_id'] = $result->company_id;
                        $dbBatchTrxn['company_name'] = $result->company_name;
                        $dbBatchTrxn['transaction_type'] ='Credit';
                        $dbBatchTrxn['credit_quantity'] = $result->rquired_qty + $result->free_qty;
                        $dbBatchTrxn['debit_quantity'] = 0;
                        $dbBatchTrxn['balance_quantity'] = $total_quantity;
                        $dbBatchTrxn['ptr_amt'] = $result->ptr_amt;
                        $dbBatchTrxn['mrp_amt'] = $result->mrp_amt;
                        $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);
                        $gross_amt += $result->ptr_total_amt;
                        $discount_amt += $result->discount_amt;
                        $total_amt += $result->net_amount - $result->discount_amt;
                        $net_amount = ($result->ptr_total_amt + $result->ptr_tax_amt) - $result->discount_amt;
                        $total_net_amt += $net_amount;
                        $total_ptr_amt +=$result->ptr_total_amt;
                        $total_mrp_amt +=$result->mrp_total_amt;
                        $total_ptr_tax_amt += $result->ptr_tax_amt;
                        $total_mrp_tax_amt += $result->mrp_tax_amt;
                    }
                    $after_discount_bill_amt = ($gross_amt + $total_ptr_tax_amt) - $discount_amt;
                    $on_bill_discount_in_rupees = 0;
                    if($post_data['on_bill_discount_percent']!=null)
                    {
                        $on_bill_discount_in_rupees = ($after_discount_bill_amt * $post_data['on_bill_discount_percent'])/100;
                    }
                    $after_on_bill_discount_total_amt = ($after_discount_bill_amt - $on_bill_discount_in_rupees) + $post_data['extra_amount'];
                    
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/store_grn_purchase/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                    $dbI = new StoreDirectGrnPurchase;
                    $dbI->grn_number = $grn_no;
                    $dbI->qr_code = $qrcode;
                    $dbI->invoice_date = $post_data['invoice_date'];
                    $dbI->invoice_no = $post_data['invoice_no'];
                    $dbI->vendor_id = $post_data['vendor_code'];
                    $dbI->vendor_name = get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                    $dbI->gate_no = $post_data['gate_name'];
                    $dbI->challan_no = $post_data['challan_no'];
                    $dbI->challan_date = $post_data['challan_date'];
                    $dbI->receiver_id = $post_data['receiver_id'];
                    $dbI->receiver_name = get_user_by_id($post_data['receiver_id'])->name;
                    $dbI->gross_amount = $gross_amt;
                    $dbI->total_ptr_amt = $total_ptr_amt;
                    $dbI->total_mrp_amt = $total_mrp_amt;
                    $dbI->total_discount_amt = $discount_amt;
                    $dbI->total_ptr_tax_amt = $total_ptr_tax_amt;
                    $dbI->total_mrp_tax_amt = $total_mrp_tax_amt;
                    $dbI->item_wise_discount = $discount_amt;
                    $dbI->total_amount = $after_discount_bill_amt;
                    $dbI->on_bill_discount_in_percent = $post_data['on_bill_discount_percent'];
                    $dbI->on_bill_discount_in_rupees =  $on_bill_discount_in_rupees;
                    $dbI->extra_flight = $post_data['flight'];
                    $dbI->extra_transport = $post_data['transport'];
                    $dbI->extra_fuel = $post_data['fule'];
                    $dbI->extra_other = $post_data['others'];
                    $dbI->total_extra_amount = $post_data['extra_amount'];
                    $dbI->round_of = '';
                    $dbI->credit_note = '';
                    $dbI->payable_amount =  $after_on_bill_discount_total_amt;
                    $dbI->payment_type = $post_data['payment_type'];
                    $dbI->due_amount =  $after_on_bill_discount_total_amt;
                    $dbI->grn_type = 'DIRECT GRN';
                    $dbI->created_by_id = Auth()->User()->id;
                    $dbI->created_by_name = Auth()->User()->name;
                    $dbI->center_code = Auth()->User()->center_code;
                    $dbI->time_stamps = time();
                    $ins_qry = $dbI->save();
                    StoreDirectGrnSessionCart::where(['session_id'=>$store_direct_grn_session_id])->delete();
                    return $response = [
                        'status' => 200,
                        'msg'=> 'Item Purchase Successfully.',
                        'grn_no'=>$grn_no,
                        'last_id'=>$dbI->id,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'No Item Added yet.',
                    ];
                }
            }
        });
        if($transaction_qry['status']==200)
        {
            $other_url = $transaction_qry['grn_no'].'/direct-grn-invoice/'.$transaction_qry['last_id'];
            return redirect()->back()->with(['success'=>'Item Purchased Successfully.','other_url'=>$other_url]);
        }
        else
        {
            return redirect()->back()->with('error',$transaction_qry['msg']);
        }
        
    }
    function direct_grn_invoice($grn_no,$id)
    {
        $page_data = get_current_page_data();
        $result = StoreDirectGrnPurchase::where(['grn_number'=>$grn_no,'id'=>$id])->first();
        if($result)
        {
            return view('store/transaction/direct_grn_invoice',['result'=>$result,'page_data'=>$page_data]);
        }
        else
        {
            return redirect()->back()->with('error',"Invalid url");
        }
    }

    function grn_approve(Request $request, $id='', $timestamp='')
    {
        $page_data = get_current_page_data();
        $page_data['release_po'] = StoreDirectGrnPurchase::where(['status'=>0])->get();
        $page_data['users'] = User::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        $row = StoreDirectGrnPurchase::where(['id'=>$id,'time_stamps'=>$timestamp,'status'=>0])->first();
        if($row==true)
        {
            $page_data['grn_carts'] = StoreDirectGrnPurchaseCart::where(['grn_number'=>$row->grn_number])->get();
            return view('store/transaction/grn_approve',['page_data'=>$page_data,'row'=>$row]);
        }
        else
        {
            return view('store/transaction/grn_approve',['page_data'=>$page_data]);
        } 
    }
    function grn_cancel(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data=$request->post())
        {
            $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$post_data['grn_number'],'cancellation_status'=>0])->first();
            if($page_data['row'])
            {
                $page_data['carts'] = StoreDirectGrnPurchaseCart::where(['grn_number'=>$page_data['row']->grn_number])->get();
            }
            
        }
        return view('store/transaction/grn_cancel',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function store_grn_cancel(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data=$request->post())
        {
            $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$post_data['grn_no'],'cancellation_status'=>0])->first();
            if($page_data['row'])
            {
                $data['cancellation_status'] = 1;
                $data['cancelled_by_id'] = Auth()->User()->id;
                $data['cancelled_by_name'] = Auth()->User()->name;
                $data['cancelled_date'] = time();
                
                $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$post_data['grn_no'],'cancellation_status'=>0])->update($data);
                $page_data['carts'] = StoreDirectGrnPurchaseCart::where(['grn_number'=>$page_data['row']->grn_number])->update($data);
                return redirect('store/transaction/store/grn-cancel')->with(['success'=>' Grn Cancelled Successfully.']);
            }
            else
            {
                return redirect('store/transaction/store/grn-cancel')->with(['success'=>'Invalid Grn Number ']);
            }
        }
    }
    function grn_cancel_approve($grn_no='')
    {
        $page_data = get_current_page_data();
        if($grn_no)
        {
            $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$grn_no,'cancellation_status'=>1])->first();
            $page_data['carts'] = StoreDirectGrnPurchaseCart::where(['grn_number'=>$page_data['row']->grn_number])->get();
        }
        $page_data['grns'] = StoreDirectGrnPurchase::where(['cancellation_status'=>1])->get();
        return view('store/transaction/grn_cancel_approve',['page_data'=>$page_data]);
    }
    function store_grn_cancel_approve(Request $request,$grn_no)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data=$request->post())
        {
            $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$grn_no,'cancellation_status'=>1])->first();
            if($page_data['row'])
            {
                if($post_data['submit_btn']=='Cancel')
                {
                    $data['cancellation_status'] = 0;
                    $data['cancelled_by_id'] = '';
                    $data['cancelled_by_name'] = '';
                    $data['cancelled_date'] = '';
                    $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$grn_no,'cancellation_status'=>1])->update($data);
                    $page_data['carts'] = StoreDirectGrnPurchaseCart::where(['grn_number'=>$page_data['row']->grn_number])->update($data);
                }
                if($post_data['submit_btn']=='Approve')
                {
                    $carts = StoreDirectGrnPurchaseCart::where(['grn_number'=>$page_data['row']->grn_number])->get();
                    foreach($carts as $cart)
                    {
                        $UpCartData['cancellation_status'] = 2;
                        $UpCartData['approve_by_id'] = Auth()->User()->id;
                        $UpCartData['approve_by_name'] = Auth()->User()->name;
                        $UpCartData['approve_date'] = time();
                        StoreDirectGrnPurchaseCart::where(['id'=>$cart->id])->update($UpCartData);
                        $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($cart->item_id,$cart->item_code,$cart->batch_no);
                        $total_quantity = 0;
                        if($batch==true)
                        {
                            $total_quantity = $batch->total_quantity - ($cart->rquired_qty + $cart->free_qty);
                            $dbBatch['total_quantity'] = $total_quantity;
                            StoreGrnBatch::where(['item_id'=>$cart->item_id, 'item_code'=>$cart->item_code,'batch_no'=>$cart->batch_no])->update($dbBatch);
                            $dbBatchTrxn['transaction_by'] = 'Grn Cancelled';
                            $dbBatchTrxn['reason'] = 'Remove quantity By Grn Cancelled';         
                            $dbBatchTrxn['item_id'] = $batch->item_id;
                            $dbBatchTrxn['batch_no'] = $batch->batch_no;
                            $dbBatchTrxn['model_no'] = $batch->model_no;
                            $dbBatchTrxn['exp_date'] = $batch->exp_date;
                            $dbBatchTrxn['company_id'] = $batch->company_id;
                            $dbBatchTrxn['company_name'] = $batch->company_name;
                            $dbBatchTrxn['transaction_type'] ='Debit';
                            $dbBatchTrxn['credit_quantity'] = 0;
                            $dbBatchTrxn['debit_quantity'] = $cart->rquired_qty + $cart->free_qty;
                            $dbBatchTrxn['balance_quantity'] = $total_quantity;
                            $dbBatchTrxn['ptr_amt'] = $batch->ptr_amt;
                            $dbBatchTrxn['mrp_amt'] = $batch->mrp_amt;
                            $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);
                        }
                        $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch($cart->item_id, $cart->item_code,$cart->batch_no);
                        if($item_stock==true)
                        {
                            $dbStock['item_id'] = $cart->item_id;
                            $dbStock['batch_no'] = $cart->batch_no;
                            $dbStock['opening_balance'] = $item_stock->opening_balance;
                            $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                            $dbStock['purchase_return'] = $item_stock->purchase_return;
                            $dbStock['issue_item'] = $cart->rquired_qty + $cart->free_qty;
                            $dbStock['issue_return'] = $item_stock->issue_return;
                            $this->update_data_in_store_item_stock($dbStock);
                        }
                        else
                        {
                            $dbStock['item_id'] = $cart->item_id;
                            $dbStock['batch_no'] = $cart->batch_no;
                            $dbStock['opening_balance'] = 0;
                            $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                            $dbStock['purchase_return'] = $item_stock->purchase_return;
                            $dbStock['issue_item'] = $cart->rquired_qty + $cart->free_qty;;
                            $dbStock['issue_return'] = $item_stock->issue_return;
                            $this->insert_data_in_store_item_stock($dbStock);
                        }
                    }
                }
                $data['cancellation_status'] = 2;
                $data['approve_by_id'] = Auth()->User()->id;
                $data['approve_by_name'] = Auth()->User()->name;
                $data['approve_date'] = time();
                $page_data['row'] = StoreDirectGrnPurchase::where(['grn_number'=>$grn_no,'cancellation_status'=>1])->update($data);
                return redirect('store/transaction/store/grn-cancel-approve')->with(['success'=>' Grn Cancelled '.$post_data['submit_btn'].' Successfully.']);
            }
            else
            {
                return redirect('store/transaction/store/grn-cancel')->with(['success'=>'Invalid Grn Number ']);
            }
        }
    }
    function purchase_return()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/purchase_return',['results'=>$results,'page_data'=>$page_data]);
    }
    function purchase_return_approve()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/purchase_return_approve',['results'=>$results,'page_data'=>$page_data]);
    }
    function assets_tagging()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/assets_tagging',['results'=>$results,'page_data'=>$page_data]);
    }
    function update_invoice()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/update_invoice',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_store_receive(Request $request, $id='',$uid='')
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Store_intra_store_return::where(['status'=>1])->get();
        if($id || $uid)
        {
            $page_data['row'] = Store_intra_store_return::where(['id'=>$id,'uid'=>$uid,'status'=>1])->first();
            if($page_data['row']==true)
            {
                $page_data['carts'] = Store_intra_store_return_cart::where(['return_no'=>$page_data['row']->return_no,'status'=>1])->get();
                return view('store/transaction/store_store_receive',['page_data'=>$page_data]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid request no.");
            }
        }
        else
        {
            return view('store/transaction/store_store_receive',['page_data'=>$page_data]);
        }
    }
    function save_store_store_receive(Request $request, $id='',$uid='')
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            if($id || $uid)
            {
                $page_data['row'] = Store_intra_store_return::where(['id'=>$id,'uid'=>$uid,'status'=>1])->first();
                if($page_data['row']==true)
                {
                    $page_data['carts'] = Store_intra_store_return_cart::where(['return_no'=>$page_data['row']->return_no,'status'=>1])->get();
                    foreach($page_data['carts'] as $cart)
                    {
                        $store_item = DB::table('store_item_masters')->select('id','code')->where(['id'=>$cart->item_id])->first();
                        $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($cart->item_id,$store_item->code,$cart->batch_no);
                        $total_quantity = 0;
                        if($batch==true)
                        {
                            $total_quantity = $batch->total_quantity + $cart->return_qty;
                            $dbBatchUp['total_quantity'] = $total_quantity;
                            StoreGrnBatch::where(['item_id'=>$cart->item_id, 'item_code'=>$store_item->code,'batch_no'=>$cart->batch_no])->update($dbBatchUp);
                        }
                        $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch($cart->item_id, $store_item->code,$cart->batch_no);
                        if($item_stock==true)
                        {
                            $dbStockUp['item_id'] = $cart->item_id;
                            $dbStockUp['batch_no'] = $cart->batch_no;
                            $dbStockUp['opening_balance'] = $item_stock->opening_balance;
                            $dbStockUp['purchase_receive'] = $item_stock->purchase_receive + $cart->return_qty;
                            $dbStockUp['purchase_return'] = $item_stock->purchase_return;
                            $dbStockUp['issue_item'] = $item_stock->issue_item;
                            $dbStockUp['issue_return'] = $item_stock->issue_return;
                            $this->update_data_in_store_item_stock($dbStockUp);
                        }
                        else
                        {
                            $dbStock['item_id'] = $cart->item_id;
                            $dbStock['batch_no'] = $cart->batch_no;
                            $dbStock['opening_balance'] = 0;
                            $dbStock['purchase_receive'] = $total_quantity;
                            $dbStock['purchase_return'] = $item_stock->purchase_return;
                            $dbStock['issue_item'] = $item_stock->issue_item;
                            $dbStock['issue_return'] = $item_stock->issue_return;
                            $this->insert_data_in_store_item_stock($dbStock);
                        }
                        $dbBatchTrxn['transaction_by'] = 'Intra Store Return';
                        $dbBatchTrxn['reason'] = 'add item into item by Intra Store Return';
                        $dbBatchTrxn['item_id'] = $cart->item_id;
                        $dbBatchTrxn['batch_no'] = $cart->batch_no;
                        $dbBatchTrxn['model_no'] = $cart->model_no;
                        $dbBatchTrxn['exp_date'] = $cart->exp_date;
                        $dbBatchTrxn['company_id'] = $cart->company_id;
                        $dbBatchTrxn['company_name'] = $cart->company_name;
                        $dbBatchTrxn['transaction_type'] ='Credit';
                        $dbBatchTrxn['credit_quantity'] = $cart->return_qty;
                        $dbBatchTrxn['debit_quantity'] = 0;
                        $dbBatchTrxn['balance_quantity'] = $total_quantity;
                        $dbBatchTrxn['ptr_amt'] = $cart->ptr_amt;
                        $dbBatchTrxn['mrp_amt'] = $cart->mrp_amt;
                        $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);
                        Store_intra_store_return_cart::where(['id'=>$cart->id,'return_no'=>$page_data['row']->return_no,'status'=>1])->update(['status'=>2]);
                    }
                    $UpData['receive_by_id'] = Auth()->User()->id;
                    $UpData['receive_by_name'] = Auth()->User()->name;
                    $UpData['center_code'] = Auth()->User()->center_code;
                    $UpData['receive_remarks'] = $post_data['remarks'];
                    $UpData['receive_date'] = time();
                    $UpData['status'] = 2;
                    Store_intra_store_return::where(['id'=>$id,'uid'=>$uid,'status'=>1])->update($UpData);
                    return redirect('store/transaction/store/store-store-receive')->with('success',"Item Received Successfully.");
                }
                else
                {
                    return redirect()->back()->with('error',"Invalid request no.");
                }
            }
        }
    }
}
