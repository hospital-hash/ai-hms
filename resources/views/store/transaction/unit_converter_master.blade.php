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
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($timestamps!=null && $id!=null)
                            action="{{url('store/master/'.$id.'/update-unit-converter-master/'.$timestamps)}}" 
                            @else
                            action="{{url('store/master/store-unit-convert-master')}}"  
                            @endif
                            autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	 Unit
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                             <select class="select_class" required name="store_unit_id" >
                                             <option value="">~~Select One~~</option>
                                             @foreach(@$page_data['unit_masters'] as $unit_master)
                                             <option value="{{$unit_master->id}}"
                                             @if($row->store_unit_id==$unit_master->id) selected @endif
                                             >{{$unit_master->name}}</option>
                                             @endforeach()
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	Converter Unit
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <select class="select_class" required name="store_convert_unit_id" >
                                             <option value="">~~Select One~~</option>
                                             @foreach(@$page_data['unit_masters'] as $unit_master)
                                             <option value="{{$unit_master->id}}"
                                             @if($row->store_convert_unit_id==$unit_master->id) selected @endif
                                             >{{$unit_master->name}}</option>
                                             @endforeach()
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	Value
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="value" value="<?php echo $row->value;?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-1 col-md-1 offset-sm-11" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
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
                                        <th nowrap> Unit		</th>
                                        <th nowrap> Convert Unit	 </th>
                                        <th nowrap> Value </th>
                                        <th nowrap> Edit </th>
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
                                        <td>{{$result->store_unit_name}}</td>
                                        <td>{{$result->store_convert_unit_name}}</td>
                                        <td>{{$result->value}}</td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/update-unit-converter-master',$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
