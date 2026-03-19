<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IPD\{
    IPD_Consultation
};
use App\Models\OT\Ot_request_ot_booking;

class IpdTpaPacakageCart extends Model
{
    use HasFactory;

    function getPackage()
    {
        return $this->belongsTo('App\Models\IPD\IpdTpaPackage','bill_no','bill_no')->select(['uhid', 'ipid']);
    }
    public function ipdConsultationByIpid()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipid', 'ip_id');
    }
    public function otRequestOtBookings()
    {
        return $this->hasMany(Ot_request_ot_booking::class, 'ipd_tpa_pacakage_cart_id', 'id');
    }
}
