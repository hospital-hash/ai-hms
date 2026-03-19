@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>

        {{-- ======================================================= --}}
        {{-- FLASH MESSAGES                                          --}}
        {{-- ======================================================= --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert"
                 style="border-left:5px solid #28a745;background:#d4edda;color:#155724;padding:14px 18px;margin-bottom:15px;border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <strong><i class="fa fa-check-circle"></i> Success!</strong> {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible" role="alert"
                 style="border-left:5px solid #f0ad4e;background:#fff3cd;color:#856404;padding:14px 18px;margin-bottom:15px;border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <strong><i class="fa fa-exclamation-triangle"></i> Warning!</strong> {{ session('warning') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert"
                 style="border-left:5px solid #dc3545;background:#f8d7da;color:#721c24;padding:14px 18px;margin-bottom:15px;border-radius:4px;">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <strong><i class="fa fa-times-circle"></i> Error!</strong> {{ session('error') }}
            </div>
        @endif
        {{-- ======================================================= --}}

        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>window.open("{{ session('other_url') }}", "_blank");</script>
        @endif

        {{-- ============================================================= --}}
        {{-- BOOKING DETAIL / CHARGE FORM (only when a booking is selected) --}}
        {{-- ============================================================= --}}
        @if($charge_id && $timestamps && isset($results['booking_detail']))
        <form method="post" action="{{url('ot/transaction/'.$charge_id.'/post-ot-charge/'.$timestamps)}}" enctype='multipart/form-data'>
            @csrf

            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body" id="bar-parent10">

                            {{-- Date / time row --}}
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">
                                    <input type="text" class="form-control mdl-textfield__input" name="from_date" id="date"
                                           value="<?php echo @$post_data['from_date'] ? @$post_data['from_date'] : date('d-m-Y',time()); ?>">
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20">Go</a>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date</label>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control" readonly
                                           value="<?php echo @$post_data['from_date'] ? @$post_data['from_date'] : date('d-m-Y',time()); ?>">
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <input type="text" class="form-control" readonly value="<?php echo date('h:i:s',time()); ?>">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">DOA</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control doa" name="doa" id="doa" readonly
                                           value="{{$results['booking_detail']->doa}}" autocomplete="off">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">UHID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->uhid}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->ipid_opid}}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->patient_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Guardian Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="Guardian Name">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age/Gender</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->age_gender}}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->department_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Credit Company</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->company_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->doctor_name}}">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Patient Class</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="patient_class">
                                        <option value="">~~ Select One ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Bed No.</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{$results['booking_detail']->bed_name}}">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- CHARGE SECTION                                                 --}}
            {{-- ============================================================= --}}
            <div class="row service_charge">
                <div class="col-md-12">

                    <div class="form-group row">
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Emr.</label><br>
                            <input type="checkbox" name="emr">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Grade</label>
                            <select class="select_class" id="ot_grade" name="ot_grade">
                                <option value="">~~ Select~~</option>
                                @foreach($results['grades'] as $grade)
                                <option value="{{$grade->id}}">{{$grade->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Type</label>
                            <select class="select_class" id="ot_type" name="ot_type">
                                <option value="">~~ Select One ~~</option>
                                @foreach($results['types'] as $type)
                                <option value="{{$type->id}}">{{$type->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Service Head</label>
                            <input type="text" value="{{@$results['ot_charge']->service_head_name}}" class="form-control" readonly>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Service</label>
                            <input type="text" class="form-control" value="{{@$results['ot_charge']->service_name}}" readonly>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Date <span class="required_asterisk">*</span></label>
                            <input type="text" class="form-control mdl-textfield__input new_date_of_operation"
                                   name="date_of_operation" id="date"
                                   value="<?php echo @$post_data['date_of_operation'] ? @$post_data['date_of_operation'] : date('d-m-Y',time()); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Doctor</label>
                            <input type="text" class="form-control" readonly value="Dr. {{$results['booking_detail']->doctor_name}}">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Charge</label>
                            {{-- ============================================================= --}}
                            {{-- Show SOC charge. If stored charge is 0 fall back to pkg price --}}
                            {{-- ============================================================= --}}
                            @php
                                $displayCharge = (float)($results['booking_detail']->soc_service_charge ?? 0);
                                if ($displayCharge == 0 && $results['booking_detail']->ipd_tpa_pacakage_cart_id) {
                                    $displayCharge = (float)($results['booking_detail']['ipdTpaPackageCart']->package_price ?? 0);
                                }
                                if ($displayCharge == 0) {
                                    $displayCharge = (float)(@$results['ot_charge']->total_amount ?? 0);
                                }
                            @endphp
                            <input type="number" class="form-control" readonly
                                   value="{{ $displayCharge }}"
                                   style="{{ $displayCharge == 0 ? 'border:2px solid #dc3545;background:#fff3cd;color:#856404;font-weight:bold;' : '' }}">
                            @if($displayCharge == 0)
                                <small style="color:#dc3545;font-weight:bold;">
                                    <i class="fa fa-exclamation-triangle"></i> Rate is ₹0
                                </small>
                            @endif
                            {{-- ============================================================= --}}
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>Per(%)</label>
                            <input type="text" name="discount_percent" class="form-control allow_only_mobile_number">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label><br></label>
                            <button type="submit" name="updateCharge" value="1"
                                    class="btn btn-info m-r-20" id="modify_charge_master_for_post_ot">Update</button>
                        </div>
                    </div>

                    <p></p>

                    {{-- ============================================================= --}}
                    {{-- NON-PACKAGE: Service charge breakdown + bifurcation table     --}}
                    {{-- ============================================================= --}}
                    @if($results['booking_detail']->ipd_tpa_pacakage_cart_id == null)
                    <div class="card">
                        <div class="card-body">
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size:12px;">
                                            <th nowrap>Sr No</th>
                                            <th nowrap>Type</th>
                                            <th nowrap>Grade</th>
                                            <th nowrap>Service Head</th>
                                            <th nowrap>Service</th>
                                            <th nowrap>Service Date</th>
                                            <th nowrap>Doctor</th>
                                            <th nowrap>Qty</th>
                                            <th nowrap>Service Charge</th>
                                            <th nowrap>Discount</th>
                                            <th nowrap>Net Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td nowrap>1</td>
                                            <td nowrap>{{$results['booking_detail']->charge_type}}</td>
                                            <td nowrap>
                                                @if($results['booking_detail']->charge_grade == 1) Primary
                                                @elseif($results['booking_detail']->charge_grade == 2) Secondary
                                                @elseif($results['booking_detail']->charge_grade == 3) Tertiary
                                                @endif
                                            </td>
                                            <td nowrap>{{@$results['ot_charge']->service_head_name}}</td>
                                            <td nowrap>{{@$results['ot_charge']->service_name}}</td>
                                            <td nowrap><span class="date_of_operation">{{$results['booking_detail']->date_of_operation}}</span></td>
                                            <td nowrap>Dr. {{$results['booking_detail']->doctor_name}}</td>
                                            <td nowrap>1</td>
                                            @php
                                                $totalAmt    = (float)@$results['ot_charge']->total_amount;
                                                $discPct     = (float)$results['booking_detail']->discount_percent;
                                                $discAmt     = ($totalAmt * $discPct) / 100;
                                                $netAmt      = $totalAmt - $discAmt;
                                            @endphp
                                            <td nowrap>{{ number_format($totalAmt, 2) }}</td>
                                            <td nowrap>{{ number_format($discAmt, 2) }}</td>
                                            <td nowrap>{{ number_format($netAmt, 2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- AUTO-BIFURCATION breakdown (procedure charges at 100%) --}}
                    <p><strong>Breakup</strong></p>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size:12px;">
                                            <th nowrap>Sr No</th>
                                            <th nowrap>Type</th>
                                            <th nowrap>Service Head</th>
                                            <th nowrap>Service</th>
                                            <th nowrap>Service Date</th>
                                            <th nowrap>Doctor</th>
                                            {{-- ============================================================= --}}
                                            {{-- Charge column: auto-calculated at 100% procedure rate        --}}
                                            {{-- ============================================================= --}}
                                            <th nowrap>Charge (Auto 100%)</th>
                                            <th nowrap>Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 1; @endphp
                                        @if(isset($results['ot_charge_cart']) && count($results['ot_charge_cart']) > 0)
                                            @foreach($results['ot_charge_cart'] as $charge_cart)
                                            @php
                                                // Auto-bifurcate at 100%:
                                                // percent → apply to soc_service_charge
                                                // fixed   → use type amount directly
                                                // default → use stored charge amount at 100%
                                                $autoCharge = 0;
                                                if ($charge_cart->ot_service_charge_type == 'percent') {
                                                    $autoCharge = ($displayCharge * (float)$charge_cart->ot_service_charge_type_amount) / 100;
                                                } elseif ($charge_cart->ot_service_charge_type == 'fixed') {
                                                    $autoCharge = (float)$charge_cart->ot_service_charge_type_amount;
                                                } else {
                                                    $autoCharge = (float)$charge_cart->ot_service_charge_amount;
                                                }
                                            @endphp
                                            <tr>
                                                <td nowrap>{{ $i++ }}</td>
                                                <td nowrap>Primary</td>
                                                <td nowrap>{{$charge_cart->ot_service_head_name}}</td>
                                                <td nowrap>{{$charge_cart->ot_service_name}}</td>
                                                <td nowrap><span class="date_of_operation">{{$results['booking_detail']->date_of_operation}}</span></td>
                                                <td nowrap>Dr. {{$results['booking_detail']->doctor_name}}</td>
                                                {{-- Show auto-calculated amount highlighted green --}}
                                                <td nowrap>
                                                    <strong style="color:#155724;">
                                                        ₹{{ number_format($autoCharge, 2) }}
                                                    </strong>
                                                </td>
                                                <td nowrap>1</td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr><td colspan="8" align="center">No breakup data found.</td></tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                    {{-- ============================================================= --}}

                    {{-- ============================================================= --}}
                    {{-- PACKAGE: Show package details only                            --}}
                    {{-- ============================================================= --}}
                    @if($results['booking_detail']->ipd_tpa_pacakage_cart_id)
                    <div class="card">
                        <div class="card-body">
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size:12px;">
                                            <th nowrap>Sr No</th>
                                            <th nowrap>Package Name</th>
                                            {{-- ====================================================== --}}
                                            {{-- Show both package price and SOC for transparency      --}}
                                            {{-- ====================================================== --}}
                                            <th nowrap>Package Price (₹)</th>
                                            <th nowrap>SOC Charge (₹)</th>
                                            <th nowrap>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $pkgPrice = (float)($results['booking_detail']['ipdTpaPackageCart']->package_price ?? 0);
                                            $socCharge = (float)($results['booking_detail']->soc_service_charge ?? 0);
                                            $rateMatch = ($pkgPrice == $socCharge && $pkgPrice > 0);
                                        @endphp
                                        <tr>
                                            <td nowrap>1</td>
                                            <td nowrap>{{$results['booking_detail']['ipdTpaPackageCart']->mediclaim_surgical_package_name}}</td>
                                            <td nowrap>₹{{ number_format($pkgPrice, 2) }}</td>
                                            <td nowrap>₹{{ number_format($socCharge > 0 ? $socCharge : $pkgPrice, 2) }}</td>
                                            {{-- ====================================================== --}}
                                            {{-- Status: auto-resolved — no popup needed              --}}
                                            {{-- ====================================================== --}}
                                            <td nowrap>
                                                @if($pkgPrice == 0)
                                                    <span class="badge" style="background:#dc3545;color:#fff;padding:4px 8px;border-radius:3px;">
                                                        <i class="fa fa-exclamation-triangle"></i> Rate ₹0 — please update
                                                    </span>
                                                @else
                                                    <span class="badge" style="background:#28a745;color:#fff;padding:4px 8px;border-radius:3px;">
                                                        <i class="fa fa-check-circle"></i> Rate OK — Auto bifurcated
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                    {{-- ============================================================= --}}

                    {{-- Save / Reset buttons --}}
                    <div class="row" style="margin-top:15px;">
                        <div class="col-lg-10 col-md-10"></div>
                        <div class="col-lg-2 col-md-2">
                            <a href="{{url('ot/transaction/ot-charge')}}" class="btn btn-info m-r-20" style="float:right;">Reset</a>
                            &nbsp;
                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Save</button>
                        </div>
                    </div>

                </div>
            </div>

        </form>
        @endif
        {{-- ============================================================= --}}

        {{-- ============================================================= --}}
        {{-- BOOKING LIST TABLE                                            --}}
        {{-- ============================================================= --}}
        <div class="card" style="margin-top:20px;">
            <div class="card-body">
                <div class="table-scrollable">
                    <table class="table table-striped table-hover full-width" id="excel_export_data">
                        <thead>
                            <tr class="theade_tr_style" style="font-size:12px;">
                                <th nowrap>Sr No</th>
                                <th nowrap>Schedule No.</th>
                                <th nowrap>UHID</th>
                                <th nowrap>ID</th>
                                <th nowrap>Booking Date</th>
                                <th nowrap>Booking Type</th>
                                <th nowrap>Schedule Date</th>
                                <th nowrap>Start Time</th>
                                <th nowrap>End Time</th>
                                <th nowrap>Approx. Hours</th>
                                <th nowrap>OT No.</th>
                                <th nowrap>Patient</th>
                                {{-- ============================================================= --}}
                                {{-- Replaced "Action" with a split Post / Cancel column          --}}
                                {{-- ============================================================= --}}
                                <th nowrap>Post OT</th>
                                <th nowrap>Cancel</th>
                                {{-- ============================================================= --}}
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i = 1;
                                if(count(@$results['ot_req_booking']) > 0):
                                    foreach(@$results['ot_req_booking'] as $ot_req_booking):
                                        $ward      = '';
                                        $ward_name = '';
                                        if($ot_req_booking->patient_type == 'ipd') {
                                            $ward      = get_sub_ward_by_id(get_ipd_consultation_row_by_ipid($ot_req_booking->ipid_opid)->sub_ward_id)->ward_master_id;
                                            $ward_name = get_ward_master_by_id($ward)->name;
                                        }
                                        if($ot_req_booking->patient_type == 'opd') {
                                            $ward      = 14;
                                            $ward_name = 'OPD';
                                        }

                                        $service_master_id = get_service_master_code($ot_req_booking->service_master_code)->id;
                                        $company    = get_company_by_id($ot_req_booking->company_id);
                                        $companyID  = ($company->dependent == null || $company->dependent == '') ? $ot_req_booking->company_id : $company->dependent;

                                        // ============================================================
                                        // Check if OT charge master exists for this combination
                                        // ============================================================
                                        $ot_charge_row = DB::table('ot_charge_masters')
                                            ->select('id')
                                            ->where([
                                                'company_id'      => $companyID,
                                                'ward_id'         => $ward,
                                                'service_head_id' => $ot_req_booking->service_head_id,
                                                'service_id'      => $ot_req_booking->service_master_code,
                                            ])->first();

                                        // Effective SOC charge (package fallback)
                                        $storedRate = (float)$ot_req_booking->soc_service_charge;
                                        $isPackage  = !empty($ot_req_booking->ipd_tpa_pacakage_cart_id);
                                        $rateOk     = ($ot_charge_row || $isPackage);
                                        // ============================================================
                            ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    <td nowrap>{{$ot_req_booking->schedule_no}}</td>
                                    <td nowrap>{{$ot_req_booking->uhid}}</td>
                                    <td nowrap>
                                        {{-- ============================================================= --}}
                                        {{-- ALWAYS show a direct post link — no popup for any case       --}}
                                        {{-- If ot_charge_master or package exists → direct post link     --}}
                                        {{-- If neither exists → still link but show warning badge        --}}
                                        {{-- ============================================================= --}}
                                        @if($rateOk)
                                            <a href="{{url('ot/transaction/'.$ot_req_booking->id.'/ot-detail/'.$ot_req_booking->time_stamp)}}">
                                                <strong>{{$ot_req_booking->ipid_opid}}</strong>
                                            </a>
                                        @else
                                            <a href="{{url('ot/transaction/'.$ot_req_booking->id.'/ot-detail/'.$ot_req_booking->time_stamp)}}"
                                               title="No OT charge master found — rate may be ₹0. Click to proceed anyway."
                                               style="color:#856404;">
                                                <strong>{{$ot_req_booking->ipid_opid}}</strong>
                                                <span class="badge" style="background:#f0ad4e;color:#fff;font-size:10px;padding:2px 5px;border-radius:3px;margin-left:4px;">
                                                    <i class="fa fa-exclamation-triangle"></i> No Rate
                                                </span>
                                            </a>
                                        @endif
                                        {{-- ============================================================= --}}
                                    </td>
                                    <td nowrap>{{$ot_req_booking->created_at}}</td>
                                    <td nowrap>{{strtoupper($ot_req_booking->patient_type)}}</td>
                                    <td nowrap>{{$ot_req_booking->date_of_operation}}</td>
                                    <td nowrap>{{$ot_req_booking->start_time}}</td>
                                    <td nowrap>{{$ot_req_booking->end_time}}</td>
                                    <td nowrap>{{$ot_req_booking->ot_type_name}}</td>
                                    <td nowrap>{{$ot_req_booking->schedule_no}}</td>
                                    <td nowrap>{{$ot_req_booking->patient_name}}</td>

                                    {{-- Direct POST OT button --}}
                                    <td nowrap>
                                        <a href="{{url('ot/transaction/'.$ot_req_booking->id.'/ot-detail/'.$ot_req_booking->time_stamp)}}"
                                           class="btn btn-info btn-sm m-r-20">
                                            Post OT
                                        </a>
                                    </td>

                                    {{-- Cancel button --}}
                                    <td nowrap>
                                        <a href="javascript:void(0);"
                                           class="btn btn-danger btn-sm m-r-20 cancel_request_booking_id"
                                           data-bs-toggle="modal" data-bs-target="#cancel_request_booking_id"
                                           data-row_id="{{$ot_req_booking->id}}"
                                           data-request_ipid_opid="{{$ot_req_booking->ipid_opid}}">
                                            Cancel
                                        </a>
                                    </td>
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
        {{-- ============================================================= --}}

        {{-- ============================================================= --}}
        {{-- CANCEL REQUEST OT BOOKING MODAL                               --}}
        {{-- (bifercation_model removed — no longer needed)                --}}
        {{-- ============================================================= --}}
        <div class="modal fade" id="cancel_request_booking_id" tabindex="-1" role="dialog"
             aria-labelledby="cancelModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelModalLabel">Request OT Booking Cancellation</h5>
                    </div>
                    <div class="modal-body">
                        <form method="post" action="{{url('ot/transaction/cancel-request-ot-booking')}}">
                            @csrf
                            <div class="form-group">
                                <label class="col-form-label">IPID</label>
                                <input type="text" class="form-control" id="request_ipid_opid"
                                       name="request_ipid_opid" readonly>
                                <input type="hidden" name="request_row_id" id="request_row_id">
                            </div>
                            <div class="form-group">
                                <label class="col-form-label">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" required></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- ============================================================= --}}

    </div>
</div>

<script>
    // =========================================================
    // Auto-dismiss flash messages after 6 seconds
    // =========================================================
    setTimeout(function () {
        document.querySelectorAll('.alert').forEach(function (el) {
            el.style.transition = 'opacity 0.8s ease';
            el.style.opacity    = '0';
            setTimeout(function () { el.remove(); }, 800);
        });
    }, 6000);

    // =========================================================
    // Cancel modal: populate IPID and row ID from data attrs
    // =========================================================
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.cancel_request_booking_id').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('request_ipid_opid').value = this.dataset.request_ipid_opid;
                document.getElementById('request_row_id').value    = this.dataset.row_id;
            });
        });
    });
</script>

@endsection()