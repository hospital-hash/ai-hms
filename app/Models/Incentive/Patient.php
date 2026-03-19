<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_code',
        'first_name',
        'middle_name',
        'last_name',
        // other columns...
    ];
    public function getFullNameAttribute()
    {
        return "something";
        // return trim(collect([$this->first_name, $this->middle_name, $this->last_name])
        //     ->filter()
        //     ->implode(' '));
    }
}
