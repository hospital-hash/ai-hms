<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SOC_service extends Model
{
    protected $table = "soc_services";
    use HasFactory;
    protected $fillable = [
        'code',
        'company_id',
        'billing_head_id',
        'service_head_id',
        'service_master_id',
        'ward_id',
        'soc_charge',
        'status',
        'timestamp',
        'created_at',
        'updated_at',
    ];
}
