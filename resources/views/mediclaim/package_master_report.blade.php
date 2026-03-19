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
                                        <label class="col-lg-2 col-md-2 control-label">Group Name</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class group_code_for_package" name="group_code"  required>
                                                <option value="">~~ Select One ~~</option>
                                                @foreach($page_data['define_group'] as $define_group)
                                                <option value="{{$define_group->group_code}}" <?php if($result_row->group_code==$define_group->group_code){ ?>selected <?php }?>}>{{$define_group->group_name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Package Name</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class package_id" name="package_id" required>
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    $packageDefine = DB::table('mediclaim_define_packages')->where(['id'=>$result_row->package_id])->first();
                                                    if($packageDefine){
                                                ?>
                                                <option value="{{$packageDefine->id}}" selected>{{$packageDefine->package_name}}</option>
                                                <?php }?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Ward</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="ward_master_id" required>
                                                <?php $wards = get_active_ward_masters(); ?>
                                                @foreach($wards as $ward)
                                                <option value="{{$ward->id}}"<?php if($ward->id==$result_row->ward_id) {?>selected<?php }?>
                                                >{{$ward->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-10 col-md-10"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            @include('modules/buttons/excel')
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Group Name	</th>
                                        <th nowrap>Company Name </th>
                                        <th nowrap> Ward Name</th>
                                        <th nowrap> Package Head </th>
                                        <th nowrap> Package Name</th>
                                        <th nowrap> LOS </th>
                                        <th nowrap> Effective Date	</th>
                                        <th nowrap> Total Charge</th>
                                        <th nowrap> Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            foreach(@$results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            {{get_company_by_id(@$result['company_id'])->credit_compay}}
                                        </td>
                                        <td nowrap>
                                            @if($result['ward_master_id'])
                                            {{get_ward_master_by_id(@$result['ward_master_id'])->name}}
                                            @else
                                            OPD
                                            @endif
                                        </td>
                                        <td nowrap>{{get_billing_head(@$result['billing_head_id'])->name}}</td>
                                        <td nowrap>{{get_service_head(@$result['service_head_id'])->name}}</td>
                                        <td nowrap>{{get_service_master_code(@$result['service_master_id'])->service_name}}</td>
                                        <td nowrap><span class="td_align_right">{{@$result['qunatity']}}</span></td>
                                        <td nowrap><span class="td_align_right">
                                        @if($result['ipd_service_charge'])
                                            {{number_format(@$result['ipd_service_charge'],2)}}
                                        @endif
                                        @if(@$result['opd_service_charge'])
                                            {{number_format(@$result['opd_service_charge'],2)}}
                                        @endif
                                        </span></td>
                                        <td nowrap><span class="td_align_right">{{number_format(@$result['net_discount_amount'],2)}}</span></td>
                                        <td nowrap><span class="td_align_right">
                                        @if($result['ipd_service_charge'])
                                        {{number_format((@$result['ipd_service_charge'] - @$result['discount_amount']),2)}}
                                        @endif
                                        @if(@$result['opd_service_charge'])
                                        {{number_format((@$result['opd_service_charge'] - @$result['net_discount_amount']),2)}}
                                        @endif
                                        </span></td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="10" align="center">No Data Found!</td>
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
