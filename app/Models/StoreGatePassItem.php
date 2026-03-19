<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreGatePassItem extends Model
{
    protected $table = 'store_gate_pass_items';

    protected $fillable = [
        'gate_pass_id', 'grn_batch_id', 'item_code', 'item_name',
        'batch_no', 'model_no', 'brand', 'serial_no',
        'qty_sent', 'qty_returned', 'repair_status', 'item_remarks',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function gatePass()
    {
        return $this->belongsTo(StoreGatePass::class, 'gate_pass_id');
    }

    public function grnBatch()
    {
        return $this->belongsTo(StoreGrnBatch::class, 'grn_batch_id');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getPendingQtyAttribute(): float
    {
        return max(0, $this->qty_sent - $this->qty_returned);
    }
}
