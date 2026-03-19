@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-md-2">Satus</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class" name="status">
                                                <option value="">All</option>
                                                <option value="0">Created</option>
                                                <option value="1">Authorize 1</option>
                                                <option value="2">Authorize 2</option>
                                                <option value="4">Rejected 1</option>
                                                <option value="4">Rejected 2</option>
                                                <option value="3">Release</option>
                                                <option value="">GRN</option>
                                                <option value="">Amend PO</option>
                                            </select>
                                        </div>
                                        <label class="col-md-2">PO Number</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="po_no" class="form-control">
                                        </div>
                                        @include('search_filters.from_date')
                                        
                                        
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.to_date')
                                        <div class="col-lg-6 col-md-6"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-default">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            
                        </div>
                        <div class="table-scrollable print_receipt" id="sale_print_receipt">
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
                                        <th> Sr. No.</th>
                                        <th> PO No</th>
                                        <th> Vendor</th>
                                        <th> Created By</th>
                                        <th> Status</th>
                                        <th> Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td>{{$result->po_no}}</td>
                                        <td>{{$result->vendor_name}}</td>
                                        <td>{{$result->created_by_name}}</td>
                                        <td>
                                            <?php 
                                                echo ($result->status==0) ? 'Pending' : '';
                                                echo ($result->status==1) ? 'Approve Level 1' : '';
                                                echo ($result->status==2) ? 'Approve Level 2' : '';
                                                echo ($result->status==3) ? 'Release PO' : '';
                                                echo ($result->status==4) ? 'Reject' : '';
                                            ?>
                                        </td>
                                        <td>{{$result->created_at}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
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
@endsection()
