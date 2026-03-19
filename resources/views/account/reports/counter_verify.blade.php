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
                            <form method="post" action="{{url('account/reports/counter-verify-rpt/'.$type.'-counter-verify')}}"  autocomplete="off">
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
                                        <label class="col-lg-2 col-md-2 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php if(@$post_data){?>
                        
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <h4>{{$type}} Counter Verify </h4>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="font-size: 12px;">
                                <thead>
                                    <tr class="theade_tr_style" >
                                        <th nowrap> Sr No    </th>
                                        <th nowrap> Statment No </th>
                                        <th nowrap> User Name </th>
                                        <th nowrap> To Date </th>
                                        <th nowrap> From Date </th>
                                        <th nowrap> Amount </th>
                                        <th nowrap> Remarks </th>
                                        <th nowrap> Created By </th>
                                        <th nowrap> Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                if($type=='hospital')
                                                {
                                                    $row = DB::table('hospital_counter_collections')->where(['id'=>$result->statment_id, 'statment_no'=>$result->statemnt_no])->first();
                                                }
                                                if($type=='pharmacy')
                                                {
                                                    $row = DB::table('ph_counter_collections')->where(['id'=>$result->statment_id, 'statment_no'=>$result->statemnt_no])->first();
                                                }
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->statemnt_no}}</td>
                                        <td nowrap>{{$row->user_name}}</td>
                                        <td nowrap>{{$row->from_date}}</td>
                                        <td nowrap>{{$row->to_date}}</td>
                                        <td nowrap>{{number_format($row->total_cash_deposit)}}.00</td>
                                        <td nowrap>{{$result->remarks}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                    </tr>
                                    <?php } ?>
                                    <!-- <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="5"></td>
                                        <td><span style="float:right">{{number_format($total_cash,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($total_check,2)}}</span></td>
                                        <td><span style="float:right">{{number_format($total_online,2)}}</span></td>
                                        <td></td>
                                    </tr> -->
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="25" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                            <br>
                        </div>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
@endsection()
