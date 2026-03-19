<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IPD\{
    IPD_Consultation
};

class Gender extends Model
{
    protected $table = 'genders';
    use HasFactory;
    public function ipdConsultations()
    {
        return $this->hasMany(IPD_Consultation::class, 'gender', 'id');
    }
}
