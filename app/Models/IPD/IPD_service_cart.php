<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IPD_service_cart extends Model
{
    protected $table = "ipd_service_carts";
    use HasFactory;

    protected $fillable = [
        'id', // <-- add this
        'billing_head_id',
        'service_head_id',
        'service_master_id',
        'service_name',
        'service_code',
        'service_charge',
        'ipd_service_charge',
        'quantity',
        'doctor_code',
        'doctor',
        'created_at',
        'updated_at',
        'is_manual'
    ];

    public $timestamps = true;
    static function getActiveCartItemsByipid($ipid)
    {
        return IPD_service_cart::where([ 'ipid'=>$ipid])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
    }
}
