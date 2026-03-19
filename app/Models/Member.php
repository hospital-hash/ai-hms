<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member_detail;
use App\Models\IPD\IPD_Consultation;

class Member extends Model
{
    use HasFactory;

    function fullName()
    {
        // Collect name parts (excluding title first)
        $nameParts = array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name
        ]);

        // If no name exists, return empty string
        if (empty($nameParts)) {
            return '';
        }

        // Add title only if name exists
        array_unshift($nameParts, $this->title);

        // Remove empty title automatically
        return implode(' ', array_filter($nameParts));
    }
    
     // Define the one-to-one relationship with MemberDetail
     public function memberDetail()
     {
         return $this->hasOne(Member_detail::class, 'member_id', 'id');
     }
     // Define the relationship to the IpdConsultation (Doctor has many consultations)
    public function consultations()
    {
        return $this->hasMany(IpdConsultation::class, 'doctor_id', 'id');
    }
}
