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
                            @if($id && $timestamp)
                            action ="{{url('laboratory/master/'.$id.'/update-sub-group-master/'.$timestamp)}}"
                            @else
                            action="{{url($page_data['store_url'])}}"
                            @endif
                             id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	 Name
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="name" value="<?php echo $page_data['row']->name;?>" required>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo  $page_data['row']->remarks;?>">
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	Order By
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <input type="number" class="form-control" name="order_by" value="<?php echo $page_data['row']->order_id ;?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-9 col-md-9 control-label"> 
                                        </label>
                                        <div class="col-lg-3 col-md-3">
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
                                        <th nowrap> Sub Group Name		</th>
                                        <th nowrap> Order By	 </th>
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
                                        <td>{{$result->order_id}}</td>
                                        <td>{{$result->remarks}}</td>
                                        <td>
                                            <a href="{{url('laboratory/master/'.$result->id.'/delete-sub-group-master/'.$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$result->id.'/edit-sub-group-master/'.$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
