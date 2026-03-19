<?php

namespace App\Http\Controllers\MIS\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MRD\NursingCareIpdPharmacy;
use Carbon\Carbon;
use App\Models\Incentive\Incentive_doctor_incentive;
use DB;


class DashboardSummaryController extends Controller
{
    private $viewPath;
    function __construct()
    {
        $this->viewPath = 'MIS/Reports/DashboardSummary/';
    }
    function dashboardSummaryReport(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($type=='issueToPatient' || $type=='PharmacyIssue')
        {

            $now = now();
    
            // Set status and date column based on type
            $status = ($type == 'PharmacyIssue') ? 0 : 1;
            $dateColumn = ($type == 'PharmacyIssue') ? 'created_at' : 'ph_issue_date';
            
            $counts = DB::table('nursing_care_ipd_pharmacies')
                    ->where('status', $status)
                    ->select([
                        DB::raw("COUNT(CASE WHEN {$dateColumn} <= '{$now->copy()->subHours(12)->format('Y-m-d H:i:s')}' THEN id END) as twelve_plus_hours"),
                        DB::raw("COUNT(CASE WHEN {$dateColumn} <= '{$now->copy()->subHours(8)->format('Y-m-d H:i:s')}' AND {$dateColumn} > '{$now->copy()->subHours(12)->format('Y-m-d H:i:s')}' THEN id END) as eight_to_12_hours"),
                        DB::raw("COUNT(CASE WHEN {$dateColumn} <= '{$now->copy()->subHours(4)->format('Y-m-d H:i:s')}' AND {$dateColumn} > '{$now->copy()->subHours(8)->format('Y-m-d H:i:s')}' THEN id END) as four_to_8_hours"),
                        DB::raw("COUNT(CASE WHEN {$dateColumn} <= '{$now->copy()->subHours(2)->format('Y-m-d H:i:s')}' AND {$dateColumn} > '{$now->copy()->subHours(4)->format('Y-m-d H:i:s')}' THEN id END) as two_to_4_hours"),
                        DB::raw("COUNT(CASE WHEN {$dateColumn} <= '{$now->copy()->subHours(1)->format('Y-m-d H:i:s')}' AND {$dateColumn} > '{$now->copy()->subHours(2)->format('Y-m-d H:i:s')}' THEN id END) as one_to_2_hours"),
                        DB::raw("COUNT(CASE WHEN {$dateColumn} > '{$now->copy()->subHours(1)->format('Y-m-d H:i:s')}' THEN id END) as zero_to_1_hour"),
                        DB::raw("COUNT(id) as total_pending")
                    ])
                    ->first();
            $page_data['nursing'] = $counts;
        
        }
        if($type=='incentive')
        {
            $page_data['incentive'] = Incentive_doctor_incentive::where('incentive_status','=','requested')->count();
        }
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type]); 
    }
    function old_dashboardSummaryReport(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($type=='nursingCare' || $type=='PharmacyIssue')
        {
            // Fetch all records from the last 24 hours
            $column = $type === 'nursingCare' ? 'created_at' : 'updated_at';
            $records = NursingCareIpdPharmacy::select('id', $column)
                ->where($column, '>=', Carbon::now()->subHours(24))
                ->get();

            $now = Carbon::now();

            // Initialize counters
            $counters = [
                'last_1_hour'   => 0,
                'last_2_hours'  => 0,
                'last_4_hours'  => 0,
                'last_8_hours'  => 0,
                'last_12_hours' => 0,
                'last_24_hours' => 0,
            ];

            // Loop through records and classify them
            // foreach ($records as $record) {
            //     $diffInMinutes = $record->created_at->diffInMinutes($now);

            //     if ($diffInMinutes <= 60) {
            //         $counters['last_1_hour']++;
            //     }
            //     if ($diffInMinutes <= 120) {
            //         $counters['last_2_hours']++;
            //     }
            //     if ($diffInMinutes <= 240) {
            //         $counters['last_4_hours']++;
            //     }
            //     if ($diffInMinutes <= 480) {
            //         $counters['last_8_hours']++;
            //     }
            //     if ($diffInMinutes <= 720) {
            //         $counters['last_12_hours']++;
            //     }
            //     if ($diffInMinutes <= 1440) {
            //         $counters['last_24_hours']++;
            //     }
            // }
            foreach ($records as $record) 
            {
                $timestamp = $record->$column;

                if ($timestamp) {
                    $diffInMinutes = $timestamp->diffInMinutes($now);

                    if ($diffInMinutes <= 60) {
                        $counters['last_1_hour']++;
                    }
                    if ($diffInMinutes <= 120) {
                        $counters['last_2_hours']++;
                    }
                    if ($diffInMinutes <= 240) {
                        $counters['last_4_hours']++;
                    }
                    if ($diffInMinutes <= 480) {
                        $counters['last_8_hours']++;
                    }
                    if ($diffInMinutes <= 720) {
                        $counters['last_12_hours']++;
                    }
                    if ($diffInMinutes <= 1440) {
                        $counters['last_24_hours']++;
                    }
                }
            }
            // Assign to your view data
            $page_data['nursing'] = $counters;
        }
        if($type=='incentive')
        {
            $page_data['incentive'] = Incentive_doctor_incentive::where('incentive_status','=','requested')->count();
        }
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type]); 
    }
}
