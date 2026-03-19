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
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> Antibiotic </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($id && $time_stamp && @$newId)
                            action="{{url('laboratory/master/'.$id.'/update-organism-antibiotic/'.$time_stamp.'/'.$newId)}}"
                            @else
                            action="{{url('laboratory/master/'.$id.'/store-organism-antibiotic/'.$time_stamp)}}" 
                            @endif
                            id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	Name <span class="required"> * </span>
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <select class="form-control searchWithDropDown" name="antibiotic_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['antibiotic'] as $antibiotic)
                                                <option value="{{$antibiotic->id}}" <?php if($page_data['row']->lab_antibiotic_id==$antibiotic->id){?>selected<?php }?>>{{$antibiotic->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label"> Order By
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="order_by_number" class="form-control allow_only_mobile_number" value="{{$page_data['row']->order_by_no}}">
                                        </div>
                                        <div class="col-lg-4 col-md-4">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url('laboratory/master/manage-organism')}}" class="btn btn-default">Back</a>
                                            <a href="javascript:void(0)" style="float:right;" class="btn btn-info m-r-20" data-bs-toggle="modal" data-bs-target="#antibiotic_model">Add New</a>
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
                                        <th nowrap> Sr No </th>
                                        <th nowrap> Organism Name</th>
                                        <th nowrap> Antibiotic Name</th>
                                        <th nowrap> Order No</th>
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
                                        <td>{{$result->lab_organism_name}}</td>
                                        <td>{{$result->lab_antibiotic_name}}</td>
                                        <td>{{$result->order_by_no}}</td>
                                        <td>
                                            <a href="{{url('laboratory/master/'.$id.'/edit-organism-antibiotic/'.$time_stamp.'/'.$result->id)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('laboratory/master/'.$id.'/delete-organism-antibiotic/'.$time_stamp.'/'.$result->id)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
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
        <!-- open model for chief complain -->
        <div class="modal fade" id="antibiotic_model" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="exampleModalLongTitle">Add New Antibiotic</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{url('laboratory/master/'.$id.'/store-antibiotic/'.$time_stamp)}}" method="post" class="submit_form">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-3 col-md-3 control-label" style="margin-top: -6px;">	Method <span class="required"> * </span>
                                </label>
                                <div class="col-lg-9 col-md-9">
                                    Disk <input type="radio" name="method" required value="DISK">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    MIC <input type="radio" name="method" required value="MIC">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    ETEST <input type="radio" name="method" required value="ETEST">&nbsp;&nbsp;&nbsp;&nbsp;
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-md-3 control-label" style="margin-top: -6px;">	Name <span class="required"> * </span>
                                </label>
                                <div class="col-lg-9 col-md-9">
                                    <input type="text" name="name" required  class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="" class="btn btn-secondary" data-dismiss="modal">Close</a>
                        
                    </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close model for chief complain -->
    </div>
</div>

@endsection()
