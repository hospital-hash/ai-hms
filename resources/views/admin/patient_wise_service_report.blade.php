@extends('layouts/app')

@section('body_container')
<?php error_reporting(0); ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<style>
@media print {
    .page-sidebar,.page-header,.page-bar,#report_filter_form,
    .pagination,.row.mt-3,.navbar,.sidebar,nav,button,.btn,
    .date-warning-box,.record-summary-bar,.main-tab-nav { display:none !important; }
    body,.page-content-wrapper,.page-content,.card,.card-body,.table-scrollable {
        margin:0 !important; padding:0 !important; height:auto !important;
        overflow:visible !important; width:100% !important;
        box-shadow:none !important; border:none !important;
    }
    #sale_print_receipt { height:auto !important; overflow:visible !important; width:100% !important; }
    table { width:100% !important; font-size:9px !important; border-collapse:collapse !important; page-break-inside:auto !important; }
    table thead { display:table-header-group !important; }
    table tr { page-break-inside:avoid !important; }
    th,td { padding:2px 4px !important; border:1px solid #333 !important; white-space:nowrap !important; }
    #excel_report_header { display:block !important; }
    @page { size:A4 landscape; margin:8mm; }
}

.btn-loading { opacity:.7; pointer-events:none; }
.btn-loading .fa { animation:spin-icon .6s linear infinite; }
@keyframes spin-icon { to { transform:rotate(360deg); } }

.date-warning-box { background:#fff8e1; border-left:5px solid #ffc107; border-radius:4px; padding:10px 16px; margin:10px 0 12px; font-size:13px; color:#5d4037; }
.date-warning-box i { color:#ffc107; margin-right:6px; }
.record-summary-bar { background:linear-gradient(135deg,#e8f4f8 0%,#f0f8e8 100%); border-radius:6px; padding:8px 14px; margin-bottom:10px; font-size:13px; color:#1a3a5c; border:1px solid #d0e8f0; }
.theade_tr_style th { background:#1a3a5c !important; color:#fff !important; padding:8px 6px !important; font-size:12px !important; }
.input-group-addon { cursor:pointer; background:#17a2b8; color:#fff; border:1px solid #17a2b8; padding:6px 10px; border-radius:0 4px 4px 0; display:flex; align-items:center; }
.input-group-addon:hover { background:#138496; }
#excel_report_header { display:block; margin-bottom:8px; }
.card, .card-body, #bar-parent5, .page-content, .page-content-wrapper { overflow:visible !important; }
.datepicker-dropdown { z-index:99999 !important; }
.datepicker { z-index:99999 !important; }
.input-group { position:relative; z-index:1; }

/* MAIN TABS */
.main-tab-nav { display:flex; gap:0; border-bottom:2px solid #dee2e6; margin-bottom:18px; background:#fff; }
.main-tab-btn { padding:10px 28px; font-size:13px; font-weight:600; cursor:pointer; border:none; background:transparent; color:#6c757d; border-bottom:3px solid transparent; margin-bottom:-2px; transition:all .2s; display:flex; align-items:center; gap:7px; }
.main-tab-btn:hover { color:#1a3a5c; background:#f8f9fa; }
.main-tab-btn.active { color:#1a3a5c; border-bottom-color:#17a2b8; background:#fff; }
.main-tab-pane { display:none; }
.main-tab-pane.active { display:block; }

/* MULTI-SELECT */
.ms-dropdown { position:relative; width:100%; }
.ms-trigger { width:100%; height:34px; min-height:34px; max-height:34px; padding:4px 28px 4px 8px; border:1px solid #ccc; border-radius:4px; background:#fff; cursor:pointer; font-size:13px; color:#333; display:flex; align-items:center; flex-wrap:nowrap; overflow:hidden; gap:3px; position:relative; user-select:none; white-space:nowrap; box-sizing:border-box; }
.ms-trigger:hover { border-color:#17a2b8; }
.ms-trigger::after { content:'▼'; position:absolute; right:8px; top:50%; transform:translateY(-50%); font-size:10px; color:#888; pointer-events:none; }
.ms-trigger.open::after { content:'▲'; }
.ms-tag { background:#17a2b8; color:#fff; border-radius:3px; padding:1px 6px; font-size:11px; display:inline-flex; align-items:center; gap:4px; max-width:110px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; flex-shrink:0; }
.ms-tag .ms-remove { cursor:pointer; font-weight:bold; font-size:12px; line-height:1; flex-shrink:0; }
.ms-tag .ms-remove:hover { color:#ffcccc; }
.ms-placeholder { color:#999; font-size:13px; }
.ms-count-pill { background:#1a3a5c; color:#fff; border-radius:10px; padding:1px 8px; font-size:11px; font-weight:bold; white-space:nowrap; flex-shrink:0; }
.ms-panel { display:none; position:absolute; top:100%; left:0; width:100%; min-width:220px; background:#fff; border:1px solid #17a2b8; border-top:none; border-radius:0 0 4px 4px; z-index:9999; box-shadow:0 4px 12px rgba(0,0,0,0.15); max-height:260px; overflow:hidden; flex-direction:column; }
.ms-panel.open { display:flex; }
.ms-search { padding:6px 8px; border-bottom:1px solid #eee; flex-shrink:0; }
.ms-search input { width:100%; border:1px solid #ddd; border-radius:3px; padding:4px 8px; font-size:12px; outline:none; box-sizing:border-box; }
.ms-search input:focus { border-color:#17a2b8; }
.ms-actions { padding:4px 8px; border-bottom:1px solid #eee; display:flex; gap:8px; flex-shrink:0; }
.ms-actions span { font-size:11px; color:#17a2b8; cursor:pointer; text-decoration:underline; }
.ms-list { overflow-y:auto; flex:1; }
.ms-item { display:flex; align-items:center; padding:6px 10px; cursor:pointer; font-size:13px; gap:8px; transition:background 0.1s; }
.ms-item:hover { background:#f0f8ff; }
.ms-item.selected { background:#e8f4f8; }
.ms-item input[type=checkbox] { width:14px; height:14px; cursor:pointer; flex-shrink:0; accent-color:#17a2b8; }
.ms-item label { cursor:pointer; margin:0; font-weight:normal; flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.ms-no-results { padding:12px; text-align:center; color:#999; font-size:12px; }
.ms-item-single input[type=radio] { width:14px; height:14px; cursor:pointer; flex-shrink:0; accent-color:#17a2b8; }
.ms-item-single.selected { background:#e8f4f8; font-weight:600; }
.ms-single-display { color:#333; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:90%; }

/* MIS STYLES */
.mis-section { margin-bottom:24px; }
.mis-section-title { font-size:14px; font-weight:700; color:#fff; background:linear-gradient(135deg,#1a3a5c,#17a2b8); padding:9px 16px; border-radius:6px 6px 0 0; display:flex; align-items:center; justify-content:space-between; }
.mis-section-title .mis-total-badge { background:rgba(255,255,255,.22); color:#fff; font-size:12px; padding:2px 12px; border-radius:20px; font-weight:600; }
.mis-section-body { border:1px solid #d0e8f0; border-top:none; border-radius:0 0 6px 6px; background:#fff; }
.mis-grid { display:grid; grid-template-columns:1fr 1fr; gap:0; }
@media(max-width:900px){ .mis-grid { grid-template-columns:1fr; } }
.mis-table-wrap { overflow-x:auto; }
.mis-table { width:100%; border-collapse:collapse; font-size:12px; }
.mis-table thead th { background:#f0f8ff; color:#1a3a5c; font-weight:700; padding:7px 10px; text-align:left; border-bottom:2px solid #d0e8f0; white-space:nowrap; font-size:11px; text-transform:uppercase; letter-spacing:.5px; }
.mis-table tbody tr { border-bottom:1px solid #f0f4f8; transition:background .12s; }
.mis-table tbody tr:hover { background:#f7fbff; }
.mis-table tbody td { padding:7px 10px; color:#333; }
.mis-table tfoot td { background:#1a3a5c; color:#fff; font-weight:700; padding:7px 10px; font-size:12px; }
.mis-chart-wrap { padding:14px 16px; border-left:1px solid #e9ecef; display:flex; flex-direction:column; justify-content:center; }
.mis-rank-1 { background:#fff3cd; font-weight:700; }
.mis-rank-2 { background:#f8f9fa; }
.mis-rank-3 { background:#fff5f5; }
.mis-bar { height:6px; border-radius:3px; background:#e9ecef; margin-top:3px; overflow:hidden; }
.mis-bar-fill { height:100%; border-radius:3px; background:linear-gradient(90deg,#17a2b8,#1a3a5c); transition:width .8s ease; }
.mis-summary-cards { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:18px; }
@media(max-width:768px){ .mis-summary-cards { grid-template-columns:repeat(2,1fr); } }
.mis-sum-card { background:#fff; border:1px solid #d0e8f0; border-radius:8px; padding:14px 16px; position:relative; overflow:hidden; }
.mis-sum-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#17a2b8,#1a3a5c); }
.mis-sum-card .sc-icon { position:absolute; right:12px; top:12px; font-size:24px; opacity:.12; }
.mis-sum-card .sc-label { font-size:11px; color:#888; font-weight:500; text-transform:uppercase; letter-spacing:.6px; }
.mis-sum-card .sc-val { font-size:20px; font-weight:700; color:#1a3a5c; margin-top:4px; }
.mis-sum-card .sc-sub { font-size:11px; color:#17a2b8; margin-top:2px; }
.mis-empty { text-align:center; padding:50px; color:#aaa; font-size:14px; }
.mis-action-bar { display:flex; gap:8px; align-items:center; padding:12px 0 4px; flex-wrap:wrap; }
.mis-module-badge { display:inline-block; padding:2px 10px; border-radius:20px; font-size:11px; font-weight:600; }
.mis-module-opd { background:#d1ecf1; color:#0c5460; }
.mis-module-ipd { background:#d4edda; color:#155724; }
.mis-module-all { background:#fff3cd; color:#856404; }
.pagination { display:flex !important; flex-wrap:wrap; }
.pagination .page-item .page-link { color:#1a3a5c; border:1px solid #d0e8f0; padding:6px 12px; }
.pagination .page-item.active .page-link { background:#1a3a5c; border-color:#1a3a5c; color:#fff; }
.pagination .page-item.disabled .page-link { color:#aaa; }
</style>

<div class="page-content-wrapper">
<div class="page-content">
    <div class="page-bar"></div>
    @includeIf('return_response_msessage')

    <div class="row btn_list">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-body" id="bar-parent5">

                        <form method="GET"
                              action="{{ url($page_data['search_url'] ?? 'admin/report/patient-wise-service-report') }}"
                              id="report_filter_form" autocomplete="off">

                            <input type="hidden" name="billing_head_ids" id="billing_head_ids_hidden" value="{{ @$post_data['billing_head_ids'] ?? '' }}">
                            <input type="hidden" name="service_head_ids" id="service_head_ids_hidden" value="{{ @$post_data['service_head_ids'] ?? '' }}">
                            <input type="hidden" name="ward_ids"         id="ward_ids_hidden"         value="{{ @$post_data['ward_ids']         ?? '' }}">
                            <input type="hidden" name="sub_ward_ids"     id="sub_ward_ids_hidden"     value="{{ @$post_data['sub_ward_ids']     ?? '' }}">
                            <input type="hidden" name="active_tab"       id="active_tab_hidden"       value="{{ @$post_data['active_tab'] ?? 'detail' }}">

                            <div class="row">
                                {{-- Row 1 --}}
                                <div class="form-group row w-100">
                                    <label class="col-lg-2 col-md-2 control-label">From Date</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder="dd-mm-yyyy" value="{{ @$post_data['from_date'] ?: date('d-m-Y') }}" autocomplete="off">
                                            <span class="input-group-addon" onclick="$('#from_date').datepicker('show')"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">To Date</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder="dd-mm-yyyy" value="{{ @$post_data['to_date'] ?: date('d-m-Y') }}" autocomplete="off">
                                            <span class="input-group-addon" onclick="$('#to_date').datepicker('show')"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Company</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="company_id" id="company_id_hidden" value="{{ @$post_data['company_id'] ?? '' }}">
                                        <div class="ms-dropdown" id="ms_company">
                                            <div class="ms-trigger" id="ms_company_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_company_panel">
                                                <div class="ms-search"><input type="text" placeholder="Search company..." id="ms_company_search" autocomplete="off"></div>
                                                <div class="ms-list" id="ms_company_list">
                                                    <div class="ms-item ms-item-single" data-value="" data-label="All"><input type="radio" name="company_radio" value="" id="company_all"><label for="company_all" style="font-style:italic;color:#888;">All Companies</label></div>
                                                    @foreach($page_data['company'] ?? [] as $company)
                                                    <div class="ms-item ms-item-single" data-value="{{ $company->id }}" data-label="{{ $company->credit_compay }}"><input type="radio" name="company_radio" value="{{ $company->id }}" id="company_{{ $company->id }}"><label for="company_{{ $company->id }}">{{ $company->credit_compay }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Row 2 --}}
                                <div class="form-group row w-100">
                                    <label class="col-lg-2 col-md-2 control-label">Billing Head</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="ms-dropdown" id="ms_billing_head">
                                            <div class="ms-trigger" id="ms_billing_head_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_billing_head_panel">
                                                <div class="ms-search"><input type="text" placeholder="Search billing head..." id="ms_billing_head_search"></div>
                                                <div class="ms-actions"><span onclick="msSelectAll('billing_head')">Select All</span><span onclick="msClearAll('billing_head')">Clear All</span></div>
                                                <div class="ms-list" id="ms_billing_head_list">
                                                    @foreach($page_data['billing_head'] ?? [] as $bh)
                                                    <div class="ms-item" data-value="{{ $bh->id }}" data-label="{{ $bh->name }}"><input type="checkbox" value="{{ $bh->id }}" id="bh_{{ $bh->id }}"><label for="bh_{{ $bh->id }}">{{ $bh->name }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Service Head</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="ms-dropdown" id="ms_service_head">
                                            <div class="ms-trigger" id="ms_service_head_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_service_head_panel">
                                                <div class="ms-search"><input type="text" placeholder="Search service head..." id="ms_service_head_search"></div>
                                                <div class="ms-actions"><span onclick="msSelectAll('service_head')">Select All</span><span onclick="msClearAll('service_head')">Clear All</span></div>
                                                <div class="ms-list" id="ms_service_head_list">
                                                    @foreach($page_data['service_head'] ?? [] as $sh)
                                                    <div class="ms-item" data-value="{{ $sh->id }}" data-label="{{ $sh->name }}"><input type="checkbox" value="{{ $sh->id }}" id="sh_{{ $sh->id }}"><label for="sh_{{ $sh->id }}">{{ $sh->name }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Service</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="hidden" name="service_master_id" id="service_master_id_hidden" value="{{ @$post_data['service_master_id'] ?? '' }}">
                                        <div class="ms-dropdown" id="ms_service">
                                            <div class="ms-trigger" id="ms_service_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_service_panel">
                                                <div class="ms-search"><input type="text" placeholder="Type to search service..." id="ms_service_search" autocomplete="off"></div>
                                                <div class="ms-list" id="ms_service_list">
                                                    <div class="ms-item ms-item-single" data-value="" data-label="All"><input type="radio" name="svc_radio" value="" id="svc_all"><label for="svc_all" style="font-style:italic;color:#888;">All Services</label></div>
                                                    @foreach($page_data['service_master'] ?? [] as $sm)
                                                    <div class="ms-item ms-item-single" data-value="{{ $sm->sm_code }}" data-label="{{ $sm->service_name }}" data-billing-head="" data-service-head=""><input type="radio" name="svc_radio" value="{{ $sm->sm_code }}" id="svc_{{ $sm->sm_code }}"><label for="svc_{{ $sm->sm_code }}">{{ $sm->service_name }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Row 3 --}}
                                <div class="form-group row w-100">
                                    <label class="col-lg-2 col-md-2 control-label">Patient Type</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="patient_type">
                                            <option value="">All</option>
                                            <option value="internal" {{ (@$post_data['patient_type']=='internal')?'selected':'' }}>Internal</option>
                                            <option value="external" {{ (@$post_data['patient_type']=='external')?'selected':'' }}>External</option>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Module</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="module_type">
                                            <option value="">All</option>
                                            <option value="OPD" {{ (@$post_data['module_type']=='OPD')?'selected':'' }}>OPD</option>
                                            <option value="IPD" {{ (@$post_data['module_type']=='IPD')?'selected':'' }}>IPD</option>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">User</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="user_id">
                                            <option value="">All</option>
                                            @foreach($page_data['users'] ?? [] as $user)
                                                <option value="{{ $user->id }}" {{ (@$post_data['user_id']==$user->id)?'selected':'' }}>{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Row 4 --}}
                                <div class="form-group row w-100">
                                    <label class="col-lg-2 col-md-2 control-label">Department</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] ?? [] as $dept)
                                                <option value="{{ $dept->id }}" {{ (@$post_data['department_id']==$dept->id)?'selected':'' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Ward</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="ms-dropdown" id="ms_ward">
                                            <div class="ms-trigger" id="ms_ward_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_ward_panel">
                                                <div class="ms-search"><input type="text" placeholder="Search ward..." id="ms_ward_search"></div>
                                                <div class="ms-actions"><span onclick="msSelectAll('ward')">Select All</span><span onclick="msClearAll('ward')">Clear All</span></div>
                                                <div class="ms-list" id="ms_ward_list">
                                                    @foreach($page_data['wards'] ?? [] as $ward)
                                                    <div class="ms-item" data-value="{{ $ward->id }}" data-label="{{ $ward->name }}"><input type="checkbox" value="{{ $ward->id }}" id="ward_{{ $ward->id }}"><label for="ward_{{ $ward->id }}">{{ $ward->name }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Sub Ward</label>
                                    <div class="col-lg-2 col-md-2">
                                        <div class="ms-dropdown" id="ms_sub_ward">
                                            <div class="ms-trigger" id="ms_sub_ward_trigger"><span class="ms-placeholder">All</span></div>
                                            <div class="ms-panel" id="ms_sub_ward_panel">
                                                <div class="ms-search"><input type="text" placeholder="Search sub ward..." id="ms_sub_ward_search"></div>
                                                <div class="ms-actions"><span onclick="msSelectAll('sub_ward')">Select All</span><span onclick="msClearAll('sub_ward')">Clear All</span></div>
                                                <div class="ms-list" id="ms_sub_ward_list">
                                                    @foreach($page_data['sub_wards'] ?? [] as $sw)
                                                    <div class="ms-item" data-value="{{ $sw->id }}" data-label="{{ $sw->name }}" data-ward="{{ $sw->ward_master_id ?? '' }}"><input type="checkbox" value="{{ $sw->id }}" id="sw_{{ $sw->id }}"><label for="sw_{{ $sw->id }}">{{ $sw->name }}</label></div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Row 5: Buttons --}}
                                <div class="form-group row w-100">
                                    <label class="col-lg-6 col-md-6 control-label"></label>
                                    <div class="col-lg-6 col-md-6" style="margin-top:5px;display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end;">
                                        <button type="button" class="btn btn-info" id="btn_detail" onclick="submitForm('detail')">
                                            <i class="fa fa-search"></i> Detail Report
                                        </button>
                                        <button type="button" class="btn btn-primary" id="btn_mis" onclick="submitForm('mis')">
                                            <i class="fa fa-bar-chart"></i> MIS Summary
                                        </button>
                                        <button type="button" class="btn btn-warning" id="btn_print" onclick="openPrint()">
                                            <i class="fa fa-print"></i> Print
                                        </button>
                                        <button type="button" class="btn btn-success" id="btn_excel" onclick="openExcel()">
                                            <i class="fa fa-file-excel-o"></i> Excel
                                        </button>
                                        <a href="{{ url('admin/report/ai-analytics') }}" class="btn btn-default" target="_blank" style="background:#1a3a5c;color:#fff;">
                                            <i class="fa fa-magic"></i> AI Analytics
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if(!empty($date_warning))
                    <div class="date-warning-box">
                        <i class="fa fa-exclamation-triangle"></i> {{ $date_warning }}
                        <strong>Tip: Use Module / Service / User filters to narrow results.</strong>
                    </div>
                    @endif

                    @if(!empty($post_data['from_date']))

                    {{-- MAIN TAB NAV --}}
                    <div class="main-tab-nav">
                        <button class="main-tab-btn {{ (@$post_data['active_tab'] !== 'mis') ? 'active' : '' }}" onclick="switchMainTab('detail')" id="tab-btn-detail">
                            <i class="fa fa-list"></i> Patient Wise Detail
                        </button>
                        <button class="main-tab-btn {{ (@$post_data['active_tab'] === 'mis') ? 'active' : '' }}" onclick="switchMainTab('mis')" id="tab-btn-mis">
                            <i class="fa fa-bar-chart"></i> MIS Summary Report
                        </button>
                    </div>

                    {{-- TAB 1: DETAIL REPORT --}}
                    <div class="main-tab-pane {{ (@$post_data['active_tab'] !== 'mis') ? 'active' : '' }}" id="tab-detail">

                        @if(isset($results) && count($results) > 0)
                        <div class="record-summary-bar">
                            <i class="fa fa-bar-chart" style="color:#17a2b8;"></i>
                            <strong>{{ method_exists($results,'total') ? number_format($results->total()) : number_format(count($results)) }}</strong>
                            records &nbsp;|&nbsp;
                            <strong>{{ @$post_data['from_date'] }}</strong> to <strong>{{ @$post_data['to_date'] }}</strong>
                            @if(!empty($post_data['module_type'])) &nbsp;|&nbsp; <strong>{{ $post_data['module_type'] }}</strong> @endif
                            @if(method_exists($results,'total') && $results->total() > 10000)
                            &nbsp;|&nbsp; <span style="color:#e53935;"><i class="fa fa-warning"></i> Large dataset — apply filters</span>
                            @endif
                        </div>
                        @endif

                        <div id="excel_report_header">
                            <table width="100%" style="border:none;margin-bottom:6px;">
                                <tr>
                                    <td width="15%" style="border:none;text-align:center;vertical-align:middle;">
                                        <img src="{{ asset('assets/images/logo.png') }}" style="max-height:55px;max-width:110px;" onerror="this.style.display='none'">
                                    </td>
                                    <td width="70%" style="border:none;text-align:center;vertical-align:middle;">
                                        <div style="font-size:17px;font-weight:bold;color:#1a3a5c;">UNITED MEDICITY</div>
                                        <div style="font-size:11px;color:#555;">United Medical College &amp; Hospital</div>
                                        <div style="font-size:14px;font-weight:bold;color:#17a2b8;margin-top:4px;padding:3px 0;border-top:2px solid #17a2b8;border-bottom:2px solid #17a2b8;">PATIENT WISE SERVICE REPORT</div>
                                        <div style="font-size:11px;color:#666;margin-top:3px;">
                                            Period: <strong>{{ @$post_data['from_date'] }}</strong> to <strong>{{ @$post_data['to_date'] }}</strong>
                                            &nbsp;|&nbsp; Module: <strong>{{ @$post_data['module_type'] ?: 'All (OPD + IPD)' }}</strong>
                                            @if(!empty($post_data['company_id']))
                                                @php $co = collect($page_data['company'] ?? [])->firstWhere('id', $post_data['company_id']); @endphp
                                                &nbsp;|&nbsp; Company: <strong>{{ $co->credit_compay ?? $post_data['company_id'] }}</strong>
                                            @endif
                                            &nbsp;|&nbsp; Generated: <strong>{{ date('d-m-Y H:i:s') }}</strong>
                                        </div>
                                    </td>
                                    <td width="15%" style="border:none;text-align:center;vertical-align:middle;">
                                        @if(isset($results) && count($results) > 0)
                                        <div style="background:#1a3a5c;color:#fff;padding:8px;border-radius:6px;font-size:12px;">
                                            <div style="font-size:20px;font-weight:bold;">{{ method_exists($results,'total') ? number_format($results->total()) : number_format(count($results)) }}</div>
                                            <div>Total Records</div>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="table-scrollable" id="sale_print_receipt" style="width:100%;height:500px;overflow:scroll;">
                            @includeIf('printModule.reportPrintHeader')
                            <table class="table table-striped table-hover full-width" id="excel_export_data" style="font-size:12px;">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>Sr No</th><th nowrap>Date</th><th nowrap>UHID</th><th nowrap>ID No</th>
                                        <th nowrap>Patient</th><th nowrap>Ward / Bed</th><th nowrap>Age / Gender</th>
                                        <th nowrap>Doctor</th><th nowrap>Service</th><th nowrap>Company</th>
                                        <th nowrap>Qty</th><th nowrap>Amount (₹)</th><th nowrap>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if(isset($results) && count($results) > 0 && @$post_data['active_tab'] !== 'mis')
                                    <?php
                                        $is_paginated = method_exists($results,'currentPage');
                                        $i = $is_paginated ? ($results->currentPage()-1)*$results->perPage()+1 : 1;
                                        $total_amt = 0; $total_qty = 0; $row_num = 0;
                                    ?>
                                    @foreach($results as $row)
                                    <?php
                                        $row=(array)$row; $row_num++;
                                        $amount=(float)($row['amount']??0); $total_amt+=$amount;
                                        $total_qty+=(int)($row['qunatity']??0);
                                        $age_gender=($row['patient_age']??'-').' / '.($row['gender_name']??'-');
                                        $id_no=($row['ipid']?:'').($row['opid']?:'');
                                        $bg=($row_num%2==0)?'#f5f8fc':'#ffffff';
                                    ?>
                                    <tr style="background:{{ $bg }};">
                                        <td nowrap style="text-align:center;">{{ $i++ }}</td>
                                        <td nowrap>{{ substr($row['created_at'],0,10) }}</td>
                                        <td nowrap>{{ $row['uhid']??'-' }}</td>
                                        <td nowrap>{{ $id_no }}</td>
                                        <td nowrap>{{ trim($row['patient_name']??'')?:'-' }}</td>
                                        <td nowrap>{{ ($row['ward_name']??'-').' / '.($row['bed_name']??'-') }}</td>
                                        <td nowrap>{{ $age_gender }}</td>
                                        <td nowrap>{{ trim($row['doctor_name']??'') ? 'Dr. '.trim($row['doctor_name']) : '-' }}</td>
                                        <td nowrap>{{ $row['service_name']??'-' }}</td>
                                        <td nowrap>{{ $row['company_name']??'-' }}</td>
                                        <td nowrap style="text-align:center;">{{ $row['qunatity']??0 }}</td>
                                        <td nowrap style="text-align:right;">{{ number_format($amount,2) }}</td>
                                        <td nowrap>{{ trim($row['user_display']??'')?:'-' }}</td>
                                    </tr>
                                    @endforeach
                                    <tr style="background:#1a3a5c;color:#fff;font-size:13px;font-weight:bold;">
                                        <td colspan="10" style="text-align:right;background:#1a3a5c;color:#fff;">{{ ($is_paginated??false)?'Page Total':'Grand Total' }} :</td>
                                        <td style="text-align:center;background:#1a3a5c;color:#fff;">{{ $total_qty }}</td>
                                        <td style="text-align:right;background:#1a3a5c;color:#fff;">₹ {{ number_format($total_amt,2) }}</td>
                                        <td style="background:#1a3a5c;"></td>
                                    </tr>
                                @else
                                    <tr><td colspan="13" align="center" style="padding:30px;color:#888;font-size:14px;"><i class="fa fa-search"></i> No records found. Click "Detail Report" to load data.</td></tr>
                                @endif
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        @if(isset($results) && method_exists($results,'currentPage') && @$post_data['active_tab'] !== 'mis')
                        <div class="row mt-3">
                            <div class="col-md-6" style="line-height:38px;color:#555;font-size:13px;">
                                Showing <strong>{{ $results->firstItem() }}</strong> to <strong>{{ $results->lastItem() }}</strong>
                                of <strong style="color:#1a3a5c;">{{ number_format($results->total()) }}</strong> records
                                &nbsp;|&nbsp; Page <strong>{{ $results->currentPage() }}</strong> of <strong>{{ $results->lastPage() }}</strong>
                                &nbsp;|&nbsp; <strong>250</strong> per page
                            </div>
                            <div class="col-md-6 text-right">
                                {{ $results->appends(array_merge(request()->except('page'), ['active_tab'=>'detail']))->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                        @endif

                    </div>{{-- end tab-detail --}}

                    {{-- TAB 2: MIS SUMMARY --}}
                    <div class="main-tab-pane {{ (@$post_data['active_tab'] === 'mis') ? 'active' : '' }}" id="tab-mis">

                    @if(@$post_data['active_tab'] === 'mis' && isset($mis_data))

                        <div class="mis-action-bar">
                            <span style="font-size:13px;color:#555;">
                                <i class="fa fa-calendar" style="color:#17a2b8;"></i>
                                <strong>{{ @$post_data['from_date'] }}</strong> to <strong>{{ @$post_data['to_date'] }}</strong>
                            </span>
                            <span class="mis-module-badge {{ (@$post_data['module_type']==='OPD') ? 'mis-module-opd' : ((@$post_data['module_type']==='IPD') ? 'mis-module-ipd' : 'mis-module-all') }}">
                                {{ @$post_data['module_type'] ?: 'All' }}
                            </span>
                            <button class="btn btn-success btn-sm" onclick="openMisExcel()">
                                <i class="fa fa-file-excel-o"></i> Export MIS Excel
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="window.print()">
                                <i class="fa fa-print"></i> Print MIS
                            </button>
                        </div>

                        {{-- Grand Summary Cards --}}
                        <div class="mis-summary-cards">
                            <div class="mis-sum-card">
                                <div class="sc-icon">💰</div>
                                <div class="sc-label">Total Revenue</div>
                                <div class="sc-val">₹ {{ number_format($mis_data['grand_total_amount']??0,0) }}</div>
                                <div class="sc-sub">{{ @$post_data['from_date'] }} to {{ @$post_data['to_date'] }}</div>
                            </div>
                            <div class="mis-sum-card">
                                <div class="sc-icon">📋</div>
                                <div class="sc-label">Total Records</div>
                                <div class="sc-val">{{ number_format($mis_data['grand_records']??0) }}</div>
                                <div class="sc-sub">Services rendered</div>
                            </div>
                            <div class="mis-sum-card">
                                <div class="sc-icon">👥</div>
                                <div class="sc-label">Unique Patients</div>
                                <div class="sc-val">{{ number_format($mis_data['grand_patients']??0) }}</div>
                                <div class="sc-sub">{{ @$post_data['module_type'] ?: 'OPD + IPD' }}</div>
                            </div>
                            <div class="mis-sum-card">
                                <div class="sc-icon">📦</div>
                                <div class="sc-label">Total Qty</div>
                                <div class="sc-val">{{ number_format($mis_data['grand_total_qty']??0) }}</div>
                                <div class="sc-sub">Units of service</div>
                            </div>
                        </div>

                        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

                        {{-- Render each MIS section using a simple loop --}}
                        @php
                        $mis_sections = [
                            ['key'=>'module',       'title'=>'Module Wise Summary (OPD / IPD)',    'icon'=>'fa-sitemap',     'chart'=>'chart_module',   'col'=>'Module',        'pie'=>true],
                            ['key'=>'doctor',       'title'=>'Doctor Wise Revenue',                'icon'=>'fa-user-md',     'chart'=>'chart_doctor',   'col'=>'Doctor',        'pie'=>false],
                            ['key'=>'department',   'title'=>'Department Wise Revenue',            'icon'=>'fa-building',    'chart'=>'chart_dept',     'col'=>'Department',    'pie'=>false],
                            ['key'=>'ward',         'title'=>'Ward Wise Revenue',                  'icon'=>'fa-bed',         'chart'=>'chart_ward',     'col'=>'Ward',          'pie'=>false],
                            ['key'=>'sub_ward',     'title'=>'Sub Ward Wise Revenue',              'icon'=>'fa-th-large',    'chart'=>'chart_subward',  'col'=>'Sub Ward',      'pie'=>false],
                            ['key'=>'company',      'title'=>'Company / TPA Wise Revenue',         'icon'=>'fa-building-o',  'chart'=>'chart_company',  'col'=>'Company/TPA',   'pie'=>false],
                            ['key'=>'service_head', 'title'=>'Service Head Wise Revenue',          'icon'=>'fa-stethoscope', 'chart'=>'chart_svchead',  'col'=>'Service Head',  'pie'=>false],
                            ['key'=>'billing_head', 'title'=>'Billing Head Wise Revenue',          'icon'=>'fa-credit-card', 'chart'=>'chart_billhead', 'col'=>'Billing Head',  'pie'=>false],
                            ['key'=>'user',         'title'=>'User Wise Revenue',                  'icon'=>'fa-users',       'chart'=>'chart_user',     'col'=>'User',          'pie'=>false],
                        ];
                        @endphp

                        @foreach($mis_sections as $sec)
                        @if(!empty($mis_data[$sec['key']]))
                        @php
                            $sd  = $mis_data[$sec['key']];
                            $smx = max(array_column($sd,'revenue') ?: [1]);
                        @endphp
                        <div class="mis-section">
                            <div class="mis-section-title">
                                <span><i class="fa {{ $sec['icon'] }}"></i> &nbsp; {{ $sec['title'] }}</span>
                                <span class="mis-total-badge">{{ count($sd) }} rows &nbsp;|&nbsp; ₹ {{ number_format(array_sum(array_column($sd,'revenue')),0) }}</span>
                            </div>
                            <div class="mis-section-body">
                                <div class="mis-grid">
                                    <div class="mis-table-wrap">
                                        <table class="mis-table">
                                            <thead>
                                                <tr><th>#</th><th>{{ $sec['col'] }}</th><th>Records</th><th>Patients</th><th>Qty</th><th>Revenue (₹)</th><th>Bar</th></tr>
                                            </thead>
                                            <tbody>
                                            @php $ri = 1; @endphp
                                            @foreach($sd as $r)
                                            <tr class="{{ $ri===1?'mis-rank-1':($ri===2?'mis-rank-2':($ri===3?'mis-rank-3':'')) }}">
                                                <td>{{ $ri++ }}</td>
                                                <td>{{ ($sec['key']==='doctor' && trim($r['name']) && $r['name']!=='-') ? 'Dr. '.$r['name'] : $r['name'] }}</td>
                                                <td>{{ number_format($r['records']) }}</td>
                                                <td>{{ number_format($r['patients']) }}</td>
                                                <td>{{ number_format($r['qty']) }}</td>
                                                <td style="font-weight:600;color:#1a3a5c;">{{ number_format($r['revenue'],2) }}</td>
                                                <td style="min-width:80px;"><div class="mis-bar"><div class="mis-bar-fill" style="width:{{ $smx>0?round(($r['revenue']/$smx)*100):0 }}%"></div></div></td>
                                            </tr>
                                            @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr><td colspan="5" style="text-align:right;">Total</td><td>{{ number_format(array_sum(array_column($sd,'revenue')),2) }}</td><td></td></tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div class="mis-chart-wrap">
                                        <canvas id="{{ $sec['chart'] }}" height="{{ $sec['pie'] ? '160' : '250' }}"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach

                        {{-- Charts JS --}}
                        <script>
                        var MIS = @json($mis_data);
                        var COLORS=['#17a2b8','#1a3a5c','#28a745','#ffc107','#dc3545','#6f42c1','#fd7e14','#20c997','#e83e8c','#6610f2'];
                        function sl(arr,n){return(arr||[]).slice(0,n||12);}
                        function sh(s){return(s||'').length>20?(s||'').slice(0,20)+'…':(s||'');}
                        function mkBar(id,labels,values){
                            var ctx=document.getElementById(id); if(!ctx)return;
                            new Chart(ctx,{type:'bar',data:{labels:labels,datasets:[{label:'Revenue (₹)',data:values,backgroundColor:COLORS.slice(0,labels.length),borderRadius:5,borderSkipped:false}]},
                            options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,
                                plugins:{legend:{display:false},tooltip:{callbacks:{label:function(c){return' ₹'+Number(c.raw).toLocaleString('en-IN');}}}},
                                scales:{x:{ticks:{callback:function(v){return v>=100000?'₹'+(v/100000).toFixed(1)+'L':v>=1000?'₹'+(v/1000).toFixed(0)+'K':'₹'+v;},font:{size:10}},grid:{color:'#f0f4f8'}},y:{ticks:{font:{size:10}},grid:{display:false}}}}});
                        }
                        function mkPie(id,labels,values){
                            var ctx=document.getElementById(id); if(!ctx)return;
                            new Chart(ctx,{type:'doughnut',data:{labels:labels,datasets:[{data:values,backgroundColor:COLORS,borderWidth:2,borderColor:'#fff'}]},
                            options:{responsive:true,maintainAspectRatio:false,cutout:'55%',
                                plugins:{legend:{position:'right',labels:{font:{size:10},boxWidth:12,padding:8}},tooltip:{callbacks:{label:function(c){return' ₹'+Number(c.raw).toLocaleString('en-IN');}}}}}});
                        }
                        window.addEventListener('load',function(){
                            if(MIS.module)       mkPie('chart_module',   MIS.module.map(r=>r.name),                  MIS.module.map(r=>r.revenue));
                            if(MIS.doctor)       mkBar('chart_doctor',   sl(MIS.doctor).map(r=>sh(r.name)),           sl(MIS.doctor).map(r=>r.revenue));
                            if(MIS.department)   mkBar('chart_dept',     sl(MIS.department).map(r=>sh(r.name)),       sl(MIS.department).map(r=>r.revenue));
                            if(MIS.ward)         mkBar('chart_ward',     sl(MIS.ward).map(r=>r.name),                 sl(MIS.ward).map(r=>r.revenue));
                            if(MIS.sub_ward)     mkBar('chart_subward',  sl(MIS.sub_ward).map(r=>r.name),             sl(MIS.sub_ward).map(r=>r.revenue));
                            if(MIS.company)      mkBar('chart_company',  sl(MIS.company).map(r=>sh(r.name)),          sl(MIS.company).map(r=>r.revenue));
                            if(MIS.service_head) mkBar('chart_svchead',  sl(MIS.service_head).map(r=>r.name),         sl(MIS.service_head).map(r=>r.revenue));
                            if(MIS.billing_head) mkBar('chart_billhead', sl(MIS.billing_head).map(r=>r.name),         sl(MIS.billing_head).map(r=>r.revenue));
                            if(MIS.user)         mkBar('chart_user',     sl(MIS.user).map(r=>sh(r.name)),             sl(MIS.user).map(r=>r.revenue));
                        });
                        </script>

                    @else
                        <div class="mis-empty">
                            <i class="fa fa-bar-chart" style="font-size:48px;opacity:.2;"></i>
                            <p style="margin-top:12px;">Click <strong>"MIS Summary"</strong> button to generate the MIS report.</p>
                        </div>
                    @endif

                    </div>{{-- end tab-mis --}}

                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
</div>
<br><br><br><br>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script>
var msState={};
function msInit(key,preselected){
    msState[key]={selected:[]};
    var trigger=document.getElementById('ms_'+key+'_trigger'),panel=document.getElementById('ms_'+key+'_panel'),search=document.getElementById('ms_'+key+'_search');
    if(!trigger||!panel)return;
    trigger.addEventListener('click',function(e){e.stopPropagation();var isOpen=panel.classList.contains('open');document.querySelectorAll('.ms-panel.open').forEach(function(p){p.classList.remove('open');p.closest('.ms-dropdown').querySelector('.ms-trigger').classList.remove('open');});if(!isOpen){panel.classList.add('open');trigger.classList.add('open');if(search)search.focus();}});
    if(search){search.addEventListener('click',function(e){e.stopPropagation();});search.addEventListener('input',function(){var q=this.value.toLowerCase().trim();var found=0;document.querySelectorAll('#ms_'+key+'_list .ms-item').forEach(function(item){var show=q===''||(item.dataset.label||'').toLowerCase().includes(q);item.style.display=show?'':'none';if(show)found++;});var nr=document.getElementById('ms_'+key+'_no_results');if(!nr){nr=document.createElement('div');nr.id='ms_'+key+'_no_results';nr.className='ms-no-results';nr.textContent='No results found';document.getElementById('ms_'+key+'_list').appendChild(nr);}nr.style.display=(found===0&&q!=='')?'':'none';});}
    document.querySelectorAll('#ms_'+key+'_list .ms-item').forEach(function(item){var cb=item.querySelector('input[type=checkbox]');item.addEventListener('click',function(e){if(e.target!==cb)cb.checked=!cb.checked;var val=item.dataset.value,label=item.dataset.label;if(cb.checked){item.classList.add('selected');if(!msState[key].selected.find(function(s){return s.value==val;}))msState[key].selected.push({value:val,label:label});}else{item.classList.remove('selected');msState[key].selected=msState[key].selected.filter(function(s){return s.value!=val;});}msRenderTags(key);msUpdateHidden(key);if(key==='ward')filterSubWardsByWard();});});
    if(preselected&&preselected.length){preselected.forEach(function(val){if(!val)return;var item=document.querySelector('#ms_'+key+'_list .ms-item[data-value="'+val+'"]');if(item){var cb=item.querySelector('input[type=checkbox]');cb.checked=true;item.classList.add('selected');msState[key].selected.push({value:val,label:item.dataset.label});}});msRenderTags(key);msUpdateHidden(key);}
}
function msRenderTags(key){var trigger=document.getElementById('ms_'+key+'_trigger');var ph=trigger.querySelector('.ms-placeholder');var sel=msState[key].selected;trigger.querySelectorAll('.ms-tag,.ms-count-pill').forEach(function(t){t.remove();});if(sel.length===0){if(ph)ph.style.display='';}else if(sel.length===1){if(ph)ph.style.display='none';var tag=document.createElement('span');tag.className='ms-tag';tag.title=sel[0].label;var lbl=sel[0].label.length>18?sel[0].label.substring(0,18)+'…':sel[0].label;tag.innerHTML=lbl+'<span class="ms-remove" data-val="'+sel[0].value+'">×</span>';tag.querySelector('.ms-remove').addEventListener('click',function(e){e.stopPropagation();msRemove(key,this.dataset.val);});trigger.insertBefore(tag,ph||null);}else{if(ph)ph.style.display='none';var ft=document.createElement('span');ft.className='ms-tag';ft.title=sel[0].label;var fl=sel[0].label.length>12?sel[0].label.substring(0,12)+'…':sel[0].label;ft.innerHTML=fl+'<span class="ms-remove" data-val="'+sel[0].value+'">×</span>';ft.querySelector('.ms-remove').addEventListener('click',function(e){e.stopPropagation();msRemove(key,this.dataset.val);});trigger.insertBefore(ft,ph||null);var badge=document.createElement('span');badge.className='ms-count-pill';badge.textContent='+'+(sel.length-1)+' more';badge.title=sel.slice(1).map(function(s){return s.label;}).join(', ');trigger.insertBefore(badge,ph||null);}}
function msRemove(key,val){msState[key].selected=msState[key].selected.filter(function(s){return s.value!=val;});var item=document.querySelector('#ms_'+key+'_list .ms-item[data-value="'+val+'"]');if(item){item.querySelector('input[type=checkbox]').checked=false;item.classList.remove('selected');}msRenderTags(key);msUpdateHidden(key);if(key==='ward')filterSubWardsByWard();}
function msSelectAll(key){document.querySelectorAll('#ms_'+key+'_list .ms-item').forEach(function(item){if(item.style.display==='none')return;var cb=item.querySelector('input[type=checkbox]');cb.checked=true;item.classList.add('selected');var val=item.dataset.value;if(!msState[key].selected.find(function(s){return s.value==val;}))msState[key].selected.push({value:val,label:item.dataset.label});});msRenderTags(key);msUpdateHidden(key);if(key==='ward')filterSubWardsByWard();}
function msClearAll(key){msState[key].selected=[];document.querySelectorAll('#ms_'+key+'_list .ms-item').forEach(function(item){item.querySelector('input[type=checkbox]').checked=false;item.classList.remove('selected');});msRenderTags(key);msUpdateHidden(key);if(key==='ward')filterSubWardsByWard();}
function msUpdateHidden(key){var el=document.getElementById(key+'_ids_hidden');if(el)el.value=msState[key].selected.map(function(s){return s.value;}).join(',');}
document.addEventListener('click',function(e){if(!e.target.closest('.ms-dropdown'))document.querySelectorAll('.ms-panel.open').forEach(function(p){p.classList.remove('open');p.closest('.ms-dropdown').querySelector('.ms-trigger').classList.remove('open');});});

function singleInit(key,preselected){var trigger=document.getElementById('ms_'+key+'_trigger'),panel=document.getElementById('ms_'+key+'_panel'),search=document.getElementById('ms_'+key+'_search'),hidden=document.getElementById(key+'_id_hidden');if(!trigger||!panel)return;trigger.addEventListener('click',function(e){e.stopPropagation();var isOpen=panel.classList.contains('open');document.querySelectorAll('.ms-panel.open').forEach(function(p){p.classList.remove('open');p.closest('.ms-dropdown').querySelector('.ms-trigger').classList.remove('open');});if(!isOpen){panel.classList.add('open');trigger.classList.add('open');if(search){search.focus();search.value='';singleFilter(key,'');}}});if(search)search.addEventListener('input',function(){singleFilter(key,this.value);});document.querySelectorAll('#ms_'+key+'_list .ms-item-single').forEach(function(item){item.addEventListener('click',function(){item.querySelector('input[type=radio]').checked=true;singleSelect(key,item.dataset.value,item.dataset.label);});});if(preselected){var item=document.querySelector('#ms_'+key+'_list .ms-item-single[data-value="'+preselected+'"]');if(item){item.querySelector('input[type=radio]').checked=true;item.classList.add('selected');singleSetTrigger(key,item.dataset.label);if(hidden)hidden.value=preselected;}}}
function singleFilter(key,q){var term=q.toLowerCase().trim();var found=0;document.querySelectorAll('#ms_'+key+'_list .ms-item-single').forEach(function(item){var show=term===''||item.dataset.label.toLowerCase().includes(term);item.style.display=show?'':'none';if(show)found++;});var nr=document.getElementById('ms_'+key+'_no_results');if(!nr){nr=document.createElement('div');nr.id='ms_'+key+'_no_results';nr.className='ms-no-results';nr.textContent='No results found';var list=document.getElementById('ms_'+key+'_list');if(list)list.appendChild(nr);}nr.style.display=found===0?'':'none';}
function singleSelect(key,value,label){var hidden=document.getElementById(key+'_id_hidden'),panel=document.getElementById('ms_'+key+'_panel'),trigger=document.getElementById('ms_'+key+'_trigger');if(hidden)hidden.value=value;document.querySelectorAll('#ms_'+key+'_list .ms-item-single').forEach(function(i){i.classList.toggle('selected',i.dataset.value===value);});singleSetTrigger(key,value?label:'All');if(panel)panel.classList.remove('open');if(trigger)trigger.classList.remove('open');}
function singleSetTrigger(key,label){var trigger=document.getElementById('ms_'+key+'_trigger');if(!trigger)return;trigger.innerHTML='';if(!label||label==='All'){trigger.innerHTML='<span class="ms-placeholder">All</span>';}else{var span=document.createElement('span');span.className='ms-single-display';span.textContent=label;span.title=label;trigger.appendChild(span);var clr=document.createElement('span');clr.style.cssText='position:absolute;right:22px;top:50%;transform:translateY(-50%);cursor:pointer;color:#999;font-size:14px;';clr.textContent='×';clr.addEventListener('click',function(e){e.stopPropagation();var ar=document.querySelector('#ms_'+key+'_list .ms-item-single[data-value=""] input');if(ar)ar.checked=true;singleSelect(key,'','All');});trigger.appendChild(clr);}}

function svcInit(preselected){var trigger=document.getElementById('ms_service_trigger'),panel=document.getElementById('ms_service_panel'),search=document.getElementById('ms_service_search'),hidden=document.getElementById('service_master_id_hidden');if(!trigger)return;trigger.addEventListener('click',function(e){e.stopPropagation();var isOpen=panel.classList.contains('open');document.querySelectorAll('.ms-panel.open').forEach(function(p){p.classList.remove('open');p.closest('.ms-dropdown').querySelector('.ms-trigger').classList.remove('open');});if(!isOpen){panel.classList.add('open');trigger.classList.add('open');search.focus();search.value='';svcFilter('');}});search.addEventListener('input',function(){svcFilter(this.value);});document.querySelectorAll('#ms_service_list .ms-item-single').forEach(function(item){item.addEventListener('click',function(){item.querySelector('input[type=radio]').checked=true;svcSelect(item.dataset.value,item.dataset.label);});});if(preselected){var item=document.querySelector('#ms_service_list .ms-item-single[data-value="'+preselected+'"]');if(item){item.querySelector('input[type=radio]').checked=true;item.classList.add('selected');svcSetTrigger(item.dataset.label);hidden.value=preselected;}}}
function svcFilter(q){var term=q.toLowerCase().trim();var found=0;document.querySelectorAll('#ms_service_list .ms-item-single').forEach(function(item){var show=term===''||item.dataset.label.toLowerCase().includes(term);item.style.display=show?'':'none';if(show)found++;});var nr=document.getElementById('ms_service_no_results');if(!nr){nr=document.createElement('div');nr.id='ms_service_no_results';nr.className='ms-no-results';nr.textContent='No services found';document.getElementById('ms_service_list').appendChild(nr);}nr.style.display=found===0?'':'none';}
function svcSelect(value,label){var hidden=document.getElementById('service_master_id_hidden'),panel=document.getElementById('ms_service_panel'),trigger=document.getElementById('ms_service_trigger');hidden.value=value;document.querySelectorAll('#ms_service_list .ms-item-single').forEach(function(i){i.classList.toggle('selected',i.dataset.value===value);});svcSetTrigger(value?label:'All');panel.classList.remove('open');trigger.classList.remove('open');if(!value){msClearAll('billing_head');msClearAll('service_head');return;}fetch('{{ url("admin/report/get-service-heads") }}?sm_code='+encodeURIComponent(value)).then(function(r){return r.json();}).then(function(data){if(!data)return;if(data.billing_head_id){msClearAll('billing_head');var bi=document.querySelector('#ms_billing_head_list .ms-item[data-value="'+data.billing_head_id+'"]');if(bi){bi.querySelector('input[type=checkbox]').checked=true;bi.classList.add('selected');msState['billing_head'].selected=[{value:String(data.billing_head_id),label:bi.dataset.label}];msRenderTags('billing_head');msUpdateHidden('billing_head');}}if(data.service_head_id){msClearAll('service_head');var si=document.querySelector('#ms_service_head_list .ms-item[data-value="'+data.service_head_id+'"]');if(si){si.querySelector('input[type=checkbox]').checked=true;si.classList.add('selected');msState['service_head'].selected=[{value:String(data.service_head_id),label:si.dataset.label}];msRenderTags('service_head');msUpdateHidden('service_head');}}}).catch(function(){});}
function svcSetTrigger(label){var trigger=document.getElementById('ms_service_trigger');trigger.innerHTML='';if(!label||label==='All'){trigger.innerHTML='<span class="ms-placeholder">All</span>';}else{var span=document.createElement('span');span.className='ms-single-display';span.textContent=label;span.title=label;trigger.appendChild(span);var clr=document.createElement('span');clr.style.cssText='position:absolute;right:22px;top:50%;transform:translateY(-50%);cursor:pointer;color:#999;font-size:14px;';clr.textContent='×';clr.addEventListener('click',function(e){e.stopPropagation();svcSelect('','All');document.querySelectorAll('#ms_service_list input[type=radio]').forEach(function(r){r.checked=false;});var ar=document.querySelector('#ms_service_list .ms-item-single[data-value=""] input');if(ar)ar.checked=true;});trigger.appendChild(clr);}}

function filterSubWardsByWard(){var sel=msState['ward']?msState['ward'].selected.map(function(s){return s.value;}):[]; document.querySelectorAll('#ms_sub_ward_list .ms-item').forEach(function(item){item.style.display=(sel.length===0||sel.includes(item.dataset.ward))?'':'none';});if(sel.length>0&&msState['sub_ward']){var rem=[];msState['sub_ward'].selected.forEach(function(s){var i=document.querySelector('#ms_sub_ward_list .ms-item[data-value="'+s.value+'"]');if(i&&i.style.display==='none')rem.push(s.value);});rem.forEach(function(v){msRemove('sub_ward',v);});}}

function switchMainTab(tab){document.querySelectorAll('.main-tab-btn').forEach(function(b){b.classList.toggle('active',b.id==='tab-btn-'+tab);});document.querySelectorAll('.main-tab-pane').forEach(function(p){p.classList.toggle('active',p.id==='tab-'+tab);});}

function btnLoading(id,loading){var btn=document.getElementById(id);if(!btn)return;if(loading){btn.classList.add('btn-loading');btn.dataset.origHtml=btn.innerHTML;btn.innerHTML='<i class="fa fa-spinner fa-spin"></i> Loading...';}else{btn.classList.remove('btn-loading');if(btn.dataset.origHtml)btn.innerHTML=btn.dataset.origHtml;}}
document.addEventListener('visibilitychange',function(){if(!document.hidden){['btn_detail','btn_mis','btn_print','btn_excel'].forEach(function(id){btnLoading(id,false);});}});
window.addEventListener('pageshow',function(){['btn_detail','btn_mis','btn_print','btn_excel'].forEach(function(id){btnLoading(id,false);});});

function getFilterParams(){['billing_head','service_head','ward','sub_ward'].forEach(function(k){msUpdateHidden(k);});var from=document.getElementById('from_date'),to=document.getElementById('to_date');if(!from||!from.value.trim()){alert('Please select From Date.');return null;}if(!to||!to.value.trim()){alert('Please select To Date.');return null;}var params={};params['from_date']=from.value.trim();params['to_date']=to.value.trim();['patient_type','module_type','user_id','department_id'].forEach(function(name){var el=document.querySelector('#report_filter_form [name="'+name+'"]');if(el&&el.value!=='')params[name]=el.value;});var hmap={'company_id':'company_id_hidden','service_master_id':'service_master_id_hidden','billing_head_ids':'billing_head_ids_hidden','service_head_ids':'service_head_ids_hidden','ward_ids':'ward_ids_hidden','sub_ward_ids':'sub_ward_ids_hidden'};Object.keys(hmap).forEach(function(k){var el=document.getElementById(hmap[k]);if(el&&el.value!=='')params[k]=el.value;});return Object.keys(params).map(function(k){return encodeURIComponent(k)+'='+encodeURIComponent(params[k]);}).join('&');}

function submitForm(tab){['billing_head','service_head','ward','sub_ward'].forEach(function(k){msUpdateHidden(k);});var from=document.getElementById('from_date'),to=document.getElementById('to_date');if(!from||!from.value.trim()){alert('Please select From Date.');return false;}if(!to||!to.value.trim()){alert('Please select To Date.');return false;}document.getElementById('active_tab_hidden').value=tab||'detail';btnLoading(tab==='mis'?'btn_mis':'btn_detail',true);document.getElementById('report_filter_form').submit();return false;}

function openPrint(){var params=getFilterParams();if(params===null)return;btnLoading('btn_print',true);window.open('{{ url("admin/report/patient-wise-service-report/print") }}?'+params,'_blank');setTimeout(function(){btnLoading('btn_print',false);},2000);}
function openExcel(){var params=getFilterParams();if(params===null)return;btnLoading('btn_excel',true);var iframe=document.getElementById('excel_dl_frame');if(!iframe){iframe=document.createElement('iframe');iframe.id='excel_dl_frame';iframe.style.display='none';document.body.appendChild(iframe);}iframe.src='{{ url("admin/report/patient-wise-service-report/excel") }}?'+params;setTimeout(function(){btnLoading('btn_excel',false);},4000);}
function openMisExcel(){var params=getFilterParams();if(params===null)return;btnLoading('btn_excel',true);var iframe=document.getElementById('excel_dl_frame');if(!iframe){iframe=document.createElement('iframe');iframe.id='excel_dl_frame';iframe.style.display='none';document.body.appendChild(iframe);}iframe.src='{{ url("admin/report/patient-wise-service-report/mis-excel") }}?'+params;setTimeout(function(){btnLoading('btn_excel',false);},4000);}

$(document).ready(function(){
    $('.datepicker').datepicker({format:'dd-mm-yyyy',autoclose:true,todayHighlight:true,orientation:'bottom auto',container:'body'});
    msInit('billing_head','{{ @$post_data["billing_head_ids"] ?? "" }}'.split(',').filter(Boolean));
    msInit('service_head','{{ @$post_data["service_head_ids"] ?? "" }}'.split(',').filter(Boolean));
    msInit('ward',        '{{ @$post_data["ward_ids"]         ?? "" }}'.split(',').filter(Boolean));
    msInit('sub_ward',    '{{ @$post_data["sub_ward_ids"]     ?? "" }}'.split(',').filter(Boolean));
    singleInit('company', '{{ @$post_data["company_id"] ?? "" }}');
    svcInit('{{ @$post_data["service_master_id"] ?? "" }}');
    filterSubWardsByWard();
});
</script>
@endpush