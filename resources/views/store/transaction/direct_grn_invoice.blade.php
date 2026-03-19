@extends('layouts/invoice_master')
@section('title', $page_data['page_title'] ?? 'Direct GRN')
@section('body_container')
@section('headerTitle', 'Direct GRN')
<?php 
$qr_code = @$result->qr_code ?? 'default.png';
$qr_code_path = url(website_setting()->assets.'/qr_code/store_grn_purchase/'.$qr_code);
?>
@section('qr_code_path', $qr_code_path)
<?php 
error_reporting(0);
date_default_timezone_set("Asia/Kolkata");

// Comprehensive helper functions
function safeFloat($value, $default = 0) {
    if (is_null($value) || $value === '' || $value === false) {
        return $default;
    }
    return floatval($value);
}

function safeString($value, $default = '') {
    if (is_null($value) || $value === false) {
        return $default;
    }
    return strval($value);
}

function safeInt($value, $default = 0) {
    if (is_null($value) || $value === '' || $value === false) {
        return $default;
    }
    return intval($value);
}

function safeDivide($numerator, $denominator, $default = 0) {
    $num = safeFloat($numerator);
    $den = safeFloat($denominator);
    if ($den == 0) {
        return $default;
    }
    return $num / $den;
}

function safeDate($date, $format = 'd-m-Y', $default = '') {
    if (is_null($date) || $date === '' || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return $default;
    }
    try {
        return date($format, strtotime($date));
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Returns warranty expiry status label and color for print display.
 * Green  = valid (>90 days left)
 * Orange = expiring soon (<=90 days)
 * Red    = expired
 */
function warrantyStatus($expiry_date_str) {
    if (!$expiry_date_str || $expiry_date_str === '-') {
        return ['label' => '-', 'color' => '#000000'];
    }
    try {
        $expiry = new DateTime($expiry_date_str);
        $today  = new DateTime(date('Y-m-d'));
        $diff   = $today->diff($expiry);
        $days   = (int)$diff->format('%r%a'); // negative = past
        if ($days < 0) {
            return ['label' => $expiry_date_str . ' (Expired)', 'color' => '#cc0000'];
        } elseif ($days <= 90) {
            return ['label' => $expiry_date_str . ' (Expiring Soon)', 'color' => '#cc6600'];
        } else {
            return ['label' => $expiry_date_str, 'color' => '#006600'];
        }
    } catch (Exception $e) {
        return ['label' => $expiry_date_str, 'color' => '#000000'];
    }
}
?>

{{-- ===== GRN HEADER INFO TABLE ===== --}}
<table class="table" style="width:100%; cellspacing:0; border:1px solid #000000;">
    <tbody>
        <tr>
            <td width="20%">GRN No.</td>
            <td width="30%">: {{safeString(@$result->grn_number, 'N/A')}}</td>
            <td width="20%">Date &amp; Time</td>
            <td width="30%">: {{safeString($result->created_at ?? date('Y-m-d H:i:s'))}}</td>
        </tr>
        <tr>
            <td width="20%">Invoice Date</td>
            <td width="30%">: {{safeDate(@$result->invoice_date)}}</td>
            <td width="20%">Invoice No</td>
            <td width="30%">: {{safeString(@$result->invoice_no, 'N/A')}}</td>
        </tr>
        <tr>
            <td width="20%">Vendor</td>
            <td width="30%">: {{safeString($result->vendor_name ?? '', 'N/A')}}</td>
            <td width="20%">Chalan No.</td>
            <td width="30%">: {{safeString(@$result->challan_no, 'N/A')}}</td>
        </tr>
        <tr>
            <td width="20%">Receiver</td>
            <td width="30%">: {{safeString(@$result->receiver_name, 'N/A')}}</td>
            <td width="20%"></td>
            <td width="30%"></td>
        </tr>
    </tbody>
</table>

{{-- ===== ITEMS TABLE (with Warranty columns) ===== --}}
<table class="table" style="width:100%;">
    <thead>
        <tr>
            <th style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Sr.</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Item</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Batch</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Model</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Exp Date</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Company</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Unit</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Req Qty</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Free</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">PTR</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Total</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Disc.</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Tax%</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Tax Amt</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">Net Amt</th>
            {{-- ===== WARRANTY COLUMNS (NEW) ===== --}}
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f0f8ff;">Warranty</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f0f8ff;">Wrnt. Type</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f0f8ff;">Wrnt. Start</th>
            <th style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f0f8ff;">Wrnt. Expiry</th>
        </tr>
    </thead>
    <tbody>
    @php
        $gross_amt    = 0;
        $discount_amt = 0;
        $tax_amt      = 0;
        $total_amt    = 0;

        // Track if ANY item has warranty info — used to show warranty summary section
        $has_warranty_items = false;

        try {
            $items = DB::table('store_direct_grn_purchase_carts')
                      ->where(['grn_number' => $result->grn_number ?? ''])
                      ->get();
        } catch (Exception $e) {
            $items = collect();
        }

        $i = 1;
    @endphp

    @if($items->count() > 0)
        @foreach($items as $item)
        @php
            $ptr_total   = safeFloat($item->ptr_total_amt ?? 0);
            $discount    = safeFloat($item->discount_amt ?? 0);
            $tax         = safeFloat($item->ptr_tax_amt ?? 0);
            $ptr_amt     = safeFloat($item->ptr_amt ?? 0);
            $ptr_net_amt = safeFloat($item->ptr_net_amt ?? 0);
            $tax_percent = safeFloat($item->tax_amt ?? 0);
            $req_qty     = safeFloat($item->rquired_qty ?? 0);
            $free_qty    = safeFloat($item->free_qty ?? 0);

            $gross_amt    += $ptr_total;
            $discount_amt += $discount;
            $tax_amt      += $tax;
            $total_amt    += ($ptr_total - $discount);

            // Warranty fields
            $warranty_months      = safeInt($item->warranty_months ?? 0);
            $warranty_type        = safeString($item->warranty_type ?? '');
            $warranty_start_date  = safeDate($item->warranty_start_date ?? '', 'd-m-Y', '-');
            $warranty_expiry_raw  = safeString($item->warranty_expiry_date ?? '');
            $warranty_status      = warrantyStatus($warranty_expiry_raw);

            if ($warranty_months > 0) {
                $has_warranty_items = true;
            }
        @endphp
        <tr class="odd gradeX">
            <td style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{$i++}}</td>
            <td style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeString($item->item_name ?? '', 'N/A')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeString($item->batch_no ?? '', '-')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeString($item->model_no ?? '', '-')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeDate($item->exp_date ?? '', 'd-m-Y', '-')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeString($item->company_name ?? '', '-')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{safeString($item->item_unit_name ?? '', '-')}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{$req_qty}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{$free_qty}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{round($ptr_amt, 2)}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{round($ptr_total, 2)}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{round($discount, 2)}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{$tax_percent}}%</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{round($tax, 2)}}</td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px;">{{round($ptr_net_amt, 2)}}</td>
            {{-- WARRANTY CELLS --}}
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f9fdff; text-align:center;">
                @if($warranty_months > 0)
                    <strong>{{$warranty_months}} Mo.</strong>
                @else
                    -
                @endif
            </td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f9fdff; text-align:center;">
                @if($warranty_type)
                    {{ucfirst(str_replace('_', ' ', $warranty_type))}}
                @else
                    -
                @endif
            </td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f9fdff; text-align:center;">
                {{$warranty_start_date}}
            </td>
            <td style="border-right:1px solid #000; border-bottom:1px solid #000; font-size:11px; background-color:#f9fdff; text-align:center;">
                @if($warranty_expiry_raw)
                    <span style="color:{{$warranty_status['color']}}; font-weight:bold;">
                        {{$warranty_status['label']}}
                    </span>
                @else
                    -
                @endif
            </td>
        </tr>

        {{-- WARRANTY REMARKS ROW (only shown if remarks exist) --}}
        @if(!empty($item->warranty_remarks))
        <tr>
            <td colspan="19" style="border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000; font-size:10px; padding-left:10px; background-color:#fffdf0;">
                <em><strong>Warranty Note ({{safeString($item->item_name ?? '')}})</strong>: {{safeString($item->warranty_remarks)}}</em>
            </td>
        </tr>
        @endif

        @endforeach
    @else
        <tr>
            <td colspan="19" style="text-align:center; padding:20px; border:1px solid #000;">No items found</td>
        </tr>
    @endif
    </tbody>
