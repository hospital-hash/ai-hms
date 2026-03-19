<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pharmacy\Ph_intra_store_return_from_patient;

class Ph_intra_store_issue_to_patient_cart extends Model
{
    use HasFactory;

     protected $fillable = [
        'ip_id',
        'sale_item_amount',
        'discount_type',
        'discount_type_amt',
        'discount_amount',
        // add any other fields you want mass-assignable
    ];
    public function returnFromPatient()
    {
        return $this->belongsTo(
            Ph_intra_store_return_from_patient::class,
            'return_receipt_no', // Foreign key in issue_to_patient_cart table
            'receipt_no'         // Owner key in return_from_patient table
        );
    }
}
