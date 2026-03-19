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
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('admin/transaction/approval/hospital-discount-status')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">OPD Discount Status </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="discount_type" value="opd_discount">
                                            <select class="form-control"  id="opd_discount_status" name="opd_discount_status">
                                                <?php 
                                                    $opd_discount_status = DB::table('admin_discount_permissions')->where('permission_type','OPD')->first();
                                                ?>
                                                <option value='pending' <?php if($opd_discount_status->permission=='pending'){echo 'selected';}?> >Approval</option>
                                                <option value='direct' <?php if($opd_discount_status->permission=='direct'){echo 'selected';}?> >Direct</option>
                                                <option value='reject' <?php if($opd_discount_status->permission=='reject'){echo 'selected';}?> >Reject</option>
                                            </select>
                                        </div>
                                       
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Change</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('admin/transaction/approval/hospital-discount-status')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">IPD Discount Status </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="discount_type" value="ipd_discount">
                                            <select class="form-control"  id="ipd_discount_status" name="ipd_discount_status">
                                                <?php 
                                                    $ipd_discount_status = DB::table('admin_discount_permissions')->where('permission_type','IPD')->first();
                                                ?>
                                                <option value='pending' <?php if($ipd_discount_status->permission=='pending'){echo 'selected';}?> >Approval</option>
                                                <option value='direct' <?php if($ipd_discount_status->permission=='direct'){echo 'selected';}?> >Direct</option>
                                                <option value='reject' <?php if($ipd_discount_status->permission=='reject'){echo 'selected';}?> >Reject</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Change</button>
                                        </div>
                                    </div>
                                    
                                </form>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <form method="post" action="{{url('admin/transaction/approval/hospital-discount-status')}}" enctype='multipart/form-data'>
                                    @csrf
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">HospitalPharmacy Discount </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="discount_type" value="hospital_discount">
                                            <select class="form-control"  id="hospital_discount_status" name="hospital_discount_status">
                                                <?php 
                                                    $hospital_discount_status = DB::table('admin_discount_permissions')->where('permission_type','HospitalPharmacy')->first();
                                                ?>
                                                <option value='pending' <?php if($hospital_discount_status->permission=='pending'){echo 'selected';}?> >Approval</option>
                                                <option value='direct' <?php if($hospital_discount_status->permission=='direct'){echo 'selected';}?> >Direct</option>
                                                <option value='reject' <?php if($hospital_discount_status->permission=='reject'){echo 'selected';}?> >Reject</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Change</button>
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