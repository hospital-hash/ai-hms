<?php

namespace App\Models\MRD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\IPD\{
    IPD_Consultation,
};
use App\Models\{
    User
};

class NursingCareIpd extends Model
{
    use HasFactory;

    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipd_consultation_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
