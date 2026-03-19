<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward_master extends Model
{
    use HasFactory;
    
    function getActiveRecords()
    {
        return $this->where(['status'=>1])->get();
    }
}
