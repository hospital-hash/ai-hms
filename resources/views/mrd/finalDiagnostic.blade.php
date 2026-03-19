@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <form method="post" action="<?php if(@$id){?>{{url('mrd/master/update-flnal-diagnostic/'.$id)}}<?php }else{?>{{url('mrd/master/store-flnal-diagnostic')}}<?php }?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Type <span class="required_asterisk">*</span> 
                                            <a href="javascript:void();" data-bs-toggle="modal" data-bs-target="#diagnostic_type">
                                                <i class="fa fa-plus plus_icon" aria-hidden="true"></i>
                                            </a>
                                         </label>
                                        <div class="col-sm-7">
                                            <select class="form-control" id="diagno_type_id" name="diagno_type_id" required="required">
                                                <option value="">~~ Select One~~</option>
                                                @foreach($page_data['diagnoType'] as $diagnoType)
                                                <option value="{{$diagnoType->id}}">{{$diagnoType->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label"> Code <span class="required_asterisk">*</span>   </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" id="code" name="code" value="{{@$row->code}}" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-5 control-label">Diagnostic Name <span class="required_asterisk">*</span> </label>
                                        <div class="col-sm-7">
                                            <input type="text" class="form-control" id="name" name="name" value="{{@$row->name}}" required="required">
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <div class="form-group row">
                                        <label for="horizontalForm" class="col-sm-12 control-label">Status &nbsp; <input type="checkbox" <?php if($row->status==1){echo "checked";}?>   value="1" name="status"></label>
                                    </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <div class="form-group row">
                                        <div class="col-sm-10 control-label">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> Diagnostic Type </th>
                                        <th nowrap> Code </th>
                                        <th nowrap> Diagnostic Name </th>
                                        <th nowrap> Status </th>
                                        <th nowrap> Create At </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $key => $result){
                                        $rows = DB::table('roles')->where(['status'=>1,'id'=>$result->service_role_id])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$results->firstItem() + $key}}</td>
                                        <td nowrap>
                                            <?php if($result->ipd_diagnostic_type_id){?>
                                            {{@substr($result->ipd_diagnostic_type_name,0,40)}}
                                            <?php }?>
                                        </td>
                                        <td nowrap>{{@$result->code}}</td>
                                        <td nowrap>{{@substr($result->name,0,40)}}</td>
                                        <td nowrap>
                                            <!-- <a href="{{url('mrd/ward-master/status/'.$result->id)}}"> -->
                                            <a href="javascript:void(0)">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td nowrap>{{substr(@$result->created_at,0,10)}}</td>
                                        <td nowrap>
                                            <a href="{{url('/mrd/master/edit-flnal-diagnostic/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('/mrd/master/delete-flnal-diagnostic/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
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
        {{ $results->links() }}
    </div>
    <!-- open model for diagnostic type form -->
    <div class="modal fade" id="diagnostic_type" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Diagnostic Type</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('mrd/master/store-diagnosis-type')}}" method="post" id="form_sample_1" class="form-horizontal submit_form">
                    @csrf
                    <div class="modal-body">
                        <div class="form-body">
                            <div class="form-group row">
                                <label class="control-label col-md-2"> Name<span class="required"> * </span>
                                </label>
                                <div class="col-md-9">
                                    <input type="text" name="name" required  class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close model for diagnostic type form -->
</div>
@endsection()