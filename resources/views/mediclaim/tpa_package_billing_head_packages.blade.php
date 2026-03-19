@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li><a class="parent-item"
                            href="{{url('mediclaim/master/surgical-package')}}">TPA</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <!-- <form method="post" action="{{url('mediclaim/master/tpa-packages/'.$tpaId.'/bulk-upload-surgical-packages/'.$tpaTime)}}" enctype='multipart/form-data'>
                        @csrf
                        <div class="row table-padding">
                            <div class="row">
                                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-7"></div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group row">
                                        <label 
                                            class="col-sm-5">
                                            <a href="{{url('assets/sample-excels/mediclaim/company_surgical_package.xlsx')}}">Download Sample File</a>
                                        </label>
                                        <div class="col-sm-7">
                                            <input type="file" class="form-control" name="bulk_upload" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-info m-r-20">Upload</button>
                                            <a href="{{url('mediclaim/master/ipd-package/ipd-package-excel-import-export')}}" class="btn btn-info m-r-20">Excel Manage</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form> -->

                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>Sr.</th>
                                        <th> Packages </th>
                                        <?php  
                                            $wards = DB::table('ward_masters')->where('status',1)->orderBy('priority','ASC')->get();
                                            foreach($wards as $ward){?>
                                        <th> <?php echo $ward->name;?> </th>
                                        <?php }?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1;foreach($results as $result){

                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{$result->name}}</td>
                                        <?php  
                                            $wards = DB::table('ward_masters')->where('status',1)->orderBy('priority','ASC')->get();
                                            foreach($wards as $ward){
                                                $row = DB::table('mediclaim_surgical_packages')->select('id','package_price')->where(['billing_head_master_id'=>$biiling_head_id,'tpa_id'=>$tpaId,'package_id'=>$result->id,'ward_master_id'=>$ward->id])->first();
                                                if($row)
                                                {
                                                    $package_price = $row->package_price;
                                                }
                                                else
                                                {
                                                    $package_price = 0;
                                                }
                                            ?>
                                        <td> 
                                            <input type="text" 
                                            name="tpa_billing_head_package_ward_price" 
                                            id="tpa_billing_head_package_ward_price" 
                                            data-tpa_id="{{$tpaId}}"
                                            data-billing_head_id="{{$biiling_head_id}}"
                                            data-package_id="{{$result->id}}"
                                            data-ward_master_id="{{$ward->id}}"
                                            data-url="{{url('/mediclaim/master/tpa-packages/modify-tpa-billing-head-package-charge')}}"
                                            value="{{$package_price}}" 
                                            class="form-control tpa_billing_head_package_ward_price">
                                        </td>
                                        <?php }?>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{ $results->links() }}
                </div>
            </div>
        </div>
       
    </div>
</div>
@endsection()