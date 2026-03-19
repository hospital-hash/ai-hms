<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MRD\NursingCareIpdPharmacyCart;

class Ph_item_master extends Model
{
    use HasFactory;
    public function nursingCarts()
    {
        return $this->hasMany(NursingCareIpdPharmacyCart::class, 'ph_item_master_id');
    }
    
}
