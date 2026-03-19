<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Laboratory\MasterLaboratoryController;
use Illuminate\Http\Request;

use App\Models\Laboratory\Lab_main_group_master;
use App\Models\Laboratory\Lab_sub_group_master;
use App\Models\Laboratory\Lab_test_master;
use App\Models\Laboratory\Lab_unit;
use App\Models\Laboratory\Lab_report_type;
use App\Models\Laboratory\Lab_test_detail;
use App\Models\Laboratory\Lab_test_remark;
use App\Models\Laboratory\Lab_test_service;
use App\Models\Laboratory\Lab_right_mark;
use App\Models\Laboratory\Lab_formula_master;
use App\Models\Laboratory\Lab_operator;
use App\Models\Laboratory\Lab_profile_master;


use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;

class MasterController extends MasterLaboratoryController
{
    ########## functions for main group master
    function main_group_master()
    {
        $page_data = array("page_title" => "Main Group Master", "page_url" => "laboratory/master/main-group-master",'store_url'=>'laboratory/master/store-main-group-master');
        $page_data['hospital_departments'] = DB::table('hospital_sub_departments')->where('status',1)->get();
        $page_data['employee_departments'] = DB::table('roles')->where('status',1)->get();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_main_group_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/main_group_master',['results'=>$results,'page_data'=>$page_data]);
        
    }
    function store_main_group_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'service_head_id' => 'required',
                'hospital_department_id' => 'required',
                'employee_department_id' => 'required',
                'name' => 'required',
            ]);
            $db = new Lab_main_group_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->hospital_department_id = $post_data['hospital_department_id'];
            $db->employee_department_id = $post_data['employee_department_id'];
            $db->service_head_name = get_service_head($post_data['service_head_id'])->name;
            $db->name = $post_data['name'];
            $db->remarks = $post_data['remarks'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name =  Auth()->User()->name;
            $db->timestamp = time();
            $db->save();
        }
        return redirect()->back()->with('success',"Group Master added successfully.");
    }
    ########## function for sub group master
    function sub_group_master()
    {
        $page_data = array("page_title" => "Sub Group Master", "page_url" => "laboratory/master/sub-group-master",'store_url'=>'laboratory/master/store-sub-group-master');
        $results = Lab_sub_group_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/sub_group_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_sub_group_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
                'order_by' => 'required',
            ]);
            $db = new Lab_sub_group_master;
            $db->name = $post_data['name'];
            $db->order_id = $post_data['order_by'];
            $db->remarks = $post_data['remarks'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name =  Auth()->User()->name;
            $db->timestamp = time();
            $db->save();
        }
        return redirect()->back()->with('success',"Group Master added successfully.");
    }
    ########## function for lab test master
    function lab_test_master()
    {
        $page_data = array("page_title" => "Lab Test Master", "page_url" => "laboratory/master/sub-group-master",'store_url'=>'laboratory/master/store-lab-test-master');
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['sub_group'] = Lab_sub_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['lab_unit'] = Lab_unit::where('status',1)->orderBy('id','DESC')->get();
        $page_data['lab_report_type'] = Lab_report_type::where('status',1)->orderBy('id','DESC')->get();
        $results = Lab_test_master::get();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        return view('laboratory/lab_test_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_service_by_service_head_id(Request $request)
    {
        $data = $request->all();
        $output = '';
        $results = DB::table('service_masters')->where(['service_head_id'=>$data['service_head_id']])->get();
        foreach($results as $result)
        {
            $output .='<option value="'.$result->id.'">'.$result->service_name.'</option>';
        }
        echo $output;
    }
    function store_lab_test_details(Request $request)
    {
        if($post_data = $request->all())
        {
            $response = array();
            $db = new Lab_test_detail;
            $db->test_code = $post_data['test_code'];
            $db->gender_id = $post_data['gender_id'];
            $db->gender_name = $post_data['gender_id'];
            $db->normal_value_range = $post_data['normal_value'];
            $db->normal_value_detail = $post_data['normal_value_detail'];
            $db->panic_value_lower = $post_data['panic_value_lower'];
            $db->panic_value_higher = $post_data['panic_value_higher'];
            $db->age_from_number = $post_data['age_from_number'];
            $db->age_from_month_year_days = $post_data['age_from_month_year_days'];
            $db->age_to_number = $post_data['age_to_number'];
            $db->age_to_month_year_days = $post_data['age_to_month_year_days'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name =  Auth()->User()->name;
            $db->timestamp = time();
            $db->save();
            $response = [
                        'status'=>200,
                        'data' => '',
                        'msg'=>'Data Insert Successfully.'
                    ];
            return json_encode($response);
        }
    }
    function show_demo_test_details(Request $request)
    {
        $test_details = '';
        $test_remarks = '';
        $test_services = '';
        $results = Lab_test_detail::where(['status'=>0])->get();
        $remarks = Lab_test_remark::where(['status'=>0])->get();
        $services = Lab_test_service::where(['status'=>0])->get();
        ##########  loop for test details
        if(count($results)>0)
        {
            $test_details .= '
                <table class="table-hover table-checkable order-column full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Gender </th>
                        <th> Normal Value Range	 </th>
                        <th> Normal Value	 </th>
                        <th> Panic Value Lower	 </th>
                        <th> Panic Value Higher	 </th>
                        <th> Age From	 </th>
                        <th> Age To	 </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                foreach($results as $result){
                $test_details .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->gender_name.'</td>
                        <td>'.$result->normal_value_range.'</td>
                        <td>'.$result->normal_value_detail.'</td>
                        <td>'.$result->panic_value_lower.'</td>
                        <td>'.$result->panic_value_higher.'</td>
                        <td>'.$result->age_from_number.' '.$result->age_from_month_year_days.'</td>
                        <td>'.$result->age_to_number.' '.$result->age_to_month_year_days.'</td>
                        <td><a href="javascript:void(0)" data-id="'.$result->id.'" class="btn btn-danger btn-xs test_detail_id">
                        <i class="fa fa-trash-o "></i>
                    </a></td>
                    </tr>';
                }
                $test_details .= '
                </tbody>
            </table>';
        }
        #########   loop for lab test remarks
        if(count($remarks)>0)
        {
            $test_remarks .= '
                <table class="table-hover table-checkable order-column full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Remarks </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                foreach($remarks as $remark){
                $test_remarks .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$remark->remarks.'</td>
                        <td><a href="javascript:void(0)" data-id="'.$remark->id.'" class="btn btn-danger btn-xs test_remark_id">
                        <i class="fa fa-trash-o "></i>
                    </a></td>
                    </tr>';
                }
                $test_remarks .= '
                </tbody>
            </table>';
        }
        #########   loop for lab test services
        if(count($services)>0)
        {
            $test_services .= '
                <table class="table-hover table-checkable order-column full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Service Head </th>
                        <th> Service Master </th>
                        <th> Action </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                foreach($services as $service){
                $test_services .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.get_service_head($service->service_head_id)->name.'</td>
                        <td>'.get_service_master($service->service_master_id)->service_name.'</td>
                        <td><a href="javascript:void(0)" data-id="'.$service->id.'" class="btn btn-danger btn-xs test_service_id">
                        <i class="fa fa-trash-o "></i>
                    </a></td>
                    </tr>';
                }
                $test_services .= '
                </tbody>
            </table>';
        }
        $response = [
            'status'=>200,
            'test_details' => $test_details,
            'test_remarks' => $test_remarks,
            'test_services' => $test_services,
            'msg'=>'Data Insert Successfully.'
        ];
        return json_encode($response);
    }
    function remove_lab_test_item(Request $request)
    {
        if($post_data = $request->all())
        {
            Lab_test_detail::where(['id'=>$post_data['id']])->delete();
        }
    }
    function store_lab_test_remark(Request $request)
    {
        if($post_data = $request->all())
        {
            $response = array();
            $db = new Lab_test_remark;
            $db->test_code = $post_data['test_code'];
            $db->remarks = $post_data['test_remarks'];
            $db->center_code = Auth()->User()->center_code;
            $db->timestamp = time();
            $db->save();
            $response = [
                        'status'=>200,
                        'data' => '',
                        'msg'=>'Data Insert Successfully.'
                    ];
            return json_encode($response);
        }
    }
    function remove_lab_test_remark(Request $request)
    {
        if($post_data = $request->all())
        {
            Lab_test_remark::where(['id'=>$post_data['id']])->delete();
        }
    }
    function store_lab_test_services(Request $request)
    {
        
        if($post_data = $request->all())
        {
            $response = array();
            $db = new Lab_test_service;
            $db->test_code = $post_data['test_code'];
            $db->service_head_id = $post_data['service_head_id'];
            $db->service_master_id = $post_data['service_master_id'];
            $db->center_code = Auth()->User()->center_code;
            $db->timestamp = time();
            $db->save();
            $response = [
                        'status'=>200,
                        'data' => '',
                        'msg'=>'Data Insert Successfully.'
                    ];
            return json_encode($response);
        }
    }
    function remove_demo_test_services(Request $request)
    {
        if($post_data = $request->all())
        {
            Lab_test_service::where(['id'=>$post_data['id']])->delete();
        }
    }
    function store_lab_test_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'test_code' => 'required',
                'main_group_id' => 'required',
                'sub_group_id' => 'required',
                'test_code' => 'required',
                'test_name' => 'required',
                'lab_unit_id' => 'required',
            ]);
            $db = new Lab_test_master;
            $db->lab_main_group_id = $post_data['main_group_id'];
            $db->lab_sub_group_id = $post_data['sub_group_id'];
            $db->test_code = $post_data['test_code'];
            $db->test_name = $post_data['test_name'];
            $db->lab_unit_id = $post_data['lab_unit_id'];
            $db->lab_report_type_id = $post_data['lab_report_type_id'];
            $db->order_by_test = $post_data['order_by'];
            $db->time_duration_mint_hour = $post_data['time_duration_mint_hour'];
            $db->time_duration_number = $post_data['time_duration_number'];
            $db->interpretation = $post_data['interpretation'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name =  Auth()->User()->name;
            $db->timestamp = time();
            $db->save();
            $results = Lab_test_detail::where(['test_code'=>$post_data['test_code']])->update(['status'=>1]);
            $remarks = Lab_test_remark::where(['test_code'=>$post_data['test_code']])->update(['status'=>1]);
            $services = Lab_test_service::where(['test_code'=>$post_data['test_code']])->update(['status'=>1]);
            return redirect()->back()->with('success',"Lab Test added successfully.");
        }
    }
    ########## functions for lab right masters
    function lab_right_master(Request $request)
    {
        $page_data = array("page_title" => get_current_page_name(), "page_url" => get_current_page_url(),'store_url'=>get_role_module_action_rows('store')->route_url);
        $page_data['users'] = DB::table('users')->where('status',1)->get();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_main_group_master::whereIn('status',[1])->orderBy('id','DESC')->get();
        return view('laboratory/lab_right_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_lab_right_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'user_id' => 'required',
            ]);
            if(@$post_data['main_group_id']!='')
            {
                Lab_right_mark::where(['user_id'=>$post_data['user_id']])->delete();
                for($i=0; $i<count($post_data['main_group_id']); $i++)
                {
                    $db = new Lab_right_mark;
                    $db->lab_main_group_id = $post_data['main_group_id'][$i];
                    $db->user_id = $post_data['user_id'];
                    $db->center_code = Auth()->User()->center_code;
                    $db->timestamp = time();
                    $db->save();
                }
            }
            else
            {
                return redirect()->back()->with('error',"Main Group not Selected. Please select at least One.");
            }
            
            return redirect()->back()->with('success',"User Permission added successfully.");
        }
    }
    ########## functions for lab formula master
    function lab_formula_master(Request $request)
    {
        $page_data = array("page_title" => get_current_page_name(), "page_url" => get_current_page_url(),'store_url'=>@get_role_module_action_rows('store')->route_url);
        $page_data['test'] = Lab_test_master::where('status',1)->get();
        $page_data['operator'] = Lab_operator::where('status',1)->get();
        $results = Lab_formula_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/lab_formula_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_lab_formula_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'formula_name' => 'required',
            ]);
            $db = new Lab_formula_master;
            $db->formula_name = $post_data['formula_name'];
            $db->center_code = Auth()->User()->center_code;
            $db->user_id = Auth()->User()->id;
            $db->user_name =  Auth()->User()->name;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',"Lab Formula added successfully.");
        }
    }
    ########## functions for lab unit master
    function lab_unit_master(Request $request)
    {
        $page_data = array("page_title" => get_current_page_name(), "page_url" => get_current_page_url(),'store_url'=>@get_role_module_action_rows('store')->route_url);
        $results = Lab_unit::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/lab_unit_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_lab_unit_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'unit_name' => 'required',
            ]);
            $db = new Lab_unit;
            $db->name = $post_data['unit_name'];
            $db->center_code = Auth()->User()->center_code;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',"Lab Formula added successfully.");
        }
    }
    ########## functions for lab profile master
    function lab_profile_master(Request $request)
    {
        $page_data = array("page_title" => get_current_page_name(), "page_url" => get_current_page_url(),'store_url'=>@get_role_module_action_rows('store')->route_url);
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_profile_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/lab_profile_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_lab_profile_master(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
                'service_head_id' => 'required',
            ]);
            $db = new Lab_profile_master;
            $db->name = $post_data['name'];
            $db->service_master_id = $post_data['service_head_id'];
            $db->service_master_name = get_service_head($post_data['service_head_id'])->name;
            $db->center_code = Auth()->User()->center_code;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',"Lab Formula added successfully.");
        }
    }
}

