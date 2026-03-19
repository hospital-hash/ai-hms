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
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                    <form method="post" action="{{url('pharmacy/transaction/intra-store/store-intra-store-receive')}}" autocomplete="off" class="submit_form">
                        @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-lg-2 control-label">To Department</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select name="intra_store_id" class="form-control recive_intra_store_id">
                                            <option value="">Select</option>
                                            @forelse($results as $store)
                                            <option value="{{$store->intra_store_id}}" @if($post_data['intra_store_id']==$store->intra_store_id) selected @endif>{{get_ph_intra_store_by_id($store->intra_store_id)->name}}</option>
                                            @empty

                                            @endforelse
                                            
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-lg-2 control-label">Request Number</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select name="Ph_intra_store_request_against_issue_id" class="form-control Ph_intra_store_request_against_issue_id">
                                            
                                            <?php
                                            if($post_data['Ph_intra_store_request_against_issue_id']){
                                                $req_against_issues = DB::table('ph_intra_store_request_against_issues')->where(['status'=>0, 'to_department_id'=>$post_data['intra_store_id'], 'request_by_id'=>Auth()->User()->id])->get();
                                                foreach($req_against_issues as $req_against_issue){
                                            ?>
                                            <option value="{{$req_against_issue->id}}" @if($post_data['Ph_intra_store_request_against_issue_id']==$req_against_issue->id) selected @endif>{{$req_against_issue->requisition_no}}</option>
                                            <?php } }else{ ?>
                                            <option value="">~~Select One~~</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2"></div>
                                    <div class="col-lg-2 col-md-2">
                                        @if(!$post_data)
                                        <input type="hidden" name="check_status" value="0">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                         </div>
                        <div class="table-scrollable return_response">
                            
                        </div>
                        </form>
                    </div>
                </div>
                @if($post_data)
                <form method="post" action="{{url('pharmacy/transaction/intra-store/store-intra-store-receive')}}" autocomplete="off" class="submit_form">
                        @csrf
                    <input type="hidden" name="intra_store_id" value="{{$post_data['intra_store_id']}}">
                    <input type="hidden" name="Ph_intra_store_request_against_issue_id" value="{{$post_data['Ph_intra_store_request_against_issue_id']}}">
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap>
                                        <input type="checkbox" name="all_issue_data[]" class="all_issue_data all_issue_data_{{$result->issue_no}}" id="" value="{{$result->issue_no}}" data-issue_no="{{$result->issue_no}}"> &nbsp;All
                                    </th>
                                    <th>Item</th>
                                    <th>Receive Quantity(Loose)</th>
                                    <th>Rack</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($sub_results as $sub_result)
                                    <tr>
                                    <td>
                                    <input type="hidden" value="{{$sub_result->order_id}}" id="issue_order_no_{{$sub_result->issue_no}}" name="issue_order_id[]" class="issue_order_no issue_order_no_{{$sub_result->issue_no}}" data-issue_no="{{$sub_result->issue_no}}">
                                        <!-- <input type="checkbox" value="{{$sub_result->order_id}}" id="issue_order_no_{{$sub_result->issue_no}}" name="issue_order_id[]" class="issue_order_no issue_order_no_{{$sub_result->issue_no}}" data-issue_no="{{$sub_result->issue_no}}"> -->
                                    </td>
                                    <td>{{$sub_result->item_name}}</td>
                                    <td>{{$sub_result->loose}}	</td>
                                    <td>	</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> 
                    <br>      
                    <div class="row">
                        <div class="form-group row">
                            <div class="col-lg-10 col-md-10"></div>
                            <div class="col-lg-2 col-md-2">
                                <input type="hidden" name="check_status" value="1">
                                <button type="submit" class="btn btn-info m-r-20" style="float:right;">Save</button>
                            </div>
                        </div>
                    </div>
                </form>  
                @endif
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
    </div>
</div>
<br><br>
@endsection()
