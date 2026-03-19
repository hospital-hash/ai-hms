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
                    <div class="card-body" id="bar-parent5">
                        <form method="post" action="{{url($page_data['store_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">	 Test
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="test_name"  id="test_name" >
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['test'] as $test)
                                            <option value="{{$test->test_name}}">{{$test->test_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">	Operator
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="operator_sign"  id="operator_sign">
                                            <option value="">~~ Select One ~~</option>
                                            @foreach($page_data['operator'] as $operator)
                                            <option value="{{$operator->sign}}">{{$operator->sign}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">	Value
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="formula_value" id="formula_value">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">	
                                    </label>
                                    <div class="col-lg-6 col-md-6">
                                        <textarea name="formula_name" id="formula_name" class="form-control" readonly=""></textarea>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label"> 
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <button type="reset" class="btn btn-default">reset</button>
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
                                    <th nowrap> Formula Name		</th>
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
                                    <td>{{$result->formula_name}}</td>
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
        <!-- open form here -->
    </div>
</div>

@endsection()
