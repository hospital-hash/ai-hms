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
                            <div class="row">
                                <div class="form-group row">
                                    @include('search_filters.from_date')
                                    @include('search_filters.hospital_sub_departments')
                                    
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-10 col-md-10"></div>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Show</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6" style="border: 1px solid;">
                                    <p style="text-align: center; font-size: 15px;"><strong>New Patient Date Range</strong></p>
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2"></div>
                                        <label for="from_date" class="col-lg-1 col-md-1">From</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="from_date" id="from_date">
                                        </div>
                                        <label for="to_date" class="col-lg-2 col-md-2">To</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="to_date" id="to_date">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Go</button>
                                        </div>
                                        <div class="col-lg-1 col-md-1"></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2"></div>
                                        <label for="male" class="col-lg-1 col-md-1">Male</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <label for="female" class="col-lg-2 col-md-2">Female</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            
                                        </div>
                                        <div class="col-lg-1 col-md-1"></div>
                                    </div>
                                    <p style="text-align: center; font-size: 15px;"><strong>New Patient </strong></p>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">M</p>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">F</p>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">Total</p>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3">Current Available</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            =
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3">Current Available</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            =
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6" style="border: 1px solid;">
                                    <p style="text-align: center; font-size: 15px;"><strong>New Patient Date Range</strong></p>
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2"></div>
                                        <label for="from_date" class="col-lg-1 col-md-1">From</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="from_date" id="from_date">
                                        </div>
                                        <label for="to_date" class="col-lg-2 col-md-2">To</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="to_date" id="to_date">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Go</button>
                                        </div>
                                        <div class="col-lg-1 col-md-1"></div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2"></div>
                                        <label for="male" class="col-lg-1 col-md-1">Male</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <label for="female" class="col-lg-2 col-md-2">Female</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            
                                        </div>
                                        <div class="col-lg-1 col-md-1"></div>
                                    </div>
                                    <p style="text-align: center; font-size: 15px;"><strong>New Patient </strong></p>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">M</p>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">F</p>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <p style="text-align: center;">Total</p>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3">Current Available</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            =
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="male" class="col-lg-3 col-md-3">Current Available</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="male" id="male">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            =
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control mdl-textfield__input" name="female" id="female">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
