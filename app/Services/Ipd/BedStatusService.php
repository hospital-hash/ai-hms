<?php

namespace App\Services\Ipd;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BedStatusService
{
    /**
     * Update or insert bed status for a specific bed
     *
     * @param int|null $ipid - IPD consultation ID
     * @param int $bedId - Bed ID
     * @param string $flag - 'admitted' or 'discharged'
     * @param int|null $departmentId - Optional department ID (will auto-fetch if not provided)
     * @return bool
     */
    public function updateBedStatus($ipid, $bedId, $flag, $departmentId = null)
    {
        // Get bed details with ward information
        $bed = $this->getBedDetails($bedId);
        
        if (!$bed) {
            \Log::error("Bed not found: {$bedId}");
            return false;
        }

        // Get department_id if not provided
        if (!$departmentId && $ipid) {
            $departmentId = $this->getDepartmentIdFromConsultation($ipid);
        }
        
        // Determine status: 1 = Occupied/Admitted, 0 = Vacant/Discharged
        $status = ($flag === 'admitted') ? 0 : 1;

        // Check if record exists for this bed on current date
        $existingRecord = $this->getBedStatusForToday($bedId);
        
        if ($existingRecord) {
            return $this->updateExistingBedStatus($existingRecord->id, $ipid, $departmentId, $bed->ward_id, $status);
        } else {
            return $this->insertNewBedStatus($ipid, $departmentId, $bed->ward_id, $bedId, $status);
        }
    }

    /**
     * Get bed details with ward information
     *
     * @param int $bedId
     * @return object|null
     */
    protected function getBedDetails($bedId)
    {
        return DB::table('bed_masters as bm')
            ->leftJoin('sub_wards as sw', 'sw.id', '=', 'bm.sub_ward_id')
            ->select(
                'bm.id as bed_id',
                'sw.ward_master_id as ward_id',
                'sw.id as sub_ward_id'
            )
            ->where('bm.id', $bedId)
            ->first();
    }

    /**
     * Get department ID from IPD consultation
     *
     * @param int $ipid
     * @return int|null
     */
    protected function getDepartmentIdFromConsultation($ipid)
    {
        $consultation = DB::table('ipd_consultations')
            ->where('id', $ipid)
            ->first();
        
        return $consultation ? $consultation->department_id : null;
    }

    /**
     * Check if bed status exists for today
     *
     * @param int $bedId
     * @return object|null
     */
    protected function getBedStatusForToday($bedId)
    {
        return DB::table('ipd_bed_statuses')
            ->where('bed_id', $bedId)
            ->whereDate('created_at', Carbon::today())
            ->first();
    }

    /**
     * Update existing bed status record
     *
     * @param int $recordId
     * @param int|null $ipid
     * @param int|null $departmentId
     * @param int|null $wardId
     * @param int $status
     * @return bool
     */
    protected function updateExistingBedStatus($recordId, $ipid, $departmentId, $wardId, $status)
    {
        try {
            DB::table('ipd_bed_statuses')
                ->where('id', $recordId)
                ->update([
                    'ipid'          => $ipid,
                    'department_id' => $departmentId,
                    'ward_id'       => $wardId,
                    'status'        => $status,
                    'updated_by_id' => Auth::id(),
                    'updated_at'    => Carbon::now(),
                ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error("Error updating bed status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Insert new bed status record
     *
     * @param int|null $ipid
     * @param int|null $departmentId
     * @param int|null $wardId
     * @param int $bedId
     * @param int $status
     * @return bool
     */
    protected function insertNewBedStatus($ipid, $departmentId, $wardId, $bedId, $status)
    {
        try {
            DB::table('ipd_bed_statuses')->insert([
                'ipid'          => $ipid,
                'department_id' => $departmentId,
                'ward_id'       => $wardId,
                'bed_id'        => $bedId,
                'status'        => $status,
                'updated_by_id' => Auth::id(),
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ]);
            
            return true;
        } catch (\Exception $e) {
            \Log::error("Error inserting bed status: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark bed as occupied (for admission)
     *
     * @param int $ipid
     * @param int $bedId
     * @param int|null $departmentId
     * @return bool
     */
    public function markBedOccupied($ipid, $bedId, $departmentId = null)
    {
        return $this->updateBedStatus($ipid, $bedId, 'admitted', $departmentId);
    }

    /**
     * Mark bed as vacant (for discharge)
     *
     * @param int $bedId
     * @return bool
     */
    public function markBedVacant($bedId)
    {
        return $this->updateBedStatus(null, $bedId, 'discharged');
    }

    /**
     * Transfer patient from one bed to another
     *
     * @param int $ipid
     * @param int $oldBedId
     * @param int $newBedId
     * @param int|null $departmentId
     * @return bool
     */
    public function transferBed($ipid, $oldBedId, $newBedId, $departmentId = null)
    {
        // Mark old bed as vacant
        $vacantOld = $this->markBedVacant($oldBedId);
        
        // Mark new bed as occupied
        $occupyNew = $this->markBedOccupied($ipid, $newBedId, $departmentId);
        
        return $vacantOld && $occupyNew;
    }

    /**
 * Get today's bed status count
 */
public function getTodayBedCount($detailed = false)
{
    $today = Carbon::today();
    
    if ($detailed) {
        $occupied = DB::table('ipd_bed_statuses')
            ->whereDate('created_at', $today)
            ->where('status', 0)
            ->count();
        
        $vacant = DB::table('ipd_bed_statuses')
            ->whereDate('created_at', $today)
            ->where('status', 1)
            ->count();
        
        return [
            'total' => $occupied + $vacant,
            'occupied' => $occupied,
            'vacant' => $vacant
        ];
    }
    
    return DB::table('ipd_bed_statuses')
        ->whereDate('created_at', $today)
        ->count();
}
}