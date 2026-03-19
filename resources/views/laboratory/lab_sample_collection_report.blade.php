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
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-lg-2 col-md-2 control-label">
                                <a href="{{url('laboratory/reports/lab-sample-collection-report-group-by-opid-ipid')}}" class="btn btn-info m-r-20">Lab Status Report</a>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.service_head')
                                        <!-- <label class="col-lg-2 col-md-2 control-label">Main Group 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="main_group_id">
                                            <option value="">All</option>
                                            @foreach($page_data['main_group'] as $main_group)
                                            <option value="{{@$main_group->id}}" <?php if(@$post_data['main_group_id']==@$main_group->id){echo 'selected';}?> >{{$main_group->name}}</option>
                                            @endforeach
                                        </select>
                                        </div> -->
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.service_master')
                                        @include('search_filters.hospital_sub_departments')
                                        @include('search_filters.opd_ipd_module')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">InHouse/OutSource 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="source_type">
                                                <option value="">All</option>
                                                <option value="InHouse" <?php if(@$post_data['source_type']=="InHouse"){echo 'selected';}?>>In House</option>
                                                <option value="OutSource" <?php if(@$post_data['source_type']=="OutSource"){echo 'selected';}?>>Out Source</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"></label>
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>ID </th>
                                        <th nowrap> Request No </th>
                                        <th nowrap> Patient	 </th>
                                        <th nowrap> Age/Gender </th>
                                        <th nowrap> Hospital Department </th>
                                        <th nowrap> Lab Department </th>
                                        <th nowrap> Service Name</th>
                                        <th nowrap>Request Date</th>
                                        <th nowrap> Collection Date </th>
                                        <th nowrap> Status</th>
                                        <th nowrap> Type </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{$result->request_id}}</td>
                                        <td nowrap>{{$result->patient_name}}</td>
                                        <td nowrap>{{$result->age}} / {{get_gender_by_id($result->gender)->name}}</td>
                                        <td nowrap>{{$result->department_name}}</td>
                                        <td>{{get_service_head($result->service_head_id)->name}}</td>
                                        <td nowrap>{{$result->service_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td>Collected</td>
                                        <td nowrap>{{$result->sample_source}}</td>
                                    </tr>
                                    <?php } }else{?>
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
