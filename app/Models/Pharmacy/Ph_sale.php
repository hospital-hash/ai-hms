<?php

namespace App\Models\Pharmacy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhSale extends Model
{
    use HasFactory;

    protected $table = 'ph_sales';

    protected $fillable = [
        'member_type',
        'member_code',
        'opid_ipid',
        'patient_name',
        'patient_address',
        'ph_mobile_no',
        'receipt_no',
        'bill_date',
        'doctor_code',
        'company_name',
        'store_id',
        'base_price',
        'tax_amount',
        'round_of',
        'payable_amount',
        'collect_amt',
        'ph_net_discount_amt',
        'paid_amt',
        'after_discount_payable_amt',
        'department_discount_amount',
        'payment_mode',
        'bank_id',
        'cheque_date',
        'check_number',
        'online_payment_type_id',
        'online_card_number',
        'online_bank_id',
        'online_reference_no',
        'remarks',
        'id_proof'
    ];

    /* Relationships */

    public function carts()
    {
        return $this->hasMany(PhSaleCart::class, 'sale_id');
    }

    public function discountApprovals()
    {
        return $this->hasMany(PhSaleDiscountApproval::class, 'sale_id');
    }

    public function returns()
    {
        return $this->hasMany(PhSaleReturn::class, 'sale_id');
    }
}

