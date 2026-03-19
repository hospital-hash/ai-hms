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
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($id && $timestamp)
                            action="{{url('laboratory/master/'.$id.'/update-group-master/'.$timestamp)}}"
                            @else
                            action="{{url($page_data['store_url'])}}" 
                            @endif
                            id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Service Heads </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="service_head_id"  id="service_head_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['service_head'] as $value)
                                                <option value="{{$value->id}}" @if($page_data['row']->service_head_id==$value->id) selected @endif>{{$value->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Doctor Department </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="hospital_department_id"  id="service_head_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['hospital_departments'] as $hospital_department)
                                                <option value="{{$hospital_department->id}}" @if($page_data['row']->hospital_department_id==$hospital_department->id) selected @endif>{{$hospital_department->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Employee Department </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="employee_department_id"  id="service_head_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['employee_departments'] as $employee_department)
                                                <option value="{{$employee_department->id}}" @if($page_data['row']->employee_department_id==$employee_department->id) selected @endif>{{$employee_department->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Main Group
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="name" value="<?php echo $page_data['row']->name;?>" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo $page_data['row']->remarks;?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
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
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> MainGroupName		</th>
                                        <th nowrap> Procedure	 </th>
                                        <th nowrap> Remarks </th>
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
                                        <td>{{$result->service_head_name}}</td>
                                        <td>{{$result->remarks}}</td>
                                        <td>
                                            <a href="{{url('laboratory/master/'.$result->id.'/delete-group-master/'.$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$result->id.'/edit-group-master/'.$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
