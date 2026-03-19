<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pharmacy\Ph_item_master;
class Ph_grn_batches extends Model
{
    use HasFactory;

    public function phItemMaster()
    {
        return $this->hasOne(Ph_item_master::class, 'id', 'item_id');
    }
    
}
