<?php

namespace App\Models\Incentive;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Incentive\Incentive_doctor_incentive_cart;
use App\Models\{
    Member,
};

class Incentive_doctor_incentive extends Model
{
    use HasFactory;
    public function incentiveCart()
    {
        return $this->hasMany(Incentive_doctor_incentive_cart::class, 'receipt_no', 'receipt_no');
    }
    public function member()
    {
        return $this->belongsTo(Member::class, 'doctor_id', 'member_code');
    }
    
}
