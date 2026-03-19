@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Item Name </th>
                                        <th> Item Code </th>
                                        <th> Batch No </th>
                                        <th> Expiry </th>
                                        <th> Unit </th>
                                        <th> Category </th>
                                        <th> PTR </th>
                                        <th> MRP </th>
                                        <th> Loose Qty </th>
                                        <th> Status </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->item_name}}</td>
                                        <td nowrap="nowrap">{{@$result->item_id}}</td>
                                        <td nowrap="nowrap">{{@$result->batch_no}}</td>
                                        <td nowrap="nowrap">{{@$result->expiry_date}}</td>
                                        <td nowrap="nowrap">{{@$result->unit}}</td>
                                        <td nowrap="nowrap">{{@get_ph_category_master_by_id(@$result->category)->name}}</td>
                                        <td nowrap="nowrap">{{@$result->ptr}}</td>
                                        <td nowrap="nowrap">{{@$result->mrp}}</td>
                                        <td nowrap="nowrap">{{@$result->loose_qty}}</td>
                                        <td nowrap="nowrap">
                                            <form method="post" action="{{url('pharmacy/master/ph-batch-status')}}">
                                            @csrf
                                                <input type="hidden" name="id" value="{{@$result->id}}">
                                                <?php 
                                                    if(@$result->status==1)
                                                    {
                                                        $class = 'label label-sm label-success';
                                                        $class_name = 'Active';
                                                     }
                                                     else
                                                     {
                                                         $class="label label-sm label-danger";
                                                         $class_name = 'Inactive';
                                                     }
                                                ?>
                                                <button type="submit" class="{{$class}}">{{$class_name}}</button>
                                                <!-- <button type="submit" class="btn btn-info m-r-20">Submit</button> -->
                                                
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
       
    </div>
</div>
@endsection()
