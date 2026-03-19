@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'Report';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> Report</li>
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
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class="col-lg-2 col-md-2 control-label">Status
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="status">
                                                <option value="">All</option>
                                                <option value="1">Clear</option>
                                                <option value="0">Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        
                                        <div class="col-lg-8 col-md-8"></div>
                                      
                                        <div class="col-lg-4 col-md-4">
                                            <div style="float:right;">
                                                <button type="submit" class="btn btn-info m-r-20" >Submit</button>
                                                <a href="javascript:void(0)" class="btn btn-default" onclick="print_function('sale_print_receipt')">Print</a>
                                                <a href="javascript:void(0)" class="btn btn-info m-r-20">Excel</a>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Request No		</th>
                                        <th nowrap> Requested Date			 </th>
                                        <th nowrap> Class </th>
                                        <th nowrap> Status </th>
                                        <th nowrap> Remark	 </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1;
                                        if(count($results)>0){
                                            foreach($results as $result){
                                                $sub_results = DB::table('ph_intra_store_requisition_carts')->where('requisition_no',$result->requisition_no)->get();
                                    ?>
                                    <tr>
                                        <td>{{$i++;}}
                                        <td>{{$result->requisition_no}}</td>
                                        <td>{{$result->created_at}}</td>
                                        <td>{{$result->intra_store_name}}</td>
                                        <td>
                                            {{($result->status==1) ? 'Clear': 'Pending'}}
                                        </td>
                                        <td>{{$result->remarks}}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <div class="table-scrollable" id="sale_print_receipt">
                                                <table class="table table-striped table-hover full-width"
                                                    id="example4">
                                                    <thead>
                                                        <tr class="theade_tr_style" style="font-size: 12px;">
                                                            <th nowrap>Item Name		 </th>
                                                            <th nowrap>Requested qty			</th>
                                                            <th nowrap> Description </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                            if(count($sub_results)>0){
                                                                foreach($sub_results as $sub_result){
                                                        ?>
                                                        <tr>
                                                            <td>{{$sub_result->item_name}}</td>
                                                            <td>{{$sub_result->req_pack_quantity}}</td>
                                                            <td>{{$sub_result->item_category}}</td>
                                                        </tr>
                                                        <?php } } else{?>
                                    <tr>
                                        <td colspan="14">No Data Found</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                                        </td>
                                    </tr>
                                    <?php } } else{?>
                                    <tr>
                                        <td colspan="14">No Data Found</td>
                                    </tr>
                                    <?php }?>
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
<br><br>
<br><br>
<br><br>
@endsection()
