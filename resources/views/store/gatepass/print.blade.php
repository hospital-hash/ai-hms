<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gate Pass - {{ $pass->pass_no }}</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: 'Times New Roman', serif; font-size:13px; color:#000; background:#fff; }

    .page { width:210mm; min-height:297mm; margin:0 auto; padding:15mm 15mm 10mm 15mm; }

    /* Header */
    .header { text-align:center; border-bottom:3px double #000; padding-bottom:8px; margin-bottom:10px; }
    .org-name { font-size:22px; font-weight:bold; text-transform:uppercase; letter-spacing:2px; }
    .org-sub  { font-size:12px; margin-top:2px; }
    .doc-title { font-size:17px; font-weight:bold; text-transform:uppercase;
                 background:#2c3e50; color:#fff; padding:5px 20px;
                 display:inline-block; margin-top:8px; letter-spacing:3px; }

    /* Meta table */
    .meta-table { width:100%; border-collapse:collapse; margin:12px 0; }
    .meta-table td { padding:4px 8px; vertical-align:top; font-size:12px; }
    .meta-table .lbl { font-weight:bold; width:22%; }
    .meta-table .val { border-bottom:1px solid #888; width:28%; }

    /* Items table */
    .items-table { width:100%; border-collapse:collapse; margin:15px 0; font-size:12px; }
    .items-table th {
        background:#2c3e50; color:#fff;
        border:1px solid #555; padding:6px 5px;
        text-align:center;
    }
    .items-table td { border:1px solid #aaa; padding:5px; vertical-align:middle; }
    .items-table tr:nth-child(even) td { background:#f8f8f8; }
    .items-table .center { text-align:center; }

    /* Signatures */
    .sig-row { display:flex; justify-content:space-between; margin-top:30px; }
    .sig-box { width:22%; text-align:center; }
    .sig-line { border-top:1px solid #000; padding-top:4px; font-size:11px; }

    /* Remarks */
    .remarks-box { border:1px solid #ccc; padding:8px 12px; min-height:40px;
                   margin:10px 0; font-size:12px; }

    /* Footer */
    .footer { border-top:1px solid #aaa; margin-top:15px; padding-top:6px;
              font-size:10px; color:#666; display:flex; justify-content:space-between; }

    /* Status stamp */
    .status-stamp {
        display:inline-block; border:3px solid;
        padding:3px 12px; font-size:16px; font-weight:bold;
        text-transform:uppercase; letter-spacing:2px; transform:rotate(-5deg);
        margin-left:10px; vertical-align:middle;
    }
    .stamp-out      { border-color:#e67e22; color:#e67e22; }
    .stamp-returned { border-color:#27ae60; color:#27ae60; }
    .stamp-partial  { border-color:#2980b9; color:#2980b9; }
    .stamp-cancelled{ border-color:#e74c3c; color:#e74c3c; }

    @media print {
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .no-print { display:none !important; }
        .page { padding:8mm 10mm; }
    }
</style>
</head>
<body>

<div class="no-print" style="background:#2c3e50;padding:10px 20px;color:#fff;display:flex;justify-content:space-between;align-items:center;">
    <span><strong>{{ $pass->pass_no }}</strong> — Gate Pass Print</span>
    <div>
        <button onclick="window.print()"
                style="background:#27ae60;color:#fff;border:none;padding:8px 20px;cursor:pointer;border-radius:4px;font-size:14px;margin-right:8px;">
            🖨 Print
        </button>
        <a href="{{ route('gatepass.show', $pass->id) }}"
           style="background:#666;color:#fff;border:none;padding:8px 16px;cursor:pointer;border-radius:4px;font-size:14px;text-decoration:none;">
            ← Back
        </a>
    </div>
</div>

<div class="page">

    {{-- ── Header ──────────────────────────────────────────────────────────── --}}
    <div class="header">
        <div class="org-name">UNIREMEDY SERVICES</div>
        <div class="org-sub">Hospital Management System — Store Department</div>
        <div class="doc-title">Store Gate Pass</div>
        &nbsp;
        <span class="status-stamp stamp-{{ strtolower(str_replace('_','-',$pass->status)) }} stamp-out">
            {{ str_replace('_',' ', $pass->status) }}
        </span>
    </div>

    {{-- ── Meta ────────────────────────────────────────────────────────────── --}}
    <table class="meta-table">
        <tr>
            <td class="lbl">Pass No</td>
            <td class="val"><strong>{{ $pass->pass_no }}</strong></td>
            <td class="lbl">Pass Date</td>
            <td class="val">{{ $pass->pass_date->format('d-M-Y') }}</td>
        </tr>
        <tr>
            <td class="lbl">Purpose</td>
            <td class="val">{{ $pass->purpose }}</td>
            <td class="lbl">Expected Return</td>
            <td class="val">{{ $pass->expected_return_date ? $pass->expected_return_date->format('d-M-Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Vendor / Destination</td>
            <td class="val">{{ $pass->vendor }}</td>
            <td class="lbl">Actual Return</td>
            <td class="val">{{ $pass->actual_return_date ? $pass->actual_return_date->format('d-M-Y') : '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">From Store / Dept</td>
            <td class="val">{{ $pass->from_store }}</td>
            <td class="lbl">Vehicle No</td>
            <td class="val">{{ $pass->vehicle_no ?? '-' }}</td>
        </tr>
        <tr>
            <td class="lbl">Carrier Name</td>
            <td class="val">{{ $pass->carrier_name ?? '-' }}</td>
            <td class="lbl">Contact No</td>
            <td class="val">{{ $pass->contact_no ?? '-' }}</td>
        </tr>
    </table>

    {{-- ── Items ───────────────────────────────────────────────────────────── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="26%">Item Name</th>
                <th width="9%">Item Code</th>
                <th width="9%">Batch No</th>
                <th width="10%">Model No</th>
                <th width="10%">Brand</th>
                <th width="10%">Serial No</th>
                <th width="7%">Qty Out</th>
                <th width="8%">Qty Ret.</th>
                <th width="7%">Repair</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pass->items as $i => $item)
            <tr>
                <td class="center">{{ $i+1 }}</td>
                <td><strong>{{ $item->item_name }}</strong></td>
                <td class="center">{{ $item->item_code ?? '-' }}</td>
                <td class="center">{{ $item->batch_no ?? '-' }}</td>
                <td class="center">{{ $item->model_no ?? '-' }}</td>
                <td>{{ $item->brand ?? '-' }}</td>
                <td class="center">{{ $item->serial_no ?? '-' }}</td>
                <td class="center"><strong>{{ $item->qty_sent }}</strong></td>
                <td class="center">{{ $item->qty_returned }}</td>
                <td class="center">
                    {{ $item->repair_status === 'REPAIR' ? 'YES' : ($item->repair_status === 'NO_REPAIR' ? 'NO' : '-') }}
                </td>
            </tr>
            @endforeach
            {{-- Blank rows for writing --}}
            @for($b = $pass->items->count(); $b < 10; $b++)
            <tr>
                <td class="center">{{ $b+1 }}</td>
                <td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td>
                <td></td><td></td><td></td>
            </tr>
            @endfor
        </tbody>
    </table>

    {{-- ── Remarks ──────────────────────────────────────────────────────────── --}}
    <div style="font-weight:bold;font-size:12px;margin-top:6px;">Remarks:</div>
    <div class="remarks-box">{{ $pass->remarks ?? '' }}</div>

    {{-- ── Signatures ───────────────────────────────────────────────────────── --}}
    <div class="sig-row">
        <div class="sig-box">
            <div style="height:40px;"></div>
            <div class="sig-line">Prepared By<br><em>(Store In-charge)</em></div>
        </div>
        <div class="sig-box">
            <div style="height:40px;"></div>
            <div class="sig-line">Carrier / Driver<br><em>(With date)</em></div>
        </div>
        <div class="sig-box">
            <div style="height:40px;"></div>
            <div class="sig-line">Security / Gate<br><em>(Out time: ______)</em></div>
        </div>
        <div class="sig-box">
            <div style="height:40px;"></div>
            <div class="sig-line">Approved By<br><em>(HOD / Admin)</em></div>
        </div>
    </div>

    {{-- ── Footer ───────────────────────────────────────────────────────────── --}}
    <div class="footer">
        <span>Generated: {{ now()->format('d-M-Y H:i') }}</span>
        <span>UNIREMEDY SERVICES — Store Gate Pass System</span>
        <span>Pass: {{ $pass->pass_no }}</span>
    </div>

</div>
</body>
</html>
