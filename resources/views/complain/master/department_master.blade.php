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
                        <form method="post" <?php if($uuid){?> action="{{url('complain/master/update-department-master/'.$uuid)}}" <?php }else{?> action="{{url('complain/master/store-department-master')}}" <?php }?> autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Name </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="type_name" class="form-control" value="{{$page_data['row']->name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Sttatus </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="checkbox" name="status" <?php if($page_data['row']->status==1){ echo "checked";}?> value="1">
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable" id="sale_print_receipt" style="500px; overflow-y: scroll; overflow-x: scroll;">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Name		</th>
                                            <th nowrap> Action		</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($page_data['results'] as $result){?>
                                        <tr>
                                            <td>{{++$i}}</td>
                                            <td>{{$result->name}}</td>
                                            <td>
                                                <a href="{{url('complain/master/edit-department-master/'.$result->uid)}}" name="submit" value="assign" class="btn btn-info btn-circle">Edit</a>
                                                <a href="{{url('complain/master/delete-department-master/'.$result->uid)}}" name="submit" value="assign" class="btn btn-info btn-circle">Delete</a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
