<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Store\MasterStoreController;

use App\Models\Store\{
    Store_item_master,
    Store_item_type_master,
    Store_store_unit_master,
    Store_unit_converter_master,
    Store_company_master,
    Store_rack,
    Store_vendor_type_master,
    Store_vendor_master,
    Store_tax_master
};
use DB;
error_reporting(0);
class Master extends MasterStoreController
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
    }
    function item_type_master()
    {
        // $this->get_store_item_current_quantity();
        // die();
        $page_data = get_current_page_data();
        $results = Store_item_type_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        return view('store/item_type_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_item_type_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_item_type_master::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                    'prefix' => 'required',
                ]);
                $code = strtoupper(str_replace_global($post_data['name']));
                $db = new Store_item_type_master;
                $db->code = get_last_number_of_table_row('store_item_type_masters',substr($code, 0, 3),$start_number_of_zero=3);
                $db->name = strtoupper($post_data['name']);
                $db->prefix = $post_data['prefix'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function item_type_master_status(Request $request,$id, $timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_item_type_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_item_type_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_item_type_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    
    }
    function update_item_type_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            $db['prefix'] = $post_data['prefix'];
            Store_item_type_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/item-type-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Store_item_type_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
            $row = Store_item_type_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
            return view('store/item_type_master',['row'=>$row,'results'=>$results,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function item_type_master_delete(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_item_type_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    
    }
    function store_unit_master()
    {
        $page_data = get_current_page_data();
        $results = Store_store_unit_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        return view('store/store_unit_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_store_unit_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_store_unit_master::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                ]);
                $db = new Store_store_unit_master;
                $db->name = strtoupper($post_data['name']);
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function store_unit_master_status(Request $request,$id, $timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_store_unit_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_store_unit_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_store_unit_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    
    }
    function update_store_unit_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = strtoupper($post_data['name']);
            Store_store_unit_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/store-unit-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Store_store_unit_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
            $row = Store_store_unit_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
            return view('store/store_unit_master',['row'=>$row,'results'=>$results,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function store_unit_master_delete(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_store_unit_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    
    }
    function unit_converter_master()
    {
        $page_data = get_current_page_data();
        $results = Store_unit_converter_master::whereIn('status',[0,1])->orderBy('id','desc')->get();
        $page_data['unit_masters'] = Store_store_unit_master::where('status',1)->get();
        return view('store/unit_converter_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_unit_convert_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = false;
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'store_unit_id' => 'required',
                    'store_convert_unit_id' => 'required',
                    'value' => 'required',
                ]);
                $db = new Store_unit_converter_master;
                $db->store_unit_id = $post_data['store_unit_id'];
                $db->store_unit_name = get_store_store_unit_master_by_id($post_data['store_unit_id'])->name;
                $db->store_convert_unit_id = $post_data['store_convert_unit_id'];
                $db->store_convert_unit_name = get_store_store_unit_master_by_id($post_data['store_convert_unit_id'])->name;
                $db->value = $post_data['value'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function update_unit_converter_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        $results = Store_unit_converter_master::whereIn('status',[0,1])->orderBy('id','desc')->get();
        $page_data['unit_masters'] = Store_store_unit_master::where('status',1)->get();
        $row = Store_unit_converter_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'store_unit_id' => 'required',
                'store_convert_unit_id' => 'required',
                'value' => 'required',
            ]);
            //////////  update data //////////
            $db['store_unit_id'] = $post_data['store_unit_id'];
            $db['store_unit_name'] = get_store_store_unit_master_by_id($post_data['store_unit_id'])->name;
            $db['store_convert_unit_id'] = $post_data['store_convert_unit_id'];
            $db['store_convert_unit_name'] = get_store_store_unit_master_by_id($post_data['store_convert_unit_id'])->name;
            $db['value'] = $post_data['value']; 
            Store_unit_converter_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/unit-converter-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            return view('store/unit_converter_master',['row'=>$row,'results'=>$results,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function item_master()
    {
        $page_data = get_current_page_data();
        $page_data['store_units'] = Store_store_unit_master::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['racks'] = Store_rack::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        return view('store/item_master',['page_data'=>$page_data]);
    }
    function item_list()
    {
        $page_data = get_current_page_data();
        $results = Store_item_master::whereIn('status',[0,1])->orderBy('item_name','asc')->get();
        // foreach($results as $result)
        // {
            // echo ++$i. ' - '. str_replace('S','',$result->code).'<br>';
            // $item_type = DB::table('store_item_type_masters')->where(['code'=>$result->item_type_id])->first();
            // $item_unit = DB::table('store_store_unit_masters')->where(['id'=>$result->store_unit_id])->first();
           
            // Store_item_master::where(['store_unit_name'=>$item_unit->name])->update(['store_unit_id'=>$item_unit->id]);
        // }
        // die();
        return view('store/item_list',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_rack(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_rack::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                ]);
                $db = new Store_rack;
                $db->name = strtoupper($post_data['name']);
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',"Data Added Successfully.");
            }
            
        }
    }
    function store_item_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_item_master::whereIn('status',[0,1])->where('item_name',$post_data['item_name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'item_type_code' => 'required',
                    'item_name' => 'required',
                    'assets' => 'required',
                    // 'company_code' => 'required',
                    'item_class' => 'required',
                    'assets_status' => 'required',
                    'gst_relevant' => 'required',
                    'inventory_item' => 'required',
                    'store_unit_id' => 'required',
                ]);
                
                ##########  variable for insert data
                $code = strtoupper(str_replace_global($post_data['item_name']));
                $item_code = get_last_number_of_table_row('store_item_masters',substr($code, 0, 3),$start_number_of_zero=4);
                $qr_code_name = $this->qr_code_name.$item_code;
                $qrcode=$qr_code_name.'.png';
                $qr_code_path = 'store';
                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                /////////   insert data
                
                $db = new Store_item_master;
                $db->code = $item_code;
                $db->qr_code = $qrcode;
                $db->item_type_id = $post_data['item_type_code'];
                $db->item_type_name = get_store_item_type_master_by_code($post_data['item_type_code'])->name;
                $db->item_name = strtoupper($post_data['item_name']);
                $db->assets = $post_data['assets'];
                $db->re_order_level_one = $post_data['re_order_level_one'];
                $db->re_order_level_two = $post_data['re_order_level_two'];
                $db->re_order_level_three = $post_data['re_order_level_three'];
                $db->company_id = $post_data['company_code'];
                $db->company_name = get_store_company_master_by_code($post_data['company_code'])->name;
                $db->hsn = $post_data['hsn'];
                $db->item_class = $post_data['item_class'];
                $db->average_price = $post_data['average_price'];
                $db->assets_status = $post_data['assets_status'];
                $db->gst_relevant = $post_data['gst_relevant'];
                $db->inventory_item = $post_data['inventory_item'];
                $db->store_unit_id = $post_data['store_unit_id'];
                $db->store_unit_name = get_store_store_unit_master_by_id($post_data['store_unit_id'])->name;
                $db->rack = $post_data['rack_id'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function store_item_status(Request $request,$id, $timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_item_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_item_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_item_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    
    }
    function update_store_item_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['store_units'] = Store_store_unit_master::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['racks'] = Store_rack::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        $row = Store_item_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'item_type_code' => 'required',
                'item_name' => 'required',
                'assets' => 'required',
                'company_code' => 'required',
                'item_class' => 'required',
                'assets_status' => 'required',
                'gst_relevant' => 'required',
                'inventory_item' => 'required',
                'store_unit_id' => 'required',
            ]);
            
            /////////   update data
            $db['item_type_id'] = $post_data['item_type_code'];
            $db['item_type_name'] = get_store_item_type_master_by_code($post_data['item_type_code'])->name;
            $db['item_name'] = $post_data['item_name'];
            $db['assets'] = $post_data['assets'];
            $db['re_order_level_one'] = $post_data['re_order_level_one'];
            $db['re_order_level_two'] = $post_data['re_order_level_two'];
            $db['re_order_level_three'] = $post_data['re_order_level_three'];
            $db['company_id'] = $post_data['company_code'];
            $db['company_name'] = get_store_company_master_by_code($post_data['company_code'])->name;
            $db['hsn'] = $post_data['hsn'];
            $db['item_class'] = $post_data['item_class'];
            $db['average_price'] = $post_data['average_price'];
            $db['assets_status'] = $post_data['assets_status'];
            $db['gst_relevant'] = $post_data['gst_relevant'];
            $db['inventory_item'] = $post_data['inventory_item'];
            $db['store_unit_id'] = $post_data['store_unit_id'];
            $db['store_unit_name'] = get_store_store_unit_master_by_id($post_data['store_unit_id'])->name;
            $db['rack'] = $post_data['rack_id'];
            Store_item_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/item-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            return view('store/item_master',['row'=>$row,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function delete_store_item_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_item_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    
    }
    function vendor_type_master()
    {
        $page_data = get_current_page_data();
        $results = Store_vendor_type_master::groupBy('vendor_type_code')->get();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        return view('store/vendor_type_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_vendor_type_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $vendor_type_code = 'SVTM'.time();
            if(@$post_data['item_type_code']!=null)
            {
                for($i=0; $i<count($post_data['item_type_code']); $i++)
                {
                    $db = new Store_vendor_type_master;
                    $db->vendor_type_code = $vendor_type_code;
                    $db->name = strtoupper($post_data['vendor_type_name']);
                    $db->item_type_code = $post_data['item_type_code'][$i];
                    $db->item_type_name = get_store_item_type_master_by_code($post_data['item_type_code'][$i])->name;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->status = 1;
                    $db->save();
                }
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"No Item Type Selected Yet.");
            }
            
        }
    }
    function edit_vendor_type_master(Request $request, $code)
    {
        $page_data = get_current_page_data();
        $result = Store_vendor_type_master::where('vendor_type_code',$code)->first();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        if($post_data = $request->post())
        {
            $vendor_type_code = $code;
            if(@$post_data['item_type_code']!=null)
            {
                Store_vendor_type_master::where(['vendor_type_code'=>$code])->delete();
                for($i=0; $i<count($post_data['item_type_code']); $i++)
                {
                    $db = new Store_vendor_type_master;
                    $db->vendor_type_code = $vendor_type_code;
                    $db->name = strtoupper($post_data['vendor_type_name']);
                    $db->item_type_code = $post_data['item_type_code'][$i];
                    $db->item_type_name = get_store_item_type_master_by_code($post_data['item_type_code'][$i])->name;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->status = 1;
                    $db->save();
                }
                return redirect()->back()->with('success',$page_data['page_title']." update Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"No Item Type Selected Yet.");
            }
        }
        else
        {
            return view('store/edit_vendor_type_master',['result'=>$result,'page_data'=>$page_data,'code'=>$code]);
        }
        
    }
    function store_vendor_master()
    {
        $page_data = get_current_page_data();
        $page_data['store_units'] = Store_store_unit_master::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['racks'] = Store_rack::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['vendors'] = Store_vendor_type_master::groupBy('vendor_type_code')->get();
        $results = [];
        return view('store/store_vendor_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_store_vendor_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_vendor_master::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." vendor already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                    'vendor_code' => 'required',
                    'address' => 'required',
                    'country_id' => 'required',
                    'state_id' => 'required',
                    'city_id' => 'required',
                    // 'dl_no' => 'required',
                    'mobile_no' => 'required',
                    // 'gst_no' => 'required',
                    'status' => 'required',
                ]);
                ##########  variable for insert data
                $qr_code_name = $this->qr_code_name;
                $qrcode=$qr_code_name.'.png';
                $qr_code_path = 'store_vendor';
                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                /////////   insert data
                $db = new Store_vendor_master;
                $db->code = get_last_number_of_table_row('store_vendor_masters','VENDOR');
                $db->qr_code = $qrcode;
                $db->name = strtoupper($post_data['name']);
                $db->vendor_type_code = $post_data['vendor_code'];
                $db->vendor_name = get_store_vendor_type_by_code($post_data['vendor_code'])->name;
                $db->email = $post_data['email'];
                $db->address = $post_data['address'];
                $db->city = $post_data['city_id'];
                $db->state = $post_data['state_id'];
                $db->country = $post_data['country_id'];
                $db->dl_no = $post_data['dl_no'];
                $db->license_no = $post_data['license_no'];
                $db->mobile_no = $post_data['mobile_no'];
                $db->phone_no = $post_data['phone_no'];
                $db->pan_no = $post_data['pan_no'];
                $db->gst_no = $post_data['gst_no'];
                $db->company_code = $post_data['company_code'];
                $db->company_name = get_store_company_master_by_code($post_data['company_code'])->name;
                $db->contract_person = $post_data['contract_person'];
                $db->mobile = $post_data['mobile'];
                $db->phone = $post_data['phone'];
                $db->contract_email = @$post_data['contract_email'];
                $db->bank_name = $post_data['bank_name'];
                $db->account_no = $post_data['account_no'];
                $db->ifsc_code = $post_data['ifsc_code'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function vendor_master_list()
    {
        $page_data = get_current_page_data();
        $results = Store_vendor_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        return view('store/vendor_master_list',['results'=>$results,'page_data'=>$page_data]);
    }
    function update_store_vendor_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        $page_data['store_units'] = Store_store_unit_master::where(['status'=>1])->orderBy('name','asc')->get();
        $row = Store_vendor_master::where(['id'=>$id,'timestamp'=>$timestamps])->orderBy('name','asc')->first();
        $page_data['racks'] = Store_rack::where(['status'=>1])->orderBy('name','asc')->get();
        $page_data['item_types'] = Store_item_type_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['companies'] = Store_company_master::where('status',1)->orderBy('name','asc')->get();
        $page_data['vendors'] = Store_vendor_type_master::groupBy('vendor_type_code')->get();
        $results = [];
        if($post_data = $request->post())
        {
            $result = Store_vendor_master::whereIn('status',[0,1])->where('name',$post_data['name'])->where('id','!=', $id)->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." vendor already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                    'vendor_code' => 'required',
                    'address' => 'required',
                    'country_id' => 'required',
                    'state_id' => 'required',
                    'city_id' => 'required',
                    // 'dl_no' => 'required',
                    'mobile_no' => 'required',
                    // 'gst_no' => 'required',
                    'status' => 'required',
                ]);
                /////////   update data
                
                $dbUp['name'] = strtoupper($post_data['name']);
                $dbUp['vendor_type_code'] = $post_data['vendor_code'];
                $dbUp['vendor_name'] = get_store_vendor_type_by_code($post_data['vendor_code'])->name;
                $dbUp['email'] = $post_data['email'];
                $dbUp['address'] = $post_data['address'];
                $dbUp['city'] = $post_data['city_id'];
                $dbUp['state'] = $post_data['state_id'];
                $dbUp['country'] = $post_data['country_id'];
                $dbUp['dl_no'] = $post_data['dl_no'];
                $dbUp['license_no'] = $post_data['license_no'];
                $dbUp['mobile_no'] = $post_data['mobile_no'];
                $dbUp['phone_no'] = $post_data['phone_no'];
                $dbUp['pan_no'] = $post_data['pan_no'];
                $dbUp['gst_no'] = $post_data['gst_no'];
                $dbUp['company_code'] = $post_data['company_code'];
                $dbUp['company_name'] = get_store_company_master_by_code($post_data['company_code'])->name;
                $dbUp['contract_person'] = $post_data['contract_person'];
                $dbUp['mobile'] = $post_data['mobile'];
                $dbUp['phone'] = $post_data['phone'];
                $dbUp['contract_email'] = @$post_data['contract_email'];
                $dbUp['bank_name'] = $post_data['bank_name'];
                $dbUp['account_no'] = $post_data['account_no'];
                $dbUp['ifsc_code'] = $post_data['ifsc_code'];
                Store_vendor_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($dbUp);
                return redirect()->back()->with('success',$page_data['page_title']." Data Update Successfully.");
            }
        }
        return view('store/store_vendor_master',['results'=>$results,'page_data'=>$page_data,'row'=>$row,'id'=>$id,'timestamps'=>$timestamps]);
    }
    function store_vendor_master_status(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_vendor_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_vendor_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_vendor_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);           
    }
    function delete_store_vendor_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_vendor_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    }
    function tax_master()
    {
        $page_data = get_current_page_data();
        $results = Store_tax_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        return view('store/tax_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_tax_master(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_tax_master::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." item already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                ]);
                $db = new Store_tax_master;
                $db->name = strtoupper($post_data['name']);
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',"Data Added Successfully.");
            }
            
        }
    }
    function tax_master_status(Request $request,$id, $timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_tax_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_tax_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_tax_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    
    }
    function update_tax_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        $results = Store_tax_master::whereIn('status',[0,1])->orderBy('id','desc')->get();
        $row = Store_tax_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            Store_tax_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/tax-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            return view('store/tax_master',['row'=>$row,'results'=>$results,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function delete_tax_master(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_tax_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    
    }
    function terms_condition_master()
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('store/terms_condition_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_company_master()
    {
        $page_data = get_current_page_data();
        $results = Store_company_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        return view('store/store_company_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_store_company_master(Request $request) 
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $result = Store_company_master::whereIn('status',[0,1])->where('name',$post_data['name'])->first();
            if($result)
            {
                return redirect()->back()->with('error',$post_data['name']." company already inserted.");
            }
            else
            {
                $validated = $request->validate([
                    'name' => 'required',
                    // 'contact' => 'required',
                    // 'address' => 'required',
                    // 'city_id' => 'required',
                    // 'state_id' => 'required',
                    // 'country_id' => 'required',
                ]);
                $db = new Store_company_master;
                $db->code = get_last_number_of_table_row('store_company_masters','SC');
                $db->name = strtoupper($post_data['name']);
                $db->contact = $post_data['contact'];
                $db->address = $post_data['address'];
                $db->city_id = $post_data['city_id'];
                $db->state_id = $post_data['state_id'];
                $db->country_id = $post_data['country_id'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
            }
            
        }
    }
    function company_master_status(Request $request,$id, $timestamps)
    {
        $page_data = get_current_page_data();
        $row = Store_company_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($row->status==1)
        {
            Store_company_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = $page_data['page_title']." Inactive Successfully.";
        }
        if($row->status==0)
        {
            Store_company_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = $page_data['page_title']." Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    
    }
    function update_company_master(Request $request,$id,$timestamps)
    {
        
        $page_data = get_current_page_data();
        $results = Store_company_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
        $row = Store_company_master::where(['id'=>$id,'timestamp'=>$timestamps])->first();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
                'contact' => 'required',
                'address' => 'required',
                'city_id' => 'required',
                'state_id' => 'required',
                'country_id' => 'required',
            ]);
            $db['name'] = strtoupper($post_data['name']);
            $db['contact'] = $post_data['contact'];
            $db['address'] = $post_data['address'];
            $db['city_id'] = $post_data['city_id'];
            $db['state_id'] = $post_data['state_id'];
            $db['country_id'] = $post_data['country_id'];
            Store_company_master::where(['id'=>$id,'timestamp'=>$timestamps])->update($db);
            return redirect('store/master/store-company-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            return view('store/store_company_master',['row'=>$row,'results'=>$results,'id'=>$id,'timestamps'=>$timestamps,'page_data'=>$page_data]);
        }
    }
    function company_master_delete(Request $request,$id,$timestamps)
    {
        $page_data = get_current_page_data();
        Store_company_master::where(['id'=>$id,'timestamp'=>$timestamps])->update(['status'=>2]);
        $response = "success";
        $message = $page_data['page_title']." Delete Successfully.";
        return redirect()->back()->with($response,$message);           
    
    }
    
}
