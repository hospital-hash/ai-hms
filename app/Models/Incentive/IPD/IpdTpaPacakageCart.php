<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IpdTpaPacakageCart extends Model
{
    use HasFactory;

    function getPackage()
    {
        return $this->belongsTo('App\Models\IPD\IpdTpaPackage','bill_no','bill_no')->select(['uhid', 'ipid']);
    }
}
