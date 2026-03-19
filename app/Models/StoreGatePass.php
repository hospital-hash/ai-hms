<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StoreGatePass extends Model
{
    use SoftDeletes;

    protected $table = 'store_gate_passes';

    protected $fillable = [
        'pass_no', 'pass_type', 'vendor', 'from_store', 'purpose',
        'vehicle_no', 'carrier_name', 'contact_no', 'pass_date',
        'expected_return_date', 'actual_return_date', 'status',
        'remarks', 'created_by', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'pass_date'            => 'date',
        'expected_return_date' => 'date',
        'actual_return_date'   => 'date',
        'approved_at'          => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function items()
    {
        return $this->hasMany(StoreGatePassItem::class, 'gate_pass_id');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'OPEN'               => '<span class="badge badge-info">OPEN</span>',
            'OUT'                => '<span class="badge badge-warning">OUT</span>',
            'PARTIALLY_RETURNED' => '<span class="badge badge-primary">PARTIAL RETURN</span>',
            'RETURNED'           => '<span class="badge badge-success">RETURNED</span>',
            'CANCELLED'          => '<span class="badge badge-danger">CANCELLED</span>',
            default              => '<span class="badge badge-secondary">'.$this->status.'</span>',
        };
    }

    // ── Static helpers ─────────────────────────────────────────────────────────

    /**
     * Generate the next sequential gate pass number.
     * Format: GP/YYYY/00001
     */
    public static function generatePassNo(): string
    {
        $year   = date('Y');
        $prefix = "GP/{$year}/";
        $last   = self::where('pass_no', 'like', $prefix.'%')
                      ->orderBy('id', 'desc')
                      ->value('pass_no');

        $seq = $last ? ((int) substr($last, -5)) + 1 : 1;

        return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
    }
}
