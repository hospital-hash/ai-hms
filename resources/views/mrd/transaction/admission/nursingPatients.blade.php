@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-3 col-md-3">
                                            <!-- <a href="{{url('mrd/transaction/admission/nursing-care')}}" class="btn btn-info m-r-20 print_btn" >Back</a> -->
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap>Patient Name </th>
                                        <th nowrap> Doctor	</th>
                                        <th nowrap> Ward/ Bed	</th>
                                        <th nowrap> Department</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($results as $index => $result)
                                        <tr>
                                            <td nowrap>{{ $index + 1 }}</td>
                                            <td nowrap>{{ $result->member_code }}</td>
                                            <td nowrap>
                                                @if($type=='return')
                                                <a href="{{url('mrd/transaction/admission/nursing-patient-return/'.$result->appointment_number)}}">{{ $result->ip_id }}</a>
                                                @else
                                                <a href="{{url('mrd/transaction/admission/nursing-care/'.$result->appointment_number)}}">{{ $result->ip_id }}</a>
                                                @endif
                                            </td>
                                            <td nowrap>
                                                {{ optional($result->patient)->first_name }} 
                                                {{ optional($result->patient)->middle_name }} 
                                                {{ optional($result->patient)->last_name }}
                                            </td>
                                            <td nowrap>
                                                Dr. {{ optional($result->admittedDoctor)->first_name }} 
                                                {{ optional($result->admittedDoctor)->middle_name }} 
                                                {{ optional($result->admittedDoctor)->last_name }}
                                            </td>
                                            <td nowrap>
                                                {{ optional($result->subWard)->name }} / 
                                                {{ $result->bed->bed_number }}
                                            </td>
                                            <td nowrap>{{ $result->department_name }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="20" class="text-center">No Data Found!</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
