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
                                        <label class="col-lg-2 col-md-2 control-label">Status</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="status" class="form-control">
                                                <option value="" >All</option>
                                                <option value="1" <?php if(@$post_data['status']=='1'){echo 'selected';}?> >Active</option>
                                                <option value="0" <?php if(@$post_data['status']=='0'){echo 'selected';}?> >In-Active</option>
                                            </select>
                                        </div>
                                        @include('search_filters.store.itemMaster')
                                        @include('search_filters.store.item_type_master')
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Assets</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="assets" class="form-control">
                                                <option value="" >All</option>
                                                <option value="yes" <?php if($post_data['assets']=='yes'){echo 'selected';}?> >Yes</option>
                                                <option value="no" <?php if($post_data['assets']=='no'){echo 'selected';}?> >No</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 col-md-6"></div>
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
                                        <th> Item Name</th>
                                        <th> Item Type</th>
                                        <th> Unit</th>
                                        <th> Assets</th>
                                        <th> Applicable Status</th>
                                        <th> Company	</th>
                                        <th> User	</th>
                                        <th> Date	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; if(count($results)>0){foreach($results as $result){ ?>
                                    <tr class="odd gradeX">
                                        <td>
                                            {{$i++}}
                                        </td>
                                        <td nowrap>{{$result->item_name}}</td>
                                        <td nowrap>{{$result->item_type_name}}</td>
                                        <td nowrap>{{$result->store_unit_name}}</td>
                                        <td nowrap>{{($result->assets=="yes") ? 'Assets' : "Non-Assets"}}</td>
                                        <td nowrap>{{($result->assets_status=="not_applicable") ? 'Not Applicable' : "Applicable"}}</td>
                                        <td nowrap>{{$result->company_name}}</td>
                                        <td nowrap>{{$result->created_by_name}}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        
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
