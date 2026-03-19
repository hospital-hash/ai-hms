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
                            <form method="post" action="{{url('ot/master/'.$company_id.'/store-sub-ot-charge-master')}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">                                     
                                        <label class="col-lg-2 col-md-2 control-label">	Credit Company
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="hidden" name="company_id" id="company_id" value="{{$company_id}}">
                                            {{$page_data['result_row']->credit_compay}}
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> Effective Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mdl-textfield__input" name="effective_date"  id="date" value="<?php if(@$post_data['effective_date']){echo @$post_data['effective_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label">Ward
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="form-control" name="ward_id" id="ward_id">
                                            <option value="">All</option>
                                            <?php 
                                                $wards = get_active_record_array_results('ward_masters');
                                                foreach($wards as $ward){    
                                            ?>
                                                <option value="{{@$ward->id}}" <?php if(@$post_data['ward_id']==@$ward->id){echo 'selected';}?> >{{$ward->name}}</option>
                                            <?php }?>
                                        </select>
                                        </div>    
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Service Head</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control service_head_id" name="service_head_id" id="service_head_id">
                                                <option value="">All</option>
                                                <?php 
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'link_services'=>5])->get();

                                                    foreach($service_heads as $service_head){?>
                                                <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Service</label>
                                            <div class="col-lg-2 col-md-2">
                                                <select class="form-control service_master_id" name="service_master_id">
                                                    <option value="">All</option>
                                                    <?php 
                                                        if(@$post_data['service_head_id'] != null)
                                                        {
                                                            $service_masters = DB::table('service_masters')->where(['status'=>1,'service_head_id'=>@$post_data['service_head_id']])->get();
                                                        }
                                                        else
                                                        {
                                                            // $service_masters = DB::table('service_masters')->where('status',1)->get();
                                                        }
                                                        
                                                        foreach($service_masters as $service_masters){?>
                                                    <option value="{{@$service_masters->sm_code}}" <?php if(@$post_data['service_master_id']==@$service_masters->sm_code){echo 'selected';}?> >{{$service_masters->service_name}}</option>
                                                    <?php }?>
                                                </select>
                                            </div>

                                        <label class="col-lg-2 col-md-2 control-label">Emergency Charge(%)
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="emergency_charge" value="<?php echo @$post_data['emergency_charge'];?>">
                                        </div>
                                        </div>
                                </div>
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> SOC Charge
                                        </label>
                                        <div class="col-lg-2 col-md-2"><strong class="soc_service_charge">0.00</strong>
                                        <input type="hidden" name="soc_service_charge" class="soc_service_charge" />
                                          <?php //echo @$post_data['name'];?>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label"> 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                          <?php //echo @$post_data['name'];?>
                                        </div>

                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2" align="right">
                                          <a href="{{url('ot/master/ot-charge-master')}}" class="btn btn-info m-r-20">
                                                Back
                                            </a>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="col-lg-6 col-md-2 control-label"> Service head
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <select class="form-control" name="service_head_code" id="service_head_code">
                                             <option value="">~~Select One~~</option>
                                             <option value="001" selected>OT CHARGE</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <label class="col-lg-6 col-md-2 control-label"> Service Name
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <select class="form-control" name="service_code" id="service_code">
                                             <option value="default">~~Select One~~</option>
                                             @foreach(get_active_record_array_results('ot_services') as $ot_service)
                                             <option value="{{$ot_service->service_code}}">{{$ot_service->service_name}}</option>
                                             @endforeach
                                             
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> % Or Rs.
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <select class="form-control" id="service_charge_type" name="service_charge_type" >
                                             <option value="default">~~Select One~~</option>
                                             <option value="percent" selected>%</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label"> Value
                                        </label>
                                        <div class="col-lg-9 col-md-2">
                                            <input type="text" class="form-control" name="service_charge_type_amount" id="service_charge_type_amount" value="">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="col-lg-6 col-md-2 control-label">
                                        </label>
                                        <div class="col-md-2">
                                          <a href="javascript:void(0)" class="btn btn-info m-r-20" id="add_ot_services">Add</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="return_response"> 
                                <br>
                                <div class="row">  
                                    <?php if($page_data['session_service']){?>                            
                                    <div class="table-scrollable" id="sale_print_receipt">
                                        <table class="table table-striped table-hover full-width"  id="example4">
                                            <thead>
                                                <tr class="theade_tr_style" style="font-size: 12px;">
                                                    <th nowrap> Sr No	 </th>
                                                    <th nowrap> Billing Head</th>
                                                    <th nowrap> Charge Name</th>
                                                    <th nowrap> Type</th>
                                                    <th nowrap> Value</th>
                                                    <th nowrap> Amount</th>
                                                    <th nowrap> Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $i=1; 
                                                        $total_ot_service_charge = 0;
                                                        foreach($page_data['session_service'] as $result)
                                                        {
                                                            $total_ot_service_charge += $result->ot_service_charge_amount;
                                                ?>
                                                <tr>
                                                    <td>{{$i++}}</td>
                                                    <td>{{$result->ot_service_head_name}}</td>
                                                    <td>{{$result->ot_service_name}}</td>
                                                    <td>{{$result->ot_service_charge_type}}</td>
                                                    <td>{{$result->ot_service_charge_type_amount}}</td>
                                                    <td>{{number_format($result->ot_service_charge_amount)}}</td>
                                                    <td>
                                                        <a href="javascript:void(0)" data-id="{{$result->id}}" class="btn btn-danger btn-xs remove_ot_charge_session_item" 
                                                        data-url="{{url('ot/master/remove_ot_charge_session_item')}}">
                                                            <i class="fa fa-trash-o "></i>
                                                        </a>
                                                        <!-- <a href="javascript:void(0)" class="btn btn-primary btn-xs">
                                                            <i class="fa fa-pencil"></i>
                                                        </a> -->
                                                    </td>
                                                </tr>
                                                <?php }?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php }?>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="form-group row offset-sm-8" align="right">
                                        <label class="col-lg-2 col-md-2"> Total Charges</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="total_ot_service_charge" readonly value="{{number_format($total_ot_service_charge)}}" />
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <div class="row">                              
                                    <div class="col-lg-2 col-md-2 offset-sm-10" align="right">
                                        <button type="submit" class="btn btn-info m-r-20">
                                            Save
                                        </button>

                                        <a href="{{url('ot/master/ot-charge-master')}}" class="btn btn-info m-r-20">
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="output_data"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>



@endsection()
