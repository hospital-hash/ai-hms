@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-10 col-md-10 control-label"></label>
                                        <div class="col-lg-2 col-md-2">
                                            <!-- <button type="submit" class="btn btn-info m-r-20">Submit</button> -->
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(global_hospital_image())}}">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr No	 </th>
                                        <th> ID </th>
                                        <th> Patient</th>
                                        <th> Patient Address	</th>
                                        <th> TPA Company</th>
                                        <th> Sale	</th>
                                        <th> Sale Return	</th>
                                        <th> Payment Amt	</th>
                                        <th> Refund Amt	</th>
                                        <th> Outstanding</th>
                                       
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $j=1; 
                                        $totalSale=0; $totalSaleReturn=0; $totalSaleAmt=0;
                                        $totalSaleRetAmt=0; $saleRefundAmt=0; $totalOutStanding=0;
                                        foreach($results['issue'] as $issue){
                                        $totalSale += $issue->base_amount;
                                        $totalSaleReturn += 0; 
                                        $totalSaleAmt += $issue->net_amount;
                                        $totalSaleRetAmt += 0;
                                        $saleRefundAmt += $issue->net_amount;
                                        $totalOutStanding += 0;
                                    ?>
                                    <tr>
                                        <td>{{$j++}}</td>
                                        <td>{{$issue->ip_id}}</td>
                                        <td>{{$issue->patient_name}}</td>
                                        <td>{{$issue->patient_addr}}</td>
                                        <td>{{$issue->company_name}}</td>
                                        <td>{{$issue->base_amount}}</td>
                                        <td>0</td>
                                        <td><span class="td_align_right">{{number_format($issue->net_amount,2)}}</span></td>
                                        <td>0</td>
                                        <td><span class="td_align_right">{{number_format($issue->net_amount, 2)}}</span></td>
                                    </tr>
                                    <?php }?>
                                    <tr>
                                        <td colspan="4"></td>
                                        <th><span class="td_align_right">Total</span></th>
                                        <td><strong class="td_align_right">{{number_format($totalSale,2)}}</strong></td>
                                        <td><strong class="td_align_right">{{number_format($totalSaleReturn,2)}}</strong></td>
                                        <td><strong class="td_align_right">{{number_format($totalSaleAmt,2)}}</strong></td>
                                        <td><strong class="td_align_right">{{number_format($totalSaleRetAmt,2)}}</strong></td>
                                        <td><strong class="td_align_right">{{number_format($totalOutStanding,2)}}</strong></td>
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
