<?php

namespace App\Http\Controllers\Admin\Reports;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class WardBedRevenueController extends Controller
{
    public function generateReport(Request $request)
    {
        $page_data = get_current_page_data();
        $wardBedData = [];
        $post_data = [];
        
        // Get ward_masters list for dropdown
        $wardMasters = DB::table('ward_masters')
            ->select('id', 'name')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
        
        // Get ward and bed lists for dropdowns
        $wards = DB::table('sub_wards')
            ->select('id', 'name')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
            
        $beds = DB::table('bed_masters')
            ->select('id', 'bed_number', 'sub_ward_id')
            ->where('status', 1)
            ->orderBy('bed_number')
            ->get();
        $request_data = [];
        $wardCategorySummary = [];
        $wardWiseBedRevenue = [];
        
        if($request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($request->from_date));
            $to_date = date("Y-m-d 23:59:59", strtotime($request->to_date));
            
            // Store filter values
            $request_data = [
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
                'ward_master_id' => $request->ward_master_id,
                'ward_id' => $request->ward_id,
                'bed_id' => $request->bed_id
            ];
            
            // Build query with filters
            $query = DB::table('ipd_consultations')
                ->select('ipd_consultations.id', 'ipd_consultations.ip_id', 'ipd_consultations.member_code', 
                        'ipd_consultations.sub_ward_id', 'ipd_consultations.bed_id', 
                        'ipd_consultations.ipd_discount_amount', 'ipd_consultations.write_of_amount', 
                        'ipd_consultations.created_at')
                ->whereBetween('ipd_consultations.created_at', [$from_date, $to_date]);
            
            // Apply ward_master filter
            if ($request->filled('ward_master_id')) {
                $query->join('sub_wards', 'ipd_consultations.sub_ward_id', '=', 'sub_wards.id')
                      ->where('sub_wards.ward_master_id', $request->ward_master_id);
            }
            
            // Apply sub_ward filter
            if ($request->filled('ward_id')) {
                $query->where('ipd_consultations.sub_ward_id', $request->ward_id);
            }
            
            // Apply bed filter
            if ($request->filled('bed_master_id')) {
                $query->where('ipd_consultations.bed_id', $request->bed_master_id);
            }
            
            $consultations = $query->get();
            
            foreach ($consultations as $consultation) {
                $ipId = $consultation->ip_id;
                $uhid = $consultation->member_code;
                
                // Build bed occupancy timeline for this patient
                $bedTimeline = $this->buildBedTimeline($consultation);
                
                // Get all charges and map to ward/bed
                $this->mapServicesToWardBed($ipId, $uhid, $bedTimeline, $wardBedData);
                $this->mapPackagesToWardBed($ipId, $uhid, $bedTimeline, $wardBedData);
                $this->mapOTChargesToWardBed($ipId, $uhid, $wardBedData);
                $this->mapPharmacyToWardBed($ipId, $uhid, $bedTimeline, $wardBedData);
                $this->mapPaymentsToWardBed($ipId, $uhid, $bedTimeline, $wardBedData);
                
                // Add discount from consultation table to initial ward/bed
                $initialKey = $this->initializeWardBed($wardBedData, $consultation->sub_ward_id, $consultation->bed_id);
                $wardBedData[$initialKey]['total_discount'] += 
                    ($consultation->ipd_discount_amount + $consultation->write_of_amount);
            }
            
            // Filter the final results based on ward/bed filters
            if ($request->filled('ward_master_id') || $request->filled('ward_id') || $request->filled('bed_id')) {
                $wardBedData = $this->filterResults($wardBedData, $request->ward_master_id, $request->ward_id, $request->bed_id);
            }
            
            // Remove N/A entries from main table data
            $wardBedData = $this->removeNAEntries($wardBedData);

            // Generate summary data
            $wardCategorySummary = $this->calculateWardCategorySummary($wardBedData);
            $wardWiseBedRevenue = $this->calculateWardWiseBedRevenue($wardBedData);
        }    
        
