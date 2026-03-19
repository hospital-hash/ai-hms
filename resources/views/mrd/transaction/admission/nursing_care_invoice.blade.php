@extends('layouts/invoice_master')
@section('title', "Nursing Patient Note")
@section('body_container')
@section('headerTitle', 'Nursing Patient Note')

    <?php 
    
    error_reporting(0);
    ?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>        
           
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->ipdConsultation->member_code}}</td>
                <td width="25%">ID</td>
                <td width="25%">: {{$result->ipdConsultation->ip_id}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{ 
                    get_patient_by_patient_code($result->ipdConsultation->member_code)->title.' '.
                    get_patient_by_patient_code($result->ipdConsultation->member_code)->first_name.' '.
                    get_patient_by_patient_code($result->ipdConsultation->member_code)->middle_name.' '.
                    get_patient_by_patient_code($result->ipdConsultation->member_code)->last_name
                }}</td>
                <td width="25%">Age /Gender</td>
                <td width="25%">: 
                    {{
                        get_patient_by_patient_code($result->ipdConsultation->member_code)->age
                    }}/
                    {{
                        get_gender_by_id(get_patient_by_patient_code($result->ipdConsultation->member_code)->gender_id)->name
                    }}
                </td>
            </tr>
            <tr>
                <td width="25%">Consulting Doctor</td>
                <td width="25%">: 
                   Dr. {{ implode(' ', array_filter([
                        $result->ipdConsultation?->admittedDoctor?->first_name,
                        $result->ipdConsultation?->admittedDoctor?->middle_name,
                        $result->ipdConsultation?->admittedDoctor?->last_name
                    ])) }}
                </td>
                <td width="25%">Department</td>
                <td width="25%">: {{$result->ipdConsultation->department_name}}</td>
            </tr>
            <tr>
                <td width="25%">Date Of Admission</td>
                <td width="25%">: {{$result->ipdConsultation->created_at}}</td>
            </tr>
        </tbody>
    </table>
@if($page_data['vitals'])
<h3>Patient Vitals</h3>
<table class="table" style="width:100%; border:1px solid #000000;">
    <thead>
        <tr>
            <th>BP</th>
            <th>Pulse</th>
            <th>Temperature</th>
            <th>Weight</th>
            <th>Sugar</th>
            <th>Time</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td align="center">{{ $result->bp }}</td>
            <td align="center">{{ $result->pulse }}</td>
            <td align="center">{{ $result->temperature }}</td>
            <td align="center">{{ $result->weight }}</td>
            <td align="center">{{ $result->sugar }}</td>
            <td align="center">{{ $result->created_at->format('H:i:s') }}</td>
        </tr>
    </tbody>
</table>
@endif

@if($page_data['pharmacy'])
<h3>Medicine List</h3>
<table class="table" style="width:100%; border:1px solid #000000;">
    <thead>
        <tr>
            <th>Item Name</th>
            <th>Dosage</th>
            <th>Dosage</th>
            <th>Quantity</th>
            <th>Remarks</th>
            <th>Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($page_data['pharmacy']->NursingCareIpdPharmacyCart as $pharmacy)
            @if($pharmacy->source=='nursing')
            <tr>
                <td align="center">{{ $pharmacy->phItemMaster->name }}</td>
                <td align="center">{{ $pharmacy->dosage }}</td>
                <td align="center">{{ $pharmacy->days }}</td>
                <td align="center">{{ $pharmacy->quantity }}</td>
                <td align="center">{{ $pharmacy->remarks }}</td>
                <td align="center">{{ $pharmacy->created_at->format('H:i:s') }}</td>
            </tr>
            @endif
        @endforeach
    </tbody>
</table>
@endif
@endsection()