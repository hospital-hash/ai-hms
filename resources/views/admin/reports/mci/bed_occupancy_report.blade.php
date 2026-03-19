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
                                        @include('search_filters.to_date')
                                        @include('search_filters.hospital_sub_departments')
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                   
                                    <!-- <div class="form-group row">
                                        
                                    </div> -->
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        @include('printModule.reportPrintHeader')
                        <?php if($post_data){?>
                        <div class="row">
                            <div class="form-group row">
                                <?php
                                    foreach($post_data as $key => $data){
                                        if($key!='_token' && $data!=''){
                                ?>
                                <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control"  value="{{$data}}" readonly>
                                </div> 
                                    <?php } } ?>
                            </div>
                        </div>
                        <?php }?>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Department	</th>
                                        <th nowrap>Available Beds </th>
                                        <th nowrap> Current Admission </th>
                                        <th nowrap> Today Admission	</th>
                                        <th nowrap> Total	</th>
                                        <th nowrap> Discharge</th>
                                        <th nowrap> Closing Occup.	</th>
                                        <th nowrap> Occup in % </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_beds =0; $total_occupied_bed = 0;
                                            $total_today_admission=0; $total_current_admission =0;
                                            $totalDischarge = 0;
                                            foreach($results as $result)
                                            {
                                                if($result->department_id)
                                                {
                                                $start_day = date("Y-m-d 00:00:00", strtotime($post_data['to_date']));
                                                $end_day = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                $todayData = DB::table('ipd_consultations')
                                                ->join('bed_masters','ipd_consultations.bed_id','=','bed_masters.id')
                                                ->groupBy('bed_masters.department_id')
                                                ->whereBetween('ipd_consultations.created_at',[$start_day,$end_day])
                                                ->where(['ipd_consultations.status'=>1,'bed_masters.department_id'=>$result->department_id])
                                                ->selectRaw('ip_id, count(ipd_consultations.bed_id) as today_ipd_bed')->first();

                                                $currentAdmission = DB::table('ipd_consultations')
                                                ->join('bed_masters','ipd_consultations.bed_id','=','bed_masters.id')
                                                ->groupBy('bed_masters.department_id')
                                                ->where(['ipd_consultations.status'=>1,'bed_masters.department_id'=>$result->department_id])
                                                ->selectRaw('ip_id, count(ipd_consultations.bed_id) as total_current_admission')->first();
                                                
                                                $discharge = DB::table('ipd_consultations')
                                                ->join('bed_masters','ipd_consultations.bed_id','=','bed_masters.id')
                                                ->groupBy('bed_masters.department_id')
                                                ->whereBetween('ipd_consultations.updated_at',[$start_day,$end_day])
                                                ->where(['ipd_consultations.status'=>3,'bed_masters.department_id'=>$result->department_id])
                                                ->selectRaw('ip_id, count(ipd_consultations.bed_id) as total_discharge')->first();
                                        

                                                $beds = DB::table('bed_masters')->where(['department_id'=>$result->department_id])->count('bed_number');
                                                $total_beds += $beds;
                                                $total_today_admission+=$todayData->today_ipd_bed;
                                                $total_current_admission += $currentAdmission->total_current_admission;
                                                $totalDischarge += $discharge->total_discharge;
                                                $closingOccupation = ($currentAdmission->total_current_admission + $todayData->today_ipd_bed) - $discharge->total_discharge;
                                                $totalClosingOccupation += $closingOccupation;
                                                
                                    
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{$beds}}</td>
                                        <td nowrap>{{$currentAdmission->total_current_admission}}</td>
                                        
                                        <td nowrap>{{$todayData->today_ipd_bed}}</td>
                                        <td nowrap>{{$currentAdmission->total_current_admission + $todayData->today_ipd_bed}}</td>
                                        <td nowrap>{{$discharge->total_discharge}}</td>
                                        <td nowrap>{{$closingOccupation}}</td>
                                        <td nowrap>{{number_format(($closingOccupation*100)/$beds,2)}} %</td>
                                    </tr>
                                    <?php } } ?>
                                    <tr>
                                        <td nowrap colspan="2"><strong>Total</strong></td>
                                        <td nowrap><strong>{{$total_beds}}</strong></td>
                                        <td nowrap><strong>{{$total_current_admission}}</strong></td>
                                        <td nowrap><strong>{{$total_today_admission}}</strong></td>
                                        <td nowrap><strong>{{$total_current_admission + $total_today_admission }}</strong></td>
                                        <td nowrap><strong>{{$totalDischarge}}</strong></td>
                                        <td nowrap><strong>{{$totalClosingOccupation}}</strong></td>
                                        <td nowrap><strong>{{number_format(($totalClosingOccupation*100)/$total_beds,2)}} %</strong></td>
                                    </tr>
                                
                                    <?php  }else{?>
                                    <tr>
                                        <td colspan="17" align="center">No Data Found!</td>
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
