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
                            <form method="post" action="{{url($page_data['store_url'])}}" id="save_grn_purchase_cart" autocomplete="off" class="submit_form">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Adjust. Type </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select name="adjustment_type" class="form-control">
                                            <option selected="selected" value="adjustment">Adjustment</option>
                                            <!-- <option value="loss">Loss</option>
                                            <option value="breakage">Breakage</option> -->
                                            <option value="consumption">Consumption</option>

                                        </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                        <input type="text" readonly class="form-control" name="department" value="Pharmacy">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Dep. Type
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="department_type" value="OP">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Item Name
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="batch_item_name" autocomplete="off" id="batch_item_name" required class="form-control batch_item_name">
                                            <input type="hidden" name="batch_item_id" id="batch_item_id" class="batch_item_id">
                                            <span class="show_batch_items"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label"> Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly class="form-control" name="adjustment_date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Batch
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control batch_no" required name="batch_no" readonly >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Exp Date
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control exp_date" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	PTR
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control ptr" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	MRP
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control mrp" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	System Qty
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control sys_qty" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Unit
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control unit" readonly>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Category
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control category" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">	Adjust Qty.
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control adjustment_quantity allow_only_mobile_number" name="adjustment_quantity" required>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">	Remarks
                                        </label>
                                        <div class="col-lg-2 col-md-2" required>
                                            <input type="text" class="form-control remarks" name="remarks">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        @if(@$results)
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Date	</th>
                                        <th nowrap> Bill / Receipt No		 </th>
                                        <th nowrap> Patient Name	 </th>
                                        <th nowrap> ID </th>
                                        <th nowrap> Discount	 </th>
                                        <th nowrap> Amount	 </th>
                                        <th nowrap> Bill Type	 </th>
                                        <th nowrap> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($results)>0)
                                    @foreach($results as $result)
                                    <tr>
                                        <td>#</td>
                                        <td>{{$result->bill_date}}</td>
                                        <td>
                                            <form method="post" action="{{url('pharmacy/transaction/sale/seles-return')}}" class="submit_form">
                                                @csrf
                                                <input type="hidden" value="{{$result->member_code}}" name="member_code">
                                                <input type="submit" class="btn btn-round btn-info" value="{{$result->receipt_no}}" name="receipt_no" />
                                            </form>
                                        </td>
                                        <td>{{$result->patient_name}}</td>
                                        <td>{{$result->member_code}}</td>
                                        <td>{{$result->discount_amt}}</td>
                                        <td>{{$result->collect_amt}}</td>
                                        <td>{{$result->payment_mode}}</td>
                                        <td><a class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('pharmacy/transaction/sale/grn-sale-print/'.$result->receipt_no)}}" target="blank">Print</a></td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="9" align="center"> No data Available.</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
