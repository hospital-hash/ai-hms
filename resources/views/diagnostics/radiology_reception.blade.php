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
                                        <label class="col-lg-2 col-md-2 control-label">Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Status
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="status">
                                                <option value="all">All</option>
                                                <option value="0" <?php if(@$post_data['status']=='0'){ echo 'selected';}?> >Pending</option>
                                                <option value="1" <?php if(@$post_data['status']=='1'){ echo 'selected';}?> >Collected</option>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="type">
                                                <option value="all">All</option>
                                                <option value="opd" <?php if(@$post_data['type']=='opd'){ echo 'selected';}?> >OPD</option>
                                                <option value="ipd" <?php if(@$post_data['type']=='ipd'){ echo 'selected';}?> >IPD</option>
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
                                        @include('search_filters.patient_type')
                                     </div>
                                     <div class="form-group row">
                                        
                                        <label class="col-lg-10 col-md-10 control-label"> 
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
                                        <th nowrap> Patient Type </th>
                                        <th nowrap> Req Type </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $flagStatus = 0;
                                                if($result->service_type=='OPD')
                                                {
                                                    if($result->service_mode=='service')
                                                    {
                                                        $opd_service_carts = DB::table('opd_service_carts')->select('receipt_no','uhid','opid','link_module_id')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$result->uhid,'opid'=>$result->ipid_opid,'link_module_id'=>2])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                        foreach($opd_service_carts as $opd_service_cart)
                                                        {
                                                            if($opd_service_cart->link_module_id==2)
                                                            {
                                                                $flagStatus = 1;
                                                            }
                                                        }
                                                    }
                                                    if($result->service_mode=='package')
                                                    {
                                                        $opd_package_carts = DB::table('opd_package_carts')->select('receipt_no','uhid','opid','link_module_id')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$result->uhid,'opid'=>$result->ipid_opid,'link_module_id'=>2])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                        foreach($opd_package_carts as $opd_package_cart)
                                                        {
                                                            if($opd_package_cart->link_module_id==2)
                                                            {
                                                                $flagStatus = 1;
                                                            }
                                                        }
                                                    }
                                                }
                                                if($result->service_type=='IPD')
                                                {
                                                    //print_r($ipd_service_carts);
                                                    $ipd_service_carts = DB::table('ipd_service_carts')->select('receipt_no','uhid','ipid','link_module_id')->where(['receipt_no'=>$result->receipt_no,'uhid'=>$result->uhid,'ipid'=>$result->ipid_opid,'link_module_id'=>2])->whereBetween('created_at',[$from_date,$to_date])->get();
                                                    foreach($ipd_service_carts as $ipd_service_cart)
                                                    {
                                                        if($ipd_service_cart->link_module_id==2)
                                                        {
                                                            $flagStatus = 1;
                                                        }
                                                    }
                                                }
                                                if($flagStatus==1){
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>
                                            <?php //if($result->status==1){ echo $result->request_id;}else{?>
                                                
                                            <form method="post" action="{{url('diagnostics/transaction/sample-details')}}">
                                                @csrf()
                                                <input type="hidden" name="request_id" value="{{$result->id}}">
                                                <input type="hidden" name="uhid" value="{{$result->uhid}}">
                                                <input type="hidden" name="ipid_opid" value="{{$result->ipid_opid}}">
                                                <input type="submit" class="btn btn-info m-r-20" value="{{$result->request_id}}">
                                            <?php //}?>
                                            </form>
                                        </td>
                                        <td>{{$result->uhid}} </td>
                                        <td>{{$result->ipid_opid}}</td>
                                        <td>{{substr($result->created_at,0,10)}}</td>
                                        <td>{{$result->patient_name}}</td>
                                        <td>
                                            <?php 
                                                if($result->status==0){echo 'Pending';}
                                                if($result->status==1){echo 'Done';}
                                            ?>  
                                        </td>
                                        <td>{{$result->service_type}}</td>
                                        <td>{{$result->request_type}}</td>
                                    </tr>
                                    <?php } } }else{?>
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
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
