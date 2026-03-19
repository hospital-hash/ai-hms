@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
<div class="page-content">

{{-- ── Header ─────────────────────────────────────────────────────────────── --}}
<div class="row mb-3">
    <div class="col-md-6">
        <h4 class="page-title"><i class="fa fa-file-text-o"></i> Store Gate Pass</h4>
        <ol class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li><a href="#">Store</a></li>
            <li class="active">Gate Pass</li>
        </ol>
    </div>
    <div class="col-md-6 text-right">
        <a href="{{ route('gatepass.create') }}" class="btn btn-success">
            <i class="fa fa-plus"></i> New Gate Pass
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('error') }}
    </div>
@endif

{{-- ── Filter Panel ────────────────────────────────────────────────────────── --}}
<div class="card card-box mb-3">
    <div class="card-head">
        <header>Filter Gate Passes</header>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('gatepass.index') }}">
            <div class="row">
                <div class="col-md-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control"
                           value="{{ request('from_date', date('Y-m-01')) }}">
                </div>
                <div class="col-md-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control"
                           value="{{ request('to_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <option value="OPEN"               {{ request('status')=='OPEN'               ? 'selected':'' }}>Open</option>
                        <option value="OUT"                {{ request('status')=='OUT'                ? 'selected':'' }}>Out</option>
                        <option value="PARTIALLY_RETURNED" {{ request('status')=='PARTIALLY_RETURNED' ? 'selected':'' }}>Partial Return</option>
                        <option value="RETURNED"           {{ request('status')=='RETURNED'           ? 'selected':'' }}>Returned</option>
                        <option value="CANCELLED"          {{ request('status')=='CANCELLED'          ? 'selected':'' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Search (Pass No / Vendor)</label>
                    <input type="text" name="search" class="form-control"
                           value="{{ request('search') }}" placeholder="Search...">
                </div>
                <div class="col-md-1">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── Summary Badges ──────────────────────────────────────────────────────── --}}
<div class="row mb-3">
    <div class="col-md-12">
        <span class="badge badge-warning" style="font-size:13px; padding:6px 12px; margin-right:5px;">
            OUT: {{ \App\Models\StoreGatePass::where('status','OUT')->count() }}
        </span>
        <span class="badge badge-primary" style="font-size:13px; padding:6px 12px; margin-right:5px;">
            Partial Return: {{ \App\Models\StoreGatePass::where('status','PARTIALLY_RETURNED')->count() }}
        </span>
        <span class="badge badge-success" style="font-size:13px; padding:6px 12px; margin-right:5px;">
            Returned: {{ \App\Models\StoreGatePass::where('status','RETURNED')->count() }}
        </span>
        <span class="badge badge-danger" style="font-size:13px; padding:6px 12px;">
            Cancelled: {{ \App\Models\StoreGatePass::where('status','CANCELLED')->count() }}
        </span>
    </div>
</div>

{{-- ── Table ───────────────────────────────────────────────────────────────── --}}
<div class="card card-box">
    <div class="card-body">
        <table class="table table-bordered table-hover table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Pass No</th>
                    <th>Date</th>
                    <th>Vendor / Destination</th>
                    <th>From Store</th>
                    <th>Purpose</th>
                    <th>Items</th>
                    <th>Expected Return</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($passes as $pass)
                <tr>
                    <td>{{ $loop->iteration + ($passes->currentPage()-1) * $passes->perPage() }}</td>
                    <td><strong>{{ $pass->pass_no }}</strong></td>
                    <td>{{ $pass->pass_date->format('d-m-Y') }}</td>
                    <td>{{ $pass->vendor ?? '-' }}</td>
                    <td>{{ $pass->from_store ?? '-' }}</td>
                    <td>{{ $pass->purpose ?? '-' }}</td>
                    <td><span class="badge badge-info">{{ $pass->items->count() }} items</span></td>
                    <td>
                        @if($pass->expected_return_date)
                            <span class="{{ $pass->expected_return_date->isPast() && $pass->status !== 'RETURNED' ? 'text-danger font-weight-bold' : '' }}">
                                {{ $pass->expected_return_date->format('d-m-Y') }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td>{!! $pass->status_badge !!}</td>
                    <td>
                        <a href="{{ route('gatepass.show', $pass->id) }}"
                           class="btn btn-xs btn-info" title="View">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="{{ route('gatepass.print', $pass->id) }}"
                           class="btn btn-xs btn-default" title="Print" target="_blank">
                            <i class="fa fa-print"></i>
                        </a>
                        @if(in_array($pass->status, ['OUT','PARTIALLY_RETURNED']))
                        <a href="{{ route('gatepass.return.form', $pass->id) }}"
                           class="btn btn-xs btn-success" title="Process Return">
                            <i class="fa fa-undo"></i> Return
                        </a>
                        @endif
                        @if(!in_array($pass->status, ['RETURNED','CANCELLED']))
                        <form method="POST" action="{{ route('gatepass.cancel', $pass->id) }}"
                              style="display:inline"
                              onsubmit="return confirm('Cancel this gate pass?')">
                            @csrf
                            <button type="submit" class="btn btn-xs btn-danger" title="Cancel">
                                <i class="fa fa-times"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">No gate passes found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-center">
            {{ $passes->links() }}
        </div>
    </div>
</div>

</div>
</div>

@endsection
