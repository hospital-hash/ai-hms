@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <!-- <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol> -->
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <form method="post" action="{{url('hr-payroll/employee/doctor/store-doctor-features')}}" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body ">
                            <div class="row table-padding">
                                <div class="col-md-6 col-sm-6 col-xs-6">
                                    <div class="btn-group">
                                        <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-6">
                                    <div class="btn-group pull-right">
                                        <a href="{{url('hr-payroll/employee/doctor-master')}}" id="addRow"
                                            class="btn btn-info btn-circle" >
                                        << Back 
                                        </a>&nbsp;
                                        <button type="submit" class="btn btn-info m-r-20 btn-circle">Submit</button>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Code </th>
                                            <th> Name </th>
                                            <th>  Salary </th>
                                            <th> Incentive % </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; if(count($results)>0){foreach($results as $result){
                                        ?>
                                        <tr class="odd gradeX">
                                            <td>{{@$i++}}</td>
                                            <td>{{@$result->member_code}}</td>
                                            <td>{{@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                            <td>
                                                <input type="hidden" name="doctor_id[]" value="{{$result->id}}">
                                                <input type="text" name="salary[]" class="form-control allow_only_mobile_number" value="{{$result->current_salary}}" style="width:50%">
                                            </td>
                                            <td>
                                                <input type="text" name="incentive[]" class="form-control allow_only_mobile_number" value="{{$result->incentive_percent}}" style="width:50%">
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
                    </form>
                </div>
            </div>
        </div>
        <?php }?>
    </div>
</div>
@endsection()