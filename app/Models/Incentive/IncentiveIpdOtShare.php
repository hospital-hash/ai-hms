<?php

namespace App\Models\Incentive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentiveIpdOtShare extends Model
{
    use HasFactory;

    protected $table = 'incentive_ipd_ot_shares';

    protected $fillable = [
        'type',
        'ipd_consultation_id',
        'ipid',
        'doctor_id',
        'patient_share',
        'percent',
        'net_share',
        'ot_share',
        'status',
    ];
}
