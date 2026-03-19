@extends('layouts/app')

@section('body_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        
        @include('return_response_msessage')
        
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body" id="bar-parent5">
                            <form method="post" action="{{ url('ipd/reports/daily-admission-report') }}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.doctors')
                                        @include('search_filters.patient_type')
                                        @include('search_filters.hospital_sub_departments')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.sub_ward')
                                        @include('search_filters.company')
                                        @include('search_filters.gender')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('{{ $page_data['page_title'] . date('d/m/Y : h:i:A') }}')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header">
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;">{{ $page_data['page_title'] ?? '' }}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login') }}/images/United_medicity.png" alt="Logo">
                                </div>
                            </div>
                            
                            <table class="table table-striped table-hover full-width" id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No</th>
                                        <th nowrap>UHID</th>
                                        <th nowrap>IPID</th>
                                        <th nowrap>Date/Time</th>
                                        <th nowrap>Patient</th>
                                        <th nowrap>Company</th>
                                        <th nowrap>Age/Gender</th>
                                        <th nowrap>Address</th>
                                        <th nowrap>Doctor</th>
                                        <th nowrap>Admit Department</th>
                                        <th nowrap>Admit Ward</th>
                                        <th nowrap>Diagnosis</th>
                                        <th nowrap>Unit</th>
                                        <th nowrap>Abha ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($results as $index => $result)
                                        <tr>
                                            <td nowrap>{{ $index + 1 }}</td>
                                            <td nowrap>{{ $result->member_code }}</td>
                                            <td nowrap>{{ $result->ip_id }}</td>
                                            <td nowrap>{{ $result->created_at }}</td>
                                            <td nowrap>
                                            @if ($result->patient->first_name)
                                                {{ $result->patient->first_name ?? '' }} {{ $result->patient->middle_name ?? '' }} {{ $result->patient->last_name ?? '' }}
                                            @else
                                                {{ $result->patient_full_name }}
                                            @endif
                                            </td>
                                            <td nowrap>{{ $result->company->credit_compay ?? '' }}</td>
                                            <td nowrap>{{ $result->age }} / {{ $result->gender->name ?? '' }}</td>
                                            <td nowrap>{{ $result->local_address }}</td>
                                            <td nowrap>Dr. {{ $result->admittedDoctor->first_name ?? '' }} {{ $result->admittedDoctor->middle_name ?? '' }} {{ $result->admittedDoctor->last_name ?? '' }}</td>
                                            <td nowrap>{{ $result->hospitalSubDepartment->name ?? '' }}</td>
                                            <td nowrap>{{ $result->subWard->name ?? '' }}</td>
                                            <td nowrap>{{ $result->provisionalDiagnosis->name ?? '' }}</td>
                                            <td nowrap>{{ $result->doctorUnit->unit_name ?? '' }} </td>
                                            <td nowrap>{{ $result->abha_id }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="14" class="text-center">No Data Found!</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection