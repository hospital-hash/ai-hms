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
                            <form method="post" action="" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-1 col-md-1 control-label">	 Company 
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <select class="form-control" name="comapny_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['company'] as $company)
                                                <option value="{{$company->id}}">{{$company->credit_compay}}</option>
                                                @endforeach()
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">	CheckList
                                        </label>
                                        <div class="col-lg-3 col-md-3">
                                            <select class="form-control" name="check_list_id" multiple required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['list'] as $list)
                                                <option value="{{$list->id}}">{{$list->name}}</option>
                                                @endforeach()
                                            </select>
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
                                        if(count($page_data['mcm'])>0)
                                        {
                                            foreach($page_data['mcm'] as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->name}}</td>
                                        <td>{{$result->order_id}}</td>
                                        <td>{{$result->remarks}}</td>
                                        <td>
                                            <a href="#" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <a href="#" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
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
