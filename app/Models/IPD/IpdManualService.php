<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IPD\IPD_Consultation;
use App\Models\User;

class IpdManualService extends Model
{
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'ipd_consult_id',
        'status',
        'created_by',
        'approved_by',
    ];

    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipd_consult_id');
    }

    public function carts()
    {
        return $this->hasMany(IpdManualServiceCart::class, 'ipd_manual_service_id');
    }
    public function getActiveCarts()
    {
        return $this->hasMany(IpdManualServiceCart::class, 'ipd_manual_service_id')->where('status', 1);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    static function getCartitemByipid($id)
    {
        $query = IpdManualService::join('ipd_manual_service_carts','ipd_manual_services.id','=','ipd_manual_service_carts.ipd_manual_service_id')
                 ->where(['ipd_manual_services.ipd_consult_id'=>$id,'ipd_manual_services.status'=>1])
                 ->select(
                    'ipd_manual_service_carts.*',
                    'ipd_manual_services.ipd_consult_id',
                )
                ->get();
        return $query;
    }
    static function getActiveServicesWithCartsByIpid($id)
    {
        return self::with(['getActiveCarts','ipdConsultation'])->where(['status'=>1,'ipd_consult_id'=>$id])->get();
    }
    


}
