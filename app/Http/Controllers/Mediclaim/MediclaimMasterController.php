<?php

namespace App\Http\Controllers\Mediclaim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mediclaim\{
    MediclaimTpaTracker,
    Mediclaim_define_group,
    Mediclaim_define_package,
    Mediclaim_package_detail,
    Mediclaim_package_head,
    Mediclaim_pharmacy_package_master,
    Mediclaim_service_package_master,
    Mediclaim_payment_receive,
};
use DB;

class MediclaimMasterController extends Controller
{
    static function getActiveTpaTrackerByIpIdTrackerId($ipid, $trackerId)
    {
        return MediclaimTpaTracker::where(['tracker_no'=>$trackerId,'ipid'=>$ipid,'cancel_status'=>0])->first();
    }
    static function getPaymentReceiveByIpidTrackerId($ipid,$trackerId)
    {
        return Mediclaim_payment_receive::where(['tracker_id'=>$trackerId,'ipid'=>$ipid])->first();  
    }
    function get_package_head_by_group_id(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Mediclaim_package_head::where(['group_code'=>$data['request_id']])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select One ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->name.'</option>';
            }
            echo $output;
        } 
    }
    function get_package_by_group_id(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Mediclaim_define_package::where(['group_code'=>$data['request_id']])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select One ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->package_name.'</option>';
            }
            echo $output;
        } 
    }
    function get_package_by_package_head_id(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Mediclaim_define_package::where(['package_head_id'=>$data['request_id']])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select One ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->package_name.'</option>';
            }
            echo $output;
        } 
    }
    function get_soc_service_master_by_service_head_id(Request $request)
    {
        $data = $request->all();
        $service_head = DB::table('service_heads')->where(['id'=>$data['service_head_id']])->first();
        $results = DB::table('service_masters')->where('service_head_id',$data['service_head_id'])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width services_for_packages"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Code	 </th>
                        <th> Service </th>
                        <th> Service Head </th>
                        <th> Transfer </th>
                        <th> Limit </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=0;
            foreach($results as $result)
            {
                $package_service = Mediclaim_service_package_master::where(['group_code'=>$data['group_code'],'package_head_id'=>$data['package_head_id'],'package_id'=>$data['package_id'],'service_head_id'=>$data['service_head_id'],'service_master_code'=>$result->sm_code])->first();
                if($package_service){ }else{
                
                $output .= '
                    <input type="hidden" name="service_master_code[]" value="'.$result->sm_code .'">
                    <tr class="odd gradeX check_rows" data-row="'.$i.'">
                        <td>'.$i.'</td>
                        <td>'.$result->sm_code .'</td>
                        <td>'.$result->service_name.'</td>
                        <td>'.$service_head->name.'</td>
                        <td>
                            <input type="checkbox" name="selected_row[]" value="'.$i.'">
                        </td>
                        <td>
                            <input type="text" name="quantity[]" class="form-control" value="0">
                        </td>
                    </tr>
                ';$i++;
                }
            }
            $output .= '</tbody>
            </table>';
            echo $output;
        } 
    }
    function get_package_service_by_response_data(Request $request)
    {
        $data = $request->all();
        // $results = Mediclaim_service_package_master::where(['group_code'=>$data['group_code'],'package_head_id'=>$data['package_head_id'],'package_id'=>$data['package_id'],'service_head_id'=>$data['service_head_id']])->get();
        $results = Mediclaim_service_package_master::where(['group_code'=>$data['group_code'],'package_head_id'=>$data['package_head_id'],'package_id'=>$data['package_id']])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width package_service_table"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Code	 </th>
                        <th> Service </th>
                        <th> Service Head </th>
                        <th> Limit </th>
                        <th> Transfer </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=0;
            foreach($results as $result)
            {
                $output .= '
                    <tr class="odd gradeX check_rows">
                        <td>'.$i.'</td>
                        <td>'.$result->service_master_code .'</td>
                        <td>'.$result->service_master_name.'</td>
                        <td>'.$result->service_head_name.'</td>
                        <td>'.$result->quantity.'</td>
                        <td>
                            <input type="checkbox" name="selected_row[]" value="'.$result->id.'">
                        </td>
                    
                    </tr>
                ';$i++;
            }
            $output .= '
                    <tr>
                        <td colspan="6"><button type="submit" class="btn btn-info m-r-20 form_submit_button" style="float:right;">Remove</button></td>
                    </tr>
                </tbody>
            </table>';
            echo $output;
        } 
    }
    function store_procedure_in_package(Request $request)
    {
        $data = $request->all();
        
        if($data['group_code']=='' || $data['package_head_id'] =='' || $data['package_id'] == '' || $data['service_head_id']=='')
        {
            echo "all field are required";
        }
        else
        {
            if(@$data['selected_row']=='')
            {
                echo "Please select services";
            }
            else
            {
                for($i=0; $i<count($data['selected_row']); $i++)
                {
                    $selected_row = $data['selected_row'][$i];
                    $service_master_code =  $data['service_master_code'][$selected_row];
                    $quantity =  $data['quantity'][$selected_row];
                    $db = new Mediclaim_service_package_master;
                    $db->group_code = $data['group_code'];
                    $db->group_name = get_mediclaim_define_groups_row_by_code($data['group_code'])->group_name;
                    $db->package_head_id = $data['package_head_id'];
                    $db->package_head_name = get_mediclaim_package_heads_row_by_id($data['package_head_id'])->name;
                    $db->package_id = $data['package_id'];
                    $db->package_name = get_mediclaim_define_packages_row_by_id($data['package_id'])->package_name;
                    $db->service_head_id = $data['service_head_id'];
                    $db->service_head_name = get_service_head($data['service_head_id'])->name;
                    $db->service_master_code = $service_master_code;
                    $db->service_master_name = get_service_master_code($service_master_code)->service_name;
                    $db->quantity = $quantity;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->timestamps = time();
                    $db->save();
                }
                echo "data added successfully.";
            }
        }
        
    }
    function remove_service_from_package(Request $request)
    {
        $data = $request->all();
        for($i=0; $i<count($data['selected_row']); $i++)
        {       
            Mediclaim_service_package_master::where(['id'=>$data['selected_row'][$i]])->delete();
        }
        echo "Item Removed Successfully.";
    }
    function get_pharmacy_item_by_item_type_id(Request $request)
    {
        $data = $request->all();
        $results = DB::table('ph_item_masters')->where('ph_item_type_id',$data['item_type_id'])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width services_for_packages"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Code	 </th>
                        <th> Item Name	 </th>
                        <th> Item Type	 </th>
                        <th> Transfer </th>
                        <th> Limit </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=0;
            foreach($results as $result)
            {
                $ph_item = Mediclaim_pharmacy_package_master::where(['group_code'=>$data['group_code'],'package_head_id'=>$data['package_head_id'],'package_id'=>$data['package_id'],'item_type_id'=>$data['item_type_id'],'item_code'=>$result->item_code])->first();
                if($ph_item){ }else{
                
                $output .= '
                    <input type="hidden" name="item_code[]" value="'.$result->item_code .'">
                    <tr class="odd gradeX check_rows" data-row="'.$i.'">
                        <td>'.$i.'</td>
                        <td>'.$result->item_code.'</td>
                        <td>'.$result->name.'</td>
                        <td>'.$result->ph_item_type_name.'</td>
                        <td>
                            <input type="checkbox" name="selected_row[]" value="'.$i.'">
                        </td>
                        <td>
                            <input type="text" name="quantity[]" class="form-control" value="0">
                        </td>
                    </tr>
                ';$i++;
                }
            }
            $output .= '</tbody>
            </table>';
            echo $output;
        } 
    }
    function get_pharmacy_service_by_response_data(Request $request)
    {
        $data = $request->all();
        $results = Mediclaim_pharmacy_package_master::where(['group_code'=>$data['group_code'],'package_head_id'=>$data['package_head_id'],'package_id'=>$data['package_id'],'item_type_id'=>$data['item_type_id']])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width package_service_table"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Code	 </th>
                        <th> Item Name </th>
                        <th> Item Type </th>
                        <th> Limit </th>
                        <th> Transfer </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=0;
            foreach($results as $result)
            {
                $output .= '
                    <tr class="odd gradeX check_rows">
                        <td>'.$i.'</td>
                        <td>'.$result->item_code .'</td>
                        <td>'.$result->item_name.'</td>
                        <td>'.$result->item_type_name.'</td>
                        <td>'.$result->quantity.'</td>
                        <td>
                            <input type="checkbox" name="selected_row[]" value="'.$result->id.'">
                        </td>
                    
                    </tr>
                ';$i++;
            }
            $output .= '
                    <tr>
                        <td colspan="6"><button type="submit" class="btn btn-info m-r-20 form_submit_button" style="float:right;">Remove</button></td>
                    </tr>
                </tbody>
            </table>';
            echo $output;
        } 
    }
    function store_pharmacy_in_package(Request $request)
    {
        $data = $request->all();
        if($data['group_code']=='' || $data['package_head_id'] =='' || $data['package_id'] == '' || $data['item_type_id']=='')
        {
            echo "all field are required";
        }
        else
        {
            if(@$data['selected_row']=='')
            {
                echo "Please select Item.";
            }
            else
            {
                for($i=0; $i<count($data['selected_row']); $i++)
                {
                    $selected_row = $data['selected_row'][$i];
                    $item_code =  $data['item_code'][$selected_row];
                    $quantity =  $data['quantity'][$selected_row];
                    $db = new Mediclaim_pharmacy_package_master;
                    $db->group_code = $data['group_code'];
                    $db->group_name = get_mediclaim_define_groups_row_by_code($data['group_code'])->group_name;
                    $db->package_head_id = $data['package_head_id'];
                    $db->package_head_name = get_mediclaim_package_heads_row_by_id($data['package_head_id'])->name;
                    $db->package_id = $data['package_id'];
                    $db->package_name = get_mediclaim_define_packages_row_by_id($data['package_id'])->package_name;
                    $db->item_type_id = $data['item_type_id'];
                    $db->item_type_name = get_ph_item_type_masters($data['item_type_id'])->name;
                    $db->item_code = $item_code;
                    $db->item_name = get_ph_item_master_by_code($item_code)->name;
                    $db->quantity = $quantity;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->timestamps = time();
                    $db->save();
                }
                echo "data added successfully.";
            }
        }
        
    }
    function remove_pharmacy_item_from_package(Request $request)
    {
        $data = $request->all();
        for($i=0; $i<count($data['selected_row']); $i++)
        {       
            Mediclaim_pharmacy_package_master::where(['id'=>$data['selected_row'][$i]])->delete();
        }
        echo "Item Removed Successfully.";
    }
}
