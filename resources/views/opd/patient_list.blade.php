@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="{{url('opd/manage-patient')}}" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th>  UHID </th>
                                        <th> Email ID </th>
                                        <th> Mobile No. </th>
                                        <!-- <th> Status </th> -->
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->title.' '.$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td>{{@$result->patient_code}}</td>
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <!-- <td>
                                            <a href="{{url('opd/patient-status/'.@$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td> -->
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="#" onClick="return confirm('Sorry you do not have permission to update this patient!')" class="btn btn-info btn-circle add_btn">
                                               Edit
                                            </a>
                                            <!--<a href="{{url('opd/patient-update/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-info btn-circle add_btn">-->
                                            <!--   Edit-->
                                            <!--</a>-->
                                            <!--<a href="{{url('opd/patient-delete/'.@$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">-->
                                            <!--    <i class="fa fa-trash-o "></i>-->
                                            <!--</a>-->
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
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()