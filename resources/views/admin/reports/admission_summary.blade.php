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
                                        @include('search_filters.patient_type')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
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
                                        <th nowrap>Department	</th>
                                        <th nowrap>Male	 </th>
                                        <th nowrap>Female </th>
                                        <th nowrap>Male Child	 </th>
                                        <th nowrap>Female Child	 </th>
                                        <th nowrap>Total </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            $total_male = 0; $total_female = 0; $total_const_type = 0; $total_department_conslt=0;
                                            $total_general=0; $total_speciality =0; $total_emergency=0; $total_follow=0; $total_teleopd = 0; $total_healtcard = 0;
                                            foreach(@$results as $result)
                                            {

                                                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                $male = DB::table('ipd_consultations')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>1,'department_id'=>$result->department_id])->get()->toArray();
                                                $female = DB::table('ipd_consultations')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>2,'department_id'=>$result->department_id])->get()->toArray();

                                               $total_male += ($result->department_id=='11') ? 0 : count($male);
                                                $total_female += ($result->department_id=='11') ? 0 : count($female);
                                                
                                                $total_male_child += ($result->department_id=='11') ? count($male) : 0;
                                                $total_female_child += ($result->department_id=='11') ? count($female) : 0;
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{($result->department_id=='11') ? 0 : count($male)}}</td>
                                        <td nowrap>{{($result->department_id=='11') ? 0 : count($female)}}</td>
                                        <td nowrap>{{($result->department_id=='11') ? count($male) : 0}}</td>
                                        <td nowrap>{{($result->department_id=='11') ? count($female) : 0}}</td>
                                        <td nowrap>{{count($female) + count($male)}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td>Total</td>
                                        <td>{{@$total_male}}</td>
                                        <td>{{@$total_female}}</td>
                                        <td>{{$total_male_child}}</td>
                                        <td>{{$total_female_child}}</td>
                                        <td>{{$total_male+$total_female + $total_male_child + $total_female_child}}</td>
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
