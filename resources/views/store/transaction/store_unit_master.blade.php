@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-6 offset-sm-3" align="right">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($timestamps!=null && $id!=null)
                            action="{{url('store/master/'.$id.'/update-store-unit-master/'.$timestamps)}}" 
                            @else
                            action="{{url('store/master/store-store-unit-master')}}"  
                            @endif
                            autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row offset-sm-2">
                                        <label class="col-lg-1 col-md-1 control-label">	 Unit
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="name" value="{{$row->name}}" required>
                                        </div>
                                         <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>       
                                    </div>   
                                </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;" align="center">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Unit Name		</th>
                                        <th nowrap> Status </th>
                                        <th nowrap> Delete </th>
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
                                    <tr align="center">
                                        <td>{{$i++}}</td>
                                        <td>{{$result->name}}</td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/store-unit-master-status/'.$result->timestamp)}}">
                                                @if($result->status==1)
                                                <span class="label label-sm label-success ">Active</span>
                                                @else
                                                <span class="label label-sm label-danger">Inactive</span>
                                                @endif
                                            </a>
                                        </td>
                                         <td>   
                                            <a href="{{url('store/master/'.$result->id.'/delete-store-unit-master',$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('store/master/'.$result->id.'/update-store-unit-master',$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
