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
                                        <label class="col-lg-2 col-md-2 control-label">Company 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="company_id">
                                            <option value="">All</option>
                                            @foreach($page_data['company'] as $company)
                                            <option value="{{@$company->id}}" <?php if(@$post_data['company_id']==@$company->id){echo 'selected';}?> >{{$company->credit_compay}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Billing Head
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="billing_head_id">
                                                <option value="">All</option>
                                                @foreach($page_data['billing_head'] as $billing_head)
                                                <option value="{{@$billing_head->id}}" <?php if(@$post_data['billing_head']==@$billing_head->id){echo 'selected';}?> >{{$billing_head->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Service Head
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="service_head_id">
                                                <option value="">All</option>
                                                @foreach($page_data['service_head'] as $service_head)
                                                <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Service 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="service_master_id">
                                                <option value="">All</option>
                                                @foreach($page_data['service_master'] as $service_master)
                                                <option value="{{@$service_master->sm_code}}" <?php if(@$post_data['service_master_id']==@$service_master->sm_code){echo 'selected';}?> >{{$service_master->service_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Patient Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="patient_type">
                                                <option value="">All</option>
                                                <option value="internal" <?php if(@$post_data['patient_type']=='internal'){echo 'selected';} ?> >Internal</option>
                                                <option value="external"<?php if(@$post_data['patient_type']=='external'){echo 'selected';} ?> >External</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Ward</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="ward_id">
        <option value="">All</option>
        @foreach($page_data['wards'] as $ward)
            <option value="{{ $ward->id }}" 
                {{ @$post_data['ward_id'] == $ward->id ? 'selected' : '' }}>
                {{ $ward->name }}
            </option>
        @endforeach
    </select>
</div>

<label class="col-lg-2 col-md-2 control-label">Bed</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="bed_id">
        <option value="">All</option>
        @foreach($page_data['beds'] as $bed)
            <option value="{{ $bed->id }}" 
                {{ @$post_data['bed_id'] == $bed->id ? 'selected' : '' }}>
                {{ $bed->bed_no }}
            </option>
        @endforeach
    </select>
</div>

                                        <label class="col-lg-2 col-md-2 control-label">	Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="module_type">
                                                <option value="">All</option>
                                                <option value="OPD" <?php if(@$post_data['module_type']=='OPD'){echo 'selected';} ?> >OPD</option>
                                                <option value="IPD" <?php if(@$post_data['module_type']=='IPD'){echo 'selected';} ?> >IPD</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	User
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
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
                                        <label class="col-lg-5 col-md-5 control-label">	  </label>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Report</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                            
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"   id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Date	</th>
                                        <!-- <th nowrap>Transaction For	</th> -->
                                        <th nowrap>UHID	</th>
                                        <th nowrap>ID No </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Age/Gender </th>
                                         <th nowrap> Doctor </th> 
                                        <!-- <th nowrap> Department	 </th> -->
                                        <th nowrap> Service	 </th>
                                        <th nowrap>Ward</th>
                                        <th nowrap>Bed</th>
                                        <th nowrap> Total Qty	 </th>
                                        <th nowrap> Total Amount </th>
                                        <th nowrap> User Name	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_amt = 0; $total_qty = 0; 
                                            foreach($results as $result)
                                            {
                                                $patient = DB::table('patients')->select('first_name','middle_name','last_name','years','gender_id')->where(['patient_code'=>$result['uhid']])->first();

                                                $doctor = DB::table('members')->select('first_name','middle_name','last_name')->where(['member_code'=>$result['doctor_code']])->first();

                                                // $ipd_qry = DB::table('ipd_consultations')->select('ip_id','department_id')->where(['ip_id'=>$result['ipid']])->first();
                                                // $department_id = ($ipd_qry) ? $ipd_qry->department_id : '';

                                                // $opd_qry = DB::table('opd_consultations')->select('op_id','department_id')->where(['op_id'=>$result['opid']])->first();
                                                // $department_id = ($opd_qry) ? $opd_qry->department_id : '';

                                                if($result['opd_service_charge'])
                                                {
                                                    $total_amt += (float) $result['opd_service_charge'];
                                                }
                                                if($result['ipd_service_charge'])
                                                {
                                                    $total_amt += (float) $result['ipd_service_charge'];
                                                }
                                                @$total_qty += (int) $result['qunatity'];
                                                $service_by_id = DB::table('service_masters')->select('id','service_name')->where(['id'=>$result['service_master_id']])->first();

                                                $service_by_code = DB::table('service_masters')->select('sm_code','service_name')->where(['sm_code'=>$result['service_master_id']])->first();

                                                if(@$service_by_id)
                                                {
                                                    $service_name = @$service_by_id->service_name;
                                                }
                                                if(@$service_by_code)
                                                {
                                                    $service_name = $service_by_code->service_name;
                                                }
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{substr($result['created_at'],0,10)}}</td>
                                        <!-- <td nowrap>{{($result['ipid'])?'IPD':'';}}{{($result['opid'])?'OPD':'';}}</td> -->
                                        <td nowrap>{{$result['uhid']}}</td>
                                        <td nowrap>{{$result['ipid'].$result['opid']}}</td>
                                        <td nowrap>{{$patient->first_name.' '.$patient->middle_name.' '.$patient->last_name}}</td>
                                        <td nowrap>
                                            {{$patient->years}} / 
                                            {{get_gender_by_id($patient->gender_id)->name}}
                                        </td>
                                         <td nowrap>Dr. {{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</td> 
                                        <!-- <td nowrap>{{@get_hospital_sub_department_by_id($department_id)->name}}</td> -->
                                        <td nowrap>{{$service_name}}</td>
                                        <td nowrap>{{$result['qunatity']}}</td>
                                        <td nowrap>{{@$result['opd_service_charge'].@$result['ipd_service_charge']}}</td>
                                        <td nowrap>{{$result['user_name'].$result['created_by_name']}}</td>
                                    </tr>
                                    <td nowrap>
    {{ get_ward_by_id($result['ward_id'])->name ?? '-' }}
</td>
<td nowrap>
    {{ get_bed_by_id($result['bed_id'])->bed_no ?? '-' }}
</td>

                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="8"></td>
                                        <td>{{$total_qty}}</td>
                                        <td>{{$total_amt}}</td>
                                        <td></td>
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                                <!-- <tbody> -->
                                    <?php 
                                        // $i=1; 
                                        // if(count($results)>0)
                                        // {
                                        //     $total_amt = 0; $total_qty = 0; 
                                        //     foreach($results as $result)
                                        //     {
                                        //         if($result->transaction_for!='Patient Registration'){
                                        //             $total_amt += $result->service_charge + $result->consultation_fee;
                                                
                                    ?>
                                    <!-- <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{$result->uhid_wpid}}</td>
                                        <td>{{$result->ipid_opid}}</td>
                                        <td>{{$result->title_name.' '.$result->first_name.' '.$result->middle_name.' '.$result->last_name}}</td>
                                        <td>{{$result->age}}/{{$result->gender_name}}</td>
                                        <td>{{$result->doctor_name}}</td>
                                        <td>{{$result->department_name}}</td>
                                        <td>{{$result->service_master_name}}{{$result->consultation_type_name}}</td>
                                        <td>1</td>
                                        <td>
                                            <strong style="float:right;">
                                            <?php if($result->service_charge){?>
                                            {{number_format($result->service_charge,2)}} 
                                            <?php }if($result->consultation_fee){?>
                                            {{number_format($result->consultation_fee,2)}}
                                            <?php }?>
                                            </strong>
                                        </td>
                                        <td>{{$result->created_by_name}}</td>
                                    </tr> -->
                                    <?php //} } ?>
                                    <!-- <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="9"></td>
                                        <td>{{count($results)}}</td>
                                        <td><strong style="float:right;">{{number_format($total_amt,2)}}</strong></td>
                                        <td></td>
                                        
                                    </tr> -->
                                    <?php //}else{?>
                                    <!-- <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr> -->
                                    <?php //}?>
                                <!-- </tbody> -->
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
