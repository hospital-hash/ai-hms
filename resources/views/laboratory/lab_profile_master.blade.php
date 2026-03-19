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
                                    <label class="col-lg-2 col-md-2 control-label">Profile Name </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="name"  id="name"  value="<?php echo $page_data['row']->name;?>" required>
                                    </div>
                                    <label class="col-lg-1 col-md-1 control-label">Service </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="service_head_id"  id="service_head_id" required>
                                            <option value= "">~~ Select One ~~</option>
                                            @foreach($page_data['service_head'] as $value)
                                            <option value="{{$value->id}}" @if($page_data['row']->service_master_id==$value->id) selected @endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-3">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 62.5%">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Profile Name		</th>
                                        <th nowrap> Service Name		</th>
                                        <th nowrap> Action		</th>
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
                                        <td>{{$result->service_master_name}}</td>
                                        <td>
                                            <a href="{{url('laboratory/master/'.$result->id.'/delete-lab-profile-master/'.$result->timestamp)}}"  class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$result->id.'/edit-lab-profile-master/'.$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                        </td>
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
