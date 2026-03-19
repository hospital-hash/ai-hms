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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.hospital_sub_departments')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-5 col-md-5 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> 	 </th>
                                        <th nowrap> 	 </th>
                                        <th nowrap colspan="4" style="text-align: center;">IPD Major	</th>
                                        <th nowrap colspan="4" style="text-align: center;">IPD Minor	 </th>
                                        <th nowrap colspan="4" style="text-align: center;">OPD Minor </th>
                                        <th nowrap>Minor Total </th>
                                    </tr>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No 	 </th>
                                        <th nowrap>Department</th>
                                        <th nowrap>EMR	</th>
                                        <th nowrap>Cold	 </th>
                                        <th nowrap>Septic </th>
                                        <th nowrap>Total </th>
                                        <th nowrap>EMR	</th>
                                        <th nowrap>Cold	 </th>
                                        <th nowrap>Septic </th>
                                        <th nowrap>Total </th>
                                        <th nowrap>EMR	</th>
                                        <th nowrap>Cold	 </th>
                                        <th nowrap>Septic </th>
                                        <th nowrap>Total </th>
                                        <th nowrap>MinTotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            $total_ipd_major_emr = 0; $total_ipd_major_col = 0; $total_ipd_miner_emr = 0; $total_ipd_miner_col = 0; 
                                            $total_opd_major_emr = 0; $total_opd_major_col = 0; $total_min_total = 0; 
                                            foreach(@$results as $result)
                                            {
                                                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                $ipd_major_emr = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Emergency','surgery'=>'Major','patient_type'=>'ipd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $ipd_major_col = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Cold','surgery'=>'Major','patient_type'=>'ipd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $ipd_miner_emr = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Emergency','surgery'=>'Minor','patient_type'=>'ipd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $ipd_miner_col = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Cold','surgery'=>'Minor','patient_type'=>'ipd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $opd_miner_emr = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Emergency','surgery'=>'Minor','patient_type'=>'opd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $opd_miner_col = DB::table('ot_charge_posts')->where(['type_of_surgery'=>'Cold','surgery'=>'Minor','patient_type'=>'opd','department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                
                                                $total_ipd_major_emr += count($ipd_major_emr);
                                                $total_ipd_major_col += count($ipd_major_col);
                                                $total_ipd_miner_emr += count($ipd_miner_emr);
                                                $total_ipd_miner_col += count($ipd_miner_col);
                                                $total_opd_major_emr += count($opd_miner_emr);
                                                $total_opd_major_col += count($opd_miner_col);
                                                $min_total = count($opd_miner_emr) + count($opd_miner_col) + count($ipd_miner_emr) + count($ipd_miner_col);
                                                $total_min_total += $min_total;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{count($ipd_major_emr)}}</td>
                                        <td nowrap>{{count($ipd_major_col)}}</td>
                                        <td nowrap>0</td>
                                        <td nowrap>{{count($ipd_major_emr) + count($ipd_major_col)}}</td>
                                        <td nowrap>{{count($ipd_miner_emr)}}</td>
                                        <td nowrap>{{count($ipd_miner_col)}}</td>
                                        <td nowrap>0</td>
                                        <td nowrap>{{count($ipd_miner_emr) + count($ipd_miner_col)}}</td>
                                        <td nowrap>{{count($opd_miner_emr)}}</td>
                                        <td nowrap>{{count($opd_miner_col)}}</td>
                                        <td nowrap>0</td>
                                        <td nowrap>{{count($opd_miner_emr) + count($opd_miner_col)}}</td>
                                        <td nowrap>{{$min_total}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>{{$total_ipd_major_emr}}</strong></td>
                                        <td><strong>{{$total_ipd_major_col}}</strong></td>
                                        <td><strong>0</strong></td>
                                        <td><strong>{{$total_ipd_major_emr + $total_ipd_major_col}}</strong></td>
                                        <td><strong>{{$total_ipd_miner_emr}}</strong></td>
                                        <td><strong>{{$total_ipd_miner_col}}</strong></td>
                                        <td><strong>0</strong></td>
                                        <td><strong>{{$total_ipd_miner_emr + $total_ipd_miner_col}}</strong></td>
                                        <td><strong>{{$total_opd_major_emr}}</strong></td>
                                        <td><strong>{{$total_opd_major_col}}</strong></td>
                                        <td><strong>0</strong></td>
                                        <td><strong>{{$total_opd_major_col + $total_opd_major_emr}}</strong></td>
                                        <td><strong>{{$total_min_total}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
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
