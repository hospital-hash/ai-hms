@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <h4>Export All Excel File</h4>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('mediclaim/master/ipd-package/ipd-package-bulk-export')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">TPA Master </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" required id="tpa_master_id" name="tpa_master_id">
                                            <option value=''>~~ Select One ~~</option>
                                                <?php 
                                                    foreach(get_active_companys() as $company){
                                                ?>
                                                <option value='{{$company->id}}'>{{$company->credit_compay}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Ward Master </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" required id="ward_master_id" name="ward_master_id">
                                                <option value=''>~~ Select One ~~</option>
                                                <?php 
                                                    foreach(get_active_ward_masters() as $ward){
                                                ?>
                                                <option value='{{$ward->id}}'>{{$ward->name}} ({{$ward->id}})</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Export</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <hr>
                            <br><br>
                            <h4>Add New Data with Excel Import <small style="color:red; font-size:12px; float:right;">All Data Will be Deleted as per Company ID & Ward Master ID</small></h4> 
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('mediclaim/master/ipd-packages/bulk-upload-surgical-packages')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">TPA Master With ID</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" id="tpa_master_id" name="tpa_master_id" required>
                                            <option value=''>~~ Select One ~~</option>
                                                <?php 
                                                    foreach(get_active_companys() as $company){
                                                ?>
                                                <option value='{{$company->id}}'>{{$company->credit_compay}} ({{$company->id}})</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Ward Master </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" required id="ward_master_id" name="ward_master_id">
                                                <option value=''>~~ Select One ~~</option>
                                                <?php 
                                                    foreach(get_active_ward_masters() as $ward){
                                                ?>
                                                <option value='{{$ward->id}}'>{{$ward->name}} ({{$ward->id}})</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-1 col-md-1 control-label">Excel File </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="file" name="excel_file" class="form-control" required>
                                        </div>
                                        <div class="col-lg-1 col-md-1">
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Import</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <hr>
                            <br><br>
                            <h4>Update Data with Excel Update</h4>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('mediclaim/master/ipd-packages/bulk-update-surgical-packages')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <div class="col-lg-4 col-md-4"></div>
                                        <label class="col-lg-2 col-md-2 control-label">Select Excel File </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="file" name="excel_file" class="form-control" required>
                                        </div>
                                        <div class="col-lg-2 col-md-2"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20" style="float:right;">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()