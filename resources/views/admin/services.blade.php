@extends('admin/admin_master')
@section('admin_title') Admin Downloads @endsection
@section('admin_container')
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo ucfirst($page_title);?> List</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo ucfirst($page_title);?> List</li>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-head">
                        <header></header>
                        <div class="tools">
                            <a class="fa fa-repeat btn-color box-refresh" href="javascript:;"></a>
                            <a class="t-collapse btn-color fa fa-chevron-down" href="javascript:;"></a>
                            <a class="t-close btn-color fa fa-times" href="javascript:;"></a>
                        </div>
                    </div>
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info add_btn" data-add_data="Add New <?php echo $page_title;?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a class="btn deepPink-bgcolor  btn-outline dropdown-toggle"
                                        data-bs-toggle="dropdown">Tools
                                        <i class="fa fa-angle-down"></i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li>
                                            <a href="javascript:;">
                                                <i class="fa fa-print"></i> Print </a>
                                        </li>
                                        <li>
                                            <a href="javascript:;">
                                                <i class="fa fa-file-pdf-o"></i> Save as PDF </a>
                                        </li>
                                        <li>
                                            <a href="javascript:;">
                                                <i class="fa fa-file-excel-o"></i> Export to Excel </a>
                                        </li>
                                    </ul>
                                </div>
                            </div> -->
                        </div>
                        <?php if($page_title=='downloads'){?>
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th> Title </th>
                                        <th> Message  </th>
                                        <th> File </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; if(count($results)>0){foreach($results as $result){?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->title}}</td>
                                        <td>{{@$result->message}}</td>
                                        <td><a href="{{url('downloads/'.@$result->pdf_img_file)}}" target="blank">View</a>
                                            
                                        </td>
                                        <td>
                                            <a href="{{url('admin/services-status/'.$page_title.'/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('admin/update-services/'.$page_title.'/'.$result->id)}}"" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/delete-services/'.$page_title.'/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <tr><h3>No Data Added Yet!!!</h3></tr>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url('admin/update-services/'.$page_title.'/'.@$id)}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-3 control-label">Title</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Title" value="{{$master->title}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-3 control-label">Message </label>
                                            <div class="col-sm-9">
                                                <textarea  class="form-control" id="message" name="message" placeholder="Message for {{ucfirst($page_title)}}" required="required">{{$master->message}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-3 control-label">PDF File</label>
                                            <div class="col-sm-6">
                                                <input type="file" class="form-control" id="file_image" name="file_image" <?php if(!@$id){?> required="required"<?php }?>>
                                            </div>
                                            <div class="col-sm-3">
                                                <?php if(@$master->pdf_img_file){?> 
                                                    <input type="hidden" value="{{@$master->pdf_img_file}}" name="old_file_image">
                                                    <a target="blank" href="{{url('downloads/'.@$master->pdf_img_file)}}">View</a><?php }?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                                <a href="{{url('admin/services/'.@$page_title)}}" class="btn btn-default">Back</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close form here -->
    </div>
</div>
@endsection()