<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;

use App\Models\{
    User,
    Role_module,
    Role,
    User_role_management,
    Hospital_discount_approval,
    HospitalReceiptCancel
    
};
use Illuminate\Support\Facades\Hash;
use App\Models\OPD\OPD_Refund;
use App\Models\Admin\{
    Admin_refund_approval,
    Hospital_pharmacy_discount_approval,
    Admin_discount_approval,
    User_role,
    User_role_permission,
    AdminManagePhISDepartmentIssueScheme,
    AdminManagePharmacySaleCounterStatus,
};
use App\Models\OPD\OPD_Service;
use App\Models\OPD\OPD_Service_cart;
use App\Models\Pharmacy\Ph_intra_store;
use App\Models\Pharmacy\Ph_intra_store_user_wise;
use App\Models\Pharmacy\Ph_intra_store_issue_to_patient_cart;
use App\Models\HR_Payroll\Hospital_sub_department;
use App\Models\Hospital\Hospital_user_wise_department;
use App\Models\IPD\{
    IPD_Consultation,
    IPD_service_cart,
    IPD_transaction,
    IpdTpaPacakageCart
};
use App\Models\OPD\OPD_Consultation;

class TransactionController extends Controller
{
    public $response = array();
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->parameters = array('id'=>'','timestamp'=>'');
        $this->hospital_controller = new HospitalController;
    }
    function role_define_master(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['user_roles'] = User_role::groupBy('name')->get();
        $page_data['roles'] = Role::get();
        return view('admin/transaction/role_define_master',['page_data'=>$page_data]);
    }
    function store_role_define_master(Request $request)
    {
        $data = $request->post();
        $role_code = time();
        $result_row = User_role::where(['name'=>strtoupper($data['role_name'])])->first();
        if($result_row)
        {
            return redirect()->back()->with('error','This role Already Inserted.');
        }
        else
        {

            if(@$data['role_id']!='')
            {
                DB::transaction(function () use ($request, $role_code) {
                    $data = $request->post();
                    ##########  use for loop to get all selected roles rows
                    for($r=0; $r<count($data['role_id']); $r++)
                    {
                        ##########  check role is valid or not if valid then check role modules
                        $role = Role::where('id',$data['role_id'][$r])->first();
                        if($role)
                        {
                            ##########  insert role in user role table
                            $ins_r = new User_role;
                            $ins_r->name = strtoupper($data['role_name']);
                            $ins_r->code = $role_code;
                            $ins_r->role_id = $role->id;
                            $ins_r->role_name = $role->name;
                            $ins_r->created_by_id = Auth()->User()->id;
                            $ins_r->created_by_name = Auth()->User()->name;
                            $ins_r->center_code = Auth()->User()->center_code;
                            $ins_r->time_stamps = time();
                            $ins_r->status = 1;
                            $ins_r->save();
                            ##########  check role module is check or not
                            if(@$data['role_modules']!='')
                            {
                                ##########  if role moudle is not empty,for loop to get all selected role modules
                                for($rm=0; $rm<count($data['role_modules']); $rm++)
                                {
                                    ##########  check is role module is valid or not.
                                    $role_module = Role_module::where(['id'=>$data['role_modules'][$rm],'role_id'=>$role->id])->first();
                                    if($role_module)
                                    {
                                        ##########  insert data in user role with role module
                                        $ins_rm = new User_role;
                                        $ins_rm->name = strtoupper($data['role_name']);
                                        $ins_rm->code = $role_code;
                                        $ins_rm->role_id = $role->id;
                                        $ins_rm->role_name = $role->name;
                                        $ins_rm->role_module_id = $role_module->id;
                                        $ins_rm->role_module_name = $role_module->name;
                                        $ins_rm->created_by_id = Auth()->User()->id;
                                        $ins_rm->created_by_name = Auth()->User()->name;
                                        $ins_rm->center_code = Auth()->User()->center_code;
                                        $ins_rm->time_stamps = time();
                                        $ins_rm->status = 1;
                                        $ins_rm->save();
                                        ##########  check child role module is check or not
                                        if(@$data['child_role_modules']!='')
                                        {
                                            ##########  use for loop to get all selected child role modules
                                            for($crm=0; $crm<count($data['child_role_modules']); $crm++)
                                            {
                                                $child_role_module = Role_module::where(['id'=>$data['child_role_modules'][$crm],'parent_id'=>$role_module->id])->first();
                                                if($child_role_module)
                                                {
                                                    ##########  insert data in user role with child role module
                                                    $ins_rm = new User_role;
                                                    $ins_rm->name = strtoupper($data['role_name']);
                                                    $ins_rm->code = $role_code;
                                                    $ins_rm->role_id = $role->id;
                                                    $ins_rm->role_name = $role->name;
                                                    $ins_rm->role_module_id = $child_role_module->id;
                                                    $ins_rm->role_module_name = $child_role_module->name;
                                                    $ins_rm->created_by_id = Auth()->User()->id;
                                                    $ins_rm->created_by_name = Auth()->User()->name;
                                                    $ins_rm->center_code = Auth()->User()->center_code;
                                                    $ins_rm->time_stamps = time();
                                                    $ins_rm->status = 1;
                                                    $ins_rm->save();
                                                    ##########  check sub child role module is check or not
                                                    if(@$data['sub_child_role_module']!='')
                                                    {
                                                        ##########  use for loop to get all selected sub child role modules
                                                        for($scrm=0; $scrm<count($data['sub_child_role_module']); $scrm++)
                                                        {
                                                            $sub_child_role_module = Role_module::where(['id'=>$data['sub_child_role_module'][$scrm],'parent_id'=>$child_role_module->id])->first();
                                                            if($sub_child_role_module)
                                                            {
                                                                ##########  insert data in user role with child role module
                                                                $ins_rm = new User_role;
                                                                $ins_rm->name = strtoupper($data['role_name']);
                                                                $ins_rm->code = $role_code;
                                                                $ins_rm->role_id = $role->id;
                                                                $ins_rm->role_name = $role->name;
                                                                $ins_rm->role_module_id = $sub_child_role_module->id;
                                                                $ins_rm->role_module_name = $child_role_module->name;
                                                                $ins_rm->created_by_id = Auth()->User()->id;
                                                                $ins_rm->created_by_name = Auth()->User()->name;
                                                                $ins_rm->center_code = Auth()->User()->center_code;
                                                                $ins_rm->time_stamps = time();
                                                                $ins_rm->status = 1;
                                                                $ins_rm->save();
                                                                if(@$data['sub_sub_child_role_module']!='')
                                                                {
                                                                    ##########  use for loop to get all selected sub child role modules
                                                                    for($sscrm=0; $sscrm<count($data['sub_sub_child_role_module']); $sscrm++)
                                                                    {
                                                                        $sub_sub_child_role_module = Role_module::where(['id'=>$data['sub_sub_child_role_module'][$sscrm],'parent_id'=>$sub_child_role_module->id])->first();
                                                                        if($sub_sub_child_role_module)
                                                                        {
                                                                            ##########  insert data in user role with child role module
                                                                            $ins_rm = new User_role;
                                                                            $ins_rm->name = strtoupper($data['role_name']);
                                                                            $ins_rm->code = $role_code;
                                                                            $ins_rm->role_id = $role->id;
                                                                            $ins_rm->role_name = $role->name;
                                                                            $ins_rm->role_module_id = $sub_sub_child_role_module->id;
                                                                            $ins_rm->role_module_name = $sub_sub_child_role_module->name;
                                                                            $ins_rm->created_by_id = Auth()->User()->id;
                                                                            $ins_rm->created_by_name = Auth()->User()->name;
                                                                            $ins_rm->center_code = Auth()->User()->center_code;
                                                                            $ins_rm->time_stamps = time();
                                                                            $ins_rm->status = 1;
                                                                            $ins_rm->save();
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }  
                        }
                    }
                });
                return redirect()->back()->with('success','Data inserted Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','No Data inserted!!!.');
            }
        }        
    }

    public function new_store_role_define_master(Request $request)
    {
        $data = $request->all();

        if (empty($data['role_name'])) {
            return redirect()->back()->with('error', 'Role name is required.');
        }
        if (empty($data['role_id'] ?? [])) {
            return redirect()->back()->with('error', 'Please select at least one role.');
        }

        $roleName = strtoupper(trim($data['role_name']));
        $roleCode = time() . rand(100, 999);
        $user     = Auth()->User();

        // Prevent duplicate role name
        if (DB::table('user_roles')->where('name', $roleName)->exists()) {
            return redirect()->back()->with('error', 'This role already inserted.');
        }

        $insertBatch = [];

        foreach ($data['role_id'] as $roleId) {
            $role = DB::table('roles')->where('id', $roleId)->first();
            if (!$role) continue;

            // 1. Insert main role (without module fields)
            $insertBatch[] = [
                'name'              => $roleName,
                'code'              => $roleCode,
                'role_id'           => $role->id,
                'role_name'         => $role->name,
                'role_module_id'    => null,
                'role_module_name'  => null,
                'created_by_id'     => $user->id,
                'created_by_name'   => $user->name,
                'center_code'       => $user->center_code ?? null,
                'time_stamps'       => time(),
                'status'            => 1,
                'created_at'        => now(),
                'updated_at'        => now(),
            ];

            // Collect all selected module IDs from all levels
            $moduleIds = [];

            if (!empty($data['role_modules']))          $moduleIds = array_merge($moduleIds, $data['role_modules']);
            if (!empty($data['child_role_modules']))    $moduleIds = array_merge($moduleIds, $data['child_role_modules']);
            if (!empty($data['sub_child_role_module'])) $moduleIds = array_merge($moduleIds, $data['sub_child_role_module']);
            if (!empty($data['sub_sub_child_role_module'])) $moduleIds = array_merge($moduleIds, $data['sub_sub_child_role_module']);

            $moduleIds = array_unique($moduleIds);
            if (empty($moduleIds)) continue;

            // Fetch valid modules in one query
            $modules = DB::table('role_modules')
                ->whereIn('id', $moduleIds)
                ->where('role_id', $role->id)
                ->get()
                ->keyBy('id');

            foreach ($moduleIds as $moduleId) {
                if (!$modules->has($moduleId)) continue;

                $module = $modules[$moduleId];

                $insertBatch[] = [
                    'name'               => $roleName,
                    'code'               => $roleCode,
                    'role_id'            => $role->id,
                    'role_name'          => $role->name,
                    'role_module_id'     => $module->id,
                    'role_module_name'   => $module->name,
                    'created_by_id'      => $user->id,
                    'created_by_name'    => $user->name,
                    'center_code'        => $user->center_code ?? null,
                    'time_stamps'        => time(),
                    'status'             => 1,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ];
            }
        }

        // Insert all at once — super fast & safe
        if (!empty($insertBatch)) {
            DB::transaction(function () use ($insertBatch) {
                DB::table('user_roles')->insert($insertBatch);
            });
        }

        return redirect()->back()->with('success', 'Role defined successfully!');
    }
    function edit_role_define_master(Request $request,$code)
    {
        $page_data = get_current_page_data();
        if($data = $request->post())
        {
            $result_row = User_role::where(['code'=>$code])->first();
            if($result_row==false)
            {
                return redirect()->back()->with('error','This role Already Inserted.');
            }
            else
            {
                
                
                if(@$data['role_id']!='')
                {
                    DB::transaction(function () use ($request, $code) {
                        ##########  delete all old user role data as per code 
                        User_role::where('code',$code)->delete();
                        $data = $request->post();
                        $role_code = $code;
                        ##########  use for loop to get all selected roles rows
                        for($r=0; $r<count($data['role_id']); $r++)
                        {
                            ##########  check role is valid or not if valid then check role modules
                            $role = Role::where('id',$data['role_id'][$r])->first();
                            if($role)
                            {
                                ##########  insert role in user role table
                                $ins_r = new User_role;
                                $ins_r->name = strtoupper($data['role_name']);
                                $ins_r->code = $role_code;
                                $ins_r->role_id = $role->id;
                                $ins_r->role_name = $role->name;
                                $ins_r->created_by_id = Auth()->User()->id;
                                $ins_r->created_by_name = Auth()->User()->name;
                                $ins_r->center_code = Auth()->User()->center_code;
                                $ins_r->time_stamps = time();
                                $ins_r->status = 1;
                                $ins_r->save();
                                ##########  check role module is check or not
                                if(@$data['role_modules']!='')
                                {
                                    ##########  if role moudle is not empty,for loop to get all selected role modules
                                    for($rm=0; $rm<count($data['role_modules']); $rm++)
                                    {
                                        ##########  check is role module is valid or not.
                                        $role_module = Role_module::where(['id'=>$data['role_modules'][$rm],'role_id'=>$role->id])->first();
                                        if($role_module)
                                        {
                                            ##########  insert data in user role with role module
                                            $ins_rm = new User_role;
                                            $ins_rm->name = strtoupper($data['role_name']);
                                            $ins_rm->code = $role_code;
                                            $ins_rm->role_id = $role->id;
                                            $ins_rm->role_name = $role->name;
                                            $ins_rm->role_module_id = $role_module->id;
                                            $ins_rm->role_module_name = $role_module->name;
                                            $ins_rm->created_by_id = Auth()->User()->id;
                                            $ins_rm->created_by_name = Auth()->User()->name;
                                            $ins_rm->center_code = Auth()->User()->center_code;
                                            $ins_rm->time_stamps = time();
                                            $ins_rm->status = 1;
                                            $ins_rm->save();
                                            ##########  check child role module is check or not
                                            if(@$data['child_role_modules']!='')
                                            {
                                                ##########  use for loop to get all selected child role modules
                                                for($crm=0; $crm<count($data['child_role_modules']); $crm++)
                                                {
                                                    $child_role_module = Role_module::where(['id'=>$data['child_role_modules'][$crm],'parent_id'=>$role_module->id])->first();
                                                    if($child_role_module)
                                                    {
                                                        ##########  insert data in user role with child role module
                                                        $ins_rm = new User_role;
                                                        $ins_rm->name = strtoupper($data['role_name']);
                                                        $ins_rm->code = $role_code;
                                                        $ins_rm->role_id = $role->id;
                                                        $ins_rm->role_name = $role->name;
                                                        $ins_rm->role_module_id = $child_role_module->id;
                                                        $ins_rm->role_module_name = $child_role_module->name;
                                                        $ins_rm->created_by_id = Auth()->User()->id;
                                                        $ins_rm->created_by_name = Auth()->User()->name;
                                                        $ins_rm->center_code = Auth()->User()->center_code;
                                                        $ins_rm->time_stamps = time();
                                                        $ins_rm->status = 1;
                                                        $ins_rm->save();
                                                        ##########  check sub child role module is check or not
                                                        if(@$data['sub_child_role_module']!='')
                                                        {
                                                            ##########  use for loop to get all selected sub child role modules
                                                            for($scrm=0; $scrm<count($data['sub_child_role_module']); $scrm++)
                                                            {
                                                                $sub_child_role_module = Role_module::where(['id'=>$data['sub_child_role_module'][$scrm],'parent_id'=>$child_role_module->id])->first();
                                                                if($sub_child_role_module)
                                                                {
                                                                    ##########  insert data in user role with child role module
                                                                    $ins_rm = new User_role;
                                                                    $ins_rm->name = strtoupper($data['role_name']);
                                                                    $ins_rm->code = $role_code;
                                                                    $ins_rm->role_id = $role->id;
                                                                    $ins_rm->role_name = $role->name;
                                                                    $ins_rm->role_module_id = $sub_child_role_module->id;
                                                                    $ins_rm->role_module_name = $child_role_module->name;
                                                                    $ins_rm->created_by_id = Auth()->User()->id;
                                                                    $ins_rm->created_by_name = Auth()->User()->name;
                                                                    $ins_rm->center_code = Auth()->User()->center_code;
                                                                    $ins_rm->time_stamps = time();
                                                                    $ins_rm->status = 1;
                                                                    $ins_rm->save();
                                                                    if(@$data['sub_sub_child_role_module']!='')
                                                                    {
                                                                        ##########  use for loop to get all selected sub child role modules
                                                                        for($sscrm=0; $sscrm<count($data['sub_sub_child_role_module']); $sscrm++)
                                                                        {
                                                                            $sub_sub_child_role_module = Role_module::where(['id'=>$data['sub_sub_child_role_module'][$sscrm],'parent_id'=>$sub_child_role_module->id])->first();
                                                                            if($sub_sub_child_role_module)
                                                                            {
                                                                                ##########  insert data in user role with child role module
                                                                                $ins_rm = new User_role;
                                                                                $ins_rm->name = strtoupper($data['role_name']);
                                                                                $ins_rm->code = $role_code;
                                                                                $ins_rm->role_id = $role->id;
                                                                                $ins_rm->role_name = $role->name;
                                                                                $ins_rm->role_module_id = $sub_sub_child_role_module->id;
                                                                                $ins_rm->role_module_name = $sub_sub_child_role_module->name;
                                                                                $ins_rm->created_by_id = Auth()->User()->id;
                                                                                $ins_rm->created_by_name = Auth()->User()->name;
                                                                                $ins_rm->center_code = Auth()->User()->center_code;
                                                                                $ins_rm->time_stamps = time();
                                                                                $ins_rm->status = 1;
                                                                                $ins_rm->save();
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }  
                            }
                        }
                    });
                    // dd($post_data);
                    return redirect('admin/transaction/role-define-master')->with('success','Data Updated Successfully.');
                }
                else
                {
                    return redirect()->back()->with('error','No Data Updated!!!.');
                }
            }
        }
        else
        {
            $page_data = array("page_title" => "Login Creation", "page_url" => "admin/transaction/login-creation",'store_url'=>'admin/transaction/store-login-creation');
            $page_data['user_roles'] = User_role::groupBy('name')->get();
            $page_data['roles'] = Role::get();
            $page_data['user_role'] = User_role::where(['code'=>$code])->first();
            return view('admin/transaction/role_define_master',['page_data'=>$page_data,'code'=>$code]);
        }
    }
    public function new_edit_role_define_master(Request $request, $code)
    {
        $data = $request->all();

        // If it's a POST request (form submit)
        if ($request->isMethod('post')) {

            if (empty($data['role_name'])) {
                return redirect()->back()->with('error', 'Role name is required.');
            }
            if (empty($data['role_id'] ?? [])) {
                return redirect()->back()->with('error', 'Please select at least one role.');
            }

            $roleName = strtoupper(trim($data['role_name']));
            $user     = Auth()->User();

            // Optional: Prevent changing name if already used by another role (except current)
            $exists = DB::table('user_roles')
                ->where('name', $roleName)
                ->where('code', '!=', $code)
                ->exists();

            if ($exists) {
                return redirect()->back()->with('error', 'This role name is already used by another role.');
            }

            $insertBatch = [];

            DB::transaction(function () use ($data, $code, $roleName, $user, &$insertBatch) {

                // Step 1: Delete all old permissions for this code
                DB::table('user_roles')->where('code', $code)->delete();

                // Step 2: Re-insert all selected roles & modules
                foreach ($data['role_id'] as $roleId) {
                    $role = DB::table('roles')->find($roleId);
                    if (!$role) continue;

                    // Insert main role access
                    $insertBatch[] = [
                        'name'              => $roleName,
                        'code'              => $code,
                        'role_id'           => $role->id,
                        'role_name'         => $role->name,
                        'role_module_id'    => null,
                        'role_module_name'  => null,
                        'created_by_id'     => $user->id,
                        'created_by_name'   => $user->name,
                        'center_code'       => $user->center_code ?? null,
                        'time_stamps'       => time(),
                        'status'            => 1,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];

                    // Collect ALL selected module IDs from all levels
                    $moduleIds = [];

                    if (!empty($data['role_modules']))          $moduleIds = array_merge($moduleIds, $data['role_modules']);
                    if (!empty($data['child_role_modules']))    $moduleIds = array_merge($moduleIds, $data['child_role_modules']);
                    if (!empty($data['sub_child_role_module'])) $moduleIds = array_merge($moduleIds, $data['sub_child_role_module']);
                    if (!empty($data['sub_sub_child_role_module'])) $moduleIds = array_merge($moduleIds, $data['sub_sub_child_role_module']);

                    $moduleIds = array_unique($moduleIds);
                    if (empty($moduleIds)) continue;

                    // Get valid modules under this role only
                    $modules = DB::table('role_modules')
                        ->whereIn('id', $moduleIds)
                        ->where('role_id', $role->id)
                        ->get()
                        ->keyBy('id');

                    foreach ($moduleIds as $moduleId) {
                        if (!$modules->has($moduleId)) continue;

                        $module = $modules[$moduleId];

                        $insertBatch[] = [
                            'name'               => $roleName,
                            'code'               => $code,
                            'role_id'            => $role->id,
                            'role_name'          => $role->name,
                            'role_module_id'     => $module->id,
                            'role_module_name'   => $module->name,
                            'created_by_id'      => $user->id,
                            'created_by_name'    => $user->name,
                            'center_code'        => $user->center_code ?? null,
                            'time_stamps'        => time(),
                            'status'             => 1,
                            'created_at'         => now(),
                            'updated_at'         => now(),
                        ];
                    }
                }

                // Bulk insert all new permissions — super fast!
                if (!empty($insertBatch)) {
                    DB::table('user_roles')->insert($insertBatch);
                }
            });

            return redirect('admin/transaction/role-define-master')
                ->with('success', 'Role updated successfully!');
        }

        // If GET request → Show edit form
        $page_data = get_current_page_data(); // Keep your helper

        $page_data['user_roles'] = DB::table('user_roles')->groupBy('name')->get();
        $page_data['roles']      = DB::table('roles')->where('status', 1)->get();
        $page_data['user_role']  = DB::table('user_roles')->where('code', $code)->first();

        return view('admin/transaction/role_define_master', [
            'page_data' => $page_data,
            'code'      => $code
        ]);
    }
    function check_member(Request $request)
    {
        $postData = $request->all();
        $response = [];
        if($postData['member_type']=='doctor')
        {
            $result = DB::table('members')->where(['member_code'=>$postData['login_member_code']])->first();
            $name = $result->first_name.' '.$result->middle_name.' '.$result->last_name;
            $response = [
                'name' => $result->first_name.' '.$result->middle_name.' '.$result->last_name,
                'email' =>$result->email,
                'login_name' =>str_replace(' ', '', $name),
                'status'=>200,
            ];
        }
        return json_encode($response);

    }
    function login_creation(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['user_roles'] = User_role::groupBy('name')->get();
        $page_data['roles'] = Role::where(['status'=>1])->get();
        $page_data['users'] = User::where(['status'=>1])->get();
        return view('admin/transaction/login_creation',['page_data'=>$page_data]);
    }
    function get_user_role_by_role_code(Request $request)
    {
        $page_data['roles'] = Role::get();
        $data = $request->all();
        $output = '';
        $code = $data['role_code'];
        $output .= '
        <table class="table table-striped table-hover full-width"
        id="example4">
        <thead>
            <tr class="theade_tr_style">
                <th><input type="checkbox" name="system" class="all_medical_system"> Medical Support System 	 </th>
                <th> Save <input type="checkbox" name="save" id="save" class="all_save_medical_system"> </th>
                <th> Edit <input type="checkbox" name="edit" id="edit" class="all_edit_medical_system"></th>
                <th> Delete <input type="checkbox" name="delete" id="delete" class="all_delete_medical_system"></th>
                <th> Print <input type="checkbox" name="print" id="print" class="all_print_medical_system"></th>
            </tr>
        </thead>
        <tbody>';
                $i=1; if(count($page_data['roles'])>0){foreach($page_data['roles'] as $role){
                $r_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id])->first();
                $r_ur_status = ($r_ur) ? 'checked' : '';
        $output .= '        
            <tr class="odd gradeX">
                <td style="width: 150%;"> 
                    <input type="checkbox" name="role_id[]" class="roles" value="'.$role->id.'" data-role_id="'.$role->id.'" '.$r_ur_status.'>
                    <span class="role_name" data-role_id="'.$role->id.'">&nbsp;&nbsp;&nbsp;'.$role->name.'</span>
                </td>
                <td>
                    <input type="checkbox" name="save_role_id_'.$role->id.'" class="save_roles" data-role_id="'.$role->id.'">
                </td>
                <td>
                    <input type="checkbox" name="edit_role_id_'.$role->id.'" class="edit_roles" data-role_id="'.$role->id.'">
                </td>
                <td><input type="checkbox" name="delete_role_id_'.$role->id.'" class="delete_roles" data-role_id="'.$role->id.'"></td>
                <td><input type="checkbox" name="print_role_id_'.$role->id.'" class="print_roles" data-role_id="'.$role->id.'"></td>
            </tr>
            <tr>
                <td colspan="5" style="display:none" id="role_modules_'.$role->id.'">
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <tbody>';
                                   $role_modules = DB::table('role_modules')->where(['role_id'=>$role->id,'parent_id'=>NULL])->get(); 
                                   if(count($role_modules)>0){foreach($role_modules as $role_module){
                                    $rm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$role_module->id])->first();
                                    $rm_ur_status = ($rm_ur) ? 'checked' : '';
        $output .= '
                                <tr class="odd gradeX">
                                    <td style="width: 64%;">
                                        <input type="checkbox" name="role_modules[]" value="'.$role_module->id.'" class="role_modules roles_'.$role->id.'" data-role_module_id="'.$role_module->id.'" '.$rm_ur_status.'>
                                        <span class="role_module_name" data-role_module_id="'.$role_module->id.'">&nbsp;&nbsp;&nbsp; '.$role_module->name.'</span>
                                    </td>
                                    <td>
                                        <input type="checkbox" class="save_role_modules save_roles_'.$role->id.'" data-role_module_id="'.$role_module->id.'">
                                    </td>
                                    <td>
                                        <input type="checkbox" class="edit_role_modules edit_roles_'.$role->id.'" data-role_module_id="'.$role_module->id.'">
                                    </td>
                                    <td>
                                        <input type="checkbox" class="delete_role_modules delete_roles_'.$role->id.'" data-role_module_id="'.$role_module->id.'">
                                    </td>
                                    <td>
                                        <input type="checkbox" class="print_role_modules print_roles_'.$role->id.'" data-role_module_id="'.$role_module->id.'">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="display:none" id="sub_role_modules_'.$role_module->id.'">
                                        <div class="table-scrollable">
                                            <table class="table table-striped table-hover full-width"
                                                id="example4">
                                                <tbody>';
                                                    $child_role_modules = DB::table('role_modules')->where(['parent_id'=>$role_module->id])->get(); 
                                                    if(count($child_role_modules)>0){foreach($child_role_modules as $child_role_module){
                                                        $crm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$child_role_module->id])->first();
                                                        $crm_ur_status = ($crm_ur) ? 'checked' : '';
        $output .= '
                                                    <tr class="odd gradeX">
                                                        <td style="width: 64%;">
                                                            <input type="checkbox" name="child_role_modules[]" value="'.$child_role_module->id.'" class="child_role_modules roles_'.$role->id.' role_modules_'.$role_module->id.'" data-child_role_module_id="'.$child_role_module->id.'" '.$crm_ur_status.'> 
                                                            <span class="child_role_module_name" data-child_role_module_id="'.$child_role_module->id.'">&nbsp;&nbsp;&nbsp; '.$child_role_module->name.'</span>
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_'.$child_role_module->id.'" class="save_child_role_modules save_roles_'.$role->id.' save_role_modules_'.$role_module->id.'" data-child_role_module_id="'.$child_role_module->id.'">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_'.$child_role_module->id.'" class="edit_child_role_modules edit_roles_'.$role->id.' edit_role_modules_'.$role_module->id.'" data-child_role_module_id="'.$child_role_module->id.'">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_'.$child_role_module->id.'" class="delete_child_role_modules delete_roles_'.$role->id.' delete_role_modules_'.$role_module->id.'" data-child_role_module_id="'.$child_role_module->id.'">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_'.$child_role_module->id.'" class="print_child_role_modules print_roles_'.$role->id.' print_role_modules_'.$role_module->id.'" data-child_role_module_id="'.$child_role_module->id.'">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5" style="display:none" id="sub_child_role_modules_'.$child_role_module->id.'">
                                                            <div class="table-scrollable">
                                                                <table class="table table-striped table-hover full-width"
                                                                    id="example4">
                                                                    <tbody>';
                                                                        $sub_child_role_modules = DB::table('role_modules')->where(['parent_id'=>$child_role_module->id])->get(); 
                                                                        if(count($sub_child_role_modules)>0){foreach($sub_child_role_modules as $sub_child_role_module){
                                                                            $scrm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$sub_child_role_module->id])->first();
                                                                            $scrm_ur_status = ($scrm_ur) ? 'checked' : '';
            $output .= '
                                                                        <tr class="odd gradeX">
                                                                            <td style="width: 65%;">
                                                                                <input type="checkbox" name="sub_child_role_module[]" value="'.$sub_child_role_module->id.'" class="sub_child_role_modules roles_'.$role->id.' role_modules_'.$role_module->id.' child_role_modules_'.$child_role_module->id.'" '.$scrm_ur_status.'>
                                                                                <span class="sub_child_role_module_name" data-sub_child_role_module_id="'.$sub_child_role_module->id.'">&nbsp;&nbsp;&nbsp; <a href="javascript:void(0)">'.$sub_child_role_module->name.'</a></span>
                                                                                
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="print_role_module_id_'.$sub_child_role_module->id.'" class="save_sub_child_role_modules save_roles_'.$role->id.' save_role_modules_'.$role_module->id.' save_child_role_modules_'.$child_role_module->id.'">
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="print_role_module_id_'.$sub_child_role_module->id.'" class="edit_sub_child_role_modules edit_roles_'.$role->id.' edit_role_modules_'.$role_module->id.' edit_child_role_modules_'.$child_role_module->id.'">
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="print_role_module_id_'.$sub_child_role_module->id.'" class="delete_sub_child_role_modules delete_roles_'.$role->id.' delete_role_modules_'.$role_module->id.' delete_child_role_modules_'.$child_role_module->id.'">
                                                                            </td>
                                                                            <td>
                                                                                <input type="checkbox" name="print_role_module_id_'.$sub_child_role_module->id.'" class="print_sub_child_role_modules print_roles_'.$role->id.' print_role_modules_'.$role_module->id.' print_child_role_modules_'.$child_role_module->id.'">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="5" style="display:none;" id="sub_sub_child_role_modules_'.$sub_child_role_module->id.'">
                                                                                <div class="table-scrollable">
                                                                                    <table class="table table-striped table-hover full-width"
                                                                                        id="example4">
                                                                                        <tbody>';
                                                                                            $sub_sub_child_role_modules = DB::table('role_modules')->where(['parent_id'=>$sub_child_role_module->id])->get(); 
                                                                                            if(count($sub_sub_child_role_modules)>0)
                                                                                            {
                                                                                                foreach($sub_sub_child_role_modules as $sub_sub_child_role_module)
                                                                                                {
                                                                                                $sscrm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$sub_sub_child_role_module->id])->first();
                                                                                                if($sscrm_ur)
                                                                                                {
                                                                                                    $sscrm_ur_checkbox_status = 'checked';
                                                                                                }
        $output .= '
                                                                                            <tr class="odd gradeX">
                                                                                                <td style="width: 65%;">
                                                                                                    <input type="checkbox" name="sub_sub_child_role_module[]" value="'.$sub_sub_child_role_module->id.'" class="sub_sub_child_role_module roles_'.$role->id.' role_modules_'.$role_module->id.' sub_child_role_modules_'.$sub_child_role_module->id.'"
                                                                                                    '.$sscrm_ur_checkbox_status.'
                                                                                                    > &nbsp;&nbsp;&nbsp; <a href="javascript:void(0)">'.$sub_sub_child_role_module->name.'</a>
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="checkbox" name="print_role_module_id_'.$sub_sub_child_role_module->id.'" class="save_sub_sub_child_role_modules save_roles_'.$role->id.' save_role_modules_'.$role_module->id.' save_sub_child_role_modules_'.$sub_child_role_module->id.'">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="checkbox" name="print_role_module_id_'.$sub_sub_child_role_module->id.'" class="edit_sub_sub_child_role_modules edit_roles_'.$role->id.' edit_role_modules_'.$role_module->id.' edit_sub_child_role_modules_'.$sub_child_role_module->id.'">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="checkbox" name="print_role_module_id_'.$sub_sub_child_role_module->id.'" class="delete_sub_sub_child_role_modules delete_roles_'.$role->id.' delete_role_modules_'.$role_module->id.' delete_sub_child_role_modules_'.$sub_child_role_module->id.'">
                                                                                                </td>
                                                                                                <td>
                                                                                                    <input type="checkbox" name="print_role_module_id_'.$sub_sub_child_role_module->id.'" class="print_sub_sub_child_role_modules print_roles_'.$role->id.' print_role_modules_'.$role_module->id.' print_sub_child_role_modules_'.$sub_child_role_module->id.'">
                                                                                                </td>
                                                                                            </tr>';
                                                                                            } }else{ 
                                                                                            }
        $output .= '
                                                                                        </tbody>
                                                                                    </table>
                                                                                </div>
                                                                            </td>
                                                                        </tr>';
                                                                            } }else{
                                                                            }
        $output .= '
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>';
                                                    } }else{
                                                    }
        $output .= '
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>';
                                } }else{
                                }
        $output .= '
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>';
            } }else{
        $output .= '
            <tr>
                <td colspan="11"><span>No Data Added Yet!!!</span></td>
            </tr>';
            }
        $output .= '
        </tbody>
    </table>
        ';
        echo $output;
    }
    function change_password(Request $request)
    {
        if($post_data = $request->post())
        {
            
            $request->validate([
                'old_password' =>"required",
                'new_password' =>'required',
                'confirmed' => 'required',
            ]);
            if($post_data['new_password']==$post_data['confirmed'])
            {
                $user = User::where('id',Auth()->User()->id)->first();
                if($user->decrypt_password==$post_data['old_password'])
                {
                    $data['password'] = Hash::make($post_data['new_password']);
                    $data['decrypt_password'] = $post_data['new_password'];
                    User::where('id',Auth()->User()->id)->update($data);
                    return redirect()->back()->with('success','Password Update Successfully.');
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Old Password.');
                }
                
            }
            else
            {
                return redirect()->back()->with('error','New Pasword & Confirm Password are not Matched.');
            }
            
        }
        
    }
    function store_login_creation(Request $request)
    {
        if($post_data = $request->all())
        {
            $result = User::orWhere(['email'=>$post_data['email'],'login_name'=>strtolower($post_data['login_name'])])->first();
            if(@$result->email==$post_data['email'] || @$result->login_name==strtolower($post_data['login_name']))
            {
                return redirect()->back()->with('error','This email ID already Inserted.');
            }
            else
            {
            // dd($post_data);
            // $request->validate([
            //     'role_code' =>"required",
            //     'member_type' =>'required',
            //     'member_code' => 'required',
            //     'member_name' => 'required|string|max:255',
            //     'email' => 'required|string|email|max:255|unique:users',
            //     'member_name' => 'required',
            //     'login_name' => 'required',
            //     'user_type' => 'required',
            //     'opd_type' => 'required',
            //     'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // ]);
                
                DB::transaction(function () use ($request, $role_code) {
                    $data = $request->post();
                    ##########  insert data in user table 
                    $db = new User;
                    $db->role_id = $data['role_code'];
                    $db->role_code = $data['role_code'];
                    $db->member_type = $data['member_type'];
                    $db->employee_code = $data['member_code'];
                    $db->name = $data['member_name'];
                    $db->login_name = strtolower($data['login_name']);
                    $db->user_type = $data['user_type'];
                    $db->opd_type = $data['opd_type'];
                    $db->email = $data['email'];
                    $db->mobile = $data['mobile'];
                    $db->password = Hash::make($data['password']);
                    $db->decrypt_password = $data['password'];
                    $db->status = $data['status'];
                    $db->timestamp = time();
                    
                    $db->save();
                    $lastId = DB::getPdo()->lastInsertId();
                    ##########  get user role row for name
                    $user_role = User_role::where(['code'=>$data['role_code']])->first();
                    ##########  use for loop to get all selected roles rows
                    for($r=0; $r<count($data['role_id']); $r++)
                    {
                        ##########  check role is valid or not if valid then check role modules
                        $role = Role::where('id',$data['role_id'][$r])->first();
                        if($role)
                        {
                            ##########  insert role in user role table
                            $ins_r = new User_role_permission;
                            $ins_r->member_type = $data['member_type'];
                            $ins_r->member_code = $data['member_code'];
                            $ins_r->member_id = $lastId;
                            $ins_r->member_name = $data['member_name'];
                            $ins_r->user_role_code = $data['role_code'];
                            $ins_r->user_role_name = $user_role->name;
                            $ins_r->role_id = $role->id;
                            $ins_r->role_name = $role->name;
                            $ins_r->created_by_id = Auth()->User()->id;
                            $ins_r->created_by_name = Auth()->User()->name;
                            $ins_r->center_code = Auth()->User()->center_code;
                            $ins_r->time_stamps = time();
                            $ins_r->status = 1;
                            $ins_r->save();
                            ##########  check role module is check or not
                            if(@$data['role_modules']!='')
                            {
                                ##########  if role moudle is not empty,for loop to get all selected role modules
                                for($rm=0; $rm<count($data['role_modules']); $rm++)
                                {
                                    ##########  check is role module is valid or not.
                                    $role_module = Role_module::where(['id'=>$data['role_modules'][$rm],'role_id'=>$role->id])->first();
                                    if($role_module)
                                    {
                                        ##########  insert data in user role with role module
                                        $ins_rm = new User_role_permission;
                                        $ins_rm->member_type = $data['member_type'];
                                        $ins_rm->member_code = $data['member_code'];
                                        $ins_rm->member_id = $lastId;
                                        $ins_rm->member_name = $data['member_name'];
                                        $ins_rm->user_role_code = $data['role_code'];
                                        $ins_rm->user_role_name = $user_role->name;
                                        $ins_rm->role_id = $role->id;
                                        $ins_rm->role_name = $role->name;
                                        $ins_rm->role_module_id = $role_module->id;
                                        $ins_rm->role_module_name = $role_module->name;
                                        $ins_rm->created_by_id = Auth()->User()->id;
                                        $ins_rm->created_by_name = Auth()->User()->name;
                                        $ins_rm->center_code = Auth()->User()->center_code;
                                        $ins_rm->time_stamps = time();
                                        $ins_rm->status = 1;
                                        $ins_rm->save();
                                        ##########  check child role module is check or not
                                        if(@$data['child_role_modules']!='')
                                        {
                                            ##########  use for loop to get all selected child role modules
                                            for($crm=0; $crm<count($data['child_role_modules']); $crm++)
                                            {
                                                $child_role_module = Role_module::where(['id'=>$data['child_role_modules'][$crm],'parent_id'=>$role_module->id])->first();
                                                if($child_role_module)
                                                {
                                                    ##########  insert data in user role with child role module
                                                    $ins_rm = new User_role_permission;
                                                    $ins_rm->member_type = $data['member_type'];
                                                    $ins_rm->member_code = $data['member_code'];
                                                    $ins_rm->member_id = $lastId;
                                                    $ins_rm->member_name = $data['member_name'];
                                                    $ins_rm->user_role_code = $data['role_code'];
                                                    $ins_rm->user_role_name = $user_role->name;
                                                    $ins_rm->role_id = $role->id;
                                                    $ins_rm->role_name = $role->name;
                                                    $ins_rm->role_module_id = $child_role_module->id;
                                                    $ins_rm->role_module_name = $child_role_module->name;
                                                    $ins_rm->created_by_id = Auth()->User()->id;
                                                    $ins_rm->created_by_name = Auth()->User()->name;
                                                    $ins_rm->center_code = Auth()->User()->center_code;
                                                    $ins_rm->time_stamps = time();
                                                    $ins_rm->status = 1;
                                                    $ins_rm->save();
                                                    ##########  check sub child role module is check or not
                                                    if(@$data['sub_child_role_module']!='')
                                                    {
                                                        ##########  use for loop to get all selected sub child role modules
                                                        for($scrm=0; $scrm<count($data['sub_child_role_module']); $scrm++)
                                                        {
                                                            $sub_child_role_module = Role_module::where(['id'=>$data['sub_child_role_module'][$scrm],'parent_id'=>$child_role_module->id])->first();
                                                            if($sub_child_role_module)
                                                            {
                                                                ##########  insert data in user role with child role module
                                                                $ins_rm = new User_role_permission;
                                                                $ins_rm->member_type = $data['member_type'];
                                                                $ins_rm->member_code = $data['member_code'];
                                                                $ins_rm->member_id = $lastId;
                                                                $ins_rm->member_name = $data['member_name'];
                                                                $ins_rm->user_role_code = $data['role_code'];
                                                                $ins_rm->user_role_name = $user_role->name;
                                                                $ins_rm->role_id = $role->id;
                                                                $ins_rm->role_name = $role->name;
                                                                $ins_rm->role_module_id = $sub_child_role_module->id;
                                                                $ins_rm->role_module_name = $child_role_module->name;
                                                                $ins_rm->created_by_id = Auth()->User()->id;
                                                                $ins_rm->created_by_name = Auth()->User()->name;
                                                                $ins_rm->center_code = Auth()->User()->center_code;
                                                                $ins_rm->time_stamps = time();
                                                                $ins_rm->status = 1;
                                                                $ins_rm->save();
                                                                ##########  check sub child role module is check or not
                                                                if(@$data['sub_sub_child_role_module']!='')
                                                                {
                                                                    ##########  use for loop to get all selected sub child role modules
                                                                    for($sscrm=0; $sscrm<count($data['sub_sub_child_role_module']); $sscrm++)
                                                                    {
                                                                        $sub_sub_child_role_module = Role_module::where(['id'=>$data['sub_sub_child_role_module'][$sscrm],'parent_id'=>$sub_child_role_module->id])->first();
                                                                        if($sub_sub_child_role_module)
                                                                        {
                                                                            ##########  insert data in user role with child role module
                                                                            $ins_rm = new User_role_permission;
                                                                            $ins_rm->member_type = $data['member_type'];
                                                                            $ins_rm->member_code = $data['member_code'];
                                                                            $ins_rm->member_id = $lastId;
                                                                            $ins_rm->member_name = $data['member_name'];
                                                                            $ins_rm->user_role_code = $data['role_code'];
                                                                            $ins_rm->user_role_name = $user_role->name;
                                                                            $ins_rm->role_id = $role->id;
                                                                            $ins_rm->role_name = $role->name;
                                                                            $ins_rm->role_module_id = $sub_sub_child_role_module->id;
                                                                            $ins_rm->role_module_name = $child_role_module->name;
                                                                            $ins_rm->created_by_id = Auth()->User()->id;
                                                                            $ins_rm->created_by_name = Auth()->User()->name;
                                                                            $ins_rm->center_code = Auth()->User()->center_code;
                                                                            $ins_rm->time_stamps = time();
                                                                            $ins_rm->status = 1;
                                                                            $ins_rm->save();
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }  
                        }
                    }
                });
            $role_code = $post_data['role_code'];
            return redirect()->back()->with('success','Member Added Successfully.');
            }
        }
    }
    function update_login_creation(Request $request, $user_id, $role_code)
    {
        $page_data = get_current_page_data();
        $page_data['user_roles'] = User_role::groupBy('name')->get();
        $page_data['user_role_permissions'] = User_role_permission::where('member_id',$user_id)->groupBy('role_name')->get();
        // dd($page_data['user_role_permissions']);
        $page_data['roles'] = Role::where(['status'=>1])->get();
        $page_data['users'] = User::where(['status'=>1])->get();
        if($data = $request->post())
        {
            
            $result_row = User::where(['id'=>$user_id,'role_code'=>$role_code])->first();
            if($result_row==false)
            {
                return redirect()->back()->with('error','invalid User.');
            }
            else
            {
                DB::transaction(function () use ($request, $user_id, $role_code) {
                    $data = $request->post();
                    ##########  insert data in user table 
                    $dbUp['role_code'] = $data['role_code'];
                    $dbUp['member_type'] = $data['member_type'];
                    $dbUp['employee_code'] = $data['member_code'];
                    $dbUp['name'] = $data['member_name'];
                    $dbUp['login_name'] = strtolower($data['login_name']);
                    $dbUp['user_type'] = $data['user_type'];
                    $dbUp['opd_type'] = $data['opd_type'];
                    $dbUp['email'] = $data['email'];
                    $dbUp['mobile'] = $data['mobile'];
                    if($data['status']==0)
                    {
                        $dbUp['password'] = Hash::make('P@$$w0rd_!@#321');
                        $dbUp['decrypt_password'] = 'P@$$w0rd_!@#321';
                    }
                    else
                    {
                        $dbUp['password'] = Hash::make($data['password']);
                        $dbUp['decrypt_password'] = $data['password'];
                    }
                    
                    $dbUp['status'] = $data['status'];
                    User::where(['id'=>$user_id,'role_code'=>$role_code])->update($dbUp);
                    ##########  delete all old user role permission by role code & user id
                    User_role_permission::where(['member_id'=>$user_id, 'user_role_code'=>$role_code])->delete();
                    ##########  get user role row for name
                    $user_role = User_role::where(['code'=>$data['role_code']])->first();
                    ##########  use for loop to get all selected roles rows
                    for($r=0; $r<count($data['role_id']); $r++)
                    {
                        ##########  check role is valid or not if valid then check role modules
                        $role = Role::where('id',$data['role_id'][$r])->first();
                        if($role)
                        {
                            ##########  insert role in user role table
                            $ins_r = new User_role_permission;
                            $ins_r->member_type = $data['member_type'];
                            $ins_r->member_code = $data['member_code'];
                            $ins_r->member_id = $user_id;
                            $ins_r->member_name = $data['member_name'];
                            $ins_r->user_role_code = $data['role_code'];
                            $ins_r->user_role_name = $user_role->name;
                            $ins_r->role_id = $role->id;
                            $ins_r->role_name = $role->name;
                            $ins_r->created_by_id = Auth()->User()->id;
                            $ins_r->created_by_name = Auth()->User()->name;
                            $ins_r->center_code = Auth()->User()->center_code;
                            $ins_r->time_stamps = time();
                            $ins_r->status = 1;
                            $ins_r->save();
                            ##########  check role module is check or not
                            if(@$data['role_modules']!='')
                            {
                                ##########  if role moudle is not empty,for loop to get all selected role modules
                                for($rm=0; $rm<count($data['role_modules']); $rm++)
                                {
                                    ##########  check is role module is valid or not.
                                    $role_module = DB::table('role_modules')->select('id','name')->where(['id'=>$data['role_modules'][$rm],'role_id'=>$role->id])->first();
                                    if($role_module)
                                    {
                                        ##########  insert data in user role with role module
                                        $ins_rm = new User_role_permission;
                                        $ins_rm->member_type = $data['member_type'];
                                        $ins_rm->member_code = $data['member_code'];
                                        $ins_rm->member_id = $user_id;
                                        $ins_rm->member_name = $data['member_name'];
                                        $ins_rm->user_role_code = $data['role_code'];
                                        $ins_rm->user_role_name = $user_role->name;
                                        $ins_rm->role_id = $role->id;
                                        $ins_rm->role_name = $role->name;
                                        $ins_rm->role_module_id = $role_module->id;
                                        $ins_rm->role_module_name = $role_module->name;
                                        $ins_rm->created_by_id = Auth()->User()->id;
                                        $ins_rm->created_by_name = Auth()->User()->name;
                                        $ins_rm->center_code = Auth()->User()->center_code;
                                        $ins_rm->time_stamps = time();
                                        $ins_rm->status = 1;
                                        $ins_rm->save();
                                        ##########  check child role module is check or not
                                        if(@$data['child_role_modules']!='')
                                        {
                                            ##########  use for loop to get all selected child role modules
                                            for($crm=0; $crm<count($data['child_role_modules']); $crm++)
                                            {
                                                $child_role_module = DB::table('role_modules')->select('id','name')->where(['id'=>$data['child_role_modules'][$crm],'parent_id'=>$role_module->id])->first();
                                                if($child_role_module)
                                                {
                                                    ##########  insert data in user role with child role module
                                                    $ins_rm = new User_role_permission;
                                                    $ins_rm->member_type = $data['member_type'];
                                                    $ins_rm->member_code = $data['member_code'];
                                                    $ins_rm->member_id = $user_id;
                                                    $ins_rm->member_name = $data['member_name'];
                                                    $ins_rm->user_role_code = $data['role_code'];
                                                    $ins_rm->user_role_name = $user_role->name;
                                                    $ins_rm->role_id = $role->id;
                                                    $ins_rm->role_name = $role->name;
                                                    $ins_rm->role_module_id = $child_role_module->id;
                                                    $ins_rm->role_module_name = $child_role_module->name;
                                                    $ins_rm->created_by_id = Auth()->User()->id;
                                                    $ins_rm->created_by_name = Auth()->User()->name;
                                                    $ins_rm->center_code = Auth()->User()->center_code;
                                                    $ins_rm->time_stamps = time();
                                                    $ins_rm->status = 1;
                                                    $ins_rm->save();
                                                    ##########  check sub child role module is check or not
                                                    if(@$data['sub_child_role_module']!='')
                                                    {
                                                        ##########  use for loop to get all selected sub child role modules
                                                        for($scrm=0; $scrm<count($data['sub_child_role_module']); $scrm++)
                                                        {
                                                            $sub_child_role_module = DB::table('role_modules')->select('id','name')->where(['id'=>$data['sub_child_role_module'][$scrm],'parent_id'=>$child_role_module->id])->first();
                                                            if($sub_child_role_module)
                                                            {
                                                                ##########  insert data in user role with child role module
                                                                $ins_rm = new User_role_permission;
                                                                $ins_rm->member_type = $data['member_type'];
                                                                $ins_rm->member_code = $data['member_code'];
                                                                $ins_rm->member_id = $user_id;
                                                                $ins_rm->member_name = $data['member_name'];
                                                                $ins_rm->user_role_code = $data['role_code'];
                                                                $ins_rm->user_role_name = $user_role->name;
                                                                $ins_rm->role_id = $role->id;
                                                                $ins_rm->role_name = $role->name;
                                                                $ins_rm->role_module_id = $sub_child_role_module->id;
                                                                $ins_rm->role_module_name = $child_role_module->name;
                                                                $ins_rm->created_by_id = Auth()->User()->id;
                                                                $ins_rm->created_by_name = Auth()->User()->name;
                                                                $ins_rm->center_code = Auth()->User()->center_code;
                                                                $ins_rm->time_stamps = time();
                                                                $ins_rm->status = 1;
                                                                $ins_rm->save();
                                                                ##########  check sub child role module is check or not
                                                                if(@$data['sub_sub_child_role_module']!='')
                                                                {
                                                                    ##########  use for loop to get all selected sub child role modules
                                                                    for($sscrm=0; $sscrm<count($data['sub_sub_child_role_module']); $sscrm++)
                                                                    {
                                                                        $sub_sub_child_role_module = DB::table('role_modules')->select('id','name')->where(['id'=>$data['sub_sub_child_role_module'][$sscrm],'parent_id'=>$sub_child_role_module->id])->first();
                                                                        if($sub_sub_child_role_module)
                                                                        {
                                                                            ##########  insert data in user role with child role module
                                                                            $ins_rm = new User_role_permission;
                                                                            $ins_rm->member_type = $data['member_type'];
                                                                            $ins_rm->member_code = $data['member_code'];
                                                                            $ins_rm->member_id = $user_id;
                                                                            $ins_rm->member_name = $data['member_name'];
                                                                            $ins_rm->user_role_code = $data['role_code'];
                                                                            $ins_rm->user_role_name = $user_role->name;
                                                                            $ins_rm->role_id = $role->id;
                                                                            $ins_rm->role_name = $role->name;
                                                                            $ins_rm->role_module_id = $sub_sub_child_role_module->id;
                                                                            $ins_rm->role_module_name = $sub_sub_child_role_module->name;
                                                                            $ins_rm->created_by_id = Auth()->User()->id;
                                                                            $ins_rm->created_by_name = Auth()->User()->name;
                                                                            $ins_rm->center_code = Auth()->User()->center_code;
                                                                            $ins_rm->time_stamps = time();
                                                                            $ins_rm->status = 1;
                                                                            $ins_rm->save();
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }  
                        }
                    }
                });
                return redirect('admin/transaction/login-creation')->with('success','User Update successfully.');
            }

        }
        else
        {
            $page_data['user'] = User::where(['id'=>$user_id,'role_code'=>$role_code])->first();
            return view('admin/transaction/login_creation',['page_data'=>$page_data,'code'=>$role_code,'user_id'=>$user_id]);
        }
    }
    function discount_level_one(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Hospital_discount_approval::where(['status'=>0])->get();
        return view('admin/transaction/discount_level_one',['results'=>$results,'page_data'=>$page_data]);
    }
    function discount_deatils_for_approval(Request $request,$id,$timestamp)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = 'admin/transaction/approval/'.$id.'/discount-detail-for-approval/'.$timestamp;
        $result_row = Hospital_discount_approval::where(['status'=>0,'id'=>$id])->first();
        if($result_row)
        {
            if($result_row->service_type=='IPD')
            {
                $consultation = IPD_Consultation::where(['ip_id'=>$result_row->opid_ipid,'member_code'=>$result_row->uhid])->first();        
            }
            if($result_row->service_type=='OPD')
            {
                $consultation = OPD_Consultation::where(['op_id'=>$result_row->opid_ipid,'member_code'=>$result_row->uhid])->first();
                if($result_row->service_name=='package')
                {
                    $page_data['opdPackage'] = DB::table('opd_packages')->where(['id'=>$result_row->service_id])->first();
                }
                else
                {
                    $page_data['opdService'] = OPD_Service::where(['id'=>$result_row->service_id])->first();
                }   
                
                
            }
            if($post_data = $request->all())
            {
                $transaction_qry = DB::transaction(function () use ($request, $post_data, $result_row,$id,$timestamp) {
                    $uhid = $result_row->uhid;
                    $opid = $result_row->opid_ipid;
                    $cart_services = explode(', ',$result_row->cart_service_order_id);
                    if($post_data['approve_status']=='approved')
                    {
                        
                        $update['status'] = 1;
                        $status=1;
                        $dist_status = 2;
                        if($result_row->service_type=='OPD')
                        {
                            if($result_row->service_name=='package')
                            {
                                DB::table('opd_packages')->where(['id'=>$result_row->service_id])->update(['discount_percnet'=>$result_row->discount_percent,'discount_amount'=>$result_row->total_discount_amt]);
                            }
                            else
                            {
                                $opd_conslt = $this->hospital_controller->get_opd_consultation_row($opid);
                                $opdService = OPD_Service::where(['id'=>$result_row->service_id])->first();
                                $serviceCarts = OPD_Service_cart::where(['receipt_no'=>$opdService->receipt_no,'opid'=>$opdService->opid,'request_id'=>$opdService->request_id])->get();
                                foreach($serviceCarts as $serviceCart)
                                {
                                    ##########  update opd service cart data
                                    $discountAmt = ($serviceCart->opd_service_charge*$result_row->discount_percent)/100;
                                    $cart['discount_type'] = 'percent';
                                    $cart['discount_type_amount'] = round($result_row->discount_percent,2);
                                    $cart['net_discount_amount'] = round($discountAmt,2);
                                    $cart['discount_status'] = 2;
                                    $cart['discount_by_user_id'] = Auth()->User()->id;
                                    $cart['discount_by_user_name'] = Auth()->User()->name;
                                    $cart['discount_remarks'] = $post_data['remarks'];
                                    $cart['discount_date'] =  $opdService->discount_date;
                                    $cart['approval_date'] = time();
                                    OPD_Service_cart::where(['id'=>$serviceCart->id])->update($cart);
                                }
                                #########  update opd service data
                                if($opdService->discount_source=='opd_service')
                                {
                                    // ##########  check opd consultation fee is pending or not
                                    // if($opd_conslt->pending_amount==0)
                                    // {
                                    //     #####   if pending amount is 0 then don't update anything.
                                    // }
                                    // else
                                    // {
                                    //     #####   if opd consultation amount is pending then update amount & opd consultation wallet balance.
                                    //     $cont_up['paid_amount'] = $opd_conslt->payable_amt;
                                    //     $cont_up['pending_amount'] = 0;
                                    //     OPD_Consultation::where(['op_id'=>$opd_conslt->op_id])->update($cont_up);
                                    // }
                                    $opd_conslt = $this->hospital_controller->get_opd_consultation_row($post_data['opid']);
                                    ##########  adjust opd service bil amount
                                    if($opdService->balance_amt==0)
                                    {
                                        #####   if pending amount is 0 then don't update anything.
                                    }
                                    else
                                    {
                                        $service['paid_amt'] = $opdService->total_charge;
                                        $service['balance_amt'] = 0;
                                    }
                                }
                                $service['discount_percent'] = round($result_row->discount_percent,2);
                                $service['discount_amount'] = round($result_row->total_discount_amt,2);
                                $service['net_discount_amount'] = round($result_row->total_discount_amt);
                                $service['discount_status'] = 2;
                                $service['discount_by_user_id'] = Auth()->User()->id;
                                $service['discount_by_user_name'] = Auth()->User()->name;
                                $service['discount_remarks'] = $post_data['remarks'];
                                $service['approval_date'] = time();
                                OPD_Service::where(['id'=>$result_row->service_id])->update($service);
                                ##########  insert data in opd transaction table
                                $order_receipt_no = $result_row->receipt_no;
                                $transaction_type = 'credit';
                                $transaction_id = 'TXN'.time().Auth()->User()->id;
                                $reason = 'OPD Discount';
                                $credit_amount = round($result_row->total_discount_amt);
                                $debit_amount = 0;
                                $remarks = $post_data['remarks'];
                                $payment_mode = NULL;
                                $bank_id = '';
                                $cheque_date = '';
                                $check_number = '';
                                $online_payment_type_id = '';
                                $online_card_number = '';
                                $online_bank_id = '';
                                $online_reference_no = '';
                            
                                HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                            }
                        }
                        if($result_row->service_type=='IPD')
                        {
                            if($result_row->service_name=='package')
                            {
                                $package_carts = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid,'ipid'=>$opid,'status'=>1])->get();
                                foreach($package_carts as $package_cart)
                                {
                                    $package_discount_amt = ($package_cart->package_price * $result_row->discount_percent)/100;
                                    $upIpdPackageCart['discount_percent'] = $result_row->discount_percent;
                                    $upIpdPackageCart['discount_amount'] = round($package_discount_amt);
                                    DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$uhid,'ipid'=>$opid,'status'=>1,'id'=>$package_cart->id])->update($upIpdPackageCart);
                                }
                            }
                            else
                            {
                                $ipid = @$result_row->opid_ipid;
                                $uhid = @$result_row->uhid;
                                $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                                $billNo = $ipd_consultation->appointment_number;
                                ##########  update opd service cart discount status if status approved
                                $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid,'ipid'=>$ipid])->where('status','!=','6')->get();
                                $ipdTransaction = DB::table('ipd_transactions')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance'])->sum('credit_amount');
                                
                                $distribute_service_charge = $ipdTransaction / count($ipdServiceCarts);
                                $distrubuteDiscountPercent = $result_row->discount_percent/count($ipdServiceCarts);
                                foreach($ipdServiceCarts as $ipdServiceCart)
                                {
                                    ##########  if service discout amount is not empty or 0 then apply discount.
                                    // $payable_service_charge = round($ipdServiceCart->ipd_service_charge - $distribute_service_charge);
                                    $payable_service_charge = round($ipdServiceCart->service_charge);
                                    $discount_amount = ($payable_service_charge * $distrubuteDiscountPercent) / 100;
                                    $up['discount_status'] = 2;
                                    $up['discount_by_user_id'] = Auth()->User()->id;
                                    $up['discount_by_user_name'] = Auth()->User()->name;
                                    $up['discount_remarks'] = $post_data['remarks'];
                                    $up['discount_date'] = time();
                                    $up['discount_percent'] = $distrubuteDiscountPercent;
                                    $up['discount_amount'] = $discount_amount;
                                    $up['discount_status'] = $dist_status;
                                    IPD_Service_cart::where(['id'=>$ipdServiceCart->id])->update($up);
                                }
                            }
                            ##########  variable for ipd transactions
                            $receipt_no = 'CACICS'.time();
                            $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                            $balance_amt = $ipd_wallet_balance - $result_row->total_discount_amt;
                            $credit_amount = $result_row->total_discount_amt;
                            $debit_amount = 0;
                            $remarks = $post_data['remarks'];
                            $payment_mode = '';
                            $return_msg = 'Discount Applied Successfully.';
                            $transaction_type = 'Credit';
                            $reason = 'Hospital Discount';
                            $remarks = 'Add Balance';
                            $status = 1;
                            $bank_id = '';
                            $cheque_date = '';
                            $check_number = '';
                            $online_payment_type_id = '';
                            $online_card_number = '';
                            $online_bank_id = '';
                            $online_reference_no = '';
                            HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode, $bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo);
                            ##########  update ipd hospital wallet balance
                            $dbup['ipd_discount_percent'] = $result_row->discount_percent;
                            $dbup['ipd_discount_amount'] = $result_row->total_discount_amt;
                            $dbup['ipd_wallet_balance'] = $balance_amt;
                            $dbup['discount_status'] = $status;
                            IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update($dbup);
                        }
                    }
                    if($post_data['approve_status']=='reject')
                    {
                        $update['status'] = 2;
                        $status=2;
                        if($result_row->service_type=="OPD")
                        {
                            if($result_row->service_name=='package')
                            {
                                DB::table('opd_packages')->where(['id'=>$result_row->service_id])->update(['discount_percnet'=>0,'discount_amount'=>0]);
                            }
                            else
                            {
                                $opdService = OPD_Service::where(['id'=>$result_row->service_id])->update(['discount_status'=>0]);
                            }
                        }
                        if($result_row->service_type=='IPD')
                        {
                            $ipid = @$result_row->opid_ipid;
                            $uhid = @$result_row->uhid;
                            ##########  remove ipd disount 
                            IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update(['ipd_discount_percent'=>0,'ipd_discount_amount'=>0]);
                        }
                    }
                    ##########  update hospital discount status
                    Hospital_discount_approval::where(['status'=>0,'id'=>$id])->update(['status'=>$status]);
                    ##########  insert data in admin discount approvals table
                    $ins = new Admin_discount_approval;
                    $ins->dis_approval_rec_no = $result_row->receipt_no;
                    $ins->uhid = $result_row->uhid;
                    $ins->opid_ipid = $result_row->opid_ipid;
                    $ins->service_type = $result_row->service_type;
                    $ins->cart_service_order_id = $result_row->cart_service_order_id;
                    $ins->total_discount_amt = $result_row->total_discount_amt;
                    $ins->level_one_remark = $post_data['remarks'];
                    $ins->level_one_status = $status;
                    $ins->approved_by_id_level_one = Auth()->User()->id;
                    $ins->approved_by_name_level_one = Auth()->User()->name;
                    $ins->level_one_center_code = Auth()->User()->center_code;
                    $ins->level_one_timestamp = time();
                    $ins->status = $status;
                    $ins->save();
                });
                return redirect($page_data['page_url'])->with('success',"Discount ".$post_data['approve_status']." Successfully.");
            }
            else
            {
                $results = Hospital_discount_approval::where(['status'=>0])->get();
                return view('admin/transaction/discount_level_one',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id,'timestamp'=>$timestamp,'page_data'=>$page_data,'consultation'=>$consultation]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function new_discount_deatils_for_approval(Request $request,$id,$timestamp)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = 'admin/transaction/approval/'.$id.'/discount-detail-for-approval/'.$timestamp;
        $result_row = Hospital_discount_approval::where(['status'=>0,'id'=>$id])->first();
        if($result_row)
        {
            if($result_row->service_type=='IPD')
            {
                $consultation = IPD_Consultation::where(['ip_id'=>$result_row->opid_ipid,'member_code'=>$result_row->uhid])->first();
            }
            if($result_row->service_type=='OPD')
            {
                $consultation = OPD_Consultation::where(['op_id'=>$result_row->opid_ipid,'member_code'=>$result_row->uhid])->first();
                $page_data['opdService'] = OPD_Service::where(['id'=>$result_row->service_id])->first();
            }
            if($post_data = $request->all())
            {
                $transaction_qry = DB::transaction(function () use ($request, $post_data, $result_row,$id,$timestamp) {
                    $uhid = $result_row->uhid;
                    $opid = $result_row->opid_ipid;
                    $cart_services = explode(', ',$result_row->cart_service_order_id);
                    if($post_data['approve_status']=='approved')
                    {
                        
                        $update['status'] = 1;
                        $status=1;
                        $dist_status = 2;
                        if($result_row->service_type=='OPD')
                        {
                            $opd_conslt = $this->hospital_controller->get_opd_consultation_row($opid);
                            $opdService = OPD_Service::where(['id'=>$result_row->service_id])->first();
                            $serviceCarts = OPD_Service_cart::where(['receipt_no'=>$opdService->receipt_no])->get();
                            foreach($serviceCarts as $serviceCart)
                            {
                                ##########  update opd service cart data
                                $discountAmt = ($serviceCart->opd_service_charge*$result_row->discount_percent)/100;
                                $cart['discount_type'] = 'percent';
                                $cart['discount_type_amount'] = round($result_row->discount_percent,2);
                                $cart['net_discount_amount'] = round($discountAmt,2);
                                $cart['discount_status'] = 2;
                                $cart['discount_by_user_id'] = Auth()->User()->id;
                                $cart['discount_by_user_name'] = Auth()->User()->name;
                                $cart['discount_remarks'] = $post_data['remarks'];
                                $cart['discount_date'] =  $opdService->discount_date;
                                $cart['approval_date'] = time();
                                OPD_Service_cart::where(['id'=>$serviceCart->id])->update($cart);
                            }
                            #########  update opd service data
                            if($opdService->discount_source=='opd_service')
                            {
                                ##########  check opd consultation fee is pending or not
                                if($opd_conslt->pending_amount==0)
                                {
                                    #####   if pending amount is 0 then don't update anything.
                                }
                                else
                                {
                                    #####   if opd consultation amount is pending then update amount & opd consultation wallet balance.
                                    $cont_up['paid_amount'] = $opd_conslt->payable_amt;
                                    $cont_up['pending_amount'] = 0;
                                    OPD_Consultation::where(['op_id'=>$opd_conslt->op_id])->update($cont_up);
                                }
                                $opd_conslt = $this->hospital_controller->get_opd_consultation_row($post_data['opid']);
                                ##########  adjust opd service bil amount
                                if($opdService->balance_amt==0)
                                {
                                    #####   if pending amount is 0 then don't update anything.
                                }
                                else
                                {
                                    $service['paid_amt'] = $opdService->paid_amt;
                                    $service['balance_amt'] = 0;
                                }
                            }
                            $service['discount_percent'] = round($result_row->discount_percent,2);
                            $service['discount_amount'] = round($result_row->total_discount_amt,2);
                            $service['net_discount_amount'] = round($result_row->total_discount_amt);
                            $service['discount_status'] = 2;
                            $service['discount_by_user_id'] = Auth()->User()->id;
                            $service['discount_by_user_name'] = Auth()->User()->name;
                            $service['discount_remarks'] = $post_data['remarks'];
                            $service['approval_date'] = time();
                            OPD_Service::where(['id'=>$result_row->service_id])->update($service);
                            ##########  insert data in opd transaction table
                            $order_receipt_no = $result_row->receipt_no;
                            $transaction_type = 'credit';
                            $transaction_id = 'TXN'.time().Auth()->User()->id;
                            $reason = 'OPD Discount';
                            $credit_amount = round($result_row->total_discount_amt);
                            $debit_amount = 0;
                            $remarks = $post_data['remarks'];
                            $payment_mode = NULL;
                            $bank_id = '';
                            $cheque_date = '';
                            $check_number = '';
                            $online_payment_type_id = '';
                            $online_card_number = '';
                            $online_bank_id = '';
                            $online_reference_no = '';
                           
                            HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        }
                        if($result_row->service_type=='IPD')
                        {
                            $ipid = @$result_row->opid_ipid;
                            $uhid = @$result_row->uhid;
                            $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                            $billNo = $ipd_consultation->appointment_number;
                            ##########  update opd service cart discount status if status approved
                            $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$uhid,'ipid'=>$ipid])->where('status','!=','6')->get();
                            $ipdTransaction = DB::table('ipd_transactions')->where(['uhid'=>$uhid,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance'])->sum('credit_amount');
                            
                            $distribute_service_charge = $ipdTransaction / count($ipdServiceCarts);
                            $distrubuteDiscountPercent = $result_row->discount_percent/count($ipdServiceCarts);
                            foreach($ipdServiceCarts as $ipdServiceCart)
                            {
                                ##########  if service discout amount is not empty or 0 then apply discount.
                                // $payable_service_charge = round($ipdServiceCart->ipd_service_charge - $distribute_service_charge);
                                $payable_service_charge = round($ipdServiceCart->service_charge);
                                $discount_amount = ($payable_service_charge * $distrubuteDiscountPercent) / 100;
                                $up['discount_status'] = 2;
                                $up['discount_by_user_id'] = Auth()->User()->id;
                                $up['discount_by_user_name'] = Auth()->User()->name;
                                $up['discount_remarks'] = $post_data['remarks'];
                                $up['discount_date'] = time();
                                $up['discount_percent'] = $distrubuteDiscountPercent;
                                $up['discount_amount'] = $discount_amount;
                                $up['discount_status'] = $dist_status;
                                IPD_Service_cart::where(['id'=>$ipdServiceCart->id])->update($up);
                            }
                            ##########  variable for ipd transactions
                            $receipt_no = 'CACICS'.time();
                            $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                            $balance_amt = $ipd_wallet_balance - $result_row->total_discount_amt;
                            $credit_amount = $result_row->total_discount_amt;
                            $debit_amount = 0;
                            $remarks = $post_data['remarks'];
                            $payment_mode = '';
                            $return_msg = 'Discount Applied Successfully.';
                            $transaction_type = 'Credit';
                            $reason = 'Hospital Discount';
                            $remarks = 'Add Balance';
                            $status = 1;
                            $bank_id = '';
                            $cheque_date = '';
                            $check_number = '';
                            $online_payment_type_id = '';
                            $online_card_number = '';
                            $online_bank_id = '';
                            $online_reference_no = '';
                            HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode, $bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo);
                            ##########  update ipd hospital wallet balance
                            $dbup['ipd_discount_percent'] = $result_row->discount_percent;
                            $dbup['ipd_discount_amount'] = $result_row->total_discount_amt;
                            $dbup['ipd_wallet_balance'] = $balance_amt;
                            $dbup['discount_status'] = $status;
                            IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update($dbup);
                        }
                    }
                    if($post_data['approve_status']=='reject')
                    {
                        $update['status'] = 2;
                        $status=2;
                        if($result_row->service_type=="OPD")
                        {
                            $opdService = OPD_Service::where(['id'=>$result_row->service_id])->update(['discount_status'=>0]);
                        }
                        if($result_row->service_type=='IPD')
                        {
                            $ipid = @$result_row->opid_ipid;
                            $uhid = @$result_row->uhid;
                            ##########  remove ipd disount 
                            IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update(['ipd_discount_percent'=>0,'ipd_discount_amount'=>0]);
                        }
                    }
                    ##########  update hospital discount status
                    Hospital_discount_approval::where(['status'=>0,'id'=>$id])->update(['status'=>$status]);
                    ##########  insert data in admin discount approvals table
                    $ins = new Admin_discount_approval;
                    $ins->dis_approval_rec_no = $result_row->receipt_no;
                    $ins->uhid = $result_row->uhid;
                    $ins->opid_ipid = $result_row->opid_ipid;
                    $ins->service_type = $result_row->service_type;
                    $ins->cart_service_order_id = $result_row->cart_service_order_id;
                    $ins->total_discount_amt = $result_row->total_discount_amt;
                    $ins->level_one_remark = $post_data['remarks'];
                    $ins->level_one_status = $status;
                    $ins->approved_by_id_level_one = Auth()->User()->id;
                    $ins->approved_by_name_level_one = Auth()->User()->name;
                    $ins->level_one_center_code = Auth()->User()->center_code;
                    $ins->level_one_timestamp = time();
                    $ins->status = $status;
                    $ins->save();
                });
                return redirect($page_data['page_url'])->with('success',"Discount ".$post_data['approve_status']." Successfully.");
            }
            else
            {
                $results = Hospital_discount_approval::where(['status'=>0])->get();
                return view('admin/transaction/discount_level_one',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id,'timestamp'=>$timestamp,'page_data'=>$page_data,'consultation'=>$consultation]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function refund_approval(Request $request)
    {
        $page_data = array("page_title" => "Refund Approval", "page_url" => "admin/transaction/approval/refund-approval",'store_url'=>'');
        // $page_data = get_current_page_data();
        $results = OPD_Refund::where(['status'=>0])->get();
        return view('admin/transaction/refund_approval',['results'=>$results,'page_data'=>$page_data]);
    }
    function refund_approval_detail(Request $request,$id,$timestamp)
    {
        $result_row = OPD_Refund::where(['status'=>0,'id'=>$id])->first();
        if($result_row)
        {
            $page_data = array("page_title" => "Refund Approval", "page_url" => "admin/transaction/approval/refund-approval",'store_url'=>"admin/transaction/approval/$id/refund-approval-detail/$timestamp");
            if($post_data = $request->all())
            {
                if($post_data['approve_status']=='approved')
                {
                    $update['status'] = 1;
                    $status=1;
                    if($result_row->service_mode=='service')
                    {
                        $cancel_order_ids = explode(', ',$result_row->cart_service_order_id);
                        DB::table('opd_service_carts')->whereIn('cancellation_order_id',$cancel_order_ids)->update(['refund_status'=>'1']);
                    }
                    if($result_row->service_mode=='package')
                    {
                       
                    }
                }
                if($post_data['approve_status']=='reject')
                {
                    $update['status'] = 2;
                    $status=2;
                    if($result_row->service_mode=='service')
                    {
                       
                    }
                    if($result_row->service_mode=='package')
                    {
                        $upPack['cancellation_receipt_no'] = '';
                        $upPack['cancellation_remarks'] = '';
                        $upPack['cancellation_status'] = '';
                        $upPack['cancellation_date'] = '';
                        $upPack['cancellation_by_user_id'] = '';
                        $upPack['cancellation_by_user_name'] = '';
                        $upPack['status'] = 1;
                        DB::table('opd_packages')->where(['receipt_no'=>$result_row->service_receipt_no])->Update($upPack);
                        DB::table('opd_package_carts')->where(['receipt_no'=>$result_row->service_receipt_no])->Update($upPack);
                    }
                }

                ##########  update opd refund status
                OPD_Refund::where(['status'=>0,'id'=>$id])->update($update);
                ##########  insert data in admin refund approval table
                $ins = new Admin_refund_approval;
                $ins->refund_request_id = $id;
                $ins->uhid = $result_row->uhid;
                $ins->opid_ipid = $result_row->opid_ipid;
                $ins->service_type = $result_row->service_type;
                $ins->cart_service_order_id = $result_row->cart_service_order_id;
                $ins->total_refund_amt = $result_row->total_refund_amt;
                $ins->remark = $post_data['remarks'];
                $ins->status = $status;
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->center_code = Auth()->User()->center_code;
                $ins->timestamp = time();
                $ins->save();
                return redirect('admin/transaction/approval/refund-approval')->with('success',"Refund Update successfully.");
            }
            else
            {
                $results = OPD_Refund::where(['status'=>0])->get();
                return view('admin/transaction/refund_approval',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'id'=>$id,'timestamp'=>$timestamp]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function pharmacy_discount_approval(Request $request)
    {
        $page_data = array("page_title" => "Pharmacy Discount Approval", "page_url" => "admin/transaction/approval/pharmacy-discount-approval",'store_url'=>'admin/transaction/store-login-creation');
        $pharmacy_discount_status = DB::table('admin_discount_permissions')->where('permission_type','pharmacy')->first();
        $results = DB::table('ph_sales')->where(['approval_status'=>2,'status'=>2])->get();
        return view('admin/transaction/pharmacy_discount_approval',['results'=>$results,'page_data'=>$page_data,'pharmacy_discount_status'=>$pharmacy_discount_status]);
    }
    function manage_pharmacy_intraStore_department_issue_scheme(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['schemes'] = AdminManagePhISDepartmentIssueScheme::where('id',1)->first();
        if($data = $request->post())
        {
            $dbUp['scheme_type'] = $data['scheme_type'];
            $dbUp['scheme_type_amt'] = $data['scheme_type_amt'];
            AdminManagePhISDepartmentIssueScheme::where('id',1)->update($dbUp);
            return redirect()->back()->with('success','Scheme Update Successfully.');
        }
        else
        {
            return view('admin/transaction/manage_pharmacy_intraStore_department_issue_scheme',['page_data'=>$page_data]);
        }
        
    }
    function pharmacy_discount_status(Request $request)
    {
        if($post_data = $request->all())
        {
            DB::table('admin_discount_permissions')->where('permission_type','pharmacy')->update(['permission'=>$post_data['discount_status']]);
            return redirect()->back()->with('success','Pharmacy Discount status update Successfully.');
        }
    }
    function manage_hospital_discount(Request $request)
    {
        $page_data = get_current_page_data();
        return view('admin/transaction/manage_hospital_discount',['page_data'=>$page_data]);
    }
    function hospital_discount_status(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['discount_type']=='opd_discount')
            {
                DB::table('admin_discount_permissions')->where('permission_type','OPD')->update(['permission'=>$post_data['opd_discount_status']]);
            }
            if($post_data['discount_type']=='ipd_discount')
            {
                DB::table('admin_discount_permissions')->where('permission_type','IPD')->update(['permission'=>$post_data['ipd_discount_status']]);
            }
            if($post_data['discount_type']=='hospital_discount')
            {
                DB::table('admin_discount_permissions')->where('permission_type','HospitalPharmacy')->update(['permission'=>$post_data['hospital_discount_status']]);
            }      
            return redirect()->back()->with('success','Pharmacy Discount status update Successfully.');
        }
    }
    function manage_pharmacy_sale_counter_status(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['result'] = AdminManagePharmacySaleCounterStatus::where(['permission_type'=>'Pharmacy'])->first();
        if($postData = $request->post())
        {
            AdminManagePharmacySaleCounterStatus::where(['permission_type'=>'Pharmacy'])->update(['permission'=>$postData['counter_status']]);
            return redirect()->back()->with('success','Status Update Successfully.');
        }
        else
        {
            return view('admin/transaction/manage_pharmacy_sale_counter_status',['page_data'=>$page_data]);
        }
    }
    function pharmacy_discount_detail(Request $request,$id)
    {
        $sale = DB::table('ph_sales')->where(['approval_status'=>2,'status'=>2,'id'=>$id])->first();
        if($sale)
        {
            $page_data = array("page_title" => "Pharmacy Discount Approval", "page_url" => "admin/transaction/approval/pharmacy-discount-approval",'store_url'=>'admin/transaction/approval/pharmacy-discount-detail/'.$id);
            if($post_data = $request->all())
            {
                if($post_data['approve_status']=='approved')
                {
                    $approve_status = 'approved';
                    $sale_update['approval_status'] = 3;
                    $sale_update['status'] = 3;
                    
                }
                if($post_data['approve_status']=='reject')
                {
                    $paid_amt = $sale->discount_amt + $sale->collect_amt;
                    $approve_status = 'reject';
                    $sale_update['approval_status'] = 4;
                    $sale_update['status'] = 1;
                    $sale_update['paid_amt'] = $paid_amt;

                    ########## variable for ph accounts
                    $user_id = Auth()->User()->id;
                    $user_name = Auth()->User()->name;
                    $wallet_balance = Auth()->User()->wallet_balance;
                    $order_type = 'Sale';
                    $order_receipt_no = $sale->receipt_no;
                    $transacton_type = 'credit';
                    $credit_amt = $paid_amt;
                    $debit_amt = 0;
                    $balance = $wallet_balance + $paid_amt;
                    $remarks = 'Sale Successfully after discount.';
                    ########## insert data in ph account table
                    store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks);
                    ########## update user wallet
                    update_user_wallet($user_id,$user_name,$balance);
                }
                ########## update ph sale table as per approval status
                DB::table('ph_sales')->where(['id'=>$id])->update($sale_update);
                ##########  insert data in sale discount approval table
                $dis_approval['sale_id'] = $id;
                $dis_approval['receipt_no'] = $sale->receipt_no;
                $dis_approval['approve_by_id'] = Auth()->User()->id;
                $dis_approval['approve_by_name'] = Auth()->User()->name;
                $dis_approval['approve_status'] = $approve_status;
                $dis_approval['net_amount'] = $sale->base_price;
                $dis_approval['discount_amt'] = $sale->discount_amt;
                $dis_approval['after_discount_amt'] = $sale->base_price - $sale->discount_amt;
                $dis_approval['remarks'] = $post_data['remarks'];
                $dis_approval['timestamp'] = time();
                DB::table('ph_sale_discount_approvals')->insert($dis_approval);
                return redirect('admin/transaction/approval/pharmacy-discount-approval')->with('success',"discount $approve_status successfully.");
            }
            else
            {
                
                $pharmacy_discount_status = DB::table('admin_discount_permissions')->where('permission_type','pharmacy')->first();
                $results = DB::table('ph_sales')->where(['approval_status'=>2,'status'=>2])->get();
                return view('admin/transaction/pharmacy_discount_approval',['results'=>$results,'page_data'=>$page_data,'pharmacy_discount_status'=>$pharmacy_discount_status,'sale'=>$sale,'id'=>$id]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    function manage_opd_ipd_discount(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            if($postData['type']=='OPD')
            {
                return redirect()->back()->with('error','Invalid ID.');
            }
            if($postData['type']=='IPD')
            {
                $hospitalDiscounts = Hospital_discount_approval::where(['opid_ipid'=>$postData['opid_ipid']])->get();
                $pharmacyDiscouts = Hospital_pharmacy_discount_approval::where(['ipid'=>$postData['opid_ipid']])->get();
                $ipdConsult = IPD_Consultation::where(['ip_id'=>$postData['opid_ipid'],'status'=>1])->first();
                if($hospitalDiscounts==true || $pharmacyDiscouts==true)
                {
                    if($ipdConsult==true)
                    {
                        return view('admin/transaction/manage_opd_ipd_discount',['page_data'=>$page_data,'hospitalDiscounts'=>$hospitalDiscounts,'postData'=>$postData,'pharmacyDiscouts'=>$pharmacyDiscouts]);
                    }
                    else
                    {
                        return redirect()->back()->with('success','Patient Already Discharged');
                    }
                }
                else
                {
                    return redirect()->back()->with('error','Invalid ID.');
                }
                
            }
        }
        else
        {
            return view('admin/transaction/manage_opd_ipd_discount',['page_data'=>$page_data]);
        }
    }
    function manage_scheme_discount(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            if($postData['type']=='OPD')
            {
                return redirect()->back()->with('error','Invalid ID.');
            }
            if($postData['type']=='IPD')
            {
                $hospitalDiscounts = DB::table('ipd_service_carts')->where(['ipid'=>$postData['opid_ipid']])->where('status','!=',6)->get();
                $ipdConsult = IPD_Consultation::where(['ip_id'=>$postData['opid_ipid'],'status'=>1])->first();
                if($ipdConsult==true)
                {

                    return view('admin/transaction/manage_scheme_discount',['page_data'=>$page_data,'hospitalDiscounts'=>$hospitalDiscounts,'postData'=>$postData,'pharmacyDiscouts'=>$pharmacyDiscouts,'ipdConsult'=>$ipdConsult]);
                }
                else
                {
                    return redirect()->back()->with('success','Patient Already Discharged');
                }
                
            }
        }
        else
        {
            return view('admin/transaction/manage_scheme_discount',['page_data'=>$page_data]);
        }
    }
    function update_scheme_discount(Request $request)
    {
        $postData = $request->all();
        // print_r($postData);die();
        
        $response = [];
        $qry = DB::table('ipd_service_carts')->where(['ipid'=>$postData['ipid'],'id'=>$postData['service_cart_id']])->where('status','!=',6)->first();
        if($qry==true)
        {
            if($postData['discount_percent']<=100)
            {
                $discount_amt = ($qry->service_charge * $postData['discount_percent']) /100;
                $service_discount_amount = $qry->service_charge - $discount_amt;
                DB::table('ipd_service_carts')->where(['ipid'=>$postData['ipid'],'id'=>$postData['service_cart_id']])->where('status','!=',6)->update(['ipd_service_charge'=>round($service_discount_amount)]);
                $response = [
                    'msg' => 'Discount Applied Successfully.',
                    'status'=>200,
                    'discount_amt' => $discount_amt,
                ];
            }
            else
            {
                $response = [
                    'msg' => 'Invalid Discount Percentage.',
                    'status'=>202
                ];
            }
        }
        else
        {
            $response = [
                'msg' => 'Invalid Service',
                'status'=>201
            ];
        }
        return json_encode($response);
    }
    function cancel_opd_ipd_service(Request $request)
    {
        $postData = $request->all();
        
        $response = [];
        $ipd_serivce_cart = DB::table('ipd_service_carts')->where(['id'=>$postData['service_cart_id']])->first();
        if($ipd_serivce_cart==true)
        {
            $service_cart_order_id = $ipd_serivce_cart->order_id;
            $ipid = $ipd_serivce_cart->ipid;
            $uhid = $ipd_serivce_cart->uhid;
            ##########  if cart order id is valid then update ipd service
            // IPD_service::where(['receipt_no'=>$ipd_serivce_cart->receipt_no])->update(['cancellation_status'=>1,'cancellation_date'=>time()]);
            ##########  if cart order id is valid then update ipd service cart data
            $cancellation_order_id = 'C'.date('Y').time().mt_rand(00,99);
            $up['status'] = 6;
            $up['cancellation_receipt_no'] = 'C'.date('Y').time();
            $up['cancellation_order_id'] = $cancellation_order_id;
            $up['cancellation_remarks'] = 'Cancelled Service';
            $up['cancellation_date'] = time();
            $up['cancellation_by_user_id'] = Auth()->User()->id;
            $up['cancellation_by_user_name'] = Auth()->User()->name;
            DB::table('ipd_service_carts')->where(['order_id'=>$service_cart_order_id])->update($up);
            #########   after cancel cart service debit amount in doctor share commission
            ##########  check order id is valid in doctor transaction table
            // $order_mode = $this->order_mode;
            // $cart_order_id = $cancellation_order_id;
            // $order_type = 'OPD Service cancellation Comission';
            // $transacton_type = 'debit';
            // $doctor_transaction = $this->hospital_controller::get_doctor_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
            // if($doctor_transaction==true)
            // {
            //     ##########  if  condition is true then debit transaction in doctor transaction table
            //     $doctor_code = $doctor_transaction->member_code;
            //     $doctor_credit = 0;
            //     $doctor_debit = $doctor_transaction->credit;
            //     $doctor_remarks = 'Deduct amount in doctor Account.';
            //     $this->hospital_controller::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
            // }
            // #########   after cancel cart service debit amount in referral share commission
            // ##########  check order id is valid in referral_transactions table 
            // $referral_transaction = $this->hospital_controller::get_referal_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
            // if($referral_transaction==true)
            // {
            //     ########## if condition is true then debit transaction in referral_transation table
            //     $referral_code = $referral_code->referral_member_code;
            //     $referral_credit = 0;
            //     $referral_debit = $doctor_transaction->credit;
            //     $referral_remarks = 'Deduct amount in referral Account.';
            //     $this->hospital_controller::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
            // }
            // ##########   get ipd consulation from hospital controller
            // $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
            // $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
            // $billNo = $ipd_consultation->appointment_number;
            // ##########  insert data in ipd transaction table
            // $balance_amt = $ipd_wallet_balance - $ipd_serivce_cart->ipd_service_charge;
            // $receipt_no = $cancellation_order_id;
            // $transaction_type = 'Debit';
            // $reason = 'IPD Service Cancellation';
            // $credit_amount = $ipd_serivce_cart->ipd_service_charge;
            // $debit_amount = 0;
            // $balance_amt = $balance_amt;
            // $remarks = 'IPD Service Cancellation.';
            // $payment_mode = 'Cash';
            // $bank_id = '';
            // $cheque_date = '';
            // $check_number = '';
            // $online_payment_type_id = '';
            // $online_card_number = '';
            // $online_bank_id = '';
            // $online_reference_no = '';
            // $status = 1;
            // HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
            // ########## update ipd wallet balance
            // $up_ipd['ipd_wallet_balance'] = $balance_amt;
            // HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
            $response = [
                'status'=>200,
                'msg'=>'Service Cancelled successfully.'
            
            ];
        }
        else
        {
            $response = [
                'msg' => 'Invalid Service',
                'status'=>201
            ];
        }
        return json_encode($response);
    }
    function reject_opd_ipd_discount(Request $request)
    {
        if($postData = $request->post())
        {
            $hospitalDiscount = Hospital_discount_approval::where(['id'=>$postData['hospital_discount_id'],'receipt_no'=>$postData['hospital_discount_receipt_no']])->first();
            $pharmacyDiscout = Hospital_pharmacy_discount_approval::where(['id'=>$postData['hospital_discount_id'],'request_id'=>$postData['hospital_discount_receipt_no']])->first();
            if($postData['type']=='IPD')
            {
                if($postData['discount_for']=='hospital' && $hospitalDiscount==true)
                {
                    if($hospitalDiscount->service_name=='service')
                    {
                        $up['discount_by_user_id'] = NULL;
                        $up['discount_by_user_name'] = NULL;
                        $up['discount_remarks'] = NULL;
                        $up['discount_date'] = NULL;
                        $up['discount_percent'] = NULL;
                        $up['discount_amount'] = NULL;
                        $up['discount_status'] = 0;
                        ##########  update ipd service cart data
                        DB::table('ipd_service_carts')->where(['uhid'=>$hospitalDiscount->uhid,'ipid'=>$hospitalDiscount->opid_ipid])->update($up);
                        ##########  get ipd service cart data
                        $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$hospitalDiscount->uhid,'ipid'=>$hospitalDiscount->opid_ipid])->where('status','!=',6)->get();
                        $totalServiceAmount = 0;
                        foreach($ipdServiceCarts as $ipdServiceCart)
                        {
                            $totalServiceAmount += $ipdServiceCart->service_charge;
                        }
                        ##########  update ipd discount status & wallet balance amount  
                        $constUp['ipd_discount_percent'] = 0.00;
                        $constUp['ipd_discount_amount'] = 0.00;
                        $constUp['ipd_wallet_balance'] = round($totalServiceAmount);
                        IPD_Consultation::where(['ip_id'=>$hospitalDiscount->opid_ipid,'member_code'=>$hospitalDiscount->uhid])->update($constUp);
                    }
                    if($hospitalDiscount->service_name=='package')
                    {
                        $packageUp['discount_percent'] = 0;
                        $packageUp['discount_amount'] = 0;
                        IpdTpaPacakageCart::where(['ipid'=>$hospitalDiscount->opid_ipid])->update($packageUp);
                    }
                    ##########  update admin discount approval status  
                    Admin_discount_approval::where(['dis_approval_rec_no'=>$hospitalDiscount->receipt_no])->update(['status'=>2]);
                    ##########  update hospita discount approval status  
                    Hospital_discount_approval::where(['id'=>$postData['hospital_discount_id']])->update(['status'=>2]);
                    
                    return redirect()->back()->with('success','IPD Hospital Discount Rejected Successfully');
                }
                if($postData['discount_for']=='pharmacy' && $pharmacyDiscout==true)
                {
                    Hospital_pharmacy_discount_approval::where(['id'=>$pharmacyDiscout->id])->update(['status'=>2]);
                    ##########  get array form ph_intra_store_issue_to_patient_carts table by ipid, uhid
                    $upDis['discount_type'] = 0.00;
                    $upDis['discount_type_amt'] = 0.00;
                    $upDis['discount_amount'] = 0.00;
                    $items = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$pharmacyDiscout->ipid,'uh_id'=>$pharmacyDiscout->uhid])->update($upDis);
                    $item = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$pharmacyDiscout->ipid,'uh_id'=>$pharmacyDiscout->uhid])->sum('sale_item_amount');
                    ##########  update ipd_consultation ipd_pharmacy_Wallet_balance
                    $ipd_consultation =  HospitalController::get_ipd_consultation($pharmacyDiscout->ipid,$pharmacyDiscout->uhid);
                    $constUp['ipd_pharmacy_discount_percent'] = 0.00;
                    $constUp['ipd_pharmacy_discount_amount'] = 0.00;
                    $constUp['ipd_pharmacy_wallet_balance'] = round($item);
                    IPD_Consultation::where(['ip_id'=>$pharmacyDiscout->ipid,'member_code'=>$pharmacyDiscout->uhid])->update($constUp);
                    return redirect()->back()->with('success','IPD Pharmacy Discount Rejected Successfully');
                }
            }
        }
    }

    function hospital_pharmacy_discount_approval(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Hospital_pharmacy_discount_approval::where(['status'=>0])->get();
        return view('admin/transaction/hospital_pharmacy_discount_approval',['results'=>$results,'page_data'=>$page_data]);
    }
    function hospital_pharmacy_discount_detail(Request $request,$id,$timestamp)
    {
        $page_data = get_current_page_data();
        $results = Hospital_pharmacy_discount_approval::where(['status'=>0])->get();
        $result_row = Hospital_pharmacy_discount_approval::where(['status'=>0,'id'=>$id])->first();
        if($result_row)
        {
            $ipid = $result_row->ipid;
            $uhid = $result_row->uhid;
            $pharmacy_total_discount_amt = 0;
            $pharmacy_total_amount = 0;
            if($post_data = $request->all())
            {
                // dd($post_data);
                $approve_status = $post_data['action'];
                if($post_data['action']=='approved')
                {
                    $up['status'] = 1;
                    $up['approval_status'] = $post_data['action'];
                    $up['status_remarks'] = $post_data['remarks'];
                    $up['status_change_by_id'] = Auth()->User()->id;
                    $up['status_change_by_name'] = Auth()->User()->name;
                    $up['status_timestamp'] = time();
                    Hospital_pharmacy_discount_approval::where(['status'=>0,'id'=>$id])->update($up);
                    ##########  get array form ph_intra_store_issue_to_patient_carts table by ipid, uhid
                    $items = DB::table('ph_intra_store_issue_to_patient_carts')->where(['ip_id'=>$ipid,'uh_id'=>$uhid])->get()->toArray();
                    for($i=0; $i<count($items); $i++)
                    {
                        $discount_amt = ($result_row->discount_percent * $items[$i]->sale_item_amount)/100;
                        
                        $upDis['discount_type'] = 'percent';
                        $upDis['discount_type_amt'] = $result_row->discount_percent;
                        $upDis['discount_amount'] = $discount_amt;
                        Ph_intra_store_issue_to_patient_cart::where(['ip_id'=>$ipid,'uh_id'=>$uhid,'order_id'=>$items[$i]->order_id])->update($upDis);
                        ##########  variable for total calculation
                        $pharmacy_total_discount_amt += $discount_amt;
                        $pharmacy_total_amount +=  $items[$i]->sale_item_amount;
                    }
                    ##########  update ipd_consultation ipd_pharmacy_Wallet_balance
                    $ipd_consultation =  HospitalController::get_ipd_consultation($result_row->ipid,$result_row->uhid);
                    $constUp['ipd_pharmacy_discount_percent'] = $result_row->discount_percent;
                    $constUp['ipd_pharmacy_discount_amount'] = $result_row->discount_amount;
                    $constUp['ipd_pharmacy_wallet_balance'] = $ipd_consultation->ipd_pharmacy_wallet_balance - $result_row->discount_amount;
                    IPD_Consultation::where(['ip_id'=>$result_row->ipid,'member_code'=>$result_row->uhid])->update($constUp);
                    
                    ##########  insert data in ipd pharmacy transaction table
                    $ins_txn = [
                        'receipt_no'    =>  $result_row->request_id ,
                        'uhid'  => $result_row->uhid,
                        'ipid'  => $result_row->ipid,
                        'reason'  => 'Pharmacy Discount',
                        'transaction_type' => 'debit',
                        'credit_amount' => 0,
                        'debit_amount'  => $result_row->discount_amount,
                        'balance_amt'   => $ipd_consultation->ipd_pharmacy_wallet_balance - $result_row->discount_amount,
                        'remarks'   => 'Discount Approved Successfully.'
                    ];
                    $this->hospital_controller::store_ipd_pharmacy_transaction($ins_txn);
                }
                if($post_data['action']=='reject')
                {
                    $up['status'] = 2;
                    $up['approval_status'] = $post_data['action'];
                    $up['status_remarks'] = $post_data['remarks'];
                    $up['status_change_by_id'] = Auth()->User()->id;
                    $up['status_change_by_name'] = Auth()->User()->name;
                    $up['status_timestamp'] = time();
                    Hospital_pharmacy_discount_approval::where(['status'=>0,'id'=>$id])->update($up);
                }
                return redirect('admin/transaction/approval/hospital-pharmacy-discount-approval')->with('success',"discount $approve_status successfully.");
            }
            else
            {
                return view('admin/transaction/hospital_pharmacy_discount_approval',['results'=>$results,'page_data'=>$page_data,'result_row'=>$result_row,'timestamp'=>$timestamp,'id'=>$id]);
            }
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }
    
    function intra_store_wise_rights(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['users'] = User::where('status',1)->get();
        $results = Ph_intra_store::orderBy('id','DESC')->get();
        return view('admin/intra_store_wise_rights',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_intra_store_by_user_id(Request $request)
    {
        if($post_data = $request->post())
        {
           
            $results = Ph_intra_store::orderBy('id','DESC')->get();
            $output = ''; $i=1;
            foreach($results as $result)
            {
                $row = Ph_intra_store_user_wise::where(['user_id'=>$post_data['request_id'],'intra_store_id'=>$result->id])->first();
                if($row)
                {
                    $checked = "checked";
                }
                else
                {
                    $checked = '';
                }
                $output .= '
                <tr>
                    <td><input type="checkbox" '.$checked.' name="intra_store_id[]" value="'.$result->id.'"></td>
                    <td>'.$i++.'</td>
                    <td>'.@$result->name.'</td>
                </tr>
                ';
            }
            echo $output;
        }
    }
    function store_user_right_for_intra_store(Request $request)
    {
        if($post_data = $request->post())
        {
            if(@$post_data['intra_store_id']!='')
            {
                Ph_intra_store_user_wise::where(['user_id'=>$post_data['user_id']])->delete();
                for($i=0; $i<count($post_data['intra_store_id']); $i++)
                {
                    $db = new Ph_intra_store_user_wise;
                    $db->user_id = $post_data['user_id'];
                    $db->intra_store_id = @$post_data['intra_store_id'][$i];
                    $db->center_code = Auth()->User()->center_code;
                    $db->create_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->timestamp = time();
                    $db->save();
                }
                return redirect()->back()->with('success','Data Added Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','Store Not Selected.');
            }
        }
    }
    function user_wise_departments(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['users'] = User::where('status',1)->get();
        $results = Hospital_sub_department::where('status',1)->orderBy('id','DESC')->get();
        return view('admin/user_wise_departments',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_user_department_by_user_id(Request $request)
    {
        if($post_data = $request->post())
        {
            $results = Hospital_sub_department::where('status',1)->orderBy('id','DESC')->get();
            $output = ''; $i=1;
            foreach($results as $result)
            {
                $row = Hospital_user_wise_department::where(['user_id'=>$post_data['request_id'],'department_id'=>$result->id])->first();
                if($row)
                {
                    $checked = "checked";
                }
                else
                {
                    $checked = '';
                }
                $output .= '
                <tr>
                    <td><input type="checkbox" '.$checked.' name="department_id[]" value="'.$result->id.'"></td>
                    <td>'.$i++.'</td>
                    <td>'.@$result->name.'</td>
                </tr>
                ';
            }
            echo $output;
        }
    }
    function store_user_wise_departments(Request $request)
    {
        if($post_data = $request->post())
        {
            if(@$post_data['department_id']!='')
            {
                Ph_intra_store_user_wise::where(['user_id'=>$post_data['user_id']])->delete();
                for($i=0; $i<count($post_data['department_id']); $i++)
                {
                    $db = new Hospital_user_wise_department;
                    $db->user_id = $post_data['user_id'];
                    $db->department_id = @$post_data['department_id'][$i];
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->time_stamps = time();
                    $db->status = 1;
                    $db->save();
                }
                return redirect()->back()->with('success','Data Added Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','Store Not Selected.');
            }
        }
    }
}
