@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "";}else{ echo  '';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> </li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> </li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                       
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <?php if($type==false){?>
                                            <th> Ref Type </th>
                                            <th nowrap> PRO  </th> 
                                            <th nowrap> Name </th>
                                            <th nowrap> Mobile </th>
                                            <th nowrap> Email </th>
                                            <th nowrap> DOB </th>
                                            <th nowrap> Address</th>
                                            <th nowrap> Pin Code </th>
                                            <?php }else if($type==true){?>
                                            <th nowrap> Bank Name </th>
                                            <th nowrap> AC Name </th>
                                            <th nowrap> AC No </th>
                                            <th nowrap> Branch </th>
                                            <th nowrap> Ifsc Code </th>
                                            <th nowrap> UPI No </th>
                                            <?php }?>
                                            <th nowrap> Create At </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if(count($results)>0){foreach($results as $result){
                                            $condition = ($type==account) ? $result->account_no : true;
                                            if($condition){
                                            
                                        ?>
                                        <tr class="odd gradeX">
                                            <td nowrap>{{@$i++}}</td>
                                            <?php if($type==false){?>
                                            <td nowrap>{{@get_referral_types($result->referral_type_id)->name}}</td>
                                            <td nowrap>{{get_marketing_pro_master_by_id($result->marketing_pro_id)->name}}</td> 
                                            <td nowrap>{{@$result->name}}</td>
                                            <td nowrap>{{@$result->mobile}}</td>
                                            <td nowrap>{{@$result->email}}</td>
                                            <td nowrap>{{@$result->dob}}</td>
                                            <td nowrap>{{@$result->address}}</td>
                                            <td nowrap>{{@$result->pin_code}}</td>
                                            <?php }else if($type==true){?>
                                            <td nowrap>{{@$result->bank_name}}</td>
                                            <td nowrap>{{@$result->account_holder_name}}</td>
                                            <td nowrap>{{@$result->account_no}}</td>
                                            <td nowrap>{{@$result->branch}}</td>
                                            <td nowrap>{{@$result->ifsc_code}}</td>
                                            <td nowrap>{{@$result->upi_no}}</td>
                                            <?php }?>
                                            <td nowrap>{{@$result->created_at}}</td>
                                        </tr>
                                        <?php } } }else{?>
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
