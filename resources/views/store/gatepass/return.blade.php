@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
<div class="page-content">

<div class="row mb-3">
    <div class="col-md-8">
        <h4 class="page-title">
            <i class="fa fa-undo"></i> Process Return — {{ $pass->pass_no }}
        </h4>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('gatepass.show', $pass->id) }}" class="btn btn-default btn-sm">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card card-box mb-3">
    <div class="card-head"><header>Gate Pass Info</header></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Pass No:</strong> {{ $pass->pass_no }}</div>
            <div class="col-md-3"><strong>Date:</strong> {{ $pass->pass_date->format('d-m-Y') }}</div>
            <div class="col-md-3"><strong>Vendor:</strong> {{ $pass->vendor }}</div>
            <div class="col-md-3"><strong>Status:</strong> {!! $pass->status_badge !!}</div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('gatepass.return.save', $pass->id) }}">
@csrf

<div class="card card-box">
    <div class="card-head" style="background:#27ae60">
        <header style="color:#fff"><i class="fa fa-undo"></i> Enter Returned Quantities</header>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead style="background:#2c3e50;color:#fff;">
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Batch</th>
                    <th>Model</th>
                    <th>Qty Sent</th>
                    <th>Already Returned</th>
                    <th>Pending</th>
                    <th>Return Qty Now</th>
                    <th>Repair Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pass->items as $i => $item)
                @php $pending = $item->qty_sent - $item->qty_returned; @endphp
                <tr class="{{ $pending <= 0 ? 'table-success' : '' }}">
                    <td>{{ $i+1 }}</td>
                    <td><strong>{{ $item->item_name }}</strong></td>
                    <td>{{ $item->batch_no ?? '-' }}</td>
                    <td>{{ $item->model_no ?? '-' }}</td>
                    <td class="text-center">{{ $item->qty_sent }}</td>
                    <td class="text-center text-success">{{ $item->qty_returned }}</td>
                    <td class="text-center">
                        @if($pending > 0)
                            <span class="badge badge-warning">{{ $pending }}</span>
                        @else
                            <span class="badge badge-success">All returned</span>
                        @endif
                    </td>
                    <td>
                        @if($pending > 0)
                            <input type="number" name="return_qty[{{ $item->id }}]"
                                   class="form-control form-control-sm"
                                   min="0" max="{{ $pending }}" value="0">
                        @else
                            <input type="number" value="0" class="form-control form-control-sm" disabled>
                        @endif
                    </td>
                    <td>
                        <select name="repair_status[{{ $item->id }}]" class="form-control form-control-sm">
                            <option value="PENDING"   {{ $item->repair_status=='PENDING'   ? 'selected':'' }}>Pending</option>
                            <option value="REPAIR"    {{ $item->repair_status=='REPAIR'    ? 'selected':'' }}>Repaired</option>
                            <option value="NO_REPAIR" {{ $item->repair_status=='NO_REPAIR' ? 'selected':'' }}>No Repair</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="item_remarks[{{ $item->id }}]"
                               class="form-control form-control-sm"
                               value="{{ $item->item_remarks }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>

<div class="text-center mt-4 mb-4">
    <button type="submit" class="btn btn-success btn-lg">
        <i class="fa fa-check"></i> Save Return
    </button>
    <a href="{{ route('gatepass.show', $pass->id) }}" class="btn btn-default btn-lg ml-2">
        Cancel
    </a>
</div>

</form>

</div>
</div>

@endsection
