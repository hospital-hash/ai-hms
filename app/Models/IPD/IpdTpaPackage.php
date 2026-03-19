<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpdTpaPackage extends Model
{
    use HasFactory;

    // get package cart data
    function getPackageCart()
    {
        return $this->hasMany('App\Models\IPD\IpdTpaPacakageCart','bill_no','bill_no');
    }
    // get ipd patient consultation data
    function getIpdDetails()
    {
        return $this->belongsTo('App\Models\IPD\IPD_Consultation','ipid','ip_id');
    }
}
