<?php

namespace App\Models\MRD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pharmacy\{
    Ph_item_master,
    Ph_grn_batches
};
use App\Models\IPD\{
    IPD_Consultation
};

class NursingCareIpdPharmacyCart extends Model
{
    use HasFactory;
    public function phItemMaster()
    {
        return $this->belongsTo(Ph_item_master::class, 'ph_item_master_id');
    }

    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipd_consultation_id');
    }

    public function phGrnBatch()
    {
        return $this->belongsTo(Ph_grn_batches::class, 'batch_id');
    }
    public function fetchRow($id)
    {
        return $this->find($id);
    }
    public function NursingCareIpdPharmacy()
    {
        return $this->belongsTo(NursingCareIpdPharmacy::class,'nursing_care_ipd_ph_id','id');
    }
}
