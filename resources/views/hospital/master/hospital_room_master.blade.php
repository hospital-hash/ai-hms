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
                        <form method="post" <?php if($uuid){?> action="{{url('hospital/master/update-'.$type.'-room-master/'.$uuid)}}" <?php }else{?> action="{{url('hospital/master/store-'.$type.'-room-master')}}" <?php }?> autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <!-- <label class="col-lg-2 col-md-2 control-label">{{$id}} Room Name </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="room_name" class="form-control" value="{{$page_data['row']->room_name}}">
                                        </div> -->
                                        <label class="col-lg-2 col-md-2 control-label">Room Number </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="room_number" class="form-control" value="{{$page_data['row']->room_number}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Floor </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="room_floor" class="form-control" value="{{$page_data['row']->floor}}">
                                        </div>
                                        <?php 
                                            $post_data['department_id'] = $page_data['row']->department_id;
                                            $post_data['service_head_id'] = $page_data['row']->service_head_id;
                                        ?>
                                        <!-- @include('search_filters.hospital_sub_departments') -->
                                        @include('search_filters.service_head')
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label"> </label>
                                        <div class="col-lg-2 col-md-2">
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
                                            <!-- <th nowrap> Room Name		</th> -->
                                            <th nowrap> Room Number		</th>
                                            <th nowrap> Room Floor		</th>
                                            <!-- <th nowrap> Department		</th> -->
                                            <th nowrap> Service Head		</th>
                                            <th nowrap> Action		</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($page_data['results'] as $result){?>
                                        <tr>
                                            <td>{{++$i}}</td>
                                            <!-- <td>{{$result->room_name}}</td> -->
                                            <td>{{$result->room_number}}</td>
                                            <td>{{$result->floor}}</td>
                                            <!-- <td>{{$result->department_name}}</td> -->
                                            <td>{{$result->service_head_name}}</td>
                                            <td>
                                                <a href="{{url('hospital/master/edit-'.$type.'-room-master/'.$result->uid)}}" name="submit" value="assign" class="btn btn-info btn-circle">Edit</a>
                                                <a href="{{url('hospital/master/delete-'.$type.'-room-master/'.$result->uid)}}" name="submit" value="assign" class="btn btn-info btn-circle">Delete</a>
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
