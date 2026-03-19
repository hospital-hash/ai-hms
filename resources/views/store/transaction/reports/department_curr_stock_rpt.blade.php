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
                    <div class="card-body">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.store.itemMaster')
                                        @include('search_filters.store.intraStoreDepartment')
                                        <div class="col-lg-2 col-md-2"></div>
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
                        @include('printModule.reportPrintHeader')
                        @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"
                                    id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr. No.</th>
                                        <th> Department</th>
                                        <th> Item Name</th>
                                        <th> Item Unit</th>
                                        <th> Batch</th>
                                        <th> Model</th>
                                        <th> Company	</th>
                                        <th> Quantity	</th>
                                        <th> Ptr Amt	</th>
                                        <th> Mrp Amt	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; if(count($results)>0){foreach($results as $result){ ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td>{{$result->department_name}}</td>
                                        <td>{{$result->item_name}}</td>
                                        <td>{{$result->item_unit_name}}</td>
                                        <td>{{$result->batch_no}}</td>
                                        <td>{{$result->model_no}}</td>
                                        <td>{{$result->company_name}}</td>
                                        <td>{{$result->total_quantity}}</td>
                                        <td>{{$result->ptr_amt}}</td>
                                        <td>{{$result->mrp_amt}}</td>
                                        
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
