<?php

namespace App\Models\MRD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MRD\NursingCareIpdPharmacyCart;
use App\Models\IPD\{
    IPD_Consultation
};

class NursingCareIpdPharmacy extends Model
{
    use HasFactory;
    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipd_consultation_id');
    }
    public function NursingCareIpdPharmacyCart()
    {
        return $this->hasMany(NursingCareIpdPharmacyCart::class,'nursing_care_ipd_ph_id');
    }
}
