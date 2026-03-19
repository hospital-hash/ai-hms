<?php

namespace App\Http\Controllers\Mediclaim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Patient;
use App\Models\Mediclaim\{
    MediclaimFileSubmission,
    MediclaimFileSubmissionCart,
    Mediclaim_payment_receive,
    Mediclaim_define_group,
    Mediclaim_package_detail,
    Mediclaim_payment_bifurecation,
    MediclaimTpaTracker,
};
use App\Models\IPD\IPD_Consultation;
use DB;

error_reporting(0);
class ReportController extends Controller
{
    private $monthFromDate, $monthToDate;
    private $todayFromDate, $todayToDate;

    private $monthDischargeFromDate, $monthDischargeToDate;
    private $todayDischargeFromDate, $todayDischargeToDate;
    function __construct()
    {
        $this->monthFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-1")));
        $this->monthToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-31")));
        $this->todayFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->todayToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));

        $this->monthDischargeFromDate = strtotime(date("1-m-Y").' 00:00:00');
        $this->monthDischargeToDate = strtotime(date("31-m-Y").' 00:00:00');
        $this->todayDischargeFromDate = strtotime(date("d-m-Y").' 00:00:00');
        $this->todayDischargeToDate = strtotime(date("d-m-Y").' 23:59:59');
    }

    function file_submission_report(Request $request,$type='')
    {
        $page_data = get_current_page_data();
        $results =array();
        if($type)
        {
            if($type=='monthly')
            {
                $from_date = $this->monthFromDate; $to_date = $this->monthToDate;
            }
            if($type=='daily')
            {
                $from_date = $this->todayFromDate; $to_date = $this->todayToDate;
            }
            
            $results = DB::table('mediclaim_file_submission_carts')->where(['status'=>1])->whereBetween('created_at',[$from_date,$to_date])->get();
        }
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $page_data['results'] = [];
            $results = MediclaimFileSubmissionCart::where(['status'=>1])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            if($post_data['submit_btn']=='file_submit')
            {
                return view('mediclaim/file_submission',['page_data'=>$page_data,'post_data'=>$post_data,'results'=>$results]);
            }
            // dd($results);
            return view('mediclaim/file_submission_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        
        return view('mediclaim/file_submission_report',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
        
    }
    function pending_file_submission_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $page_data['results'] = [];
            
            $results = MediclaimFileSubmission::where(['cancel_status'=>0,'final_submit'=>'final_submit'])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            
            return view('mediclaim/pending_file_submission_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = $page_data['results'] = MediclaimTpaTracker::where(['cancel_status'=>0,'final_submit'=>'final_submit'])->orderBy('id','DESC')->get();
            return view('mediclaim/reports/pending_file_submission_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function payment_received_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Mediclaim_payment_receive::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['payment_mode'] != '')
            {
                $query->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/payment_received_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/payment_received_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function company_status_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Patient::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['scheme_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/company_status_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/company_status_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function package_master_report(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['define_group'] = Mediclaim_define_group::where('status',1)->get();
        $page_data['package_detail'] = Mediclaim_package_detail::whereIn('status',[0,1])->paginate(global_pagination());
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Patient::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['scheme_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/package_master_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/package_master_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function payment_bifurcation(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Mediclaim_payment_bifurecation::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['payment_mode'] != '')
            {
                $query->where(['payment_mode'=>$post_data['payment_mode']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/payment_bifurcation',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/payment_bifurcation',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function patient_file(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            dd($post_data);
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Patient::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['scheme_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/patient_file',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/patient_file',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function file_submit_detail_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = Mediclaim_payment_receive::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/file_submit_detail_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/file_submit_detail_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function package_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = Patient::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['scheme_id'=>$post_data['company_id']]);
            }
            if($post_data['user_id'] != '')
            {
                $query->where(['created_by_id'=>$post_data['user_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mediclaim/package_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('mediclaim/package_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function trackerCancelled(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = MediclaimTpaTracker::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->whereBetween('cancellation_date',[$from_date,$to_date])->where(['cancel_status'=>1])->orderBy('id','DESC')->get();
            if($request->source=='transaction')
            {
                return view('mediclaim/cancel_tpa_tracker',['results'=>$results,'page_data'=>$page_data]);
            }
        }
        return view('mediclaim/reports/trackerCancelled',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        
    }
    function tpaTracker(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = MediclaimTpaTracker::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->where(['cancel_status'=>0])->orderBy('id','DESC')->get();
        }
        return view('mediclaim/reports/tpaTracker',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function tpaBill(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->post())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            // $query = MediclaimTpaTracker::query();
            // $results = $query->select('ic.ip_id as icipid','ic.member_code as icmember_code','company_name','p.first_name as pFirst_name','p.middle_name as pMiddle_name','p.last_name as pLast_name')
            //             ->join('ipd_consultations as ic','mediclaim_tpa_trackers.ipid','ic.ip_id')
            //             ->join('patients as p','mediclaim_tpa_trackers.uhid','p.patient_code')
            //             ->whereBetween('mediclaim_tpa_trackers.created_at',[$from_date,$to_date])->where(['mediclaim_tpa_trackers.cancel_status'=>0])->orderBy('mediclaim_tpa_trackers.id','DESC')->get();
            $query = IPD_Consultation::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ip_id'=>$post_data['ipid']]);
            }
            $results = $query->whereBetween('update_timestamp',[$from_date,$to_date])->where(['status'=>3,'consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            // dd($results);
         }
        return view('mediclaim/reports/tpaBill',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    ##### summary report start here
    function tpaAddmission(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();
        $results = [];
        $fromDate = '';$toDate = '';
        if($type=='monthly')
        {
            $fromDate = $this->monthFromDate; $toDate = $this->monthToDate;
        }
        else
        {
            $fromDate = $this->todayFromDate; $toDate = $this->todayToDate;
        }
        if($request->company_id)
        {
            $results = DB::table('ipd_consultations')
            ->select('ip_id','member_code','first_name','middle_name','last_name','company_name','mobile','ipd_consultations.created_at as iccreated_at','update_timestamp')
            ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
            ->where(['consultation_type'=>'internal','company_id'=>$request->company_id])
            ->whereIn('tpa_masters.type',[1,7,8])
            // ->where('tpa_masters.mediclaim_status','=','false')
            ->whereBetween('ipd_consultations.created_at',[$fromDate,$toDate])
            ->get();
        }
        else
        {
            $results = DB::table('ipd_consultations')
            ->select('ip_id','member_code','first_name','middle_name','last_name','company_name','mobile','ipd_consultations.created_at as iccreated_at','update_timestamp')
            ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
            ->where(['consultation_type'=>'internal'])
            ->whereIn('tpa_masters.type',[1,7,8])
            // ->where('tpa_masters.mediclaim_status','=','false')
            ->whereBetween('ipd_consultations.created_at',[$fromDate,$toDate])
            ->get();
        }
        
        return view('mediclaim/reports/tpaAddmission',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
    }
    function tpaDischarge(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();
        $results = [];
        $fromDate = '';$toDate = '';
        if($type=='monthly')
        {
            $fromDate = $this->monthDischargeFromDate; $toDate = $this->monthDischargeToDate;
        }
        else
        {
            $fromDate = $this->todayDischargeFromDate; $toDate = $this->todayDischargeToDate;
        }
        if($request->company_id)
        {
            $results = DB::table('ipd_consultations')
            ->select('ip_id','member_code','first_name','middle_name','last_name','company_name','mobile','ipd_consultations.created_at as iccreated_at','update_timestamp')
            ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
            // ->where('tpa_masters.mediclaim_status','=','false')
            ->whereIn('tpa_masters.type',[1,7,8])
            ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal','company_id'=>$request->company_id])
            ->whereBetween('ipd_consultations.update_timestamp',[$fromDate,$toDate])
            ->get();
        }
        else
        {
            $results = DB::table('ipd_consultations')
            ->select('ip_id','member_code','first_name','middle_name','last_name','company_name','mobile','ipd_consultations.created_at as iccreated_at','update_timestamp')
            ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
            // ->where('tpa_masters.mediclaim_status','=','false')
            ->whereIn('tpa_masters.type',[1,7,8])
            ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal'])
            ->whereBetween('ipd_consultations.update_timestamp',[$fromDate,$toDate])
            ->get();   
        }
        
        return view('mediclaim/reports/tpaDischarge',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
    }
    function tpaBillAmount(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $post_data = $request->all();
        $results = [];
        $fromDate = '';$toDate = '';
        if($type=='monthly')
        {
            $fromDate = $this->monthDischargeFromDate; $toDate = $this->monthDischargeToDate;
        }
        else
        {
            $fromDate = $this->todayDischargeFromDate; $toDate = $this->todayDischargeToDate;
        }
        if($request->company_id)
        {
            $results = DB::table('ipd_consultations')
                    ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                    ->whereIn('tpa_masters.type',[1,7,8])
                    // ->where('tpa_masters.mediclaim_status','=','false')
                    ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal','company_id'=>$request->company_id])
                    ->whereBetween('ipd_consultations.update_timestamp',[$fromDate,$toDate])
                    ->get();
        }
        else
        {
            $results = DB::table('ipd_consultations')
                    ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                    ->whereIn('tpa_masters.type',[1,7,8])
                    // ->where('tpa_masters.mediclaim_status','=','false')
                    ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal'])
                    ->whereBetween('ipd_consultations.update_timestamp',[$fromDate,$toDate])
                    ->get();
        }
        
        return view('mediclaim/reports/tpaBillAmount',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
    }
}