</table>

<br>

{{-- ===== WARRANTY SUMMARY SECTION (only if at least one item has warranty) ===== --}}
@if($has_warranty_items)
<table class="table" style="width:100%; border:1px solid #003366; margin-bottom:10px;">
    <thead>
        <tr>
            <th colspan="5" style="background-color:#003366; color:#ffffff; padding:6px; font-size:12px; text-align:center; border:1px solid #003366;">
                WARRANTY SUMMARY
            </th>
        </tr>
        <tr style="background-color:#d6e8ff;">
            <th style="border:1px solid #003366; font-size:11px; padding:4px;">Item Name</th>
            <th style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">Warranty (Months)</th>
            <th style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">Type</th>
            <th style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">Start Date</th>
            <th style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">Expiry Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        @php
            $w_months = safeInt($item->warranty_months ?? 0);
            if ($w_months <= 0) continue;
            $w_type    = safeString($item->warranty_type ?? '-');
            $w_start   = safeDate($item->warranty_start_date ?? '', 'd-m-Y', '-');
            $w_exp_raw = safeString($item->warranty_expiry_date ?? '');
            $w_status  = warrantyStatus($w_exp_raw);
        @endphp
        <tr>
            <td style="border:1px solid #003366; font-size:11px; padding:4px;">{{safeString($item->item_name ?? '', 'N/A')}}</td>
            <td style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">{{$w_months}} Months</td>
            <td style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">{{ucfirst(str_replace('_', ' ', $w_type))}}</td>
            <td style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">{{$w_start}}</td>
            <td style="border:1px solid #003366; font-size:11px; padding:4px; text-align:center;">
                <span style="color:{{$w_status['color']}}; font-weight:bold;">{{$w_status['label']}}</span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<br>

