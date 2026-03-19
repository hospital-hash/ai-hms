@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
           
        </div>
        @include('return_response_msessage')
        
        <!-- open form here -->
        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="{{url($page_data['page_url'])}}" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label class="col-lg-2 col-md-2 control-label">Type
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="type"  id="type" required>
                                        <option value="">~~ Select One ~~</option>
                                        <option value="OPD" <?php if($postData['type']=='OPD'){echo "selected";}?>  >OPD</option>
                                        <option value="IPD" <?php if($postData['type']=='IPD'){echo "selected";}?> >IPD</option>
                                        
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">ID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid_ipid" value="{{$postData['opid_ipid']}}" required>
                                </div>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div>
                                <div class="col-lg-1 col-md-1">
                                    <a  href="{{url('admin/transaction/approval/manage-scheme-discount')}}" class="btn btn-info m-r-20">Scheme Discount</a>
                                </div>
                            </div>
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <h4>Hospital Discount</h4>
                            <table class="table-hover table-checkable order-column full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> UHID </th>
                                        <th nowrap> ID </th>
                                        <th nowrap> Discount Type </th>
                                        <th nowrap> Discount (%) </th>
                                        <th nowrap> Discount (₹) </th>
                                        <th nowrap> Request By </th>
                                        <th nowrap>Status </th>
                                        <th nowrap> Approved By </th>
                                        <th nowrap>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php foreach($hospitalDiscounts as $hospitalDiscount){
                                        $admin_approval = DB::table('admin_discount_approvals')->select('id','approved_by_name_level_one')->where(['dis_approval_rec_no'=>$hospitalDiscount->receipt_no])->first();
                                   ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$hospitalDiscount->uhid}}</td>
                                        <td nowrap>{{$hospitalDiscount->opid_ipid}}</td>
                                        <td nowrap>{{strtoupper($hospitalDiscount->service_name)}}</td>
                                        <td nowrap>{{$hospitalDiscount->discount_percent}}</td>
                                        <td nowrap>{{$hospitalDiscount->total_discount_amt}}</td>
                                        <td nowrap>{{$hospitalDiscount->created_by_name}}</td>
                                        <td nowrap>
                                            <?php 
                                                if($hospitalDiscount->status==0){ echo "Go For Approval";}
                                                if($hospitalDiscount->status==1){ echo "Approved";}
                                                if($hospitalDiscount->status==2){ echo "Reject";}
                                            ?>
                                        </td>
                                        <td nowrap>{{$admin_approval->approved_by_name_level_one}}</td>
                                        <td nowrap>
                                            
                                            <?php 
                                                if($hospitalDiscount->status==0 || $hospitalDiscount->status==1){ ?>
                                                <form method="post" action="{{url('admin/transaction/approval/reject-opd-ipd-discount')}}" enctype='multipart/form-data'>
                                                @csrf
                                                    <input type="hidden" name="type" value="{{$postData['type']}}">
                                                    <input type="hidden" name="hospital_discount_id" value="{{$hospitalDiscount->id}}">
                                                    <input type="hidden" name="hospital_discount_receipt_no" value="{{$hospitalDiscount->receipt_no}}">
                                                    <input type="hidden" name="discount_for" value="hospital">
                                                    <button type="submit" class="btn btn-info m-r-20">Reject</button>
                                                </form>
                                                <?php }else{?>
                                                <a href="javascript:void(0)" class="btn btn-info m-r-20" style="pointer-events: none;cursor: default;">Rejected</a>
                                                <?php }?>
                                        </td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            
                            <h4>Pharmacy Discount</h4>
                            <table class="table-hover table-checkable order-column full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> UHID </th>
                                        <th nowrap> ID </th>
                                        <th nowrap> Discount (%) </th>
                                        <th nowrap> Discount (₹) </th>
                                        <th nowrap> Request By </th>
                                        <th nowrap>Status </th>
                                        <th nowrap> Approve By </th>
                                        <th nowrap>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php foreach($pharmacyDiscouts as $pharmacyDiscout){?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{$pharmacyDiscout->uhid}}</td>
                                        <td nowrap>{{$pharmacyDiscout->ipid}}</td>
                                        <td nowrap>{{$pharmacyDiscout->discount_percent}}</td>
                                        <td nowrap>{{$pharmacyDiscout->discount_amount}}</td>
                                        <td nowrap>{{$pharmacyDiscout->created_by_name}}</td>
                                        <td nowrap>
                                            <?php 
                                                if($pharmacyDiscout->status==0){ echo "Go For Approval";}
                                                if($pharmacyDiscout->status==1){ echo "Approved";}
                                                if($pharmacyDiscout->status==2){ echo "Reject";}
                                            ?>
                                        </td>
                                        <td nowrap>{{$pharmacyDiscout->status_change_by_name}}</td>
                                        <td nowrap>
                                            
                                            <?php 
                                                if($pharmacyDiscout->status==0 || $pharmacyDiscout->status==1){ ?>
                                                <form method="post" action="{{url('admin/transaction/approval/reject-opd-ipd-discount')}}" enctype='multipart/form-data'>
                                                @csrf
                                                    <input type="hidden" name="type" value="{{$postData['type']}}">
                                                    <input type="hidden" name="hospital_discount_id" value="{{$pharmacyDiscout->id}}">
                                                    <input type="hidden" name="hospital_discount_receipt_no" value="{{$pharmacyDiscout->request_id}}">
                                                    <input type="hidden" name="discount_for" value="pharmacy">
                                                    <button type="submit" class="btn btn-info m-r-20">Reject</button>
                                                </form>
                                                <?php }else{?>
                                                <a href="javascript:void(0)" class="btn btn-info m-r-20" style="pointer-events: none;cursor: default;">Rejected</a>
                                                <?php }?>
                                        </td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- session services close -->
            </div>
        </div>
        

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()