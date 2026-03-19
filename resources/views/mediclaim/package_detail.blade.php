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
                        {{url('mediclaim/master/'.@$id.'/edit-package-detail')}}
                    <?php }else{ ?>
                        {{url('mediclaim/master/store-package-detail')}}
                    <?php }?>
                    " group_codeenctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            @include('mediclaim/package_manager_menu')
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Group Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class group_code_for_package" name="group_code"  required>
                                        <option value="">~~ Select One ~~</option>
                                        @foreach($page_data['define_group'] as $define_group)
                                        <option value="{{$define_group->group_code}}" <?php if($result_row->group_code==$define_group->group_code){ ?>selected <?php }?>}>{{$define_group->group_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Package Name</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class package_id" name="package_id" required>
                                        <option value="">~~ Select One ~~</option>
                                        <?php 
                                            $packageDefine = DB::table('mediclaim_define_packages')->where(['id'=>$result_row->package_id])->first();
                                            if($packageDefine){
                                        ?>
                                        <option value="{{$packageDefine->id}}" selected>{{$packageDefine->package_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Total Charge</label>
                                <div class="col-lg-2 col-md-2">
                                    <input class="form-control" name="total_charge" required value="{{$result_row->total_charge}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Efective Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="efective_date"  id="date" value="<?php if(@$result_row->efetive_date){echo @$result_row->efetive_date;}else{echo date('d-m-Y',time());}?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Ward</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="select_class" name="ward_master_id" required>
                                        <?php $wards = get_active_ward_masters(); ?>
                                        @foreach($wards as $ward)
                                        <option value="{{$ward->id}}"<?php if($ward->id==$result_row->ward_id) {?>selected<?php }?>
                                        >{{$ward->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Hospital Charge</label>
                                <div class="col-lg-2 col-md-2">
                                    <input class="form-control" name="hospital_charge" value="{{$result_row->hospital_charge}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">LOS</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="los" value="{{$result_row->los}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Is Active</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="checkbox" name="status" value="1" <?php if($result_row->status==1) {?>checked<?php }?>>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Pharmacy Charge</label>
                                <div class="col-lg-2 col-md-2">
                                    <input class="form-control" name="pharmacy_charge" value="{{$result_row->pharmacy_charge}}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name="remarks" value="{{$result_row->remarks}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"></label>
                                <div class="col-lg-2 col-md-2">
                                   
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Implants Charge</label>
                                <div class="col-lg-2 col-md-2">
                                    <input class="form-control" name="implants_charge">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20 form_submit_button">Submit</button>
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
                                            <th> Package Name	 </th>
                                            <th> Date	 </th>
                                            <th> Ward	 </th>
                                            <th> Total Charge	 </th>
                                            <th> Hospi Charge	 </th>
                                            <th> Pharm Charge	 </th>
                                            <th> Status </th>
                                            <th> Created At </th>
                                            <th width="10%"> Action </th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart_tbody">
                                        @php $i=1; @endphp
                                        @forelse($page_data['package_detail'] as $package_detail)
                                        <tr class="odd gradeX">

                                            <td>{{$i++}}</td>
                                            <td>{{$package_detail->group_name}}</td>
                                            <td>{{$package_detail->package_name}}</td>
                                            <td>{{$package_detail->efetive_date}}</td>
                                            <td>{{$package_detail->ward_name}}</td>
                                            <td>{{$package_detail->total_charge}}</td>
                                            <td>{{$package_detail->hospital_charge}}</td>
                                            <td>{{$package_detail->pharmacy_charge}}</td>
                                            <td>
                                                <a href="javascript:void(0)">
                                                    @if($package_detail->status==1)
                                                        Active
                                                    @else
                                                        In-Active
                                                    @endif
                                                </a>
                                            </td>
                                            <td>{{$package_detail->created_at}}</td>
                                            <td><a href="{{url('mediclaim/master/'.$package_detail->id.'/edit-package-detail')}}" class="btn btn-info m-r-20">Edit</a></td>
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