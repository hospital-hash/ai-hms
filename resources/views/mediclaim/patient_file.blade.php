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
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">UHID</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="uhid"  required />
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly />
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">DOB</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <label class="col-lg-2 col-md-2 control-label">Patient Name</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly />
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Age</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly />
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Gender</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">MRD</button>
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
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
