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
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="
                    <?php if(@$id){?>
                        {{url('mediclaim/master/'.@$id.'/edit-define-group')}}
                    <?php }else{ ?>
                        {{url('mediclaim/master/store-define-group')}}
                    <?php }?>
                    " enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            @include('mediclaim/package_manager_menu')
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Group Name</label>
                                <div class="col-lg-4 col-md-4">
                                    <input type="text" class="form-control" name="group_name" required id="" placeholder=""  value="{{$result_row->group_name}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">SOC Name</label>
                                <div class="col-lg-4 col-md-4">
                                    <select class="select_class" name="soc_company_id" required>
                                        <option value="">~~ Select One ~~</option>
                                        <?php $soc_companys = DB::table('tpa_masters')->where(['dependent'=>NULL])->get()?>
                                        @foreach($soc_companys as $soc_company)
                                        <option value="{{$soc_company->id}}" <?php if($result_row->soc_company_id==$soc_company->id){ ?>selected <?php }?>}>{{$soc_company->credit_compay}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Compay Name </label>
                                <div class="col-lg-4 col-md-4">
                                    <!-- <select class="select_class" name="company_id[]" required multiple>
                                        <?php $companies = get_active_companys(); ?>
                                        @foreach($companies as $company)
                                        <option value="{{$company->id}}"
                                        <?php 
                                        if(in_array($company->id, explode(', ',$result_row->company_id))){?>
                                        selected
                                        <?php }?>
                                        >{{$company->credit_compay}}</option>
                                        @endforeach
                                    </select> -->
                                    <select class="select_class" name="company_id" required>
                                        <?php $companies = get_active_companys(); ?>
                                        @foreach($companies as $company)
                                        <option value="{{$company->id}}"<?php if($company->id==$result_row->company_id){?> selected <?php }?>
                                        >{{$company->credit_compay}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward Name</label>
                                <div class="col-lg-4 col-md-4">
                                    <!-- <select class="select_class" name="ward_master_id[]" required multiple>
                                        <?php $wards = get_active_ward_masters(); ?>
                                        @foreach($wards as $ward)
                                        <option value="{{$ward->id}}"
                                        <?php 
                                        if(in_array($ward->id, explode(', ',$result_row->ward_id))){?>
                                        selected
                                        <?php }?>
                                        >{{$ward->name}}</option>
                                        @endforeach
                                    </select> -->
                                    <select class="select_class" name="ward_master_id" required>
                                        <?php $wards = get_active_ward_masters(); ?>
                                        @foreach($wards as $ward)
                                        <option value="{{$ward->id}}"<?php if($ward->id==$result_row->ward_id){?> selected <?php }?>>{{$ward->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <a href="{{url('mediclaim/master/define-group')}}" class="btn btn-info m-r-20">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <div class="row service_charge">
            <div class="col-md-12">
                <!-- session services open -->
                <div class="card" >
                    <div class="card-body ">
                        <div class="table-scrollable opd_cart_list">
                                <table class="table table-striped table-hover full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>#</th>
                                            <th> Group Name	 </th>
                                            <th> SOC Name	 </th>
                                            <th> Status </th>
                                            <th> Created At </th>
                                            <th width="10%"> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        @php $i=1; @endphp
                                        @forelse($page_data['define_group'] as $define_group)
                                        <tr class="odd gradeX">

                                            <td>{{$i++}}</td>
                                            <td>{{$define_group->group_name}}</td>
                                            <td>{{$define_group->soc_company_name}}</td>
                                            <td>
                                                <a href="{{url('mediclaim/master/'.$define_group->id.'/define-group-status')}}">
                                                    @if($define_group->status==1)
                                                        Active
                                                    @else
                                                        In-Active
                                                    @endif
                                                </a>
                                            </td>
                                            <td>{{$define_group->created_at}}</td>
                                            <td><a href="{{url('mediclaim/master/'.$define_group->id.'/edit-define-group')}}" class="btn btn-info m-r-20">Edit</a></td>
                                        </tr>
                                        @empty
                                        
                                        <tr>
                                            <td colspan="9"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                        @endforelse
                                        <?php ?>
                                        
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
@endsection()