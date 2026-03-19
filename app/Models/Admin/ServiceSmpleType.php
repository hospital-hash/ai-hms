<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceSmpleType extends Model
{
    use HasFactory;

    protected $table = 'service_smple_types'; // table name

    protected $primaryKey = 'id'; // primary key (change if different)

    protected $fillable = [
        'name',
        'status',
        // add other columns you want to mass assign
    ];

    // Example relationship (if it belongs to service_master)
    public function serviceMaster()
    {
        return $this->hasMany(\App\Models\Admin\Service_master::class, 'sample_type_id', 'id');
    }
}
