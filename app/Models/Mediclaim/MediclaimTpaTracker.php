<?php

namespace App\Models\Mediclaim;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediclaimTpaTracker extends Model
{
    use HasFactory;

    ##########   all function for IPD     ##########
    // beloangs to relationship with ipd consultation
    function ipd_consultation()
    {
        return $this->belongsTo('App\Models\IPD\IPD_Consultation','ipid','ip_id');
    }
}

