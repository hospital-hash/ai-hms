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
                        <div class="table-scrollable" id="sale_print_receipt">
                            <a href="{{url('store/master/store-vendor-master')}}" class="btn btn-info m-r-20">Add Vendor</a><br>
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Vendor Code	</th>
                                        <th nowrap> Vendor</th>
                                        <th nowrap> Address</th>
                                        <th nowrap> Contact</th>
                                        <th nowrap> Mobile No</th>
                                        <th nowrap> Email</th>
                                        <th nowrap>Status</th>
                                        <th nowrap> Action </th>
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
                                        <td>{{$i++}}</td>
                                        <td>{{$result->code}}</td>
                                        <td>{{$result->name}}</td>
                                        <td>{{$result->address}}</td>
                                        <td>{{$result->phone_no}}</td>
                                        <td>{{$result->mobile_no}}</td>
                                        <td>{{$result->email}}</td>
                                        <td>
                                            <!-- <a href="{{url('store/master/'.$result->id.'/store-item-status/'.$result->timestamp)}}"> -->
                                                @if($result->status==1)
                                                <span class="label label-sm label-success ">Active</span>
                                                @else
                                                <span class="label label-sm label-danger">Inactive</span>
                                                @endif
                                            <!-- </a> -->
                                        </td>     
                                        
                                        <td>
                                            <!-- <a href="{{url('store/master/'.$result->id.'/update-store-item-master',$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs"> -->
                                                <i class="fa fa-pencil"></i>
                                            <!-- </a> -->
                                            <!-- <a href="{{url('store/master/'.$result->id.'/delete-store-item-master',$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')"> -->
                                                <i class="fa fa-trash-o "></i>
                                            <!-- </a> -->
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="8" align="center">No Item Added Yet!!!</td>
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
    </div>
</div>

@endsection()
