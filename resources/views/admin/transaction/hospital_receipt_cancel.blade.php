@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                            
                                <label for="receipt_type" class="col-lg-2 col-md-2 control-label">Receipt Type  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="receipt_type"  id="receipt_type" required>
                                        <option value="">~~ Select One ~~</option>
                                        <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                        <option value="ipd" <?php if($postData['receipt_type']=='ipd'){ echo 'selected';}?> >IPD</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Receipt No  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="receipt_no" value="{{$postData['receipt_no']}}">
                                </div>
                                <div class="col-lg-3 col-md-3">
                                    <input type="submit" class="btn btn-info m-r-20" value="GO">
                                </div>
                            </div>
                           
                        </div>
                    </div>
    
               </form>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> UHID </th>
                                        <th> ID	 </th>
                                        <th> Receipt No	 </th>
                                        <th> Receipt Date	 </th>
                                        <th> Total Amt	 </th>
                                        <th> Discount </th>
                                        <th> Paid </th>
                                        <th> Refund	 </th>
                                        <th> Due </th>
                                        <th> Payment Mode </th>
                                        <th>Remarks</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($page_data['result'])
                                    <form action="{{url('admin/transaction/reopen/cancel-hospital-receipt')}}" method="post">
                                        @csrf
                                        <input type="hidden" name="const_type" value="{{$postData['receipt_type']}}">
                                        <input type="hidden" name="receipt_no" value="{{$postData['receipt_no']}}">
                                    <tr>
                                        <td>{{$page_data['result']->uhid}}</td>
                                        <td>
                                            {{$page_data['result']->opid}}  <!-- for opd   -->
                                            {{$page_data['result']->ipid}}  <!-- for ipd   -->
                                        </td>
                                        <td>{{$page_data['result']->receipt_no}}</td>
                                        <td>{{$page_data['result']->created_at}}</td>
                                        <td>
                                            {{$page_data['result']->total_charge}}  <!-- for opd   -->
                                            {{$page_data['result']->credit_amount}} <!-- for ipd   -->
                                        </td>
                                        <td>
                                            {{$page_data['result']->net_discount_amount}}   <!-- for opd   -->
                                            {{$page_data['result']->discount_amt}}  <!-- for ipd   -->
                                        </td>
                                        <td>
                                            {{$page_data['result']->paid_amt}}  <!-- for opd   -->
                                            {{$page_data['result']->credit_amount}}  <!-- for ipd   -->
                                        </td>
                                        <td>0</td>
                                        <td>
                                            @if($postData['receipt_type']=='opd')
                                            {{$page_data['result']->balance_amt}}
                                            @endif
                                        </td>
                                        <td>{{$page_data['result']->payment_mode}}</td>
                                        <td><input type="text" name="remarks" class="form-control"></td>
                                        <td><input type="submit" class="btn btn-info m-r-20" value="Cancel"></td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="12" align="center"> No Data Found </td>
                                    </tr>
                                    @endif
                                    <form>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()