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
                        <?php if(@$post_data){?>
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
                                        <th nowrap>Department	</th>
                                        <!-- <th nowrap>Ward </th>
                                        <th nowrap> Total Beds </th> -->
                                        <!-- <th nowrap> Available Beds </th> -->
                                        <th nowrap> Opening Occup.	 </th>
                                        <th nowrap> Admitted Patient	 </th>
                                        <th nowrap> Total Patient </th>
                                        <th nowrap> Discharge Patient </th>
                                        <th nowrap> Closing Occup. </th>
                                        <th nowrap> Closing Occup. % </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($page_data['response_data'])>0)
                                        {
                                            foreach($page_data['response_data'] as $result)
                                            {
                                                $beds = $result['total_beds'];
                                                $opening_occup = $result['total_count_department'];
                                                $availabe_beds = $result['total_beds'] - $result['total_department_patient'];
                                                $total_patient = $opening_occup + $result['total_admitted_patient'];
                                                $closing_occup = $total_patient - $result['total_discharge_patient'];
                                                if($availabe_beds!=0){ 
                                                    $closing_occup_percent = 0; 
                                                }
                                                else
                                                {
                                                    $closing_occup_percent = 0;
                                                }

                                                $total_beds += $result['total_beds'];
                                                $total_opening_occup += $opening_occup;
                                                $total_available_beds += $availabe_beds;
                                                $total_admitted_patient += $result['total_admitted_patient'];
                                                $total_discharge_patient += $result['total_discharge_patient'];
                                                $total_net_patient += $opening_occup + $total_patient;
                                                $total_closing_occup += $closing_occup;
                                                $total_closing_occup_percent += $closing_occup_percent;

                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result['department_name']}}</td>
                                        <!-- <td nowrap>{{$result['sub_ward_name']}}</td>
                                        <td nowrap>{{$result['total_beds']}}</td> -->
                                        <!-- <td nowrap>{{$availabe_beds}}</td> -->
                                        <td nowrap>{{$opening_occup}}</td>
                                        <td nowrap>{{$result['total_admitted_patient']}}</td>
                                        <td nowrap>{{$total_patient}}</td>
                                        <td nowrap>{{$result['total_discharge_patient']}}</td>
                                        <td nowrap>{{$closing_occup}}</td>
                                        <td nowrap>{{number_format($closing_occup_percent,2)}}%</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td colspan="1"> <strong>Total</strong></td>
                                        <td><strong>{{$total_beds}}</strong></td>
                                        <td><strong>{{$total_opening_occup}}</strong></td>
                                        <td><strong>{{$total_admitted_patient}}</strong></td>
                                        <td><strong>{{$total_net_patient}}</strong></td>
                                        <td><strong>{{$total_discharge_patient}}</strong></td>
                                        
                                        <td><strong>{{$total_closing_occup}}</strong></td>
                                        <td><strong>{{number_format($total_closing_occup_percent,2)}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <?php }?>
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
