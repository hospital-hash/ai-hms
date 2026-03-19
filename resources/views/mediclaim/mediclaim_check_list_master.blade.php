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
                            <?php if(@$id){?>
                            action="{{url('mediclaim/master/edit-mediclaim-check-list-master/'.$id)}}"
                            <?php }else{?>
                            action="{{url('mediclaim/master/store-mediclaim-check-list-master')}}" 
                            <?php }?> 
                            autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	 Name
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="name" value="<?php echo @$page_data['row']->name;?>" required>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                    
                                </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                 <div class="table-scrollable" id="sale_print_receipt" style="width:43%;">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> Sr No	 </th>
                                <th nowrap> Name </th>
                                <th nowrap> Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $i=1; 
                                if(count($page_data['list'])>0)
                                {
                                    foreach($page_data['list'] as $result)
                                    {
                            ?>
                            <tr>
                                <td>{{$i++}}</td>
                                <td>{{$result->name}}</td>
                                <td>
                                    <a href="{{url('mediclaim/master/delete-mediclaim-check-list-master/'.$result->id)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                        <i class="fa fa-trash-o "></i>
                                    </a>
                                    <a href="{{url('mediclaim/master/edit-mediclaim-check-list-master/'.$result->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
        <!-- open form here -->
    </div>
</div>

@endsection()
