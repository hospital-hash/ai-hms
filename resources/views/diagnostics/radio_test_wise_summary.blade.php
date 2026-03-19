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
                                        <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">To Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Service Head</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control service_head_id" name="service_head_id">
                                                <option value="">All</option>
                                                <?php 
                                                    if(@$post_data['billing_head_id'] != null)
                                                    {
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'billing_head_id'=>@$post_data['billing_head_id']])->get();
                                                    }
                                                    else
                                                    {
                                                        $service_heads = DB::table('service_heads')->where(['status'=>1,'link_services'=>2])->get();
                                                    }
                                                    foreach($service_heads as $service_head){?>
                                                <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.service_master')
                                        @include('search_filters.patient_type')
                                        <label class="col-lg-2 col-md-2 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <!-- <button type="submit" class="btn btn-info m-r-20">Reset</button> -->
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Department Name	</th>
                                        <th nowrap>Service Test Name</th>
                                        <th nowrap> OP Patient </th>
                                        <th nowrap> OP Test </th>
                                        <th nowrap> IP Patient	 </th>
                                        <th nowrap> IP Test </th>
                                        <th nowrap> Eme Patient </th>
                                        <th nowrap> Eme Test	</th>
                                        <th nowrap> Total Patient </th>
                                        <th nowrap> Total Test	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            $total_opd = 0; $total_opd_test = 0; $total_ipd = 0; $total_ipd_test = 0; $total_eme_opd =0; $total_eme_test=0;
                                            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                                            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                                            foreach($results as $result)
                                            {
                                                
                                                $opd = DB::table('diagnostic_reporting_carts')    
                                                        ->select('id')
                                                        ->groupBy('ipid_opid')
                                                        ->where(['service_id'=>$result->service_id,'service_type'=>'OPD'])
                                                        ->whereBetween('created_at',[$from_date,$to_date])
                                                        ->get();
                                                
                                                $opd_test = DB::table('diagnostic_reporting_carts')    
                                                        ->select('id')
                                                        ->where(['service_id'=>$result->service_id,'service_type'=>'OPD'])
                                                        ->whereBetween('created_at',[$from_date,$to_date])
                                                        ->get();

                                                $ipd = DB::table('diagnostic_reporting_carts')    
                                                        ->select('id')
                                                        ->groupBy('ipid_opid')
                                                        ->where(['service_id'=>$result->service_id,'service_type'=>'IPD'])
                                                        ->whereBetween('created_at',[$from_date,$to_date])
                                                        ->get();
                                                
                                                $ipd_test = DB::table('diagnostic_reporting_carts')    
                                                        ->select('id')
                                                        ->where(['service_id'=>$result->service_id,'service_type'=>'IPD'])
                                                        ->whereBetween('created_at',[$from_date,$to_date])
                                                        ->get();
                                                
                                                $eme_opd = DB::table('diagnostic_reporting_carts')
                                                        ->join('opd_consultations','diagnostic_reporting_carts.ipid_opid','=','opd_consultations.op_id')
                                                        ->where('opd_consultations.consultation_id','=',3)
                                                        ->where('diagnostic_reporting_carts.service_id','=',$result->service_id)
                                                        ->groupBy('diagnostic_reporting_carts.ipid_opid')
                                                        ->whereBetween('diagnostic_reporting_carts.created_at',[$from_date,$to_date])
                                                        ->get();
                                                $eme_test = DB::table('diagnostic_reporting_carts')
                                                        ->join('opd_consultations','diagnostic_reporting_carts.ipid_opid','=','opd_consultations.op_id')
                                                        ->where('opd_consultations.consultation_id','=',3)
                                                        ->where('diagnostic_reporting_carts.service_id','=',$result->service_id)
                                                        ->whereBetween('diagnostic_reporting_carts.created_at',[$from_date,$to_date])
                                                        ->get();    
                                                        
                                                $opd = (count($opd)>0) ? count($opd) : 0;
                                                $opd_test = (count($opd_test)>0) ? count($opd_test) : 0;
                                                $ipd = (count($ipd)>0) ? count($ipd) : 0;
                                                $ipd_test = (count($ipd_test)>0) ? count($ipd_test) : 0;
                                                $eme_opd = (count($eme_opd)>0) ? count($eme_opd) : 0;
                                                $eme_test = (count($eme_test)>0) ? count($eme_test) : 0;
                                                    
                                                        
                                                        
                                            
                                                $total_opd += $opd;
                                                $total_opd_test += $opd_test;
                                                $total_ipd += $ipd;
                                                $total_ipd_test += $ipd_test;
                                                $total_eme_opd += $eme_opd;
                                                $total_eme_test += $eme_test;

                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{get_service_head($result->service_head_id)->name}}</td>
                                        <td nowrap>{{$result->service_name}}</td>
                                        <td nowrap>{{$opd - $eme_test}}</td>
                                        <td nowrap>{{$opd_test - $eme_test}}</td>
                                        <td nowrap>{{$ipd}}</td>
                                        <td nowrap>{{$ipd_test}}</td>
                                        <td nowrap>{{$eme_opd}}</td>
                                        <td nowrap>{{$eme_test}}</td>
                                        <td nowrap>{{($opd + $ipd)}}</td>
                                        <td nowrap>{{$opd_test + $ipd_test}}</td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong>{{$total_opd - $total_eme_opd}}</strong></td>
                                        <td><strong>{{$total_opd_test - $total_eme_test}}</strong></td>
                                        <td><strong>{{$total_ipd}}</strong></td>
                                        <td><strong>{{$total_ipd_test}}</strong></td>
                                        <td><strong>{{$total_eme_opd}}</strong></td>
                                        <td><strong>{{$total_eme_test}}</strong></td>
                                        <td><strong>{{$total_opd + $total_ipd}}</strong></td>
                                        <td><strong>{{$total_opd_test + $total_ipd_test}}</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>           
                        <?php }?>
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
