@extends('layouts/app')

@section('body_container')
<style>
* {
  box-sizing: border-box;
}

body {
  font: 16px Arial;  
}

/*the container must be positioned relative:*/
.autocomplete {
  position: relative;
  display: inline-block;
}

input {
  border: 1px solid transparent;
  background-color: #f1f1f1;
  padding: 10px;
  font-size: 16px;
}

input[type=text] {
  background-color: #f1f1f1;
  width: 100%;
}

input[type=submit] {
  background-color: DodgerBlue;
  color: #fff;
  cursor: pointer;
}

.autocomplete-items {
  position: absolute;
  border: 1px solid #d4d4d4;
  border-bottom: none;
  border-top: none;
  z-index: 99;
  /*position the autocomplete items to be the same width as the container:*/
  top: 100%;
  left: 0;
  right: 0;
}

.autocomplete-items div {
  padding: 10px;
  cursor: pointer;
  background-color: #fff; 
  border-bottom: 1px solid #d4d4d4; 
}

/*when hovering an item:*/
.autocomplete-items div:hover {
  background-color: #e9e9e9; 
}

/*when navigating through the items using the arrow keys:*/
.autocomplete-active {
  background-color: DodgerBlue !important; 
  color: #ffffff; 
}
</style>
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
                        <form method="post" action="{{url('complain/master/store-user-wright-for-compain-master')}}" autocomplete="off">
                            @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Users </label>
                                        <div class="col-lg-2 col-md-2">
                                            <!-- <select class="form-control" name="user_id"  id="user_id_for_complain_type_master" data-url="{{url('complain/master/get-department-by-user-id')}}" required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{$user->id}}">{{$user->name}}</option>
                                                @endforeach
                                            </select> -->
                                            <!-- <div class="autocomplete" style="width:300px;">
                                                <input id="myInputSearch" type="text" name="myCountry" placeholder="Country">
                                            </div> -->
                                            <input type="text" name="user_name" id="user_name" data-url="{{url('hospital/get_user_list_by_name')}}" data-request_data="{{url('complain/master/get-department-by-user-id')}}" class="form-control user_name" required autocomplete="off">
                                            <input type="hidden" name="user_id" id="user_id" class="form-control user_id" required>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> </label>
                                        <div class="col-lg-2 col-md-2">
                                            <div class="show_users"></div>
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
                                            <th nowrap> Department Name		</th>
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