        return view('admin.reports.ward-bed-revenue', [
            'data' => array_values($wardBedData),
            'page_data' => $page_data,
            'request_data' => $request_data,
            'ward_masters' => $wardMasters,
            'wards' => $wards,
            'beds' => $beds,
            'ward_category_summary' => $wardCategorySummary,
            'ward_wise_bed_revenue' => $wardWiseBedRevenue
        ]);
    }

    /**
     * Remove N/A entries from ward bed data
     */
    private function removeNAEntries($wardBedData)
    {
        return array_filter($wardBedData, function($data) {
            // Keep only entries where ward_master_name and sub_ward_name are not N/A
            return $data['ward_master_name'] != 'N/A' && 
                $data['sub_ward_name'] != 'N/A' &&
                !empty($data['ward_master_id']) &&
                !empty($data['sub_ward_id']);
        });
    }
   
    /**
     * Calculate summary by Ward Category (ward_master)
     */
    private function calculateWardCategorySummary($wardBedData)
    {
        $summary = [];
        $colors = ['bg-purple', 'bg-red', 'bg-orange', 'bg-green', 'bg-blue', 'bg-yellow', 'bg-teal', 'bg-cyan'];
        $colorIndex = 0;
        
        foreach ($wardBedData as $data) {
            // Skip if ward master is N/A
            if ($data['ward_master_name'] == 'N/A' || empty($data['ward_master_id'])) {
                continue;
            }
            
            $wardMasterId = $data['ward_master_id'];
            $wardMasterName = $data['ward_master_name'];
            
            if (!isset($summary[$wardMasterId])) {
                $summary[$wardMasterId] = [
                    'ward_master_id' => $wardMasterId,
                    'ward_master_name' => $wardMasterName,
                    'total_charges' => 0,
                    'total_discount' => 0,
                    'total_paid' => 0,
                    'bed_count' => 0,
                    'bed_ids' => [],
                    'color_class' => $colors[$colorIndex % count($colors)]
                ];
                $colorIndex++;
            }
            
            // Sum up all amounts
            $summary[$wardMasterId]['total_charges'] += $data['total_charges'];
            $summary[$wardMasterId]['total_discount'] += $data['total_discount'];
            $summary[$wardMasterId]['total_paid'] += $data['total_paid'];
            
            // Track unique beds
            if (!in_array($data['bed_id'], $summary[$wardMasterId]['bed_ids'])) {
                $summary[$wardMasterId]['bed_ids'][] = $data['bed_id'];
                $summary[$wardMasterId]['bed_count']++;
            }
        }
        
        // Calculate net revenue and balance for each summary
        foreach ($summary as $key => $value) {
            $summary[$key]['net_revenue'] = $value['total_charges'] - $value['total_discount'];
            $summary[$key]['balance'] = $value['total_charges'] - $value['total_discount'] - $value['total_paid'];
            unset($summary[$key]['bed_ids']);
        }
        
        return array_values($summary);
    }

    /**
     * Calculate Ward-wise Bed Revenue (grouped by ward_master and sub_ward)
     */
    private function calculateWardWiseBedRevenue($wardBedData)
    {
        $wardWise = [];
        
        foreach ($wardBedData as $data) {
            // Skip if ward master or sub ward is N/A
            if ($data['ward_master_name'] == 'N/A' || $data['sub_ward_name'] == 'N/A' || 
                empty($data['ward_master_id']) || empty($data['sub_ward_id'])) {
                continue;
            }
            
            $wardMasterId = $data['ward_master_id'];
            $subWardId = $data['sub_ward_id'];
            $key = $wardMasterId . '_' . $subWardId;
            
            if (!isset($wardWise[$key])) {
                $wardWise[$key] = [
                    'ward_master_id' => $wardMasterId,
                    'ward_master_name' => $data['ward_master_name'],
                    'sub_ward_id' => $subWardId,
                    'sub_ward_name' => $data['sub_ward_name'],
                    'total_charges' => 0,
                    'total_discount' => 0,
                    'total_paid' => 0,
                    'bed_count' => 0,
                    'bed_ids' => []
                ];
            }
            
            // Sum up all amounts
            $wardWise[$key]['total_charges'] += $data['total_charges'];
            $wardWise[$key]['total_discount'] += $data['total_discount'];
            $wardWise[$key]['total_paid'] += $data['total_paid'];
            
            // Track unique beds
            if (!in_array($data['bed_id'], $wardWise[$key]['bed_ids'])) {
                $wardWise[$key]['bed_ids'][] = $data['bed_id'];
                $wardWise[$key]['bed_count']++;
            }
        }
        
        // Calculate net revenue and balance for each ward
        foreach ($wardWise as $key => $value) {
            $wardWise[$key]['net_revenue'] = $value['total_charges'] - $value['total_discount'];
            $wardWise[$key]['balance'] = $value['total_charges'] - $value['total_discount'] - $value['total_paid'];
            unset($wardWise[$key]['bed_ids']);
        }
        
        // Remove bed_ids array and sort by ward_master
        $result = array_values($wardWise);
        usort($result, function($a, $b) {
            if ($a['ward_master_id'] == $b['ward_master_id']) {
                return $a['sub_ward_id'] <=> $b['sub_ward_id'];
            }
            return $a['ward_master_id'] <=> $b['ward_master_id'];
        });
        
        return $result;
    }
    
    
    
    /**
     * Filter results based on ward_master, ward and bed selection
     */
    private function filterResults($wardBedData, $wardMasterId = null, $wardId = null, $bedId = null)
    {
        if (empty($wardBedData)) {
            return $wardBedData;
        }
        
        return array_filter($wardBedData, function($data) use ($wardMasterId, $wardId, $bedId) {
            $matchWardMaster = empty($wardMasterId) || $data['ward_master_id'] == $wardMasterId;
            $matchWard = empty($wardId) || $data['sub_ward_id'] == $wardId;
            $matchBed = empty($bedId) || $data['bed_id'] == $bedId;
            return $matchWardMaster && $matchWard && $matchBed;
        });
    }
    
    /**
     * Build bed occupancy timeline for a patient
     */
    private function buildBedTimeline($consultation)
    {
        $timeline = [];
        
        // Initial admission
        $timeline[] = [
            'from_date' => Carbon::parse($consultation->created_at),
            'to_date' => null,
            'sub_ward_id' => $consultation->sub_ward_id,
            'bed_id' => $consultation->bed_id
        ];
        
        // Get all bed transfers for this patient
        $transfers = DB::table('ipd_bed_transfers')
            ->where('ipid', $consultation->ip_id)
            ->where('status', '1')
            ->orderBy('transfer_date', 'asc')
            ->get();
        
        foreach ($transfers as $index => $transfer) {
            $transferDate = Carbon::createFromTimestamp($transfer->transfer_date);
            
            // Set end date for previous timeline entry
            $lastIndex = count($timeline) - 1;
            $timeline[$lastIndex]['to_date'] = $transferDate;
            
            // Add new timeline entry
            $timeline[] = [
                'from_date' => $transferDate,
                'to_date' => null,
                'sub_ward_id' => $transfer->to_ward_id,
                'bed_id' => $transfer->to_bed_id
            ];
        }
        
        return $timeline;
    }
    
    /**
     * Find which ward/bed patient was in at given timestamp
     */
    private function findWardBedAtTime($timeline, $timestamp)
    {
        $checkTime = Carbon::parse($timestamp);
        
        foreach ($timeline as $period) {
            $fromDate = $period['from_date'];
            $toDate = $period['to_date'];
            
            if ($checkTime->gte($fromDate)) {
                if ($toDate === null || $checkTime->lt($toDate)) {
                    return [
                        'sub_ward_id' => $period['sub_ward_id'],
                        'bed_id' => $period['bed_id']
                    ];
                }
            }
        }
        
        return null;
    }
    
    /**
     * Initialize ward/bed entry if not exists
     */
    private function initializeWardBed(&$wardBedData, $subWardId, $bedId)
    {
        $key = $subWardId . '_' . $bedId;
        if (!isset($wardBedData[$key])) {
            // Get sub_ward details with ward_master join
            $subWardData = DB::table('sub_wards')
                ->leftJoin('ward_masters', 'sub_wards.ward_master_id', '=', 'ward_masters.id')
                ->select('sub_wards.name as sub_ward_name', 
                        'sub_wards.ward_master_id',
                        'ward_masters.name as ward_master_name')
                ->where('sub_wards.id', $subWardId)
                ->first();
            
            $bedNumber = DB::table('bed_masters')
                ->where('id', $bedId)
                ->value('bed_number');
            
            $wardBedData[$key] = [
                'ward_master_id' => $subWardData->ward_master_id ?? null,
                'ward_master_name' => $subWardData->ward_master_name ?? 'N/A',
                'sub_ward_id' => $subWardId,
                'sub_ward_name' => $subWardData->sub_ward_name ?? 'N/A',
                'bed_id' => $bedId,
                'bed_number' => $bedNumber ?? 'N/A',
                'total_charges' => 0,
                'total_discount' => 0,
                'total_paid' => 0
            ];
        }
        return $key;
    }
    
    /**
     * Map IPD Services to Ward/Bed
     */
    private function mapServicesToWardBed($ipId, $uhid, $timeline, &$wardBedData)
    {
        $services = DB::table('ipd_service_carts')
            ->select('service_charge', 'created_at')
            ->where(['uhid' => $uhid, 'ipid' => $ipId])
            ->where('status', '!=', 6)
            ->whereNull('cancellation_receipt_no')
            ->get();
        
        foreach ($services as $service) {
            $wardBed = $this->findWardBedAtTime($timeline, $service->created_at);
            if ($wardBed) {
                $key = $this->initializeWardBed($wardBedData, $wardBed['sub_ward_id'], $wardBed['bed_id']);
                $wardBedData[$key]['total_charges'] += $service->service_charge;
            }
        }
    }
    
    /**
     * Map IPD Packages to Ward/Bed
     */
    private function mapPackagesToWardBed($ipId, $uhid, $timeline, &$wardBedData)
    {
        $packages = DB::table('ipd_tpa_pacakage_carts')
            ->select('package_price', 'created_at')
            ->where(['uhid' => $uhid, 'ipid' => $ipId])
            ->where('status', '!=', 2)
            ->get();
        
        foreach ($packages as $package) {
            $wardBed = $this->findWardBedAtTime($timeline, $package->created_at);
            if ($wardBed) {
                $key = $this->initializeWardBed($wardBedData, $wardBed['sub_ward_id'], $wardBed['bed_id']);
                $wardBedData[$key]['total_charges'] += $package->package_price;
            }
        }
    }
    
    /**
     * Map OT Charges to Ward/Bed
     */
    private function mapOTChargesToWardBed($ipId, $uhid, &$wardBedData)
    {
        $otCharges = DB::table('ot_charge_posts')
            ->select('ot_post_id', 'ward_id', 'bed_id')
            ->where(['uhid' => $uhid, 'ipid_opid' => $ipId, 'status' => 1])
            ->get();
        
        foreach ($otCharges as $otCharge) {
            $otChargeCarts = DB::table('ot_charge_post_carts')
                ->select('ot_service_charge_amount')
                ->where(['ot_post_id' => $otCharge->ot_post_id, 'uhid' => $uhid, 'ipid_opid' => $ipId, 'status' => 1])
                ->get();
            
            foreach ($otChargeCarts as $cart) {
                $key = $this->initializeWardBed($wardBedData, $otCharge->ward_id, $otCharge->bed_id);
                $wardBedData[$key]['total_charges'] += $cart->ot_service_charge_amount;
            }
        }
    }
    
    /**
     * Map Pharmacy to Ward/Bed
     */
    private function mapPharmacyToWardBed($ipId, $uhid, $timeline, &$wardBedData)
    {
        $pharmacyItems = DB::table('ph_intra_store_issue_to_patient_carts')
            ->select('sale_item_amount', 'created_at')
            ->where(['ip_id' => $ipId, 'uh_id' => $uhid])
            ->get();
        
        foreach ($pharmacyItems as $item) {
            $wardBed = $this->findWardBedAtTime($timeline, $item->created_at);
            if ($wardBed) {
                $key = $this->initializeWardBed($wardBedData, $wardBed['sub_ward_id'], $wardBed['bed_id']);
                $wardBedData[$key]['total_charges'] += $item->sale_item_amount;
            }
        }
    }
    
    /**
     * Map Payments to Ward/Bed
     */
    private function mapPaymentsToWardBed($ipId, $uhid, $timeline, &$wardBedData)
    {
        $payments = DB::table('ipd_transactions')
            ->select('credit_amount', 'created_at')
            ->where(['uhid' => $uhid, 'ipid' => $ipId, 'transaction_type' => 'Credit', 'reason' => 'Add Balance', 'status' => 1])
            ->get();
        
        foreach ($payments as $payment) {
            $wardBed = $this->findWardBedAtTime($timeline, $payment->created_at);
            if ($wardBed) {
                $key = $this->initializeWardBed($wardBedData, $wardBed['sub_ward_id'], $wardBed['bed_id']);
                $wardBedData[$key]['total_paid'] += $payment->credit_amount;
            }
        }
    }
}