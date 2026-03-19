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
                        <form method="post" action="{{url($page_data['store_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                            @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Users </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="user_id"  id="user_id" required>
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['users'] as $user)
                                            <option value="{{$user->id}}" @if($page_data['row']->users_id==$user->id) selected @endif>{{$user->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 44%">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th><input type="checkbox"></th>
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> MainGroupName		</th>
                                        <th nowrap> Procedure	 </th>
                                        <th nowrap> Remarks </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td><input type="checkbox" name="main_group_id[]" value="{{$result->id}}"></td>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->name}}</td>
                                        <td>{{$result->service_head_name}}</td>
                                        <td>{{$result->remarks}}</td>
                                        <!-- <td>
                                            <a href="{{url('laboratory/master/'.$result->id.'/delete-lab-right-master/'.$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$result->id.'/edit-lab-right-master/'.$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            </td> -->
                                    </tr>
                                    <?php } }?>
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
