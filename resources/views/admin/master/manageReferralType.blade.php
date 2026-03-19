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
                    <div class="card-body">
                        <form method="post" action="<?php if(@$id){?>{{url('admin/master/admin-master/update-referral-type/'.@$id)}}<?php }else{?>{{url('admin/master/admin-master/store-referral-type')}} <?php }?>" enctype='multipart/form-data'>
                        @csrf
                        <div class="row table-padding">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="form-group row">
                                    <label for="horizontalForm"
                                        class="col-sm-3 control-label">Name  </label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="name" name="name"  placeholder="Enter Name" value="{{@$row->name}}" required="required">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div class="form-group">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                        <div class="table-scrollable">
                            <table class="table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Name </th>
                                        <th> Create At </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->name}}</td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('admin/master/admin-master/referral-type-status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{url('admin/master/admin-master/edit-referral-type/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/master/admin-master/delete-referral-type/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
        <!-- open form here -->
        <!-- close form here -->
    </div>
</div>
@endsection()