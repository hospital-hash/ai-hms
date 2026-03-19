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
                                        <label class="col-lg-2 col-md-2 control-label">IPID 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="ipid" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	UHID
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="uhid" class="form-control">
                                        </div>
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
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
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> Age/ Sex	 </th>
                                        <th nowrap> Diagnosis	 </th>
                                        <th nowrap> Admission Date </th>
                                        <th nowrap> From Ward		 </th>
                                        <th nowrap> From Bed	 </th>
                                        <th nowrap> To Ward	 </th>
                                        <th nowrap> To Bed		</th>
                                        <th nowrap> Transfer Date </th>
                                        <th nowrap> Remarks	</th>
                                        <th nowrap> User Name </th>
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
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid}}</td>
                                        <td nowrap>{{get_ipd_consultation_row_by_ipid($result->ipid)->patient_full_name}}</td>
                                        <td nowrap>{{get_ipd_consultation_row_by_ipid($result->ipid)->age}} /
                                        {{get_gender_by_id(get_patient_by_patient_code($result->uhid)->gender_id)->name}}
                                        </td>
                                        <td nowrap>{{get_ipd_provisional_diagnoses_row_by_id(get_ipd_consultation_row_by_ipid($result->ipid)->provisional_diagnosis)->name}}</td>
                                        <td nowrap>{{get_ipd_consultation_row_by_ipid($result->ipid)->created_at}}</td>
                                        <td nowrap>{{$result->from_ward_name}}</td>
                                        <td nowrap>{{$result->from_bed_name}}</td>
                                        <td nowrap>{{$result->to_ward_name}}</td>
                                        <td nowrap>{{$result->to_bed_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->remark}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        
                                        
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
