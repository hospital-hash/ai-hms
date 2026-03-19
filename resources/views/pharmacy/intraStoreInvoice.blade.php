@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="department" class="select_class" required>
                                                <option value="">~~ Select One ~~</option>
                                                <option value="intraStoreRequisition" <?php if($post_data['department']=='intraStoreRequisition'){ echo "selected"; }?> >Intra Store Requisition</option>
                                                <option value="approvalRequisition" <?php if($post_data['department']=='approvalRequisition'){ echo "selected"; }?> >Approval Requisition</option>
                                                <option value="requestAgainstIssue" <?php if($post_data['department']=='requestAgainstIssue'){ echo "selected"; }?> >Request Against Issue</option>
                                                <option value="directIssue" <?php if($post_data['department']=='directIssue'){ echo "selected"; }?> >Direct Issue</option>
                                                <!-- <option value="intraStoreReceive" <?php if($post_data['department']=='intraStoreReceive'){ echo "selected"; }?> >Intra Store Receive</option>
                                                <option value="intraStoreReturn" <?php if($post_data['department']=='intraStoreReturn'){ echo "selected"; }?> >Intra Store Return</option>
                                                <option value="issueToPatient" <?php if($post_data['department']=='issueToPatient'){ echo "selected"; }?> >Issue To Patient</option> -->
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Issue/ Request/ Order	No
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="request_no" autocomplete="off" id="request_no" class=" form-control" value="<?php if(@$post_data['request_no']){ echo @$post_data['request_no'];}?>">
                                        </div>
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <button type="reset" class="btn btn-info m-r-20">Reset</button>
                                        </div>
                                    </div>
                                    <div class="form-group row show_items_name">

                                </div>
                                </div>
                            </form>
                        </div>
                        <?php if(count($results)>0){ ?>
                        <h3>{{$post_data['department']}}</h3>
                        <div class="table-scrollable">
                            <?php if($post_data['department']=='intraStoreRequisition' || $post_data['department']=='approvalRequisition'){?>
                            <table class="table table-striped table-hover full-width" >
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Requisition No </th>
                                        <th nowrap> Department Name </th>
                                        <th nowrap> Purpose </th>
                                        <th nowrap> Created By </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> Print </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td>{{$i}}</td>
                                        <td nowrap>{{$result->requisition_no}}</td>
                                        <td nowrap>{{$result->intra_store_name}}</td>
                                        <td nowrap>{{$result->purpose_of_request}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>
                                            <?php if($post_data['department']=='intraStoreRequisition'){?>
                                            <a target="blank" href="{{url('pharmacy/transaction/intra-store/'.$result->id.'/intra-store-requisition-receipt/'.$result->timestamp)}}" class="btn btn-info m-r-20">Print</a>
                                            <?php } if($post_data['department']=='approvalRequisition'){?>
                                            <a target="blank" href="{{url('pharmacy/transaction/intra-store/'.$result->id.'/approval-requisition-receipt/'.$result->timestamp)}}" class="btn btn-info m-r-20">Print</a>
                                            <?php }?>
                                        </td>
                                        
                                       
                                    </tr>
                                   
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <?php } if($post_data['department']=='requestAgainstIssue' || $post_data['department']=='directIssue'){?>
                            <table class="table table-striped table-hover full-width" >
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Requisition No </th>
                                        <th nowrap> Issue No </th>
                                        <th nowrap> Department Name </th>
                                        <th nowrap> Issue Type </th>
                                        <th nowrap> Created By </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> Print </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td>{{$i}}</td>
                                        <td nowrap>{{$result->requisition_no}}</td>
                                        <td nowrap>{{$result->issue_no}}</td>
                                        <td nowrap>{{$result->to_department_name}}</td>
                                        <td nowrap>{{$result->issue_type}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap><a target="blank" href="{{url('pharmacy/transaction/intra-store/'.$result->id.'/intra-store-request-against-receipt/'.$result->timestamp)}}" class="btn btn-info m-r-20">Print</a></td>
                                        
                                       
                                    </tr>
                                   
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <?php }?>
                        </div>
                        <?php }?>
                    
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()
