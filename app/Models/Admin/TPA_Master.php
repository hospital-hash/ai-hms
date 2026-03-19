<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TPA_Master extends Model
{
    protected $table = "tpa_masters";
    use HasFactory;
    // one to many relationshipo with mediclaim_surgical_packages
    function mediclaim_surgical_packages()
    {
        return $this->hasMany(MediclaimSurgicalPackage::class);
    }
    function getActiveRecords()
    {
        return $this->where(['status'=>1])->get();
    }

}
