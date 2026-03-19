    <!-- @foreach($rows->NursingCareIpdPharmacyCart as $cart)
    <div style="margin: 10px 10px 26px 10px;">
        {{$rows->ipdConsultation->member_code}}<br>
        {{$rows->ipdConsultation->ip_id}}<br>
        {{$rows->ipdConsultation->patient_full_name}}<br>
        {{$cart->ph_item_name}}<br>
        {{$cart->quantity}}<br>
        {{$cart->dosage}}<br>
</div>

    @endforeach -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @foreach($rows->NursingCareIpdPharmacyCart as $cart)
<div class="card border-0 shadow-sm rounded-3 mb-4" style="max-width: 600px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5 class="mb-1 fw-bold text-primary">Patient Details</h5>
                <p class="mb-0"><strong>Full Name:</strong> {{ $rows->ipdConsultation->patient_full_name }}</p>
                <p class="mb-0"><strong>Member Code:</strong> {{ $rows->ipdConsultation->member_code }}</p>
                <p class="mb-0"><strong>IPD ID:</strong> {{ $rows->ipdConsultation->ip_id }}</p>
            </div>
            <div class="text-end">
                <span class="badge bg-info text-dark">IPD</span>
            </div>
        </div>

        <hr>

        <h6 class="text-secondary fw-semibold mb-3">Pharmacy Details</h6>
        <div class="row">
            <div class="col-sm-6 mb-2">
                <p class="mb-0"><strong>Item:</strong> {{ $cart->ph_item_name }}</p>
            </div>
            <div class="col-sm-3 mb-2">
                <p class="mb-0"><strong>Qty:</strong> {{ $cart->quantity }}</p>
            </div>
            <div class="col-sm-3 mb-2">
                <p class="mb-0"><strong>Dosage:</strong> {{ $cart->dosage }}</p>
            </div>
        </div>
    </div>
</div>
@endforeach -->

<!-- @foreach($rows->NursingCareIpdPharmacyCart as $cart)
<div style="border: 1px solid #000; padding: 10px; margin-bottom: 15px; width: 200px; font-family: Arial, sans-serif; font-size: 10px;">
    <strong>Patient Name:</strong> {{ $rows->ipdConsultation->patient_full_name }}<br>
    <strong>Member Code:</strong> {{ $rows->ipdConsultation->member_code }}<br>
    <strong>IPD ID:</strong> {{ $rows->ipdConsultation->ip_id }}<br>
    <hr style="margin: 8px 0;">
    <strong>Medicine:</strong> {{ $cart->ph_item_name }}<br>
    <strong>Dosage:</strong> {{ $cart->dosage }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    <strong>Quantity:</strong> {{ $cart->quantity }}<br>
</div>
@endforeach -->

@foreach($rows->NursingCareIpdPharmacyCart as $cart)
<div style="width:192px; height:96px; padding:1px; font-family:Arial, sans-serif; font-size:9px; line-height:1.2; box-sizing:border-box; overflow:hidden; page-break-after:always;">
    <strong></strong>{{ $rows->ipdConsultation->ip_id }} / {{ \Illuminate\Support\Str::limit($rows->order_no) }}<br>
    <strong>Pt:</strong> {{ \Illuminate\Support\Str::limit($rows->ipdConsultation->patient_full_name, 20) }}<br>
    <strong>Ward:</strong> {{ $rows->ipdConsultation->subWard->name ?? 'N/A' }} / {{ $rows->ipdConsultation->bed->bed_number ?? 'N/A' }}<br>
    @if($cart->parent_id)
        @php 
            $parentCart = \App\Models\MRD\NursingCareIpdPharmacyCart::find($cart->parent_id);
            $requestDate = \Carbon\Carbon::parse($cart->request_time ?? $parentCart->created_at)->format('d-M H:i');
        @endphp
    <strong>Rq.Med:</strong> {{ \Illuminate\Support\Str::limit($parentCart->ph_item_name, 22) }}<br>
    <!-- <strong>Req Date:</strong> {{ \Carbon\Carbon::parse($cart->request_time ?? $parentCart->created_at)->format('d-M H:i') }}<br> -->
    <strong>Qty:</strong> {{ $parentCart->quantity }} 
    <strong>Dos:</strong> {{ $parentCart->dosage }}<br>
    
    
    @else
    @php $requestDate = \Carbon\Carbon::parse($cart->request_time ?? $cart->created_at)->format('d-M H:i') @endphp
    <strong>Rq.Med:</strong> {{ \Illuminate\Support\Str::limit($cart->ph_item_name, 22) }}<br>
    <!-- <strong>Req Date:</strong> {{ \Carbon\Carbon::parse($cart->request_time ?? $cart->created_at)->format('d-M H:i') }}<br> -->
    <strong>Qty:</strong> {{ $cart->quantity }} 
    <strong>Dos:</strong> {{ $cart->dosage }}<br>
     
     
    @endif
    <strong>Iss.Med:</strong> {{ \Illuminate\Support\Str::limit($cart->ph_item_name, 22) }}<br>
    <strong>Qty:</strong> {{ $cart->issue_quantity }} 
    <strong>Dos:</strong> {{ $cart->dosage }}<br>
    <strong>EXp Date:</strong> {{ $cart->phGrnBatch->expiry_date }}<br>
    <!-- <strong>RDate:</strong> {{ $requestDate }} &nbsp;
    <strong>IDate:</strong> {{ \Carbon\Carbon::parse($cart->issue_time ?? $cart->updated_at)->format('d-M H:i') }} -->
    <br>
</div>
<br>
@endforeach