<?php

namespace App\Http\Controllers\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IPD\{
    IPD_Consultation,
    IpdIcdEntry
};
use App\Models\MRD\{
    NursingCareIpd,
    NursingCareIpdPharmacy,
    NursingCareIpdPharmacyCart
};
use DB;
class ReportController extends Controller
{
    protected string $baseViewPathTransactionAdmission = 'mrd.reports.admission';
    function icd_code_report(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['icdEntry'] = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IpdIcdEntry::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            if($post_data['diagnostic_id'] != '')
            {
                $query->where(['ipd_final_diagnostic_id'=>$post_data['diagnostic_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mrd/reports/icd_code_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/reports/icd_code_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function birth_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('ot_request_ot_bookings');
            // if($post_data['gender_id'] != '')
            // {
            //     $query->where(['gender'=>$post_data['gender_id']]);
            // }
            if($post_data['patient_type'] != '')
            {
                $query->where(['request_booking_type'=>$post_data['patient_type']]);
            }
            if($post_data['ot_type'] != '')
            {
                $query->where(['ot_type'=>$post_data['ot_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->whereIn('ot_type',['4','7'])->orderBy('id','DESC')->get();
            return view('mrd/reports/birth_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/reports/birth_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function death_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['discharge_type_code'] != '')
            {
                $query->where(['discharge_type_id'=>$post_data['discharge_type_code']]);
            }
            $results = $query->whereBetween('updated_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('mrd/death_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/death_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function nursing_care(Request $request)
    {
        $page_data = get_current_page_data();$results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // Query from nursing_care_ipds
            $query1 = DB::table('nursing_care_ipds')
                ->select('master_id', 'created_at','ipid', DB::raw("'ipd' as source"))
                ->whereBetween('created_at', [$from_date, $to_date]);

            // Query from nursing_care_ipd_pharmacies
            $query2 = DB::table('nursing_care_ipd_pharmacies')
                ->select('master_id', 'created_at','ipid', DB::raw("'pharmacy' as source"))
                ->whereBetween('created_at', [$from_date, $to_date]);

            // Apply IPID filter if present
            if (!empty($post_data['ipid'])) {
                $query1->where('ipid', $post_data['ipid']);
                $query2->where('ipid', $post_data['ipid']);
            }
            
            $combined = $query1->unionAll($query2);
            $results = DB::query()
                ->fromSub($combined, 'combined_table')
                ->select('master_id','ipid', DB::raw('MIN(created_at) as earliest_entry'), DB::raw('MAX(created_at) as latest_entry'), DB::raw('COUNT(*) as total_entries'))
                ->groupBy('master_id')
                ->get();  

        }
        
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    
    }
    function nursing_care_vital(Request $request)
    {
        $page_data = get_current_page_data();$results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = NursingCareIpd::with('ipdConsultation');
           
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->orderBy('id','DESC')->whereBetween('created_at',[$from_date,$to_date])->get();
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function nursing_care_pharmacy(Request $request)
    {
        $page_data = get_current_page_data();$results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = NursingCareIpdPharmacyCart::with('ipdConsultation');
           
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->orderBy('id','DESC')->where(['source'=>'nursing'])->whereBetween('created_at',[$from_date,$to_date])->get();
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
    function nursing_care_issue_to_patient(Request $request,$type='')
    {
        $page_data = get_current_page_data();$results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = NursingCareIpdPharmacyCart::with([
                'ipdConsultation','phGrnBatch',
                'NursingCareIpdPharmacy' => function($ncip)
                {
                    $ncip->select('id','order_no');
                }
            ]);
           
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            if($post_data['post_status'] != '')
            {
                if($post_data['post_status']=='pending')
                {
                    $query->where(['status'=>1]);
                }
                else
                {
                    $query->where(['post_status'=>$post_data['post_status']]);
                }
            }
            
            $results = $query->orderBy('id','DESC')->where('status','!=',0)->whereBetween('posted_at',[$from_date,$to_date])->get();
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
    }
    function ph_issue_to_nursing(Request $request)
    {
        $page_data = get_current_page_data();$results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = NursingCareIpdPharmacyCart::with('ipdConsultation');
           
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            $results = $query->orderBy('id','DESC')->where(['status'=>1])->get();
        }
        return view($this->baseViewPathTransactionAdmission.'.'.__FUNCTION__,['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }
}
