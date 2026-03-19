@extends('layouts/app')

@section('body_container')
<?php error_reporting(0); ?>

<style>
/* ── Dropdown checkbox filter ────────────── */
.dd-wrap {
    position: relative;
    display: inline-block;
    width: 100%;
}
.dd-trigger {
    width: 100%;
    padding: 6px 30px 6px 10px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background: #fff;
    font-size: 12px;
    cursor: pointer;
    text-align: left;
    position: relative;
    box-sizing: border-box;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #495057;
}
.dd-trigger::after {
    content: '▾';
    position: absolute;
    right: 8px; top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 13px;
}
.dd-trigger.open {
    border-color: #17a2b8;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}
.dd-panel {
    display: none;
    position: absolute;
    top: 100%; left: 0; right: 0;
    z-index: 9999;
    background: #fff;
    border: 1px solid #17a2b8;
    border-top: none;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 12px rgba(0,0,0,.15);
    min-width: 100%;
}
.dd-panel.open { display: block; }
.dd-search {
    padding: 6px 10px;
    border-bottom: 1px solid #dee2e6;
    background: #f8f9fa;
}
.dd-search input {
    width: 100%;
    border: none !important;
    background: transparent !important;
    font-size: 12px !important;
    outline: none !important;
    padding: 0 !important;
    margin: 0 !important;
    box-shadow: none !important;
    height: auto !important;
    color: #333;
}
.dd-list {
    max-height: 180px;
    overflow-y: auto;
}
.dd-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 10px;
    cursor: pointer;
    font-size: 12px;
    transition: background .1s;
}
.dd-item:hover { background: #e8f7fb; }
.dd-item input[type=checkbox] { cursor: pointer; flex-shrink: 0; }
.dd-item label { margin: 0; cursor: pointer; font-size: 12px; }
.dd-footer {
    display: flex;
    justify-content: space-between;
    padding: 4px 10px;
    border-top: 1px solid #dee2e6;
    background: #fafafa;
    font-size: 11px;
}
.dd-footer a { color: #17a2b8; cursor: pointer; }
.dd-footer a:hover { text-decoration: underline; }
.dd-badge {
    background: #17a2b8; color: #fff;
    border-radius: 10px; padding: 0 6px;
    font-size: 10px; font-weight: 700; margin-left: 4px;
}

/* ── Status badges ───────────────────────── */
.sr-badge {
    display:inline-block; padding:2px 9px; border-radius:12px;
    font-size:11px; font-weight:600; white-space:nowrap;
}
.sr-posted    { background:#28a745; color:#fff; }
.sr-pending   { background:#fd7e14; color:#fff; }
.sr-cancelled { background:#dc3545; color:#fff; }
.sr-confirm   { background:#17a2b8; color:#fff; }
.sr-tentative { background:#6c757d; color:#fff; }

/* ── Cancelled row ───────────────────────── */
tr.row-cancelled    { background:#fff5f5 !important; }
tr.row-cancelled td { color:#bbb; }
td.cancel-by { color:#dc3545 !important; font-weight:600; }
td.cancel-rs { color:#856404 !important; }

/* ── Active filter tags ──────────────────── */
.filter-tag {
    display:inline-block; padding:2px 9px; border-radius:10px;
    font-size:11px; color:#fff; margin:2px;
}

/* ── MIS section ─────────────────────────── */
#mis_section { display:none; margin-top:18px; }
.mis-stat-row { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
.mis-stat {
    flex:1; min-width:85px; border-radius:8px; padding:12px 6px;
    text-align:center; color:#fff; box-shadow:0 2px 5px rgba(0,0,0,.12);
}
.mis-stat .n { font-size:22px; font-weight:700; line-height:1.1; }
.mis-stat .l { font-size:10px; margin-top:3px; opacity:.9; }
.mis-sec-title {
    font-size:13px; font-weight:700; padding-bottom:5px;
    margin:16px 0 8px; border-bottom:2px solid currentColor;
    display:flex; align-items:center; gap:6px;
}
.grand-row { background:#e9ecef !important; font-weight:700 !important; }

/* ── Print ───────────────────────────────── */
@media print {
    #mis_section { display:block !important; }
    .no-print, .btn, .cb-wrap { display:none !important; }
    table { font-size:10px !important; }
}
</style>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        @include('return_response_msessage')

        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body" id="bar-parent5">

                            <form method="post" action="{{url($page_data['search_url'])}}"
                                  id="save_grn_purchase_cart" autocomplete="off">
                                @csrf

                                {{-- ── Row 1: Date + Patient Type ──────────────────── --}}
                                <div class="form-group row">
                                    @include('search_filters.from_date')
                                    @include('search_filters.to_date')
                                    @include('search_filters.patient_type')
                                </div>

                                {{-- ── Row 2: Doctor | Department | Buttons ────────── --}}
                                <div class="form-group row" style="margin-top:8px;">

                                    {{-- DOCTOR dropdown checkbox --}}
                                    <div class="col-lg-4 col-md-4 col-sm-6">
                                        <label style="font-size:12px;font-weight:600;margin-bottom:3px;display:block;">
                                            Doctor
                                            <span class="dd-badge" id="doc_count">{{ !empty($post_data['doctor_ids']) ? count((array)$post_data['doctor_ids']) : 0 }}</span>
                                        </label>
                                        <div class="dd-wrap" id="dd_doc">
                                            <button type="button" class="dd-trigger" onclick="toggleDD('dd_doc')">
                                                <span id="doc_label">
                                                    @if(!empty($post_data['doctor_ids']))
                                                        {{ count((array)$post_data['doctor_ids']) }} doctor(s) selected
                                                    @else
                                                        — Select Doctor —
                                                    @endif
                                                </span>
                                            </button>
                                            <div class="dd-panel" id="dd_doc_panel">
                                                <div class="dd-search">
                                                    <input type="text" placeholder="🔍 Search doctor..."
                                                           oninput="filterDD(this,'dd_doc_list')">
                                                </div>
                                                <div class="dd-list" id="dd_doc_list">
                                                    @php $selDocs = isset($post_data['doctor_ids']) ? (array)$post_data['doctor_ids'] : []; @endphp
                                                    @foreach(isset($doctors) ? $doctors : [] as $doc)
                                                    @php $dn = trim($doc->first_name.' '.$doc->middle_name.' '.$doc->last_name); @endphp
                                                    <div class="dd-item" onclick="toggleDD_CB(event,this)">
                                                        <input type="checkbox" name="doctor_ids[]"
                                                               value="{{ $doc->member_code }}"
                                                               id="dc_{{ $doc->member_code }}"
                                                               onchange="updateDD('dd_doc_list','doc_count','doc_label','doctor')"
                                                               {{ in_array($doc->member_code,$selDocs)?'checked':'' }}>
                                                        <label for="dc_{{ $doc->member_code }}">{{ $dn }}</label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <div class="dd-footer">
                                                    <a onclick="checkAllDD('dd_doc_list','doc_count','doc_label','doctor')">Select All</a>
                                                    <a onclick="clearDD('dd_doc_list','doc_count','doc_label','doctor')">Clear</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- DEPARTMENT dropdown checkbox --}}
                                    <div class="col-lg-4 col-md-4 col-sm-6">
                                        <label style="font-size:12px;font-weight:600;margin-bottom:3px;display:block;">
                                            Department
                                            <span class="dd-badge" id="dept_count">{{ !empty($post_data['department_ids']) ? count((array)$post_data['department_ids']) : 0 }}</span>
                                        </label>
                                        <div class="dd-wrap" id="dd_dept">
                                            <button type="button" class="dd-trigger" onclick="toggleDD('dd_dept')">
                                                <span id="dept_label">
                                                    @if(!empty($post_data['department_ids']))
                                                        {{ count((array)$post_data['department_ids']) }} department(s) selected
                                                    @else
                                                        — Select Department —
                                                    @endif
                                                </span>
                                            </button>
                                            <div class="dd-panel" id="dd_dept_panel">
                                                <div class="dd-search">
                                                    <input type="text" placeholder="🔍 Search department..."
                                                           oninput="filterDD(this,'dd_dept_list')">
                                                </div>
                                                <div class="dd-list" id="dd_dept_list">
                                                    @php $selDepts = isset($post_data['department_ids']) ? (array)$post_data['department_ids'] : []; @endphp
                                                    @foreach(isset($departments) ? $departments : [] as $dept)
                                                    <div class="dd-item" onclick="toggleDD_CB(event,this)">
                                                        <input type="checkbox" name="department_ids[]"
                                                               value="{{ $dept->id }}"
                                                               id="dpt_{{ $dept->id }}"
                                                               onchange="updateDD('dd_dept_list','dept_count','dept_label','department')"
                                                               {{ in_array($dept->id,$selDepts)?'checked':'' }}>
                                                        <label for="dpt_{{ $dept->id }}">{{ $dept->name }}</label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <div class="dd-footer">
                                                    <a onclick="checkAllDD('dd_dept_list','dept_count','dept_label','department')">Select All</a>
                                                    <a onclick="clearDD('dd_dept_list','dept_count','dept_label','department')">Clear</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BUTTONS --}}
                                    <div class="col-lg-4 col-md-4 col-sm-12" style="padding-top:22px;">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                           onClick="print_function('sale_print_receipt')">Print</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                           onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A'); ?>')">Excel</a>
                                        <a href="javascript:void(0)" class="btn btn-info m-r-20 no-print"
                                           id="mis_toggle_btn" onclick="toggleMIS()">
                                            <i class="fa fa-bar-chart"></i> MIS
                                        </a>
                                    </div>

                                </div>
                            </form>

                            {{-- ── Active filter tags ──────────────────────────── --}}
                            @if(!empty($post_data['from_date']))
                            <div style="margin-top:6px; line-height:2;">
                                <span class="filter-tag" style="background:#495057;">
                                    {{ $from_date }} &rarr; {{ $to_date }}
                                </span>
                                @if(!empty($post_data['patient_type']))
                                <span class="filter-tag" style="background:#17a2b8;">
                                    {{ strtoupper($post_data['patient_type']) }}
                                </span>
                                @endif
                                @if(!empty($post_data['doctor_ids']))
                                    @foreach((array)$post_data['doctor_ids'] as $dc)
                                    @php $d = isset($doctors) ? $doctors->firstWhere('member_code',$dc) : null; @endphp
                                    <span class="filter-tag" style="background:#6f42c1;">
                                        Dr. {{ $d ? trim($d->first_name.' '.$d->middle_name.' '.$d->last_name) : $dc }}
                                    </span>
                                    @endforeach
                                @endif
                                @if(!empty($post_data['department_ids']))
                                    @foreach((array)$post_data['department_ids'] as $di)
                                    @php $dp = isset($departments) ? $departments->firstWhere('id',$di) : null; @endphp
                                    <span class="filter-tag" style="background:#20c997;">
                                        {{ $dp ? $dp->name : $di }}
                                    </span>
                                    @endforeach
                                @endif
                            </div>
                            @endif

                        </div>

                        {{-- ── MAIN TABLE ──────────────────────────────────── --}}
                        <div class="table-scrollable" id="sale_print_receipt"
                             style="width:100%; height:500px; overflow:scroll;">
                            <table class="table table-striped table-hover full-width"
                                   id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size:12px;">
                                        <th nowrap>Sr No</th>
                                        <th nowrap>Schedule No.</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>ID</th>
                                        <th nowrap>Patient</th>
                                        <th nowrap>Age/Gender</th>
                                        <th nowrap>Doctor</th>
                                        <th nowrap>Department</th>
                                        <th nowrap>Surgery Type</th>
                                        <th nowrap>Surgery</th>
                                        <th nowrap>Service Head</th>
                                        <th nowrap>Surgery Name</th>
                                        <th nowrap>OT Type</th>
                                        <th nowrap>PAC Type</th>
                                        <th nowrap>Anesthesia</th>
                                        <th nowrap>Booking Type</th>
                                        <th nowrap>Booking Date</th>
                                        <th nowrap>Operation Date</th>
                                        <th nowrap>Start Time</th>
                                        <th nowrap>Company</th>
                                        <th nowrap>User</th>
                                        <th nowrap>Status</th>
                                        <th nowrap>Cancelled By</th>
                                        <th nowrap>Cancel Date</th>
                                        <th nowrap>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    $i = 1;
                                    $rows = is_iterable($results) ? $results : collect();
                                    if(count($rows) > 0):
                                        foreach($rows as $row):
                                            $isCancelled = ($row->booking_status == 3);
                                ?>
                                <tr class="<?php echo $isCancelled ? 'row-cancelled' : ''; ?>">
                                    <td nowrap>{{ $i++ }}</td>
                                    <td nowrap>{{ $row->schedule_no }}</td>
                                    <td nowrap>{{ $row->uhid }}</td>
                                    <td nowrap>{{ $row->ipid_opid }}</td>
                                    <td nowrap>{{ $row->patient_name }}</td>
                                    <td nowrap>{{ $row->age_gender }}</td>
                                    <td nowrap>Dr. {{ $row->doctor_name }}</td>
                                    <td nowrap>{{ $row->department_name }}</td>
                                    <td nowrap>{{ $row->type_of_surgery }}</td>
                                    <td nowrap>{{ $row->surgery }}</td>
                                    <td nowrap>{{ $row->service_head_name }}</td>
                                    <td nowrap>{{ $row->service_master_name }}</td>
                                    <td nowrap>{{ $row->ot_type_name }}</td>
                                    <td nowrap>{{ $row->pac_type }}</td>
                                    <td nowrap>{{ $row->anesthesia }}</td>
                                    <td nowrap>
                                        @if($row->booking_type==1)
                                            <span class="sr-badge sr-confirm">Confirm</span>
                                        @else
                                            <span class="sr-badge sr-tentative">Tentative</span>
                                        @endif
                                    </td>
                                    <td nowrap>{{ $row->created_at }}</td>
                                    <td nowrap>{{ $row->date_of_operation }}</td>
                                    <td nowrap>{{ $row->start_time }}</td>
                                    <td nowrap>{{ $row->company_name }}</td>
                                    <td nowrap>{{ $row->created_by_name }}</td>
                                    <td nowrap>
                                        @if($row->display_status=='Cancelled')
                                            <span class="sr-badge sr-cancelled">Cancelled</span>
                                        @elseif($row->display_status=='Posted')
                                            <span class="sr-badge sr-posted">Posted</span>
                                        @else
                                            <span class="sr-badge sr-pending">Pending</span>
                                        @endif
                                    </td>
                                    <td nowrap class="{{ $isCancelled?'cancel-by':'' }}">
                                        {{ $isCancelled ? ($row->cancelled_by_name ?? '—') : '' }}
                                    </td>
                                    <td nowrap class="{{ $isCancelled?'cancel-by':'' }}">
                                        @if($isCancelled && $row->cancellation_date)
                                            {{ date('d-m-Y',$row->cancellation_date) }}
                                        @elseif($isCancelled) — @endif
                                    </td>
                                    <td nowrap class="{{ $isCancelled?'cancel-rs':'' }}">
                                        {{ $isCancelled ? ($row->remarks ?? '—') : '' }}
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="25" align="center"
                                        style="padding:20px; color:#6c757d; font-style:italic;">
                                        No Data Found! Please select filters and click Submit.
                                    </td>
                                </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- ── MIS SECTION ──────────────────────────────────────────── --}}
        <div id="mis_section">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">

                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                                <h5 style="margin:0;font-weight:700;color:#2c3e50;">
                                    <i class="fa fa-bar-chart"></i>&nbsp; Surgery MIS
                                    <small style="font-size:12px;font-weight:400;color:#6c757d;">
                                        — Cancelled excluded from counts
                                    </small>
                                </h5>
                                <a href="javascript:void(0)" class="btn btn-default btn-sm no-print"
                                   onclick="toggleMIS()">
                                    <i class="fa fa-times"></i> Close
                                </a>
                            </div>

                            {{-- Filter tags in MIS --}}
                            @if(!empty($post_data['from_date']))
                            <div style="margin-bottom:12px;line-height:2;">
                                <strong style="font-size:12px;">Filters:</strong>
                                <span class="filter-tag" style="background:#495057;">{{ $from_date }} &rarr; {{ $to_date }}</span>
                                @if(!empty($post_data['patient_type']))
                                <span class="filter-tag" style="background:#17a2b8;">{{ strtoupper($post_data['patient_type']) }}</span>
                                @endif
                                @if(!empty($post_data['doctor_ids']))
                                    @foreach((array)$post_data['doctor_ids'] as $dc)
                                    @php $d = isset($doctors) ? $doctors->firstWhere('member_code',$dc) : null; @endphp
                                    <span class="filter-tag" style="background:#6f42c1;">Dr. {{ $d ? trim($d->first_name.' '.$d->middle_name.' '.$d->last_name) : $dc }}</span>
                                    @endforeach
                                @endif
                                @if(!empty($post_data['department_ids']))
                                    @foreach((array)$post_data['department_ids'] as $di)
                                    @php $dp = isset($departments) ? $departments->firstWhere('id',$di) : null; @endphp
                                    <span class="filter-tag" style="background:#20c997;">{{ $dp ? $dp->name : $di }}</span>
                                    @endforeach
                                @endif
                            </div>
                            @endif

                            @php
                                $mis = $mis_results ?? [];
                                $mStats = [
                                    ['label'=>'Total',     'val'=>$mis['total_all']??0,       'bg'=>'#495057'],
                                    ['label'=>'Posted',    'val'=>$mis['total_posted']??0,    'bg'=>'#28a745'],
                                    ['label'=>'Pending',   'val'=>$mis['total_pending']??0,   'bg'=>'#fd7e14'],
                                    ['label'=>'Cancelled', 'val'=>$mis['total_cancelled']??0, 'bg'=>'#dc3545'],
                                    ['label'=>'Major',     'val'=>$mis['total_major']??0,     'bg'=>'#6f42c1'],
                                    ['label'=>'Minor',     'val'=>$mis['total_minor']??0,     'bg'=>'#17a2b8'],
                                    ['label'=>'Day Care',  'val'=>$mis['total_daycare']??0,   'bg'=>'#20c997'],
                                    ['label'=>'Cold',      'val'=>$mis['total_cold']??0,      'bg'=>'#007bff'],
                                    ['label'=>'Emergency', 'val'=>$mis['total_emergency']??0, 'bg'=>'#e83e8c'],
                                    ['label'=>'IPD',       'val'=>$mis['total_ipd']??0,       'bg'=>'#343a40'],
                                    ['label'=>'OPD',       'val'=>$mis['total_opd']??0,       'bg'=>'#6c757d'],
                                ];
                                $by_dept   = $mis['by_department'] ?? collect();
                                $by_surg   = $mis['by_surgeon']    ?? collect();
                                $by_ot     = $mis['by_ot_type']    ?? collect();
                                $daily     = $mis['daily_trend']   ?? collect();
                            @endphp

                            <div class="mis-stat-row">
                                @foreach($mStats as $s)
                                <div class="mis-stat" style="background:{{$s['bg']}};">
                                    <div class="n">{{$s['val']}}</div>
                                    <div class="l">{{$s['label']}}</div>
                                </div>
                                @endforeach
                            </div>

                            {{-- Dept table --}}
                            <div class="mis-sec-title" style="color:#17a2b8;"><i class="fa fa-hospital-o"></i> Department-wise</div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width" style="font-size:12px;">
                                    <thead><tr style="background:#17a2b8;color:#fff;">
                                        <th>Sr</th><th>Department</th><th>Total</th><th>Major</th><th>Minor</th><th>Day Care</th><th>Cold</th><th>Emergency</th>
                                    </tr></thead>
                                    <tbody>
                                        @php $n=1;$dt=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0,'c'=>0,'e'=>0]; @endphp
                                        @forelse($by_dept as $d)
                                        @php $dt['t']+=$d->total;$dt['maj']+=$d->major;$dt['min']+=$d->minor;$dt['dc']+=$d->daycare;$dt['c']+=$d->cold;$dt['e']+=$d->emergency; @endphp
                                        <tr>
                                            <td>{{$n++}}</td><td><strong>{{$d->department_name?:'—'}}</strong></td>
                                            <td><strong style="color:#17a2b8;">{{$d->total}}</strong></td>
                                            <td>{{$d->major}}</td><td>{{$d->minor}}</td><td>{{$d->daycare}}</td>
                                            <td>{{$d->cold}}</td><td style="color:#dc3545;">{{$d->emergency}}</td>
                                        </tr>
                                        @empty<tr><td colspan="8" align="center" style="color:#6c757d;padding:10px;">No data.</td></tr>
                                        @endforelse
                                        @if(count($by_dept))
                                        <tr class="grand-row"><td colspan="2" align="right">Grand Total</td>
                                            <td style="color:#17a2b8;">{{$dt['t']}}</td><td>{{$dt['maj']}}</td><td>{{$dt['min']}}</td>
                                            <td>{{$dt['dc']}}</td><td>{{$dt['c']}}</td><td style="color:#dc3545;">{{$dt['e']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- Surgeon table --}}
                            <div class="mis-sec-title" style="color:#6f42c1;"><i class="fa fa-user-md"></i> Surgeon-wise</div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width" style="font-size:12px;">
                                    <thead><tr style="background:#6f42c1;color:#fff;">
                                        <th>Sr</th><th>Surgeon</th><th>Department</th><th>Total</th><th>Major</th><th>Minor</th><th>Day Care</th>
                                    </tr></thead>
                                    <tbody>
                                        @php $n=1;$st=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($by_surg as $s)
                                        @php $st['t']+=$s->total;$st['maj']+=$s->major;$st['min']+=$s->minor;$st['dc']+=$s->daycare; @endphp
                                        <tr>
                                            <td>{{$n++}}</td><td><strong>{{$s->doctor_name?:'—'}}</strong></td>
                                            <td>{{$s->department_name?:'—'}}</td>
                                            <td><strong style="color:#6f42c1;">{{$s->total}}</strong></td>
                                            <td>{{$s->major}}</td><td>{{$s->minor}}</td><td>{{$s->daycare}}</td>
                                        </tr>
                                        @empty<tr><td colspan="7" align="center" style="color:#6c757d;padding:10px;">No data.</td></tr>
                                        @endforelse
                                        @if(count($by_surg))
                                        <tr class="grand-row"><td colspan="3" align="right">Grand Total</td>
                                            <td style="color:#6f42c1;">{{$st['t']}}</td><td>{{$st['maj']}}</td><td>{{$st['min']}}</td><td>{{$st['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- OT type table --}}
                            <div class="mis-sec-title" style="color:#20c997;"><i class="fa fa-th-large"></i> OT Type-wise</div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-bordered table-hover full-width" style="font-size:12px;">
                                    <thead><tr style="background:#20c997;color:#fff;">
                                        <th>Sr</th><th>OT Type</th><th>Total</th><th>Major</th><th>Minor</th><th>Day Care</th>
                                    </tr></thead>
                                    <tbody>
                                        @php $n=1;$ot=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($by_ot as $o)
                                        @php $ot['t']+=$o->total;$ot['maj']+=$o->major;$ot['min']+=$o->minor;$ot['dc']+=$o->daycare; @endphp
                                        <tr>
                                            <td>{{$n++}}</td><td><strong>{{$o->ot_type_name?:'—'}}</strong></td>
                                            <td><strong style="color:#20c997;">{{$o->total}}</strong></td>
                                            <td>{{$o->major}}</td><td>{{$o->minor}}</td><td>{{$o->daycare}}</td>
                                        </tr>
                                        @empty<tr><td colspan="6" align="center" style="color:#6c757d;padding:10px;">No data.</td></tr>
                                        @endforelse
                                        @if(count($by_ot))
                                        <tr class="grand-row"><td colspan="2" align="right">Grand Total</td>
                                            <td style="color:#20c997;">{{$ot['t']}}</td><td>{{$ot['maj']}}</td><td>{{$ot['min']}}</td><td>{{$ot['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            {{-- Daily trend --}}
                            <div class="mis-sec-title" style="color:#343a40;"><i class="fa fa-calendar"></i> Day-wise Trend</div>
                            <div class="table-scrollable" style="max-height:320px;overflow:auto;">
                                <table class="table table-striped table-bordered table-hover full-width" style="font-size:12px;">
                                    <thead><tr style="background:#343a40;color:#fff;">
                                        <th>Sr</th><th>Date</th><th>Total</th><th>Major</th><th>Minor</th><th>Day Care</th>
                                    </tr></thead>
                                    <tbody>
                                        @php $n=1;$dy=['t'=>0,'maj'=>0,'min'=>0,'dc'=>0]; @endphp
                                        @forelse($daily as $day)
                                        @php $dy['t']+=$day->total;$dy['maj']+=$day->major;$dy['min']+=$day->minor;$dy['dc']+=$day->daycare; @endphp
                                        <tr>
                                            <td>{{$n++}}</td>
                                            <td><strong>{{ $day->op_date ? date('d-m-Y',strtotime($day->op_date)) : '—' }}</strong></td>
                                            <td><strong>{{$day->total}}</strong></td>
                                            <td>{{$day->major}}</td><td>{{$day->minor}}</td><td>{{$day->daycare}}</td>
                                        </tr>
                                        @empty<tr><td colspan="6" align="center" style="color:#6c757d;padding:10px;">No data.</td></tr>
                                        @endforelse
                                        @if(count($daily))
                                        <tr class="grand-row"><td colspan="2" align="right">Grand Total</td>
                                            <td>{{$dy['t']}}</td><td>{{$dy['maj']}}</td><td>{{$dy['min']}}</td><td>{{$dy['dc']}}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// ── Dropdown open / close ─────────────────────────────────────────────────
function toggleDD(wrapperId) {
    var panel   = document.getElementById(wrapperId + '_panel');
    var trigger = document.querySelector('#' + wrapperId + ' .dd-trigger');
    var isOpen  = panel.classList.contains('open');

    // Close all panels first
    document.querySelectorAll('.dd-panel').forEach(function(p){ p.classList.remove('open'); });
    document.querySelectorAll('.dd-trigger').forEach(function(t){ t.classList.remove('open'); });

    if (!isOpen) {
        panel.classList.add('open');
        trigger.classList.add('open');
        // Focus the search input
        var searchInput = panel.querySelector('input[type=text]');
        if (searchInput) setTimeout(function(){ searchInput.focus(); }, 50);
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dd-wrap')) {
        document.querySelectorAll('.dd-panel').forEach(function(p){ p.classList.remove('open'); });
        document.querySelectorAll('.dd-trigger').forEach(function(t){ t.classList.remove('open'); });
    }
});

// ── Filter list items by search ───────────────────────────────────────────
function filterDD(input, listId) {
    var q = input.value.toLowerCase();
    document.getElementById(listId).querySelectorAll('.dd-item').forEach(function(item) {
        var lbl = item.querySelector('label');
        item.style.display = (lbl && lbl.textContent.toLowerCase().indexOf(q) > -1) ? '' : 'none';
    });
}

// ── Toggle checkbox when clicking anywhere on item row ────────────────────
function toggleDD_CB(e, item) {
    if (e.target.type === 'checkbox' || e.target.tagName === 'LABEL') return;
    var cb = item.querySelector('input[type=checkbox]');
    cb.checked = !cb.checked;
    cb.dispatchEvent(new Event('change'));
}

// ── Update badge + trigger label ──────────────────────────────────────────
function updateDD(listId, countId, labelId, noun) {
    var checked = document.getElementById(listId).querySelectorAll('input:checked');
    var n = checked.length;
    document.getElementById(countId).textContent = n;
    var lbl = document.getElementById(labelId);
    if (n === 0) {
        lbl.textContent = '— Select ' + (noun.charAt(0).toUpperCase() + noun.slice(1)) + ' —';
    } else if (n === 1) {
        var firstLabel = checked[0].closest('.dd-item').querySelector('label');
        lbl.textContent = firstLabel ? firstLabel.textContent.trim() : n + ' selected';
    } else {
        lbl.textContent = n + ' ' + noun + '(s) selected';
    }
}

// ── Select all / clear ────────────────────────────────────────────────────
function checkAllDD(listId, countId, labelId, noun) {
    document.getElementById(listId).querySelectorAll('input[type=checkbox]').forEach(function(cb){
        cb.checked = true;
    });
    updateDD(listId, countId, labelId, noun);
}
function clearDD(listId, countId, labelId, noun) {
    document.getElementById(listId).querySelectorAll('input[type=checkbox]').forEach(function(cb){
        cb.checked = false;
    });
    updateDD(listId, countId, labelId, noun);
}

// ── MIS toggle ────────────────────────────────────────────────────────────
function toggleMIS() {
    var sec = document.getElementById('mis_section');
    var btn = document.getElementById('mis_toggle_btn');
    if (sec.style.display === 'none' || sec.style.display === '') {
        sec.style.display = 'block';
        btn.innerHTML = '<i class="fa fa-bar-chart"></i> Hide MIS';
        btn.classList.replace('btn-info','btn-warning');
        setTimeout(function(){ sec.scrollIntoView({behavior:'smooth',block:'start'}); }, 100);
    } else {
        sec.style.display = 'none';
        btn.innerHTML = '<i class="fa fa-bar-chart"></i> MIS';
        btn.classList.replace('btn-warning','btn-info');
    }
}
</script>

@endsection()