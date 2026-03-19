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
                                        <label class="col-lg-2 col-md-2 control-label"> 
                                        </label>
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
                            Receipt & Refund
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>UHID	</th>
                                        <th nowrap>IPID </th>
                                        <th nowrap> Patient </th>
                                        <th nowrap> Receipt Date	 </th>
                                        <th nowrap> Receipt No		 </th>
                                        <th nowrap> Received Amount	 </th>
                                        <th nowrap> Refund Amount	 </th>
                                        <th nowrap> Payment Mode		</th>
                                        <th nowrap> Bank Name	 </th>
                                        <th nowrap> Trans./Cheque.No	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count(@$results)>0)
                                        {
                                            $total_received = 0; $total_refund = 0;
                                            foreach($results as $result)
                                            {
                                                if($result->reason=='Add Balance' || $result->reason=='Refund Balance'){
                                                    $total_received += $result->credit_amount; 
                                                    $total_refund += $result->debit_amount;

                                                
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>{{$result->uhid}}</td>
                                        <td nowrap>{{$result->ipid}}</td>
                                        <td nowrap>{{get_patient_by_patient_code($result->uhid)->first_name.' '.get_patient_by_patient_code($result->uhid)->middle_name.' '.get_patient_by_patient_code($result->uhid)->last_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{$result->receipt_no}}</td>
                                        <td nowrap><span style="float:right;">{{$result->credit_amount}}.00</span></td>
                                        <td nowrap><span style="float:right;">{{$result->debit_amount}}.00</span></td>
                                        <td nowrap>{{$result->payment_mode}}</td>
                                        <td nowrap>{{$result->bank_id}}</td>
                                        <td nowrap>{{$result->check_number}}</td>
                                    </tr>
                                    <?php } } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="6"></td>
                                        <td><span style="float:right;">{{$total_received}}.00</span></td>
                                        <td><span style="float:right;">{{$total_refund}}.00</span></td>
                                        <td colspan="3"></td>
                                        
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="11" align="center">No Data Found!</td>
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
