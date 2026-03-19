<?php

namespace App\Http\Controllers\Store\Transaction;

use App\Http\Controllers\Store\MasterStoreController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use QRCode;
use File;
use Illuminate\Support\Str;


use App\Models\Store\{
    StoreIndentSessionCart,
    StoreGrnBatch,
    StoreIndent,
    StoreIndentCart,
    StoreDepartmentWiseStock,
    StoreDepartmentWiseStockTransaction,
    StoreIndentReceive,
    StoreIndentReceiveCart,
    StoreDepartmentStockAnalysis,
    Store_indent_item_issue_qr_code,
    StoreGrnDepartmentBatch,
    Store_intra_store_return,
    Store_intra_store_return_cart,
    Store_intra_store_return_session_cart
};
use App\Models\Pharmacy\Ph_intra_store;

error_reporting(0);
class IntraStore extends MasterStoreController
{
    public $store_time_stamp;
    private $uuid;
    function __construct()
    {
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    
    function indent(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndent::query();
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['issue_type'=>'Indent'])->orderBy('id','DESC')->get();
        }
        $page_data['departments'] = Ph_intra_store::get();
        return view('store/transaction/indent',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_indent_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            $session_type = ($data['issue_type']=='direct_issue') ? 'DIR' : 'IND';
            $item = DB::table('store_item_masters')->select('id','code','item_name','store_unit_id','store_unit_name')->where(['id'=>$data['store_item_id']])->first();
            $batch_total_qty=0;$batch_id='';$batch_no='';
            if($data['issue_type']=='direct_issue')
            {
                ##########  check session data exist or not 
                if(empty($request->session()->get('direct_issue_session_id')))
                {
                    ##########  if not exist then create session data
                    $request->session()->put('direct_issue_session_id', mt_rand(00000000,99999999).$session_type);
                    $direct_issue_session_id = $request->session()->get('direct_issue_session_id');
                }
                else
                {
                    #########   if exist use this one
                    $direct_issue_session_id = $request->session()->get('direct_issue_session_id');
                }
                ##########  get batch data
                $batch = StoreGrnBatch::where(['item_id'=>$data['store_item_id'],'batch_no'=>$data['batch_no'],'id'=>$data['batch_id']])->first();
                
                $session_cart_row = StoreIndentSessionCart::where(['session_id'=>$direct_issue_session_id,'item_id'=>$data['store_item_id'],'batch_no'=>$data['batch_no']])->first();
                #########  variable for transactions
                $batch_total_qty = $batch->total_quantity;
                $batch_id = $batch->id;
                $batch_no = $batch->batch_no;
            }
            if($data['issue_type']=='indent')
            {
                ##########  check session data exist or not 
                if(empty($request->session()->get('indent_session_id')))
                {
                    ##########  if not exist then create session data
                    $request->session()->put('indent_session_id', mt_rand(00000000,99999999).$session_type);
                    $indent_session_id = $request->session()->get('indent_session_id');
                }
                else
                {
                    #########   if exist use this one
                    $indent_session_id = $request->session()->get('indent_session_id');
                }
                ##########  get batch row by batch id
                $batchs = StoreGrnBatch::where(['item_id'=>$item->id,'item_code'=>$item->code])->get();
                foreach($batchs as $batch)
                {
                    $batch_total_qty += $batch->total_quantity;
                }
                $session_cart_row = StoreIndentSessionCart::where(['session_id'=>$indent_session_id,'item_id'=>$data['store_item_id']])->first();
                #########  variable for transactions
                $batch_id = '';
                $batch_no = '';
            }
            ##########  check item item id && batch no && session id exist or not
            
            if($session_cart_row==true)
            {
                echo "This item already inserted into cart";
            }
            else
            {
                if($item==false)
                {
                    echo "Invalid Item.";
                }
                else
                {
                    if($batch_total_qty>=$data['request_qty'])
                    {
                        #########   insert data
                        $db = new StoreIndentSessionCart;
                        $db->session_id = ($data['issue_type']=='direct_issue') ? $direct_issue_session_id : $indent_session_id;
                        $db->item_id = $data['store_item_id'];
                        $db->item_code = get_store_item_master_by_id($data['store_item_id'])->code;
                        $db->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                        $db->item_unit_id = $item->store_unit_id;
                        $db->item_unit_name = $item->store_unit_name;
                        $db->batch_no = $batch_no;
                        $db->batch_id = $batch_id;
                        $db->total_quantity = $batch_total_qty;
                        $db->request_qty = $data['request_qty'];
                        $db->timestamp = time();
                        $db->save();
                        echo "Item Added Successfully";
                    }
                    else
                    {
                        echo "Invalid Item Quantity";
                    }
                }
            }
        }
    }
    function edit_indent_session_cart_item(Request $request)
    {
        $data = $request->post();
        $row = StoreIndentSessionCart::where(['id'=>$request->post('request_id')])->first();
        $response = [
            'status' => 200,
            'data'=>$row,
            'msg'=>'valid data'
        ];
        return json_encode($response);
    }
    function update_indent_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            $item = DB::table('store_item_masters')->select('id','code','item_name','store_unit_id','store_unit_name')->where(['id'=>$data['store_item_id']])->first();
            ##########  get batch row by batch id
            $batchs = StoreGrnBatch::where(['item_id'=>$item->id,'item_code'=>$item->code])->get();
            $batch_total_qty =0;
            foreach($batchs as $batch)
            {
                $batch_total_qty += $batch->total_quantity;
            }
            ##########  check if batch row is valid or not
            if($item==false)
            {
                ##########  if get false response then return message invalid item name or item unit
                echo "Invalid Item.";
            }
            else
            {
                $indent_session_id = $request->session()->get('indent_session_id');
                ##########  check item item id && batch no && session id exist or not
                $session_cart_row = '';
                $session_cart_row = StoreIndentSessionCart::where(['session_id'=>$indent_session_id,'item_id'=>$data['store_item_id']])->first();
                if($session_cart_row==false)
                {
                    echo "Invalid Item or Batch.";
                }
                else
                {
                    if($batch_total_qty>=$data['request_qty'])
                    {
                        $db['item_id'] = $data['store_item_id'];
                        $db['item_code'] = get_store_item_master_by_id($data['store_item_id'])->code;
                        $db['item_name'] = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                        $db['item_unit_id'] = $item->store_unit_id;
                        $db['item_unit_name'] = $item->store_unit_name;
                        $db['batch_no'] = $batch->batch_no;
                        $db['batch_id'] = $batch->id;
                        $db['total_quantity'] = $batch_total_qty;
                        $db['request_qty'] = $data['request_qty'];
                        StoreIndentSessionCart::where(['id'=>$data['session_cart_id']])->update($db);
                        echo "Item update Successfully";
                    }
                    else
                    {
                        echo "Invalid Quantity";
                    }
                    
                    
                }
            }
        }
    }
    function remove_store_direct_grn_cart_item(Request $request)
    {
        StoreIndentSessionCart::where(['id'=>$request->post('request_id')])->delete();
        echo "Item removed Successfully";
    }
    function store_indent(Request $request)
    {
        $post_data = $request->post();
        $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            ##########  check session data exist or not 
            $indent_session_id = $request->session()->get('indent_session_id');
            $results = StoreIndentSessionCart::where(['session_id'=>$indent_session_id])->get();
            if(count($results)>0)
            {
                $pending_request = DB::table('store_indents')->where(['intra_store_id'=>$post_data['intra_store_id'],'issue_type'=>'Indent'])->where(['status'=>3])->first();
                
                if($pending_request==false)
                {
                    $request_no = str_replace('/','',get_today_order_id('SIN','store_indents'));
                    foreach($results as $result)
                    {
                        ##########  insert data store indent cart table
                        $db = new StoreIndentCart;
                        $db->request_no = $request_no;
                        $db->intra_store_id = $post_data['intra_store_id'];
                        $db->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                        $db->order_id = time().$i++;
                        $db->item_id = $result->item_id;
                        $db->item_code = $result->item_code;
                        $db->item_name = $result->item_name;
                        $db->item_unit_id = $result->item_unit_id;
                        $db->item_unit_name = $result->item_unit_name;
                        $db->batch_id = $result->batch_id;
                        $db->batch_no = $result->batch_no;
                        $db->total_quantity = $result->total_quantity;
                        $db->request_qty = $result->request_qty;
                        $db->remarks = $post_data['remarks'];
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->center_code = Auth()->User()->center_code;
                        $db->issue_type = 'Indent';
                        $db->time_stamps = time();
                        $db->save();
                    }
                    // genrate qr code for opd consultation
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/storeIndent/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                    $time_stmp = time();
                    ##########  insert data in store direct grn purchase table
                    $dbI = new StoreIndent;
                    $dbI->request_no = $request_no;
                    $dbI->intra_store_id = $post_data['intra_store_id'];
                    $dbI->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                    $dbI->qr_code = $qrcode;
                    $dbI->refrance_no = $post_data['refrance_no'];
                    $dbI->date_of_request = $post_data['date_of_request'];
                    $dbI->remarks = $post_data['remarks'];
                    $dbI->created_by_id = Auth()->User()->id;
                    $dbI->created_by_name = Auth()->User()->name;
                    $dbI->center_code = Auth()->User()->center_code;
                    $dbI->time_stamps = $time_stmp;
                    $dbI->issue_type = 'Indent';
                    $dbI->save();
                    $last_ins_id = DB::getPDO()->lastInsertId();
                    ##########  delete all session data
                    StoreIndentSessionCart::where(['session_id'=>$indent_session_id])->delete();
                    $other_url = url('store/transaction/intra-store/'.$last_ins_id.'/indent-invoice/'.$time_stmp);
                    return $response = [
                        'status' => 200,
                        'msg'=> 'Indent Requested Successfully.',
                        'other_url'=>$other_url,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 202,
                        'msg'=> 'Indent Request Already Pending, Please Clear Pending Request.',
                    ];
                }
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
            return redirect()->back()->with(['success'=>'Indent Requested Successfully.','other_url'=>$transaction_qry['other_url']]);
        }
        else
        {
            return redirect()->back()->with('error',$transaction_qry['msg']);
        }
    }
    function type_invoice($id,$type,$timestamps)
    {
        $page_data = get_current_page_data();
        if($type=='indent')
        {
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps])->first();
        }
        if($type=='indentApproval')
        {
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps])->first();
        }
        $page_data['indent_cart'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no])->get();
        return view('store/transaction/type_invoice',['page_data'=>$page_data,'type'=>$type]);

    }
    function indent_approval(Request $request, $id='', $timestamps='')
    {
        $page_data = get_current_page_data();
        $page_data['indents'] = StoreIndent::where('status',0)->get();
        if($id || $timestamps)
        {
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>0])->first();
            if($page_data['indent']==true)
            {
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>0])->get();
                return view('store/transaction/indent_approval',['page_data'=>$page_data]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid request no.");
            }
        }
        else if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndent::query();
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['issue_type'=>'Indent','status'=>1])->orderBy('id','DESC')->get();
            return view('store/transaction/indent_approval',['page_data'=>$page_data,'results'=>$results]);
        }
        else
        { 
            return view('store/transaction/indent_approval',['page_data'=>$page_data]);
        }
    }
    function remove_request_item($id, $request_id, $timestamps)
    {
        StoreIndentCart::where(['id'=>$request_id,'status'=>0])->update(['status'=>2]);
        return redirect()->back()->with('success',"Item removed successfully.");
    }
    function store_indent_approval(Request $request,$id,$timestamps)
    {
        $post_data = $request->post();
        if($post_data)
        {
            
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>0])->first();
            $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>0])->get();
            if($post_data['submit_status']=='Approve')
            {
                $status = 1;
            }
            else
            {
                $status = 5;
            }
            // dd($post_data);
            foreach($page_data['indent_carts'] as $indent_cart)
            {
                $up['status'] = $status;
                $up['approve_qty'] = $post_data['approve_qty_'.$indent_cart->id];
                $up['approve_by_id'] = Auth()->User()->id;
                $up['approve_by_name'] = Auth()->User()->name;
                $up['approve_remarks'] = $post_data['remarks'];
                $up['approve_time_stamps'] = time();
                StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>0,'id'=>$indent_cart->id])->update($up);
            }
            $upSI['status'] = $status;
            $upSI['approve_by_id'] = Auth()->User()->id;
            $upSI['approve_by_name'] = Auth()->User()->name;
            $upSI['approve_remarks'] = $post_data['remarks'];
            $upSI['approve_time_stamps'] = time();
            StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>0])->update($upSI);
            if($status==1)
            {
                $other_url = url('store/transaction/intra-store/'.$id.'/indentApproval-invoice/'.$timestamps);
            }
            else
            {
                return redirect('store/transaction/intra-store/indent-approval')->with('error',"Request Reject Successfully."); 
            }           
        }
        return redirect('store/transaction/intra-store/indent-approval')->with(['success'=>"Indent Approve successfully.",'other_url'=>$other_url]);
    }
    function issue_against_request(Request $request, $id='',$timestamps='')
    {
        $page_data = get_current_page_data();
        $page_data['indents'] = StoreIndent::where(['status'=>1])->get();
        if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndent::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['issue_type'=>'Indent','status'=>3])->orderBy('id','DESC')->get();
            return view('store/transaction/issue_against_request',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else if($id || $timestamps)
        {
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>1])->first();
            if($page_data['indent']==true)
            {
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>1])->get();
                // dd($page_data['indent_carts']);
                return view('store/transaction/issue_against_request',['page_data'=>$page_data]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid request no.");
            }
        }
        else
        {
            return view('store/transaction/issue_against_request',['page_data'=>$page_data]);
        }
    }
    function old_store_issue_against_request(Request $request,$id,$timestamps)
    {
        $post_data = $request->post();
        if($post_data)
        {
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response, $id,$timestamps) {
                $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>1])->first();
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>1])->get();
                
                foreach($page_data['indent_carts'] as $indent_cart)
                {
                    $store_item = DB::table('store_item_masters')->select('id','code','assets','assets_status')->where(['id'=>$indent_cart->item_id])->first();
                    
                    ########## get batches as per item master id
                    $net_item_issue_qty = $post_data['approve_qty_'.$indent_cart->id];
                    $batches = StoreGrnBatch::where(['item_id'=>$indent_cart->item_id])->orderBy('id')->get();
                    $batch_total_qty =0; $else_flag=0; $left_batch_flag=1;
                    ########## loop for batch  
                    $batch_value_batch_no='';$batch_value_item_code='';$batch_value_item_id='';
                    foreach($batches as $batch_value)
                    {
                        if($batch_value->total_quantity>0)
                        {
                            ##### check issue quantity is bigger then batch quantity
                            if($net_item_issue_qty>=$batch_value->total_quantity)
                            {
                                #####  make variable for selected batch item
                                $batch_value_batch_no = $batch_value->batch_no;
                                $batch_value_item_code = $batch_value->item_code;
                                $batch_value_item_id = $batch_value->item_id;
                                ##### if issue quantity is bigger then batch quantity then batch quantity = 0
                                $batch_net_qty = 0;
                                $net_item_issue_qty = $net_item_issue_qty - $batch_value->total_quantity;
                                $debit_quantity = $batch_value->total_quantity;
                                ##########  insert data into store indent cart table as per batch
                                $indentIns = new StoreIndentCart;
                                $indentIns->request_no = $indent_cart->request_no;
                                $indentIns->order_id = time().++$j;
                                $indentIns->intra_store_id = $indent_cart->intra_store_id;
                                $indentIns->intra_store_name = $indent_cart->intra_store_name;
                                $indentIns->item_id = $indent_cart->item_id;
                                $indentIns->item_code = $indent_cart->item_code;
                                $indentIns->item_name = $indent_cart->item_name;
                                $indentIns->item_unit_id = $indent_cart->item_unit_id;
                                $indentIns->item_unit_name = $indent_cart->item_unit_name;
                                $indentIns->batch_id = $batch_value->id;
                                $indentIns->batch_no = $batch_value->batch_no;
                                $indentIns->total_quantity = $batch_value->total_quantity;
                                $indentIns->status = 3;
                                $indentIns->issue_refrance_no = $post_data['issue_refrance_no'];
                                $indentIns->issue_quantity = $batch_value->total_quantity;//$post_data['approve_qty_'.$indent_cart->id];
                                $indentIns->issue_by_id = Auth()->User()->id;
                                $indentIns->issue_by_name = Auth()->User()->name;
                                $indentIns->issue_date = time();
                                $indentIns->issue_type = 'Indent';
                                $indentIns->save();
                            }
                            else
                            {
                                $else_flag++;
                                if($else_flag==1)
                                {
                                    #####  make variable for selected batch item
                                    $batch_value_batch_no = $batch_value->batch_no;
                                    $batch_value_item_code = $batch_value->item_code;
                                    $batch_value_item_id = $batch_value->item_id;
                                    ##### if issue quantity is less then batch quantity then batch quantity = batch-issue_qty
                                    $batch_net_qty = $batch_value->total_quantity - $net_item_issue_qty;
                                    $debit_quantity = $net_item_issue_qty;
                                    $net_item_issue_qty = 0;
                                    ##########  variable for update indent cart data after loop
                                    $last_batch_qty = $batch_value->total_quantity;
                                    $last_issue_qty = $debit_quantity;
                                    $last_batch_no = $batch_value->batch_no;
                                    $last_batch_id = $batch_value->id;

                                    #########   update indent cart table row
                                    $up['status'] = 3;
                                    $up['issue_refrance_no'] = $post_data['issue_refrance_no'];
                                    $up['batch_id'] = $last_batch_id;
                                    $up['batch_no'] = $last_batch_no;
                                    $up['total_quantity'] = $last_batch_qty;
                                    $up['issue_quantity'] = $last_issue_qty;//$post_data['approve_qty_'.$indent_cart->id];
                                    $up['issue_by_id'] = Auth()->User()->id;
                                    $up['issue_by_name'] = Auth()->User()->name;
                                    $up['issue_date'] = time();
                                    StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'status'=>1,'id'=>$indent_cart->id])->update($up);
                                }
                            }
                            if($else_flag==0 || $else_flag==1)
                            {
                                ##### condition for selected batch
                                if($batch_value->item_id==$batch_value_item_id  && $batch_value->batch_no==$batch_value_batch_no)
                                {
                                    ##########  start store stock transactions  ##########
                                    #########   check grn batch stock item quantity
                                    $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($batch_value->item_id,$batch_value->item_code,$batch_value->batch_no);
                                    
                                    $total_quantity = 0;
                                    if($batch==true)
                                    {
                                        ##########  update item quantity
                                        $dbBatch['total_quantity'] = $batch_net_qty;//$total_quantity;
                                        StoreGrnBatch::where(['item_id'=>$batch_value->item_id, 'item_code'=>$batch_value->item_code,'batch_no'=>$batch_value->batch_no])->update($dbBatch);
                                        ##########  get variable for batch transaction
                                        $dbBatchTrxn['transaction_by'] = 'Indent Issue';
                                        $dbBatchTrxn['reason'] = 'Remove quantity from Indent Issue';         
                                        $dbBatchTrxn['item_id'] = $batch_value->item_id;
                                        $dbBatchTrxn['batch_no'] = $batch_value->batch_no;
                                        $dbBatchTrxn['model_no'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->model_no;
                                        $dbBatchTrxn['exp_date'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->exp_date;
                                        $dbBatchTrxn['company_id'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->company_id;
                                        $dbBatchTrxn['company_name'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->company_name;
                                        $dbBatchTrxn['transaction_type'] ='Debit';
                                        $dbBatchTrxn['credit_quantity'] = 0;
                                        $dbBatchTrxn['debit_quantity'] = $debit_quantity;//$post_data['approve_qty_'.$indent_cart->id];
                                        $dbBatchTrxn['balance_quantity'] = $batch_net_qty;//$total_quantity;
                                        $dbBatchTrxn['ptr_amt'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->ptr_amt;
                                        $dbBatchTrxn['mrp_amt'] = get_store_grn_batch_by_batch_no($batch_value->item_id)->mrp_amt;
                                        $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);

                                    }
                                    ##########  check daily stock
                                    $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch($batch_value->item_id, $batch_value->item_code,$batch_value->batch_no);
                                    if($item_stock==true)
                                    {
                                        $dbStock['item_id'] = $batch_value->item_id;
                                        $dbStock['batch_no'] = $batch_value->batch_no;
                                        $dbStock['opening_balance'] = $item_stock->opening_balance;
                                        $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                                        $dbStock['purchase_return'] = $item_stock->purchase_return;
                                        $dbStock['issue_item'] = $debit_quantity;//$post_data['approve_qty_'.$indent_cart->id];
                                        $dbStock['issue_return'] = $item_stock->issue_return;
                                        $this->update_data_in_store_item_stock($dbStock);
                                    }
                                    else
                                    {
                                        $dbStock['item_id'] = $batch_value->item_id;
                                        $dbStock['batch_no'] = $batch_value->batch_no;
                                        $dbStock['opening_balance'] = $total_quantity;
                                        $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                                        $dbStock['purchase_return'] = $item_stock->purchase_return;
                                        $dbStock['issue_item'] = $debit_quantity;//$post_data['approve_qty_'.$indent_cart->id];
                                        $dbStock['issue_return'] = $item_stock->issue_return;
                                        $this->insert_data_in_store_item_stock($dbStock);
                                    }
                                    ##########  close store stock transactions  ##########
                                }
                            }
                        }
                    }
                    ##########  genrate item issue qr code
                    if($store_item->assets_status=='applicable')
                    {
                        $qr_code_last_row_id = DB::table('store_indent_item_issue_qr_codes')->select('id')->orderBy('id','desc')->first();
                        $batch_details = get_store_grn_batch_by_item_id($store_item->id);
                        $qr_code_last_id = $qr_code_last_row_id->id;
                        $center_code = website_setting_with_selected_column()->code;
                        $department_name = strtoupper(str_replace_global($indent_cart->intra_store_name));
                        $item_code = $store_item->code;
                        for($rq=0; $rq<$post_data['approve_qty_'.$indent_cart->id]; $rq++)
                        {
                            if($batch_details->sr_no)
                            {
                                $batchSrNo = $batch_details->sr_no;
                                $qr_code_name = $center_code.'-'.$department_name.'-'.$item_code.'-'.$batchSrNo.'-'.$qr_code_last_id++;
                            }
                            else
                            {
                                $qr_code_name = $center_code.'-'.$department_name.'-'.$item_code.'-'.$qr_code_last_id++;
                            }
                            $qr_code_url = url('store/item-detail-invoice/'.$qr_code_name);

                            $qrcode= $qr_code_name.'.png';
                            $path= website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$qrcode;
                            QRCode::text($qr_code_url)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 

                            $insQr = new Store_indent_item_issue_qr_code;
                            $insQr->uuid = time().mt_rand().$rq;
                            $insQr->requestion_no = $page_data['indent']->request_no;
                            $insQr->cart_id = $indent_cart->id;
                            $insQr->issue_type = "Indent";
                            $insQr->issue_code = $qr_code_name;
                            $insQr->qr_code = $qrcode;
                            $insQr->status = 1;
                            $insQr->created_by_id = Auth()->User()->id;
                            $insQr->created_by_name = Auth()->User()->name;
                            $insQr->center_code = Auth()->User()->center_code;
                            $insQr->timestamp = $timestamps;
                            $insQr->save();
                        }
                    }
                }
                // dd($post_data);
                #########   update indent table row
                $upSI['issue_refrance_no'] = $post_data['issue_refrance_no'];
                $upSI['status'] = 3;
                $upSI['issue_by_id'] = Auth()->User()->id;
                $upSI['issue_by_name'] = Auth()->User()->name;
                $upSI['issue_date'] = time();
                StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>1])->update($upSI);
                return $response = [
                    'status' => 200,
                    'msg'=> 'Item Issue Successfully.',
                    'id'=>$id,
                    'timestamps'=>$timestamps,
                ];
            });
            if($transaction_qry['status']==200)
            {
                $other_url = $transaction_qry['id'].'/issue-against-request-invoice/'.$transaction_qry['timestamps'];
                return redirect('store/transaction/intra-store/issue-against-request')->with(['success'=>'Item Purchased Successfully.','other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('error',"Item not added Yet.");
            }
            
        }
        return redirect('store/transaction/intra-store/indent-approval')->with('success',"Indent Approve successfully.");
    }
    function store_issue_against_request(Request $request, $id, $timestamps)
    {
        $post_data = $request->post();
        if ($post_data) {
            $transaction_qry = DB::transaction(function () use ($request, $post_data, $id, $timestamps) {
                
                $page_data['indent'] = StoreIndent::where(['id' => $id, 'time_stamps' => $timestamps, 'status' => 1])->first();
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no' => $page_data['indent']->request_no, 'status' => 1])->get();
                
                $order_counter = 0; // Initialize counter
                
                foreach ($page_data['indent_carts'] as $indent_cart) {
                    
                    $store_item = DB::table('store_item_masters')
                        ->select('id', 'code', 'assets', 'assets_status')
                        ->where(['id' => $indent_cart->item_id])
                        ->first();
                    
                    $requested_qty = $post_data['approve_qty_' . $indent_cart->id];
                    $remaining_qty = $requested_qty;
                    
                    // Get batches with available quantity
                    $batches = StoreGrnBatch::where(['item_id' => $indent_cart->item_id])
                        ->where('total_quantity', '>', 0)
                        ->orderBy('id')
                        ->get();
                    
                    $is_first_batch = true;
                    
                    foreach ($batches as $batch) {
                        
                        if ($remaining_qty <= 0) {
                            break; // No more quantity to issue
                        }
                        
                        // Calculate how much to issue from this batch
                        $issue_from_batch = min($remaining_qty, $batch->total_quantity);
                        $new_batch_qty = $batch->total_quantity - $issue_from_batch;
                        
                        // First batch: Update the original indent cart record
                        if ($is_first_batch) {
                            $update_data = [
                                'status' => 3,
                                'issue_refrance_no' => $post_data['issue_refrance_no'],
                                'batch_id' => $batch->id,
                                'batch_no' => $batch->batch_no,
                                'total_quantity' => $batch->total_quantity,
                                'issue_quantity' => $issue_from_batch,
                                'issue_by_id' => Auth()->User()->id,
                                'issue_by_name' => Auth()->User()->name,
                                'issue_date' => time(),
                            ];
                            
                            StoreIndentCart::where([
                                'request_no' => $page_data['indent']->request_no,
                                'status' => 1,
                                'id' => $indent_cart->id
                            ])->update($update_data);

                            $updatedCart = StoreIndentCart::find($indent_cart->id);
                            $processed_indent_carts[] = $updatedCart;
                            
                            $is_first_batch = false;
                            
                        } else {
                            // Subsequent batches: Create new indent cart records
                            $indentIns = new StoreIndentCart;
                            $indentIns->request_no = $indent_cart->request_no;
                            $indentIns->order_id = time() . (++$order_counter);
                            $indentIns->intra_store_id = $indent_cart->intra_store_id;
                            $indentIns->intra_store_name = $indent_cart->intra_store_name;
                            $indentIns->item_id = $indent_cart->item_id;
                            $indentIns->item_code = $indent_cart->item_code;
                            $indentIns->item_name = $indent_cart->item_name;
                            $indentIns->item_unit_id = $indent_cart->item_unit_id;
                            $indentIns->item_unit_name = $indent_cart->item_unit_name;
                            $indentIns->batch_id = $batch->id;
                            $indentIns->batch_no = $batch->batch_no;
                            $indentIns->total_quantity = $batch->total_quantity;
                            $indentIns->status = 3;
                            $indentIns->issue_refrance_no = $post_data['issue_refrance_no'];
                            $indentIns->issue_quantity = $issue_from_batch;
                            $indentIns->issue_by_id = Auth()->User()->id;
                            $indentIns->issue_by_name = Auth()->User()->name;
                            $indentIns->issue_date = time();
                            $indentIns->issue_type = 'Indent';
                            $indentIns->save();

                            $processed_indent_carts[] = $indentIns;
                        }
                        
                        // Update batch quantity
                        StoreGrnBatch::where([
                            'item_id' => $batch->item_id,
                            'item_code' => $batch->item_code,
                            'batch_no' => $batch->batch_no
                        ])->update(['total_quantity' => $new_batch_qty]);
                        
                        // Insert batch transaction
                        $batch_info = get_store_grn_batch_by_batch_no($batch->item_id);
                        
                        $dbBatchTrxn = [
                            'transaction_by' => 'Indent Issue',
                            'reason' => 'Remove quantity from Indent Issue',
                            'item_id' => $batch->item_id,
                            'batch_no' => $batch->batch_no,
                            'model_no' => $batch_info->model_no ?? null,
                            'exp_date' => $batch_info->exp_date ?? null,
                            'company_id' => $batch_info->company_id ?? null,
                            'company_name' => $batch_info->company_name ?? null,
                            'transaction_type' => 'Debit',
                            'credit_quantity' => 0,
                            'debit_quantity' => $issue_from_batch,
                            'balance_quantity' => $new_batch_qty,
                            'ptr_amt' => $batch_info->ptr_amt ?? 0,
                            'mrp_amt' => $batch_info->mrp_amt ?? 0,
                        ];
                        $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);
                        
                        // Update daily stock
                        $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch(
                            $batch->item_id,
                            $batch->item_code,
                            $batch->batch_no
                        );
                        
                        $dbStock = [
                            'item_id' => $batch->item_id,
                            'batch_no' => $batch->batch_no,
                            'opening_balance' => $item_stock->opening_balance ?? 0,
                            'purchase_receive' => $item_stock->purchase_receive ?? 0,
                            'purchase_return' => $item_stock->purchase_return ?? 0,
                            'issue_item' => $issue_from_batch,
                            'issue_return' => $item_stock->issue_return ?? 0,
                        ];
                        
                        if ($item_stock) {
                            $this->update_data_in_store_item_stock($dbStock);
                        } else {
                            $this->insert_data_in_store_item_stock($dbStock);
                        }
                        
                        // Reduce remaining quantity
                        $remaining_qty -= $issue_from_batch;
                    }
                    
                    // Generate QR codes if applicable
                    if ($store_item->assets_status == 'applicable') {
                        foreach ($processed_indent_carts as $processedCart) {
                            $this->generateQRCodes($processedCart, $store_item, $page_data['indent'], $processedCart->issue_quantity, $timestamps);
                        }
                    }
                }
                
                // Update indent table
                StoreIndent::where(['id' => $id, 'time_stamps' => $timestamps, 'status' => 1])->update([
                    'issue_refrance_no' => $post_data['issue_refrance_no'],
                    'status' => 3,
                    'issue_by_id' => Auth()->User()->id,
                    'issue_by_name' => Auth()->User()->name,
                    'issue_date' => time(),
                ]);
                
                return [
                    'status' => 200,
                    'msg' => 'Item Issue Successfully.',
                    'id' => $id,
                    'timestamps' => $timestamps,
                ];
            });
            
            if ($transaction_qry['status'] == 200) {
                $other_url = $transaction_qry['id'] . '/issue-against-request-invoice/' . $transaction_qry['timestamps'];
                return redirect('store/transaction/intra-store/issue-against-request')
                    ->with(['success' => 'Item Issued Successfully.', 'other_url' => $other_url]);
            } else {
                return redirect()->back()->with('error', "Item not issued.");
            }
        }
        
        return redirect('store/transaction/intra-store/indent-approval')
            ->with('success', "Indent Approve successfully.");
    }

    // Extract QR code generation to separate method
    private function generateQRCodes($indent_cart, $store_item, $indent, $qty, $timestamps)
    {
        $qr_code_last_row = DB::table('store_indent_item_issue_qr_codes')
            ->select('id')
            ->orderBy('id', 'desc')
            ->first();
        
        $batch_details = get_store_grn_batch_by_item_id($store_item->id);
        $qr_code_last_id = $qr_code_last_row->id ?? 0;
        $center_code = website_setting_with_selected_column()->code;
        $department_name = strtoupper(str_replace_global($indent_cart->intra_store_name));
        $item_code = $store_item->code;
        
        for ($rq = 0; $rq < $qty; $rq++) {
            if (isset($batch_details->sr_no) && $batch_details->sr_no) {
                $batchSrNo = $batch_details->sr_no;
                $qr_code_name = $center_code . '-' . $department_name . '-' . $item_code . '-' . $batchSrNo . '-' . ++$qr_code_last_id;
            } else {
                $qr_code_name = $center_code . '-' . $department_name . '-' . $item_code . '-' . ++$qr_code_last_id;
            }
            
            $qr_code_url = url('store/item-detail-invoice/' . $qr_code_name);
            $qrcode = $qr_code_name . '.png';
            $path = website_setting()->assets . '/qr_code/store_indent_item_issue_qr_code/' . $qrcode;
            
            QRCode::text($qr_code_url)->setSize(8)->setMargin(2)->setOutFile($path)->png();
            
            $insQr = new Store_indent_item_issue_qr_code;
            $insQr->uuid = time() . mt_rand() . $rq;
            $insQr->requestion_no = $indent->request_no;
            $insQr->cart_id = $indent_cart->id;
            $insQr->issue_type = "Indent";
            $insQr->issue_code = $qr_code_name;
            $insQr->qr_code = $qrcode;
            $insQr->status = 1;
            $insQr->created_by_id = Auth()->User()->id;
            $insQr->created_by_name = Auth()->User()->name;
            $insQr->center_code = Auth()->User()->center_code;
            $insQr->timestamp = $timestamps;
            $insQr->save();
        }
    }
    function issue_against_request_invoice($id,$timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps])->whereIn('status',[3,4])->first();
        $page_data['indent_cart'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no])->orderBy('item_id')->get();
        return view('store/transaction/indentInvoice',['page_data'=>$page_data]);
    }
    function direct_issue(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['dep'] = Ph_intra_store::get();
        if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndent::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['issue_type'=>'Direct','status'=>3])->orderBy('id','DESC')->get();
            return view('store/transaction/direct_issue',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            
            return view('store/transaction/direct_issue',['results'=>$results,'page_data'=>$page_data]);
        }
        
    }
    function storeDirectIssue(Request $request)
    {
        $post_data = $request->post();
        $response = [];
        $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
            ##########  check session data exist or not 
            $direct_issue_session_id = $request->session()->get('direct_issue_session_id');
            $results = StoreIndentSessionCart::where(['session_id'=>$direct_issue_session_id])->get();
            if(count($results)>0)
            {
                $request_no = str_replace('/','',get_today_order_id('SIDN','store_indents')); $i=1; $timestamps = time();
                foreach($results as $result)
                {
                    $store_item = DB::table('store_item_masters')->select('code','assets','assets_status')->where(['id'=>$result->item_id])->first();

                    ##########  insert data store indent cart table
                    $db = new StoreIndentCart;
                    $db->request_no = $request_no;
                    $db->intra_store_id = $post_data['intra_store_id'];
                    $db->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                    $db->order_id = time().$i++;
                    $db->item_id = $result->item_id;
                    $db->item_code = $result->item_code;
                    $db->item_name = $result->item_name;
                    $db->item_unit_id = $result->item_unit_id;
                    $db->item_unit_name = $result->item_unit_name;
                    $db->batch_id = $result->batch_id;
                    $db->batch_no = $result->batch_no;
                    $db->total_quantity = $result->total_quantity;
                    $db->request_qty = $result->request_qty;
                    $db->remarks = $post_data['remarks'];
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->status = 3;
                    $db->time_stamps = $timestamps;
                    $db->approve_qty = $result->request_qty;
                    $db->approve_by_id = Auth()->User()->id;
                    $db->approve_by_name = Auth()->User()->name;
                    $db->approve_remarks = $post_data['remarks'];
                    $db->approve_time_stamps = $timestamps;
                    $db->issue_refrance_no = $post_data['refrance_no'];
                    $db->issue_quantity = $result->request_qty;
                    $db->issue_by_id = Auth()->User()->id;
                    $db->issue_by_name = Auth()->User()->name;
                    $db->issue_type = 'Direct';
                    $db->issue_date = $timestamps;
                    $db->save();
                    $last_cart_ins_id = DB::getPDO()->lastInsertId();
                    ##########  start store stock transactions  ##########
                    #########   check grn batch stock item quantity
                    $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($result->item_id,$result->item_code,$result->batch_no);
                    $total_quantity = 0;
                    if($batch==true)
                    {
                        ##########  update item quantity
                        $total_quantity = $batch->total_quantity - $result->request_qty;
                        $dbBatch['total_quantity'] = $total_quantity;
                        StoreGrnBatch::where(['item_id'=>$result->item_id, 'item_code'=>$result->item_code,'batch_no'=>$result->batch_no])->update($dbBatch);
                        ##########  get variable for batch transaction
                        $dbBatchTrxn['transaction_by'] = 'Direct Issue';
                        $dbBatchTrxn['reason'] = 'Remove quantity from direct Issue';         
                        $dbBatchTrxn['item_id'] = $batch->item_id;
                        $dbBatchTrxn['batch_no'] = $batch->batch_no;
                        $dbBatchTrxn['model_no'] = $batch->model_no;
                        $dbBatchTrxn['exp_date'] = $batch->exp_date;
                        $dbBatchTrxn['company_id'] = $batch->company_id;
                        $dbBatchTrxn['company_name'] = $batch->company_name;
                        $dbBatchTrxn['transaction_type'] ='Debit';
                        $dbBatchTrxn['credit_quantity'] = 0;
                        $dbBatchTrxn['debit_quantity'] = $result->request_qty;
                        $dbBatchTrxn['balance_quantity'] = $total_quantity;
                        $dbBatchTrxn['ptr_amt'] = $batch->ptr_amt;
                        $dbBatchTrxn['mrp_amt'] = $batch->mrp_amt;
                        $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);

                    }
                    ##########  check daily stock
                    $item_stock = get_today_item_stock_with_item_id_item_code_ite_batch($result->item_id, $result->item_code,$result->batch_no);
                    if($item_stock==true)
                    {
                        $dbStock['item_id'] = $result->item_id;
                        $dbStock['batch_no'] = $result->batch_no;
                        $dbStock['opening_balance'] = $item_stock->opening_balance;
                        $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                        $dbStock['purchase_return'] = $item_stock->purchase_return;
                        $dbStock['issue_item'] = $result->request_qty + $result->request_qty;
                        $dbStock['issue_return'] = $item_stock->issue_return;
                        $this->update_data_in_store_item_stock($dbStock);
                    }
                    else
                    {
                        $dbStock['item_id'] = $result->item_id;
                        $dbStock['batch_no'] = $result->batch_no;
                        $dbStock['opening_balance'] = $total_quantity;
                        $dbStock['purchase_receive'] = $item_stock->purchase_receive;
                        $dbStock['purchase_return'] = $item_stock->purchase_return;
                        $dbStock['issue_item'] = $result->request_qty;
                        $dbStock['issue_return'] = $item_stock->issue_return;
                        $this->insert_data_in_store_item_stock($dbStock);
                    }
                    
                    ##########  close store stock transactions  ##########
                    ###########  start store department transactions  ##########
                    ########### check batch item exist or not
                    $department_batch = $this->get_grn_department_batch_row_by_item_id_code_department_id($result->item_id,$result->item_code,$result->batch_no,$post_data['intra_store_id']);
                    $total_dep_quantity = $department_batch->total_quantity + $result->request_qty;
                    if($department_batch==true)
                    {
                        ##########  update store department quantity
                        StoreGrnDepartmentBatch::where(['item_id'=>$result->item_id, 'item_code'=>$result->item_code,'batch_no'=>$result->batch_no,'department_id'=>$post_data['intra_store_id']])->update(['total_quantity'=>$total_dep_quantity]);
                    }
                    else
                    {
                        ##########  insert new item
                        $depBatIns = new StoreGrnDepartmentBatch;
                        $depBatIns->item_id = $result->item_id;
                        $depBatIns->item_code = $result->item_code;
                        $depBatIns->item_name = $result->item_name;
                        $depBatIns->department_id = $post_data['intra_store_id'];
                        $depBatIns->department_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                        $depBatIns->item_unit_id = $batch->item_unit_id;
                        $depBatIns->item_unit_name = $batch->item_unit_name;
                        $depBatIns->batch_no = $result->batch_no;
                        $depBatIns->model_no = $batch->model_no;
                        $depBatIns->exp_date = $batch->exp_date;
                        $depBatIns->company_id = $batch->company_id;
                        $depBatIns->company_name = $batch->company_name;
                        $depBatIns->total_quantity = $total_dep_quantity;
                        $depBatIns->ptr_amt = $batch->ptr_amt;
                        $depBatIns->mrp_amt = $batch->mrp_amt;
                        $depBatIns->tax_id = $batch->tax_id;
                        $depBatIns->tax_amt = $batch->tax_amt;
                        $depBatIns->save();
                    }
                    ##########  check department daily stock
                    $item_dep_stock = get_today_department_wise_item_stock_with_batch($result->item_id, $result->item_code,$result->batch_no,$post_data['intra_store_id']);
                    if($item_stock==true)
                    {
                        $dbDepStock['item_id'] = $result->item_id;
                        $dbDepStock['batch_no'] = $result->batch_no;
                        $dbDepStock['department_id'] = $post_data['intra_store_id'];
                        $dbDepStock['opening_balance'] = $item_dep_stock->opening_balance;
                        $dbDepStock['purchase_receive'] = $item_dep_stock->purchase_receive + $result->rquired_qty + $result->free_qty;
                        $dbDepStock['purchase_return'] = $item_dep_stock->purchase_return;
                        $dbDepStock['issue_item'] = $result->request_qty;
                        $dbDepStock['issue_return'] = $item_dep_stock->issue_return;
                        $this->update_data_in_store_department_item_stock($dbDepStock);
                    }
                    else
                    {
                        $dbDepStock['item_id'] = $result->item_id;
                        $dbDepStock['batch_no'] = $result->batch_no;
                        $dbDepStock['department_id'] = $post_data['intra_store_id'];
                        $dbDepStock['opening_balance'] = $total_dep_quantity;
                        $dbDepStock['purchase_receive'] = $total_dep_quantity;
                        $dbDepStock['purchase_return'] = $item_dep_stock->purchase_return;
                        $dbDepStock['issue_item'] = $result->request_qty;
                        $dbDepStock['issue_return'] = $item_dep_stock->issue_return;
                        $this->insert_data_in_store_department_item_stock($dbDepStock);
                    }
                    
                    ##########  get variable for batch department transaction
                    $dbBatchDepTrxn['transaction_by'] = 'Direct Grn Purchase';
                    $dbBatchDepTrxn['reason'] = 'add item into item by direct grn purchase';
                    $dbBatchDepTrxn['item_id'] = $result->item_id;
                    $dbBatchDepTrxn['department_id'] = $post_data['intra_store_id'];
                    $dbBatchDepTrxn['batch_no'] = $result->batch_no;
                    $dbBatchDepTrxn['model_no'] = $result->model_no;
                    $dbBatchDepTrxn['exp_date'] = $result->exp_date;
                    $dbBatchDepTrxn['company_id'] = $result->company_id;
                    $dbBatchDepTrxn['company_name'] = $result->company_name;
                    $dbBatchDepTrxn['transaction_type'] ='Credit';
                    $dbBatchDepTrxn['credit_quantity'] = $result->rquired_qty + $result->free_qty;
                    $dbBatchDepTrxn['debit_quantity'] = 0;
                    $dbBatchDepTrxn['balance_quantity'] = $total_dep_quantity;
                    $dbBatchDepTrxn['ptr_amt'] = $result->ptr_amt;
                    $dbBatchDepTrxn['mrp_amt'] = $result->mrp_amt;
                    $this->insert_data_into_store_department_batch_transaction_table($dbBatchDepTrxn);
                    ###########  close store department transactions  ##########
                    ##########  genrate item issue qr code
                    if($store_item->assets_status=='applicable')
                    {
                        $qr_code_last_row_id = DB::table('store_indent_item_issue_qr_codes')->select('id')->orderBy('id','desc')->first();
                        $qr_code_last_id = $qr_code_last_row_id->id;
                        $center_code = website_setting_with_selected_column()->code;
                        $department_name = strtoupper(str_replace_global(get_ph_intra_store_by_id($post_data['intra_store_id'])->name));
                        $item_code = $store_item->code;
                        for($rq=0; $rq<$result->request_qty; $rq++)
                        {
                            $qr_code_name = $center_code.'-'.$department_name.'-'.$item_code.'-'.$qr_code_last_id++;
                            $qr_code_url = url('store/item-detail-invoice/'.$qr_code_name);

                            $qrcode= $qr_code_name.'.png';
                            $path= website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$qrcode;
                            QRCode::text($qr_code_url)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 

                            // $qrcode = $qr_code_name.'.png';
                            // $qr_code_path = 'store_indent_item_issue_qr_code';
                            // for_genrate_qr_code($qr_code_url,$qrcode,$qr_code_path);
                            
                            $insQr = new Store_indent_item_issue_qr_code;
                            $insQr->uuid = time().mt_rand().$rq;
                            $insQr->requestion_no = $request_no;
                            $insQr->cart_id = $last_cart_ins_id;
                            $insQr->issue_type = "Direct";
                            $insQr->issue_code = $qr_code_name;
                            $insQr->qr_code = $qrcode;
                            $insQr->status = 1;
                            $insQr->created_by_id = Auth()->User()->id;
                            $insQr->created_by_name = Auth()->User()->name;
                            $insQr->center_code = Auth()->User()->center_code;
                            $insQr->timestamp = $timestamps;
                            $insQr->save();
                        }
                    }
                }
                // echo $store_item->assets_status;
                // die();
                // genrate qr code
                $qr_code_name = time().mt_rand(00,99);
                $qrcode=$qr_code_name.'.png';
                $path= website_setting()->assets.'/qr_code/storeIndent/'.$qr_code_name.'.png';
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                ##########  insert data in store direct grn purchase table
                $dbI = new StoreIndent;
                $dbI->request_no = $request_no;
                $dbI->intra_store_id = $post_data['intra_store_id'];
                $dbI->intra_store_name = get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $dbI->qr_code = $qrcode;
                $dbI->refrance_no = $post_data['refrance_no'];
                $dbI->date_of_request = $post_data['date_of_request'];
                $dbI->remarks = $post_data['remarks'];
                $dbI->created_by_id = Auth()->User()->id;
                $dbI->created_by_name = Auth()->User()->name;
                $dbI->center_code = Auth()->User()->center_code;
                $dbI->time_stamps = $timestamps;
                $dbI->issue_by_id = Auth()->User()->id;
                $dbI->issue_by_name = Auth()->User()->name;
                $dbI->issue_date = $timestamps;
                $dbI->issue_type = 'Direct';
                $dbI->status = 3;
                $ins_qry = $dbI->save();
                $issue_last_id = DB::getPDO()->lastInsertId();
                ##########  delete all session data
                StoreIndentSessionCart::where(['session_id'=>$direct_issue_session_id])->delete();
                return $response = [
                    'status' => 200,
                    'id'=>$issue_last_id,
                    'timestamps'=>$timestamps,
                    'msg'=> 'Indent Requested Successfully.',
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
            $other_url = $transaction_qry['id'].'/direct-issue-invoice/'.$transaction_qry['timestamps'];
            return redirect()->back()->with(['success'=>'Item Issue Successfully.','other_url'=>$other_url]);
        }
        else
        {
            return redirect()->back()->with('error',"Item not added Yet.");
        }
    }
    function store_item_details_invoice($issue_code)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = DB::table('store_indent_item_issue_qr_codes')
        ->select('store_indent_carts.item_name as cart_item_name','store_indent_carts.batch_no as cart_batch_no','store_indent_item_issue_qr_codes.created_at as qr_created_at','store_indent_item_issue_qr_codes.issue_code as qr_issue_code','store_indent_item_issue_qr_codes.qr_code as qr_qr_code','store_grn_batches.exp_date as batch_exp_date','store_grn_batches.sr_no as batch_sr_no','store_grn_batches.model_no as batch_model_no','store_grn_batches.company_name as batch_company_name','request_no','intra_store_name')
        ->join('store_indent_carts','store_indent_item_issue_qr_codes.cart_id','=','store_indent_carts.id')
        ->join('store_grn_batches','store_indent_carts.batch_no','store_grn_batches.batch_no')
        ->where(['store_indent_item_issue_qr_codes.issue_code'=>$issue_code])->first();
        // dd($page_data['row']);
        return view('store/transaction/store_item_details_invoice',['page_data'=>$page_data]);
    }
    function grn_issue_invoice($id, $type, $timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps])->first();
        $page_data['results'] = StoreIndentCart::where(['request_no'=>$page_data['row']->request_no])->get();
        return view('store/transaction/grn_issue_invoice',['page_data'=>$page_data]);
    }
    function item_qr_code_invoice($id)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = StoreIndentCart::where(['id'=>$id])->first();
        $page_data['results'] = Store_indent_item_issue_qr_code::where(['cart_id'=>$id])->get();
        return view('store/transaction/item_qr_code_invoice',['page_data'=>$page_data]);
    }
    function indentReceive(Request $request, $id='',$timestamps='')
    {
        $page_data = get_current_page_data();
        $page_data['indents'] = StoreIndent::where(['status'=>3,'issue_type'=>'Indent'])->get();
        $page_data['results'] = Ph_intra_store::get();
        if($id || $timestamps)
        {
            $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>3,'issue_type'=>'Indent'])->first();
            if($page_data['indent']==true)
            {
                $page_data['requests'] = StoreIndent::where(['status'=>3,'intra_store_id'=>$page_data['indent']->intra_store_id,'issue_type'=>'Indent'])->get();
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no])->get();
                return view('store/transaction/indentReceive',['page_data'=>$page_data,'indent_id'=>$id,'timestamps'=>$timestamps]);
            }
            else
            {
                return redirect()->back()->with('error',"Invalid request no.");
            }
        }
        else if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndentReceive::query();
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/transaction/indentReceive',['page_data'=>$page_data,'results'=>$results]);
        }
        else
        {
            return view('store/transaction/indentReceive',['page_data'=>$page_data]);
        }
        
    }
    function storeIndentReceive(Request $request,$id,$timestamps)
    {
        $post_data = $request->post();
        if($post_data)
        {
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response, $id,$timestamps) {
                $page_data['indent'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>3])->first();
                $page_data['indent_carts'] = StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no])->get();
                $receive_no = 'INDREC'.time(); $ir = 1;
                foreach($page_data['indent_carts'] as $indent_cart)
                {
                    ##########  store indent receive cart table
                    $dbIRC = new StoreIndentReceiveCart;
                    $dbIRC->receive_no = $receive_no;
                    $dbIRC->store_id = $page_data['indent']->intra_store_id;
                    $dbIRC->store_name = $page_data['indent']->intra_store_name;
                    $dbIRC->indent_cart_order_id = $indent_cart->order_id;
                    $dbIRC->order_id = time().$i.mt_rand(00,99);
                    $dbIRC->item_id = $indent_cart->item_id;
                    $dbIRC->item_code = $indent_cart->item_code;
                    $dbIRC->item_name = $indent_cart->item_name;
                    $dbIRC->item_unit_id = $indent_cart->item_unit_id;
                    $dbIRC->item_unit_name = $indent_cart->item_unit_name;
                    $dbIRC->batch_id = $indent_cart->batch_id;
                    $dbIRC->batch_no = $indent_cart->batch_no;
                    $dbIRC->receive_qty = $indent_cart->issue_quantity;
                    $dbIRC->created_by_id = Auth()->User()->id;
                    $dbIRC->created_by_name = Auth()->User()->name;
                    $dbIRC->center_code = Auth()->User()->center_code;
                    $dbIRC->time_stamps = $this->store_time_stamp;
                    $dbIRC->status = 1;
                    $dbIRC->save();
                    ###########  start store department transactions  ##########
                    ########### check department batch item exist or not
                    $batch = $this->get_grn_batch_row_by_item_id_and_code_and_batch($indent_cart->item_id,$indent_cart->item_code,$indent_cart->batch_no);
                    $department_batch = $this->get_grn_department_batch_row_by_item_id_code_department_id($indent_cart->item_id,$indent_cart->item_code,$indent_cart->batch_no,$page_data['indent']->intra_store_id);
                    $total_dep_quantity = $department_batch->total_quantity + $indent_cart->issue_quantity;
                    if($department_batch==true)
                    {
                        ##########  update store department quantity
                        StoreGrnDepartmentBatch::where(['item_id'=>$indent_cart->item_id, 'item_code'=>$indent_cart->item_code,'batch_no'=>$indent_cart->batch_no,'department_id'=>$page_data['indent']->intra_store_id])->update(['total_quantity'=>$total_dep_quantity]);
                    }
                    else
                    {
                        ##########  insert new item
                        $depBatIns = new StoreGrnDepartmentBatch;
                        $depBatIns->item_id = $indent_cart->item_id;
                        $depBatIns->item_code = $indent_cart->item_code;
                        $depBatIns->item_name = $indent_cart->item_name;
                        $depBatIns->department_id = $page_data['indent']->intra_store_id;
                        $depBatIns->department_name = get_ph_intra_store_by_id($page_data['indent']->intra_store_id)->name;
                        $depBatIns->item_unit_id = $batch->item_unit_id;
                        $depBatIns->item_unit_name = $batch->item_unit_name;
                        $depBatIns->batch_no = $batch->batch_no;
                        $depBatIns->model_no = $batch->model_no;
                        $depBatIns->exp_date = $batch->exp_date;
                        $depBatIns->company_id = $batch->company_id;
                        $depBatIns->company_name = $batch->company_name;
                        $depBatIns->total_quantity = $total_dep_quantity;
                        $depBatIns->ptr_amt = $batch->ptr_amt;
                        $depBatIns->mrp_amt = $batch->mrp_amt;
                        $depBatIns->tax_id = $batch->tax_id;
                        $depBatIns->tax_amt = $batch->tax_amt;
                        $depBatIns->save();
                    }
                    ##########  check department daily stock
                    $item_dep_stock = get_today_department_wise_item_stock_with_batch($indent_cart->item_id, $indent_cart->item_code,$indent_cart->batch_no,$page_data['indent']->intra_store_id);
                    if($item_stock==true)
                    {
                        $dbDepStock['item_id'] = $indent_cart->item_id;
                        $dbDepStock['batch_no'] = $indent_cart->batch_no;
                        $dbDepStock['department_id'] = $page_data['indent']->intra_store_id;
                        $dbDepStock['opening_balance'] = $item_dep_stock->opening_balance;
                        $dbDepStock['purchase_receive'] = $item_dep_stock->purchase_receive + $indent_cart->issue_quantity;
                        $dbDepStock['purchase_return'] = $item_dep_stock->purchase_return;
                        $dbDepStock['issue_item'] = $indent_cart->issue_quantity;;
                        $dbDepStock['issue_return'] = $item_dep_stock->issue_return;
                        $this->update_data_in_store_department_item_stock($dbDepStock);
                    }
                    else
                    {
                        $dbDepStock['item_id'] = $indent_cart->item_id;
                        $dbDepStock['batch_no'] = $indent_cart->batch_no;
                        $dbDepStock['department_id'] = $page_data['indent']->intra_store_id;
                        $dbDepStock['opening_balance'] = $total_dep_quantity;
                        $dbDepStock['purchase_receive'] = $total_dep_quantity;
                        $dbDepStock['purchase_return'] = $item_dep_stock->purchase_return;
                        $dbDepStock['issue_item'] = $indent_cart->issue_quantity;
                        $dbDepStock['issue_return'] = $item_dep_stock->issue_return;
                        $this->insert_data_in_store_department_item_stock($dbDepStock);
                    }
                
                    ##########  get variable for batch department transaction
                    $dbBatchDepTrxn['transaction_by'] = 'Indent Receive';
                    $dbBatchDepTrxn['reason'] = 'Indent Receive';
                    $dbBatchDepTrxn['item_id'] = $indent_cart->item_id;
                    $dbBatchDepTrxn['department_id'] = $indent_cart->intra_store_id;
                    $dbBatchDepTrxn['batch_no'] = $batch->batch_no;
                    $dbBatchDepTrxn['model_no'] = $batch->model_no;
                    $dbBatchDepTrxn['exp_date'] = $batch->exp_date;
                    $dbBatchDepTrxn['company_id'] = $batch->company_id;
                    $dbBatchDepTrxn['company_name'] = $batch->company_name;
                    $dbBatchDepTrxn['transaction_type'] ='Credit';
                    $dbBatchDepTrxn['credit_quantity'] = $indent_cart->issue_quantity;;
                    $dbBatchDepTrxn['debit_quantity'] = 0;
                    $dbBatchDepTrxn['balance_quantity'] = $total_dep_quantity;
                    $dbBatchDepTrxn['ptr_amt'] = $batch->ptr_amt;
                    $dbBatchDepTrxn['mrp_amt'] = $batch->mrp_amt;
                    $this->insert_data_into_store_department_batch_transaction_table($dbBatchDepTrxn);
                    ###########  close store department transactions  ##########

                    ##########  get department wise stock row by item id & intra store id
                    // $store_department_stock = $this->get_department_wise_stock_row_by_store_and_item_id($indent_cart->intra_store_id, $indent_cart->item_id);
                    // echo "<pre>";print_r($store_department_stock);
                    // $stock_total_qty = 0;
                    // if($store_department_stock==true)
                    // {
                    //     $stock_total_qty = $store_department_stock->total_quantity + $indent_cart->issue_quantity;
                    //     StoreDepartmentWiseStock::where(['store_id'=>$indent_cart->intra_store_id, 'item_id'=>$indent_cart->item_id])->update(['total_quantity'=>$stock_total_qty]);
                    // }
                    // else
                    // {
                    //     $stock_total_qty = $indent_cart->issue_quantity;
                    //     /////   variable for insert data in StoreDepartmentWiseStock table
                    //     $ins['store_id'] = $indent_cart->intra_store_id;
                    //     $ins['item_id'] = $indent_cart->item_id;
                    //     $ins['total_quantity'] = $stock_total_qty;
                    //     $this->insert_data_into_store_department_wise_stock_table($ins);
                    // }
                    // ##########  get variable for department wise stok tranaction table
                    // $stockTrxn['transaction_by'] = 'Indent Receive';
                    // $stockTrxn['reason'] = 'Indent Receive';
                    // $stockTrxn['store_id'] = $indent_cart->intra_store_id;
                    // $stockTrxn['item_id'] = $indent_cart->item_id;
                    // $stockTrxn['transaction_type'] ='Credit';
                    // $stockTrxn['credit_quantity'] = $indent_cart->issue_quantity;
                    // $stockTrxn['debit_quantity'] = 0;
                    // $stockTrxn['balance_quantity'] = $stock_total_qty;
                    // $this->insert_data_into_store_department_wise_stock_transaction_table($stockTrxn);
                    ##########  check daily stock department wise
                    // $department_wise_item_stock = get_today_department_wise_item_stock($indent_cart->item_id, $indent_cart->item_code, $indent_cart->intra_store_id);
                    // if($item_stock==true)
                    // {
                    //     $dbDepartmentStock['item_id'] = $indent_cart->item_id;
                    //     $dbDepartmentStock['department_id'] = $indent_cart->intra_store_id;
                    //     $dbDepartmentStock['opening_balance'] = $store_department_stock->total_quantity;
                    //     $dbDepartmentStock['purchase_receive'] = $department_wise_item_stock->purchase_receive;
                    //     $dbDepartmentStock['purchase_return'] = $department_wise_item_stock->purchase_return;
                    //     $dbDepartmentStock['issue_item'] = $store_department_stock->issue_item + $stock_total_qty;
                    //     $dbDepartmentStock['issue_return'] = $department_wise_item_stock->issue_return;
                    //     $this->update_data_in_department_wise_store_item_stock($dbDepartmentStock);
                    // }
                    // else
                    // {
                    //     $dbDepartmentStock['item_id'] = $indent_cart->item_id;
                    //     $dbDepartmentStock['department_id'] = $indent_cart->intra_store_id;
                    //     $dbDepartmentStock['opening_balance'] = $stock_total_qty;
                    //     $dbDepartmentStock['purchase_receive'] = $department_wise_item_stock->purchase_receive;;
                    //     $dbDepartmentStock['purchase_return'] = $department_wise_item_stock->purchase_return;
                    //     $dbDepartmentStock['issue_item'] = $stock_total_qty;
                    //     $dbDepartmentStock['issue_return'] = $department_wise_item_stock->issue_return;
                    //     $this->insert_data_in_department_wise_store_item_stock($dbDepartmentStock);
                    // }
                    // ##########  get store batch stock
                    // $store_stock = $this->get_grn_batch_row_by_item_id_and_code($indent_cart->item_id, $indent_cart->item_code);
                    // if($store_stock==true)
                    // {
                    //     ##########  update stock quantity in batch table
                    //     $current_qty = $store_stock->total_quantity - $indent_cart->issue_quantity;
                    //     StoreGrnBatch::where(['item_id'=>$indent_cart->item_id, 'item_code'=> $indent_cart->item_code])->update(['total_quantity'=>$current_qty]);
                    //     ##########  get variable for batch transaction
                    //     $dbBatchTrxn['transaction_by'] = 'issue against request';
                    //     $dbBatchTrxn['reason'] = 'Remove quantity for issue against request';         
                    //     $dbBatchTrxn['item_id'] = $indent_cart->item_id;
                    //     $dbBatchTrxn['batch_no'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->batch_no;
                    //     $dbBatchTrxn['model_no'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->model_no;
                    //     $dbBatchTrxn['exp_date'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->exp_date;
                    //     $dbBatchTrxn['company_id'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->company_id;
                    //     $dbBatchTrxn['company_name'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->company_name;
                    //     $dbBatchTrxn['transaction_type'] ='Debit';
                    //     $dbBatchTrxn['credit_quantity'] = 0;
                    //     $dbBatchTrxn['debit_quantity'] = $indent_cart->issue_quantity;
                    //     $dbBatchTrxn['balance_quantity'] = $current_qty;
                    //     $dbBatchTrxn['ptr_amt'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->ptr_amt;;
                    //     $dbBatchTrxn['mrp_amt'] = get_store_grn_batch_by_item_id($indent_cart->item_id)->mrp_amt;;
                    //     $this->insert_data_into_store_batch_transaction_table($dbBatchTrxn);
                        
                    // }
                    #########   update indent cart table row
                    StoreIndentCart::where(['request_no'=>$page_data['indent']->request_no,'id'=>$indent_cart->id])->update(['status'=>4]);
                }
                // dd($post_data);
                // genrate qr code for opd consultation
                $qr_code_name = time().mt_rand(00,99);
                $qrcode=$qr_code_name.'.png';
                $path= website_setting()->assets.'/qr_code/storeIndentReceive/'.$qr_code_name.'.png';
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                ##########  insert data into indent receive table
                $dbIR = new StoreIndentReceive;
                $dbIR->receive_no = $receive_no;
                $dbIR->indent_pr_no = $page_data['indent']->request_no;
                $dbIR->qr_code = $qrcode;
                $dbIR->store_id = $page_data['indent']->intra_store_id;
                $dbIR->store_name = $page_data['indent']->intra_store_name;
                $dbIR->date_of_request = $page_data['indent']->date_of_request;
                $dbIR->remarks = $post_data['remkars'];
                $dbIR->created_by_id = Auth()->User()->id;
                $dbIR->created_by_name = Auth()->User()->name;
                $dbIR->center_code = Auth()->User()->center_code;
                $dbIR->time_stamps = $this->store_time_stamp;
                $dbIR->status = 1;
                $dbIR->save();
                #########   update indent table row
                StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps,'status'=>3])->update(['status'=>4]);
                return $response = [
                    'status' => 200,
                    'msg'=> 'Item Issue Successfully.',
                    'receive_no'=>$receive_no,
                    'timestamps'=>$this->store_time_stamp,
                ];
            });
            if($transaction_qry['status']==200)
            {
                $other_url = $transaction_qry['receive_no'].'/indent-receive-invoice/'.$transaction_qry['timestamps'];
                return redirect('store/transaction/intra-store/indent-receive')->with(['success'=>'Item Purchased Successfully.','other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('error',"Item not added Yet.");
            }
            
        }
        return redirect('store/transaction/intra-store/indent-approval')->with('success',"Indent Approve successfully.");
    }
    function indentReceiveInvoice($receive_no,$timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['indentRec'] = StoreIndentReceive::where(['receive_no'=>$receive_no,'time_stamps'=>$timestamps])->first();
        $page_data['indentRecCart'] = StoreIndentReceiveCart::where(['receive_no'=>$page_data['indentRec']->receive_no])->get();
        return view('store/transaction/indentReceiveInvoice',['page_data'=>$page_data]);
    }
    function intra_store_return()
    {
        $page_data = get_current_page_data();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status','!=','1')->get();
        $results = DB::table('ph_intra_store_user_wise')->where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        return view('store/transaction/intra_store_return',['results'=>$results,'page_data'=>$page_data]);
    }
    function intra_store_return_session_cart(Request $request)
    {
        if($data = $request->all())
        {
            ##########  check session data exist or not 
            if(empty($request->session()->get('department_session_cart')))
            {
                ##########  if not exist then create session data
                $request->session()->put('department_session_cart', mt_rand(00000000,99999999));
                $department_session_cart = $request->session()->get('department_session_cart');
            }
            else
            {
                #########   if exist use this one
                $department_session_cart = $request->session()->get('department_session_cart');
            }
            ##########  get batch row by batch id
            $batch = StoreGrnDepartmentBatch::where(['item_id'=>$data['store_item_id'],'department_id'=>$data['department_id'],'batch_no'=>$data['batch_no']])->first();
            ##########  check if batch row is valid or not
            if($batch==false)
            {
                ##########  if get false response then return message invalid batch item
                echo "Invalid Batch Item.";
            }
            else
            {
                ##########  check item item id && batch no && session id exist or not
                $session_cart_row = Store_intra_store_return_session_cart::where(['session_id'=>$department_session_cart,'item_id'=>$data['store_item_id'],'department_id'=>$data['department_id'],'batch_no'=>$data['batch_no']])->first();
                if($session_cart_row==true)
                {
                    echo "This item already inserted into cart";
                }
                else
                {
                    if($batch==true && $batch->item_id!=$data['store_item_id'])
                    {
                        echo "This Batch Already Exists with Another Item.";
                    }
                    else if($batch==false)
                    {
                        echo "Invalid Batch.";
                    }
                    else
                    {
                        if($batch->total_quantity>=$data['return_qty'])
                        {
                            #########   insert data
                            $db = new Store_intra_store_return_session_cart;
                            $db->session_id = $department_session_cart;
                            $db->department_id = $data['department_id'];
                            $db->department_name = get_ph_intra_store_by_id($data['department_id'])->name;
                            $db->item_id = $data['store_item_id'];
                            $db->item_code = get_store_item_master_by_id($data['store_item_id'])->code;
                            $db->item_name = strtoupper(get_store_item_master_by_id($data['store_item_id'])->item_name);
                            $db->item_unit_id = $batch->item_unit_id;
                            $db->item_unit_name = $batch->item_unit_name;
                            $db->batch_no = $batch->batch_no;
                            $db->model_no = $batch->model_no;
                            $db->exp_date = $batch->exp_date;
                            $db->company_id = $batch->company_id;
                            $db->company_name = $batch->company_name;
                            $db->total_quantity = $batch->total_quantity;
                            $db->ptr_amt = $batch->ptr_amt;
                            $db->mrp_amt = $batch->mrp_amt;
                            $db->tax_id = $batch->tax_id;
                            $db->tax_amt = $batch->tax_amt;
                            $db->return_qty = $data['return_qty'];
                            $db->timestamp = time();
                            $db->save();
                            echo "Item Added Successfully";
                        }
                        else
                        {
                            echo "Invalid Item Quantity";
                        }
                    }
                }
            }
        }
    }
    function edit_intra_store_return_cart_item(Request $request, $id)
    {
        
        $page_data = get_current_page_data();
        $page_data['pharmacy_intra_store'] = DB::table('ph_intra_stores')->where('status','!=','1')->get();
        $results = DB::table('ph_intra_store_user_wise')->where('user_id',Auth()->User()->id)->orderBy('id','DESC')->get();
        $page_data['row'] = Store_intra_store_return_session_cart::where(['id'=>$id])->first();
        if($post_data = $request->post())
        {

        }
        else
        return view('store/transaction/intra_store_return',['results'=>$results,'page_data'=>$page_data]);
        
        
        return redirect()->back()->with('success',"Item Removed Successfully.");
    }
    function remove_intra_store_return_cart($id)
    {
        Store_intra_store_return_session_cart::where(['id'=>$id])->delete();
        return redirect()->back()->with('success',"Item Removed Successfully.");
    }
    function store_intra_store_return(Request $request)
    {
        $post_data = $request->post();
        if($post_data)
        {
            $response = [];
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response, $id,$timestamps) {
                $department_session_cart = $request->session()->get('department_session_cart');
                ##########  check item item id && batch no && session id exist or not
                $carts = Store_intra_store_return_session_cart::where(['session_id'=>$department_session_cart])->get();
                if(count($carts)>0)
                {                   
                    $return_no = 'SISR'.time(); $ir = 1;
                    foreach($carts as $cart)
                    {
                        $department_id = $cart->department_id;
                        $item_code = get_store_item_master_by_id($cart->item_id)->code;
                        ########### check department batch item exist or not
                        $batch = $this->get_grn_batch_row_by_item_id_and_code($cart->item_id,$cart->item_code,$cart->batch_no);
                        $department_batch = $this->get_grn_department_batch_row_by_item_id_code_department_id($cart->item_id,$cart->item_code,$cart->batch_no,$cart->department_id);
                        ##########  store indent receive cart table
                        $cartData = new Store_intra_store_return_cart;
                        $cartData->uid = time().mt_rand().$ir;
                        $cartData->return_no = $return_no;
                        $cartData->depatment_id = $cart->department_id;
                        $cartData->depatment_name = $cart->department_name;
                        $cartData->item_id = $cart->item_id;
                        $cartData->item_name = $cart->item_name;
                        $cartData->unit_id = $cart->item_unit_id;
                        $cartData->unit_name = $cart->item_unit_name;
                        $cartData->batch_no = $cart->batch_no;
                        $cartData->model_no = $cart->model_no;
                        $cartData->exp_date = $cart->exp_date;
                        $cartData->total_qty = $department_batch->total_quantity;
                        $cartData->return_qty = $cart->return_qty;
                        $cartData->ptr_amt = $cart->ptr_amt;
                        $cartData->mrp_amt = $cart->mrp_amt;
                        $cartData->created_by_id = Auth()->User()->id;
                        $cartData->created_by_name = Auth()->User()->name;
                        $cartData->center_code = Auth()->User()->center_code;
                        $cartData->time_stamps = $this->store_time_stamp;
                        $cartData->status = 1;
                        $cartData->save();
                        ###########  start store department transactions  ##########
                        $total_dep_quantity = $department_batch->total_quantity - $cart->return_qty;
                        if($department_batch==true)
                        {
                            ##########  update store department quantity
                            StoreGrnDepartmentBatch::where(['item_id'=>$cart->item_id, 'item_code'=>$cart->item_code,'batch_no'=>$cart->batch_no,'department_id'=>$cart->department_id])->update(['total_quantity'=>$total_dep_quantity]);
                        }
                        ##########  check department daily stock
                        $item_dep_stock = get_today_department_wise_item_stock_with_batch($cart->item_id,$item_code,$cart->batch_no,$cart->department_id);
                        if($item_stock==true)
                        {
                            $dbDepStock['item_id'] = $cart->item_id;
                            $dbDepStock['batch_no'] = $cart->batch_no;
                            $dbDepStock['department_id'] = $cart->department_id;
                            $dbDepStock['opening_balance'] = $item_dep_stock->opening_balance;
                            $dbDepStock['purchase_receive'] = $item_dep_stock->purchase_receive;
                            $dbDepStock['purchase_return'] = $item_dep_stock->purchase_return + $cart->return_qty;
                            $dbDepStock['issue_item'] = $item_dep_stock->issue_item;
                            $dbDepStock['issue_return'] = $item_dep_stock->issue_return + $cart->return_qty;
                            $this->update_data_in_store_department_item_stock($dbDepStock);
                        }
                        else
                        {
                            $dbDepStock['item_id'] = $cart->item_id;
                            $dbDepStock['batch_no'] = $cart->batch_no;
                            $dbDepStock['department_id'] = $cart->department_id;
                            $dbDepStock['opening_balance'] = $cart->return_qty;
                            $dbDepStock['purchase_receive'] = 0;
                            $dbDepStock['purchase_return'] = $cart->return_qty;
                            $dbDepStock['issue_item'] = 0;
                            $dbDepStock['issue_return'] = $cart->return_qty;
                            $this->insert_data_in_store_department_item_stock($dbDepStock);
                        }
                    
                        ##########  get variable for batch department transaction
                        $dbBatchDepTrxn['transaction_by'] = 'Intra Store Return';
                        $dbBatchDepTrxn['reason'] = 'Intra Store Return';
                        $dbBatchDepTrxn['item_id'] = $cart->item_id;
                        $dbBatchDepTrxn['department_id'] = $cart->department_id;
                        $dbBatchDepTrxn['batch_no'] = $batch->batch_no;
                        $dbBatchDepTrxn['model_no'] = $batch->model_no;
                        $dbBatchDepTrxn['exp_date'] = $batch->exp_date;
                        $dbBatchDepTrxn['company_id'] = $batch->company_id;
                        $dbBatchDepTrxn['company_name'] = $batch->company_name;
                        $dbBatchDepTrxn['transaction_type'] ='Debit';
                        $dbBatchDepTrxn['credit_quantity'] = 0;
                        $dbBatchDepTrxn['debit_quantity'] = $cart->return_qty;
                        $dbBatchDepTrxn['balance_quantity'] = $total_dep_quantity;
                        $dbBatchDepTrxn['ptr_amt'] = $batch->ptr_amt;
                        $dbBatchDepTrxn['mrp_amt'] = $batch->mrp_amt;
                        $this->insert_data_into_store_department_batch_transaction_table($dbBatchDepTrxn);
                        ###########  close store department transactions  ##########

                    }
                    // genrate qr code for opd consultation
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/store_intra_store_return/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                    ##########  insert data into indent receive table
                    $dbIR = new Store_intra_store_return;
                    $dbIR->uid = $this->uuid;
                    $dbIR->return_no = $return_no;
                    $dbIR->qr_code = $qrcode;
                    $dbIR->from_depatment_id = $department_id;
                    $dbIR->from_depatment_name = get_ph_intra_store_by_id($department_id)->name;
                    $dbIR->to_depatment_id = '';
                    $dbIR->to_depatment_name = 'Store';
                    $dbIR->created_by_id = Auth()->User()->id;
                    $dbIR->created_by_name = Auth()->User()->name;
                    $dbIR->center_code = Auth()->User()->center_code;
                    $dbIR->time_stamps = $this->store_time_stamp;
                    $dbIR->status = 1;
                    $dbIR->save();
                    ##########  delete all cart items
                    Store_intra_store_return_session_cart::where(['session_id'=>$department_session_cart])->delete();
                    return $response = [
                        'status' => 200,
                        'msg'=> 'Item Return Successfully.',
                        'return_no'=>$return_no,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'Item Not Selected Yet.',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = '/store/transaction/intra-store/'.$transaction_qry['return_no'].'/intra-store-return-invoice';
                return redirect('store/transaction/intra-store/intra-store-return')->with(['success'=>'Item Return Successfully.','other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('error',"Item not added Yet.");
            }
            
        }
    }
    function intra_store_return_invoice($return_no)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = Store_intra_store_return::where(['return_no'=>$return_no])->first();
        $page_data['carts'] = Store_intra_store_return_cart::where(['return_no'=>$page_data['row']->return_no])->get();
        return view('store/transaction/intra_store_return_invoice',['page_data'=>$page_data]);
    }
    function genrate_issue_item_qr_code(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['dep'] = Ph_intra_store::get();
        if($post_data = @$request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndent::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/transaction/genrate_issue_item_qr_code',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            
            return view('store/transaction/genrate_issue_item_qr_code',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function save_generate_issue_item_qr_code($id, $timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = StoreIndent::where(['id'=>$id,'time_stamps'=>$timestamps])->first();
        $page_data['results'] = StoreIndentCart::where(['request_no'=>$page_data['row']->request_no])->get();
        
        foreach($page_data['results'] as $result)
        {
            $total_issue_qty = $result->issue_quantity;

            $store_item = DB::table('store_item_masters')->select('code','assets','assets_status')->where(['id'=>$result->item_id])->first();
            
            if($store_item->assets_status=='applicable')
            {
                $qr_code_last_row_id = DB::table('store_indent_item_issue_qr_codes')->select('id')->orderBy('id','desc')->first();
                $qr_code_last_id = $qr_code_last_row_id->id;
                $center_code = website_setting_with_selected_column()->code;
                $department_name = strtoupper(str_replace_global(get_ph_intra_store_by_id($result->intra_store_id)->name));
                $item_code = $store_item->code;

                $issue_item_codes = Store_indent_item_issue_qr_code::where(['cart_id'=>$result->id])->get();
                if(count($issue_item_codes)>0)
                {
                    foreach($issue_item_codes as $issue_item_code)
                    {
                        $image_path = url('public/united/qr_code/store_indent_item_issue_qr_code/'.$issue_item_code->qr_code);
                        $file_path = public_path('united/qr_code/store_indent_item_issue_qr_code/').$issue_item_code->qr_code;
                        // echo '<br><img src="'.$image_path.'">';
                        
                        if(file_exists($file_path))
                        {
                            File::delete($file_path);
                        }
                        
                        $qr_code_name = $issue_item_code->issue_code;
                        $qr_code_url = url('store/item-detail-invoice/'.$qr_code_name);
                        $qrcode= $qr_code_name.'.png';
                        
                        $path= website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$qrcode;
                        QRCode::text($qr_code_url)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                    }
                }
                else
                {
                    $qr_code_last_row_id = DB::table('store_indent_item_issue_qr_codes')->select('id')->orderBy('id','desc')->first();
                    $qr_code_last_id = $qr_code_last_row_id->id;
                    $center_code = website_setting_with_selected_column()->code;
                    $department_name = strtoupper(str_replace_global($result->intra_store_name));
                    $item_code = $store_item->code;
                    for($rq=0; $rq<$total_issue_qty; $rq++)
                    {


                        $qr_code_name = $center_code.'-'.$department_name.'-'.$item_code.'-'.$qr_code_last_id++;
                        $qr_code_url = url('store/item-detail-invoice/'.$qr_code_name);

                        $qrcode= $qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/store_indent_item_issue_qr_code/'.$qrcode;
                        QRCode::text($qr_code_url)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 

                        $insQr = new Store_indent_item_issue_qr_code;
                        $insQr->uuid = time().mt_rand().$rq;
                        $insQr->requestion_no = $result->request_no;
                        $insQr->cart_id = $result->id;
                        $insQr->issue_type = $result->issue_type;
                        $insQr->issue_code = $qr_code_name;
                        $insQr->qr_code = $qrcode;
                        $insQr->status = 1;
                        $insQr->created_by_id = Auth()->User()->id;
                        $insQr->created_by_name = Auth()->User()->name;
                        $insQr->center_code = Auth()->User()->center_code;
                        $insQr->timestamp = $timestamps;
                        $insQr->save();
                    }
                }
            }
        }
        return redirect()->back()->with('success',"Qr Code Generate Successfully");
    }
}
