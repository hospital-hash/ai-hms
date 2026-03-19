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
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] as $department)
                                            <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Service Head</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control service_head_id" name="service_head_id">
                                                <option value="">All</option>
                                                <?php 
                                                    if(@$post_data['billing_head_id'] != null)
                                                    {
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'billing_head_id'=>@$post_data['billing_head_id']])->get();
                                                    }
                                                    else
                                                    {
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'link_services'=>2])->get();
                                                    }
                                                    foreach($service_heads as $service_head){?>
                                                <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        @include('search_filters.service_master')
                                        <label class="col-lg-2 col-md-2 control-label">	Patient Type 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="patient_module">
                                                <option value="">All</option>
                                                <option value="OPD" <?php if(@$post_data['patient_module']=='OPD'){echo 'selected';}?> >OPD</option>
                                                <option value="IPD" <?php if(@$post_data['patient_module']=='IPD'){echo 'selected';}?> >IPD</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-6 col-md-6 control-label">	  </label>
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
                        <div class="table-scrollable" id="sale_print_receipt" >
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Request Date		</th>
                                        <th nowrap>Reporting Date	 </th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> Module ID	 </th>
                                        <th nowrap> Request No.		 </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> Guardian </th>
                                        <th nowrap> Age/Gender		</th>
                                        <th nowrap> Address</th>
                                        <th nowrap> Service Name</th>
                                        <th nowrap> Department Name </th>
                                        <th nowrap> Unit </th>
                                        <th nowrap> Doctor Name	</th>
                                        <th nowrap> Action	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $patient = DB::table('patients')->select('patient_code','guardian_name','days','no_of_month_or_year','month_year','gender_id','local_address')->where(['patient_code'=>$result->uhid])->first();
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->updated_at}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid_opid}}</td>
                                        <td nowrap>{{$result->request_id}}</td>
                                        <td nowrap>{{$result->patient_name}}</td>
                                        <td nowrap>{{$patient->guardian_name}}</td>
                                        <td nowrap>
                                            {{
                                                $patient->days.' Days '.
                                                $patient->no_of_month_or_year.' '.
                                                $patient->month_year.'/ '.
                                                get_gender_by_id($patient->gender_id)->name
                                            }}
                                        </td>
                                        <td nowrap>{{$patient->local_address}}</td>
                                        <td nowrap>{{$result->service_name}}</td>
                                        <td nowrap>{{$result->department_name}}</td>
                                        <td nowrap>-</td>
                                        <td nowrap>{{$result->authorized_doctor_name}}</td>
                                        <td nowrap>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_auth_report" data-service_order_id="{{$result->service_order_id}}" data-request_id="{{str_replace('/','_',$result->request_id)}}" data-order_id="{{$result->order_id}}"  data-reporting_id="{{$result->reporting_id}}" >Print</a>
                                        </td>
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
