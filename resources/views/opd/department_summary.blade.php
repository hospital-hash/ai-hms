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
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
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
                                        <!-- <th nowrap>Male Child	 </th>
                                        <th nowrap>Female Child	 </th> -->
                                        @foreach($page_data['const_type'] as $const_type)
                                        <th nowrap>{{$const_type->name}} </th>
                                        @endforeach
                                        <th nowrap>Total </th>
                                        <th nowrap>Average </th>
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
                                                if($result->department_id){
                                                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                if($post_data['patient_type'])
                                                {
                                                    $male = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>1,'department_id'=>$result->department_id,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $female = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>2,'department_id'=>$result->department_id,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $general = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>1,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $speciality = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>2,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $emergency = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>3,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $follow = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>4,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $teleopd = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>5,'consultation_type'=>$post_data['patient_type']])->get()->toArray();

                                                    $healtcard = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id','consultation_type')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>6,'consultation_type'=>$post_data['patient_type']])->get()->toArray();
                                                }
                                                else
                                                {
                                                    $male = DB::table('opd_consultations')->select('created_at','created_at','department_id')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>1,'department_id'=>$result->department_id])->get()->toArray();

                                                    $female = DB::table('opd_consultations')->select('created_at','created_at','department_id')->whereBetween('created_at',[$from_date,$to_date])->where(['gender'=>2,'department_id'=>$result->department_id])->get()->toArray();

                                                    $general = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>1])->get()->toArray();

                                                    $speciality = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>2])->get()->toArray();

                                                    $emergency = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>3])->get()->toArray();

                                                    $follow = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>4])->get()->toArray();

                                                    $teleopd = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>5])->get()->toArray();

                                                    $healtcard = DB::table('opd_consultations')->select('created_at','created_at','department_id','consultation_id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>6])->get()->toArray();
                                                }

                                                $total_male += count($male);
                                                $total_female += count($female);
                                                $total_general += count($general);
                                                $total_speciality += count($speciality);
                                                $total_emergency += count($emergency);
                                                $total_follow += count($follow);
                                                $total_teleopd += count($teleopd);
                                                $total_healtcard += count($healtcard);
                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap>{{count($male)}}</td>
                                        <td nowrap>{{count($female)}}</td>
                                        @php $count_const_type = 0; @endphp
                                        @foreach($page_data['const_type'] as $const_type)
                                        <?php  
                                            if($post_data['patient_type'])
                                            {
                                                $const_types = DB::table('opd_consultations')->select('id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>$const_type->id,'consultation_type'=>$post_data['patient_type']])->get()->toArray();
                                            }
                                            else
                                            {
                                                $const_types = DB::table('opd_consultations')->select('id')->whereBetween('created_at',[$from_date,$to_date])->where(['department_id'=>$result->department_id,'consultation_id'=>$const_type->id])->get()->toArray();
                                            }
                                            // if($const_type->id==$result->consultation_id)
                                            // {
                                            //     $total_const_type += count($const_types);
                                            // }
                                            $count_const_type += count($const_types);
                                        ?>
                                        <td nowrap>{{count($const_types)}} </td>
                                        @endforeach
                                        <td nowrap>
                                            <?php 
                                                // $department_conslt = count($male) + count($female);
                                                echo $department_conslt = $count_const_type;
                                                // echo count($general).' - '.count($speciality).' - '.count($emergency).' - '.count($follow).' - '.count($teleopd).' - '.count($healtcard);
                                                //$department_total = count($general) + count($speciality) + count($emergency) + count($follow) + count($teleopd) +  count($healtcard);
                                                $total_department_conslt += $department_conslt;
                                                ?>
                                        </td>
                                        <td nowrap>{{round($department_conslt/calculate_number_of_days_between_two_dates($from_date, $to_date))}}</td>
                                    </tr>
                                    <?php } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td>Total</td>
                                        <td>{{@$total_male}}</td>
                                        <td>{{@$total_female}}</td>
                                        <td>{{@$total_general}}</td>
                                        <td>{{@$total_speciality}}</td>
                                        <td>{{@$total_emergency}}</td>
                                        <td>{{@$total_follow}}</td>
                                        <td>{{@$total_teleopd}}</td>
                                        <td>{{@$total_healtcard}}</td>
                                        <td>{{$total_department_conslt}}</td> 
                                        <td>{{round($total_department_conslt/calculate_number_of_days_between_two_dates($from_date, $to_date))}}</td> 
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
