<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IPD\{
    Floor_master,
    Sub_ward,
    IPD_Consultation
};
use App\Models\Doctor_unit;
class Bed_Master extends Model
{
    protected $table = "bed_masters";
    use HasFactory;

     public function floor()
    {
        return $this->belongsTo(Floor_master::class, 'floor_master_id');
    }

    public function subWard()
    {
        return $this->belongsTo(Sub_ward::class, 'sub_ward_id');
    }

    public function unit()
    {
        return $this->belongsTo(Doctor_unit::class, 'unit_id');
    }

    public function activeAdmission()
    {
        return $this->hasOne(IPD_Consultation::class, 'bed_id')
                    ->where('status', 1);
    }
}
