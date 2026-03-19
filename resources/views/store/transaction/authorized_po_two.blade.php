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
                    <div class="card-body">
                        <form action="{{url('store/transaction/purchase/store-authorized-po-two')}}" method="post">
                            @csrf()
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width"  id="example4">
                                    <thead>
                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                            <th nowrap> Sr No</th>
                                            <th nowrap> PO No.	</th>
                                            <th nowrap> Vendor</th>
                                            <th nowrap>Vendor Code	</th>
                                            <th nowrap> Address</th>
                                            <th nowrap>City</th>
                                            <th nowrap> Contact No	 </th>
                                            <th nowrap> Remarks/Purpose </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i=1; 
                                            if(count($page_data['create_po'])>0)
                                            {
                                                foreach($page_data['create_po'] as $result)
                                                {
                                        ?>
                                        <tr>
                                            <td>{{$i++}} <input type="checkbox" name="po_id[]" value="{{$result->id}}"></td>
                                            <td><a href="javascript:void(0)">{{$result->po_no}}</a></td>
                                            <td>{{$result->vendor_name}}</td>
                                            <td>{{$result->vendor_id}}</td>
                                            <td>{{get_store_vendor_master_by_code($result->vendor_id)->address}}</td>
                                            <td>{{get_city_by_id(get_store_vendor_master_by_code($result->vendor_id)->city)->name}}</td>
                                            <td>{{get_store_vendor_master_by_code($result->vendor_id)->mobile_no}}</td>
                                            <td>{{$result->remarks}}</td>
                                        </tr>
                                        <?php } }?>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2">Remarks</label>
                                    <div class="col-lg-8 col-md-8">
                                        <input type="text" name="remarks" class="form-control" required>
                                    </div>
                                    <div class="col-lg-2 col-md-2">
                                        <button type="submit" name="action" value="Approved" class="btn btn-info btn-xs">Approve</button>
                                        <button type="submit" name="action" value="Rejected" class="btn btn-info btn-xs">Reject</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
