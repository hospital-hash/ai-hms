<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\Service_head;

class Billing_head_master extends Model
{
    use HasFactory;
    function serviceHead()
    {
        return $this->hasMany(Service_head::class);
    }
}
