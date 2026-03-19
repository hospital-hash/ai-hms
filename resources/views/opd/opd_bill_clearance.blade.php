@extends('layouts/app')

@section('body_container')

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
        <div class="row <?php
            use App\Http\Controllers\HospitalController;
            if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                @include('search_filters.company')
                                <!-- <label class="col-lg-2 col-md-2 control-label">More than Days :</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control more_then_days" name="more_then_days"  id="more_then_days">
                                </div> -->
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">	OPID</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="opid" value="{{$post_data['opid']}}">
                                </div>
                                <label class="col-lg-5 col-md-5 control-label">	  </label>
                                <div class="col-lg-3 col-md-3">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <!-- close charge here -->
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
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> OPID	</th>
                                        <th nowrap>Patient</th>
                                        <th nowrap> Department</th>
                                        <th nowrap> Charge</th>
                                        <th nowrap> Paid</th>
                                        <th nowrap> Discount</th>
                                        <th nowrap> Refund</th>
                                        <th nowrap> Deduction</th>
                                        <th nowrap> Write Off	</th>
                                        <th nowrap> Outstanding</th>
                                        <th nowrap> Company</th>
                                        <th nowrap> Bill No	</th>
                                        <th nowrap> Bill Date	</th>
                                        <th nowrap> Days</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    @php   
                                        $all_total_charge = 0; $all_total_paid_amt = 0; $all_total_balance_amt = 0; $all_total_discount = 0;
                                        $all_total_out_standing = 0;
                                        $i=1;
                                    @endphp
                                    @if($results)
                                        
                                    @foreach($results as $result)
                                    <?php
                                        $opd_bill_detail = HospitalController::get_opd_bill_details_by_opid_uhid($result->op_id,$result->member_code);
                                        
                                        if(($opd_bill_detail['all_total_outstanding_amount'])!=0)
                                        {
                                            $all_total_charge += $opd_bill_detail['all_total_charge'];
                                            $all_total_paid_amt += $opd_bill_detail['all_total_paid_amt'];
                                            $all_total_discount += $opd_bill_detail['all_total_discount'];
                                            $all_total_refund += $opd_bill_detail['all_total_refund'];
                                            $all_total_deducation += 0;
                                            $all_total_write_off += 0;
                                            $all_total_outstanding_amount += $opd_bill_detail['all_total_outstanding_amount'];
                                            // echo "<pre>";print_r($opd_bill_detail);
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->member_code}}</td>
                                        <td nowrap="nowrap">
                                            <a href="{{url('opd/transaction/'.$result->id.'/opd-payment/'.$result->timestamp)}}" target="blank">{{@$result->op_id}}</a>
                                        </td>
                                        <td nowrap="nowrap">{{@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name}}</td>
                                        <td nowrap="nowrap">{{@get_hospital_sub_department_by_id($result->department_id)->name}}</td>
                                        <td nowrap="nowrap"><strong style="float:right">{{$opd_bill_detail['all_total_charge']}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">{{$opd_bill_detail['all_total_paid_amt']}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">{{$opd_bill_detail['all_total_discount']}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">{{$opd_bill_detail['all_total_refund']}}</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">0.00</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">0.00</strong></td>
                                        <td nowrap="nowrap"><strong style="float:right">{{$opd_bill_detail['all_total_outstanding_amount']}}</strong></td>
                                        <td nowrap="nowrap">{{@get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap="nowrap">{{@$result->bill_no}}</td>
                                        <td nowrap="nowrap">{{@$result->created_at}}</td>
                                        <td nowrap="nowrap">0</td>
                                    </tr>
                                    <?php }?>
                                    @endforeach

                                    <tr>
                                        <td colspan="4"></td>
                                        <td><strong>Total</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_charge,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_paid_amt,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_discount,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_refund,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_deducation,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_write_off,2)}}</strong></td>
                                        <td><strong style="float:right">{{number_format($all_total_outstanding_amount,2)}}</strong></td>
                                        <td colspan="4"></td>
                                    </tr>
                                   @else
                                    <tr class="odd gradeX">
                                        <td colspan="16" align="center">No Data Available Yet!</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()