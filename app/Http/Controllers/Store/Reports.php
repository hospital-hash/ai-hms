<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
    StoreGrnBatch,
    StoreGrnBatchTransaction,
    StoreDepartmentWiseStock,
    StoreDepartmentWiseStockTransaction,
    StoreStockAnalysis,
    StoreDepartmentStockAnalysis,
    StoreReleasePoCart,
    StoreReleasePo,
    StoreDirectGrnSessionCart,
    StoreDirectGrnPurchase,
    StoreDirectGrnPurchaseCart,
    StoreIndent,
    StoreIndentCart,
    StorePurchaseRequisitionSessionCart,
    StorePurchaseRequisitionCart,
    StorePurchaseRequisition,
    StoreCreatePoSessionCart,
    StoreCreatePoCart,
    StoreCreatePo,
    StoreGrnDepartmentBatch,
    StoreDepartmentConsumption,
    Store_intra_store_return_cart,
    
};

use DB;
class Reports extends Controller
{
    function prReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StorePurchaseRequisition::query();
            if($post_data['department_id']!='')
            {
                $query->where(['intra_store_id'=>$post_data['department_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/prReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/prReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function poStatus(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreCreatePo::query();
            if($post_data['status']!='')
            {
                $query->where(['status'=>$post_data['status']]);
            }
            if($post_data['po_no']!='')
            {
                $query->where(['po_no'=>$post_data['po_no']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/poStatus',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/poStatus',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function approvedForAmend(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreCreatePo::query();
            // if($post_data['status']!='')
            // {
            //     $query->where(['status'=>$post_data['status']]);
            // }
            // if($post_data['po_no']!='')
            // {
            //     $query->where(['po_no'=>$post_data['po_no']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/approvedForAmend',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/approvedForAmend',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function contractReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreCreatePo::query();
            // if($post_data['status']!='')
            // {
            //     $query->where(['status'=>$post_data['status']]);
            // }
            // if($post_data['po_no']!='')
            // {
            //     $query->where(['po_no'=>$post_data['po_no']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/contractReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/contractReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function contactRenewReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreCreatePo::query();
            // if($post_data['status']!='')
            // {
            //     $query->where(['status'=>$post_data['status']]);
            // }
            // if($post_data['po_no']!='')
            // {
            //     $query->where(['po_no'=>$post_data['po_no']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/contactRenewReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/contactRenewReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ProcessBillFromPurchaseDepartment(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreCreatePo::query();
            // if($post_data['status']!='')
            // {
            //     $query->where(['status'=>$post_data['status']]);
            // }
            // if($post_data['po_no']!='')
            // {
            //     $query->where(['po_no'=>$post_data['po_no']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/ProcessBillFromPurchaseDepartment',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/ProcessBillFromPurchaseDepartment',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function grnReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreDirectGrnPurchaseCart::query();
            $query = DB::table('store_direct_grn_purchase_carts as sdgpc')
                     ->select('sdgpc.id as cart_id','sdgpc.created_at as cart_created_at','rquired_qty','ptr_amt','ptr_total_amt','ptr_tax_amt','tax_amt','sdgpc.vendor_name as sdgpc_vendor_name','sdgpc.invoice_no as sdgpc_invoice_no','rquired_qty','sdgpc.grn_number as sdgpc_grn_number','sdgpc.po_no as sdgpc_po_no','sdgpc.grn_type as sdgpc_grn_type','sdgpc.status as sdgpc_status','sdgpc.cancellation_status as sdgpc_cancellation_status','sdgpc.item_unit_name',

                     'invoice_date','challan_no','challan_date','gate_no',
                     
                     'item_type_id','item_type_name','sim.item_name as sim_item_name')
                     ->join('store_direct_grn_purchases as sdgp','sdgpc.grn_number','=','sdgp.grn_number')
                     ->join('store_item_masters as sim','sdgpc.item_id','=','sim.id');

            if($post_data['grn_no']!='')
            {
                $query->where(['sdgpc.grn_number'=>$post_data['grn_no']]);
            }
            if($post_data['vendor_id']!='')
            {
                $query->where(['sdgpc.vendor_id'=>$post_data['vendor_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['sim.item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['grn_type']!='')
            {
                $query->where(['sdgpc.grn_type'=>$post_data['grn_type']]);
            }
            $results = $query->whereBetween('sdgpc.created_at',[$from_date,$to_date])->whereIn('sdgpc.cancellation_status',[0,1])->orderBy('sdgpc.id','DESC')->get();
            // dd($results);
            return view('store/reports/grnReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/grnReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchaseTaxReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchaseCart::query();
            if($post_data['tax_name']!='')
            {
                $query->where(['tax_id'=>$post_data['tax_name']]);
            }
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/purchaseTaxReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/purchaseTaxReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchaseReturnReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreDirectGrnPurchaseCart::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            // if($post_data['vendor_id']!='')
            // {
            //     $query->where(['vendor_id'=>$post_data['vendor_id']]);
            // }
            // if($post_data['item_id']!='')
            // {
            //     $query->where(['item_id'=>$post_data['item_id']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/purchaseReturnReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/purchaseReturnReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function invoiceWiseReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchaseCart::query();
            // dd($post_data);
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/invoiceWiseReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/invoiceWiseReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchaseCancelReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreDirectGrnPurchaseCart::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            // if($post_data['vendor_id']!='')
            // {
            //     $query->where(['vendor_id'=>$post_data['vendor_id']]);
            // }
            // if($post_data['item_id']!='')
            // {
            //     $query->where(['item_id'=>$post_data['item_id']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/purchaseCancelReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/purchaseCancelReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function challanReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreDirectGrnPurchaseCart::query();
            // if($post_data['tax_name']!='')
            // {
            //     $query->where(['tax_id'=>$post_data['tax_name']]);
            // }
            // if($post_data['vendor_id']!='')
            // {
            //     $query->where(['vendor_id'=>$post_data['vendor_id']]);
            // }
            // if($post_data['item_id']!='')
            // {
            //     $query->where(['item_id'=>$post_data['item_id']]);
            // }
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/challanReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/challanReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function store_current_stock_rpt(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreGrnBatch::query();
            $query = DB::table('store_grn_batches as sgb')
                     ->select('sgb.id as sgb_id','total_quantity','ptr_amt','tax_amt','item_unit_name','batch_no','model_no',
                     
                     'sim.item_name as sim_item_name','sim.company_name as sim_company_name','sim.item_type_id as sim_item_type_id','sim.item_type_name as sim_item_type_name','sim.assets as sim_assets')
                     ->leftJoin('store_item_masters as sim','sgb.item_id','=','sim.id');
            if($post_data['item_id']!='')
            {
                $query->where(['sgb.item_id'=>$post_data['item_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['sim.item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['assets']!='')
            {
                $query->where(['sim.assets'=>$post_data['assets']]);
            }
            $results = $query->orderBy('sgb.item_name','ASC')->get();
            return view('store/reports/store_current_stock_rpt',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/store_current_stock_rpt',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function store_backdate_stock_rpt(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            // $query = StoreGrnBatch::query();
            $query = DB::table('store_backdate_grn_batches as sbgb')
                     ->select('sbgb.id as sgb_id','total_quantity','ptr_amt','tax_amt','sbgb.store_store_unit_master_name as item_unit_name','batch_no','model_no',
                     
                     'sim.item_name as sim_item_name','sim.company_name as sim_company_name','sim.item_type_id as sim_item_type_id','sim.item_type_name as sim_item_type_name','sim.assets as sim_assets')
                     ->leftJoin('store_item_masters as sim','sbgb.store_item_master_id','=','sim.id');
            if($post_data['item_id']!='')
            {
                $query->where(['sbgb.item_id'=>$post_data['item_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['sim.item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['assets']!='')
            {
                $query->where(['sim.assets'=>$post_data['assets']]);
            }
            
            $results = $query->whereBetween('sbgb.created_at',[$from_date,$to_date])->orderBy('sbgb.store_item_master_name','ASC')->get()->toArray();
            return view('store/reports/store_backdate_stock_rpt',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/store_backdate_stock_rpt',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_receive(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Store_intra_store_return_cart::query();
            if($post_data['return_no']!='')
            {
                $query->where(['return_no'=>$post_data['return_no']]);
            }
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',2)->orderBy('id','DESC')->get();
            return view('store/reports/intra_store_receive',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/intra_store_receive',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    
    function grn_cancelled_rpt(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            if($post_data['status']!='')
            {
                $results = $query->where(['cancellation_status'=>$post_data['status']])->whereBetween('updated_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            else
            {
                $results = $query->whereIn('cancellation_status',[1,2])->whereBetween('updated_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            
            return view('store/reports/grn_cancelled_rpt',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/grn_cancelled_rpt',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intraRequestReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndentCart::query();
            if($post_data['department_id']!='')
            {
                $query->where(['intra_store_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',0)->orderBy('id','DESC')->get();
            return view('store/reports/intraRequestReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/intraRequestReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function issueDetailReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndentCart::query();
            if($post_data['department_id']!='')
            {
                $query->where(['intra_store_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',3)->orderBy('id','DESC')->get();
            return view('store/reports/issueDetailReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/issueDetailReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function issueReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $query = StoreIndentCart::query();
            if($post_data['department_id']!='')
            {
                $query->where(['intra_store_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('issue_date',[$from_date,$to_date])->whereIn('status',[3,4])->orderBy('id','DESC')->get();
            return view('store/reports/issueReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/issueReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intraMetrialReturn(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreIndentCart::query();
            if($post_data['department_id']!='')
            {
                $query->where(['intra_store_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',3)->orderBy('id','DESC')->get();
            return view('store/reports/intraMetrialReturn',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/intraMetrialReturn',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function consumptionReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $query = StoreDepartmentConsumption::query();
            $query = DB::table('store_department_consumptions as sdc')
                     ->select('depatment_name','consumption_qty','sdc.created_at as sdc_created_at','sdc.created_by_name as sdc_created_by_name','sdc.item_name as sdc_item_name','item_type_name','store_unit_name','tax_amt','sgb.ptr_amt as sgb_ptr_amt','sgb.batch_no as sgb_batch_no')
                     ->leftJoin('store_item_masters as  sim','sdc.item_id','sim.id')
                     ->leftJoin('store_grn_batches as sgb','sdc.batch_no','sgb.batch_no');

            if($post_data['department_id']!='')
            {
                $query->where(['sdc.depatment_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['sdc.item_id'=>$post_data['item_id']]);
            }
            if($post_data['user_id']!='')
            {
                $query->where(['sdc.created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('sdc.created_at',[$from_date,$to_date])->orderBy('sdc.id','DESC')->get();
            return view('store/reports/consumptionReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/consumptionReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_back_date_stock_rpt(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            // $query = StoreGrnDepartmentBatch::query();
            $query = DB::table('store_backdate_grn_department_batches as sbgdb')
                     ->select('sbgdb.id as sgdb_id','total_quantity','ptr_amt','tax_amt','item_unit_name','batch_no','model_no','department_name',
                     
                     'sim.item_name as sim_item_name','sim.company_name as sim_company_name','sim.item_type_id as sim_item_type_id','sim.item_type_name as sim_item_type_name','sim.assets as sim_assets')
                     ->leftJoin('store_item_masters as sim','sbgdb.item_master_id','=','sim.id');
            if($post_data['item_id']!='')
            {
                $query->where(['sbgdb.item_master_id'=>$post_data['item_id']]);
            }
            if($post_data['intra_store_department_id']!='')
            {
                $query->where(['sbgdb.ph_intra_store_id'=>$post_data['intra_store_department_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['sim.item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['assets']!='')
            {
                $query->where(['sim.assets'=>$post_data['assets']]);
            }
            $results = $query->whereBetween('sbgdb.created_at',[$from_date,$to_date])->orderBy('sbgdb.id','DESC')->get();
            return view('store/reports/department_back_date_stock_rpt',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/department_back_date_stock_rpt',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_curr_stock_rpt(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            // $query = StoreGrnDepartmentBatch::query();
            $query = DB::table('store_grn_department_batches as sgdb')
                     ->select('sgdb.id as sgdb_id','total_quantity','ptr_amt','tax_amt','item_unit_name','batch_no','model_no','department_name',
                     
                     'sim.item_name as sim_item_name','sim.company_name as sim_company_name','sim.item_type_id as sim_item_type_id','sim.item_type_name as sim_item_type_name','sim.assets as sim_assets')
                     ->leftJoin('store_item_masters as sim','sgdb.item_id','=','sim.id');
            if($post_data['item_id']!='')
            {
                $query->where(['sgdb.item_id'=>$post_data['item_id']]);
            }
            if($post_data['intra_store_department_id']!='')
            {
                $query->where(['sgdb.department_id'=>$post_data['intra_store_department_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['sim.item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['assets']!='')
            {
                $query->where(['sim.assets'=>$post_data['assets']]);
            }
            $results = $query->orderBy('sgdb.id','DESC')->get();
            return view('store/reports/department_curr_stock_rpt',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/department_curr_stock_rpt',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function intra_store_return(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Store_intra_store_return_cart::query();
            if($post_data['return_no']!='')
            {
                $query->where(['return_no'=>$post_data['return_no']]);
            }
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('status',1)->orderBy('id','DESC')->get();
            return view('store/reports/intra_store_return',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/intra_store_return',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function assets_qrcode_report(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('store_indent_item_issue_qr_codes as qr')
                     ->select('qr.qr_code as qr_code',
                     
                     'store_indent_carts.intra_store_id as cart_intra_store_id','store_indent_carts.intra_store_name as cart_intra_store_name','store_indent_carts.item_id as cart_item_id','store_indent_carts.item_name as cart_item_name','store_indent_carts.id as cart_id','store_indent_carts.time_stamps as cart_time_stamps'
                     )
                     ->join('store_indent_carts','qr.cart_id','=','store_indent_carts.id');
            if($post_data['item_id']!='')
            {
                $query->where(['cart_item_id'=>$post_data['item_id']]);
            }
            if($post_data['department_id']!='')
            {
                $query->where(['cart_intra_store_id'=>$post_data['department_id']]);
            }
            $results = $query->whereBetween('qr.created_at',[$from_date,$to_date])->where('qr.status',1)->get();
            return view('store/reports/assets_qrcode_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/assets_qrcode_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function itemReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            
            $query = Store_item_master::query();
            if($post_data['status']!='')
            {
                $query->where(['status'=>$post_data['status']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['id'=>$post_data['item_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                // $item_type_code = get_store_item_type_master_by_id($post_data['item_type_id'])->code;
                $query->where(['item_type_id'=>$post_data['item_type_id']]);
            }
            if($post_data['assets']!='')
            {
                $query->where(['assets'=>$post_data['assets']]);
            }
            $results = $query->whereIn('status',[0,1])->orderBy('id','DESC')->get();
            return view('store/reports/itemReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array(); $post_data = array();
            return view('store/reports/itemReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function old_stockReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            dd($post_data);
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDepartmentStockAnalysis::query();
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['id'=>$post_data['item_id']]);
            }
            if($post_data['item_type_id']!='')
            {
                $query->where(['item_type_id'=>$post_data['item_type_id']]);
            }
            // if($post_data['assets']!='')
            // {
            //     $query->where(['assets_status'=>$post_data['assets']]);
            // }
            $results = $query->orderBy('id','DESC')->get();
            return view('store/reports/stockReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/stockReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function stockAnalysisReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreStockAnalysis::query();
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/stockAnalysisReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/stockAnalysisReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function stockReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDepartmentStockAnalysis::query();
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/stockReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/stockReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function vendorWiseReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $vendor_code = get_store_vendor_master_by_id($post_data['vendor_id'])->code;
                $query->where(['vendor_id'=>$vendor_code]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['cancellation_status'=>0])->orderBy('vendor_name','DESC')->get();
            return view('store/reports/vendorWiseReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/vendorWiseReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function vendorSummaryReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $vendor_code = get_store_vendor_master_by_id($post_data['vendor_id'])->code;
                $query->where(['vendor_id'=>$vendor_code]);
            }
            $results = $query->select('id','grn_number','vendor_id','vendor_name','created_at')->groupBy('vendor_id')->where(['cancellation_status'=>0])->whereBetween('created_at',[$from_date,$to_date])->orderBy('vendor_name','DESC')->get();
            return view('store/reports/vendorSummaryReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'from_date'=>$from_date,'to_date'=>$to_date]);
        }
        else
        {
            $results = array();
            return view('store/reports/vendorSummaryReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function gatePassReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/gatePassReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/gatePassReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function purchaseBillSummary(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/purchaseBillSummary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/purchaseBillSummary',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function itemLedgerReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/itemLedgerReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/itemLedgerReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function inventoryMonthlySummary(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            if($post_data['vendor_id']!='')
            {
                $query->where(['vendor_id'=>$post_data['vendor_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/inventoryMonthlySummary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/inventoryMonthlySummary',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function issueReceiptAnalysis(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDirectGrnPurchase::query();
            // if($post_data['department_id']!='')
            // {
            //     $query->where(['department_id'=>$post_data['department_id']]);
            // }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/issueReceiptAnalysis',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/issueReceiptAnalysis',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function dailyStockReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDepartmentStockAnalysis::query();
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/dailyStockReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/dailyStockReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function dailyDeprtmentStockReport(Request $request)
    {
        $page_data =  get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = StoreDepartmentStockAnalysis::query();
            if($post_data['department_id']!='')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['item_id']!='')
            {
                $query->where(['item_id'=>$post_data['item_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('store/reports/dailyDeprtmentStockReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('store/reports/dailyDeprtmentStockReport',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function manageStoreStock(Request $request)
    {
        $page_data =  get_current_page_data();
        $results = DB::table('store_grn_batches')->select('id','item_name','item_unit_name','batch_no','sr_no','total_quantity','model_no')->where(['status'=>1])->paginate(100);
        return view('store/reports/manageStoreStock',['results'=>$results,'page_data'=>$page_data]);
    }
    function searchStoreStock(Request $request)
    {
        $page_data =  get_current_page_data();
        $results = DB::table('store_grn_batches')->select('id','item_name','item_unit_name','batch_no','sr_no','total_quantity','model_no')->where('item_name','LIKE','%'.$request->itemname.'%')->where(['status'=>1])->paginate(500);
        return view('store/reports/manageStoreStock',['results'=>$results,'page_data'=>$page_data]);
    }
    
    function updateStoreBatchCurrentStock(Request $request)
    {
        $qry = DB::table('store_grn_batches')->where(['status'=>1,'id'=>$request->rowid])->first();
        if($qry && ($request->type=='company' || $request->type=='sr_no' || $request->type=='quantity' || $request->type=='model_no'))
        {
            if($request->type=='company')
            {
                $upData['company_id'] = $request->Upcolumn;
                $upData['company_name'] = get_store_company_master_by_code($request->Upcolumn)->name;
            }
            if($request->type=='sr_no')
            {
                $upData['sr_no'] = $request->Upcolumn;
            }
            if($request->type=='quantity')
            {
                $upData['total_quantity'] = $request->Upcolumn;
            }
            if($request->type=='model_no')
            {
                $upData['model_no'] = $request->Upcolumn;
            }
            DB::table('store_grn_batches')->where(['status'=>1,'id'=>$request->rowid])->update($upData);
            echo "Data Update Successfully.";
        }
        else
        {
            echo "Invalid Data Please Try Again Latter.";
        }
        
    }
}
