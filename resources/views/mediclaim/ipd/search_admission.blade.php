@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body">
                    <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('ipd/search-ipd-patients')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label for="uhid" class="col-md-2">UHID</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="uhid" id="uhid" value="{{$post_data['uhid']}}"  class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="ipid" class="col-md-2">IPID</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="ipid" value="{{$post_data['ipid']}}" id="ipid" class="form-control">
                                        </div>
                                        <label class="col-lg-7 col-md-7 control-label">	  </label>
                                        <div class="col-lg-1 col-md-1">
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Search</button>
                                          
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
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
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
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
                                            <a href="{{url('ipd/ipd_consultation_receipt/'.$result->id)}}" target="blank" class="btn btn-info m-r-20">
                                                Print
                                            </a>
                                        </td>
                                        
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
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
</div>
@endsection()