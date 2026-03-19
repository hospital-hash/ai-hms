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
                            <form method="post" action="{{url('ipd/reports/manual-service-report')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.users')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Status
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="status">
                                                <option value="">All</option>
                                                <option value="0" <?php if(@$post_data['status']=='0'){echo 'selected';} ?> >Pending</option>
                                                <option value="1"<?php if(@$post_data['status']=='1'){echo 'selected';} ?> >Approved</option>
                                                <option value="2"<?php if(@$post_data['status']=='2'){echo 'selected';} ?> >Rejected</option>
                                                <option value="3"<?php if(@$post_data['status']=='cancelled'){echo '3';} ?> >Cancelled</option>
                                            </select>
                                        </div>
                                        {{-- <label class="col-lg-2 col-md-2 control-label">IPID </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ipid"  id="ipid" value="<?php if(@$post_data['ipid']){echo @$post_data['ipid'];}?>">
                                        </div> --}}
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
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> Manual Service Report</strong>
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
                                        <th nowrap> Date/Time	 </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Billing Head	</th>
                                        <th nowrap> Service Head </th>
                                        <th nowrap> Service Name </th>
                                        <th nowrap> Service Code </th>
                                        <th nowrap> Charge	 </th>
                                        <th nowrap> Quantity	 </th>
                                        <th nowrap> Net Charge	 </th>
                                        <th nowrap> Status	 </th>
                                        <th nowrap> User	</th>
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
                                        <td nowrap>{{ $result->manualService->ipdConsultation->member_code }}</td>
                                        <td nowrap>{{ $result->manualService->ipdConsultation->ip_id }}</td>
                                        <td nowrap>{{ $result->created_at }}</td>
                                        <td nowrap>{{ $result->manualService->ipdConsultation->patient_full_name }}</td>
                                        
                                        <td nowrap>{{ $result->billingHead->name }}</td>
                                        <td nowrap>{{ $result->serviceHead->name }}</td>
                                        <td nowrap>{{ $result->service_name }}</td>
                                        <td nowrap>{{ $result->service_code }}</td>
                                        <td nowrap>{{ $result->service_charge }}</td>
                                        <td nowrap>{{ $result->quantity }}</td>
                                        <td nowrap>{{ round($result->service_charge*$result->quantity) }}.00</td>
                                        <td nowrap>
                                             @php
                                                switch($result->status) {
                                                    case 0:
                                                        echo 'Pending';
                                                        break;
                                                    case 1:
                                                        echo 'Approved';
                                                        break;
                                                    case 2:
                                                        echo 'Rejected';
                                                        break;
                                                    case 3:
                                                        echo 'Cancelled';
                                                        break;
                                                    default:
                                                        echo 'Unknown';
                                                        break;
                                                }
                                            @endphp
                                        </td>
                                        <td nowrap>{{ $result->manualService->createdBy->name }}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="14" align="center">No Data Found!</td>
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
