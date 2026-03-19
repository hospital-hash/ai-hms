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
                        <form method="post" action="{{url('store/transaction/general/store-consumption-entry')}}" id="save_grn_purchase_cart" autocomplete="off">
                        @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	 Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class store_department_id" 
                                            name="department_id" 
                                            id="store_department_id" 
                                            data-post_url="{{url('store/get-store-department-stock')}}">
                                                <option value="">All</option>
                                                <?php 
                                                    $departments = DB::table('ph_intra_stores')->get();
                                                    foreach($departments as $department){?>
                                                <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="remarks" value="<?php echo @$post_data['remarks'];?>">
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable response_class" id="sale_print_receipt">
                                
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
