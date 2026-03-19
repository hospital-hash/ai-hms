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
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="{{url('tpa-bulk-upload-export')}}" id="addRow"
                                        class="btn btn-info btn-circle" >
                                        Bulk Upload <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                    </a>&nbsp;
                                    <a href="javascript:void(0)" class="btn btn-info btn-circle print_btn" onClick="print_function('sale_print_receipt')">Print</a>&nbsp;
                                    <a href="javascript:void(0)" class="btn btn-info btn-circle" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>&nbsp;

                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>

                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"
                            id="excel_export_data" >
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Type </th>
                                        <th> Company name  </th>
                                        <th> Address </th>
                                        <th> Person </th>
                                        <th> Email </th>
                                        <th> Phone</th>
                                        <th> Mobile </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $type = DB::table('tpa_types')->where('id',@$result->type)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$type->name}}</td>
                                        <td nowrap>{{@$result->credit_compay}}</td>
                                        <td nowrap>{{@$result->address}}</td>
                                        <td nowrap>{{@$result->contact_person}}</td>
                                        <td nowrap>{{@$result->email_id}}</td>
                                        <td nowrap>{{@$result->phone_no}}</td>
                                        <td nowrap>{{@$result->mobile_no}}</td>
                                        <td nowrap>
                                            <a href="{{url('admin/tpa-master/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td nowrap>{{@$result->created_at}}</td>
                                        <td nowrap>
                                            <a href="{{url('admin/tpa-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/tpa-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            <!-- <a href="{{url('marketing/master/company-wise-commission/'.$result->id)}}" title="Marketing Company WIse Commission" class="btn btn-primary btn-xs">
                                                Marketing
                                            </a>
                                            <a href="{{url('incentive/master/company-incentive/'.$result->id)}}" title="Incentive Company WIse Incentive" class="btn btn-primary btn-xs">
                                                Incentive
                                            </a> -->
                                            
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
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url('admin/tpa-master/update/'.@$id)}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <h4 class="mb-4 font-weight-bold text-primary">Company Information</h4>
                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-2 control-label">Type</label>
                                        <div class="col-sm-8">
                                            <?php 
                                                $tpa_types = DB::table('tpa_types')->where(['status'=>1])->get();
                                                foreach($tpa_types as $tpa_type){
                                            ?>
                                            <input type="radio" required="required" name="tpa_type_id" id="tpa_type_id" value="<?php echo $tpa_type->id;?>" <?php if(@$row->type==$tpa_type->id){echo "checked";}?> >
                                            {{$tpa_type->name}} &nbsp;&nbsp;
                                            <?php }?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="credit_company" >Credit Company  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="credit_company" name="credit_company"  placeholder="Enter Credit Company" value="{{@$row->credit_compay}}" required="required">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="contact_person">Contact Person</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text"  class="form-control" id="contact_person" name="contact_person" placeholder="Contact Person" required="required" value="{{$row->contact_person}}" />
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="mobile">Mobile</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="number" class="form-control" id="mobile" name="mobile" placeholder="Company Mobile Number" required="required"  value="{{$row->mobile_no}}" />              
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="phone" >Phone  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="number"  class="form-control" id="phone" name="phone" placeholder="Enter Phone Number" value="{{$row->phone_no}}" />
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="email_id">Email</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text"  class="form-control" id="email_id" name="email_id" placeholder="Enter Email ID" required="required" value="{{$row->email_id}}"/>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="fax">Fax</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text"  class="form-control" id="fax" name="fax" placeholder="Company Fax" value="{{@$row->fax_number}}"></input>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="dependent">Dependent</label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="dependent" class="form-control">
                                        <option value="">~~ Select Dependent ~~</option>
                                        <?php 
                                            $companys = DB::table('tpa_masters')->whereIn('status',[0,1])->orderBy('id','DESC')->get();
                                            foreach($companys as $company){?>
                                        <option value="<?php echo $company->id;?>" <?php if($row->dependent==$company->id){ echo 'selected';} ?> ><?php echo $company->credit_compay;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="address">Address</label>
                                <div class="col-lg-6 col-md-6">
                                    <input type="text"  class="form-control" id="address" name="address" placeholder="Company Address" required="required" value="{{$row->address}}" />
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="country_id" >Country  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select name="country_id" class="form-control select_country">
                                        <?php $countries = DB::table('countries')->get();?>
                                        <option value="">~~ Select Country ~~</option>
                                        <?php foreach($countries as $country){?>
                                        <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="state_id">State</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_state" name="state_id" id="state-dropdown">
                                    <?php 
                                        $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                        if($state_qry){
                                    ?>
                                        <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                        <?php }else{?>
                                        <option value="">~~ Select State ~~</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="city_id">City</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control select_city" name="city_id" id="city-dropdown">
                                        <?php 
                                        $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                        if($city_qry){
                                        ?>
                                        <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                        <?php }else{?>
                                        <option value="">~~ Select City ~~</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-lg-2 col-md-2 control-label" for="fax">GST Number</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text"  class="form-control" id="gst_no" name="gst_no" value="{{@$row->gst_no}}"></input>
                                </div>
                            </div>
                            <div class="row">
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group row">
                                        <label for="discharge_on_due_amt" class="col-sm-2 control-label">Discharge on Due Amt </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->discharge_on_due_amt=='true'){ echo 'checked';}?> name="discharge_on_due_amt" id="discharge_on_due_amt" value="true">
                                        </div>
                                        <label for="opd_consultation" class="col-sm-2 control-label">Opd Consultation </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_consultation=='true'){ echo 'checked';}?> name="opd_consultation" id="opd_consultation" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Opd Service </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_service=='true'){ echo 'checked';}?> name="opd_service" id="opd_service" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Mediclaim </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->mediclaim_status=='true'){ echo 'checked';}?> name="mediclaim_status" id="mediclaim_status" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Opd Service Discount </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_service_discount=='true'){ echo 'checked';}?> name="opd_service_discount" id="opd_service_discount" value="true" >
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <hr>
                                <h3>Note: </h3>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Discharge on Due Amount: </strong> If Checked Then Patient discharge Successfully. If Not Checked Then Patient Not Discharge on Due Amount.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Opd Consultation: </strong> If Checked Then OPD Consultation Not Allowed On Balance Amount. If Not Checked Then Consultation Allowed On Balance Amount.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Mediclaim: </strong> If Checked Mediclaim Need Approval Amount. If Not Checked Then Mediclaim Not Needed.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Opd Service Discount: </strong> If Checked Then OPD Service Booked with Balance Amount. If Not Checked Then OPD Service booked with Discount Amount (Bill Amount - Paid Amount - Discount Amount == 0).</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br><br><br>
                        <h4 class="mb-4 font-weight-bold text-primary">Marketing Company WIse Commission</h4>
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Service For </th>
                                        <th> Acion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd gradeX">
                                        <td>1</td>
                                        <td>Medicine
                                            <small style="float:right; color:#0d6efd">if check then Medicine Incentive Deduction Active</small>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="medicine" <?php echo ($page_data['commission']->medicine) ? 'checked' : '';?> value="1">
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>2</td>
                                        <td>Implant
                                        <small style="float:right; color:#0d6efd">if check then Implant Incentive Ddeduction Active</small>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="implant" value="1" <?php echo ($page_data['commission']->implant) ? 'checked' : '';?>>
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>3</td>
                                        <td>Free/ Paid
                                        <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                        </td>
                                        <td>
                                            <input type="checkbox" name="paid_free_status" value="Paid" <?php echo ($page_data['commission']->paid_free_status=='Paid') ? 'checked' : '';?>>
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>4</td>
                                        <td>Commission Amount Or Percent %
                                        <small style="float:right; color:#0d6efd">Commission Amount will be Calculate as per Free (Amount) and Paid (%) Status</small>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control allow_only_mobile_number" style="width:100px" name="commission_percent" value="<?php echo ($page_data['commission']->commission_percent) ? $page_data['commission']->commission_percent : '';?>">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p><br></p>
                        <h4 class="mb-4 font-weight-bold text-primary">Incentive Company WIse Incentive</h4>
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Service For </th>
                                        <th> Acion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <input type="hidden" name="incentive_for[]" value="hospital">
                                    <input type="hidden" name="hospital_service_0" >
                                    <tr class="odd gradeX">
                                        <td>1</td>
                                        <td>Pharmacy
                                            <small style="float:right; color:#0d6efd">if check then Pharmacy Incentive Active</small>
                                        </td>
                                        <td>
                                            <input type="hidden" name="incentive_for[]" value="pharmacy">
                                            <input type="checkbox" name="pharmacy_service_1"
                                            <?php 
                                                if(count($page_data['incentives'])>0)
                                                {
                                                    if($page_data['incentives'][1]->incentive_for=='pharmacy' && $page_data['incentives'][1]->permission_status=='1'){echo "checked";}
                                                }
                                                ?> 
                                            value="1">
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>2</td>
                                        <td>Implant
                                        <small style="float:right; color:#0d6efd">if check then Implant Incentive Active</small>
                                        </td>
                                        <td>
                                            <input type="hidden" name="incentive_for[]" value="implant">
                                            <input type="checkbox" name="implant_service_2"
                                            <?php 
                                                if(count($page_data['incentives'])>0)
                                                {
                                                    if($page_data['incentives'][2]->incentive_for=='implant' && $page_data['incentives'][2]->permission_status=='1'){echo "checked";}
                                                }
                                            ?>
                                            value="1">
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>3</td>
                                        <td>Free/ Paid
                                        <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                        </td>
                                        <td>
                                            Paid &nbsp;<input type="radio" name="free_paid_service_3" value="1" class="incentive_free_paid_service"
                                            <?php 
                                                if(count($page_data['incentives'])>0)
                                                {
                                                    if($page_data['incentives'][3]->incentive_for=='free_paid' && $page_data['incentives'][3]->permission_status=='1'){echo "checked";}
                                                }
                                            ?>
                                            >&nbsp;&nbsp;&nbsp;&nbsp;
                                            Free &nbsp;<input type="radio" name="free_paid_service_3" value="0" class="incentive_free_paid_service"
                                            <?php 
                                                if(count($page_data['incentives'])>0)
                                                {
                                                    if($page_data['incentives'][3]->incentive_for=='free_paid' && $page_data['incentives'][3]->permission_status=='0'){echo "checked";}
                                                }
                                            ?>
                                            >
                                            <input type="hidden" name="incentive_for[]" value="free_paid">
                                    
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td>4</td>
                                        <td>Check Settlement
                                        <!-- <small style="float:right; color:#0d6efd">To be paid after collection ( from ipd bill clearance and tpa payment received)	</small> -->
                                        <small style="float:right; color:#0d6efd">If checked then settle amount will be not calculate, if unchecked then settle amount will be calculated in incentive.	</small>
                                        </td>
                                        <td>
                                            <input type="hidden" name="incentive_for[]" value="checkSettlement">
                                            <input type="checkbox" name="checkSettlement_4"
                                            <?php 
                                                if(count($page_data['incentives'])>0)
                                                {
                                                    if($page_data['incentives'][4]->incentive_for=='checkSettlement' && $page_data['incentives'][4]->permission_status=='1'){echo "checked";}
                                                }
                                            ?>
                                            value="1">
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX" <?php if($page_data['incentives'][3]->permission_status=='1'){?> id="incentive_amount" <?php }?> >
                                        <td>5</td>
                                        <td>Incentive Amount
                                        <small style="float:right; color:#0d6efd">If Status is free then Enter The Fix Incentive Amount</small>
                                        </td>
                                        <td>
                                        <input type="hidden" name="incentive_for[]" value="incentive_amt">
                                            <input type="text" name="incentive_amt_5" class="form-control allow_only_mobile_number"  value="{{$page_data['incentives'][5]->permission_status}}" style="width:100px;">
                                        </td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td></td>
                                        <td></td>
                                        <td align="right">
                                        <button type="submit" data-bs-dismiss="modal"
                                        aria-label="Close" class="btn btn-info m-r-20" id="extra_submit">Submit</button>
                                        <a href="" class="btn btn-info m-r-20" id="extra_submit">Back</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close form here -->
    </div>
</div>
@endsection()