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
                                        <label class="col-lg-2 col-md-2 control-label">OPD Type 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            <option value="first">First Consultation</option>
                                            <option value="follow-up">Follow Up Consultation</option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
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
                                        <label class="col-lg-2 col-md-2 control-label">Patient Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="patient_type">
                                                <option value="">All</option>
                                                <option value="internal" <?php if(@$post_data['patient_type']=='internal'){echo 'selected';}?> >Internal</option>
                                                <option value="external" <?php if(@$post_data['patient_type']=='external'){echo 'selected';}?> >External</option>
                                            </select>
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
                                        @include('search_filters.unit')
                                        @include('search_filters.doctors')
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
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
                                        <th nowrap>Department Name		</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                                if($post_data['patient_type'])
                                                {
                                                    $consults = DB::table('opd_consultations')->select('created_by_id','department_id','doctor_id','created_at','first_name','middle_name','last_name','op_id','member_code','age','gender','doctor_id','consultation_id')->where(['department_id'=>$result->department_id,'consultation_type'=>$post_data['patient_type']])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                }
                                                else
                                                {
                                                    $consults = DB::table('opd_consultations')->select('created_by_id','department_id','doctor_id','created_at','first_name','middle_name','last_name','op_id','member_code','age','gender','doctor_id','consultation_id')->where(['department_id'=>$result->department_id])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                }
                                                

                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap><strong>
                                            {{get_hospital_sub_department_by_id($result->department_id)->name}}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <table class="table">
                                                <thead>
                                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                                        <th scope="col">#</th>
                                                        <th scope="col">OP Date	</th>
                                                        <th scope="col">UHID</th>
                                                        <th scope="col">OPID</th>
                                                        <th scope="col">Patient</th>
                                                        <th scope="col">Age/Gender	</th>
                                                        <th scope="col">Doctor</th>
                                                        <th scope="col">OP Type</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        $j=1;
                                                        $male = 0; $male_child = 0; $female=0; $female_child=0;
                                                        $general=0; $special=0; $emergency=0; $followup=0;
                                                        foreach($consults as $consult){
                                                            if(substr($consult->age,0,2)<=12 && $consult->gender==1)
                                                            {
                                                                $male_child++;
                                                            }
                                                            if(substr($consult->age,0,2)<=12 && $consult->gender==2)
                                                            {
                                                                $female_child++;
                                                            }
                                                            if(substr($consult->age,0,2)>=13 && $consult->gender==1)
                                                            {
                                                                $male++;
                                                            }
                                                            if(substr($consult->age,0,2)>=13 && $consult->gender==2)
                                                            {
                                                                $female++;
                                                            }
                                                            if($consult->consultation_id==1)
                                                            {
                                                                $general++;
                                                            }
                                                            if($consult->consultation_id==2)
                                                            {
                                                                $special++;
                                                            }
                                                            if($consult->consultation_id==3)
                                                            {
                                                                $emergency++;
                                                            }
                                                            if($consult->consultation_id==4)
                                                            {
                                                                $followup++;
                                                            }
                                                    ?>
                                                    <tr>
                                                        <th>{{$j++}}</th>
                                                        <td>{{$consult->created_at}}</td>
                                                        <td>{{$consult->member_code}}</td>
                                                        <td>{{$consult->op_id}}</td>
                                                        <td>{{$consult->first_name.' '.$consult->middle_name.' '.$consult->last_name}}</td>
                                                        <td>{{$consult->age.'/ '.get_gender_by_id($consult->gender)->name}}</td>
                                                        <td>Dr. {{
                                                            get_member_by_code($consult->doctor_id)->first_name.' '.
                                                            get_member_by_code($consult->doctor_id)->middle_name.' '.
                                                            get_member_by_code($consult->doctor_id)->last_name
                                                        }}</td>
                                                        <td>{{get_consultation_type($consult->consultation_id)->name}}</td>
                                                    </tr>
                                                    <?php }?>
                                                    <table class="table">
                                                        <thead>
                                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                                <th scope="col"></th>
                                                                <th scope="col">Patient</th>
                                                                <th scope="col">Male</th>
                                                                <th scope="col">Female</th>
                                                                <th scope="col">Male Child	</th>
                                                                <th scope="col">Female Child</th>
                                                                <th scope="col">General</th>
                                                                <th scope="col">Follow-Up</th>
                                                                <th scope="col">Speciality</th>
                                                                <th scope="col">Emergency</th>
                                                                <th scope="col">Walking</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <th scope="row">Total</th>
                                                                <td><strong>{{count($consults)}}</strong></td>
                                                                <td><strong>{{$male}}</strong></td>
                                                                <td><strong>{{$female}}</strong></td>
                                                                <td><strong>{{$male_child}}</strong></td>
                                                                <td><strong>{{$female_child}}</strong></td>
                                                                <td><strong>{{$general}}</strong></td>
                                                                <td><strong>{{$followup}}</strong></td>
                                                                <td><strong>{{$special}}</strong></td>
                                                                <td><strong>{{$emergency}}</strong></td>
                                                                <td><strong>0</strong></td>
                                                            </tr>
                                                        </tbody>
                                                        </table>
                                                </tbody>
                                                </table>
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
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
@endsection()
