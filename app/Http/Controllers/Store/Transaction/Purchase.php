<?php

namespace App\Http\Controllers\Store\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Pharmacy\Ph_intra_store;

use App\Models\Store\{
    StorePurchaseRequisitionSessionCart,
    StorePurchaseRequisitionCart,
    StorePurchaseRequisition,
    Store_vendor_master,
    Store_company_master,
    Store_tax_master,
    StoreCreatePoSessionCart,
    StoreCreatePoCart,
    StoreCreatePo,
    StoreReleasePo,
    StoreReleasePoCart,

};

use App\Models\{
    User,
};
class Purchase extends Controller
{
    function purchase_requisition()
    {
        $page_data = get_current_page_data();
        $page_data['intra_store'] = Ph_intra_store::get();
        $page_data['pre_reqs'] = StorePurchaseRequisition::whereIn('status',[0,1,2])->get();
        return view('store/transaction/purchase_requisition',['page_data'=>$page_data]);
    }
    function store_purchase_req_in_session_cart(Request $request)
    {
        $data = $request->all();
        ##########  check session data exist or not 
        if(empty($request->session()->get('purchase_request_session_id')))
        {
            ##########  if not exist then create session data
            $request->session()->put('purchase_request_session_id', mt_rand(00000000,99999999));
            $purchase_request_session_id = $request->session()->get('purchase_request_session_id');
        }
        else
        {
            #########   if exist use this one
            $purchase_request_session_id = $request->session()->get('purchase_request_session_id');
        }
        $row = StorePurchaseRequisitionSessionCart::where(['session_id'=>$purchase_request_session_id, 'item_id' => $data['store_item_id']])->first();
        if($row==false)
        {
            // $batch = DB::table('store_grn_batches')->where(['batch_no'=>$data['batch_no']])->first();
            // if($batch==true && $batch->item_id!=$data['store_item_id'])
            // {
            //     echo "This Batch Already Exists with Another Item.";
            // }
            // else if($batch==false)
            // {
            //     echo "Batch Not Selected.";
            // }
            // else
            // {
            //     if($batch->total_quantity >= $data['request_qty'])
            //     {
                    $ins = new StorePurchaseRequisitionSessionCart;
                    $ins->session_id = $purchase_request_session_id;
                    $ins->item_id = $data['store_item_id'];
                    $ins->item_code = get_store_item_master_by_id($data['store_item_id'])->code;
                    $ins->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                    $ins->stock_qty = $data['item_stock'];
                    $ins->batch_no = $data['batch_no'];
                    $ins->request_qty = $data['request_qty'];
                    $ins->dep_req_qty = $data['dep_stock_qty'];
                    $ins->request_reason = $data['request_reason'];
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->timestamp = time();
                    $ins->save();
                    echo "Item Added Successfully";
            //     }
            //     else
            //     {
            //         echo "Invalid Quantity.";
            //     }
            // }
        }
        else
        {
            echo "Item already inserted.";
        }
    }    
    function edit_pur_req_item(Request $request)
    {
        $data = $request->post();
        $row = StorePurchaseRequisitionSessionCart::where(['id'=>$request->post('request_id')])->first();
        $response = [
            'status' => 200,
            'data'=>$row,
            'msg'=>'valid data'
        ];
        return json_encode($response);
    }
    function update_per_req_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            ##########  check row & item id 
            if($data['session_cart_id']==false || $data['store_item_id']==false)
            {
                ##########  if get false response then return message invalid item name or item unit
                echo "Invalid data. please try again.";
            }
            else
            {
                $db['item_id'] = $data['store_item_id'];
                $db['item_code'] = get_store_item_master_by_id($data['store_item_id'])->code;
                $db['item_name'] = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                $db['stock_qty'] = $data['item_stock'];
                $db['request_qty'] = $data['request_qty'];
                $db['dep_req_qty'] = $data['dep_stock_qty'];
                $db['request_reason'] = $data['request_reason'];
                StorePurchaseRequisitionSessionCart::where(['id'=>$data['session_cart_id']])->update($db);
                echo "Item Update Successfully";
            }
        }
    }
    function remove_per_req_session_cart(Request $request)
    {
        StorePurchaseRequisitionSessionCart::where(['id'=>$request->post('request_id')])->delete();
        echo "Item removed Successfully";
    }
    function store_purchase_requisition(Request $request)
    {
        if($post_data = $request->all())
        {
            $purchase_request_session_id = $request->session()->get('purchase_request_session_id');
            $carts = StorePurchaseRequisitionSessionCart::where(['session_id'=>$purchase_request_session_id])->get();
            if(count($carts)>0)
            {
                $request_no = 'REQ'.time();
                $pr_no = 'CRP'.time();
                $i=1;
                $timestamp = time();
                foreach($carts as $cart)
                {
                    ##########  insert data into store purchase requisition cart table
                    $ins = new StorePurchaseRequisitionCart;
                    $ins->pr_no = $pr_no;
                    $ins->request_no = $request_no;
                    $ins->order_id = time().$i++;
                    $ins->date = date('d-m-Y');
                    $ins->intra_store_id = $post_data['intra_store_id'];
                    $ins->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                    $ins->item_id = $cart->item_id;
                    $ins->item_code = $cart->item_code;
                    $ins->item_name = $cart->item_name;
                    $ins->batch_no = $cart->batch_no;
                    $ins->stock_qty = $cart->stock_qty;
                    $ins->request_qty = $cart->request_qty;
                    $ins->dep_req_qty = $cart->dep_req_qty;
                    $ins->request_reason = $cart->request_reason;
                    $ins->remarks = $post_data['remarks'];
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->timestamp = $timestamp;
                    $ins->save();
                }
                ########### insert data into store purchase requisition table
                $db = new StorePurchaseRequisition;
                $db->pr_no = $pr_no;
                $db->request_no = $request_no;
                $db->request_date = date('d-m-Y');
                $db->intra_store_id = $post_data['intra_store_id'];
                $db->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $db->remarks = $post_data['remarks'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = $timestamp;
                $db->save();
                $last_ins_id = DB::getPdo()->lastInsertId();
                StorePurchaseRequisitionSessionCart::where(['session_id'=>$purchase_request_session_id])->delete();
                $other_url = "$last_ins_id/purchase-requisition-invoice/$timestamp";
                return redirect()->back()->with(['success'=>'Purchase Request Completed successfully.','other_url'=>$other_url]);

            }
            else
            {
                return redirect()->back()->with('error',"Item not added Yet.");
            }
        }
    }
    function purchase_requisition_invoice(Request $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = StorePurchaseRequisition::where(['id'=>$id, 'timestamp'=>$timestamp])->first();
        $page_data['results'] = StorePurchaseRequisitionCart::where(['pr_no'=>$page_data['row']->pr_no])->get();
        return view('store/transaction/purchase_requisition_invoice',['page_data'=>$page_data]);
    }
    function pr_approve(Request $request, $id='', $timestamp='')
    {
        $page_data = get_current_page_data();
        $page_data['results'] = StorePurchaseRequisition::where('status',0)->get();
        $page_data['row'] = StorePurchaseRequisition::where(['id'=>$id, 'timestamp'=>$timestamp,'status'=>0])->first();
        if($id || $timestamp)
        {
            if($page_data['row']==true)
            {
                $page_data['carts'] = StorePurchaseRequisitionCart::where(['pr_no'=>$page_data['row']->pr_no])->get();
                return view('store/transaction/pr_approve',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestamp]);
            }
            else
            {
                return redirect('store/transaction/purchase/pr-approve')->with('error',"Invalid Url.");
            }
        }
        else
        {
            return view('store/transaction/pr_approve',['page_data'=>$page_data]);
        }
        
    }
    function pr_approve_status(Request $request)
    {
        if($post_data = $request->post())
        {
            $page_data['row'] = StorePurchaseRequisition::where(['id'=>$post_data['request_id'], 'timestamp'=>$post_data['timestamps'],'status'=>0])->first();
            if($page_data['row']==true)
            {
                if($post_data['status']=='Approve')
                {
                    $db['status'] = 1;
                }
                if($post_data['status']=='Reject')
                {
                    $db['status'] = 2;
                }
                $db['request_response_by_id'] = Auth()->User()->id;
                $db['request_response_by_name'] = Auth()->User()->name;
                StorePurchaseRequisition::where(['id'=>$page_data['row']->id])->update($db);
                StorePurchaseRequisitionCart::where(['pr_no'=>$page_data['row']->pr_no])->update($db);
                return redirect('store/transaction/purchase/pr-approve')->with('success',"Purchase Request ".$post_data['status'] ." Successfully.");
            }
        }
    }
    function create_po(Request $request, $id='', $timestamp='')
    {
        $page_data = get_current_page_data();
        $page_data['vendors'] = Store_vendor_master::where('status',1)->get();
        $page_data['results'] = StorePurchaseRequisition::where(['status'=>1,'create_po_status'=>0])->get();
        $page_data['row'] = StorePurchaseRequisition::where(['id'=>$id, 'timestamp'=>$timestamp,'status'=>1])->first();
        $page_data['create_po'] = StoreCreatePo::get();
        if($id || $timestamp)
        {
            if($page_data['row']==true)
            {
                $page_data['carts'] = StorePurchaseRequisitionCart::where(['pr_no'=>$page_data['row']->pr_no])->get();
                $page_data['taxes'] = Store_tax_master::where('status',1)->orderBy('name','asc')->get();
                $page_data['vendors'] = Store_vendor_master::where('status',1)->orderBy('name','asc')->get();
                $page_data['users'] = User::where('status',1)->orderBy('name','asc')->get();
                $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
                return view('store/transaction/create_po',['page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestamp]);
            }
            else
            {
                return redirect('store/transaction/purchase/create-po')->with('error',"Invalid Url.");
            }
        }
        else
        {
            return view('store/transaction/create_po',['page_data'=>$page_data]);
        }



        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/create_po',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_create_po_in_session_cart(Request $request)
    {
        $data = $request->all();
        ##########  check session data exist or not 
        if(empty($request->session()->get('create_po_session_id')))
        {
            ##########  if not exist then create session data
            $request->session()->put('create_po_session_id', mt_rand(00000000,99999999));
            $create_po_session_id = $request->session()->get('create_po_session_id');
        }
        else
        {
            #########   if exist use this one
            $create_po_session_id = $request->session()->get('create_po_session_id');
        }
        $row = StoreCreatePoSessionCart::where(['session_id'=>$create_po_session_id, 'item_id' => $data['store_item_id'], 'request_cart_id'=>$data['rquest_cart_id'],'batch_no'=>$data['batch_no']])->first();
        if($row==false)
        {
            $purchase_req_cart = StorePurchaseRequisitionCart::where(['id'=>$data['rquest_cart_id']])->first();
            if($purchase_req_cart)
            {
                $batch = DB::table('store_grn_batches')->where(['batch_no'=>$data['batch_no']])->first();
                if($batch==true && $batch->item_id!=$data['store_item_id'])
                {
                    echo "This Batch Already Exists with Another Item.";
                }
                else
                {
                    $ins = new StoreCreatePoSessionCart;
                    $ins->session_id = $create_po_session_id;
                    $ins->request_cart_id = $data['rquest_cart_id'];
                    $ins->item_id = $data['store_item_id'];
                    $ins->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                    $ins->batch_no = $purchase_req_cart->batch_no;
                    $ins->unit_id = $data['store_item_unit_id'];
                    $ins->unit_name = strtoupper(get_store_store_unit_master_by_id($data['store_item_unit_id'])->name);
                    $ins->company_id = $data['item_company_code'];
                    $ins->company_name = strtoupper(get_store_company_master_by_code($data['item_company_code'])->name);
                    $ins->model_no = $data['model_no'];
                    $ins->descripion = $data['description'];
                    $ins->require_qty = $data['required_quantity'];
                    $ins->ptr_price = $data['ptr_price'];
                    $ins->mrp_price = $data['mrp_price'];
                    $ins->tax_on_ptr = $data['tax_on_ptr'];
                    $ins->tax_on_mrp = $data['tax_on_mrp'];
                    $ins->ptr_discount_type = $data['discount_type'];
                    $ins->ptr_discount_type_amt = $data['ptr_discount_type_amt'];
                    $ins->tax_on_discount = $data['tax_on_discount'];
                    $ins->gst_tax_percent = $data['tax_id'];
                    $ins->discount_amt = $data['ptr_discount_amount'];
                    $ins->ptr_total_amt = $data['ptr_total_amt'];
                    $ins->ptr_tax_amt = $data['ptr_tax_amount'];
                    $ins->ptr_net_amt = $data['ptr_net_amount'];
                    $ins->mrp_total_amt = $data['mrp_total_amt'];
                    $ins->mrp_tax_amt = $data['mrp_tax_amount'];
                    $ins->mrp_net_amt = $data['mrp_net_amount'];
                    $ins->save();
                    echo "Item Added Successfully";
                }
            }
            else
            {
                echo "Invalid Item";
            }
        }
        else
        {
            echo "Item already inserted Successfully";
        }
    }
    function edit_create_po_session_cart_item(Request $request)
    {
        $data = $request->post();
        
        $row = StoreCreatePoSessionCart::where(['id'=>$request->post('request_id')])->first();
        if($row==true)
        {
            $response = [
                'status' => 200,
                'data'=>$row,
                'msg'=>'valid data'
            ];
        }
        else
        {
            $response = [
                'status' => 201,
                'data'=>'',
                'msg'=>'Invalid Data'
            ];
        }
        
        return json_encode($response);
    }
    function update_create_po_session_cart(Request $request)
    {
        $data = $request->all();
        $create_po_session_id = $request->session()->get('create_po_session_id');
        $row = StoreCreatePoSessionCart::where(['session_id'=>$create_po_session_id, 'id' => $data['session_cart_id']])->first();
        if($row->request_cart_id==$data['rquest_cart_id'])
        {
            // $ins->item_id = $data['store_item_id'];
            // $ins->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
            // $ins->unit_id = $data['store_item_unit_id'];
            // $ins->unit_name = strtoupper(get_store_store_unit_master_by_id($data['store_item_unit_id'])->name);
            // $ins->company_id = $data['item_company_code'];
            // $ins->company_name = strtoupper(get_store_company_master_by_code($data['item_company_code'])->name);
            $db['model_no'] = $data['model_no'];
            $db['descripion'] = $data['description'];
            $db['require_qty'] = $data['required_quantity'];
            $db['ptr_price'] = $data['ptr_price'];
            $db['mrp_price'] = $data['mrp_price'];
            $db['tax_on_ptr'] = $data['tax_on_ptr'];
            $db['tax_on_mrp'] = $data['tax_on_mrp'];
            $db['ptr_discount_type'] = $data['discount_type'];
            $db['ptr_discount_type_amt'] = $data['ptr_discount_type_amt'];
            $db['tax_on_discount'] = $data['tax_on_discount'];
            $db['gst_tax_percent'] = $data['tax_id'];
            $db['discount_amt'] = $data['ptr_discount_amount'];
            $db['ptr_total_amt'] = $data['ptr_total_amt'];
            $db['ptr_tax_amt'] = $data['ptr_tax_amount'];
            $db['ptr_net_amt'] = $data['ptr_net_amount'];
            $db['mrp_total_amt'] = $data['mrp_total_amt'];
            $db['mrp_tax_amt'] = $data['mrp_tax_amount'];
            $db['mrp_net_amt'] = $data['mrp_net_amount'];
            StoreCreatePoSessionCart::where(['session_id'=>$create_po_session_id, 'id' => $data['session_cart_id']])->update($db);
            echo "Item update Successfully";
        }
        else
        {
            echo "Invalid Data";
        }
    }
    function remove_create_po_session_cart_item(Request $request)
    {
        StoreCreatePoSessionCart::where(['id'=>$request->post('request_id')])->delete();
        echo "Item removed Successfully";
    }
    function store_create_po(Request $request)
    {
        $post_data = $request->post();
        $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            ##########  check session data exist or not 
            $create_po_session_id = $request->session()->get('create_po_session_id');
            $results = StoreCreatePoSessionCart::where(['session_id'=>$create_po_session_id])->get();
            if(count($results)>0)
            {
                $i=1;
                $po_no = 'CPO'.time();
                foreach($results as $result)
                {
                    StorePurchaseRequisitionCart::where(['id'=>$result->request_cart_id])->update(['create_po_status'=>1]);
                    ##########  insert data store direct grn purchase cart table
                    $db = new StoreCreatePoCart;
                    $db->po_no = $po_no;
                    $db->pr_no = $post_data['pr_no'];
                    $db->vendor_id = $post_data['vendor_code'];
                    $db->vendor_name = @get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                    $db->request_cart_id = $result->request_cart_id;
                    $db->order_id = time().$i++;
                    $db->item_id = $result->item_id;
                    $db->item_name = $result->item_name;
                    $db->batch_no = $result->batch_no;
                    $db->unit_id = $result->unit_id;
                    $db->unit_name = $result->unit_name;
                    $db->model_no = $result->model_no;
                    $db->descripion = $result->descripion;
                    $db->company_id = $result->company_id;
                    $db->company_name = $result->company_name;
                    $db->require_qty = $result->require_qty;
                    $db->ptr_price = $result->ptr_price;
                    $db->mrp_price = $result->mrp_price;
                    $db->tax_on_ptr = $result->tax_on_ptr;
                    $db->tax_on_mrp = $result->tax_on_mrp;
                    $db->ptr_discount_type = $result->ptr_discount_type;
                    $db->ptr_discount_type_amt = $result->ptr_discount_type_amt;
                    $db->tax_on_discount = $result->tax_on_discount;
                    $db->gst_tax_percent = $result->gst_tax_percent;
                    $db->discount_amt = $result->discount_amt;
                    $db->ptr_total_amt = $result->ptr_total_amt;
                    $db->ptr_tax_amt = $result->ptr_tax_amt;
                    $db->ptr_net_amt = $result->ptr_net_amt;
                    $db->mrp_total_amt = $result->mrp_total_amt;
                    $db->mrp_tax_amt = $result->mrp_tax_amt;
                    $db->mrp_net_amt = $result->mrp_net_amt;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->time_stamps = time();
                    $db->save();
                }
                ##########  insert data in store direct grn purchase table
                StorePurchaseRequisition::where(['id'=>$result->request_cart_id])->update(['create_po_status'=>1]);
                $dbI = new StoreCreatePo;
                $dbI->po_no = $po_no;
                $dbI->pr_no = $post_data['pr_no'];
                $dbI->vendor_id = $post_data['vendor_code'];
                $dbI->vendor_name = @get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                $dbI->remarks = $post_data['remarks'];
                $dbI->created_by_id = Auth()->User()->id;
                $dbI->created_by_name = Auth()->User()->name;
                $dbI->center_code = Auth()->User()->center_code;
                $dbI->time_stamps = time();
                $ins_qry = $dbI->save();
                StoreCreatePoSessionCart::where(['session_id'=>$create_po_session_id])->delete();
                return $response = [
                    'status' => 200,
                    'msg'=> 'Item Purchase Successfully.',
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
            return redirect('store/transaction/purchase/create-po')->with('success',"PO Created Successfully.");
        }
        else
        {
            return redirect('store/transaction/purchase/create-po')->with('error',"PO Not Created yet.");
        }
        
    }
    function authorized_po()
    {
        $page_data = get_current_page_data();
        $page_data['create_po'] = StoreCreatePo::where('status',0)->get();
        return view('store/transaction/authorized_po',['page_data'=>$page_data]);
    }
    function store_authorized_po(Request $request)
    {
        if($post_data = $request->post())
        {
            if(@$post_data['po_id']!=null)
            {
                if($post_data['action']=='Approved')
                {
                    $status = 1;
                }
                if($post_data['action']=='Rejected')
                {
                    $status = 4;
                }
                for($i=0; $i<count($post_data['po_id']); $i++)
                {
                    $row = StoreCreatePo::where(['id'=>$post_data['po_id'][$i]])->first();
                    if($row==true)
                    {
                        $up['approve_one_by_id'] = Auth()->User()->id;
                        $up['approve_one_by_name'] = Auth()->User()->name;
                        $up['approval_one_date'] = time();
                        $up['approve_lavel_one_remarks'] = $post_data['remarks'];
                        $up['status'] = $status;
                        StoreCreatePo::where(['id'=>$post_data['po_id'][$i]])->update($up);
                        StoreCreatePoCart::where(['po_no'=>$row->po_no])->update($up);
                    }
                }
                return redirect()->back()->with('success',"Po Authorized ".$post_data['action']." Successfully");
            }
            else
            {
                return redirect()->back()->with('error',"PO Number not selected.");
            }

        }
    }
    function authorized_po_two()
    {
        $page_data = get_current_page_data();
        $page_data['create_po'] = StoreCreatePo::where('status',1)->get();
        return view('store/transaction/authorized_po_two',['page_data'=>$page_data]);
    }
    function store_authorized_po_two(Request $request)
    {
        if($post_data = $request->post())
        {
            if(@$post_data['po_id']!=null)
            {
                if($post_data['action']=='Approved')
                {
                    $status = 2;
                }
                if($post_data['action']=='Rejected')
                {
                    $status = 4;
                }
                for($i=0; $i<count($post_data['po_id']); $i++)
                {
                    $row = StoreCreatePo::where(['id'=>$post_data['po_id'][$i]])->first();
                    if($row==true)
                    {
                        $up['approve_two_by_id'] = Auth()->User()->id;
                        $up['approve_two_by_name'] = Auth()->User()->name;
                        $up['approval_two_date'] = time();
                        $up['approve_lavel_two_remarks'] = $post_data['remarks'];
                        $up['status'] = $status;
                        StoreCreatePo::where(['id'=>$post_data['po_id'][$i]])->update($up);
                        StoreCreatePoCart::where(['po_no'=>$row->po_no])->update($up);
                    }
                }
                return redirect()->back()->with('success',"Po Authorized Two ".$post_data['action']." Successfully");
            }
            else
            {
                return redirect()->back()->with('error',"PO Number not selected.");
            }

        }
    }
    function release_po(Request $request, $id='', $timestamp='')
    {
        $page_data = get_current_page_data();
        $page_data['create_po'] = StoreCreatePo::where('status',2)->get();
        if($id!='' && $timestamp !='')
        {
            $row = StoreCreatePo::where(['status'=>2,'id'=>$id,'time_stamps'=>$timestamp])->first();
            if($row==true)
            {
                $page_data['po_cart'] = StoreCreatePoCart::where(['po_no'=>$row->po_no])->get();
                return view('store/transaction/release_po',['page_data'=>$page_data,'row'=>$row]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid PO number.");
            }
        }
        else
        {
            
            return view('store/transaction/release_po',['page_data'=>$page_data]);
        }
        
    }
    function store_release_po(Request $request)
    {
        if($post_data = $request->post())
        {
            $row = StoreCreatePo::where(['po_no'=>$post_data['po_no']])->first();
            $po_carts = StoreCreatePoCart::where(['po_no'=>$row->po_no])->get();
            if($row==true)
            {
                
                $i=1;
                $po_no = 'CPO'.time();
                $receipt_no = 'REC'.mt_rand().time();
                $total_ptr_amt = 0;
                $total_mrp_amt = 0;
                foreach($po_carts as $result)
                {   
                    $total_ptr_amt += $result->ptr_net_amt;
                    $total_mrp_amt += $result->mrp_net_amt;
                    ##########  update create po cart table status 
                    StoreCreatePoCart::where(['id'=>$result->id])->update(['status'=>3]);
                    ##########  insert data relase po cart table
                    $db = new StoreReleasePoCart;
                    $db->receipt_no = $receipt_no;
                    $db->control_no = $post_data['control_no'];
                    $db->po_no = $row->po_no;
                    $db->vendor_id = $post_data['vendor_code'];
                    $db->vendor_name = @get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                    $db->create_po_order_id = $result->order_id;
                    $db->order_id = time().$i++;
                    $db->item_id = $result->item_id;
                    $db->item_name = $result->item_name;
                    $db->batch_no = $result->batch_no;
                    $db->unit_id = $result->unit_id;
                    $db->unit_name = $result->unit_name;
                    $db->model_no = $result->model_no;
                    $db->descripion = $result->descripion;
                    $db->company_id = $result->company_id;
                    $db->company_name = $result->company_name;
                    $db->require_qty = $result->require_qty;
                    $db->ptr_price = $result->ptr_price;
                    $db->mrp_price = $result->mrp_price;
                    $db->tax_on_ptr = $result->tax_on_ptr;
                    $db->tax_on_mrp = $result->tax_on_mrp;
                    $db->ptr_discount_type = $result->ptr_discount_type;
                    $db->ptr_discount_type_amt = $result->ptr_discount_type_amt;
                    $db->tax_on_discount = $result->tax_on_discount;
                    $db->gst_tax_percent = $result->gst_tax_percent;
                    $db->discount_amt = $result->discount_amt;
                    $db->ptr_total_amt = $result->ptr_total_amt;
                    $db->ptr_tax_amt = $result->ptr_tax_amt;
                    $db->ptr_net_amt = $result->ptr_net_amt;
                    $db->mrp_total_amt = $result->mrp_total_amt;
                    $db->mrp_tax_amt = $result->mrp_tax_amt;
                    $db->mrp_net_amt = $result->mrp_net_amt;
                    $db->payment_mode = @$post_data['payment_mode'];
                    $db->bank_id = @$post_data['bank_id'];
                    $db->cheque_date = @$post_data['cheque_date'];
                    $db->check_number = @$post_data['check_number'];
                    $db->online_payment_type_id = @$post_data['online_payment_type_id'];
                    $db->online_card_number = @$post_data['online_card_number'];
                    $db->online_bank_id = @$post_data['online_bank_id'];
                    $db->online_reference_no = @$post_data['online_reference_no'];
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->time_stamps = time();
                    $db->save();
                }
                ##########  insert data in store direct grn purchase table
                StoreCreatePo::where(['id'=>$row->id])->update(['status'=>3]);
                $dbI = new StoreReleasePo;
                $dbI->receipt_no = $receipt_no;
                $dbI->control_no = $post_data['control_no'];
                $dbI->po_no = $post_data['po_no'];
                $dbI->vendor_code = $post_data['vendor_code'];
                $dbI->vendor_name = @get_store_vendor_master_by_code($post_data['vendor_code'])->name;
                $dbI->name = @$post_data['name'];
                $dbI->number = @$post_data['number'];
                $dbI->email = @$post_data['email'];
                $dbI->extra_amt = @$post_data['extra_amount'];
                $dbI->net_ptr_amount = $total_ptr_amt;
                $dbI->net_mrp_amount = $total_mrp_amt;
                $dbI->paid_amount = $post_data['paid_amount'];
                $dbI->payment_mode = @$post_data['payment_mode'];
                $dbI->bank_id = @$post_data['bank_id'];
                $dbI->cheque_date = @$post_data['cheque_date'];
                $dbI->check_number = @$post_data['check_number'];
                $dbI->online_payment_type_id = @$post_data['online_payment_type_id'];
                $dbI->online_card_number = @$post_data['online_card_number'];
                $dbI->online_bank_id = @$post_data['online_bank_id'];
                $dbI->online_reference_no = @$post_data['online_reference_no'];
                $dbI->delivery_date = @$post_data['delivery_date'];
                $dbI->ref_quotation = @$post_data['ref_quotation'];
                $dbI->delivery_period = @$post_data['Delivery_Period'];
                $dbI->delivery_session = @$post_data['delivery_session'];
                $dbI->created_by_id = Auth()->User()->id;
                $dbI->created_by_name = Auth()->User()->name;
                $dbI->center_code = Auth()->User()->center_code;
                $dbI->time_stamps = time();
                $ins_qry = $dbI->save();
                return redirect('store/transaction/purchase/release-po')->with('success',"PO Released Successfully.");
                
                
            }
            else
            {
                return redirect()->back()->with('error',"Invalid data.");
            }
        }
    }
    function approve_for_amend_po()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/approve_for_amend_po',['results'=>$results,'page_data'=>$page_data]);
    }
    function amend_po()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/amend_po',['results'=>$results,'page_data'=>$page_data]);
    }
    function enquiry_for_quotation()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/enquiry_for_quotation',['results'=>$results,'page_data'=>$page_data]);
    }
    function quotation_comparison()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/quotation_comparison',['results'=>$results,'page_data'=>$page_data]);
    }
    function vendor_contract()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/vendor_contract',['results'=>$results,'page_data'=>$page_data]);
    }
    function vendor_contract_renew()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/transaction/vendor_contract_renew',['results'=>$results,'page_data'=>$page_data]);
    }
    
}
