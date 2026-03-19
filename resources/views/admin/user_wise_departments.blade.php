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
                        <form method="post" action="{{url('admin/transaction/store-user-wise-departments')}}" autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Users </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select 
                                            class="form-control" 
                                            name="user_id"  
                                            id="user_id_for_departments" 
                                            data-url="{{url('admin/transaction/get_user_department_by_user_id')}}"
                                            required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{$user->id}}">{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 42%; height: 500px; overflow-y: scroll; overflow-x: scroll;">
                                <table class="table table-striped table-hover full-width" id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th><input type="checkbox"></th>
                                            <th nowrap> Sr No	 </th>
                                            <th nowrap> Store Name		</th>
                                        </tr>
                                    </thead>
                                    <tbody class="response_class">
                                        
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
