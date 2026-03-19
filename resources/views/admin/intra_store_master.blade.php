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
                        <form method="post" 
                        @if(@$id)
                        action="{{url('admin/master/'.$id.'/update-intra-store')}}"
                        @else
                        action="{{url('admin/master/store-intra-store')}}"
                        @endif
                        
                        autocomplete="off">
                            @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-1 col-md-1 control-label">Intra Store </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="intra_store_name"  id="intra_store_name" value="{{$page_data['result_row']->name}}" required>
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">Is Pharmacy </label>
                                    <div class="col-lg-1 col-md-1">
                                        <input type="checkbox" name="is_pharmacy" 
                                        @if($page_data['result_row']->status==1)
                                        checked
                                        @endif
                                        value="1">
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 50.5%">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Intra Store			</th>
                                        <th nowrap> Is Pharmacy	 </th>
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
                                        <td>{{$result->name}}</td>
                                        <td>@if($result->status==1) True @endif</td>
                                        <td>
                                            <a href="{{url('admin/master/'.$result->id.'/update-intra-store')}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="4">No Data Found</td>
                                    </tr>
                                    <?php }?>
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
