<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\{
    Billing_head_master,
    Service_head
};
use App\Models\Member;

class IpdManualServiceCart extends Model
{
    use HasFactory;

    protected $fillable = [
        'ipd_manual_service_id',
        'billing_head_id',
        'service_head_id',
        'service_name',
        'service_code',
        'doctor_id',
        'service_charge',
        'quantity',
    ];

    public function manualService()
    {
        return $this->belongsTo(IpdManualService::class, 'ipd_manual_service_id');
    }

    public function billingHead()
    {
        return $this->belongsTo(Billing_head_master::class, 'billing_head_id');
    }

    public function serviceHead()
    {
        return $this->belongsTo(Service_head::class, 'service_head_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Member::class, 'doctor_id');
    }
    static function getManualServiceByipid($ipid)
    {
        return self::leftJoin(
                    'ipd_manual_services',
                    'ipd_manual_service_carts.ipd_manual_service_id',
                    '=',
                    'ipd_manual_services.id'
                )
                ->where('ipd_manual_service_carts.status', 1)
                ->where('ipd_manual_services.ipd_consult_id', $ipid)
                ->select('ipd_manual_service_carts.*','ipd_manual_services.ipd_consult_id')
                ->get();
    }
    static function getActiveRowById($id)
    {
        return self::leftJoin(
                    'ipd_manual_services',
                    'ipd_manual_service_carts.ipd_manual_service_id',
                    '=',
                    'ipd_manual_services.id'
                )
                ->where('ipd_manual_service_carts.status', 1)
                ->where('ipd_manual_service_carts.id', $id)
                ->select('ipd_manual_service_carts.*','ipd_manual_services.ipd_consult_id')
                ->first();
    }

    public static function getManualServiceReport($post_data)
    {
        // Required date filters
        $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
        $to_date   = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));

        $query = IpdManualServiceCart::join('ipd_manual_services', 'ipd_manual_service_carts.ipd_manual_service_id', '=', 'ipd_manual_services.id')
            ->whereBetween('ipd_manual_service_carts.created_at', [$from_date, $to_date])
            ->select(
                'ipd_manual_service_carts.*',
                'ipd_manual_services.ipd_consult_id',
            );

        // ✅ Filter by IPID (from ipd_manual_services)
        // if (!empty($post_data['ipid'])) {
        //     $query->where('ipd_manual_services.ipd_consult_id', $post_data['ipid']);
        // }

        // ✅ Filter by status (from carts)
        if (!empty($post_data['status'])) {
            $query->where('ipd_manual_service_carts.status', $post_data['status']);
        }

        // ✅ Filter by user (creator)
        if (!empty($post_data['user_id'])) {
            $query->where('ipd_manual_services.created_by', $post_data['user_id']);
        }

        $data= $query->get();
        return $data;
        
    }
}
