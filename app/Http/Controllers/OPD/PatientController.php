<?php

namespace App\Http\Controllers\OPD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HospitalController;

use App\Models\Member;
use App\Models\Member_detail;
use App\Models\Consultation;
use App\Models\Consultation_type;
use App\Models\Patient;
use DB;
use Illuminate\Support\Facades\Crypt;


error_reporting(0);
class PatientController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->parameters = array('id'=>'','timestamp'=>'');
        $this->hospital_controller = new HospitalController;

    }
    function manage_patient(Request $request)
    {
        $page_data = array("page_title" => "Patient", "page_url" => "opd/manage-patient",'store_url'=>'opd/store-patient');
        $results = Patient::select('id','title','first_name','last_name','middle_name','patient_code','email','mobile','status','created_at','timestamp')->whereIn('status',[0,1])->where('patient_role',1)->orderBy('id','DESC')->paginate(15);
        return view('opd/manage_patient',['results'=>$results,'page_data'=>$page_data]);
    }
    function patient_list(Request $request)
    {
        $page_data = array("page_title" => "Patient", "page_url" => "opd/manage-patient",'store_url'=>'opd/store-patient');
        $results =Patient::select('id','title','first_name','last_name','middle_name','patient_code','email','mobile','status','created_at','timestamp')->whereIn('status',[0,1])->where('patient_role',1)->orderBy('id','DESC')->paginate(2000);
        return view('opd/patient_list',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_patient(Request $request)
    {
        $page_data = array("page_title" => "Patient", "page_url" => "opd/manage-patient",'store_url'=>'opd/store-patient');
        if($post_data = $request->all())
        {
            // $patient_code = get_today_order_id('UHID', 'patients');
            $patient_code = get_patient_current_uhid('UHID', 'patients');
            $patient = DB::table('patients')->where(['patient_code'=>$patient_code])->first();
            if($patient==false)
            {
                if($post_data['no_of_year']==null || $post_data['no_of_year']=='NaN')
                {
                    $no_of_year = 0;
                }
                else
                {
                    $no_of_year = @$post_data['no_of_year'].' Years';
                }
                if($post_data['no_of_month']==null || $post_data['no_of_month']=='NaN')
                {
                    $no_of_month = 0;
                }
                else
                {
                    $no_of_month = @$post_data['no_of_month'].' Months';
                }
                if($post_data['no_of_days']==null || $post_data['no_of_days']=='NaN')
                {
                    $no_of_days = 0;
                }
                else
                {
                    $no_of_days = @$post_data['no_of_days'].' Days';
                }
                $years = substr($no_of_year,0,3); $months = substr($no_of_month,0,3); $days = substr($no_of_days,0,3);
                $patientDob = getDateOfBirthByYYMMDD($years,$months,$days);
                $dob = ($post_data['dob']==true) ? $post_data['dob'] : $patientDob;
                //////////  insert data //////////
                $db = new Patient;
                $db->appt_no = mt_rand(0000000000,9999999999);
                $db->patient_role = 1;
                $db->patient_code = $patient_code;
                $db->appt_no = @$post_data['appt_number'];
                $db->title = @$post_data['title'];
                $db->first_name = strtoupper(@$post_data['first_name']);
                $db->middle_name = strtoupper(@$post_data['middle_name']);
                $db->last_name = strtoupper(@$post_data['last_name']);
                $db->dob = $dob;//@$post_data['dob'];
                $db->days = @$no_of_days;
                $db->months = @$no_of_month;
                $db->years = @$no_of_year;
                $db->age = @$no_of_year.' '.@$no_of_month.' '.@$no_of_days;
                $db->no_of_month_or_year = @$post_data['no_of_month_or_year'];
                $db->month_year = @$post_data['month_or_year'];
                $db->email = @$post_data['email'];
                $db->gender_id = @$post_data['gnder_id'];
                $db->marital_id = @$post_data['marital_id'];
                $db->occupation = strtoupper(@$post_data['occupation']);
                $db->mobile = @$post_data['mobile'];
                $db->other_mobile = @$post_data['other_mobile'];
                $db->scheme_id = @$post_data['scheme_id'];
                $db->remarks = ucfirst(@$post_data['remarks']);
                $db->guardian_of = @$post_data['guardian_of'];
                $db->guardian_name = strtoupper(@$post_data['guardian_name']);
                $db->blood_group_id = @$post_data['blood_group_id'];
                $db->religion_id = @$post_data['religion_id'];
                $db->local_address = strtoupper(@$post_data['local_address']);
                $db->country_id = @$post_data['country_id'];
                $db->state_id = @$post_data['state_id'];
                $db->city_id = @$post_data['city_id'];
                $db->area = @$post_data['area'];
                $db->pin_code = @$post_data['pin_code'];
                $db->pan_no = @$post_data['pan_no'];
                $db->id_type = @$post_data['id_type'];
                $db->id_number = @$post_data['id_number'];
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->patient_type = Auth()->User()->user_type;
                $db->timestamp = time();
                $db->save();
                $last_ins_id = $db->id;
                $encrypt_uhid = Crypt::encryptString($db->patient_code);
                ##########  insert data in hospital service transaction
                $data['patient_mode'] = 'OPD';
                $data['transaction_for'] = 'Patient Registration';
                $data['transaction_for_type'] ='';
                $data['transaction_for_id'] =$last_ins_id;
                $data['transaction_for_no'] = @$post_data['appt_number'];
                $data['uhid_wpid'] = $db->patient_code;
                $data['title_id'] = @$post_data['title'];
                $data['title_name'] = @$post_data['title'];
                $data['first_name'] = strtoupper(@$post_data['first_name']);
                $data['middle_name'] = strtoupper(@$post_data['middle_name']);
                $data['last_name'] = strtoupper(@$post_data['last_name']);
                $data['dob'] = @$post_data['dob'];
                $data['days'] = @$no_of_days;
                $data['month'] = @$no_of_month;
                $data['year'] = @$no_of_year;
                $data['age'] = @$no_of_year.' '.@$no_of_month.' '.@$no_of_days;
                $data['email_id'] = @$post_data['email'];
                $data['gender_id'] = @$post_data['gnder_id'];
                $data['gender_name'] = get_gender_by_id(@$post_data['gnder_id'])->name;
                $data['marital_id'] = @$post_data['marital_id'];
                $data['marital_name'] = get_maritals_by_id(@$post_data['marital_id'])->name;
                $data['occupation'] = strtoupper(@$post_data['occupation']);
                $data['mobile_no'] = @$post_data['mobile'];
                $data['company_id'] = @$post_data['scheme_id'];
                $data['company_name'] = get_company_by_id(@$post_data['scheme_id'])->credit_compay;
                $data['remkars'] = ucfirst(@$post_data['remarks']);
                $data['guardian_for_id'] = @$post_data['guardian_of'];
                $data['guardian_for_name'] = @$post_data['guardian_of'];
                $data['guardian_name'] = strtoupper(@$post_data['guardian_name']);
                $data['blood_group_id'] = @$post_data['blood_group_id'];
                $data['blood_group_name'] = get_blood_group_id(@$post_data['blood_group_id'])->name;
                $data['religion_id'] = @$post_data['religion_id'];
                $data['religion_name'] = get_religions_by_id(@$post_data['religion_id'])->name;
                $data['address'] = strtoupper(@$post_data['local_address']);
                $data['country_id'] = @$post_data['country_id'];
                $data['country_name'] = get_country_by_id(@$post_data['country_id'])->name;
                $data['state_id'] = @$post_data['state_id'];
                $data['state_name'] = get_state_by_id(@$post_data['state_id'])->name;
                $data['city_id'] = @$post_data['city_id'];
                $data['city_name'] = get_city_by_id(@$post_data['city_id'])->name;
                $data['area_id'] = @$post_data['area'];
                $data['area_name'] = get_area_with_pin_code_by_id(@$post_data['area'])->area_name;
                $data['pin_code'] = @$post_data['pin_code'];
                $data['pan_no'] = @$post_data['pan_no'];
                $data['id_type_id'] = @$post_data['id_type'];
                $data['id_type_name'] = get_id_type_by_id(@$post_data['id_type'])->name;
                $data['id_type_no'] = @$post_data['id_number'];
                $data['patient_type'] = Auth()->User()->user_type;
                $this->hospital_controller->store_data_in_hospital_service_transactions($data);
                $mobile = @$post_data['mobile'];
                $msg = "Dear ".@$post_data['first_name']." Your registration successfully done. UNITED";
                // send_mobile_sms($mobile,urlencode($msg));
                if($post_data['consultation_status']=='yes')
                {
                    return redirect('opd/'.$last_ins_id.'/opd-consultation/'.$encrypt_uhid)->with('success',$page_data['page_title'].' Registered Successfully.');
                }
                else
                {
                    return redirect()->back()->with('success',$page_data['page_title'].' Registered Successfully.');
                }
            }
            else
            {
                return redirect()->back()->with('error','patient already registered');
            }

            
        }
    }
    function patient_status(Request $request, $id)
    {
        $row = Patient::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Patient::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Doctor Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Patient::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Doctor Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function patient_update(Request $request, $id)
    {
        $page_data = array("page_title" => "Patient", "page_url" => "/opd/manage-patient", 'update_url'=>'/opd/patient-update/'.$id);
        $patient_row = Patient::where('id',$id)->first();
        if($patient_row)
        {
            if($post_data = $request->all())
            {
                $check_row = Patient::where(['id'=>$id,'patient_code'=>$patient_row->patient_code])->first();
                if($check_row)
                {
                    $no_of_year = @$post_data['no_of_year'];
                    $no_of_month = @$post_data['no_of_month'];
                    $no_of_days = @$post_data['no_of_days'];
                    
                    $years = substr($no_of_year,0,3); $months = substr($no_of_month,0,3); $days = substr($no_of_days,0,3);
                    $patientDob = getDateOfBirthByYYMMDD($years,$months,$days);
                    $dob = ($post_data['dob']==true) ? $post_data['dob'] : $patientDob;
                   
                   //////////  udpate data //////////
                    $db['title'] = @$post_data['title'];
                    $db['first_name'] = strtoupper(@$post_data['first_name']);
                    $db['middle_name'] = strtoupper(@$post_data['middle_name']);
                    $db['last_name'] = strtoupper(@$post_data['last_name']);
                    $db['dob'] = $dob;//@$post_data['dob'];
                    $db['days'] = @$no_of_days;
                    $db['months'] = @$no_of_month;
                    $db['years'] = @$no_of_year;
                    $db['age'] = @$no_of_year.' '.@$no_of_month.' '.@$no_of_days;
                    $db['no_of_month_or_year'] = @$post_data['no_of_month_or_year'];
                    $db['month_year'] = @$post_data['month_or_year'];
                    $db['email'] = @$post_data['email'];
                    $db['gender_id'] = @$post_data['gnder_id'];
                    $db['marital_id'] = @$post_data['marital_id'];
                    $db['occupation'] = strtoupper(@$post_data['occupation']);
                    $db['mobile'] = @$post_data['mobile'];
                    $db['other_mobile'] = @$post_data['other_mobile'];
                    $db['scheme_id'] = @$post_data['scheme_id'];
                    $db['remarks'] = ucfirst(@$post_data['remarks']);
                    $db['guardian_of'] = @$post_data['guardian_of'];
                    $db['guardian_name'] = strtoupper(@$post_data['guardian_name']);
                    $db['blood_group_id'] = @$post_data['blood_group_id'];
                    $db['religion_id'] = @$post_data['religion_id'];
                    $db['local_address'] = strtoupper(@$post_data['local_address']);
                    $db['country_id'] = @$post_data['country_id'];
                    $db['state_id'] = @$post_data['state_id'];
                    $db['city_id'] = @$post_data['city_id'];
                    $db['area'] = @$post_data['area'];
                    $db['pin_code'] = @$post_data['pin_code'];
                    $db['pan_no'] = @$post_data['pan_no'];
                    $db['id_type'] = @$post_data['id_type'];
                    $db['id_number'] = @$post_data['id_number'];
                    
                    Patient::where('id',$id)->update($db);
                    return redirect('admin/transaction/manage-opd/manage-patient')->with('success','Patient Update Successfully');
                    // return redirect('opd/manage-patient')->with('success',$page_data['page_title'].' Update Successfully.');
                }
                else
                {
                    return redirect()->back()->with('success','Invalid Patient.');
                }
            }
            else 
            {
                $results = Patient::select('id','first_name','last_name','middle_name','patient_code','email','mobile','status','created_at','timestamp')->whereIn('status',[0,1])->where('patient_role',1)->orderBy('id','DESC')->paginate(15);
                // $row = Member::where('id',$id)->first();
                $row = Patient::where('id',$id)->first();
                return view('opd/manage_patient',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
            }
        }
        
    }
    function  patient_delete(Request $request,$id)
    {
        Patient::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Patient Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function patient_search(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $flag=0;
            $query = Patient::query();
            if($post_data['patient_role'] != '')
            {
                $flag=1;
                $query->where(['patient_code'=>$post_data['patient_role']]);
            }
            if($post_data['first_name'] != '')
            {
                $flag=1;
                $query->where(['first_name'=>$post_data['first_name']]);
            }
            if($post_data['middle_name'] != '')
            {
                $flag=1;
                $query->where(['middle_name'=>$post_data['middle_name']]);
            }
            if($post_data['last_name'] != '')
            {
                $flag=1;
                $query->where(['last_name'=>$post_data['last_name']]);
            }
            if($post_data['gnder_id'] != '')
            {
                $flag=1;
                $query->where(['gender_id'=>$post_data['gnder_id']]);
            }
            if($post_data['marital_id'] != '')
            {
                $flag=1;
                $query->where(['marital_id'=>$post_data['marital_id']]);
            }
            if($post_data['country_id'] != '')
            {
                $flag=1;
                $query->where(['country_id'=>$post_data['country_id']]);
            }
            if($post_data['state_id'] != '')
            {
                $flag=1;
                $query->where(['state_id'=>$post_data['state_id']]);
            }
            if($post_data['city_id'] != '')
            {
                $flag=1;
                $query->where(['city_id'=>$post_data['city_id']]);
            }
            if($post_data['area'] != '')
            {
                $flag=1;
                $query->where(['area'=>$post_data['area']]);
            }
            if($post_data['scheme_id'] != '')
            {
                $flag=1;
                $query->where(['scheme_id'=>$post_data['scheme_id']]);
            }
            if($post_data['email'] != '')
            {
                $flag=1;
                $query->where(['email'=>$post_data['email']]);
            }
            if($post_data['mobile'] != '')
            {
                $flag=1;
                $query->where(['mobile'=>$post_data['mobile']]);
            }
            if($post_data['other_mobile'] != '')
            {
                $flag=1;
                $query->where(['other_mobile'=>$post_data['other_mobile']]);
            }
            if($post_data['id_type'] != '')
            {
                $flag=1;
                $query->where(['id_type'=>$post_data['id_type']]);
            }
            if($post_data['id_number'] != '')
            {
                $flag=1;
                $query->where(['id_number'=>$post_data['id_number']]);
            }
            if($flag==1)
            {
                $results = $query->orderBy('id','DESC')->get();
            }
            else
            {
                $results = [];
            }
            return view('opd/search_patient',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('opd/search_patient',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function get_patient_info(Request $request)
    {
        $response = array();
        $member_code = $request->get('member_code');
        $result = DB::table('patients')->where(['member_code'=>$member_code,'member_role'=>2])->first();
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$result,
                'msg'=>'Valid Patient'
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid Patient'
            ];
        }
        return json_encode($response);
    }
}