{{-- ===== TOTALS & FOOTER TABLE ===== --}}
<table class="table" style="width:100%; float:right;">
    <tbody>
        @php
            $on_bill_discount = safeFloat($result->on_bill_discount_in_rupees ?? 0);
            $extra_amount     = safeFloat($result->total_extra_amount ?? 0);
            $final_gross      = $gross_amt + $tax_amt;
            $due_amount       = $gross_amt + $extra_amount + $tax_amt - $discount_amt - $on_bill_discount;
            $user_name        = ucfirst(Auth()->User()->name ?? 'N/A');
        @endphp
        <tr>
            <td style="width:150px;"><strong></strong></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Gross Amount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($final_gross, 2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong></strong></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Tax Amount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($tax_amt, 2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"></td>
            <td style="width:400px;"></td>
            <td style="width:400px;"></td>
            <td style="width:150px;"><strong>Item Wise Discount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($discount_amt, 2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong>User Name</strong> : </td>
            <td>{{$user_name}}</td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>On Bill Discount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($on_bill_discount, 2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong>Remarks</strong> : </td>
            <td>{{safeString($result->remarks ?? '', '-')}}</td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Extra</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{number_format($extra_amount, 2)}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"><strong></strong></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Round Off Amount</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">0.00</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Credit Note</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">0.00</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Payment Type</strong></td>
            <td style="float:right; width:100px;">: <strong style="float:right;">{{safeString($result->payment_type ?? '', 'N/A')}}</strong></td>
        </tr>
        <tr>
            <td style="width:150px;"></td>
            <td></td>
            <td style="width:900px;"></td>
            <td style="width:150px;"><strong>Due Amount</strong></td>
            <td style="width:100px;">: <strong style="float:right;">{{number_format($due_amount, 2)}}</strong></td>
        </tr>
        <tr>
            <td colspan="3" style="width:900px;"><strong></strong></td>
            <td colspan="2"><strong>Print on : {{date("d-m-Y h:i:s A")}}</strong></td>
        </tr>
    </tbody>
</table>

@endsection()