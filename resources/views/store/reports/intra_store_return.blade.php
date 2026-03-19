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
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        <label class='col-md-2' id="grn_no">Return No</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" name="return_no" id="return_no" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        @include('search_filters.store.intraStoreDepartment')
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
                                        <th> Return No</th>
                                        <th> Department</th>
                                        <th> Item	</th>
                                        <th> Unit	</th>
                                        <th> Batch/ Serial No	</th>
                                        <th> Model</th>
                                        <th> Total Qty.</th>
                                        <th> Return Qty.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                            $batch = DB::table('store_grn_batches')->select('sr_no','item_unit_name')->where(['batch_no'=>$result->batch_no])->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td>{{$result->return_no}}</td>
                                        <td>{{$result->depatment_name}}</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{$batch->item_unit_name}}</td>
                                        <td>{{$result->batch_no}} {{($batch->sr_no) ? '/'.$batch->sr_no : ''}}</td>
                                        <td>{{$result->model_no}}</td>
                                        <td>{{$result->total_qty}}</td>
                                        <td>{{$result->return_qty}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="19"><span>No Data Added Yet!!!</span></td>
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
