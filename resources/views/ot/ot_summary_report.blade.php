@extends('layouts/app')

@section('body_container')
<?php error_reporting(0); ?>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        @include('return_response_msessage')

        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-body" id="bar-parent5">

                            {{-- ============================================================ --}}
                            {{-- FILTER FORM                                                 --}}
                            {{-- ============================================================ --}}
                            <form method="post" action="{{url($page_data['search_url'])}}"
                                  id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.hospital_sub_departments')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-5 col-md-5 control-label">&nbsp;</label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                               onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn"
                                               onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A'); ?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>

                        {{-- ============================================================ --}}
                        {{-- REPORT TABLE                                                --}}
                        {{-- department_name comes directly from grouped query —         --}}
                        {{-- no helper function needed, no extra DB calls.              --}}
                        {{-- ============================================================ --}}
                        <div class="table-scrollable" id="sale_print_receipt"
                             style="width:100%; height:500px; overflow:scroll;">
                            <table class="table table-striped table-hover full-width"
                                   id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size:12px;">
                                        <th nowrap>&nbsp;</th>
                                        <th nowrap>&nbsp;</th>
                                        <th nowrap colspan="4" style="text-align:center;">IPD Major</th>
                                        <th nowrap colspan="4" style="text-align:center;">IPD Minor</th>
                                        <th nowrap colspan="4" style="text-align:center;">OPD Minor</th>
                                        <th nowrap>Minor Total</th>
                                    </tr>
                                    <tr class="theade_tr_style" style="font-size:12px;">
                                        <th nowrap>Sr No</th>
                                        <th nowrap>Department</th>
                                        <th nowrap>EMR</th>
                                        <th nowrap>Cold</th>
                                        <th nowrap>Septic</th>
                                        <th nowrap>Total</th>
                                        <th nowrap>EMR</th>
                                        <th nowrap>Cold</th>
                                        <th nowrap>Septic</th>
                                        <th nowrap>Total</th>
                                        <th nowrap>EMR</th>
                                        <th nowrap>Cold</th>
                                        <th nowrap>Septic</th>
                                        <th nowrap>Total</th>
                                        <th nowrap>MinTotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    $i = 1;
                                    $gt_ipd_maj_emr = 0; $gt_ipd_maj_col = 0;
                                    $gt_ipd_min_emr = 0; $gt_ipd_min_col = 0;
                                    $gt_opd_min_emr = 0; $gt_opd_min_col = 0;
                                    $gt_min_total   = 0;

                                    if(count(@$results) > 0):
                                        foreach(@$results as $row):
                                            $ipd_maj_emr = (int)$row->ipd_major_emr;
                                            $ipd_maj_col = (int)$row->ipd_major_col;
                                            $ipd_min_emr = (int)$row->ipd_minor_emr;
                                            $ipd_min_col = (int)$row->ipd_minor_col;
                                            $opd_min_emr = (int)$row->opd_minor_emr;
                                            $opd_min_col = (int)$row->opd_minor_col;

                                            $ipd_maj_total = $ipd_maj_emr + $ipd_maj_col;
                                            $ipd_min_total = $ipd_min_emr + $ipd_min_col;
                                            $opd_min_total = $opd_min_emr + $opd_min_col;
                                            $min_total     = $ipd_min_total + $opd_min_total;

                                            $gt_ipd_maj_emr += $ipd_maj_emr;
                                            $gt_ipd_maj_col += $ipd_maj_col;
                                            $gt_ipd_min_emr += $ipd_min_emr;
                                            $gt_ipd_min_col += $ipd_min_col;
                                            $gt_opd_min_emr += $opd_min_emr;
                                            $gt_opd_min_col += $opd_min_col;
                                            $gt_min_total   += $min_total;
                                ?>
                                <tr>
                                    <td nowrap>{{$i++}}</td>
                                    {{-- department_name always comes from JOIN — never blank --}}
                                    <td nowrap>{{$row->department_name}}</td>
                                    <td nowrap>{{$ipd_maj_emr}}</td>
                                    <td nowrap>{{$ipd_maj_col}}</td>
                                    <td nowrap>0</td>
                                    <td nowrap><strong>{{$ipd_maj_total}}</strong></td>
                                    <td nowrap>{{$ipd_min_emr}}</td>
                                    <td nowrap>{{$ipd_min_col}}</td>
                                    <td nowrap>0</td>
                                    <td nowrap><strong>{{$ipd_min_total}}</strong></td>
                                    <td nowrap>{{$opd_min_emr}}</td>
                                    <td nowrap>{{$opd_min_col}}</td>
                                    <td nowrap>0</td>
                                    <td nowrap><strong>{{$opd_min_total}}</strong></td>
                                    <td nowrap><strong>{{$min_total}}</strong></td>
                                </tr>
                                <?php
                                        endforeach;
                                ?>
                                {{-- Grand total row --}}
                                <tr style="background:#e9ecef;">
                                    <td></td>
                                    <td><strong>Total</strong></td>
                                    <td><strong>{{$gt_ipd_maj_emr}}</strong></td>
                                    <td><strong>{{$gt_ipd_maj_col}}</strong></td>
                                    <td><strong>0</strong></td>
                                    <td><strong>{{$gt_ipd_maj_emr + $gt_ipd_maj_col}}</strong></td>
                                    <td><strong>{{$gt_ipd_min_emr}}</strong></td>
                                    <td><strong>{{$gt_ipd_min_col}}</strong></td>
                                    <td><strong>0</strong></td>
                                    <td><strong>{{$gt_ipd_min_emr + $gt_ipd_min_col}}</strong></td>
                                    <td><strong>{{$gt_opd_min_emr}}</strong></td>
                                    <td><strong>{{$gt_opd_min_col}}</strong></td>
                                    <td><strong>0</strong></td>
                                    <td><strong>{{$gt_opd_min_emr + $gt_opd_min_col}}</strong></td>
                                    <td><strong>{{$gt_min_total}}</strong></td>
                                </tr>
                                <?php else: ?>
                                <tr>
                                    <td colspan="15" align="center"
                                        style="padding:20px; color:#6c757d; font-style:italic;">
                                        No Data Found! Please select a date range and click Submit.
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

    </div>
</div>
@endsection()