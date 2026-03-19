<?php

namespace App\Models\Account;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountReferralDoctorPaymentCart extends Model
{
    use HasFactory;
    function getreferralDoctorPayment()
    {
        return $this->belongsTo('App\Models\Account\AccountReferralDoctorPayment','bill_no','bill_no');
    }
}
