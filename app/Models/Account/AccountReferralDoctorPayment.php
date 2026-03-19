<?php

namespace App\Models\Account;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountReferralDoctorPayment extends Model
{
    use HasFactory;
    
    function referralDoctorPaymentCart()
    {
        return $this->hasMany('App\Models\Account\AccountReferralDoctorPaymentCart','bill_no','bill_no');
    }
}
