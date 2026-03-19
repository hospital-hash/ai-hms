<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ph_intra_store_batch_stock extends Model
{
    use HasFactory;
    function getGrnBatchRow()
    {
        return $this->belongsTo('App\Models\Pharmacy\Ph_grn_batches','batch_no','batch_no');
    }

}
