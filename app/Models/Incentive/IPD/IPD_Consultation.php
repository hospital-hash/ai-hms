<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IPD_Consultation extends Model
{
    protected $table = "ipd_consultations";
    use HasFactory;

    ##########   all function for mediclaim     ##########
    // tpa tracker has many relationship
    function mediclaim_tpa_tracker()
    {
        return $this->hasMany('App\Models\Mediclaim\MediclaimTpaTracker','ipid','ip_id');
    }
}
