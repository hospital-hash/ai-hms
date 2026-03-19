@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>

<style>
/* ── status badges ─────────────────────────── */
.ot-badge {
    display:inline-block; padding:2px 10px; border-radius:12px;
    font-size:11px; font-weight:600; white-space:nowrap;
}
.ot-badge-pending   { background:#fd7e14; color:#fff; }
.ot-badge-posted    { background:#28a745; color:#fff; }
.ot-badge-cancelled { background:#dc3545; color:#fff; }
.ot-badge-confirm   { background:#17a2b8; color:#fff; }
.ot-badge-tentative { background:#6c757d; color:#fff; }

/* ── cancelled row tint ────────────────────── */
tr.row-cancelled            { background:#fff5f5 !important; }
tr.row-cancelled td         { color:#bbb; }
tr.row-cancelled .cancel-by { color:#dc3545 !important; font-weight:600; }
tr.row-cancelled .cancel-rs { color:#856404 !important; }

/* ── MIS section ───────────────────────────── */
#mis_section { display:none; margin-top:20px; }
.mis-stat-row { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px; }
.mis-stat {
    flex:1; min-width:90px; border-radius:8px; padding:12px 8px;
    text-align:center; color:#fff;
    box-shadow:0 2px 6px rgba(0,0,0,.12);
}
.mis-stat .n { font-size:24px; font-weight:700; line-height:1.1; }
.mis-stat .l { font-size:10px; margin-top:3px; opacity:.9; }
.mis-sec-title {
    font-size:13px; font-weight:700; padding-bottom:6px;
    margin:18px 0 10px; border-bottom:2px solid currentColor;
    display:flex; align-items:center; gap:7px;
}
.grand-row { background:#e9ecef !important; font-weight:700 !important; }

/* ── print ─────────────────────────────────── */
@media print {
    #mis_section { display:block !important; }
    .no-print, .btn { display:none !important; }
    table { font-size:10px !important; }
    .card { border:1px solid #ccc !important; }
}
</style>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        @include('return_response_msessage')

        {{-- ============================================================ --}}
        {{-- REPORT SECTION                                              --}}
        {{-- ============================================================ --}}
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body" id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}"
                                  id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">&nbsp;</label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                               onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                               onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 no-print"
                                               id="mis_toggle_btn" onclick="toggleMIS()">
                                                <i class="fa fa-bar-chart"></i> MIS
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- ============================================================ --}}
                        {{-- MAIN TABLE                                                  --}}
                        {{-- $results = flat collection from controller                 --}}
                        {{-- ============================================================ --}}
                        <div class="table-scrollable" id="sale_print_receipt"
                             style="width:100%; height:500px; overflow:scroll;">
                            <table class="table table-striped table-hover full-width"
                                   id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size:12px;">
                                        <th nowrap>Sr No</th>
                                        <th nowrap>Schedule Number</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>ID</th>
                                        <th nowrap>Patient</th>
                                        <th nowrap>Doctor</th>
                                        <th nowrap>Anesthesia</th>
                                        <th nowrap>Booking Type</th>
                                        <th nowrap>Booking Date</th>
                                        <th nowrap>Operation Date</th>
                                        <th nowrap>Start Time</th>
                                        <th nowrap>Status</th>
                                        <th nowrap>Cancel</th>
                                        <th nowrap>Reason</th>
                                        <th nowrap>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    $i = 1;
                                    // $results is a flat Eloquent collection from controller
                                    $report_rows = is_iterable($results) ? $results : collect();
                                    if(count($report_rows) > 0):
                                        foreach($report_rows as $result):
                                ?>
                                <tr class="<?php echo (@$result->status == 3) ? 'row-cancelled' : ''; ?>">
                                    <td nowrap>{{ $i++ }}</td>
                                    <td nowrap>{{ @$result->schedule_no }}</td>
                                    <td nowrap>{{ @$result->uhid }}</td>
                                    <td nowrap>{{ @$result->ipid_opid }}</td>
                                    <td nowrap>{{ @$result->patient_name }}</td>
                                    <td nowrap>Dr. {{ @$result->doctor_name }}</td>
                                    <td nowrap>{{ @$result->anesthesia }}</td>
                                    <td nowrap>
                                        @if(@$result->booking_type == 1)
                                            <span class="ot-badge ot-badge-confirm">Confirm</span>
                                        @else
                                            <span class="ot-badge ot-badge-tentative">Tentative</span>
                                        @endif
                                    </td>
                                    <td nowrap>{{ @$result->created_at }}</td>
                                    <td nowrap>{{ @$result->date_of_operation }}</td>
                                    <td nowrap>{{ @$result->start_time }}</td>

                                    {{-- STATUS --}}
                                    <td nowrap>
                                        @if(@$result->status == 3)
                                            <span class="ot-badge ot-badge-cancelled">Cancelled</span>
                                        @elseif(@$result->status == 2)
                                            <span class="ot-badge ot-badge-posted">Posted</span>
                                        @else
                                            <span class="ot-badge ot-badge-pending">Pending</span>
                                        @endif
                                    </td>

                                    {{-- CANCEL --}}
                                    <td nowrap class="{{ @$result->status == 3 ? 'cancel-by' : '' }}">
                                        {{ @$result->status == 3 ? (@$result->cancelled_by_name ?? '—') : '' }}
                                    </td>

                                    {{-- REASON --}}
                                    <td nowrap class="{{ @$result->status == 3 ? 'cancel-rs' : '' }}">
                                        {{ @$result->status == 3 ? (@$result->remarks ?? '—') : '' }}
                                    </td>

                                    <td nowrap>{{ @$result->created_by_name }}</td>
                                </tr>
                                <?php
                                        endforeach;
                                    else:
                                ?>
                                <tr>
                                    <td colspan="15" align="center">No Data Found!</td>
                                </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- MIS SECTION                                                 --}}
        {{-- $mis_results = keyed array from controller                  --}}
        {{-- ============================================================ --}}
        <div id="mis_section">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">

                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
                                <h5 style="margin:0; font-weight:700; color:#2c3e50;">
                                    <i class="fa fa-bar-chart"></i>&nbsp; OT Booking MIS
                                    <small style="font-size:12px; font-weight:400; color:#6c757d;">
                                        &nbsp;(Cancelled bookings excluded from all counts)
                                    </small>
                                </h5>
                                <a href="javascript:void(0)" class="btn btn-default btn-sm no-print"
                                   onclick="toggleMIS()">
                                    <i class="fa fa-times"></i> Close MIS
                                </a>
                            </div>

                            @php
                                // $mis_results is the keyed array passed separately from controller
                                $mis = isset($mis_results) ? $mis_results : [];

                                $stats = [
                                    ['label'=>'Total',     'val'=> $mis['total_all']       ?? 0, 'bg'=>'#495057'],
                                    ['label'=>'Pending',   'val'=> $mis['total_booked']    ?? 0, 'bg'=>'#fd7e14'],
                                    ['label'=>'Posted',    'val'=> $mis['total_posted']    ?? 0, 'bg'=>'#28a745'],
                                    ['label'=>'Cancelled', 'val'=> $mis['total_cancelled'] ?? 0, 'bg'=>'#dc3545'],
                                    ['label'=>'Major',     'val'=> $mis['total_major']     ?? 0, 'bg'=>'#6f42c1'],
                                    ['label'=>'Minor',     'val'=> $mis['total_minor']     ?? 0, 'bg'=>'#17a2b8'],
                                    ['label'=>'Day Care',  'val'=> $mis['total_daycare']   ?? 0, 'bg'=>'#20c997'],
                                    ['label'=>'Cold',      'val'=> $mis['total_cold']      ?? 0, 'bg'=>'#007bff'],
                                    ['label'=>'Emergency', 'val'=> $mis['total_emergency'] ?? 0, 'bg'=>'#e83e8c'],
                                    ['label'=>'IPD',       'val'=> $mis['total_ipd']       ?? 0, 'bg'=>'#343a40'],
                                    ['label'=>'OPD',       'val'=> $mis['total_opd']       ?? 0, 'bg'=>'#6c757d'],
                                ];

                                $by_department = $mis['by_department'] ?? collect();
                                $by_surgeon    = $mis['by_surgeon']    ?? collect();
                                $by_ot_type    = $mis['by_ot_type']    ?? collect();
                                $daily_trend   = $mis['daily_trend']   ?? collect();
                            @endphp

                            {{-- Summary stat cards --}}
                            <div class="mis-stat-row">
                                @foreach($stats as $s)
                                <div class="mis-stat" style="background:{{$s['bg']}};">
                                    <div class="n">{{$s['val']}}</div>
                                    <div class="l">{{$s['label']}}</div>
                                </div>
                                @endforeach
                            </div>

                            {{-- TABLE 1: Department-wise --}}
                            <div class="mis-sec-title" style="color:#17a2b8;">
                                <i class="fa fa-hospital-o"></i> Department-wise Summary
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width"
                                       style="font-size:12px;">
                                    <thead>
                                        <tr style="background:#17a2b8; color:#fff; font-size:12px;">
                                            <th nowrap>Sr</th>
                                            <th nowrap>Department</th>
                                            <th nowrap>Total</th>
                                            <th nowrap>Major</th>
                                            <th nowrap>Minor</th>
                                            <th nowrap>Day Care</th>
                                            <th nowrap>Cold</th>
                                            <th nowrap>Emergency</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $n=1; $dt=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0,'c'=>0,'e'=>0]; @endphp
                                        @forelse($by_department as $d)
                                        @php
                                            $dt['t']+=$d->total; $dt['maj']+=$d->major;
                                            $dt['min']+=$d->minor; $dt['dc']+=$d->daycare;
                                            $dt['c']+=$d->cold; $dt['e']+=$d->emergency;
                                        @endphp
                                        <tr>
                                            <td nowrap>{{$n++}}</td>
                                            <td nowrap><strong>{{$d->department_name ?: '—'}}</strong></td>
                                            <td nowrap><strong style="color:#17a2b8;">{{$d->total}}</strong></td>
                                            <td nowrap>{{$d->major}}</td>
                                            <td nowrap>{{$d->minor}}</td>
                                            <td nowrap>{{$d->daycare}}</td>
                                            <td nowrap>{{$d->cold}}</td>
                                            <td nowrap style="color:#dc3545;">{{$d->emergency}}</td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="8" align="center"
                                            style="color:#6c757d;padding:14px;">No data found.</td></tr>
                                        @endforelse
                                        @if(count($by_department))
                                        <tr class="grand-row">
                                            <td colspan="2" align="right" nowrap>Grand Total</td>
                                            <td nowrap style="color:#17a2b8;">{{$dt['t']}}</td>
                                            <td nowrap>{{$dt['maj']}}</td>
                                            <td nowrap>{{$dt['min']}}</td>
                                            <td nowrap>{{$dt['dc']}}</td>
                                            <td nowrap>{{$dt['c']}}</td>
                                            <td nowrap style="color:#dc3545;">{{$dt['e']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- TABLE 2: Surgeon-wise --}}
                            <div class="mis-sec-title" style="color:#6f42c1;">
                                <i class="fa fa-user-md"></i> Surgeon-wise Summary
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width"
                                       style="font-size:12px;">
                                    <thead>
                                        <tr style="background:#6f42c1; color:#fff; font-size:12px;">
                                            <th nowrap>Sr</th>
                                            <th nowrap>Surgeon</th>
                                            <th nowrap>Department</th>
                                            <th nowrap>Total</th>
                                            <th nowrap>Major</th>
                                            <th nowrap>Minor</th>
                                            <th nowrap>Day Care</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $n=1; $st=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($by_surgeon as $s)
                                        @php
                                            $st['t']+=$s->total; $st['maj']+=$s->major;
                                            $st['min']+=$s->minor; $st['dc']+=$s->daycare;
                                        @endphp
                                        <tr>
                                            <td nowrap>{{$n++}}</td>
                                            <td nowrap><strong>{{$s->doctor_name ?: '—'}}</strong></td>
                                            <td nowrap>{{$s->department_name ?: '—'}}</td>
                                            <td nowrap><strong style="color:#6f42c1;">{{$s->total}}</strong></td>
                                            <td nowrap>{{$s->major}}</td>
                                            <td nowrap>{{$s->minor}}</td>
                                            <td nowrap>{{$s->daycare}}</td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="7" align="center"
                                            style="color:#6c757d;padding:14px;">No data found.</td></tr>
                                        @endforelse
                                        @if(count($by_surgeon))
                                        <tr class="grand-row">
                                            <td colspan="3" align="right" nowrap>Grand Total</td>
                                            <td nowrap style="color:#6f42c1;">{{$st['t']}}</td>
                                            <td nowrap>{{$st['maj']}}</td>
                                            <td nowrap>{{$st['min']}}</td>
                                            <td nowrap>{{$st['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- TABLE 3: OT Type-wise --}}
                            <div class="mis-sec-title" style="color:#20c997;">
                                <i class="fa fa-th-large"></i> OT Type-wise Summary
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width"
                                       style="font-size:12px;">
                                    <thead>
                                        <tr style="background:#20c997; color:#fff; font-size:12px;">
                                            <th nowrap>Sr</th>
                                            <th nowrap>OT Type</th>
                                            <th nowrap>Total</th>
                                            <th nowrap>Major</th>
                                            <th nowrap>Minor</th>
                                            <th nowrap>Day Care</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $n=1; $ot=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($by_ot_type as $o)
                                        @php
                                            $ot['t']+=$o->total; $ot['maj']+=$o->major;
                                            $ot['min']+=$o->minor; $ot['dc']+=$o->daycare;
                                        @endphp
                                        <tr>
                                            <td nowrap>{{$n++}}</td>
                                            <td nowrap><strong>{{$o->ot_type_name ?: '—'}}</strong></td>
                                            <td nowrap><strong style="color:#20c997;">{{$o->total}}</strong></td>
                                            <td nowrap>{{$o->major}}</td>
                                            <td nowrap>{{$o->minor}}</td>
                                            <td nowrap>{{$o->daycare}}</td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="6" align="center"
                                            style="color:#6c757d;padding:14px;">No data found.</td></tr>
                                        @endforelse
                                        @if(count($by_ot_type))
                                        <tr class="grand-row">
                                            <td colspan="2" align="right" nowrap>Grand Total</td>
                                            <td nowrap style="color:#20c997;">{{$ot['t']}}</td>
                                            <td nowrap>{{$ot['maj']}}</td>
                                            <td nowrap>{{$ot['min']}}</td>
                                            <td nowrap>{{$ot['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- TABLE 4: Day-wise Trend --}}
                            <div class="mis-sec-title" style="color:#343a40;">
                                <i class="fa fa-calendar"></i> Day-wise Surgery Trend
                            </div>
                            <div class="table-scrollable" style="max-height:360px; overflow:auto;">
                                <table class="table table-striped table-bordered table-hover full-width"
                                       style="font-size:12px;">
                                    <thead>
                                        <tr style="background:#343a40; color:#fff; font-size:12px;">
                                            <th nowrap>Sr</th>
                                            <th nowrap>Date</th>
                                            <th nowrap>Total</th>
                                            <th nowrap>Major</th>
                                            <th nowrap>Minor</th>
                                            <th nowrap>Day Care</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $n=1; $dy=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($daily_trend as $day)
                                        @php
                                            $dy['t']+=$day->total; $dy['maj']+=$day->major;
                                            $dy['min']+=$day->minor; $dy['dc']+=$day->daycare;
                                        @endphp
                                        <tr>
                                            <td nowrap>{{$n++}}</td>
                                            <td nowrap>
                                                <strong>
                                                    {{ $day->op_date ? date('d-m-Y', strtotime($day->op_date)) : '—' }}
                                                </strong>
                                            </td>
                                            <td nowrap><strong>{{$day->total}}</strong></td>
                                            <td nowrap>{{$day->major}}</td>
                                            <td nowrap>{{$day->minor}}</td>
                                            <td nowrap>{{$day->daycare}}</td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="6" align="center"
                                            style="color:#6c757d;padding:14px;">No data found.</td></tr>
                                        @endforelse
                                        @if(count($daily_trend))
                                        <tr class="grand-row">
                                            <td colspan="2" align="right" nowrap>Grand Total</td>
                                            <td nowrap>{{$dy['t']}}</td>
                                            <td nowrap>{{$dy['maj']}}</td>
                                            <td nowrap>{{$dy['min']}}</td>
                                            <td nowrap>{{$dy['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>{{-- card-body --}}
                    </div>{{-- card --}}
                </div>{{-- col --}}
            </div>{{-- row --}}
        </div>{{-- mis_section --}}

    </div>{{-- page-content --}}
</div>{{-- page-content-wrapper --}}

<script>
function toggleMIS() {
    var sec = document.getElementById('mis_section');
    var btn = document.getElementById('mis_toggle_btn');
    if (sec.style.display === 'none' || sec.style.display === '') {
        sec.style.display = 'block';
        btn.innerHTML     = '<i class="fa fa-bar-chart"></i> Hide MIS';
        btn.classList.remove('btn-info');
        btn.classList.add('btn-warning');
        setTimeout(function(){ sec.scrollIntoView({ behavior:'smooth', block:'start' }); }, 100);
    } else {
        sec.style.display = 'none';
        btn.innerHTML     = '<i class="fa fa-bar-chart"></i> MIS';
        btn.classList.remove('btn-warning');
        btn.classList.add('btn-info');
    }
}
</script>

@endsection()