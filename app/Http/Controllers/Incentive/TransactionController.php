<?php

namespace App\Http\Controllers\Incentive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\HospitalController;

use App\Models\IPD\IPD_Consultation;
use App\Models\OPD\OPD_Consultation;
use App\Models\Marketing\{
    MarketingProMaster,
    MarketingOpdIpdReferralCommission,
};
use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
    IncentiveIpdOtShare,
};
use App\Models\{
    Referral_by_master,
    Member
};
use DateTime;
use DB;
use Carbon\Carbon;


error_reporting(0);


class TransactionController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    function doctorIncentive(Request $request,$module='ipd')
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'doctor_id' => 'required',
                'doctor_type' => 'required',
            ]);
            if($module=='ipd')
            {
                
                // $from_date = strtotime($post_data['from_date'].' 00:00:00');
                // $to_date = strtotime($post_data['to_date'].' 23:59:59');
                $month = $post_data['month'];
                $year = $post_data['year'];
                // $fromDate = "01-$month-$year";
                // $to_date = "31-$month-$year";
                $from_date = strtotime($fromDate.' 00:00:00');
                $to_date = strtotime($to_date.' 23:59:59');
                // Start of the selected month
                $from_date = Carbon::create($year, $month, 1)->startOfDay()->timestamp;
                // End of the selected month (automatically handles 28/29/30/31)
                $to_date = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay()->timestamp;
                $admitted = []; $personal = [];
                if($post_data['doctor_type']=='all' || $post_data['doctor_type']=='operative')
                {
                    $doctorId = $request->doctor_id;

                    // $results['operative'] = IPD_Consultation::select(
                    //         'ipd_consultations.id as rowId',
                    //         'ip_id as opid_ipid',
                    //         'ipd_consultations.member_code as uhid',
                    //         'ipd_consultations.company_id',
                    //         'ipd_consultations.company_name',
                    //         'ipd_consultations.department_id',
                    //         'ipd_consultations.created_at',
                    //         'ipd_consultations.update_timestamp',
                    //         'ipd_consultations.referred_by_id',
                    //         'ipd_consultations.doctor_id',
                    //         'ipd_consultations.department_name',
                    //         'ipd_consultations.first_name',
                    //         'ipd_consultations.middle_name',
                    //         'ipd_consultations.last_name',
                    //         'ipd_consultations.status as ipd_status',
                    //         'referred_by_id',
                    //         // members table columns
                    //         'current_salary',
                    //         'incentive_percent'
                    //     )
                    //     ->leftJoin('ot_request_ot_bookings', 'ot_request_ot_bookings.ipid_opid', '=', 'ipd_consultations.ip_id')
                    //     ->leftJoin('members', 'ot_request_ot_bookings.surgon_doctor_code', '=', 'members.member_code')
                    //     ->whereBetween('ipd_consultations.update_timestamp', [$from_date, $to_date])
                    //     ->where('consultation_type', 'internal')
                    //     ->where('ipd_consultations.status', 3)
                    //     ->where('ipd_consultations.doctor_id','!=', $doctorId)
                    //     ->where(function($query) use ($doctorId) {
                    //         $query->where('ot_request_ot_bookings.surgon_doctor_code', $doctorId)
                    //             // ->orWhere('ot_request_ot_bookings.assistant_surgon', $doctorId)
                    //             ->orWhereRaw("FIND_IN_SET(?, ot_request_ot_bookings.surgon_doctor_code)", [$doctorId]);
                    //             // ->orWhereRaw("FIND_IN_SET(?, ot_request_ot_bookings.assistant_surgon)", [$doctorId]);
                    //     })
                    //     ->groupBy('ip_id')
                    //     ->get();
                    $results['operative'] = IPD_Consultation::select(
                        'ipd_consultations.id as rowId',
                        'ipd_consultations.ip_id as opid_ipid',
                        'ipd_consultations.member_code as uhid',
                        'ipd_consultations.company_id',
                        'ipd_consultations.company_name',
                        'ipd_consultations.department_id',
                        'ipd_consultations.created_at',
                        'ipd_consultations.update_timestamp',
                        'ipd_consultations.referred_by_id',
                        'ipd_consultations.doctor_id',
                        'ipd_consultations.department_name',
                        'ipd_consultations.first_name',
                        'ipd_consultations.middle_name',
                        'ipd_consultations.last_name',
                        'ipd_consultations.status as ipd_status',
                        // Members table columns
                        'members.current_salary',
                        'members.incentive_percent',
                        'ot_charge_posts.schedule_no',
                        
                        'ot_request_ot_bookings.surgon_doctor_code as surgeon_code',
                        DB::raw("CONCAT_WS(' ', surgeon_member.first_name, surgeon_member.middle_name, surgeon_member.last_name) as surgeon_name"),
                        'surgeon_member.current_salary as surgeon_salary',
                        'surgeon_member.incentive_percent as surgeon_incentive'
                    )
                    ->join('ot_charge_posts', function($join) {
                        $join->on('ot_charge_posts.ipid_opid', '=', 'ipd_consultations.ip_id')
                            ->where('ot_charge_posts.status', '=', 1);
                    })
                    ->join('ot_request_ot_bookings', function($join) use ($doctorId) {
                        $join->on('ot_request_ot_bookings.schedule_no', '=', 'ot_charge_posts.schedule_no')
                            ->where('ot_request_ot_bookings.surgon_doctor_code', '=', $doctorId);
                    })
                    ->leftJoin('members', 'members.member_code', '=', DB::raw("'{$doctorId}'"))
                    ->leftJoin('members as surgeon_member', 'surgeon_member.member_code', '=', 'ot_request_ot_bookings.surgon_doctor_code')

                    ->where('ipd_consultations.consultation_type', 'internal')
                    ->where('ipd_consultations.status', 3)
                    ->where('ipd_consultations.doctor_id', '!=', $doctorId)
                    ->whereBetween('ipd_consultations.update_timestamp', [$from_date, $to_date])
                    ->groupBy('ipd_consultations.ip_id')
                    ->get();
                }
                // dd($results['operative']);
                if($post_data['doctor_type']=='all' || $post_data['doctor_type']=='admitted')
                {
                    $results['admitted'] = IPD_Consultation::select('ipd_consultations.id as rowId','ip_id as opid_ipid','ipd_consultations.member_code as uhid','ipd_consultations.company_id','company_name','ipd_consultations.department_id','ipd_consultations.created_at','update_timestamp','referred_by_id','doctor_id','department_name','ipd_consultations.first_name','ipd_consultations.middle_name','ipd_consultations.last_name','ipd_consultations.status as ipd_status','referred_by_id',

                    ##### get members table columns 
                    'current_salary','incentive_percent'
                    )
                    ->leftJoin('members', 'ipd_consultations.doctor_id', '=', 'members.member_code')
                    ->whereBetween('ipd_consultations.update_timestamp', [$from_date, $to_date])
                    ->where('consultation_type', 'internal')
                    ->where('ipd_consultations.status', 3)
                    ->where('ipd_consultations.doctor_id', $post_data['doctor_id'])
                    ->where(function($query) use ($post_data) {
                        $query->where('ipd_consultations.referred_by_id', '!=', $post_data['doctor_id'])
                            ->orWhereNull('ipd_consultations.referred_by_id')
                            ->orWhere('ipd_consultations.referred_by_id', '');
                    })
                    ->groupBy('ip_id')
                    ->get();
                }
                
                if($post_data['doctor_type']=='all' || $post_data['doctor_type']=='personal')
                {
                    $results['personal'] = IPD_Consultation::select('ipd_consultations.id as rowId','ip_id as opid_ipid','ipd_consultations.member_code as uhid','ipd_consultations.company_id','company_name','ipd_consultations.department_id','ipd_consultations.created_at','update_timestamp','referred_by_id','doctor_id','department_name','ipd_consultations.first_name','ipd_consultations.middle_name','ipd_consultations.last_name','ipd_consultations.status as ipd_status','referred_by_id',

                    ##### get members table columns 
                    'member_details.current_salary','member_details.incentive_percent','personal_incentive_percent'
                    )
                    ->leftJoin('members','ipd_consultations.doctor_id','=','members.member_code')
                    ->leftJoin('member_details','members.id','=','member_details.member_id')
                    ->whereBetween('ipd_consultations.update_timestamp',[$from_date,$to_date])
                    ->where(['consultation_type'=>'internal','ipd_consultations.status'=>3,'ipd_consultations.doctor_id'=>$post_data['doctor_id']])
                    // ->where('ipd_consultations.referred_by_id','=','1669233783')
                    ->where('ipd_consultations.referred_by_id','=',$post_data['doctor_id'])
                    ->groupBy('ip_id')->get();
                }
                if($post_data['doctor_type']=='all' || $post_data['doctor_type']=='interDepartment')
                {
                    $results['interDepartment'] = IPD_Consultation::
                    select('ipd_consultations.id as rowId','ip_id as opid_ipid','ipd_consultations.member_code as uhid','ipd_consultations.company_id','company_name','ipd_consultations.department_id','ipd_consultations.created_at','update_timestamp','referred_by_id','doctor_id','department_name','ipd_consultations.first_name','ipd_consultations.middle_name','ipd_consultations.last_name','ipd_consultations.status as ipd_status','referred_by_id',

                    ##### get members table columns 
                    'current_salary','incentive_percent'
                    )
                    ->leftJoin('members','ipd_consultations.doctor_id','=','members.member_code')
                    ->whereBetween('ipd_consultations.update_timestamp',[$from_date,$to_date])->where(['consultation_type'=>'internal','ipd_consultations.status'=>3,'ipd_consultations.referred_by_id'=>$post_data['doctor_id']])->where('doctor_id','!=',$post_data['doctor_id'])->groupBy('ip_id')->get();
                }
                // foreach($results['interDepartment'] as $dep)
                // {
                //     echo $dep['opid_ipid'];
                //     echo "<pre>";print_r($dep['admittedDoctor']['memberDetail']);
                // }
                // die();
                // dd($results['admitted']);       // 38
                // dd($results['personal']);       // 76
                // dd($results['interDepartment']);    // 6
            }
            
            elseif($module=='opd')
            {
                die();  
                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                $consult = OPD_Consultation::query();
                if($post_data['doctor_id'] != '')
                {
                    $consult->where(['doctor_id'=>$post_data['doctor_id']]);
                }
                if($post_data['module_id'] != '')
                {
                    $consult->where(['op_id'=>$post_data['module_id']]);
                }
                $consults = $consult->select('opd_consultations.id as rowId','op_id as opid_ipid','opd_consultations.member_code as uhid','company_id','opd_consultations.department_id','opd_consultations.created_at','referred_by_id','doctor_id','opd_consultations.first_name','opd_consultations.middle_name','opd_consultations.last_name',

                ##### get members table columns 
                'members.current_salary','members.incentive_percent',
                ##### get company table columns
                'tpa_masters.credit_compay as company_name',
                ##### get hospital_sub_departments table columns
                'hospital_sub_departments.name as department_name',
                ##### get member_details table columns
                'member_details.opd_incentive_percent','member_details.personal_incentive_percent'
                )
                ->join('members','opd_consultations.doctor_id','=','members.member_code')
                ->leftJoin('member_details','members.id','=','member_details.member_id')
                ->join('tpa_masters','opd_consultations.company_id','=','tpa_masters.id')
                ->join('hospital_sub_departments','opd_consultations.department_id','=','hospital_sub_departments.id')
                ->whereBetween('opd_consultations.created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal'])->groupBy('op_id')->get();
            }



            return view('incentive/transaction/doctorIncentive',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data,'results'=>$results,'module'=>$module]);
        }
        else
        {
            $consults = array();$services = array();
            return view('incentive/transaction/doctorIncentive',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function doctorsByMonthYearFromIpd(Request $request)
    {
        $month = $request->post('month');
        $year = $request->post('year');
        $from_date = strtotime("1-$month-$year 00:00:00"); 
        $last_day = date("t", strtotime("$year-$month-01")); // last day of month
        $to_date   = strtotime("$last_day-$month-$year 23:59:59");
        $admitted = []; $personal = [];

        $results = IPD_Consultation::select(
            'ipd_consultations.ip_id',
            'members.current_salary',
            'members.incentive_percent',
            'members.first_name',
            'members.middle_name',
            'members.last_name',
            'members.member_code'
        )
        ->leftJoin('ot_request_ot_bookings', 'ot_request_ot_bookings.ipid_opid', '=', 'ipd_consultations.ip_id')

        ->leftJoin('members', function($join) {
            $join->on('members.member_code', '=', 'ipd_consultations.doctor_id')
                ->orOn('members.member_code', '=', 'ipd_consultations.referred_by_id')
                ->orOn('members.member_code', '=', 'ot_request_ot_bookings.surgon_doctor_code');
        })

        ->whereBetween('ipd_consultations.update_timestamp', [$from_date, $to_date])
        ->where('consultation_type', 'internal')
        ->where('ipd_consultations.status', 3)

        // ✅ ADD: Exclude specific member_code
        ->where('members.member_code', '!=', '1669233783')


        // ✅ EXCLUDE: doctor_id that already has 'personal' incentive
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('incentive_doctor_incentive_carts')
                ->whereColumn('incentive_doctor_incentive_carts.ipid_opid', 'ipd_consultations.ip_id')
                ->whereColumn('incentive_doctor_incentive_carts.doctor_id', 'ipd_consultations.doctor_id')
                ->where('incentive_doctor_incentive_carts.request_type', 'personal');
        })

        // ✅ EXCLUDE: doctor_id that already has 'admitted' incentive
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('incentive_doctor_incentive_carts')
                ->whereColumn('incentive_doctor_incentive_carts.ipid_opid', 'ipd_consultations.ip_id')
                ->whereColumn('incentive_doctor_incentive_carts.doctor_id', 'ipd_consultations.doctor_id')
                ->where('incentive_doctor_incentive_carts.request_type', 'admitted');
        })

        // ✅ EXCLUDE: referred_by_id that already has 'interDepartment' incentive
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('incentive_doctor_incentive_carts')
                ->whereColumn('incentive_doctor_incentive_carts.ipid_opid', 'ipd_consultations.ip_id')
                ->whereColumn('incentive_doctor_incentive_carts.doctor_id', 'ipd_consultations.referred_by_id')
                ->where('incentive_doctor_incentive_carts.request_type', 'interDepartment');
        })

        // ✅ EXCLUDE: surgon_doctor_code that already has 'operative' incentive
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('incentive_doctor_incentive_carts')
                ->whereColumn('incentive_doctor_incentive_carts.ipid_opid', 'ipd_consultations.ip_id')
                ->whereColumn('incentive_doctor_incentive_carts.doctor_id', 'ot_request_ot_bookings.surgon_doctor_code')
                ->where('incentive_doctor_incentive_carts.request_type', 'operative');
        })

        ->groupBy(
            'members.member_code',
          )
        ->orderBy('members.first_name')
        ->get();
      
        $output = '<option value="">~~ Select One ~~</option>';
        foreach($results as $result)
        {
            $doctor_name = $result->first_name.' '.$result->middle_name.' '.$result->last_name;
        $output .= '<option value="'.$result->member_code.'">'.strtoupper($doctor_name).'</option>';
        }
        echo $output;
    }
    function ajaxDoctorIncentive(Request $request)
    {
        if($request->post())
        {
            $validated = $request->validate([
                'doctor_id' => 'required',
                // 'ipid' => 'required',
            ]);
            $receipt_no =get_today_order_id('REC', 'incentive_doctor_incentives');
            $flat_status=0;
            if(count($request->opid_ipid)>0)
            {
                
                for($i=0; $i<count($request->opid_ipid); $i++)
                {
                    if($request->incentiveModule=='ipd')
                    {
                        ##### get ipid
                        $ipid = $opid_ipid = $request->opid_ipid[$i];
                        ##### get ipd patient details by ipid
                        $ipd_qry = get_ipd_consultations_selected_row_by_ipid($ipid);
                        ##### get doctor details by doctor code
                        $doctor = get_member_selected_rows_by_member_code($ipd_qry->doctor_id);
                        ##### check doctor incentive cart row by ipid
                        $incentive_cart = Incentive_doctor_incentive_cart::where(['ipid_opid'=>$ipid])->first();
                        ##### variable for patient hospital & pharmacy charge
                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                        $totalPaidAmount = $totalRefundAmount = $totalHospitalServiceCharge = $totalHospitalDiscount = $totalOutStandingAmount = 0;
                        ##### get ipd transaction details by ipid and uhid
                        $ipd_bill = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $ipd_qry->member_code);
                        $totalPaidAmount = $ipd_bill['totalPaidAmount'];
                        $totalRefundAmount = $ipd_bill['totalRefundAmount'];
                        $totalHospitalServiceCharge = $ipd_bill['totalHospitalServiceCharge'];
                        $totalHospitalDiscount = $ipd_bill['totalHospitalDiscount'];
                        $totalOutStandingAmount = $ipd_bill['totalDueAmount'];

                        
                        ##########  calculate incentive amount  #########
                        ##### variable for calculate incentive amount 
                        $incentive_status=''; $total_incentive_amount=0;
                        $hospital_incentive_status=0;$pharmacy_incentive_status=0;$implant_incentive_status=0;
                        ##### get incentive results as per comapnay
                        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$ipd_qry->company_id])->get();
                        ####  loop for get incentive status
                        $patient_hospital_charge_for_incentive = 0;
                        $patient_pharmacy_charge_for_incentive = 0;
                        $patient_implant_charge_for_incentive = 0;
                        foreach($check_incentives as $check_incentive)
                        {
                            ######### check incentive free or paid  ##########
                            ##### if paid then add other charges as per selection
                            $incentive_for = $check_incentive->incentive_for;
                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                            {
                                $incentive_status='Paid';
                            }
                            ##### if free then incentive charge is 1000/-
                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                            {   
                                
                                $incentive_status='Free';
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                            {
                                $hospital_incentive_status=1;
                                $patient_hospital_charge_for_incentive = $ipd_bill['totalHospitalChargeAfterDiscount'];
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                            {
                                $pharmacy_incentive_status=1;
                                $patient_pharmacy_charge_for_incentive = $ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge'];
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                            {
                                $implant_incentive_status=1;
                                $patient_implant_charge_for_incentive = $ipd_bill['total_pharmacy_implant_charge'];
                            }
                        }
                        $patient_total_charge_for_incentive=0;
                        if($incentive_status=="Free")
                        {
                            $free_patient_total_charge_for_incentive=1000;
                        }
                        else
                        {
                            $free_patient_total_charge_for_incentive = 0;
                        }
                        if($incentive_status=="Paid")
                        {
                            $patient_total_charge_for_incentive = ((($ipd_bill['totalPaidAmount'] + $ipd_bill['totalTdsAmount']) - $ipd_bill['totalRefundAmount']) + $ipd_bill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                            $doctor_incentive_percent = $doctor->incentive_percent;

                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
                        }
                    }
                    if($request->incentiveModule=='opd')
                    {
                        $opid_ipid =  $request->opid_ipid[$i];
                        $consultation = OPD_Consultation::where(['op_id'=>$opid_ipid])->first(); 
                        $patientBill = get_opd_bill_details_by_opid_uhid($consultation->op_id,$consultation->uhid); 
                        $doctor = get_member_selected_rows_by_member_code($consultation->doctor_id);
                        
                        $totalPaidAmount = $patientBill['all_total_paid_amt'];
                        $totalRefundAmount = $patientBill['all_total_refund'];
                        $totalHospitalServiceCharge = $patientBill['all_total_charge'];
                        $totalHospitalDiscount = $patientBill['all_total_discount'];
                        $totalOutStandingAmount = $patientBill['all_total_outstanding_amount'];
                        $total_incentive_amount = ($totalHospitalServiceCharge * $consultation->doctor->memberDetail->opd_incentive_percent)/100;
                    }
                    if(($ipd_qry==true || $consultation==true) && ($ipd_qry->doctor_id || $consultation->doctor_id) == $request->doctor_id)
                    {
                        $flat_status=1;
                        $insIDIC = new Incentive_doctor_incentive_cart;
                        $insIDIC->uid = Str::uuid()->toString();
                        $insIDIC->receipt_no = $receipt_no;
                        $insIDIC->order_id  = mt_rand().time().$i;
                        $insIDIC->uhid = ($ipd_qry->member_code) ? $ipd_qry->member_code : $consultation->member_code;
                        $insIDIC->module = $request->incentiveModule;
                        $insIDIC->ipid_opid = ($ipd_qry->ip_id) ? $ipd_qry->ip_id : $consultation->op_id;
                        $insIDIC->patient_name = ($ipd_qry->patient_full_name) ? $ipd_qry->patient_full_name : $consultation->first_name; 
                        $insIDIC->doctor_id = $request->doctor_id;
                        $insIDIC->doctor_name = $doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name;
                        $insIDIC->department_id = ($ipd_qry->department_id) ? $ipd_qry->department_id : $consultation->department_id;
                        $insIDIC->department_name = $ipd_qry->department_name;
                        $insIDIC->company_id = ($ipd_qry->company_id) ? $ipd_qry->company_id : $consultation->company_id;
                        $insIDIC->company_name = $ipd_qry->company_name;
                        $insIDIC->ipd_paid_amt = round($totalPaidAmount);
                        $insIDIC->ipd_tds_amount = round($ipd_bill['totalTdsAmount']);
                        $insIDIC->ipd_refund_amount = round($totalRefundAmount);
                        $insIDIC->ipd_hospital_amt = round($totalHospitalServiceCharge);
                        $insIDIC->ipd_hospital_discount = round($totalHospitalDiscount);
                        $insIDIC->ipd_pharmacy_amt = round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_pharmacy_discount = round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_implant_amt = round($ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_implant_discount = round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_due_amount = round($totalOutStandingAmount);
                        $insIDIC->incentive_hospital_status = $hospital_incentive_status;
                        $insIDIC->incentive_pharmacy_status = $pharmacy_incentive_status;
                        $insIDIC->incentive_implant_status = $implant_incentive_status;
                        $insIDIC->total_commission_amount = $total_incentive_amount;
                        $insIDIC->center_code = Auth()->User()->center_code;
                        $insIDIC->created_by_id = Auth()->User()->id;
                        $insIDIC->created_by_name = Auth()->User()->name;
                        $insIDIC->status = ($request->submit=='accept') ? 1 : 0;
                        $insIDIC->time_stamps = time();
                        $insIDIC->save();
                        ###### calculate total amount #####
                        $total_paid_amount += round($totalPaidAmount);
                        $total_tds_amount += round($ipd_bill['totalTdsAmount']);
                        $total_refund_amount += round($totalRefundAmount);
                        $total_hosptal_charge += round($totalHospitalServiceCharge);
                        $total_hosptal_discount += round($totalHospitalDiscount);
                        $total_pharmacy_charge += round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $total_pharmacy_discount += round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_implant_charge += round($ipd_bill['total_pharmacy_implant_charge']);
                        $total_implant_discount += round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_due_amount += round($totalOutStandingAmount);
                        $total_patient_total_charge_for_incentive += $patient_total_charge_for_incentive;
                        $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                        $allTotalIncentiveAmount += $total_incentive_amount;
                    }
                }
            }
            if($flat_status==1)
            {
                
                if($request->incentiveModule=='opd')
                {
                    $doctor_incentive_amount = $allTotalIncentiveAmount;
                }
                elseif($request->incentiveModule=='ipd')
                {
                    $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                    $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                }
                
                $insIDI = new Incentive_doctor_incentive;
                $insIDI->uid = Str::uuid()->toString();
                $insIDI->receipt_no = $receipt_no;
                $insIDI->module = $request->incentiveModule;
                $insIDI->doctor_id	= $request->doctor_id;
                $insIDI->doctor_name = $doctor->first_name.' '.$doctor->second_name.' '.$doctor->last_name;
                $insIDI->department_id = $ipd_qry->department_id;
                $insIDI->department_name = $ipd_qry->department_name;
                $insIDI->total_paid_amt = $total_paid_amount;
                $insIDI->total_tds_amount = $total_tds_amount;
                $insIDI->total_refund_amount = $total_refund_amount;
                $insIDI->total_hospital_amt = $total_hosptal_charge;
                $insIDI->total_hospital_discount = $total_hosptal_discount;
                $insIDI->total_pharmacy_amt = $total_pharmacy_charge;
                $insIDI->total_pharmacy_amt = $total_pharmacy_discount;
                $insIDI->total_implant_amt = $total_implant_charge;
                $insIDI->total_pharmacy_discount = $total_implant_discount;
                $insIDI->total_due_amt = $total_due_amount;
                $insIDI->total_free_patient_commission_amt = $total_free_patient_total_charge_for_incentive;
                $insIDI->total_commission_amount = $doctor_incentive_amount;
                $insIDI->other_commission_amount = $request->other_incentive_amt;
                $insIDI->center_code = Auth()->User()->center_code;
                $insIDI->created_by_id = Auth()->User()->id;
                $insIDI->created_by_name = Auth()->User()->name;
                $insIDI->status = ($request->submit=='accept') ? 1 : 0;
                $insIDI->time_stamps = time();
                $insIDI->save();
            }
            return redirect('incentive/transaction/doctor-incentive')->with('success','Doctor Incentive Added Successfully.');
        }
    }
    function storeDoctorIncentive(Request $request)
    {
        if($request->post())
        {
            $validated = $request->validate([
                'doctor_id' => 'required',
                'month' => 'required',
                'year' => 'required',
            ]);
       
            $member = Member::with('memberDetail')->where(['member_code'=>$request->doctor_id])->first();
            $memberDetails = $member->memberDetail;
            $doctorIncentives = [
                'incentive_percent' => $memberDetails->incentive_percent,
                'opd_incentive_percent' => $memberDetails->opd_incentive_percent,
                'ot_hospital_incentive_percent' => $memberDetails->ot_hospital_incentive_percent,
                'ot_pharmacy_incentive_percent' => $memberDetails->ot_pharmacy_incentive_percent,
                'personal_incentive_percent' => $memberDetails->personal_incentive_percent,
                'inter_department_incentive_percent' => $memberDetails->inter_department_incentive_percent,
            ];
            $receipt_no =get_today_order_id('REC', 'incentive_doctor_incentives');
            $flat_status=0;
            if(count($request->opid_ipid)>0)
            {
                // dd($request->post());
                for($i=0; $i<count($request->opid_ipid); $i++)
                {
                    if($request->incentiveModule=='ipd')
                    {
                        ##### get ipid
                        $ipid = $opid_ipid = $request->opid_ipid[$i];
                        ##### get ipd patient details by ipid
                        $ipd_qry = get_ipd_consultations_selected_row_by_ipid($ipid);
                        ##### get doctor details by doctor code
                        $doctor = get_member_selected_rows_by_member_code($request->doctor_id);
                        ##### check doctor incentive cart row by ipid
                        $incentive_cart = Incentive_doctor_incentive_cart::where(['ipid_opid'=>$ipid])->first();
                        ##### variable for patient hospital & pharmacy charge
                        $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                        $totalPaidAmount = $totalRefundAmount = $totalHospitalServiceCharge = $totalHospitalDiscount = $totalOutStandingAmount = 0;
                        ##### get ipd transaction details by ipid and uhid
                        $ipd_bill = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $ipd_qry->member_code);
                        $totalPaidAmount = $ipd_bill['totalPaidAmount'];
                        $totalRefundAmount = $ipd_bill['totalRefundAmount'];
                        $totalHospitalServiceCharge = $ipd_bill['totalHospitalServiceCharge'];
                        $totalHospitalDiscount = $ipd_bill['totalHospitalDiscount'];
                        $totalOutStandingAmount = $ipd_bill['totalDueAmount'];

                        
                        ##########  calculate incentive amount  #########
                        ##### variable for calculate incentive amount 
                        $incentive_status=''; $total_incentive_amount=0;
                        $hospital_incentive_status=0;$pharmacy_incentive_status=0;$implant_incentive_status=0;
                        ##### get incentive results as per comapnay
                        $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$ipd_qry->company_id])->get();
                        ####  loop for get incentive status
                        $patient_hospital_charge_for_incentive = 0;
                        $patient_pharmacy_charge_for_incentive = 0;
                        $patient_implant_charge_for_incentive = 0;
                        foreach($check_incentives as $check_incentive)
                        {
                            ######### check incentive free or paid  ##########
                            ##### if paid then add other charges as per selection
                            $incentive_for = $check_incentive->incentive_for;
                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                            {
                                $incentive_status='Paid';
                            }
                            ##### if free then incentive charge is 1000/-
                            if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                            {   
                                
                                $incentive_status='Free';
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                            {
                                $hospital_incentive_status=1;
                                $patient_hospital_charge_for_incentive = $ipd_bill['totalHospitalChargeAfterDiscount'];
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                            {
                                $pharmacy_incentive_status=1;
                                $patient_pharmacy_charge_for_incentive = $ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge'];
                            }
                            ##### get hospital incentive status
                            if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                            {
                                $implant_incentive_status=1;
                                $patient_implant_charge_for_incentive = $ipd_bill['total_pharmacy_implant_charge'];
                            }
                        }
                        $patient_total_charge_for_incentive=0;
                        if($incentive_status=="Free")
                        {
                            $free_patient_total_charge_for_incentive=1000;
                        }
                        else
                        {
                            $free_patient_total_charge_for_incentive = 0;
                        }
                        if($incentive_status=="Paid")
                        {
                            $patient_total_charge_for_incentive = ((($ipd_bill['totalPaidAmount'] + $ipd_bill['totalTdsAmount']) - $ipd_bill['totalRefundAmount']) + $ipd_bill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                            $doctor_incentive_percent = $doctor->incentive_percent;

                            $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
                        }
                    }
                    if($request->incentiveModule=='opd')
                    {
                        $opid_ipid =  $request->opid_ipid[$i];
                        $consultation = OPD_Consultation::where(['op_id'=>$opid_ipid])->first(); 
                        $patientBill = get_opd_bill_details_by_opid_uhid($consultation->op_id,$consultation->uhid); 
                        $doctor = get_member_selected_rows_by_member_code($consultation->doctor_id);
                        
                        $totalPaidAmount = $patientBill['all_total_paid_amt'];
                        $totalRefundAmount = $patientBill['all_total_refund'];
                        $totalHospitalServiceCharge = $patientBill['all_total_charge'];
                        $totalHospitalDiscount = $patientBill['all_total_discount'];
                        $totalOutStandingAmount = $patientBill['all_total_outstanding_amount'];
                        $total_incentive_amount = ($totalHospitalServiceCharge * $consultation->doctor->memberDetail->opd_incentive_percent)/100;
                    }
                    if(($ipd_qry==true || $consultation==true) && ($ipd_qry->doctor_id || $consultation->doctor_id) == $request->doctor_id)
                    {
                        $flat_status=1;
                        $insIDIC = new Incentive_doctor_incentive_cart;
                        $insIDIC->uid = Str::uuid()->toString();
                        $insIDIC->receipt_no = $receipt_no;
                        $insIDIC->order_id  = mt_rand().time().$i;
                        $insIDIC->uhid = ($ipd_qry->member_code) ? $ipd_qry->member_code : $consultation->member_code;
                        $insIDIC->module = $request->incentiveModule;
                        $insIDIC->ipid_opid = ($ipd_qry->ip_id) ? $ipd_qry->ip_id : $consultation->op_id;
                        $insIDIC->patient_name = ($ipd_qry->patient_full_name) ? $ipd_qry->patient_full_name : $consultation->first_name; 
                        $insIDIC->doctor_id = $request->doctor_id;
                        $insIDIC->doctor_name = $doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name;
                        $insIDIC->department_id = ($ipd_qry->department_id) ? $ipd_qry->department_id : $consultation->department_id;
                        $insIDIC->department_name = $ipd_qry->department_name;
                        $insIDIC->company_id = ($ipd_qry->company_id) ? $ipd_qry->company_id : $consultation->company_id;
                        $insIDIC->company_name = $ipd_qry->company_name;
                        $insIDIC->ipd_paid_amt = round($totalPaidAmount);
                        $insIDIC->ipd_tds_amount = round($ipd_bill['totalTdsAmount']);
                        $insIDIC->ipd_refund_amount = round($totalRefundAmount);
                        $insIDIC->ipd_hospital_amt = round($totalHospitalServiceCharge);
                        $insIDIC->ipd_hospital_discount = round($totalHospitalDiscount);
                        $insIDIC->ipd_pharmacy_amt = round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_pharmacy_discount = round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_implant_amt = round($ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_implant_discount = round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_due_amount = round($totalOutStandingAmount);
                        if($request->patientType[$i]=='admitted' || $request->patientType[$i]=='personal' || $request->patientType[$i]=='operative')
                        {
                            $insIDIC->total_paid_amount_for_patient = $request->total_paid_amount_for_patient[$i];
                            $insIDIC->total_due_amount_for_patient = $request->total_due_amount_for_patient[$i];
                            $insIDIC->patient_total_charge_for_incentive = $request->patient_total_charge_for_incentive[$i];
                            $insIDIC->doctor_incentive_amount_for_patient = $request->doctor_incentive_amount_for_patient[$i];
                            $insIDIC->patient_percent = $request->patientPercent[$i];
                            $insIDIC->patient_share = $request->patientShare[$i];
                            $insIDIC->settle_patient_share = $request->settlePatientShare[$i];
                            $insIDIC->ot_commission_percent = $request->ot_commission_percent[$i];
                            $insIDIC->net_incentive_amount = $request->net_incentive_amount[$i];
                            $insIDIC->ot_incentive_amount = $request->ot_incentive_amount[$i];
                            $insIDIC->patient_settlement_status = $request->patientSettlementStatus[$i];
                            ##########
                            if($request->patientType[$i]=='admitted' && $request->ot_commission_percent[$i]!=null){
                                IncentiveIpdOtShare::create([
                                    'type' => $request->patientType[$i],
                                    'ipd_consultation_id' => $ipd_qry->id,
                                    'ipid' => $ipd_qry->ip_id,
                                    'doctor_id' => $doctor->id,
                                    'patient_share' => $request->patientShare[$i] ?? 0,
                                    'percent' => $request->ot_commission_percent[$i] ?? 0,
                                    'net_share' => $request->net_incentive_amount[$i] ?? 0,
                                    'ot_share' => $request->ot_incentive_amount[$i] ?? 0,
                                    'status' => 0,
                                ]);
                            }
                        }
                        $insIDIC->incentive_hospital_status = $hospital_incentive_status;
                        $insIDIC->incentive_pharmacy_status = $pharmacy_incentive_status;
                        $insIDIC->incentive_implant_status = $implant_incentive_status;
                        $insIDIC->total_commission_amount = $total_incentive_amount;
                        $insIDIC->request_type = $request->patientType[$i];
                        $insIDIC->center_code = Auth()->User()->center_code;
                        $insIDIC->created_by_id = Auth()->User()->id;
                        $insIDIC->created_by_name = Auth()->User()->name;
                        $insIDIC->status = ($request->submit=='accept') ? 1 : 0;
                        $insIDIC->time_stamps = time();
                        $insIDIC->save();
                        ###### calculate total amount #####
                        $total_paid_amount += round($totalPaidAmount);
                        $total_net_incentive_amount += round($request->net_incentive_amount[$i]);
                        
                        $total_ot_incentive_amount += $request->ot_incentive_amount[$i] ? $request->ot_incentive_amount[$i] : 0;
                        if($request->patientType[$i]=='admitted')
                        {
                            $total_share_ot_incentive_amt += $request->ot_incentive_amount[$i] ? $request->ot_incentive_amount[$i] : 0;
                        }
                        
                        
                        $total_tds_amount += round($ipd_bill['totalTdsAmount']);
                        $total_refund_amount += round($totalRefundAmount);
                        $total_hosptal_charge += round($totalHospitalServiceCharge);
                        $total_hosptal_discount += round($totalHospitalDiscount);
                        $total_pharmacy_charge += round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $total_pharmacy_discount += round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_implant_charge += round($ipd_bill['total_pharmacy_implant_charge']);
                        $total_implant_discount += round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_due_amount += round($totalOutStandingAmount);
                        $total_patient_total_charge_for_incentive += $patient_total_charge_for_incentive;
                        $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                        $allTotalIncentiveAmount += $total_incentive_amount;
                    }
                }
            }
            
            if($flat_status==1)
            {
                
                if($request->incentiveModule=='opd')
                {
                    $doctor_incentive_amount = $allTotalIncentiveAmount;
                }
                elseif($request->incentiveModule=='ipd')
                {
                    $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                    $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                }
                
                $insIDI = new Incentive_doctor_incentive;
                $insIDI->uid = Str::uuid()->toString();
                $insIDI->receipt_no = $receipt_no;
                $insIDI->module = $request->incentiveModule;
                $insIDI->doctor_id	= $request->doctor_id;
                $insIDI->doctor_name = $doctor->first_name.' '.$doctor->second_name.' '.$doctor->last_name;
                $insIDI->month = $request->month;
                $insIDI->year = $request->year;
                $insIDI->department_id = $ipd_qry->department_id;
                $insIDI->department_name = $ipd_qry->department_name;
                $insIDI->total_hospital_amt = $request->post('total_hospital');
                $insIDI->total_hospital_discount = $total_hosptal_discount;
                $insIDI->total_pharmacy_amt = $request->post('total_pharmacy');
                $insIDI->total_implant_amt = $request->post('total_implant');
                $insIDI->total_pharmacy_discount = $total_implant_discount;
                $insIDI->total_bill = $request->post('total_bill');
                $insIDI->total_paid_amt = $request->post('total_paid');
                $insIDI->total_tds_amount = $request->post('total_tds');
                $insIDI->total_write_off = $request->post('total_write_off');
                $insIDI->total_refund_amount = $request->post('total_refund');
                $insIDI->total_due_amt = $request->post('total_outstanding');
                $insIDI->total_free_patient_commission_amt = $total_free_patient_total_charge_for_incentive;
                $insIDI->total_net_collection = $request->post('total_net_collection');
                $insIDI->net_incentive = $request->post('net_incentive');
                $insIDI->total_commission_amount = $request->post('net_incentive');
                $insIDI->net_janhit_incentive = $request->post('net_janhit_incentive');
                $insIDI->total_personal_incentive = $request->post('total_personal_incentive');
                $insIDI->total_inter_department_incentive = $request->post('total_inter_department_incentive');
                $insIDI->total_incentive = $request->post('total_incentive');
                $insIDI->original_share_amount = $request->post('original_share_amount');
                $insIDI->settle_admitted_incentive = $request->post('settle_admitted_incentive');
                $insIDI->settle_personal_incentive = $request->post('settle_personal_incentive');
                $insIDI->settle_inter_department_incentive = $request->post('settle_inter_department_incentive');
                $insIDI->total_settle_incentive = $request->post('total_settle_incentive');
                $insIDI->other_commission_amount = $request->post('other_incentive_amt');
                $insIDI->manual_commission_amount = $request->post('other_incentive_amt');
                $insIDI->total_net_incentive_amount = $total_net_incentive_amount;
                $insIDI->total_ot_incentive_amount = $total_ot_incentive_amount;
                $insIDI->total_ot_incentive_share_amount = $total_share_ot_incentive_amt;
                $insIDI->doctor_incentives = json_encode($doctorIncentives, true);
                $insIDI->center_code = Auth()->User()->center_code;
                $insIDI->created_by_id = Auth()->User()->id;
                $insIDI->created_by_name = Auth()->User()->name;
                $insIDI->status = 0;//($request->submit=='accept') ? 1 : 0;
                $insIDI->time_stamps = time();
                $insIDI->incentive_count = 0;
                $insIDI->save();
            }
            return redirect('incentive/transaction/doctor-incentive')->with('success','Doctor Incentive Added Successfully.');
        }
    }
    function doctorIncentiveInvoice($uid,$time_stamps)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = Incentive_doctor_incentive::where(['uid'=>$uid,'time_stamps'=>$time_stamps])->first();
        $page_data['results'] = Incentive_doctor_incentive_cart::where(['receipt_no'=>$page_data['row']->receipt_no])->get();
        return view('incentive/transaction/doctorIncentiveInvoice',['page_data'=>$page_data,'uid'=>$uid,'time_stamps'=>$time_stamps]);
    }

    function doctorIncentiveApproval(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $results = Incentive_doctor_incentive::with('incentiveCart')->where(['status'=>0,'approve_by_id'=>null])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('incentive/transaction/doctorIncentiveApproval',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = Incentive_doctor_incentive::with('incentiveCart')->where(['status'=>0,'approve_by_id'=>null])->orderBy('id','DESC')->get();
            return view('incentive/transaction/doctorIncentiveApproval',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function storeDoctorIncentiveApproval(Request $request)
    {
        
        $validated = $request->validate([
            'orderId' => 'required|array',
            'orderId.*' => 'required|integer|exists:incentive_doctor_incentives,id',
            'submitType' => 'required|string|in:accept,reject',
        ]);
        $submitType = $validated['submitType'];
        
        foreach ($validated['orderId'] as $id) {
            $incentive = Incentive_doctor_incentive::with('incentiveCart')->find($id);
            $incentive->approve_by_id = Auth()->User()->id;
            $incentive->approve_by_name = Auth()->User()->name;
            $incentive->approve_time = now();
            $incentive->approve_remarks = $request->remarks;
            if ($validated['submitType'] === 'accept') {
                $incentive->status = 1;
                $incentive->incentive_status = 'accept';
                $relatedStatus = 1; // Set the status you want for related records
            } else {
                $incentive->status = 0;
                $incentive->incentive_status = 'reject';
                $relatedStatus = 0; // Set the status you want for related records
            }

            $incentive->save();
            
            // Update related incentiveCart records
            if ($incentive->incentiveCart) {
                foreach ($incentive->incentiveCart as $cartItem) {
                    $cartItem->status = $relatedStatus;
                    $cartItem->save();
                }
            }
        }
        
        return redirect('incentive/transaction/doctor-incentive-approval')
            ->with('success', "Doctor Incentive $submitType Successfully.");
    }
}
