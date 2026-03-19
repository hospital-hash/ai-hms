@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('master-panel/hidden-urls')}}">
                        @csrf
                        <div class="row">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">PIN Code </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control pin_code" name="pin_code"  id="pin_code" value="{{@$post_data['pin_code']}}">
                                    <!-- <span class="patient_list"></span> -->
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                    <?php if($post_data){?>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        <table class="table table-striped table-hover full-width">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap>#</th>
                                    <th nowrap>Roles</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; 
                                    if(count($results)>0){foreach($results as $result){
                                    $role = DB::table('roles')->where(['id'=>$result->role_id])->first();
                                    $child_modules = DB::table('role_modules')->where(['role_id'=>$role->id])->where('parent_id','=',NULL)->get();
                                ?>
                                <tr class="odd gradeX">
                                    <td nowrap>{{@$i++}}</td>
                                    <td nowrap>{{@$role->name}}</td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <table class="table table-striped table-hover full-width">
                                            <thead>
                                                <tr class="theade_tr_style">
                                                    <th scope="col"></th>
                                                    <th scope="col">Modules</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $j=1; 
                                                    foreach($child_modules as $child_module){
                                                    $sub_child_menus =  DB::table('role_modules')->where('parent_id', '=', $child_module->id)->get();
                                                ?>
                                                <tr>
                                                    <th scope="row">{{$j++}}</th>
                                                    <td>{{$child_module->name}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">
                                                        <table class="table table-striped table-hover full-width">
                                                            <thead>
                                                                <tr class="theade_tr_style">
                                                                    <th scope="col"></th>
                                                                    <th scope="col">Menu Name</th>
                                                                    <th scope="col">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php 
                                                                    $k=1; 
                                                                    foreach($sub_child_menus as $sub_child_menu){
                                                                    $sub_sub_child_menus = DB::table('role_modules')->where('parent_id', '=', $sub_child_menu->id)->get();
                                                                ?>
                                                                <tr>
                                                                    <th scope="row">{{$k++}}</th>
                                                                    <td>{{$sub_child_menu->name}} {{$child_module->name}}</td>
                                                                    <td>
                                                                    <?php if(count($sub_sub_child_menus)>0){ echo ""; }else{?>
                                                                    <form action="{{url('manage-link-module-status')}}" method="post" style="border-bottom:1px solid #fff">
                                                                        @csrf
                                                                        <input type="hidden" value='{{$child_module->id}}' name="role_module_id">
                                                                        <button type="submit" class="{{($child_module->status==1) ? 'btn btn-info m-r-20' : 'btn btn-danger btn-xs' }}">{{($child_module->status==1) ? 'Active' : 'In-Active' }}</button>
                                                                    </form>
                                                                    <?php }?>
                                                                    </td>
                                                                </tr>
                                                                <?php $l=1; if(count($sub_sub_child_menus)>0){ ?>
                                                                <tr>
                                                                    <td colspan="2">
                                                                    <table class="table table-striped table-hover full-width">
                                                                        <thead>
                                                                            <tr class="theade_tr_style">
                                                                                <th scope="col">#</th>
                                                                                <th scope="col">Menu Name	</th>
                                                                                <th scope="col">Action</th>
                                                                                
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php foreach($sub_sub_child_menus as $sub_sub_child_menu){?>
                                                                            <tr>
                                                                                <th scope="row">{{$l++}}</th>
                                                                                <td>{{$sub_sub_child_menu->name}}</td>
                                                                                <td>
                                                                                <form action="{{url('manage-link-module-status')}}" method="post" style="border-bottom:1px solid #fff">
                                                                                    @csrf
                                                                                    <input type="hidden" value='{{$sub_sub_child_menu->id}}' name="role_module_id">
                                                                                    <button type="submit" class="{{($sub_sub_child_menu->status==1) ? 'btn btn-info m-r-20' : 'btn btn-danger btn-xs' }}">{{($sub_sub_child_menu->status==1) ? 'Active' : 'In-Active' }}</button>
                                                                                </form>
                                                                                </td>
                                                                            </tr>
                                                                            <?php }?>
                                                                            
                                                                        </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <?php } } ?>
                                                            </tbody>
                                                        </table> 
                                                    </td>
                                                </tr>
                                                <?php }?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <?php } }else{?>
                                <tr>
                                    <td colspan="14" align="center"><span>No Data Added Yet!!!</span></td>
                                </tr>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                    <?php }else{?>
                    <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th nowrap>#</th>
                                    <th nowrap> Service Name</th>
                                    <th nowrap> Request Parameters</th>
                                    <th nowrap> Action	</th>
                                </tr>
                            </thead>
                            <tbody class="opd_table_response_data">
                                <form method="post" action="{{url('master-panel/daily-ipd-autopost-services')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">1</td>
                                    <td nowrap="nowrap">Auto Post IPD Services</td>
                                    <td nowrap="nowrap">
                                        Post Date: <input type="text" class="form-control mdl-textfield__input" name="post_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>" style="width:150px; display:inline;">
                                    </td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <form method="post" action="{{url('master-panel/at-a-glance-email')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">2</td>
                                    <td nowrap="nowrap">At A Glance Report Email</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <!-- <form method="post" action="{{url('master-panel/hospital-day-book-email')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">3</td>
                                    <td nowrap="nowrap">Hospital Day Book Email</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <form method="post" action="{{url('master-panel/pharmacy-day-book-email')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">4</td>
                                    <td nowrap="nowrap">Pharmacy Day Book Email</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form> -->
                                <form method="post" action="{{url('master-panel/hospital-daily-collection')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">4</td>
                                    <td nowrap="nowrap">Hospital Daily Collection</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <form method="post" action="{{url('master-panel/pharmacy-daily-collection')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">4</td>
                                    <td nowrap="nowrap">Pharmacy Daily Collection</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">5</td>
                                    <td nowrap="nowrap">Manage Soc Excel Import, Export</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <a href="{{url('admin/master/soc-bulk-upload-export')}}" class="btn btn-info m-r-20">View</a>
                                    </td>
                                </tr>
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">6</td>
                                    <td nowrap="nowrap">Manage IPD Package Excel Import, Export</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <a href="{{url('mediclaim/master/ipd-package/ipd-package-excel-import-export')}}" class="btn btn-info m-r-20">View</a>
                                    </td>
                                </tr>
                                <form method="post" action="{{url('master-panel/store-daily-pharmacy-stock')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">7</td>
                                    <td nowrap="nowrap">Pharmacy Current Stock</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                                <form method="post" action="{{url('master-panel/store-daily-store-stock')}}">
                                @csrf
                                <tr class="odd gradeX">
                                    <td nowrap="nowrap">7</td>
                                    <td nowrap="nowrap">Store Current Stock</td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">
                                        <button type="submit" class="btn btn-info m-r-20">Send</button>
                                    </td>
                                </tr>
                                </form>
                            </tbody>
                        </table>
                    </div>    
                    <?php }?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection()