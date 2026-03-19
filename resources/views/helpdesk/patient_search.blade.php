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
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="department_id">
                                            <option value="">All</option>
                                            @foreach($page_data['department'] as $department)
                                            <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            @endforeach
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	User
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="user_id">
                                                <option value="">All</option>
                                                @foreach($page_data['users'] as $user)
                                                <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Payment Mode
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="payment_mode">
                                                <option value="">All</option>
                                                <option value="cash" <?php if(@$post_data['payment_mode']=='cash'){echo 'selected';}?> >Cash</option>
                                                <option value="cheque" <?php if(@$post_data['payment_mode']=='cheque'){echo 'selected';}?> >Cheque</option>
                                                <option value="online" <?php if(@$post_data['payment_mode']=='online'){echo 'selected';}?> >Online</option>
                                                <option value="transfer" <?php if(@$post_data['payment_mode']=='transfer'){echo 'selected';}?> >Transfer</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Module 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="module_type">
                                                <option value="">All</option>
                                                <option value="UHID" <?php if(@$post_data['module_type']=='UHID'){echo 'selected';}?> >UHID</option>
                                                <option value="OPD" <?php if(@$post_data['module_type']=='OPD'){echo 'selected';}?> >OPD</option>
                                                <option value="IPD" <?php if(@$post_data['module_type']=='IPD'){echo 'selected';}?> >IPD</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
