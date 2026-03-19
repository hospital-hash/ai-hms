<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\{
    Billing_head_master,
    Service_master,
};

class Service_head extends Model
{
    use HasFactory;
    function serviceMaster()
    {
        return $this->hasMany(Service_master::class);
    }
    function billingHead()
    {
        return $this->belongsTo(Billing_head_master::class);
    }
}
