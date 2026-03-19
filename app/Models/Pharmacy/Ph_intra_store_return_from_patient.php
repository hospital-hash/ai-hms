<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pharmacy\Ph_intra_store_issue_to_patient_cart;
use App\Models\IPD\IPD_Consultation;


class Ph_intra_store_return_from_patient extends Model
{
    use HasFactory;

    public function issueToPatientCarts()
    {
        return $this->hasMany(
            Ph_intra_store_issue_to_patient_cart::class,
            'return_receipt_no', // Foreign key in issue_to_patient_cart table
            'receipt_no'         // Local key in return_from_patient table
        );
    }

    public function ipdConsultation()
    {
        return $this->belongsTo(
            IPD_Consultation::class, // Fully imported class
            'ip_id',                 // Foreign key in this table
            'ip_id'                  // Local key in IPD_Consultation
        );
    }
}
