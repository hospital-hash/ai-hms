@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($timestamps!=null && $id!=null)
                             action="{{url('store/master/'.$id.'/update-tax-master/'.$timestamps)}}" 
                             @else
                             action="{{url('store/master/store-tax-master')}}" 
                             @endif
                             autocomplete="off">
                                @csrf
                                <div class="row">
                                     <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info">Tax</a>
                                            <a href="javascript:void(0)" class="btn btn-info">Tax Formula</a>
                                        </div> 
                                    </div><hr>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">  Tax
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <input type="text" class="form-control" name="name" value="<?php echo $row->name;?>" required>
                                        </div> 
                                         <label class="col-lg-2 col-md-2 control-label">  Active
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                              <input type="checkbox" class="" name="status" checked value="1" required>
                                        </div> 
                                         <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                           
                                        </div> 
                                </div>
                                
                                </div>
                            </form>
                        </div>
                         
                                    <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        
                                        <th nowrap> Sr.No      </th>
                                        <th nowrap> Tax     </th>
                                        <th nowrap> Status </th>
                                         <th nowrap> Create At </th>
                                         <th nowrap> Delete    </th>
                                        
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
                                        <td>GST @ {{$result->name}}%</td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/tax-master-status/'.$result->timestamp)}}">
                                                @if($result->status==1)
                                                <span class="label label-sm label-success ">Active</span>
                                                @else
                                                <span class="label label-sm label-danger">Inactive</span>
                                                @endif
                                            </a>
                                        </td>  
                                        <td>{{$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/update-tax-master/'.$result->timestamp)}}" class="btn btn-info m-r-20">Edit</a>
                                            <a href="{{url('store/master/'.$result->id.'/delete-tax-master/'.$result->timestamp)}}" class="btn btn-info m-r-20">Delete</a>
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
