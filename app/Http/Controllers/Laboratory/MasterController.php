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


use App\Models\Laboratory\{
    Lab_profile_master,
    Lab_operator,
    Lab_formula_master,
    Lab_right_mark,
    labOrganism,
    labAntibiotic,
    labOrganismAntibiotic,
    LabTestMethod,
};


use DB;
use Dompdf\Dompdf;
use PDF;
use QRCode;
error_reporting(0);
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
    function update_group_master(Request $request, $id, $timestamp )
    {
        $page_data = get_current_page_data();
        $page_data['hospital_departments'] = DB::table('hospital_sub_departments')->where('status',1)->get();
        $page_data['employee_departments'] = DB::table('roles')->where('status',1)->get();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_main_group_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row'] = Lab_main_group_master::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'service_head_id' => 'required',
                'hospital_department_id' => 'required',
                'employee_department_id' => 'required',
                'name' => 'required',
            ]);
            $dbUp['service_head_id'] = $post_data['service_head_id'];
            $dbUp['hospital_department_id'] = $post_data['hospital_department_id'];
            $dbUp['employee_department_id'] = $post_data['employee_department_id'];
            $dbUp['service_head_name'] = get_service_head($post_data['service_head_id'])->name;
            $dbUp['name'] = $post_data['name'];
            $dbUp['remarks'] = $post_data['remarks'];
            $dbUp['center_code'] = Auth()->User()->center_code;
            $dbUp['user_id'] = Auth()->User()->id;
            $dbUp['user_name'] =  Auth()->User()->name;
            $dbUp['timestamp'] = time();
            Lab_main_group_master::where(['id'=>$id,'timestamp'=>$timestamp])->update($dbUp);
            return redirect('laboratory/master/main-group-master')->with('success',"Data Update successfully.");
        }
        else
        {
            return view('laboratory/main_group_master',['results'=>$results,'page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestamp]);
        }
    }
    function delete_group_master(Request $request, $id, $timestamp )
    {
        Lab_main_group_master::where(['id'=>$id,'timestamp'=>$timestamp])->update(['status'=>2]);
            return redirect('laboratory/master/main-group-master')->with('success',"Data Deleted successfully.");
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
    function update_sub_group_master(Request  $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $results = Lab_sub_group_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row']=  Lab_sub_group_master::where(['id'=>$id, 'timestamp'=>$timestamp])->first();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
                'order_by' => 'required',
            ]);
            $dbUp['name'] = $post_data['name'];
            $dbUp['order_id'] = $post_data['order_by'];
            $dbUp['remarks'] = $post_data['remarks'];
            $dbUp['center_code'] = Auth()->User()->center_code;
            $dbUp['user_id'] = Auth()->User()->id;
            $dbUp['user_name'] =  Auth()->User()->name;
            $dbUp['timestamp'] = time();
            Lab_sub_group_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update($dbUp);
            return redirect('laboratory/master/sub-group-master')->with('success',"Data Update successfully.");
        }
        else
        {
             return view('laboratory/sub_group_master',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'timestamp'=>$timestamp]);
        }
    }

    function delete_sub_group_master(Request $request, $id, $timestamp)
    {
        Lab_sub_group_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update(['status'=>2]);
        return redirect('laboratory/master/sub-group-master')->with('sucess',"Data deleted sucessfully.");

    }
    function demo_lab_test_master()
    {
        ##########  insert data in lal_test_master
        $demoTests = DB::table('demo_lab_test_masters')->get();
        $output = '
                <table class="table" bgcolor="#000000">
                    <thead>
                    <tr bgcolor="#ffffff">
                        <th>#</th>
                        <th>main group id</th>
                        <th>main group name</th>
                        <th>sub groub id</th>
                        <th>sub group bame</th>
                        <th>test code</th>
                        <th>test name</th>
                        <th>unit id</th>
                        <th>unit name</th>
                        <th>report type id</th>
                        <th>report type name</th>
                        <th>head id</th>
                        <th>head name</th>
                        <th>service id</th>
                        <th>service name</th>
                    </tr>
                    </thead>
                    <tbody>
        ';
        $i=0;
        foreach($demoTests as $demoTest)
        {
            $lab_main_group = DB::table('lab_main_group_masters')->where(['name'=>$demoTest->lab_main_group_name])->first();
            $lab_sub_group = DB::table('lab_sub_group_masters')->where(['name'=>$demoTest->lab_sub_group_name])->first();
            $lab_unit = DB::table('lab_units')->where(['name'=>$demoTest->lab_unit_name])->first();
            $lab_report_type = DB::table('lab_report_types')->where(['name'=>$demoTest->lab_report_type_name])->first();
            $lab_gender = DB::table('genders')->where(['name'=>$demoTest->gender_name])->first();
            $lab_service_head_id = DB::table('service_heads')->where(['name'=>$demoTest->service_head_name])->first();
            $lab_service_master_code = DB::table('service_masters')->where(['service_name'=>$demoTest->service_master_name])->first();
            $test = DB::table('lab_test_masters')->where(['test_name'=>$demoTest->test_name])->first();
            if($lab_main_group == true || $lab_sub_group == true || $lab_unit == true || $lab_report_type == true || $lab_service_head_id == true || $lab_service_master_code == true)
            {
                if($test==false)
                {
                    $testcode = get_today_order_id('TEST', 'lab_test_masters');
                    ##########  insert data in lab test table
                    $db = new Lab_test_master;
                    $db->lab_main_group_id = $lab_main_group->id;
                    $db->lab_main_group_name = $demoTest->lab_main_group_name;
                    $db->lab_sub_group_id = $lab_sub_group->id;
                    $db->lab_sub_group_name = $demoTest->lab_sub_group_name;
                    $db->test_code = $testcode;
                    $db->test_name = $demoTest->test_name;
                    $db->lab_unit_id = $lab_unit->id;
                    $db->lab_unit_name = $demoTest->lab_unit_name;
                    $db->lab_report_type_id = $lab_report_type->id;
                    $db->lab_report_type_name = $demoTest->lab_report_type_name;
                    $db->order_by_test = $i++;
                    $db->time_duration_mint_hour = $demoTest->time_duration_mint_hour;
                    $db->time_duration_number = $demoTest->time_duration_number;
                    $db->interpretation = $demoTest->interpretation;
                    $db->normal_value = $demoTest->normal_value;
                    $db->normal_value_detail = $demoTest->normal_value_detail;
                    $db->gender_id = $demoTest->gender_id;
                    $db->gender_name = $demoTest->name;
                    $db->panic_value_lower = $demoTest->panic_value_lower;
                    $db->panic_value_higher = $demoTest->panic_value_higher;
                    $db->age_from_number = $demoTest->age_from_number;
                    $db->age_from_month_year_days = $demoTest->age_from_month_year_days;
                    $db->age_to_number = $demoTest->age_to_number;
                    $db->age_to_month_year_days = $demoTest->age_to_month_year_days;
                    $db->service_head_id = $lab_service_head_id->id;
                    $db->service_head_name = get_service_head($lab_service_head_id->id)->name;
                    $db->service_master_code = $lab_service_master_code->sm_code;
                    $db->service_master_name = $demoTest->service_master_name;
                    $db->center_code = Auth()->User()->center_code;
                    $db->user_id = Auth()->User()->id;
                    $db->user_name =  Auth()->User()->name;
                    $db->timestamp = time();
                    $db->save();
                    ########## insert data in lab test master detail
                    $dbDtl = new Lab_test_detail;
                    $dbDtl->test_code = $testcode;
                    $dbDtl->gender_id = $lab_gender->id;
                    $dbDtl->gender_name = $demoTest->gender_name;
                    $dbDtl->normal_value_range = $demoTest->normal_value;
                    $dbDtl->normal_value_detail = $demoTest->normal_value_detail;
                    $dbDtl->panic_value_lower = $demoTest->panic_value_lower;
                    $dbDtl->panic_value_higher = $demoTest->panic_value_higher;
                    $dbDtl->age_from_number = $demoTest->age_from_number;
                    $dbDtl->age_from_month_year_days = $demoTest->age_from_month_year_days;
                    $dbDtl->age_to_number = $demoTest->age_to_number;
                    $dbDtl->age_to_month_year_days = $demoTest->age_to_month_year_days;
                    $dbDtl->center_code = Auth()->User()->center_code;
                    $dbDtl->status = 1;
                    $dbDtl->user_id = Auth()->User()->id;
                    $dbDtl->user_name =  Auth()->User()->name;
                    $dbDtl->timestamp = time();
                    $dbDtl->save();
                }
                
            }
            $output.= '

                    <tr bgcolor="#ffffff">
                        <th scope="row">1</th>
                        <td>'.$lab_main_group->id.'</td>
                        <td>'.$demoTest->lab_main_group_name.'</td>
                        <td>'.$lab_sub_group->id.'</td>
                        <td>'.$demoTest->lab_sub_group_name.'</td>
                        <td>'.$demoTest->test_code.'</td>
                        <td>'.$demoTest->test_name.'</td>
                        <th scope="col">'.$lab_unit->id.'</th>
                        <th scope="col">'.$demoTest->lab_unit_name.'</th>
                        <th scope="col">'.$lab_report_type->id.'</th>
                        <td>'.$demoTest->lab_report_type_name.'</td>
                        <td>'.$lab_service_head_id->id.'</td>
                        <td>'.$demoTest->service_head_name.'</td>
                        <th scope="col">'.$lab_service_master_code->sm_code.'</th>
                        <th scope="col">'.$demoTest->service_master_name.'</th>
                    </tr>
            ';
        }
        $output .= '
                </tbody>
            </table>
        ';
        echo $output;

        ########## insert data in lab_test_details as per lab data
        
    }
    ########## function for lab test master
    function lab_test_master()
    {
        $page_data = array("page_title" => "Lab Test Master", "page_url" => "laboratory/master/sub-group-master",'store_url'=>'laboratory/master/store-lab-test-master');
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['sub_group'] = Lab_sub_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['lab_unit'] = Lab_unit::where('status',1)->orderBy('id','DESC')->get();
        $page_data['organism'] = labOrganism::where('status',1)->orderBy('name','ASC')->get();
        $page_data['method'] = LabTestMethod::where('status',1)->orderBy('name','ASC')->get();
        $page_data['lab_report_type'] = Lab_report_type::where('status',1)->orderBy('id','DESC')->get();
        $results = Lab_test_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['test_detail'] = [];
        $page_data['test_remarks'] = [];
        $page_data['service_head'] = $this->get_service_head_for_lab();
        return view('laboratory/lab_test_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function reset_lab_test_master()
    {
        DB::table('lab_test_services')->where('status',0)->delete();
        DB::table('lab_test_remarks')->where('status',0)->delete();
        DB::table('lab_test_details')->where('status',0)->delete();
        return redirect('laboratory/master/lab-test-master');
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

    function update_lab_test_master(Request $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $page_data['main_group'] = Lab_main_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['sub_group'] = Lab_sub_group_master::where('status',1)->orderBy('id','DESC')->get();
        $page_data['lab_unit'] = Lab_unit::where('status',1)->orderBy('id','DESC')->get();
        $page_data['lab_report_type'] = Lab_report_type::where('status',1)->orderBy('id','DESC')->get();
        $page_data['organism'] = labOrganism::where('status',1)->orderBy('name','ASC')->get();
        $page_data['method'] = LabTestMethod::where('status',1)->orderBy('name','ASC')->get();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_test_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row']= Lab_test_master::where(['id'=>$id, 'timestamp'=>$timestamp])->first();
        $page_data['test_detail'] = DB::table('lab_test_details')->where(['test_code'=>$page_data['row']->test_code])->get();
        $page_data['test_remarks'] = DB::table('lab_test_remarks')->where(['test_code'=>$page_data['row']->test_code])->get();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'test_code' => 'required',
                'main_group_id' => 'required',
                // 'sub_group_id' => 'required',
                'test_code' => 'required',
                'test_name' => 'required',
                // 'lab_unit_id' => 'required',
            ]);
           
            $service_master = get_service_master($post_data['service_master_code']);
            if($service_master==true)
            {
                $service_master_code = $service_master->sm_code;
            }
            else
            {
                $service_master_code = $post_data['service_master_code'];
            }
            $dbUp['lab_main_group_id'] = $post_data['main_group_id'];
            $dbUp['lab_main_group_name'] = get_lab_main_group_by_id($post_data['main_group_id'])->name;
            $dbUp['lab_sub_group_id'] = $post_data['sub_group_id'];
            $dbUp['lab_sub_group_name']= get_lab_sub_group_by_id($post_data['sub_group_id'])->name;
            $dbUp['lab_method_id'] = $post_data['lab_method_id'];
            $dbUp['lab_method_name'] = get_lab_test_methods_by_id($post_data['lab_method_id'])->name;
            $dbUp['lab_organism_id'] = $post_data['lab_organism_id'];
            $dbUp['lab_organism_name'] = get_lab_organisms_by_id($post_data['lab_organism_id'])->name;
            $dbUp['test_name'] = $post_data['test_name'];
            $dbUp['lab_unit_id'] = $post_data['lab_unit_id'];
            $dbUp['lab_unit_name'] = get_lab_unit_by_id($post_data['lab_unit_id'])->name;
            $dbUp['lab_report_type_id'] = $post_data['lab_report_type_id'];
            $dbUp['lab_report_type_name'] = get_lab_report_types_by_id($post_data['lab_report_type_id'])->name;
            $dbUp['order_by_test'] = $post_data['order_by'];
            $dbUp['time_duration_mint_hour'] = $post_data['time_duration_mint_hour'];
            $dbUp['time_duration_number'] = $post_data['time_duration_number'];
            $dbUp['interpretation'] = $post_data['interpretation'];
            $dbUp['lab_test_memo'] = $post_data['lab_test_memo'];
            $dbUp['normal_value'] = $post_data['normal_value'];
            $dbUp['normal_value_detail'] = $post_data['normal_value_detail'];
            $dbUp['gender_id'] = $post_data['gender_id'];
            $dbUp['gender_name'] = get_gender_by_id($post_data['gender_id'])->name;
            $dbUp['panic_value_lower'] = $post_data['panic_value_lower'];
            $dbUp['panic_value_higher'] = $post_data['panic_value_higher'];
            $dbUp['age_from_number'] = $post_data['age_from_number'];
            $dbUp['age_from_month_year_days'] = $post_data['age_from_month_year_days'];
            $dbUp['age_to_number'] = $post_data['age_to_number'];
            $dbUp['age_to_month_year_days'] = $post_data['age_to_month_year_days'];
            $dbUp['service_head_id'] = $post_data['service_head_id'];
            $dbUp['service_head_name'] = get_service_head($post_data['service_head_id'])->name;
            $dbUp['service_master_code'] = $service_master_code;
            $dbUp['service_master_name'] = get_service_master_code($service_master_code)->service_name;
            $results = Lab_test_detail::where(['test_code'=>$page_data['row']->test_code])->update(['status'=>1]);
            $remarks = Lab_test_remark::where(['test_code'=>$page_data['row']->test_code])->update(['status'=>1]);
            $services = Lab_test_service::where(['test_code'=>$page_data['row']->test_code])->update(['status'=>1]);
            Lab_test_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update($dbUp);
            return redirect('laboratory/master/lab-test-master')->with('success',"Data Update successfully.");
        }
        else
        {
            return view('laboratory/lab_test_master',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'timestamp'=>$timestamp]);
        }
    }

    function delete_lab_test_master(Request $request, $id, $timestamp)
    {
        Lab_test_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update(['status'=>2]);
        return redirect('laboratory/master/lab-test-master')->with('sucess',"Data deleted sucessfully.");

    }
    function show_demo_test_details(Request $request)
    {
        $data = $request->all();
        $test_details = '';
        $test_remarks = '';
        $test_services = '';
        $results = Lab_test_detail::where(['status'=>0])->get();
        $remarks = Lab_test_remark::where(['status'=>0])->get();
        $services = Lab_test_service::where(['test_code'=>$data['testCode']])->whereIn('status',[0,1])->get();
        ##########  loop for test details
        if(count($results)>0)
        {
            $test_details .= '
                <table class="table table-striped table-hover full-width">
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
                            <td>'.get_gender_by_id($result->gender_name)->name.'</td>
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
                <table class="table table-striped table-hover full-width"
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
                        <th nowrap> Sr No	 </th>
                        <th nowrap> Service Head </th>
                        <th nowrap> Service Master </th>
                        <th nowrap> Action </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                foreach($services as $service){
                $test_services .= '
                    <tr class="odd gradeX">
                        <td nowrap>'.$i++.'</td>
                        <td nowrap>'.get_service_head($service->service_head_id)->name.'</td>
                        <td nowrap>'.get_service_master_code($service->service_master_id)->service_name.'</td>
                        <td nowrap><a href="javascript:void(0)" data-id="'.$service->id.'" class="btn btn-danger btn-xs test_service_id">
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
            
            $serviceMaster = get_service_master($post_data['service_master_id']);
            if($serviceMaster)
            {
                $serviceMasterCode = $serviceMaster->sm_code;
            }
            else
            {
                $serviceMasterCode = $post_data['service_master_id'];
            }
            $row = Lab_test_service::where(['test_code'=>$post_data['test_code'],'service_master_id'=>$serviceMasterCode])->first();
            if($row==false)
            {
                $db = new Lab_test_service;
                $db->test_code = $post_data['test_code'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $serviceMasterCode;
                $db->center_code = Auth()->User()->center_code;
                $db->timestamp = time();
                $db->save();
                $response = [
                            'status'=>200,
                            'data' => '',
                            'msg'=>'Data Insert Successfully.'
                        ];
            }
            else
            {
                $response = [
                    'status'=>201,
                    'data' => '',
                    'msg'=>'Service Master Already Exist.'
                ];
            }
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
            $services = Lab_test_service::where(['test_code'=>$post_data['test_code'],'status'=>0])->get();
            if(count($services)>0)
            {
                $validated = $request->validate([
                    'test_code' => 'required',
                    'main_group_id' => 'required',
                    // 'sub_group_id' => 'required',
                    'test_code' => 'required',
                    'test_name' => 'required',
                    // 'lab_unit_id' => 'required',
                    'lab_report_type_id' =>'required',
                    'order_by' =>'required',
                    // 'time_duration_mint_hour' =>'required',
                    // 'time_duration_number' =>'required',
                    // 'interpretation' =>'required',
                    // 'normal_value' =>'required',
                    // 'normal_value_detail' =>'required',
                    // 'gender_id' =>'required',
                    // 'panic_value_lower' =>'required',
                    // 'panic_value_higher' =>'required',
                    // 'age_from_number' =>'required',
                    // 'age_from_month_year_days' =>'required',
                    // 'age_to_number' =>'required',
                    // 'age_to_month_year_days' =>'required',
                    // 'service_head_id' =>'required',
                    // 'service_master_code' =>'required',
                ]);
                $db = new Lab_test_master;
                $db->lab_main_group_id = $post_data['main_group_id'];
                $db->lab_main_group_name = get_lab_main_group_by_id($post_data['main_group_id'])->name;
                $db->lab_sub_group_id = $post_data['sub_group_id'];
                $db->lab_sub_group_name = get_lab_sub_group_by_id($post_data['sub_group_id'])->name;
                $db->lab_method_id = $post_data['lab_method_id'];
                $db->lab_method_name = get_lab_test_methods_by_id($post_data['lab_method_id'])->name;
                $db->lab_organism_id = $post_data['lab_organism_id'];
                $db->lab_organism_name = get_lab_organisms_by_id($post_data['lab_organism_id'])->name;
                $db->test_code = $post_data['test_code'];
                $db->test_name = $post_data['test_name'];
                $db->lab_unit_id = $post_data['lab_unit_id'];
                $db->lab_unit_name = get_lab_unit_by_id($post_data['lab_unit_id'])->name;
                $db->lab_report_type_id = $post_data['lab_report_type_id'];
                $db->lab_report_type_name = get_lab_report_types_by_id($post_data['lab_report_type_id'])->name;
                $db->order_by_test = $post_data['order_by'];
                $db->time_duration_mint_hour = $post_data['time_duration_mint_hour'];
                $db->time_duration_number = $post_data['time_duration_number'];
                $db->interpretation = $post_data['interpretation'];
                $db->lab_test_memo = $post_data['lab_test_memo'];
                $db->normal_value = $post_data['normal_value'];
                $db->normal_value_detail = $post_data['normal_value_detail'];
                $db->gender_id = $post_data['gender_id'];
                $db->gender_name = get_gender_by_id($post_data['gender_id'])->name;
                $db->panic_value_lower = $post_data['panic_value_lower'];
                $db->panic_value_higher = $post_data['panic_value_higher'];
                $db->age_from_number = $post_data['age_from_number'];
                $db->age_from_month_year_days = $post_data['age_from_month_year_days'];
                $db->age_to_number = $post_data['age_to_number'];
                $db->age_to_month_year_days = $post_data['age_to_month_year_days'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_head_name = get_service_head($post_data['service_head_id'])->name;
                $db->service_master_code = $post_data['service_master_code'];
                $db->service_master_name = get_service_master_code($post_data['service_master_code'])->service_name;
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
            else
            {
                return redirect()->back()->with('error',"Service Not added Yet");
            }
        }
    }
    function update_lab_memo_by_code_id(Request $request)
    {
        $post_data = $request->all();
        if($memo_session_code = $request->session()->get('memo_session_code'))
        {
            $memo_session_code = $request->session()->get('memo_session_code');
        }
        else
        {
            $memo_session_code = $request->session()->put('memo_session_code', mt_rand(00000000,99999999));
            $memo_session_code = $request->session()->get('memo_session_code');
        }
        $qry = DB::table('lab_memo_sessions')->where(['session_code'=>$memo_session_code,'test_code'=>$post_data['testCode'],'service_master_code'=>$post_data['service_master_code']])->first();
       
        //  dd($post_data);
        
        if($qry==false)
        {
            $ins['session_code'] = $memo_session_code;
            $ins['test_id'] = $post_data['testID'];
            $ins['test_code'] = $post_data['testCode'];
            $ins['service_master_code'] = $post_data['service_master_code'];
            $ins['testMemo'] = $post_data['testMemo'];
            DB::table('lab_memo_sessions')->insert($ins);

        }
        else
        {
            $ins['test_id'] = $post_data['testID'];
            $ins['test_code'] = $post_data['testCode'];
            $ins['service_master_code'] = $post_data['service_master_code'];
            $ins['testMemo'] = $post_data['testMemo'];
            DB::table('lab_memo_sessions')->where(['session_code'=>$memo_session_code,'test_code'=>$post_data['testCode'],'service_master_code'=>$post_data['service_master_code']])->update($ins);
        }
        return redirect()->back()->with('success',"Memo Update Successfully.");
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

    function delete_lab_formula_master(Request $request, $id, $timestamp)
    {
        Lab_formula_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update(['status'=> 2]);
        return redirect('laboratory/master/lab-formula-master')->with('success',"Data deleted successfully.");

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

    function update_lab_unit_master(Request $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $results = lab_unit::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row']= lab_unit::where(['id'=>$id, 'timestamp'=>$timestamp])->first();
        if($post_data = $request->all())
            {
                $validated = $request->validate([
                    'unit_name' => 'required',
                ]);
                $dbUp['name'] = $post_data['unit_name'];
                $dbUp['center_code'] = Auth()->User()->center_code;
                $dbUp['timestamp'] = time();
                Lab_unit::where(['id'=>$id, 'timestamp'=>$timestamp])->update($dbUp);
                return redirect('laboratory/master/lab-unit-master')->with('Success'," Data Updated successfully." );
            }
        else
        {
            return view('laboratory/lab_unit_master',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'timestamp'=>$timestamp]);
        }
    } 

    function delete_lab_unit_master(Request $request, $id, $timestamp)
    {
        Lab_unit::where(['id'=>$id, 'timestamp'=>$timestamp])->update(['status'=>2]);
        return redirect('laboratory/master/lab-unit-master')->with('success',"Data Deleted successfully.");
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

    function update_lab_profile_master(Request $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $page_data['service_head'] = $this->get_service_head_for_lab();
        $results = Lab_profile_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row']= Lab_profile_master::where(['id'=>$id, 'timestamp'=>$timestamp])->first();
        //dd($page_data['row']);
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
                'service_head_id' => 'required',
            ]);
            $dbUp['name'] = $post_data['name'];
            $dbUp['service_master_id'] = $post_data['service_head_id'];
            $dbUp['service_master_name'] = get_service_head($post_data['service_head_id'])->name;
            $dbUp['center_code'] = Auth()->User()->center_code;
            $dbUp['timestamp'] = time();
            Lab_profile_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update($dbUp);
            return redirect('laboratory/master/lab-profile-master')->with('Success'," Data Updated successfully." );        
        }
            else
            {
                return view('laboratory/lab_profile_master',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'timestamp'=>$timestamp]);

            }
    }

    function delete_lab_profile_master(Request $request, $id, $timestamp)
    {
        Lab_profile_master::where(['id'=>$id, 'timestamp'=>$timestamp])->update(['status'=>2]);
        return redirect('laboratory/master/lab-profile-master')->with('success',"Data deleted Successfully.");
    }
    ##########  function for manage organism
    function manage_organism(Request $request)
    {
        $page_data = get_current_page_data();
        $results = labOrganism::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('laboratory/manage_organism',['results'=>$results,'page_data'=>$page_data]);
    }  
    function store_lab_organism(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $db = new labOrganism;
            $db->code = get_last_row_increment_number('LAB','lab_organisms');
            $db->name = strtoupper($post_data['name']);
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamp = time();
            $db->save();
            return redirect()->back()->with('success',"Lab Organism Added Successfully.");
        }
    }

    function update_lab_organism(Request $request, $id, $time_stamp)
    {
        $page_data = get_current_page_data();
        $results = labOrganism::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row']= labOrganism::where(['id'=>$id, 'time_stamp'=>$time_stamp])->first();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $dbUp['name'] = strtoupper($post_data['name']);
            labOrganism::where(['id'=>$id, 'time_stamp'=>$time_stamp])->update($dbUp);
            return redirect('laboratory/master/manage-organism')->with('success'," Data Updated Successfully.");        
        }
            else
            {
                return view('laboratory/manage_organism',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'time_stamp'=>$time_stamp]);

            }
    }
    function delete_lab_organism(Request $request, $id, $time_stamp)
    {
        labOrganism::where(['id'=>$id, 'time_stamp'=>$time_stamp])->update(['status'=>2]);
        return redirect('laboratory/master/manage-organism')->with('success',"Data deleted Successfully.");
    }
    function organism_antibiotic(Request $request, $id, $time_stamp)
    {
        $page_data = get_current_page_data();
        $page_data['row']= labOrganism::where(['id'=>$id, 'time_stamp'=>$time_stamp])->first();
         $page_data['antibiotic'] = labAntibiotic::whereIn('status',[0,1])->orderBy('id','DESC')->get();
         $results = labOrganismAntibiotic::where(['lab_organism_id'=>$id])->orderBy('lab_antibiotic_name')->get();
        return view('laboratory/manage_organism_antibiotic',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'time_stamp'=>$time_stamp]);
    }
    function store_organism_antibiotic(Request $request, $id, $time_stamp)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'antibiotic_id' => 'required',
            ]);
            $row = labOrganismAntibiotic::where(['lab_organism_id'=>$id,'lab_antibiotic_id'=>$post_data['antibiotic_id']])->first();
            if($row)
            {
                return redirect()->back()->with('error',"Already Exist.");
            }
            else
            {
                $db = new labOrganismAntibiotic;
                $db->order_by_no = $post_data['order_by_number'];
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->time_stamp = time();
                $db->lab_organism_id = $id;
                $db->lab_organism_name = get_lab_organisms_by_id($id)->name;
                $db->lab_antibiotic_id = $post_data['antibiotic_id'];
                $db->lab_antibiotic_name = get_lab_antibiotic_by_id($post_data['antibiotic_id'])->name;
                $db->save();
                return redirect()->back()->with('success',"Lab Antibiotic Added Successfully.");
            }
                    
        }
    }
    function update_organism_antibiotic(Request $request, $id, $time_stamp, $newId)
    {
        $page_data = get_current_page_data();
        $page_data['antibiotic'] = labAntibiotic::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        $page_data['row'] = labOrganismAntibiotic::where(['id'=>$newId])->first();
        $results = labOrganismAntibiotic::where(['lab_organism_id'=>$id])->orderBy('lab_antibiotic_name')->get();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'antibiotic_id' => 'required',
                'order_by_number' => 'required',
            ]);
            $dbUp['order_by_no'] = $post_data['order_by_number'];
            $dbUp['lab_antibiotic_id'] = $post_data['antibiotic_id'];
            $dbUp['lab_antibiotic_name'] = get_lab_antibiotic_by_id($post_data['antibiotic_id'])->name;
            labOrganismAntibiotic::where(['id'=>$newId])->update($dbUp);
            return redirect('laboratory/master/'.$id.'/organism-antibiotic/'.$time_stamp)->with('success'," Data Updated Successfully.");          
        }
        else
        {
            return view('laboratory/manage_organism_antibiotic',['results'=>$results,'page_data'=>$page_data, 'id'=>$id, 'time_stamp'=>$time_stamp,'newId'=>$newId]);

        }
    }
    function delete_organism_antibiotic(Request $request, $id, $time_stamp,$newId)
    {
        labOrganismAntibiotic::where(['id'=>$newId])->delete();
        return redirect('laboratory/master/'.$id.'/organism-antibiotic/'.$time_stamp)->with('success'," Data Deleted Successfully.");
    }
    function store_antibiotic(Request $request, $id, $time_stamp)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $db = new labAntibiotic;
            $db->code = get_last_row_increment_number('LAB','lab_antibiotics');
            $db->method = strtoupper($post_data['method']);
            $db->name = strtoupper($post_data['name']);
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamp = time();
            $db->save();
            return redirect()->back()->with('success',"Lab Antibiotic Added Successfully.");        
        }
    }
    function store_method(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'name' => 'required',
            ]);
            $db = new LabTestMethod;
            $db->code = get_last_row_increment_number('LAB','lab_test_methods');
            $db->name = strtoupper($post_data['name']);
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamp = time();
            $db->save();
            return redirect()->back()->with('success',"New Method Added Successfully.");        
        }
    }
 }