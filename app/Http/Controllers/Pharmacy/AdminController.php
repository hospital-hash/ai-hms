<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pharmacy\Ph_item_master;
use App\Models\Pharmacy\Ph_item_type_master;
use App\Models\Pharmacy\Ph_unit_master;
use App\Models\Pharmacy\Ph_company_master;
use App\Models\Pharmacy\Ph_vendor_master;
use App\Models\Pharmacy\Ph_generic_master;
use App\Models\Pharmacy\Ph_packageing_master;
use App\Models\Pharmacy\Ph_category_master;
use App\Models\Pharmacy\{
    Ph_grn_batches,
};


use DB;
use Session;

error_reporting(0);
class AdminController extends Controller
{
    function item_type_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master','delete_url'=>'delete-item-type-master');
        $results = Ph_item_type_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('pharmacy/item_type_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_item_type_master(Request $request) 
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master');
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
                'prefix' => 'required',
            ]);
            $db = new Ph_item_type_master;
            $db->name = $post_data['name'];
            $db->prefix = $post_data['prefix'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
        }
    }
    function item_type_master_status(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master');
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            $row = Ph_item_type_master::where(['id'=>$id])->first();
            if($row->status==1)
            {
                Ph_item_type_master::where(['id'=>$id])->update(['status'=>0]);
                $response = "error";
                $message = $page_data['page_title']." Inactive Successfully.";
            }
            if($row->status==0)
            {
                Ph_item_type_master::where(['id'=>$id])->update(['status'=>1]);
                $response = "success";
                $message = $page_data['page_title']." Active Successfully.";
            }
            return redirect()->back()->with($response,$message);
        }
        
    }
    function update_item_type_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master', "update_url"=>"pharmacy/update-item-type-master/".$id );
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            $db['prefix'] = $post_data['prefix'];
            Ph_item_type_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Ph_item_type_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Ph_item_type_master::where('id',$id)->first();
            return view('pharmacy/item_type_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
    }
    function item_type_master_delete(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-type-master",'store_url'=>'pharmacy/store-item-type-master');
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            Ph_item_type_master::where(['id'=>$id])->update(['status'=>2]);
            $response = "success";
            $message = $page_data['page_title']." Delete Successfully.";
            return redirect()->back()->with($response,$message);           
        }
    }
    function unit_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Unit Master", "page_url" => "pharmacy/unit-master",'store_url'=>'pharmacy/store-unit-master','delete_url'=>'delete-unit-master','update_url'=>'update-unit-master','status_url'=>'unit-master-status');
        $results = Ph_unit_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('pharmacy/unit_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_unit_master(Request $request) 
    {
        $page_data = array("page_title" => "Pharmacy Unit Master", "page_url" => "pharmacy/unit-master",'store_url'=>'pharmacy/store-unit-master','delete_url'=>'delete-unit-master','update_url'=>'update-unit-master');
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'unit_name',
            ]);
            $db = new Ph_unit_master;
            $db->unit_name = $post_data['unit_name'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
        }
    }
    function unit_master_status(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Unit Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            $row = Ph_unit_master::where(['id'=>$id])->first();
            if($row->status==1)
            {
                Ph_unit_master::where(['id'=>$id])->update(['status'=>0]);
                $response = "error";
                $message = $page_data['page_title']." Inactive Successfully.";
            }
            if($row->status==0)
            {
                Ph_unit_master::where(['id'=>$id])->update(['status'=>1]);
                $response = "success";
                $message = $page_data['page_title']." Active Successfully.";
            }
            return redirect()->back()->with($response,$message);
        }
        
    }
    function update_unit_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Pharmacy Unit Master", "page_url" => "pharmacy/unit-master",'store_url'=>'pharmacy/store-item-type-master', "update_url"=>"pharmacy/update-unit-master/".$id );
        if($post_data = $request->all())
        {
            $request->validate([
                'unit_name'  => 'required',
            ]);
            //////////  update data //////////
            $db['unit_name'] = $post_data['unit_name'];
            Ph_unit_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Ph_unit_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Ph_unit_master::where('id',$id)->first();
            return view('pharmacy/unit_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
    }
    function delete_unit_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Unit Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            Ph_unit_master::where(['id'=>$id])->update(['status'=>2]);
            $response = "success";
            $message = $page_data['page_title']." Delete Successfully.";
            return redirect()->back()->with($response,$message);           
        }
    }
    function company_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Company Master", "page_url" => "pharmacy/company-master",'store_url'=>'pharmacy/store-company-master','delete_url'=>'delete-company-master','status_url'=>'company-master-status');
        $results = Ph_company_master::whereIn('status',[0,1])->orderBy('company_name','ASC')->paginate(10000);
        return view('pharmacy/company_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_company_master(Request $request) 
    {
        $page_data = array("page_title" => "Pharmacy Company Master");
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'company_code' => 'required',
                'company_name' => 'required',
                'company_mobile' => 'required',
                'company_address' => 'required',
                
            ]);
            $db = new Ph_company_master;
            $db->company_code = @$post_data['company_code'];
            $db->company_name = @$post_data['company_name'];
            $db->contact_number = @$post_data['company_mobile'];
            $db->address = @$post_data['company_address'];
            $db->country = @$post_data['country_id'];
            $db->state = @$post_data['state_id'];
            $db->city = @$post_data['city_id'];
            $db->area = @$post_data['area'];
            $db->pin_code = @$post_data['pin_code'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
        }
    }
    function company_master_status(Request $request)
    {
        $page_data = array("page_title" => "Company Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            $row = Ph_company_master::where(['id'=>$id])->first();
            if($row->status==1)
            {
                Ph_company_master::where(['id'=>$id])->update(['status'=>0]);
                $response = "error";
                $message = $page_data['page_title']." Inactive Successfully.";
            }
            if($row->status==0)
            {
                Ph_company_master::where(['id'=>$id])->update(['status'=>1]);
                $response = "success";
                $message = $page_data['page_title']." Active Successfully.";
            }
            return redirect()->back()->with($response,$message);
        }
        
    }
    function company_master_update(Request $request,$id)
    {
        $page_data = array("page_title" => "Pharmacy Company Master", "page_url" => "pharmacy/company-master",'store_url'=>'pharmacy/store-company-master','delete_url'=>'delete-company-master','update_url'=>'pharmacy/company-master-update/'.$id);
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'company_code' => 'required',
                'company_name' => 'required',
                'company_mobile' => 'required',
                'company_address' => 'required',
                
            ]);
            //////////  update data //////////
            $db['company_code'] = $post_data['company_code'];
            $db['company_name'] = $post_data['company_name'];
            $db['contact_number'] = $post_data['company_mobile'];
            $db['address'] = $post_data['company_address'];
            $db['country'] = $post_data['country_id'];
            $db['state'] = $post_data['state_id'];
            $db['city'] = $post_data['city_id'];
            $db['area'] = $post_data['area'];
            $db['pin_code'] = $post_data['pin_code'];
            Ph_company_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Ph_company_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Ph_company_master::where('id',$id)->first();
            return view('pharmacy/company_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
    }
    function company_master_delete(Request $request)
    {
        $page_data = array("page_title" => "Company Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            Ph_company_master::where(['id'=>$id])->update(['status'=>2]);
            $response = "success";
            $message = $page_data['page_title']." Delete Successfully.";
            return redirect()->back()->with($response,$message);           
        }
    }
    
    function item_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-master",'store_url'=>'pharmacy/store-item-master','delete_url'=>'delete-item-master','status_url'=>'company-item-status');
        $results = Ph_item_master::whereIn('status',[0,1])->orderBy('name','ASC')->paginate(1);
        return view('pharmacy/item_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function item_list(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-master",'store_url'=>'pharmacy/store-item-master','delete_url'=>'delete-item-master','status_url'=>'company-item-status');
        $results = Ph_item_master::select('item_code','name','sgst','cgst','igst','ph_item_type_id','ph_packaging_id','ph_category_id','company_id','created_at','ph_generic_name','ph_generic_strength')->whereIn('status',[0,1])->orderBy('name','ASC')->paginate(1000);
        return view('pharmacy/item_list',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_item_by_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        $items = DB::table('ph_item_masters')->select('id','name','unit','ph_category_id','item_code')->where('name','LIKE','%'.$data['item_name'].'%')->get();
        if(count($items)>0){
        $output .= '
            <table class="table-hover table-checkable order-column full-width"
                id="example4" style="height: 200px; display: inline-block;  overflow: auto;">
                <tbody>';
                $i=1;
                foreach($items as $item){
                    $item_update_url = "update-item-master/$item->item_code";
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td><a href="'.$item_update_url.'">'.$item->name.'</a></td>
                    </tr>';
                }
                $output .= '
                </tbody>
            </table>';
            }
            else
            {
                $output .= '<small style="color:#007d9e ;">No Item Available with this name</small>';
            }
        echo $output;
    }
    function get_generic_session_data(Request $request)
    {
        $post_data = $request->all();
        if($post_data)
        {
            $generic_qry = DB::table('ph_generic_masters')->where('id',$post_data['generic_id'])->first();
            // $generic_data = Session::get('generic_data');
            // $generic_data[] = array(
            //     'session_id' => time(),
            //     'generic_id' => $post_data['generic_id'],
            //     'generic_name' => $generic_qry->name,
            //     'generic_strength' => $post_data['generic_strength'],
            // );
            // Session::put('generic_data', $generic_data);
            // echo 'Generic Data added Successfully.';
            // echo "<pre>";print_r($generic_data);
            // Session::forget('generic_data');

            if (!$request->session()->has('generic_data')) 
            {
                $generic_data = array();
                array_push($generic_data, [
                    'session_id' => time(),
                    'generic_id' => $post_data['generic_id'],
                    'generic_name' => $generic_qry->name,
                    'generic_strength' => $post_data['generic_strength'],
                ]);
                $request->session()->put('generic_data', $generic_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $generic_data = $request->session()->get('generic_data');
                $index = $this->exists($post_data['generic_id'], $generic_data);
                if ($index == -1) {
                    array_push($generic_data, [
                        'session_id' => time(),
                        'generic_id' => $post_data['generic_id'],
                        'generic_name' => $generic_qry->name,
                        'generic_strength' => $post_data['generic_strength'],
                    ]);
                    $msg = "Item Added Successfully";
                } else {
                    $msg = "Item Already Added";
                }
                $request->session()->put('generic_data', $generic_data);
            }
            echo $msg;
        }
    }
    private function exists($id, $cart)
    {
        for ($i = 0; $i < count($cart); $i++) {
            if ($cart[$i]['generic_id'] == $id) {
                return $i;
            }
        }
        return -1;
    }
    function remove_generic_cart(Request $request)
    {
        $generic_data = Session::get('generic_data');
        $index = $request->get('key');
        unset($generic_data[$index]);
        Session::put('generic_data', $generic_data);
        echo "item remove form cart";
    }
    function show_generic_session_cart(Request $request)
    {
        $output = '';
        $genderic_data = Session::get('generic_data');
        if(count($genderic_data)>0)
        {
            foreach($genderic_data as $gen_key => $genderic){
            $generic_id = $genderic['generic_id'];
            $generic_name = $genderic['generic_name'];
            $generic_strength = $genderic['generic_strength'];
            $output .= '
                <div class="form-group row">
                    <label class="col-lg-1 col-md-1 control-label">Medicine Formula   <span class="required_asterisk">*</span>
                    </label>
                    <div class="col-lg-3 col-md-3">
                        <select class="form-control" name="ph_generic_id[]">
                            <option value="'.$generic_id.'">'.$generic_name.'</option>
                        </select>
                    </div>
                    <label class="col-lg-1 col-md-1 control-label">Formula Strength</label>
                    <div class="col-lg-3 col-md-3">
                        <input type="text" class="form-control" name="ph_generic_strength[]" value="'.$generic_strength.'"  required="required" readonly >
                    </div>
                    <label class="col-lg-1 col-md-1 control-label">
                        <input type="button" class="btn btn-info remove_generic_cart" data-key="'.$gen_key.'" value="remove">
                    </label>
                    
                </div>
            '; 
            }
        }
        echo $output;
    }
    function store_generic_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $db = new Ph_generic_master;
            $db->name = $post_data['generic_name'];
            $db->save();
            return redirect()->back()->with('success',"New Generic Added Successfully.");
        }
    }
    function store_package_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $db = new Ph_packageing_master;
            $db->name = $post_data['package_name'];
            $db->save();
            return redirect()->back()->with('success',"New Package Added Successfully.");
        }
    }
    function store_category_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $db = new Ph_category_master;
            $db->name = $post_data['category_name'];
            $db->save();
            return redirect()->back()->with('success',"New Category Added Successfully.");
        }
    }
    function store_schedule_drung(Request $request)
    {
        if($post_data = $request->all())
        {
            $qry = DB::table('ph_schedule_drugs')->where(['name'=>$post_data['name']])->first();
            if(!$qry)
            {
                $db['name'] = $post_data['name'];
                DB::table('ph_schedule_drugs')->insert($db);
                return redirect()->back()->with('success',"Item Added Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"This Name Already Inserted.");
            }
        }
    }
    function store_ven(Request $request)
    {
        if($post_data = $request->all())
        {
            $qry = DB::table('ph_ven_masters')->where(['name'=>$post_data['name']])->first();
            if(!$qry)
            {
                $db['name'] = $post_data['name'];
                DB::table('ph_ven_masters')->insert($db);
                return redirect()->back()->with('success',"Item Added Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"This Name Already Inserted.");
            }
        }
    }
    function store_drug_type(Request $request)
    {
        if($post_data = $request->all())
        {
            $qry = DB::table('ph_drug_types')->where(['name'=>$post_data['name']])->first();
            if(!$qry)
            {
                $db['name'] = $post_data['name'];
                DB::table('ph_drug_types')->insert($db);
                return redirect()->back()->with('success',"Item Added Successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"This Name Already Inserted.");
            }
        }
    }
    function store_item_master(Request $request) 
    {
        $page_data = array("page_title" => "Pharmacy Item Master");
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'item_type_master_id' => 'required',
                'item_code' => 'required',
                'item_name' => 'required',
                'ph_company_id' => 'required',
                'item_unit' => 'required',
                'sgst' => 'required',
                // 'cgst' => 'required',
                // 'igst' => 'required',
                // 'ph_generic_id' => 'required',
                // 'ph_generic_strength' => 'required',
                
            ]);
            if(@$post_data['ph_generic_id']=='')
            {
                $ph_generic_id = '';
                $ph_generic_name = '';
            }
            else
            {
                $ph_generic_id = implode(', ',$post_data['ph_generic_id']);
                // $ph_generic_name = implode(', ',get_ph_generic_master_by_id($post_data['ph_generic_id'])->name);
            }
            if(@$post_data['ph_generic_strength']=='')
            {
                $ph_generic_strength = '';
            }
            else
            {
                $ph_generic_strength = implode(', ',$post_data['ph_generic_strength']);
            }
            $db = new Ph_item_master;
            $db->ph_item_type_id = $post_data['item_type_master_id'];
            $db->ph_item_type_name = get_ph_item_type_master_by_id($post_data['item_type_master_id'])->name;
            $db->item_code  = @$post_data['item_code'];
            $db->name = strtoupper(@$post_data['item_name']);
            $db->company_id = @$post_data['ph_company_id'];
            $db->company_name = @get_ph_company_master_by_id($post_data['ph_company_id'])->company_name;
            $db->hns_code = @$post_data['hsn_code'];
            $db->unit = @$post_data['item_unit'];
            $db->sgst = @$post_data['sgst'];
            $db->cgst = @$post_data['cgst'];
            $db->igst = @$post_data['igst'];
            $db->ph_generic_id = @$ph_generic_id;
            $db->ph_generic_name = @$ph_generic_name;
            $db->ph_generic_strength = @$ph_generic_strength;
            $db->re_order_level_1 = @$post_data['re_order_level_1'];
            $db->re_order_level_2 = @$post_data['re_order_level_2'];
            $db->re_order_level_3 = @$post_data['re_order_level_3'];
            $db->ph_packaging_id = @$post_data['ph_packaging_id'];
            $db->ph_packaging_name = @get_ph_packageing_master_by_id($post_data['ph_packaging_id'])->name;
            $db->ph_category_id = @$post_data['ph_category_id'];
            $db->ph_category_name = @get_ph_category_master_by_id($post_data['ph_category_id'])->name;
            $db->ph_schdule_drug_id = @$post_data['ph_schdule_drug_id'];
            $db->ph_schdule_drug_name = @get_ph_schedule_drugs_by_id($post_data['ph_schdule_drug_id'])->name;
            $db->intra_store_id = @$post_data['intra_store_id'];
            $db->intra_store_name = @get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
            $db->ven_id = @$post_data['ven_id'];
            $db->ven_name = @get_ph_ven_master_by_id($post_data['ven_id'])->name;
            $db->drug_type_id = @$post_data['drug_type_id'];
            $db->drug_type_name = @get_ph_drug_type_by_id($post_data['drug_type_id'])->name;
            $db->discount_type_id = @$post_data['discount_type_id'];
            $db->discount_type_name = @get_ph_discount_type_by_id($post_data['discount_type_id'])->name;
            $db->permision = @$post_data['permision'];
            $db->remarks = @$post_data['remarks'];
            $db->timestamp = time();
            $db->save();
            session()->forget('generic_data');
            return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
        }
    }
    function update_item_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Pharmacy Item Master", "page_url" => "pharmacy/item-master",'store_url'=>'pharmacy/store-item-master','delete_url'=>'delete-item-master','update_url'=>'pharmacy/update-item-master/'.$id);
        $results = Ph_item_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15000);
        $row = Ph_item_master::where('item_code',$id)->first();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'item_type_master_id' => 'required',
                'item_code' => 'required',
                'item_name' => 'required',
                'ph_company_id' => 'required',
                'item_unit' => 'required',
                'sgst' => 'required',
                'cgst' => 'required',
                'igst' => 'required',
                // 'ph_generic_id' => 'required',
                // 'ph_generic_strength' => 'required',
                
            ]);
            if(@$post_data['ph_generic_id']=='')
            {
                $ph_generic_id = '';
                $ph_generic_name = '';
            }
            else
            {
                $genderic_id=[];$genderic_name=[];
                for($i=0; $i<count($post_data['ph_generic_id']); $i++)
                {
                    $genderic_id[] = $post_data['ph_generic_id'][$i];
                    $genderic_name[] = get_ph_generic_master_by_id($post_data['ph_generic_id'][$i])->name;
                }
                $ph_generic_id = implode(', ',$genderic_id);
                $ph_generic_name = implode(', ',$genderic_name);
            }
            if(@$post_data['ph_generic_strength']=='')
            {
                $ph_generic_strength = '';
            }
            else
            {
                $ph_generic_strength = implode(', ',$post_data['ph_generic_strength']);
            }
            $batch = Ph_grn_batches::where(['item_id'=>$row->id])->first();
            if($batch==true)
            {
                $db['sgst'] = @$post_data['sgst'];
                $db['cgst'] = @$post_data['cgst'];
                $db['igst'] = @$post_data['igst'];
                $db['ph_item_type_id'] = $post_data['item_type_master_id'];
                $db['ph_item_type_name'] = get_ph_item_type_master_by_id($post_data['item_type_master_id'])->name;
                $db['company_id'] = @$post_data['ph_company_id'];
                $db['company_name'] = @get_ph_company_master_by_id($post_data['ph_company_id'])->company_name;
                $db['ph_generic_id'] = @$ph_generic_id;
                $db['ph_generic_name'] = @$ph_generic_name;
                $db['ph_generic_strength'] = @$ph_generic_strength;
                $db['ph_packaging_id'] = @$post_data['ph_packaging_id'];
                $db['ph_packaging_name'] = @get_ph_packageing_master_by_id($post_data['ph_packaging_id'])->name;
                $db['ven_id'] = @$post_data['ven_id'];
                $db['ven_name'] = @get_ph_ven_master_by_id($post_data['ven_id'])->name;
                session()->forget('generic_data');
                Ph_item_master::where('item_code',$id)->update($db);
                return redirect('pharmacy/item-master')->with('success',"Item Update Successfully.");
            }
            else
            {
                $db['ph_item_type_id'] = $post_data['item_type_master_id'];
                $db['ph_item_type_name'] = get_ph_item_type_master_by_id($post_data['item_type_master_id'])->name;
                // $db['item_code']  = @$post_data['item_code'];
                $db['name'] = strtoupper(@$post_data['item_name']);
                $db['company_id'] = @$post_data['ph_company_id'];
                $db['company_name'] = @get_ph_company_master_by_id($post_data['ph_company_id'])->company_name;
                $db['hns_code'] = @$post_data['hsn_code'];
                $db['unit'] = @$post_data['item_unit'];
                $db['sgst'] = @$post_data['sgst'];
                $db['cgst'] = @$post_data['cgst'];
                $db['igst'] = @$post_data['igst'];
                $db['ph_generic_id'] = @$ph_generic_id;
                $db['ph_generic_name'] = @$ph_generic_name;
                $db['ph_generic_strength'] = @$ph_generic_strength;
                $db['re_order_level_1'] = @$post_data['re_order_level_1'];
                $db['re_order_level_2'] = @$post_data['re_order_level_2'];
                $db['re_order_level_3'] = @$post_data['re_order_level_3'];
                $db['ph_packaging_id'] = @$post_data['ph_packaging_id'];
                $db['ph_packaging_name'] = @get_ph_packageing_master_by_id($post_data['ph_packaging_id'])->name;
                $db['ph_category_id'] = @$post_data['ph_category_id'];
                $db['ph_category_name'] = @get_ph_category_master_by_id($post_data['ph_category_id'])->name;
                $db['ph_schdule_drug_id'] = @$post_data['ph_schdule_drug_id'];
                $db['ph_schdule_drug_name'] = @get_ph_schedule_drugs_by_id($post_data['ph_schdule_drug_id'])->name;
                $db['intra_store_id'] = @$post_data['intra_store_id'];
                $db['intra_store_name'] = @get_ph_intra_store_by_id($post_data['intra_store_id'])->name;
                $db['ven_id'] = @$post_data['ven_id'];
                $db['ven_name'] = @get_ph_ven_master_by_id($post_data['ven_id'])->name;
                $db['drug_type_id'] = @$post_data['drug_type_id'];
                $db['drug_type_name'] = @get_ph_drug_type_by_id($post_data['drug_type_id'])->name;
                $db['discount_type_id'] = @$post_data['discount_type_id'];
                $db['discount_type_name'] = @get_ph_discount_type_by_id($post_data['discount_type_id'])->name;
                $db['permision'] = @$post_data['permision'];
                $db['remarks'] = @$post_data['remarks'];
                session()->forget('generic_data');
                Ph_item_master::where('item_code',$id)->update($db);
                return redirect('pharmacy/item-master')->with('success',"Item Update Successfully.");
            }
        }
        else
        {
            
            if($row)
            {
                return view('pharmacy/item_master',['results'=>$results,'page_data'=>$page_data,'row'=>$row,'id'=>$id]);
            }
            else
            {
                return redirect()->back()->with('error','invalid url.');
            }
            
        }
    } 
    function vendor_master(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Vendor Master", "page_url" => "pharmacy/vendor-master",'store_url'=>'pharmacy/store-vendor-master','delete_url'=>'pharmacy/vendor-master-delete','status_url'=>'pharmacy/vendor-master-status');
        $results = Ph_vendor_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(10000);
        return view('pharmacy/vendor_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_vendor_master(Request $request) 
    {
        $page_data = array("page_title" => "Pharmacy Vendor Master");
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'code' => 'required',
                'name' => 'required',
                'ph_vendor_type_id' => 'required',
                'mobile' => 'required',
                // 'email' => 'required',
                // // 'gender_id' => 'required',
                // 'address' => 'required',
                // 'country_id' => 'required',
                // 'state_id' => 'required',
                // 'city_id' => 'required',
                // // 'area' => 'required',
                // 'pin_code' => 'required',
                // 'id_type' => 'required',
                // 'id_number' => 'required',
                'company_id' => 'required',
                // 'bank_name' => 'required',
                // 'account_holder_name' => 'required',
                // 'account_no' => 'required',
                // 'ifsc_code' => 'required',
                
            ]);
            $company_id = implode(', ',@$post_data['company_id']);
            $db = new Ph_vendor_master;
            $db->code = @$post_data['code'];
            $db->name  = strtoupper($post_data['name']);
            $db->ph_vendor_type_id = @$post_data['ph_vendor_type_id'];
            $db->mobile = @$post_data['mobile'];
            $db->email = @$post_data['email'];
            $db->gender_id = @$post_data['gender_id'];
            $db->address = @$post_data['address'];
            $db->country_id = @$post_data['country_id'];
            $db->state_id = @$post_data['state_id'];
            $db->city_id = @$post_data['city_id'];
            $db->area = @$post_data['area'];
            $db->pin_code = @$post_data['pin_code'];
            $db->phone_no = @$post_data['phone_no'];
            $db->gst_no = @$post_data['gst_no'];
            $db->id_type = @$post_data['id_type'];
            $db->id_number = @$post_data['id_number'];
            $db->company_id = $company_id;
            $db->pan_no = @$post_data['pan_no'];
            $db->credit_periode = @$post_data['credit_periode'];
            $db->bank_name = @$post_data['bank_name'];
            $db->account_holder_name = @$post_data['account_holder_name'];
            $db->account_no = @$post_data['account_no'];
            $db->ifsc_code = @$post_data['ifsc_code'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title']." Added Successfully.");
        }
    }
    function vendor_master_status(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Vendor Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            $row = Ph_vendor_master::where(['id'=>$id])->first();
            if($row->status==1)
            {
                Ph_vendor_master::where(['id'=>$id])->update(['status'=>0]);
                $response = "error";
                $message = $page_data['page_title']." Inactive Successfully.";
            }
            if($row->status==0)
            {
                Ph_vendor_master::where(['id'=>$id])->update(['status'=>1]);
                $response = "success";
                $message = $page_data['page_title']." Active Successfully.";
            }
            return redirect()->back()->with($response,$message);
        }
        
    }
    function update_vendor_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Pharmacy Vendor Master", "page_url" => "pharmacy/vendor-master",'store_url'=>'pharmacy/store-vendor-master','update_url'=>"pharmacy/vendor-master-update/$id",'status_url'=>'pharmacy/vendor-master-status');
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'code' => 'required',
                'name' => 'required',
                'ph_vendor_type_id' => 'required',
                'mobile' => 'required',
                // 'email' => 'required',
                // // 'gender_id' => 'required',
                // 'address' => 'required',
                // 'country_id' => 'required',
                // 'state_id' => 'required',
                // 'city_id' => 'required',
                // // 'area' => 'required',
                // 'pin_code' => 'required',
                // 'id_type' => 'required',
                // 'id_number' => 'required',
                'company_id' => 'required',
                // 'bank_name' => 'required',
                // 'account_holder_name' => 'required',
                // 'account_no' => 'required',
                // 'ifsc_code' => 'required',  
            ]);
             //////////  update data //////////
            $company_id = implode(', ',$post_data['company_id']);
            
            $db['code'] = $post_data['code'];
            $db['name']  = strtoupper($post_data['name']);
            $db['ph_vendor_type_id'] = $post_data['ph_vendor_type_id'];
            $db['mobile'] = $post_data['mobile'];
            $db['email'] = $post_data['email'];
            $db['gender_id'] = $post_data['gender_id'];
            $db['address'] = $post_data['address'];
            $db['country_id'] = $post_data['country_id'];
            $db['state_id'] = $post_data['state_id'];
            $db['city_id'] = $post_data['city_id'];
            $db['area'] = $post_data['area'];
            $db['pin_code'] = $post_data['pin_code'];
            $db['phone_no'] = $post_data['phone_no'];
            $db['gst_no'] = $post_data['gst_no'];
            $db['id_type'] = $post_data['id_type'];
            $db['id_number'] = $post_data['id_number'];
            $db['company_id'] = $company_id;
            $db['pan_no'] = $post_data['pan_no'];
            $db['credit_periode'] = $post_data['credit_periode'];
            $db['bank_name'] = $post_data['bank_name'];
            $db['account_holder_name'] = $post_data['account_holder_name'];
            $db['account_no'] = $post_data['account_no'];
            $db['ifsc_code'] = $post_data['ifsc_code'];
           
            Ph_vendor_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Ph_vendor_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(10000);
            $row = Ph_vendor_master::where('id',$id)->first();
            return view('pharmacy/vendor_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
    }
    function vendor_master_delete(Request $request)
    {
        $page_data = array("page_title" => "Vendor Master");
        if($post_data = $request->all())
        {
            $id = $post_data['id'];
            Ph_vendor_master::where(['id'=>$id])->update(['status'=>2]);
            $response = "success";
            $message = $page_data['page_title']." Delete Successfully.";
            return redirect()->back()->with($response,$message);           
        }
    }
    function manage_ph_batch(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ph_grn_batches::get();
        return view('pharmacy/manage_ph_batch',['results'=>$results,'page_data'=>$page_data]);
    }
    function ph_batch_status(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = get_current_page_data();
            $id = $post_data['id'];
            $row = Ph_grn_batches::where(['id'=>$id])->first();
            if($row->status==1)
            {
                Ph_grn_batches::where(['id'=>$id])->update(['status'=>0]);
                $response = "error";
                $message = $page_data['page_title']." Inactive Successfully.";
            }
            if($row->status==0)
            {
                Ph_grn_batches::where(['id'=>$id])->update(['status'=>1]);
                $response = "success";
                $message = $page_data['page_title']." Active Successfully.";
            }
            return redirect()->back()->with($response,$message);
        }
    }
}
