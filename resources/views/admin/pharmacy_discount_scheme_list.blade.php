@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="card-body " id="bar-parent5">
            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                @csrf
                <div class="row">
                    <div class="form-group row">
                        <div class="col-lg-4 col-md-4">
                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                            <a href="{{url('admin/pharmacy-discount-scheme')}}" class="btn btn-info m-r-20">Back</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image()) }}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th>Sr No	</th>
                                        <th nowrap>Company	</th>
                                        <th nowrap>Effective Date	</th>
                                        <th nowrap>End Date  </th>
                                        <?php if($type=='ipd'){?>
                                        <th nowrap>Ward  </th>
                                        <th nowrap> Sub Ward </th>
                                        <th nowrap> Ph Intra Store </th>
                                        <?php }?>
                                        <th nowrap> Ph Sale </th>
                                        <th nowrap>Dis Amt	</th>
                                        <th nowrap>User  </th>
                                        <th nowrap>Created At </th>
                                        <th nowrap>Action </th>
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
                                        <td nowrap>{{$result->company_name}}</td>
                                        <td nowrap>{{$result->start_date}}</td>
                                        <td nowrap>{{$result->end_date}}</td>
                                        <?php if($type=='ipd'){?>
                                        <td nowrap>{{$result->ward_name}}</td>
                                        <td nowrap>{{$result->sub_ward_name}}</td>
                                        <td nowrap>{{$result->discount_for_issue_to_patient}}</td>
                                        <?php }?>
                                        <td nowrap>{{$result->discount_for_pharmacy_sale}}</td>
                                        <td nowrap>{{$result->discount_type_amount.' '.$result->discount_type}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td><a href="{{url('admin/'.$result->id.'/edit-'.$type.'-pharmacy-discount/'.$result->timestamp)}}" class="btn btn-info m-r-20">Edit</a>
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
@endsection()
