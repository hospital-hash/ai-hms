@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> </li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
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
                                        <label class="col-lg-2 col-md-2 control-label">	Patient ID<span class="required_asterisk"></span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="patient_id" value="<?php @$post_data['patient_id'];?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Bill Number 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="bill_no" id="bill_no" value="<?php echo @$post_data['bill_no'];?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Receipt Number 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="receipt_no" id="receipt_no" value="{{@$post_data['receipt_no']}}">
                                        </div>
                                        @include('search_filters.users')
                                        <label class="col-lg-10 col-md-10 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt"  >
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap> Bill No </th>
                                        <th nowrap> Receipt No </th>
                                        <th nowrap> Date </th>
                                        <th nowrap> UHID </th>
                                        <th nowrap> ID </th>
                                        <th nowrap> Patient Name </th>
                                        <th nowrap> Company </th>
                                        <th nowrap> Status </th>
                                        <th nowrap> Amount </th>
                                        <th nowrap> Discount </th>
                                        <th nowrap> Round Off </th>
                                        <th nowrap> Total Amount </th>
                                        <th nowrap> Created By </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $total_amount=0; $total_discount=0; $total_round_of=0; $total_paid_amt=0;
                                        $j=1; foreach($results as $result){
                                            $total_amount += str_replace(',','',$result->payable_amount); 
                                            $total_discount += $result->discount_amt; 
                                            $total_round_of = 0; 
                                            $total_paid_amt += $result->paid_amt;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$j++}}</td>
                                        <td nowrap><?php if(substr($result->timestamp,0,4)=='UNIB'){ echo substr($result->timestamp,0,11).$result->id; }else{echo $result->timestamp;}?> </td>
                                        <td nowrap>{{substr($result->receipt_no,0,9).$result->id}} </td>
                                        <td nowrap>{{$result->bill_date}}</td>
                                        <td nowrap>{{$result->member_code}}</td>
                                        <td nowrap>{{$result->member_code}}</td>
                                        <td nowrap>{{$result->patient_name}}</td>
                                        <td nowrap>{{@get_company_by_id($result->company_id)->credit_compay}}</td>
                                        <td nowrap>Sale</td>
                                        <td nowrap align="right"><strong>{{number_format($result->payable_amount,2)}}</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($result->discount_amt,2)}}</strong></td>
                                        <td nowrap align="right"><strong>0.00</strong></td>
                                        <td nowrap align="right"><strong>{{number_format($result->paid_amt,2)}}</strong></td>
                                        <td nowrap>{{ucfirst($result->created_by_name)}}</td>
                                        <td>
                                            <a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{'../../transaction/sale/grn-sale-print/'.$result->receipt_no.'/'.$result->id}}" target='blank'>Print</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td align="right"><strong>Total</strong></td>
                                        <td align="right"><strong>{{number_format($total_amount,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_discount,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format($total_round_of,2)}}</strong></td>
                                        <td align="right"><strong>{{number_format(($total_paid_amt),2)}}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
@endsection()
