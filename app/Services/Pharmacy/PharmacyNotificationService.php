<?php

namespace App\Services\Pharmacy;

use App\Events\Pharmacy\PharmacyItemIssuedToNursing;
use App\Models\MRD\{
    NursingCareIpdPharmacy,
    NursingCareSubWardRight
};
use App\Models\User;

use Illuminate\Support\Facades\Log;

class PharmacyNotificationService
{
    /**
     * Handle pharmacy item issued notification
     */
    public static function handleItemIssued(NursingCareIpdPharmacy $nursingCareRecord, $issueData = [])
    {
        try {
            // Get target users based on sub_ward_id
            $targetUsers = self::getTargetUsers($nursingCareRecord);
            
            if ($targetUsers->isEmpty()) {
                Log::info('No target users found for pharmacy notification', [
                    'nursing_care_id' => $nursingCareRecord->id,
                    'sub_ward_id' => $nursingCareRecord->ipdConsultation->sub_ward_id ?? null
                ]);
                return;
            }

            // Fire the event
            event(new PharmacyItemIssuedToNursing($nursingCareRecord, $targetUsers, $issueData));
            
            Log::info('Pharmacy item issued notification sent', [
                'nursing_care_id' => $nursingCareRecord->id,
                'target_users_count' => $targetUsers->count(),
                'order_no' => $nursingCareRecord->order_no
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending pharmacy notification: ' . $e->getMessage(), [
                'nursing_care_id' => $nursingCareRecord->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Get target users based on sub_ward_id from nursing_care_sub_ward_rights
     */
    private static function getTargetUsers(NursingCareIpdPharmacy $nursingCareRecord)
    {
        $subWardId = $nursingCareRecord->ipdConsultation->sub_ward_id ?? null;
        if (!$subWardId) {
            return collect();
        }

        // Get users who have rights to this sub_ward
        return $users = NursingCareSubWardRight::where(['sub_ward_id'=>$subWardId])->get();
    }
}

?> 