@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('admin/transaction/manage-ipd/manage-ipd-admission')}}">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label" for="ipid">IPID</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ipid" id="ipid" value="{{@$post_data['ipid']}}">
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    </div>
                                    <label class="col-lg-4 col-md-4 control-label" for="patient_role"></label>
                                    <div class="col-lg-2 col-md-2">
                                        <a href="{{url('admin/transaction/manage-ipd/back-date-admission')}}" class="btn btn-info m-r-20" style="float:right;">Back Date Entry</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap>#</th>
                                    <th nowrap> Appt. no </th>
                                    <th nowrap>  IPID </th>
                                    <th nowrap> UHID </th>
                                    <th nowrap> Patient Name </th>
                                    <th nowrap> Company </th>
                                    <th nowrap>Department</th>
                                    <th nowrap> Doctor Name </th>
                                    <th nowrap>Ward</th>
                                    <th nowrap>Bed No</th>
                                    <th nowrap> Create At </th>
                                    <!-- <th> Status </th> -->
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; if($result){
                                    $patient = DB::table('patients')->select('patient_code','first_name','middle_name','last_name')->where('patient_code',$result->member_code)->first();
                                    $company = DB::table('tpa_masters')->select('id','credit_compay')->where('id',$result->company_id)->first();
                                    $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
                                    $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
                                    $ward = DB::table('sub_wards')->select('id','name')->where('id',$result->sub_ward_id)->first();
                                    $bed = DB::table('bed_masters')->where(['id'=>$result->bed_id])->first();
                                ?>
                                <tr class="odd gradeX">
                                    <td nowrap>{{@$i++}}</td>
                                    <td nowrap>{{@$result->appointment_number}}</td>
                                    <td nowrap>{{@$result->ip_id}}</td>
                                    <td nowrap>{{@$result->member_code}}</td>
                                    <td nowrap>{{@$patient->first_name.' '.@$patient->middle_name.' '.@$patient->last_name}}</td>
                                    <td nowrap>{{@$company->credit_compay}}</td>
                                    <td nowrap>{{@$dept->name}}</td>
                                    <td nowrap>{{@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name}}</td>
                                    <td nowrap>{{@$ward->name}}</td>
                                    <td nowrap>{{@$bed->bed_number}}</td>
                                    <td nowrap>{{@$result->created_at}}</td>
                                    
                                    <td nowrap>
                                        <a href="{{url('ipd/transaction/'.$result->appointment_number.'/edit-ipd-consultation/'.$result->timestamp)}}" class="btn btn-primary btn-xs">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                    </form>
                                </tr>
                                <?php } else{?>
                                <tr>
                                    <td colspan="12" align="center"><span>No Data Added Yet!!!</span></td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()