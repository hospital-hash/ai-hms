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
                                        @include('search_filters.service_head')
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-2 col-md-2 control-label"></label>
                                        <div class="col-lg-3 col-md-3">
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Department	</th>
                                        <th nowrap>OP Patient </th>
                                        <th nowrap> OP Test </th>
                                        <th nowrap> IP Patient </th>
                                        <th nowrap> IP Test	 </th>
                                        <th nowrap> Eme Patient </th>
                                        <th nowrap> Eme Test </th>
                                        <th nowrap> Total Patient	</th>
                                        <th nowrap> Total Test </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($response_data)>0)
                                        {
                                            foreach($response_data as $result)
                                            {
                                             $all_opd += $result['total_opd_patient'];
                                             $all_ipd += $result['total_ipd_patient'];
                                             $all_eme += $result['total_emr_patient'];
                                             $all_opd_services_with_test += $result['total_opd_service_with_test'];
                                             $all_ipd_service_with_test += $result['total_ipd_service_with_test'];
                                             $all_emr_service_with_test += $result['total_emr_service_with_test'];
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td>{{$result['department']}}</td>
                                        <td>{{$result['total_opd_patient']}}</td>
                                        <td>
                                            <?php //echo $result['total_opd_services'];?> 
                                            {{$result['total_opd_service_with_test']}}
                                        </td>
                                        <td>{{$result['total_ipd_patient']}}</td>
                                        <td>
                                            <?php //echo $result['total_ipd_services'];?> 
                                            {{$result['total_ipd_service_with_test']}} 
                                            </td>
                                        <td>{{$result['total_emr_patient']}}</td>
                                        <td>
                                            <?php //echo $result['total_emr_services'];?>
                                            {{$result['total_emr_service_with_test']}}
                                        </td>
                                        <td>{{$result['total_opd_patient'] + $result['total_ipd_patient'] + $result['total_emr_patient']}}</td>
                                        <td>{{$result['total_opd_service_with_test'] + $result['total_ipd_service_with_test'] + $result['total_emr_service_with_test']}}</td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>{{$all_opd}}</strong></td>
                                        <td><strong>{{$all_opd_services_with_test}}</strong></td>
                                        <td><strong>{{$all_ipd}}</strong></td>
                                        <td><strong>{{$all_ipd_service_with_test}}</strong></td>
                                        <td><strong>{{$all_eme}}</strong></td>
                                        <td><strong>{{$all_emr_service_with_test}}</strong></td>
                                        <td><strong>{{$all_opd + $all_ipd + $all_eme}}</strong></td>
                                        <td><strong>{{$all_opd_services_with_test + $all_ipd_service_with_test + $all_emr_service_with_test}}</strong></td>
                                    </tr>
                                    <?php  }else{?>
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
