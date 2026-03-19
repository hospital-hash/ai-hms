<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;


use App\Models\HR_Payroll\Designation_master;
use App\Models\HR_Payroll\Doctor_specialty;
use App\Models\HR_Payroll\Hospital_department;
use App\Models\HR_Payroll\Hospital_sub_department;
use App\Models\HR_Payroll\Clinical_master;
use App\Models\User;
use App\Models\User_detail;
use App\Models\Member;
use App\Models\Member_detail;
use App\Models\{
    member_role,Doctor_unit, UserType,UserDepartment, Designation
};
use Illuminate\Validation\Rule;


use DB;
error_reporting(0);
class EmployeeController extends Controller
{
    function department_master(Request $request)
    {
        $page_data = array("page_title" => "Department Master", "page_url" => "hr-payroll/employee/department-master");
        if($request->has('page'))
        {
            $results = DB::table('roles')->where('status',1)->paginate(15);
            return view('hr_payroll/department_master')->with(['results'=>$results,'page_data'=>$page_data]);
        }
        if($post_data = $request->all())
        {
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = DB::table('roles')->where('status',1)->paginate(15);
            // return view('hr_payroll/department_master',['results'=>$results,'page_data'=>$page_data]);
        }
        return view('hr_payroll/department_master')->with(['results'=>$results,'page_data'=>$page_data]);
    }
    ##########  start designation master
    function designation_master(Request $request)
    {
        $page_data = array("page_title" => "Designation Master", "page_url" => "hr-payroll/employee/designation-master",'store_url'=>'hr-payroll/employee/store-designation-master');
        $results = Designation_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_designation_master(Request $request)
    {
        $page_data = array("page_title" => "Designation Master", "page_url" => "hr-payroll/employee/designation-master",'store_url'=>'hr-payroll/employee/store-designation-master');
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            if(@$post_data['overtime'])
            {
                $overtime = @$post_data['overtime'];
            }
            else
            {
                $overtime = 'false';
            }
            if(@$post_data['vaccination'])
            {
                $vaccination = @$post_data['vaccination'];
            }
            else
            {
                $vaccination = 'false';
            }
            // echo $vaccination;
            // dd($post_data);
            //////////  insert data //////////
            $db = new Designation_master;
            $db->name = $post_data['name'];
            $db->overtime = $overtime;
            $db->vaccination = $vaccination;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            return redirect('hr-payroll/employee/designation-master');
        }
    }
    function designation_master_status(Request $request,$id)
    {
        $row = Designation_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Designation_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Designation Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Designation_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Designation Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function designation_master_update(Request $request,$id)
    {
        $page_data = array("page_title" => "Designation Master", "page_url" => "hr-payroll/employee/designation-master",'update_url'=>'hr-payroll/employee/designation-master-update/'.$id);
        if($post_data = $request->all())
        {
             //////////  form validation //////////
             $request->validate([
                'name'  => 'required',
            ]);
            if(@$post_data['overtime'])
            {
                $overtime = @$post_data['overtime'];
            }
            else
            {
                $overtime = 'false';
            }
            if(@$post_data['vaccination'])
            {
                $vaccination = @$post_data['vaccination'];
            }
            else
            {
                $vaccination = 'false';
            }
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            $db['overtime'] = $overtime;
            $db['vaccination'] = $vaccination;
            Designation_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Designation_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Designation_master::where('id',$id)->first();
            return view('hr_payroll/designation_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function designation_master_delete(Request $request,$id)
    {
        Designation_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Designation Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end designation master
    function designation_unit_master(Request $request,$dep_id="")
    {
        if($dep_id)
        {
            $page_data = array("page_title" => "Unit Master", "page_url" => "hr-payroll/employee/designation-unit-master/$dep_id","store_url"=>"hr-payroll/employee/store-designation-unit-master/$dep_id");
        }
        else
        {
            $page_data = array("page_title" => "Unit Master", "page_url" => "hr-payroll/employee/store-unit-master","store_url"=>"hr-payroll/employee/store-unit-master");
        }
        
        $results = DB::table('doctor_units as du')->select('du.id','unit_name','du.department_id as du_dep_id','du.status','du.created_at','du.updated_at','hsd.name as department_name')->leftJoin('hospital_sub_departments as hsd','du.department_id','=','hsd.id')->whereIn('du.status',[0,1])->orderBy('du.id','DESC')->get();
        return view('hr_payroll/designation_unit_master',['results'=>$results,'page_data'=>$page_data,'dep_id'=>$dep_id]);
    }
    function store_designation_unit_master(Request $request,$dep_id="")
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            if($dep_id)
            {
                $request->validate([
                    'name'  => 'required',
                ]);
            }
            else
            {
                $request->validate([
                    'name'  => 'required',
                    'department_id'  => 'required',
                ]);
                $dep_id = $request->department_id;
            }
            
            $check = Doctor_unit::where(['unit_name'=>$request->name])->whereIn('status',[0,1])->first();
            if($check==true)
            {
                return redirect()->back()->with('error','Unit Already Exist.');
            }
            else
            {

                $User = new Doctor_unit;
                $User->department_id = $dep_id;
                $User->unit_name = $request->name;
                $User->status = ($request->status==1 ? 1 : 0);
                $User->timestamp = time();
                $User->save();
                // insert data into user detail table with user id
                return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
            }
        }
    }
    function update_designation_unit_master(Request $request,$dep_id,$id)
    {
        $page_data = get_current_page_data();
        $page_data = array("page_title" => "Employee Master", "page_url" => "hr-payroll/employee/employee-master",'store_url'=>'hr-payroll/employee/store-employee-master','update_url'=>'hr-payroll/employee/designation-unit-master-update/'.$dep_id.'/'.$id);
        $results = DB::table('doctor_units as du')->select('du.id','unit_name','du.department_id as du_dep_id','du.status','du.created_at','du.updated_at','hsd.name as department_name')->leftJoin('hospital_sub_departments as hsd','du.department_id','=','hsd.id')->whereIn('du.status',[0,1])->orderBy('du.id','DESC')->get();
        if($post_data = $request->all())
        {
            
            $request->validate([
                'name'  => 'required',
                'department_id'  => 'required',
            ]);
            $dep_id = $request->department_id;
            $check = Doctor_unit::where(['unit_name'=>$request->name])->whereIn('status',[0,1])->first();
            if($check==true)
            {
                return redirect()->back()->with('error','Unit Already Exist.');
            }
            else
            {

                $data['department_id'] = $dep_id;
                $data['unit_name'] = $request->name;
                $data['status'] = ($request->status==1 ? 1 : 0);
                Doctor_unit::where(['id'=>$id])->update($data);
                // insert data into user detail table with user id
                return redirect("hr-payroll/employee/unit-master")->with('success',$page_data['page_title'].' Update Successfully.');
            }
        }
        else
        {
            $row = Doctor_unit::where('id',$id)->first();
            return view('hr_payroll/designation_unit_master',['results'=>$results,'page_data'=>$page_data,'dep_id'=>$dep_id,'row'=>$row,'id'=>$id]);
        }
    }
    function designation_unit_master_delete(Request $request,$dep_id,$id)
    {
        Doctor_unit::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Unit Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  start employee master
    function employee_master(Request $request)
    {
        $page_data = array("page_title" => "Employee Master", "page_url" => "hr-payroll/employee/employee-master",'store_url'=>'hr-payroll/employee/store-employee-master');
        $results = User::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/employee_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_employee_master(Request $request)
    {
        $page_data = array("page_title" => "Employee Master", "page_url" => "hr-payroll/employee/employee-master",'store_url'=>'hr-payroll/employee/store-employee-master');
        if($post_data = $request->all())
        {
            
            $request->validate([
                'category_code_id'  => 'required',
                'role_id'  => 'required',
                'designation_id'  => 'required',
                'sir_name'  => 'required',
                'name'  => 'required',
                'dob'  => 'required',
                'gnder_id'  => 'required',
                'marital_id'  => 'required',
            ]);
            $check = User::where(['email'=>$post_data['email'],'mobile'=>$post_data['mobile']])->first();
            if($check==true)
            {
                return redirect()->back()->with('error','Email ID or Mobile Number Already registered.');
            }
            else
            {

                $categoryCode = get_category_code_by_id($post_data['category_code_id'])->name;
                // insert data into user table
                $User = new User;
                $User->member_type = 'employee';
                $User->center_code = website_setting()->model;
                $User->center_name = website_setting()->model;
                $User->category_id = $post_data['category_code_id'];
                $User->employee_code = substr($categoryCode,0,3).time();
                // $User->role_id = $post_data['role_id'];
                $User->designation_id = $post_data['designation_id'];
                $User->sir_name = $post_data['sir_name'];
                $User->name = strtoupper($post_data['name']);
                $User->dob = $post_data['dob'];
                $User->age = $post_data['age'];
                $User->gnder_id = $post_data['gnder_id'];
                $User->email = $post_data['email'];
                $User->mobile = $post_data['mobile'];
                $User->save();
                // insert data into user detail table with user id
                $userDetail = new User_detail;
                $userDetail->user_id = $User->id;
                $userDetail->dob = $post_data['dob'];
                $userDetail->gender_id = $post_data['gnder_id'];
                $userDetail->marital_id = $post_data['marital_id'];
                $userDetail->guardian_of = $post_data['guardian_of'];
                $userDetail->guardian_name = $post_data['guardian_name'];
                $userDetail->joining_date = $post_data['joining_date'];
                $userDetail->religion_id = $post_data['religion_id'];
                $userDetail->email = $post_data['email'];
                $userDetail->experience_year = $post_data['experience_year'];
                $userDetail->experience_month = $post_data['experience_month'];
                $userDetail->mobile = $post_data['mobile'];
                $userDetail->esic_no = $post_data['esic_no'];
                $userDetail->pan_no = $post_data['pan_no'];
                $userDetail->ext_no = $post_data['ext_no'];
                $userDetail->report_to = $post_data['report_to'];
                $userDetail->emr_contact_person = $post_data['emr_contact_person'];
                $userDetail->emr_contact_mobile = $post_data['emr_contact_mobile'];
                $userDetail->nature_of_emp = $post_data['nature_of_emp'];
                $userDetail->medical_insurance_no = $post_data['medical_insurance_no'];
                $userDetail->nominee_name = $post_data['nominee_name'];
                $userDetail->nominee_relation = $post_data['nominee_relation'];
                $userDetail->timestamp = time();
                $userDetail->save();
                return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
            }
        }

    }
    function employee_master_status(Request $request,$id)
    {
        $row = User::where(['id'=>$id])->first();
        if($row->status==1)
        {
            User::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Employee Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            User::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Employee Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function employee_master_update(Request $request,$id)
    {
        $page_data = array("page_title" => "Employee Master", "page_url" => "hr-payroll/employee/employee-master",'store_url'=>'hr-payroll/employee/store-employee-master','update_url'=>'hr-payroll/employee/employee-master-update/'.$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'category_code_id'  => 'required',
                'role_id'  => 'required',
                'designation_id'  => 'required',
                'sir_name'  => 'required',
                'name'  => 'required',
                'dob'  => 'required',
                'gnder_id'  => 'required',
                'marital_id'  => 'required',
            ]);

            $check = User::where(['email'=>$post_data['email'],'mobile'=>$post_data['mobile'],'id'=>$id])->first();
            if($check==true)
            {
                $categoryCode = get_category_code_by_id($post_data['category_code_id'])->name;
                // insert data into user table
                $User['category_id'] = $post_data['category_code_id'];
                $User['designation_id'] = $post_data['designation_id'];
                $User['sir_name'] = $post_data['sir_name'];
                $User['name'] = strtoupper($post_data['name']);
                $User['dob'] = $post_data['dob'];
                $User['age'] = $post_data['age'];
                $User['gnder_id'] = $post_data['gnder_id'];
                $User['email'] = $post_data['email'];
                $User['mobile'] = $post_data['mobile'];
                User::where('id',$id)->update($User);
                // insert data into user detail table with user id
                // $userDetail->user_id = $User->id;
                $userDtl = User_detail::where('user_id',$id)->first();
                if($userDtl)
                {
                    $userDetail['dob'] = $post_data['dob'];
                    $userDetail['gender_id'] = $post_data['gnder_id'];
                    $userDetail['marital_id'] = $post_data['marital_id'];
                    $userDetail['guardian_of'] = $post_data['guardian_of'];
                    $userDetail['guardian_name'] = $post_data['guardian_name'];
                    $userDetail['joining_date'] = $post_data['joining_date'];
                    $userDetail['religion_id'] = $post_data['religion_id'];
                    $userDetail['email'] = $post_data['email'];
                    $userDetail['experience_year'] = $post_data['experience_year'];
                    $userDetail['experience_month'] = $post_data['experience_month'];
                    $userDetail['mobile'] = $post_data['mobile'];
                    $userDetail['esic_no'] = $post_data['esic_no'];
                    $userDetail['pan_no'] = $post_data['pan_no'];
                    $userDetail['ext_no'] = $post_data['ext_no'];
                    $userDetail['report_to'] = $post_data['report_to'];
                    $userDetail['emr_contact_person'] = $post_data['emr_contact_person'];
                    $userDetail['emr_contact_mobile'] = $post_data['emr_contact_mobile'];
                    $userDetail['nature_of_emp'] = $post_data['nature_of_emp'];
                    $userDetail['medical_insurance_no'] = $post_data['medical_insurance_no'];
                    $userDetail['nominee_name'] = $post_data['nominee_name'];
                    $userDetail['nominee_relation'] = $post_data['nominee_relation'];
                    User_detail::where('user_id',$id)->update($userDetail);
                }
                else
                {
                    $userDetail = new User_detail;
                    $userDetail->user_id = $id;
                    $userDetail->dob = $post_data['dob'];
                    $userDetail->gender_id = $post_data['gnder_id'];
                    $userDetail->marital_id = $post_data['marital_id'];
                    $userDetail->guardian_of = $post_data['guardian_of'];
                    $userDetail->guardian_name = $post_data['guardian_name'];
                    $userDetail->joining_date = $post_data['joining_date'];
                    $userDetail->religion_id = $post_data['religion_id'];
                    $userDetail->email = $post_data['email'];
                    $userDetail->experience_year = $post_data['experience_year'];
                    $userDetail->experience_month = $post_data['experience_month'];
                    $userDetail->mobile = $post_data['mobile'];
                    $userDetail->esic_no = $post_data['esic_no'];
                    $userDetail->pan_no = $post_data['pan_no'];
                    $userDetail->ext_no = $post_data['ext_no'];
                    $userDetail->report_to = $post_data['report_to'];
                    $userDetail->emr_contact_person = $post_data['emr_contact_person'];
                    $userDetail->emr_contact_mobile = $post_data['emr_contact_mobile'];
                    $userDetail->nature_of_emp = $post_data['nature_of_emp'];
                    $userDetail->medical_insurance_no = $post_data['medical_insurance_no'];
                    $userDetail->nominee_name = $post_data['nominee_name'];
                    $userDetail->nominee_relation = $post_data['nominee_relation'];
                    $userDetail->timestamp = time();
                    $userDetail->save();
                }
                return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','Employee not update yet. Email ID & mobile Number Can not be changed.');
            }



















            //////////  update data //////////
            $db['category_id'] = $post_data['category_code_id'];
            $db['employee_code'] = $post_data['employee_code'];
            $db['role_id'] = $post_data['role_id'];
            $db['designation_id'] = $post_data['designation_id'];
            $db['sir_name'] = $post_data['sir_name'];
            $db['name'] = $post_data['name'];
            $db['dob'] = $post_data['dob'];
            $db['age'] = $post_data['age'];
            $db['gnder_id'] = $post_data['gnder_id'];
            $db['marital_id'] = $post_data['marital_id'];
            $db['guardian_of'] = $post_data['guardian_of'];
            $db['guardian_name'] = $post_data['guardian_name'];
            $db['joining_date'] = $post_data['joining_date'];
            $db['religion_id'] = $post_data['religion_id'];
            $db['email'] = $post_data['email'];
            $db['experience_year'] = $post_data['experience_year'];
            $db['experience_month'] = $post_data['experience_month'];
            $db['mobile'] = $post_data['mobile'];
            $db['esic_no'] = $post_data['esic_no'];
            $db['pan_no'] = $post_data['pan_no'];
            $db['ext_no'] = $post_data['ext_no'];
            $db['report_to'] = $post_data['report_to'];
            $db['emr_contact_person'] = $post_data['emr_contact_person'];
            $db['emr_contact_mobile'] = $post_data['emr_contact_mobile'];
            $db['nature_of_emp'] = $post_data['nature_of_emp'];
            $db['medical_insurance_no'] = $post_data['medical_insurance_no'];
            $db['nominee_name'] = $post_data['nominee_name'];
            $db['nominee_relation'] = $post_data['nominee_relation'];
            User::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = User::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = DB::table('users')->join('user_details','users.id','=','user_details.user_id')->where(['users.id'=>$id])->first();
            return view('hr_payroll/employee_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function employee_master_delete(Request $request,$id)
    {
        User::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Employee Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  send employee master
    ##########  start doctor sepcility master
    function doctor_specialty_master(Request $request)
    {
        $page_data = array("page_title" => "Doctor Specialty", "page_url" => "hr-payroll/employee/doctor-specialty-master",'store_url'=>'hr-payroll/employee/store-doctor-specialty-master');
        $results = Doctor_specialty::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/doctor_specialty_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_doctor_specialty_master(Request $request)
    {
        $page_data = array("page_title" => "Doctor Specialty", "page_url" => "hr-payroll/employee/doctor-specialty-master",'store_url'=>'hr-payroll/employee/store-doctor-specialty-master');
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            // echo $vaccination;
            // dd($post_data);
            //////////  insert data //////////
            $db = new Doctor_specialty;
            $db->name = $post_data['name'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            return redirect('hr-payroll/employee/designation-master');
        }
    }
    function doctor_specialty_master_status(Request $request,$id)
    {
        $row = Doctor_specialty::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Doctor_specialty::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Doctor Specialty Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Doctor_specialty::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Doctor Specialty Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function doctor_specialty_master_update(Request $request,$id)
    {
        $page_data = array("page_title" => "Designation Master", "page_url" => "hr-payroll/employee/doctor-specialty-master",'update_url'=>'/hr-payroll/employee/doctor-specialty-master-update/'.$id);
        if($post_data = $request->all())
        {
             //////////  form validation //////////
             $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            Doctor_specialty::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Doctor_specialty::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Doctor_specialty::where('id',$id)->first();
            return view('hr_payroll/doctor_specialty_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function doctor_specialty_master_delete(Request $request,$id)
    {
        Doctor_specialty::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Doctor Specialty Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end doctor sepcility master
    ##########  start hospital sepcility master
    function hospital_specialty_master(Request $request)
    {
        $page_data = array("page_title" => "Hospital Department", "page_url" => "/hr-payroll/employee/hospital-specialty-master", 'store_url'=>'hr-payroll/employee/store-hospital-department');
        $results = Hospital_department::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/hospital_department',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_hospital_department(Request $request)
    {
        $page_data = array("page_title" => "Hospital Department", "page_url" => "/hr-payroll/employee/hospital-specialty-master", 'store_url'=>'hr-payroll/employee/store-hospital-department');
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            // echo $vaccination;
            // dd($post_data);
            //////////  insert data //////////
            $db = new Hospital_department;
            $db->name = $post_data['name'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            return redirect('hr-payroll/employee/hospital-specialty-master');
        }
    }
    function hospital_department_status(Request $request,$id)
    {
        $row = Hospital_department::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Hospital_department::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Hospital Department Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Hospital_department::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Hospital Department Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function hospital_department_update(Request $request,$id)
    {
        $page_data = array("page_title" => "Hospital Department", "page_url" => "/hr-payroll/employee/hospital-specialty-master",'update_url'=>'/hr-payroll/employee/hospital-department-update/'.$id);
        if($post_data = $request->all())
        {
             //////////  form validation //////////
             $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            Hospital_department::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Hospital_department::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Hospital_department::where('id',$id)->first();
            return view('hr_payroll/hospital_department',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function hospital_department_delete(Request $request,$id)
    {
        Hospital_department::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Hospital Department Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end hospital sepcility master
    ##########  start hospital sepcility master
    function hospital_sub_department(Request $request,$dep_id)
    {
        $page_data = array("page_title" => "Hospital Sub Department", "page_url" => "/hr-payroll/employee/hospital-sub-department/$dep_id", 'store_url'=>'hr-payroll/employee/store-hospital-sub-department/'.$dep_id,'dep_id'=>$dep_id);
        $results = Hospital_sub_department::whereIn('status',[0,1])->where('department_id',$dep_id)->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/hospital_sub_department',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_hospital_sub_department(Request $request,$dep_id)
    {
        $page_data = array("page_title" => "Hospital Sub Department", "page_url" => "/hr-payroll/employee/hospital-sub-department/$dep_id", 'store_url'=>'hr-payroll/employee/store-hospital-sub-department/'.$dep_id,'dep_id'=>$dep_id);
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            $applicable_for = implode(', ', $post_data['applicable_for']);
            //////////  insert data //////////
            $db = new Hospital_sub_department;
            $db->department_id = $dep_id;
            $db->applicable_for = $applicable_for;
            $db->name = ucfirst($post_data['name']);
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            return redirect('hr-payroll/employee/hospital-specialty-master');
        }
    }
    function hospital_sub_department_status(Request $request,$dep_id, $id)
    {
        $row = Hospital_sub_department::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Hospital_sub_department::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Hospital Sub Department Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Hospital_sub_department::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Hospital Sub Department Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function hospital_sub_department_update(Request $request,$dep_id, $id)
    {
        $page_data = array("page_title" => "Hospital Sub Department", "page_url" => "/hr-payroll/employee/hospital-sub-department/$dep_id", 'update_url'=>'/hr-payroll/employee/hospital-sub-department-update/'.$dep_id.'/'.$id, 'dep_id'=>$dep_id);
        if($post_data = $request->all())
        {
             //////////  form validation //////////
             $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $applicable_for = implode(', ', $post_data['applicable_for']);
            $db['applicable_for'] = $applicable_for;
            $db['name'] = $post_data['name'];
            Hospital_sub_department::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Hospital_sub_department::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = Hospital_sub_department::where('id',$id)->first();
            return view('hr_payroll/hospital_sub_department',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function hospital_sub_department_delete(Request $request,$id)
    {
        Hospital_department::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Hospital Department Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end hospital sepcility master
    ##########  start doctor master
    function doctor_master(Request $request)
    {
        $page_data = array("page_title" => "Doctor Master", "page_url" => "/hr-payroll/employee/doctor-master", 'store_url'=>'hr-payroll/employee/store-doctor-master/');
        $results = Member::select('id','first_name','last_name','middle_name','member_code','email','mobile','status','created_at','timestamp')->whereIn('status',[0,1])->where('member_role',1)->orderBy('id','DESC')->paginate(1000);
        return view('hr_payroll/doctor_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_doctor_master(Request $request)
    {
        $page_data = array("page_title" => "Doctor Master", "page_url" => "/hr-payroll/employee/doctor-master", 'store_url'=>'hr-payroll/employee/store-doctor-master/');
        if($post_data = $request->all())
        {

            // $request->validate([
            //     'name'  => 'required',
            // ]);
            $profile_photo = $request->file('profile_photo');
            if($request->hasFile('profile_photo'))
            {
                $profile_photo_name = @time().$profile_photo->getClientOriginalName();
                @$profile_photo->move("members/profile/",@time().$profile_photo->getClientOriginalName());
            }
            else
            {
                $profile_photo_name = '';
            }
            $member_signature = $request->file('member_signature');
            if($request->hasFile('member_signature'))
            {
                $member_signature_name = @time().$member_signature->getClientOriginalName();
                @$member_signature->move("members/signature/",@time().$member_signature->getClientOriginalName());
            }
            else
            {
                $member_signature_name = '';
            }
            //////////  insert data //////////
            $db = new Member;
            $db->member_role = 1;
            $db->member_code = $post_data['member_code'];
            $db->member_type = $post_data['member_type'];
            $db->first_name = $post_data['first_name'];
            $db->middle_name = $post_data['middle_name'];
            $db->last_name = $post_data['last_name'];
            $db->dob = $post_data['dob'];
            $db->age = $post_data['age'];
            $db->email = $post_data['email'];
            $db->gender_id = $post_data['gnder_id'];
            $db->marital_id = $post_data['marital_id'];
            $db->mobile = $post_data['mobile'];
            $db->other_mobile = $post_data['other_mobile'];
            $db->dr_specialty_id = $post_data['dr_specialty_id'];
            $db->department_id = $post_data['department_id'];
            $db->designation_id = $post_data['designation_id'];
            $db->unit = $post_data['unit'];
            $db->website = $post_data['website'];
            $db->device_id = $post_data['device_id'];
            $db->designation_detail = $post_data['designation_detail'];
            $db->report_varify = @$post_data['report_varify'];
            $db->opd = @$post_data['opd'];
            $db->admitted_doctor = @$post_data['admitted_doctor'];
            $db->operative = @$post_data['operative'];
            $db->current_salary = $post_data['current_salary'];
            $db->incentive_percent = $post_data['incentive_percent'];
            $db->profile_photo = $profile_photo_name;
            $db->member_signature = $member_signature_name;
            $db->timestamp = time();
            $db->save();
            $last_ins_id = DB::getPdo()->lastInsertId();
            $details_db = new Member_detail;
            $details_db->member_id = $last_ins_id;
            $details_db->guardian_of = $post_data['guardian_of'];
            $details_db->guardian_name = $post_data['guardian_name'];
            $details_db->joining_date = $post_data['joining_date'];
            $details_db->blood_group_id = $post_data['blood_group_id'];
            $details_db->height = $post_data['height'];
            $details_db->number_of_son = $post_data['number_of_son'];
            $details_db->number_of_daughter = $post_data['number_of_daughter'];
            $details_db->birth_mark = $post_data['birth_mark'];
            $details_db->religion_id = $post_data['religion_id'];
            $details_db->local_address = $post_data['local_address'];
            $details_db->country_id = $post_data['country_id'];
            $details_db->state_id = $post_data['state_id'];
            $details_db->city_id = $post_data['city_id'];
            $details_db->area = $post_data['area'];
            $details_db->pin_code = $post_data['pin_code'];
            $details_db->reg_no = $post_data['reg_no'];
            $details_db->dr_license_no = $post_data['dr_license_no'];
            $details_db->experience_year = $post_data['experience_year'];
            $details_db->experience_month = $post_data['experience_month'];
            $details_db->last_employer = $post_data['last_employer'];
            $details_db->last_designation = $post_data['last_designation'];
            $details_db->last_salary = $post_data['last_salary'];
            $details_db->basic_salary = $post_data['basic_salary'];
            $details_db->current_salary = $post_data['current_salary'];
            $details_db->incentive_percent = $post_data['incentive_percent'];
            $details_db->opd_incentive_percent = $post_data['opd_incentive_percent'];
            $details_db->ot_hospital_incentive_percent = $post_data['ot_hospital_incentive_percent'];
            $details_db->ot_pharmacy_incentive_percent = $post_data['ot_pharmacy_incentive_percent'];
            $details_db->personal_incentive_percent = $post_data['personal_incentive_percent'];
            $details_db->inter_department_incentive_percent = $post_data['inter_department_incentive_percent'];
            $details_db->pf_no = $post_data['pf_no'];
            $details_db->last_qualification = $post_data['last_qualification'];
            $details_db->pan_no = $post_data['pan_no'];
            $details_db->id_type = $post_data['id_type'];
            $details_db->id_number = $post_data['id_number'];
            $details_db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
    }
    function doctor_master_status(Request $request, $id)
    {
        $row = Member::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Member::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Doctor Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Member::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Doctor Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function doctor_master_update(Request $request, $id)
    {
        $page_data = array("page_title" => "Doctor Master", "page_url" => "/hr-payroll/employee/doctor-master", 'update_url'=>'/hr-payroll/employee/doctor-master-update/'.$id);

        if($post_data = $request->all())
        {
            //////////  update data //////////
            $profile_photo = $request->file('profile_photo');
            if($request->hasFile('profile_photo'))
            {
                $profile_photo_name = @time().$profile_photo->getClientOriginalName();
                @$profile_photo->move("members/profile/",@time().$profile_photo->getClientOriginalName());
            }
            else
            {
                $profile_photo_name = $post_data['old_profile_photo'];
            }
            $member_signature = $request->file('member_signature');
            if($request->hasFile('member_signature'))
            {
                $member_signature_name = @time().$member_signature->getClientOriginalName();
                @$member_signature->move("members/signature/",@time().$member_signature->getClientOriginalName());
            }
            else
            {
                $member_signature_name = $post_data['old_member_signature'];
            }
            // dd($post_data);
            //////////  insert data //////////
            // $db['member_code'] = $post_data['member_code'];
            $db['member_type'] = $post_data['member_type'];
            $db['first_name'] = $post_data['first_name'];
            $db['middle_name'] = $post_data['middle_name'];
            $db['last_name'] = $post_data['last_name'];
            $db['dob'] = $post_data['dob'];
            $db['age'] = $post_data['age'];
            $db['email'] = $post_data['email'];
            $db['gender_id'] = $post_data['gnder_id'];
            $db['marital_id'] = $post_data['marital_id'];
            $db['mobile'] = $post_data['mobile'];
            $db['other_mobile'] = $post_data['other_mobile'];
            $db['dr_specialty_id'] = $post_data['dr_specialty_id'];
            $db['department_id'] = $post_data['department_id'];
            $db['designation_id'] = $post_data['designation_id'];
            $db['unit'] = $post_data['unit'];
            $db['website'] = $post_data['website'];
            $db['device_id'] = $post_data['device_id'];
            $db['designation_detail'] = $post_data['designation_detail'];
            $db['report_varify'] = @$post_data['report_varify'];
            $db['opd'] = @$post_data['opd'];
            $db['admitted_doctor'] = @$post_data['admitted_doctor'];
            $db['operative'] = @$post_data['operative'];
            $db['current_salary'] = $post_data['current_salary'];
            $db['incentive_percent'] = $post_data['incentive_percent'];
            $db['profile_photo'] = $profile_photo_name;
            $db['member_signature'] = $member_signature_name;
            Member::where('id',$id)->update($db);
            $member_detail = Member_detail::where('member_id',$id)->first();
            if($member_detail)
            {
                ##########  update member details
                $details_db['guardian_of'] = $post_data['guardian_of'];
                $details_db['guardian_name'] = $post_data['guardian_name'];
                $details_db['joining_date'] = $post_data['joining_date'];
                $details_db['blood_group_id'] = $post_data['blood_group_id'];
                $details_db['height'] = $post_data['height'];
                $details_db['number_of_son'] = $post_data['number_of_son'];
                $details_db['number_of_daughter'] = $post_data['number_of_daughter'];
                $details_db['birth_mark'] = $post_data['birth_mark'];
                $details_db['religion_id'] = $post_data['religion_id'];
                $details_db['local_address'] = $post_data['local_address'];
                $details_db['country_id'] = $post_data['country_id'];
                $details_db['state_id'] = $post_data['state_id'];
                $details_db['city_id'] = $post_data['city_id'];
                $details_db['area'] = $post_data['area'];
                $details_db['pin_code'] = $post_data['pin_code'];
                $details_db['reg_no'] = $post_data['reg_no'];
                $details_db['dr_license_no'] = $post_data['dr_license_no'];
                $details_db['experience_year'] = $post_data['experience_year'];
                $details_db['experience_month'] = $post_data['experience_month'];
                $details_db['last_employer'] = $post_data['last_employer'];
                $details_db['last_designation'] = $post_data['last_designation'];
                $details_db['last_salary'] = $post_data['last_salary'];
                $details_db['basic_salary'] = $post_data['basic_salary'];
                $details_db['current_salary'] = $post_data['current_salary'];
                $details_db['incentive_percent'] = $post_data['incentive_percent'];
                $details_db['opd_incentive_percent'] = $post_data['opd_incentive_percent'];
                $details_db['ot_hospital_incentive_percent'] = $post_data['ot_hospital_incentive_percent'];
                $details_db['ot_pharmacy_incentive_percent'] = $post_data['ot_pharmacy_incentive_percent'];
                $details_db['personal_incentive_percent'] = $post_data['personal_incentive_percent'];
                $details_db['inter_department_incentive_percent'] = $post_data['inter_department_incentive_percent'];
                $details_db['pf_no'] = $post_data['pf_no'];
                $details_db['last_qualification'] = $post_data['last_qualification'];
                $details_db['pan_no'] = $post_data['pan_no'];
                $details_db['id_type'] = $post_data['id_type'];
                $details_db['id_number'] = $post_data['id_number'];
                Member_detail::where('member_id',$id)->update($details_db);
            }
            else
            {
                ##########  update member details
                $details_db['guardian_of'] = $post_data['guardian_of'];
                $details_db['guardian_name'] = $post_data['guardian_name'];
                $details_db['joining_date'] = $post_data['joining_date'];
                $details_db['blood_group_id'] = $post_data['blood_group_id'];
                $details_db['height'] = $post_data['height'];
                $details_db['number_of_son'] = $post_data['number_of_son'];
                $details_db['number_of_daughter'] = $post_data['number_of_daughter'];
                $details_db['birth_mark'] = $post_data['birth_mark'];
                $details_db['religion_id'] = $post_data['religion_id'];
                $details_db['local_address'] = $post_data['local_address'];
                $details_db['country_id'] = $post_data['country_id'];
                $details_db['state_id'] = $post_data['state_id'];
                $details_db['city_id'] = $post_data['city_id'];
                $details_db['area'] = $post_data['area'];
                $details_db['pin_code'] = $post_data['pin_code'];
                $details_db['reg_no'] = $post_data['reg_no'];
                $details_db['dr_license_no'] = $post_data['dr_license_no'];
                $details_db['experience_year'] = $post_data['experience_year'];
                $details_db['experience_month'] = $post_data['experience_month'];
                $details_db['last_employer'] = $post_data['last_employer'];
                $details_db['last_designation'] = $post_data['last_designation'];
                $details_db['last_salary'] = $post_data['last_salary'];
                $details_db['basic_salary'] = $post_data['basic_salary'];
                $details_db['pf_no'] = $post_data['pf_no'];
                $details_db['last_qualification'] = $post_data['last_qualification'];
                $details_db['pan_no'] = $post_data['pan_no'];
                $details_db['id_type'] = $post_data['id_type'];
                $details_db['id_number'] = $post_data['id_number'];
                $details_db['member_id'] = $id;
                Member_detail::insert($details_db);
            }
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else 
        {
            $results = Member::select('id','first_name','last_name','middle_name','member_code','email','mobile','status','created_at','timestamp')->whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = DB::table('members')->join('member_details', 'members.id', '=', 'member_details.member_id')->where(['members.id'=>$id])->first();
            if($row==false)
            {
                $row = Member::where('id',$id)->first();
            }
            return view('hr_payroll/doctor_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function  doctor_master_delete(Request $request,$id)
    {
        Member::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Doctor Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  start doctor feature #########
    function doctor_features(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Member::select('id','first_name','last_name','middle_name','member_code','current_salary','incentive_percent')->whereIn('status',[0,1])->where('member_role',1)->orderBy('id','DESC')->get();
        return view('hr_payroll/employee/doctor_features',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_doctor_features(Request $request)
    {
        if($request->post())
        {   
            for($i=0; $i<count($request->doctor_id); $i++)
            {
                $row = Member::select('id')->where(['id'=>$request->doctor_id[$i]])->first();
                if($row)
                {
                    $upData['current_salary'] = $request->salary[$i];
                    $upData['incentive_percent'] = $request->incentive[$i];
                    Member::select('id')->where(['id'=>$row->id])->update($upData);
                }
            }
        } 
        return redirect()->back()->with('success','Doctor Feature Update Successfully.');
    }
    ##########  end doctor sepcility master
    ##########  start clinic master
    function clinic_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_code'  => 'required',
                'service_name'  => 'required',
                'hospital_cost'  => 'required',
            ]);
            
            //////////  insert data //////////
            $db = new Service_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->sample_type_id = $post_data['sample_type_id'];
            $db->sm_code = $post_data['service_code'];
            $db->service_name = $post_data['service_name'];
            $db->hospital_cost = $post_data['hospital_cost'];
            $db->grade = $post_data['grade'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    ##########  start feedback master
    function feedback_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_code'  => 'required',
                'service_name'  => 'required',
                'hospital_cost'  => 'required',
            ]);
            
            //////////  insert data //////////
            $db = new Service_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->sample_type_id = $post_data['sample_type_id'];
            $db->sm_code = $post_data['service_code'];
            $db->service_name = $post_data['service_name'];
            $db->hospital_cost = $post_data['hospital_cost'];
            $db->grade = $post_data['grade'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    ##########  end feedback master
    ##########  start vaccination master
    function vaccination_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_code'  => 'required',
                'service_name'  => 'required',
                'hospital_cost'  => 'required',
            ]);
            
            //////////  insert data //////////
            $db = new Service_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->sample_type_id = $post_data['sample_type_id'];
            $db->sm_code = $post_data['service_code'];
            $db->service_name = $post_data['service_name'];
            $db->hospital_cost = $post_data['hospital_cost'];
            $db->grade = $post_data['grade'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    ##########  end vaccination master
    ##########  start letter master
    function letter_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'service_code'  => 'required',
                'service_name'  => 'required',
                'hospital_cost'  => 'required',
            ]);
            
            //////////  insert data //////////
            $db = new Service_master;
            $db->service_head_id = $post_data['service_head_id'];
            $db->sample_type_id = $post_data['sample_type_id'];
            $db->sm_code = $post_data['service_code'];
            $db->service_name = $post_data['service_name'];
            $db->hospital_cost = $post_data['hospital_cost'];
            $db->grade = $post_data['grade'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    ##########  start category code master
    function category_code_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end category code master
    ##########  start leave type master
    function leave_type_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end leave type master
    ##########  start holiday master
    function holiday_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end holiday master
    ##########  start shift master
    function shift_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end shift master
    ##########  start earning & deducation master
    function earning_deducation_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end earning & deducation master
    ##########  start salary breadup master
    function salary_breakup_master(Request $request)
    {
        $page_data = array("page_title" => "Service Master", "page_url" => "/hr_payroll/service-master");
        $results = Service_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('hr_payroll/designation_master',['results'=>$results,'page_data'=>$page_data]);
    
    }
    ##########  end salary breadup master
    ##########  start employee type master
    public function userType($id = null)
    {
        $data['page_data']['page_title'] = "Employee Types";
        $data['userTypes'] = UserType::whereNull('deleted_at')->latest()->paginate(10);
        $data['editUserType'] = $id ? UserType::findOrFail($id) : null;
        $data['id'] = $id;

        return view('hr_payroll.employee.master.user_types.index', $data);
    }

    public function userTypeStore(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                Rule::unique('user_types')->whereNull('deleted_at'),
            ],
        ]);

        UserType::create([
            'name' => $request->name,
            'status' => 1,
        ]);

        return redirect()->back()->with('success', 'User Type added successfully!');
    }

    public function userTypeUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                Rule::unique('user_types')->ignore($id)->whereNull('deleted_at'),
            ],
        ]);

        $userType = UserType::findOrFail($id);
        $userType->update([
            'name' => $request->name,
        ]);

        return redirect('hr-payroll/employee/user-types')->with('success', 'User Type updated successfully!');
    }

    public function userTypeChangeStatus($id)
    {
        $userType = UserType::findOrFail($id);
        $userType->status = $userType->status ? 0 : 1;
        $userType->save();

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    public function userTypeDestroy($id)
    {
        $userType = UserType::findOrFail($id);
        $userType->deleted_by = Auth()->User()->id ?? 1;
        $userType->save();
        $userType->delete();

        return redirect()->back()->with('success', 'User Type deleted successfully!');
    }
    ##########  end employee type master
    ##########  start user Department master
    public function userDepartment()
    {
        $departments = UserDepartment::with(['userType', 'designations'])
            ->orderByDesc('id')
            ->paginate(10);

        $userTypes = UserType::where('status', 1)->get();
        $designations = Designation::where('status', 1)->get();

        return view('hr_payroll.employee.master.user_departments.index', [
            'departments' => $departments,
            'userTypes' => $userTypes,
            'designations' => $designations,
            'id' => null
        ]);
    }

    public function userDepartmentStore(Request $request)
    {
        $request->validate([
            'user_type_id' => 'required|exists:user_types,id',
            'name' => 'required|string|max:255|unique:user_departments,name,NULL,id,deleted_at,NULL',
        ]);

        $department = UserDepartment::create([
            'user_type_id' => $request->user_type_id,
            'name' => $request->name,
            'status' => 1,
        ]);

        if ($request->designation_ids) {
            $department->designations()->sync($request->designation_ids);
        }

        return back()->with('success', 'Department created successfully.');

    }

    public function userDepartmentEdit($id)
    {
        $editDepartment = UserDepartment::with('designations')->findOrFail($id);
        $departments = UserDepartment::with(['userType', 'designations'])->orderByDesc('id')->paginate(10);
        $userTypes = UserType::where('status', 1)->get();
        $designations = Designation::where('status', 1)->get();
        $selectedDesignations = $editDepartment->designations->pluck('id')->toArray();

        return view('hr_payroll.employee.master.user_departments.index', compact(
            'departments', 'userTypes', 'designations', 'editDepartment', 'selectedDesignations'
        ))->with('id', $id);
    }

    public function userDepartmentUpdate(Request $request, $id)
    {
        $department = UserDepartment::findOrFail($id);

        $request->validate([
            'user_type_id' => 'required|exists:user_types,id',
            'name' => 'required|string|max:255|unique:user_departments,name,' . $id . ',id,deleted_at,NULL',
        ]);

        $department->update([
            'user_type_id' => $request->user_type_id,
            'name' => $request->name,
        ]);

        $department->designations()->sync($request->designation_ids ?? []);

        return redirect('hr-payroll/employee/user-department')->with('success', 'Department updated successfully.');
    }

    public function userDepartmentDestroy($id)
    {
        $department = UserDepartment::findOrFail($id);
        $department->deleted_by = Auth()->User()->id;
        $department->save();
        $department->delete();

        return back()->with('success', 'Department deleted successfully.');
    }

    public function userDepartmentStatus($id)
    {
        $department = UserDepartment::findOrFail($id);
        $department->status = !$department->status;
        $department->save();

        return back()->with('success', 'Status updated successfully.');
    }
    ##########  end user Department master

    public function designation()
    {
        $designations = Designation::orderBy('id', 'desc')->paginate(10);
        return view('hr_payroll.employee.master.designations.index', compact('designations'))
            ->with(['id' => null]);
    }

    public function designationStore(Request $request)
    {
        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('designations')->whereNull('deleted_at'),
            ],
        ]);

        Designation::create([
            'name' => $request->name,
            'status' => 1,
        ]);

        return redirect()->back()->with('success', 'Designation added successfully.');
    }

    public function designationEdit($id)
    {
        $editDesignation = Designation::findOrFail($id);
        $designations = Designation::orderBy('id', 'desc')->paginate(10);
        return view('hr_payroll.employee.master.designations.index', compact('editDesignation', 'designations'))
            ->with(['id' => $id]);
    }

    public function designationUpdate(Request $request, $id)
    {
        $designation = Designation::findOrFail($id);

        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('designations')->ignore($id)->whereNull('deleted_at'),
            ],
        ]);

        $designation->update(['name' => $request->name]);

        return redirect('hr-payroll/employee/user-designation')->with('success', 'Designation updated successfully.');
    }

    public function designationStatus($id)
    {
        $designation = Designation::findOrFail($id);
        $designation->status = $designation->status ? 0 : 1;
        $designation->save();

        return redirect()->back()->with('success', 'Designation status updated successfully.');
    }

    public function designationDelete($id)
    {
        $designation = Designation::findOrFail($id);
        $designation->delete();

        return redirect()->back()->with('success', 'Designation deleted successfully.');
    }
    

}
