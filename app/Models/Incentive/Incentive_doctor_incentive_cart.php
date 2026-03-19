<?php

namespace App\Models\Incentive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Incentive\IncentiveDoctorIncentiveCart;
use App\Models\IPD\IPD_Consultation;
class Incentive_doctor_incentive_cart extends Model
{
    use HasFactory;

    public function incentives()
    {
        return $this->hasMany(IncentiveDoctorIncentive::class, 'receipt_no', 'receipt_no');
    }

    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipid_opid', 'ip_id');
    }
}
