@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
<div class="page-content">

<div class="row mb-3">
    <div class="col-md-8">
        <h4 class="page-title">
            <i class="fa fa-file-text-o"></i>
            Gate Pass: <strong>{{ $pass->pass_no }}</strong>
            &nbsp;{!! $pass->status_badge !!}
        </h4>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('gatepass.index') }}" class="btn btn-default btn-sm">
            <i class="fa fa-arrow-left"></i> List
        </a>
        <a href="{{ route('gatepass.print', $pass->id) }}" class="btn btn-default btn-sm" target="_blank">
            <i class="fa fa-print"></i> Print
        </a>
        @if(in_array($pass->status, ['OUT','PARTIALLY_RETURNED']))
        <a href="{{ route('gatepass.return.form', $pass->id) }}" class="btn btn-success btn-sm">
            <i class="fa fa-undo"></i> Process Return
        </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

{{-- ── Info Cards ──────────────────────────────────────────────────────────── --}}
<div class="row">
    <div class="col-md-6">
        <div class="card card-box mb-3">
            <div class="card-head"><header>Pass Information</header></div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <tr><th width="40%">Pass No</th>      <td><strong>{{ $pass->pass_no }}</strong></td></tr>
                    <tr><th>Date</th>                     <td>{{ $pass->pass_date->format('d-m-Y') }}</td></tr>
                    <tr><th>Purpose</th>                  <td>{{ $pass->purpose }}</td></tr>
                    <tr><th>Vendor / Destination</th>     <td>{{ $pass->vendor ?? '-' }}</td></tr>
                    <tr><th>From Store</th>               <td>{{ $pass->from_store ?? '-' }}</td></tr>
                    <tr><th>Carrier Name</th>             <td>{{ $pass->carrier_name ?? '-' }}</td></tr>
                    <tr><th>Contact No</th>               <td>{{ $pass->contact_no ?? '-' }}</td></tr>
                    <tr><th>Vehicle No</th>               <td>{{ $pass->vehicle_no ?? '-' }}</td></tr>
                    <tr><th>Expected Return</th>
                        <td>
                            @if($pass->expected_return_date)
                                <span class="{{ $pass->expected_return_date->isPast() && $pass->status !== 'RETURNED' ? 'text-danger font-weight-bold' : '' }}">
                                    {{ $pass->expected_return_date->format('d-m-Y') }}
                                    @if($pass->expected_return_date->isPast() && $pass->status !== 'RETURNED')
                                        <i class="fa fa-exclamation-triangle text-danger"></i> OVERDUE
                                    @endif
                                </span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr><th>Actual Return</th>            <td>{{ $pass->actual_return_date ? $pass->actual_return_date->format('d-m-Y') : '-' }}</td></tr>
                    <tr><th>Status</th>                   <td>{!! $pass->status_badge !!}</td></tr>
                    <tr><th>Remarks</th>                  <td>{{ $pass->remarks ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        {{-- Summary --}}
        <div class="card card-box mb-3">
            <div class="card-head"><header>Summary</header></div>
            <div class="card-body">
                @php
                    $totalItems    = $pass->items->count();
                    $totalQtySent  = $pass->items->sum('qty_sent');
                    $totalReturned = $pass->items->sum('qty_returned');
                    $totalPending  = $totalQtySent - $totalReturned;
                @endphp
                <div class="row text-center">
                    <div class="col-md-4">
                        <div style="background:#3498db;color:#fff;padding:15px;border-radius:6px;">
                            <div style="font-size:28px;font-weight:bold;">{{ $totalItems }}</div>
                            <div>Total Items</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background:#e67e22;color:#fff;padding:15px;border-radius:6px;">
                            <div style="font-size:28px;font-weight:bold;">{{ $totalQtySent }}</div>
                            <div>Qty Sent</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background:{{ $totalPending > 0 ? '#e74c3c' : '#27ae60' }};color:#fff;padding:15px;border-radius:6px;">
                            <div style="font-size:28px;font-weight:bold;">{{ $totalPending }}</div>
                            <div>Qty Pending</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Items Table ──────────────────────────────────────────────────────────── --}}
<div class="card card-box">
    <div class="card-head"><header>Gate Pass Items</header></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background:#2c3e50;color:#fff;">
                <tr>
                    <th>#</th>
                    <th>Item Name</th>
                    <th>Code</th>
                    <th>Batch</th>
                    <th>Model</th>
                    <th>Brand</th>
                    <th>Serial No</th>
                    <th>Qty Sent</th>
                    <th>Qty Returned</th>
                    <th>Pending</th>
                    <th>Repair Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pass->items as $i => $item)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><strong>{{ $item->item_name }}</strong></td>
                    <td>{{ $item->item_code ?? '-' }}</td>
                    <td>{{ $item->batch_no ?? '-' }}</td>
                    <td>{{ $item->model_no ?? '-' }}</td>
                    <td>{{ $item->brand ?? '-' }}</td>
                    <td>{{ $item->serial_no ?? '-' }}</td>
                    <td class="text-center">{{ $item->qty_sent }}</td>
                    <td class="text-center text-success font-weight-bold">{{ $item->qty_returned }}</td>
                    <td class="text-center">
                        @if($item->pending_qty > 0)
                            <span class="badge badge-warning">{{ $item->pending_qty }}</span>
                        @else
                            <span class="badge badge-success">Done</span>
                        @endif
                    </td>
                    <td>
                        @if($item->repair_status === 'REPAIR')
                            <span class="badge badge-danger">For Repair</span>
                        @elseif($item->repair_status === 'NO_REPAIR')
                            <span class="badge badge-secondary">No Repair</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </td>
                    <td>{{ $item->item_remarks ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

</div>
</div>

@endsection
