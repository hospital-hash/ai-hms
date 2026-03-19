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
                                @include('search_filters.from_date')
                                @include('search_filters.to_date')
                                <label for="receipt_type" class="col-lg-2 col-md-2 control-label">Receipt Type  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="receipt_type"  id="receipt_type">
                                        <option value="">~~ All ~~</option>
                                        <option value="opd" <?php if($postData['receipt_type']=='opd'){ echo 'selected';}?> >OPD</option>
                                        <option value="ipd" <?php if($postData['receipt_type']=='ipd'){ echo 'selected';}?> >IPD</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Cancel Receipt No  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="cancel_receipt_no" value="{{$postData['cancel_receipt_no']}}">
                                </div>
                                <div class="col-lg-7 col-md-7"></div>
                                <div class="col-lg-1 col-md-1">
                                    <input type="submit" class="btn btn-info m-r-20" value="Search">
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
                                        <th> Cancel Receipt No	 </th>
                                        <th> Total Amt	 </th>
                                        <th> Discount </th>
                                        <th> Paid </th>
                                        <th> Due </th>
                                        <th> Payment Mode </th>
                                        <th>Remarks</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($page_data['results'])>0)
                                    @foreach($page_data['results'] as $result)
                                    <tr>
                                        <td>{{$result->uhid}}</td>
                                        <td>{{$result->ipid_opid_other_id}}</td>
                                        <td>{{$result->receipt_no}}</td>
                                        <td>{{$result->cancelation_no}}</td>
                                        <td>{{$result->total_amount}}</td>
                                        <td>{{$result->discount_amt}}</td>
                                        <td>{{$result->paid_amount}}</td>
                                        <td>{{$result->due_amount}}</td>
                                        <td>{{$result->payment_mode}}</td>
                                      
                                        <td>{{$result->remarks}}</td>
                                        <td>{{$result->created_by_name}}</td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="12" align="center"> No Data Found </td>
                                    </tr>
                                    @endif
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