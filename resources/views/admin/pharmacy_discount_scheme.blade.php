@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- open form here -->
        <?php if($type=='opd' || $type==''){?>
        
        <form method="post" 
        <?php if($type=='opd'){?>
        action="{{url('admin/'.$id.'/update-'.$type.'-pharmacy-discount/'.$timestamps)}}"
        <?php }else{?>
        action="{{url('admin/store-pharmacy-discount-scheme')}}"
        <?php }?>
        >
            <input type="hidden" name="discount_for" value="opd">
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                <a href="{{url('admin/opd-pharmacy-scheme-discount-list')}}" class="btn btn-info m-r-20">OPD Scheme Discount List</a>
                    <div class="card card-box">
                        <div class="card-body" id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Company</label>
                                            <div class="col-sm-8">
                                                <select name="company_id" id="soc_company_id" class="form-control company_id" required="required">
                                                    
                                                    <option value="">~~ Select Company ~~</option>
                                                    <?php foreach($page_data['company'] as $company){?>
                                                    <option value="<?php echo $company->id;?>" <?php if($page_data['row']->company_id==$company->id){ echo 'selected';}?> ><?php echo $company->credit_compay;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Effective Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="start_date"  id="date" value="<?php if(@$page_data['row']->start_date){echo @$page_data['row']->start_date;}else{echo date('d-m-Y',time());}?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">End Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="end_date"  id="date" value="<?php if(@$page_data['row']->end_date){echo @$page_data['row']->end_date;}else{echo date('d-m-Y',time());}?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Discount for</label>
                                            <div class="col-sm-8">
                                                <input type="checkbox" name="pharmacy_sale" id="pharmacy_sale" <?php if($page_data['row']->discount_for_pharmacy_sale=='true'){ echo 'checked';}?> value="pharmacy_sale"> <label for="pharmacy_sale">Pharmacy Sale</label>  &nbsp;&nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-scrollable">
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Pharmacy </th>
                                            <th> Dsicount Type </th>
                                            <th> Discount </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td><a href="javascript:void()" ><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                            <td>OPD PHARMACY</td>
                                            <td>
                                                <Select name="discount_type" id="discount_type" class="form-control">
                                                    <option value="percent" <?php if($page_data['row']->discount_type=='percent'){ echo "selected";}?>>Percent</option>
                                                    <option value="fixed" <?php if($page_data['row']->discount_type=='fixed'){ echo "selected";}?>>FIxed</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="discount_type_amount" id="discount_type_amount" class="form-control" value="<?php if($page_data['row']->discount_type_amount){ echo $page_data['row']->discount_type_amount;}else{echo 0;}?>" placeholder="0.00">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td colspan="4">
                                                <button type="submit" style="float:right;" class="btn btn-info m-r-20">Submit</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </form>
        <?php } if($type=='ipd' || $type==''){?>
        <form method="post" 
        <?php if($type=='ipd'){?>
        action="{{url('admin/'.$id.'/update-'.$type.'-pharmacy-discount/'.$timestamps)}}"
        <?php }else{?>
        action="{{url('admin/store-pharmacy-discount-scheme')}}"
        <?php }?>
        >
            <input type="hidden" name="discount_for" value="ipd">
            @csrf
            <div class="row">
                <?php error_reporting(0);?>
                <div class="col-md-12 col-sm-12">
                <a href="{{url('admin/ipd-pharmacy-scheme-discount-list')}}" class="btn btn-info m-r-20">IPD Scheme Discount List</a>
                    <div class="card card-box">
                        <div class="card-body" id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Company</label>
                                            <div class="col-sm-8">
                                                <select name="company_id" id="soc_company_id" class="form-control company_id" required="required">
                                                    
                                                    <option value="">~~ Select Company ~~</option>
                                                    <?php foreach($page_data['company'] as $company){?>
                                                    <option <?php if($page_data['row']->company_id==$company->id){ echo 'selected';}?> value="<?php echo $company->id;?>" ><?php echo $company->credit_compay;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Effective Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="start_date"  id="date" value="<?php if(@$page_data['row']->start_date){echo @$page_data['row']->start_date;}else{echo date('d-m-Y',time());}?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">End Date</label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control mdl-textfield__input" name="end_date"  id="date" value="<?php if(@$page_data['row']->end_date){echo @$page_data['row']->end_date;}else{echo date('d-m-Y',time());}?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Ward Master</label>
                                            <div class="col-sm-8">
                                                <select name="ward_master_id" id="ward_master_id" class="form-control ward_master_id" data-url="{{url('admin/get_sub_wards_by_ward_master_id')}}" required="required">
                                                    
                                                    <option value="">~~ Select Ward ~~</option>
                                                    <?php foreach($page_data['wards'] as $ward){?>
                                                    <option value="<?php echo $ward->id;?>" <?php if($page_data['row']->ward_id==$ward->id){ echo 'selected';}?> ><?php echo $ward->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Sub Ward</label>
                                            <div class="col-sm-8">
                                                <select name="sub_ward_id" id="sub_ward_id" class="form-control sub_ward_id" required="required">
                                                    <?php $subWard = DB::table('sub_wards')->where(['id'=>$page_data['row']->sub_ward_id])->first();
                                                    if($page_data['row']->sub_ward_id){
                                                    ?>
                                                    <option value="{{$subWard->id}}">{{$subWard->name}}</option>
                                                    <?php }else {?>
                                                    <option value="">~~ Select Sub Ward ~~</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Discount for</label>
                                            <div class="col-sm-8">
                                                <input type="checkbox" name="issue_to_patient"  value="issue_to_patient" id="issue_to_patient" <?php if($page_data['row']->discount_for_issue_to_patient=='true'){ echo 'checked';}?>>  <label for="issue_to_patient">Issue Patient</label> &nbsp;&nbsp;
                                                <input type="checkbox" name="pharmacy_sale" id="ipd_pharmacy_sale"  value="pharmacy_sale" <?php if($page_data['row']->discount_for_pharmacy_sale=='true'){ echo 'checked';}?> > <label for="ipd_pharmacy_sale">Ph Sale</label>  &nbsp;&nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-scrollable">
                                <table class="table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Pharmacy </th>
                                            <th> Dsicount Type </th>
                                            <th> Discount </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <tr class="odd gradeX">
                                            <td><a href="javascript:void()" ><i class="fa fa-plus" aria-hidden="true"></i></a></td>
                                            <td>IPD PHARMACY</td>
                                            <td>
                                                <Select name="discount_type" id="discount_type" class="form-control">
                                                    <option value="percent" <?php if($page_data['row']->discount_type=='percent'){ echo "selected";}?>>Percent</option>
                                                    <option value="fixed" <?php if($page_data['row']->discount_type=='fixed'){ echo "selected";}?>>FIxed</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="discount_type_amount" id="discount_type_amount" class="form-control" value="<?php if($page_data['row']->discount_type_amount){ echo $page_data['row']->discount_type_amount;}else{echo 0;}?>" placeholder="0.00">
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td colspan="4">
                                                <button type="submit" style="float:right;" class="btn btn-info m-r-20">Submit</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </form>
        <?php }?>
    </div>
</div>
@endsection()