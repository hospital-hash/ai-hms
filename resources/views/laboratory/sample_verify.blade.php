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
                    <div class="card-body " id="bar-parent5">
                        <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Date </label>
                                    <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">	Status
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="status">
                                            <option value="">All</option>
                                            <option value="0" <?php if(@$post_data['status']=='0'){ echo 'selected';}?> >Pending</option>
                                            <option value="1" <?php if(@$post_data['status']=='1'){ echo 'selected';}?> >Collected</option>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">	Type
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="type">
                                            <option value="">All</option>
                                            <option value="OPD" <?php if(@$post_data['type']=='OPD'){ echo 'selected';}?> >OPD</option>
                                            <option value="IPD" <?php if(@$post_data['type']=='IPD'){ echo 'selected';}?> >IPD</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">	Patient
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="patient_name" value="<?php echo @$post_data['patient_name'];?>">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">ID 
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" name="ipid_opid" value="<?php echo @$post_data['ipid_opid'];?>">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label"> 
                                    </label>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </form>
                    </div>
                    <div class="table-scrollable" id="sale_print_receipt">
                        <table class="table table-striped table-hover full-width"  id="example4">
                            <thead>
                                <tr class="theade_tr_style" style="font-size: 12px;">
                                    <th nowrap> Sr No	 </th>
                                    <th nowrap> Request No		</th>
                                    <th nowrap> UHID	 </th>
                                    <th nowrap> ID </th>
                                    <th nowrap> Date & Time </th>
                                    <th nowrap> Patient	 </th>
                                    <th nowrap> Status	 </th>
                                    <th nowrap> Type </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if(count($results)>0)
                                    {
                                        foreach($results as $result)
                                        {
                                ?>
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>
                                        <?php //if($result->status==2){ echo $result->request_id;}else{?>
                                            
                                        <form method="post" action="{{url('laboratory/transaction/sample-verify-detail')}}">
                                            @csrf()
                                            <input type="hidden" name="request_id" value="{{$result->request_id}}">
                                            <input type="hidden" name="sample_collection_id" value="{{$result->id}}">
                                            <input type="submit" class="btn btn-info m-r-20" value="{{$result->request_id}}">
                                        <?php //}?>
                                        </form>
                                    </td>
                                    <td>{{$result->uhid}}</td>
                                    <td>{{$result->ipid_opid}}</td>
                                    <td>{{$result->created_at}}</td>
                                    <td>{{$result->patient_name}}</td>
                                    <td>
                                        <?php 
                                            if($result->status==1){echo 'Pending';}
                                            if($result->status==2){echo 'Done';}
                                        ?>  
                                    </td>
                                    <td>{{$result->service_type}}</td>
                                </tr>
                                <?php } }else{?>
                                <tr>
                                    <td colspan="25" align="center">No Data Found!</td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
