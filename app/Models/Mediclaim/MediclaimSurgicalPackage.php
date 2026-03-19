<?php

namespace App\Models\Mediclaim;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediclaimSurgicalPackage extends Model
{
    use HasFactory;
    protected $fillable = ['code','package_id','package_name','ward_master_id','ward_name','package_price','package_img','package_for','service_status','pharmacy_status','status','created_by_id','center_code','created_by_name','time_stamp','tpa_id','tpa_name','billing_head_master_id','billing_head_master_name'];

    function tpa_master()
    {
        
        return $this->belongsTo(TPA_Master::class);
    }
}

