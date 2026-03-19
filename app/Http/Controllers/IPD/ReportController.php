<?php

namespace App\Http\Controllers\IPD;

use App\Http\Controllers\IPD\MasterIPDController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Patient;
use DateInterval;
use DatePeriod;


use App\Models\Hospital_counter_collection;
use App\Models\Hospital_transaction;
use App\Models\IPD\{
    IPD_service_cart,
    IPD_service,
    IPD_transaction,
    IPD_Payment,
    IPD_Consultation,
    Bed_master,
    IPD_bed_transfer
};
use App\Models\OPD\{
    OPD_Consultation,
    OPD_cart,
    OPD_Service_cart,
    OPD_Service,
};
use App\Models\Pharmacy\{
    Ph_intra_store_issue_to_patient_cart,
};
use DB;
use DateTime;
use App\Http\Controllers\HospitalController;


error_reporting(0);
class ReportController extends MasterIPDController
{
    private $hospital_controller;
    public function __construct()
    {
        $this->hospital_controller = new HospitalController;
    }

    function old_ipd_interim_bill_report(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        $page_data['department'] = $this->get_hospital_sub_department();
        $page_data['company'] = $this->get_tpa_masters();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $consults = $query->where('status',1)->orderBy('id','DESC')->get();
            return view('ipd/ipd_interim_bill_report',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();
            return view('ipd/ipd_interim_bill_report',['consults'=>$consults,'page_data'=>$page_data]);
        }
    }
    function ipd_interim_bill_report(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        $page_data['department'] = $this->get_hospital_sub_department();
        $page_data['company'] = $this->get_tpa_masters();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $patientData =[];
            // Build query with proper eager loading
            $query = IPD_Consultation::with([
                'patient:id,patient_code,first_name,middle_name,last_name,mobile',
                'admittedDoctor:id,member_code,first_name,last_name',
                'subWard:id,name'
            ]);

            // Apply filters
            if (!empty($post_data['department_id'])) {
                $query->where('department_id', $post_data['department_id']);
            }

            if (!empty($post_data['company_id'])) {
                $query->where('company_id', $post_data['company_id']);
            }

            if (!empty($post_data['patient_type'])) {
                $query->where('consultation_type', $post_data['patient_type']);
            }

            // Execute query once
            $consults = $query->where('status', 1)
                ->orderByDesc('id')
                ->get();
            
            // Transform data with inline bill fetching
            $patientData = $consults->map(function ($result) {
                // Fetch bill for each patient (N+1 but unavoidable without batch method)
                $patientBill = $this->hospital_controller::get_ipd_current_ipd_bill_amount_by_ipid_uhid(
                    $result->ip_id, 
                    $result->member_code
                ) ?? [];
                 
                return [
                    'uhid' => $result->member_code,
                    'ipid' => $result->ip_id,
                    'patient_name' => $result->patient?->fullName() ?? 'N/A',
                    'mobile' => $result->patient?->mobile ?? '',
                    'doctor' => $result->admittedDoctor?->fullName() ?? 'N/A',
                    'department' => $result->department_name,
                    'doa' => $result->created_at,
                    'bed_ward' => $result->bed_name . ' / ' . ($result->subWard?->name ?? 'N/A'),
                    'company' => $result->company_name,
                    'hospital_bill' => $patientBill['totalHospitalServiceCharge'] ?? 0,
                    'pharmacy_bill' => $patientBill['totalPharmacyCharge'] ?? 0,
                    'package_amount' => $patientBill['totalPackageCharge'] ?? 0,
                    'bill_amount' => $patientBill['totalNetCharge'] ?? 0,
                    'paid_amount' => $patientBill['totalPaidAmount'] ?? 0,
                    'discount_amount' => $patientBill['totalHospitalDiscount'] ?? 0,
                    'refund_amount' => $patientBill['totalRefundAmount'] ?? 0,
                    'out_standing' => $patientBill['totalDueAmount'] ?? 0,
                    'ph_sale_counter' => $patientBill['phSaleTransactions']['total_collect'] ?? 0,
                ];
            })->toArray();
           
            return view('ipd/ipd_interim_bill_report',['consults'=>$patientData,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();
            return view('ipd/ipd_interim_bill_report',['consults'=>$consults,'page_data'=>$page_data]);
        }
    }
    function old_daily_admission_report(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/daily_admission_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('ipd/daily_admission_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function daily_admission_report(Request $request)
    {
        $page_data = get_current_page_data();
        
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
        
            $query = IPD_Consultation::select([
                    'id',
                    'member_code',
                    'patient_full_name',
                    'ip_id',
                    'created_at',
                    'company_id',
                    'gender',
                    'age',
                    'local_address',
                    'doctor_id',
                    'department_id',
                    'sub_ward_id',
                    'provisional_diagnosis',
                    'user_id',
                    'consultation_type',
                    'abha_id',
                    'doctor_unit_id'
                ])
                ->with([
                    'patient:patient_code,first_name,middle_name,last_name',
                    'company:id,credit_compay',
                    'gender:id,name',
                    'admittedDoctor:member_code,first_name,middle_name,last_name',
                    'hospitalSubDepartment:id,name',
                    'subWard:id,name',
                    'provisionalDiagnosis:id,name',
                    'doctorUnit:id,unit_name',
                ]);
            
            // Apply filters using when() for cleaner code
            $query->when($post_data['gender_id'] ?? null, function($q, $gender) {
                $q->where('gender', $gender);
            })
            ->when($post_data['department_id'] ?? null, function($q, $dept) {
                $q->where('department_id', $dept);
            })
            ->when($post_data['company_id'] ?? null, function($q, $company) {
                $q->where('company_id', $company);
            })
            ->when($post_data['user_id'] ?? null, function($q, $user) {
                $q->where('user_id', $user);
            })
            ->when($post_data['doctor_id'] ?? null, function($q, $doctor) {
                $q->where('doctor_id', $doctor);
            })
            ->when($post_data['patient_type'] ?? null, function($q, $type) {
                $q->where('consultation_type', $type);
            })
            ->when($post_data['ward_id'] ?? null, function($q, $ward) {
                $q->where('sub_ward_id', $ward);
            });
            
            $results = $query
                ->whereBetween('created_at', [$from_date, $to_date])
                ->orderBy('id', 'DESC')
                ->get();
            return view('ipd/daily_admission_report', compact('results', 'page_data', 'post_data'));
        }
        
        return view('ipd/daily_admission_report', [
            'results' => collect(),
            'page_data' => $page_data
        ]);
    }
    
    function current_ipd_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d", strtotime($post_data['from_date']));
            $new_from_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $new_discharge_time = strtotime($post_data['from_date']);
        
            $query = IPD_Consultation::query();
            if($post_data['user_id'] != '')
            {
                $query->where(['user_id'=>$post_data['user_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['unit_id'] != '')
            {
                $query->where(['doctor_unit_id'=>$post_data['unit_id']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query
                        ->select('member_code','ip_id','patient_full_name','mobile','local_address','created_at','attendant_name','age','gender','attendant_mobile','bed_name','company_name','sub_ward_id','department_name','doctor_id','doctor_unit_id','provisional_diagnosis','update_timestamp','status')
                        ->orderBy('id','DESC')->get();
            
            $page_data['response_data'] = [];
            foreach($results as $consult)
            {
                $addmission_date = substr($consult->created_at,0,10);
                $discharge_date = ($consult->update_timestamp) ? date('Y-m-d',$consult->update_timestamp) : date('Y-m-d',strtotime(date('Y-m-d',time()) . ' +1 day'));
                
                if(($consult->created_at<$new_from_date && $consult->update_timestamp>$new_discharge_time) || ($consult->update_timestamp==null && $consult->created_at<$new_from_date))
                {
                    $current_discharge_date = date("Y-m-d", strtotime($post_data['from_date']));
                    if($current_discharge_date == $discharge_date && $consult->status==3){ }else{
                    $page_data['response_data'][] = [
                        'uhid'=>$consult->member_code,
                        'ipid'=>$consult->ip_id,
                        'patient_name'=>get_patient_selected_row_by_patient_code($consult->member_code)->first_name.' '.get_patient_selected_row_by_patient_code($consult->member_code)->middle_name.' '.get_patient_selected_row_by_patient_code($consult->member_code)->last_name,
                        'mobile'=>get_patient_selected_row_by_patient_code($consult->member_code)->mobile,
                        'address'=>get_patient_selected_row_by_patient_code($consult->member_code)->local_address,
                        'guardian_name'=>get_patient_selected_row_by_patient_code($consult->member_code)->guardian_name,
                        'created_at'=>$consult->created_at,
                        'age'=>get_patient_selected_row_by_patient_code($consult->member_code)->age,
                        'gender'=>(get_patient_selected_row_by_patient_code($consult->member_code)->gender_id==1) ? 'male' : 'female',
                        'attendant_name'=>$consult->attendant_name,
                        'attendant_mobile'=>$consult->attendant_mobile,
                        'bed_no'=>$consult->bed_name,
                        'company_name'=>$consult->company_name,
                        'ward_name'=>get_sub_ward_by_id($consult->sub_ward_id)->name,
                        'department'=>$consult->department_name,
                        'doctor'=>get_member_selected_rows_by_member_code($consult->doctor_id)->first_name.' '.get_member_selected_rows_by_member_code($consult->doctor_id)->middle_name.' '.get_member_selected_rows_by_member_code($consult->doctor_id)->last_name,
                        'doctor_unit'=>get_doctor_unit_by_id($consult->doctor_unit_id)->name,
                        'provisional_diagnostic'=>get_ipd_provisional_diagnoses_row_by_id($consult->provisional_diagnosis)->name,
                        ];
                    }
                }
            }
            return view('ipd/current_ipd_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('ipd/current_ipd_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function clinical_discharge_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            return view('ipd/clinical_discharge_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ipd/clinical_discharge_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function daily_patient_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $query = IPD_Consultation::query();
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
        
            $results = $query->orderBy('id','DESC')->where(['status'=>1,'consultation_type'=>'internal'])->get();
            return view('ipd/daily_patient_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ipd/daily_patient_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_discharge_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['ward_id'] != '')
            {
                $query->where(['sub_ward_id'=>$post_data['ward_id']]);
            }
            if($post_data['discharge_type_code'] != '')
            {
                $query->where(['discharge_type_id'=>$post_data['discharge_type_code']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('update_timestamp',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('ipd/ipd_discharge_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ipd/ipd_discharge_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_details_bills(Request $request)
    {
        if($post_data = $request->post())
        {
            $page_data = get_current_page_data();
            $result = IPD_Consultation::where(['ip_id'=>$post_data['ipid']])->where(['status'=>3])->first();
            $page_data['trxns'] = IPD_transaction::where(['uhid'=>$result['member_code'],'ipid'=>$result['ip_id'],'status'=>1])->get();
            return view('ipd/ipd_details_bills',['result'=>$result,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function company_charge_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $results = DB::table('ipd_company_ward_changes')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/company_charge_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ipd/company_charge_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_bed_transfer_report(Request $request)
    {
        $page_data = get_current_page_data();
         if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_bed_transfer::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            if($post_data['uhid'] != '')
            {
                $query->where(['uhid'=>$post_data['uhid']]);
            }
            
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/ipd_bed_transfer_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ipd/ipd_bed_transfer_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function doctor_transfer_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $results = DB::table('ipd_doctor_transfers')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get(); 
            return view('ipd/doctor_transfer_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('ipd/doctor_transfer_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    
    function ipd_bed_occupancy_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        $page_data['ward'] = DB::table('sub_wards')->orderBy('name')->whereNotIn('id',['43','44','40','42','47','46','45','41'])->where(['status'=>1])->get();
        // $page_data['ward'] = DB::table('sub_wards')->orderBy('name')->where(['status'=>1])->get();
        if($post_data = $request->all())
        {
            #####  date for search from discharge records
            $discharge_from_date = strtotime($post_data['from_date'].' 00:00:00');
            $discharge_to_date = strtotime($post_data['to_date'].' 23:59:59');
            #####  date for search from addmission records
            $addmission_from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $addmission_to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            ########### date for calcluate days  ##########
            $to_date = date('Y-m-d',strtotime(date('Y-m-d',strtotime($post_data['to_date'])) . ' +1 day'));
            ##### get start date & end date
            $start_date = date_create(date("Y-m-d", strtotime($post_data['from_date'])));
            $end_date = date_create(date("Y-m-d", strtotime($to_date)));
            ##### calulate days
            $interval = new DateInterval('P1D');
            ##### Creating the Date Range
            $date_range = new DatePeriod($start_date, $interval, $end_date);
            #### calcluate number of days
            $calculate_from_date = new DateTime($post_data['from_date']);
            $calculate_to_date = new DateTime($post_data['to_date']);
            $interval_dates = $calculate_from_date->diff($calculate_to_date);
            $total_days = $interval_dates->days +1;
            
            
            $total_patient= 0; 
            foreach($page_data['ward'] as $ward)
            {
                $ward_patient=0; 
            
                $beds = DB::table('bed_masters')->where(['sub_ward_id'=>$ward->id])->where('status','!=',3)->where('status','!=',2)->get();
                
                $addmission = DB::table('ipd_consultations')
                        ->select('id','sub_ward_id')
                        ->whereBetween('created_at',[$addmission_from_date,$addmission_to_date])
                        ->where(['sub_ward_id'=>$ward->id])
                        ->orderBy('id','DESC')->get();
                $discharge = DB::table('ipd_consultations')
                        ->select('id','sub_ward_id')
                        ->whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])
                        ->where(['sub_ward_id'=>$ward->id])
                        ->orderBy('id','DESC')->get();
                
                
                
                
                foreach ($date_range as $date) 
                {
                    $current_date = $date->format('d-m-Y');
                    $from_date = date("Y-m-d", strtotime($current_date));
                    $new_from_date = date("Y-m-d 23:59:59", strtotime($current_date));
                    $to_date = date("Y-m-d 23:59:59", strtotime($current_date));
                    $new_discharge_time = strtotime($current_date);
                    ########## get all ipd patients
                    $results = DB::table('ipd_consultations')
                        ->select('id','ip_id','created_at','update_timestamp','status')
                        ->where(['sub_ward_id'=>$ward->id])
                        ->orderBy('id','DESC')->get();
                    
                    foreach($results as $consult)
                    {
                        $addmission_date = substr($consult->created_at,0,10);
                        $discharge_date = ($consult->update_timestamp) ? date('Y-m-d',$consult->update_timestamp) : date('Y-m-d',strtotime(date('Y-m-d',time()) . ' +1 day'));
                        
                        if(($consult->update_timestamp>$new_discharge_time && $consult->created_at<$new_from_date) || ($consult->update_timestamp==null && $consult->created_at<$new_from_date))
                        {
                            $current_discharge_date = date("Y-m-d", strtotime($current_date));
                            // $current_discharge_date = date('Y-m-d',$consult->update_timestamp);
                            if($current_discharge_date == $discharge_date && $consult->status==3){ }
                            else
                            {
                                // echo ++$ip.' - '.$consult->ip_id.'<br>';
                                $total_patient++;
                                $ward_patient++;
                            }
                        }
                    }
                }
                // die();
                $page_data['response_data'][] = [
                    'sub_ward_id' =>$ward->id,
                    'sub_ward_name'=>$ward->name,
                    'total_beds'=>count($beds)*$total_days,
                    'patient_count'=>$ward_patient,
                    'addmission'=>count($addmission),
                    'discharge'=>count($discharge),
                    ];
            }
            
            
            // $from_date = date("Y-m-d", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d", strtotime($post_data['to_date']));
            
            // $new_from_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            // $new_discharge_time = strtotime($post_data['from_date']);

            // $discharge_from_date = strtotime($post_data['from_date'].' 00:00:00');
            // $discharge_to_date = strtotime($post_data['to_date'].' 23:59:59');
            // ##### other search date
            // $other_from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $other_to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            // $page_data['sub_wards'] = DB::table('sub_wards');
          
            // $date1 = new DateTime($from_date);
            // $date2 = new DateTime($to_date);
            // $interval = $date1->diff($date2);
            // $total_days = $interval->days +1;  
            
            // $page_data['response_data'] = [];
            // if($post_data['ward_id']!=null)
            // {
            //     $page_data['sub_wards']->where(['id'=>$post_data['ward_id']]);
            // }
            // $sub_wards = $page_data['sub_wards']->select('id','name')->orderBy('name')->whereNotIn('id',['43','44','40','42','47','46','45','41'])->where(['status'=>1])->get();
            
            // // foreach($page_data['department'] as $department)
            // // {
            //     $admitted_patient = 0;$discharge_patient=0;
            //     foreach($sub_wards as $sub_ward)
            //     {
            //         $beds = DB::table('bed_masters')->where(['sub_ward_id'=>$sub_ward->id])->get();
            //         $consults = DB::table('ipd_consultations')->select('id','created_at','update_timestamp','department_id','sub_ward_id','status')->where(['sub_ward_id'=>$sub_ward->id])->get();
            //         $admitted_patient = DB::table('ipd_consultations')->select('id')->where(['sub_ward_id'=>$sub_ward->id])->whereBetween('created_at',[$other_from_date,$other_to_date])->get();
            //         $discharge_patient = DB::table('ipd_consultations')->select('id')->where(['sub_ward_id'=>$sub_ward->id])->whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])->where(['status'=>3])->get();
            //         $total_department_patient = 0; $total_admitted_patient = 0; $total_discharge_patient = 0;
            //         $total_count_department=0;
            //         foreach($consults as $consult)
            //         {
            //             if($sub_ward->id==$consult->sub_ward_id)
            //             {
            //                 $addmission_date = substr($consult->created_at,0,10);
            //                 $discharge_date = ($consult->update_timestamp) ? date('Y-m-d',$consult->update_timestamp) : date('Y-m-d',strtotime(date('Y-m-d',time()) . ' +1 day'));
                            
            //                 if(($consult->update_timestamp>$new_discharge_time && $consult->created_at<$new_from_date) || ($consult->update_timestamp==null && $consult->created_at<$new_from_date))
            //                 {
            //                     $current_discharge_date = date('Y-m-d',$consult->update_timestamp);
            //                     if($current_discharge_date == $discharge_date && $consult->status==3){ }else{
            //                         $total_count_department +=1;
            //                         $total_department_patient += 1;
            //                     }
            //                 }
            //             }
            //         }
            //         $page_data['response_data'][] = [
            //             'department_name' => $department->name,
            //             'total_count_department'=>$total_count_department,
            //             'sub_ward_name'=>$sub_ward->name,
            //             'total_beds'=>count($beds)*$total_days,
            //             'current_occup' => '',
            //             'total_admitted_patient' => count($admitted_patient),//$total_admitted_patient,
            //             'total_discharge_patient'=>count($discharge_patient),
            //             'total_department_patient' => $total_department_patient,
            //         ];
            //     }
            // // }
            return view('ipd/ipd_bed_occupancy_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);

        }
        else
        {
            return view('ipd/ipd_bed_occupancy_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_mlc(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        if($post_data = $request->all())
        {
            return view('ipd/ipd_mlc',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('ipd/ipd_mlc',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_cancel_service_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));        
            $results = IPD_service_cart::where('status',6)->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/ipd_cancel_service_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('ipd/ipd_cancel_service_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_discount_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));        
            $results = IPD_service_cart::whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/ipd_discount_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ipd/ipd_discount_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_doctor_wise_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $results = [];
            return view('ipd/ipd_doctor_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ipd/ipd_doctor_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_receipt_wise_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));        
            $results = IPD_transaction::whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/ipd_receipt_wise_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ipd/ipd_receipt_wise_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_expenses_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        if($post_data = $request->all())
        {
            return view('ipd/ipd_expenses_report',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            return view('ipd/ipd_expenses_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function billing_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $opd = OPD_Consultation::where(['member_code'=>$post_data['search_member_code']])->get();
            $ipd = IPD_Consultation::where(['member_code'=>$post_data['search_member_code']])->get();
            if($opd || $ipd)
            {
                if($post_data['action']=='patient_visit')
                {
                    $results['opd'] = $opd;
                    $results['ipd'] = $ipd;
                }
                if($post_data['action']=='bill_details')
                {
                    $results['opd'] = $opd;
                    $results['ipd'] = $ipd;
                    $results['ipd_service'] = IPD_service::where('uhid',$post_data['search_member_code'])->get();
                    $results['opd_service'] = OPD_Service::where('uhid',$post_data['search_member_code'])->get();
                    $results['ipd_transaction'] = IPD_transaction::where(['uhid'=>$post_data['search_member_code']])->get();
                }
                if($post_data['action']=='mrd')
                {
                    $results['opd'] = $opd;
                    $results['ipd'] = $ipd;
                }
                return view('ipd/billing_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                return redirect()->back()->with('error','Invalid Patient');
                
            }
        }
        else
        {
            return view('ipd/billing_report',['page_data'=>$page_data]);
        }
    }
    function patient_type_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));        
            $results = IPD_Consultation::whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/patient_type_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('ipd/patient_type_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_department_bed_occupancy_report(Request $request)
    {
        $page_data = get_current_page_data();
         
        $results = [];
        $page_data['ward'] = DB::table('sub_wards')->where('status',1)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d", strtotime($post_data['to_date']));
            
            $new_from_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            $new_discharge_time = strtotime($post_data['from_date']);

            $discharge_from_date = strtotime($post_data['from_date'].' 00:00:00');
            $discharge_to_date = strtotime($post_data['to_date'].' 23:59:59');
            ##### other search date
            $other_from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $other_to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            
            $page_data['department'] = DB::table('hospital_sub_departments');
          
            $date1 = new DateTime($from_date);
            $date2 = new DateTime($to_date);
            $interval = $date1->diff($date2);
            $total_days = $interval->days +1;  
            
            $page_data['response_data'] = [];
            if($post_data['department_id']!=null)
            {
                $page_data['department']->where(['id'=>$post_data['department_id']]);
            }
            $page_data['department'] = $page_data['department']->orderBy('name')->where(['status'=>1])->get();
            foreach($page_data['department'] as $department)
            {
                $admitted_patient = 0;$discharge_patient=0;
                // $sub_wards = DB::table('sub_wards')->select('id','name')->where(['department_id'=>$department->id,'status'=>1])->get();

                // foreach($sub_wards as $sub_ward)
                // {
                    $beds = DB::table('bed_masters')->where(['sub_ward_id'=>$sub_ward->id])->get();
                    $consults = DB::table('ipd_consultations')->select('id','created_at','update_timestamp','department_id','sub_ward_id','status')->where(['department_id'=>$department->id])->get();
                    $admitted_patient = DB::table('ipd_consultations')->select('id')->where(['department_id'=>$department->id])->whereBetween('created_at',[$other_from_date,$other_to_date])->get();
                    $discharge_patient = DB::table('ipd_consultations')->select('id')->where(['department_id'=>$department->id])->whereBetween('update_timestamp',[$discharge_from_date,$discharge_to_date])->where(['status'=>3])->get();
                    $total_department_patient = 0; $total_admitted_patient = 0; $total_discharge_patient = 0;
                    $total_count_department=0;
                    foreach($consults as $consult)
                    {
                        if($department->id==$consult->department_id)
                        {
                            $addmission_date = substr($consult->created_at,0,10);
                            $discharge_date = ($consult->update_timestamp) ? date('Y-m-d',$consult->update_timestamp) : date('Y-m-d',strtotime(date('Y-m-d',time()) . ' +1 day'));
                            
                            if(($consult->update_timestamp>$new_discharge_time && $consult->created_at<$new_from_date) || ($consult->update_timestamp==null && $consult->created_at<$new_from_date))
                            {
                                $total_count_department +=1;
                                $total_department_patient += 1;
                            }
                        }
                    }
                    $page_data['response_data'][] = [
                        'department_name' => $department->name,
                        'total_count_department'=>$total_count_department,
                        'sub_ward_name'=>$sub_ward->name,
                        'total_beds'=>0,//count($beds)*$total_days,
                        'current_occup' => '',
                        'total_admitted_patient' => count($admitted_patient),//$total_admitted_patient,
                        'total_discharge_patient'=>count($discharge_patient),
                        'total_department_patient' => $total_department_patient,
                    ];
                // }
            }
            return view('ipd/ipd_department_bed_occupancy_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);

        }
        else
        {
            return view('ipd/ipd_department_bed_occupancy_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }

    function intra_store_issue_report(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        $page_data['category'] = DB::table('ph_category_masters')->select('id','name')->where('status',1)->get();
        $page_data['batch_item'] = DB::table('ph_grn_batches')->select('item_id','item_name')->where('status',1)->get();
        $page_data['intra_store'] = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Ph_intra_store_issue_to_patient_cart::query();
            if($post_data['item_id'] != '')
            {
                $query->where(['ph_intra_store_issue_to_patient_carts.item_name'=>$post_data['item_id']]);
            }
            if($post_data['store_id'] != '')
            {
                $query->where(['ph_intra_store_issue_to_patient_carts.store_id'=>$post_data['store_id']]);
            }
            // if(@$post_data['ip_id'] != '')
            // {
            //     $query->where(['ph_intra_store_issue_to_patient_carts.ip_id'=>@$post_data['ip_id']]);
            // }
            $results = $query
            ->select('ph_intra_store_issue_to_patient_carts.id as cart_row_id','ph_intra_store_issue_to_patient_carts.receipt_no as cart_receipt_no','ph_intra_store_issue_to_patient_carts.item_id as cart_item_id','ph_intra_store_issue_to_patient_carts.batch_no as cart_batch_no','ph_intra_store_issue_to_patient_carts.loose_quantity as cart_loose_quantity','ph_intra_store_issue_to_patient_carts.sale_item_amount as cart_sale_item_amount','ph_intra_store_issue_to_patient_carts.discount_amount as cart_discount_amount','ph_intra_store_issue_to_patient_carts.item_unit as cart_item_unit','ph_intra_store_issue_to_patient_carts.store_name as cart_store_name','ph_intra_store_issue_to_patient_carts.ip_id as cart_ip_id','ph_intra_store_issue_to_patient_carts.uh_id as cart_uh_id','ph_intra_store_issue_to_patient_carts.item_name as cart_item_name','ph_intra_store_issue_to_patient_carts.item_type_name as cart_item_type_name','ph_intra_store_issue_to_patient_carts.ph_schdule_drug_name as cart_ph_schdule_drug_name','ph_intra_store_issue_to_patient_carts.item_unit as cart_item_unit','ph_intra_store_issue_to_patient_carts.batch_no as cart_batch_no','ph_intra_store_issue_to_patient_carts.exp_date as cart_exp_date',
            'ph_intra_store_issue_to_patient_carts.sale_item_amount as cart_sale_item_amount','ph_intra_store_issue_to_patient_carts.discount_type_amt as cart_discount_type_amt','ph_intra_store_issue_to_patient_carts.discount_amount as cart_discount_amount',
            'ph_intra_store_issue_to_patient_carts.created_at as pisitpc_created_at',
            'ph_intra_store_issue_to_patient_carts.created_by_name as pisitpc_created_by_name',// select columns from ph_intra_store_issue_to_patient_carts table
            'ph_item_masters.hns_code as item_hns_code','ph_item_masters.sgst as item_sgst','ph_item_masters.cgst as item_cgst', // select columns from ph_item_masters table
            'ph_intra_store_batch_stocks.expiry_date as batch_expiry_date','ph_intra_store_batch_stocks.ptr as batch_ptr','ph_intra_store_batch_stocks.mrp as batch_mrp',  // select columns from ph_grn_batches table
            "ph_intra_store_issue_to_patients.patient_name as issue_patient_name"   // select column form ph_intra_store_issue_to_patients tables
            )
            ->join('ph_item_masters','ph_intra_store_issue_to_patient_carts.item_id','=','ph_item_masters.id')
            ->join('ph_intra_store_batch_stocks','ph_intra_store_issue_to_patient_carts.batch_id','=','ph_intra_store_batch_stocks.id')
            ->join('ph_intra_store_issue_to_patients','ph_intra_store_issue_to_patient_carts.receipt_no','=','ph_intra_store_issue_to_patients.receipt_no')
            // ->whereBetween('ph_intra_store_issue_to_patient_carts.created_at',[$from_date,$to_date])
            ->when(!empty($post_data['ip_id']), function($q) use ($post_data) {
                $q->where('ph_intra_store_issue_to_patient_carts.ip_id', $post_data['ip_id']);
            }, function($q) use ($from_date, $to_date) {
                $q->whereBetween('ph_intra_store_issue_to_patient_carts.created_at', [$from_date, $to_date]);
            })
            ->orderBy('ph_intra_store_issue_to_patient_carts.id','DESC')->get();
            
            return view('ipd/intra_store_issue_report',['page_data'=>$page_data,'results'=>$results,'post_data'=>$post_data]); 
            
        }
        else
        {
            return view('ipd/intra_store_issue_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }

}
