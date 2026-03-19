@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Statment Number</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    foreach($counters as $counter){
                                                    $checkQry = DB::table('account_counter_verifies')->where(['type'=>$type,'statment_id'=>$counter->id,'statemnt_no'=>$counter->statment_no])->first();
                                                    if($checkQry==false){
                                                ?>
                                                <option value="{{url('account/transaction/'.$type.'/'.$counter->id.'/counter-verify/'.$counter->timestamp)}}" <?php if(@$id==$counter->id){echo 'selected';}?> >{{$counter->statment_no}}</option>
                                                <?php } } ?>
                                            </select>
                                        </div>
                                        <label class="col-lg-4 col-md-4 control-label"></label>
                                        <label class="col-lg-4 col-md-4 control-label"><strong>{{$type}} Counter Verify</strong> </label>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @if($row)
                        <form method="post" action="{{url('account/transaction/store-'.$type.'/'.$row->id.'/counter-verify/'.$row->timestamp)}}" class="submit_form">
                            @csrf
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Statment No	 </th>
                                        <th nowrap>User Name </th>
                                        <th nowrap>From Date </th>
                                        <th nowrap>To Date </th>
                                        <!-- <th nowrap>Cash Dep	</th>
                                        <th nowrap>Checke Dep	 </th>
                                        <th nowrap>Online Dep </th> -->
                                        <th nowrap>Cash Deposited	 </th>
                                        <!-- <th nowrap>User </th> -->
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>{{$row->statment_no}}</td>
                                        <td>{{$row->user_name}}</td>
                                        <td>{{$row->from_date}}</td>
                                        <td>{{$row->to_date}}</td>
                                        <td>{{number_format($row->total_cash_deposit)}}.00</td>
                                        <!-- <td>{{$row->total_cheque_deposit}}</td>
                                        <td>{{$row->total_online_deposit}}</td>
                                        <td>{{$row->total_system_calculation}}</td> -->
                                        <td>
                                            @if($type=='pharmacy')
                                                <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('/pharmacy/report/general-report/'.$row->id.'/pharmacy-counter-collection-invoice/'.$row->timestamp)}}" target='blank'>Print</a>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label"></label>
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                        </from>
                        @endif()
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
