@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  '';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><a href="{{url('admin/doctor-charge-master')}}"><?php echo @$page_data['page_title'];?></a> </li>
                    <li class="active previous_btn"> > Designation wise Doctor Charge</li>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- open form here -->
        <form method="post" action="{{url('admin/store-doctor-designation-charge-master')}}">
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Designation</label>
                                            <div class="col-sm-8">
                                                <select class="form-control" id="designation_id" name="designation_id" required>
                                                    <?php 
                                                        $designations = DB::table('designation_masters')->where('status',1)->get();
                                                        foreach($designations as $designation){
                                                    ?>
                                                    <option value="{{$designation->id}}" <?php if(@$row->designation_id==$designation->id){echo 'selected';}?> >{{$designation->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Last Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="date" value="<?php if(@$post_data['effective_date']){echo @$post_data['effective_date'];}else{echo date('d-m-Y',time());}?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">OPD Type</label>
                                            <div class="col-sm-8">
                                                <select class="form-control" id="consultation_type_id" name="consultation_type_id" required>
                                                    <?php 
                                                        $doc_consultations = DB::table('consultation_types')->where('status',1)->get();
                                                        foreach($doc_consultations as $doc_consultation){
                                                    ?>
                                                    <option value="{{$doc_consultation->id}}" <?php if(@$row->designation_id==$doc_consultation->id){echo 'selected';}?> >{{$doc_consultation->name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group">
                                            <div class="offset-md-3 col-md-9">
                                                <button type="submit" class="btn btn-info m-r-20">Save</button>
                                                <a href="{{url('admin/doctor-charge-master')}}" class="btn btn-default">Back</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- close form here -->
            <div class="row btn_list">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            
                            <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                                <table class="table table-striped table-hover full-width">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th nowrap> Company Name	 </th>
                                            <th> OPD Consult: Fee/ Dist. Type/ Dist. Amt</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; if(count($results)>0){foreach($results as $result){
                                        ?>
                                        <tr>
                                            <td>{{$i++}} <input type="checkbox" name="company_id[]" value="{{$result->id}}"> </td>
                                            <td nowrap> <?php echo ucfirst($result->credit_compay);?></td>
                                            
                                            <td>

                                                <div class="row">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group row">
                                                            <div class="col-sm-4">
                                                                <input type="text" name="consultation_fee_{{$result->id}}" placeholder="fee" value="0" class="form-control allow_only_mobile_number"/>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <select name="discount_type_{{$result->id}}" class="select_class">
                                                                <option value="percent">Percent</option>
                                                                <option value="fixed">Fixed</option>
                                                            </select>
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <input type="text" class="form-control allow_only_mobile_number" 
                                                                name="discount_amt_{{$result->id}}" placeholder="discount_amt" value="0"  />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } }else{?>
                                        <tr>
                                            <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        <?php }?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row pagination" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection()