<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service_master extends Model
{
    use HasFactory;
    function serviceHead()
    {
        return $this->belongsTo(Service_head::class);
    }

    function serviceSmpleType()
    {
        return $this->belongsTo(ServiceSmpleType::class,'sample_type_id', 'id');
    }
}
