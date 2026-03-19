@extends('layouts/app')

@section('body_container')
@php error_reporting(0); @endphp
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <form method="post" 
        @if(@$code)
        action="{{url('admin/transaction/'.@$code.'/update-role-define-master')}}"
        @else
        action="{{url('admin/transaction/store-role-define-master')}}"
        @endif
         enctype='multipart/form-data'>
        @csrf
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-6 col-sm-6">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent5">
                        <div class="row">
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                    <div class="form-group row">
                                        <label for="horizontalForm"
                                            class="col-sm-3 control-label">Role Name </label>
                                        <div class="col-sm-9">
                                            <input type="text" class="form-control" name="role_name" value="{{$page_data['user_role']->name}}" placeholder="Role Name" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                    <div class="form-group">
                                        <div class="offset-md-3 col-md-9">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Back</a>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                   
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th>#</th>
                                    <th> Roll Name	 </th>
                                    <th> Create At </th>
                                    <th> Edit </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i=1; if(count($page_data['user_roles'])>0){foreach($page_data['user_roles'] as $user_role){
                                ?>
                                <tr class="odd gradeX">
                                    <td>{{@$i++}}</td>
                                    <td>{{$user_role->name}}</td>
                                    <td>{{$user_role->created_at}}</td>
                                    <td>
                                        <a href="{{url('admin/transaction/'.$user_role->code.'/edit-role-define-master')}}" class="btn btn-info m-r-20">Edit</a>
                                    </td>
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
            <div class="col-md-6 col-sm-6">
                <div class="card card-box">
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <thead>
                                <tr class="theade_tr_style">
                                    <th><input type="checkbox" name="system" class="all_medical_system"> Medical Support System 	 </th>
                                    <th> Save <input type="checkbox" name="save" id="save" class="all_save_medical_system"> </th>
                                    <th> Edit <input type="checkbox" name="edit" id="edit" class="all_edit_medical_system"></th>
                                    <th> Delete <input type="checkbox" name="delete" id="delete" class="all_delete_medical_system"></th>
                                    <th> Print <input type="checkbox" name="print" id="print" class="all_print_medical_system"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- first loop start here -->
                                <?php 
                                    $i=1; if(count($page_data['roles'])>0){foreach($page_data['roles'] as $role){
                                    $r_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id])->first();
                                    
                                ?>
                                <tr class="odd gradeX">
                                    <td style="width: 150%;"> 
                                        <input type="checkbox" name="role_id[]" class="roles" value="{{$role->id}}" data-role_id="{{$role->id}}"
                                        {{ ($r_ur) ? 'checked' : ''; }}
                                        >
                                        <span class="role_name" data-role_id="{{$role->id}}">&nbsp;&nbsp;&nbsp;{{$role->name}}</span>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="save_role_id_{{$role->id}}" class="save_roles" data-role_id="{{$role->id}}">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="edit_role_id_{{$role->id}}" class="edit_roles" data-role_id="{{$role->id}}">
                                    </td>
                                    <td><input type="checkbox" name="delete_role_id_{{$role->id}}" class="delete_roles" data-role_id="{{$role->id}}"></td>
                                    <td><input type="checkbox" name="print_role_id_{{$role->id}}" class="print_roles" data-role_id="{{$role->id}}"></td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="display:none" id="role_modules_{{$role->id}}">
                                        <div class="table-scrollable">
                                            <table class="table table-striped table-hover full-width"
                                                id="example4">
                                                <!-- second loop start here -->
                                                <tbody>
                                                    <?php 
                                                    $role_modules = DB::table('role_modules')->where(['role_id'=>$role->id,'parent_id'=>NULL])->get(); 
                                                    if(count($role_modules)>0){foreach($role_modules as $role_module){
                                                        $rm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$role_module->id])->first();
                                                    ?>
                                                    <tr class="odd gradeX">
                                                        <td style="width: 64%;">
                                                            <input type="checkbox" name="role_modules[]" value="{{$role_module->id}}" class="role_modules roles_{{$role->id}}" data-role_module_id="{{$role_module->id}}"
                                                            {{ ($rm_ur) ? 'checked' : ''; }}
                                                            >
                                                            <span class="role_module_name" data-role_module_id="{{$role_module->id}}">&nbsp;&nbsp;&nbsp; {{$role_module->name}}</span>
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" class="save_role_modules save_roles_{{$role->id}}" data-role_module_id="{{$role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" class="edit_role_modules edit_roles_{{$role->id}}" data-role_module_id="{{$role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" class="delete_role_modules delete_roles_{{$role->id}}" data-role_module_id="{{$role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" class="print_role_modules print_roles_{{$role->id}}" data-role_module_id="{{$role_module->id}}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5" style="display:none" id="sub_role_modules_{{$role_module->id}}">
                                                            <div class="table-scrollable">
    <table class="table table-striped table-hover full-width"
        id="example4">
        <tbody>
            <!-- third loop start here -->
            <?php 
            $child_role_modules = DB::table('role_modules')->where(['parent_id'=>$role_module->id])->get(); 
            if(count($child_role_modules)>0){foreach($child_role_modules as $child_role_module){
                $crm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$child_role_module->id])->first();
            ?>
            <tr class="odd gradeX">
                <td style="width: 64%;">
                    <input type="checkbox" name="child_role_modules[]" value="{{$child_role_module->id}}" class="child_role_modules roles_{{$role->id}} role_modules_{{$role_module->id}}" data-child_role_module_id="{{$child_role_module->id}}"
                    {{ ($crm_ur) ? 'checked' : ''; }}
                    > 
                    <span class="child_role_module_name" data-child_role_module_id="{{$child_role_module->id}}">&nbsp;&nbsp;&nbsp; <a href="javascript:void(0)">{{$child_role_module->name}}</a></span>
                </td>
                <td>
                    <input type="checkbox" name="print_role_module_id_{{$child_role_module->id}}" class="save_child_role_modules save_roles_{{$role->id}} save_role_modules_{{$role_module->id}}" data-child_role_module_id="{{$child_role_module->id}}">
                </td>
                <td>
                    <input type="checkbox" name="print_role_module_id_{{$child_role_module->id}}" class="edit_child_role_modules edit_roles_{{$role->id}} edit_role_modules_{{$role_module->id}}" data-child_role_module_id="{{$child_role_module->id}}">
                </td>
                <td>
                    <input type="checkbox" name="print_role_module_id_{{$child_role_module->id}}" class="delete_child_role_modules delete_roles_{{$role->id}} delete_role_modules_{{$role_module->id}}" data-child_role_module_id="{{$child_role_module->id}}">
                </td>
                <td>
                    <input type="checkbox" name="print_role_module_id_{{$child_role_module->id}}" class="print_child_role_modules print_roles_{{$role->id}} print_role_modules_{{$role_module->id}}" data-child_role_module_id="{{$child_role_module->id}}">
                </td>
            </tr>
            <tr>
                <td colspan="5" style="display:none" id="sub_child_role_modules_{{$child_role_module->id}}">
                    <div class="table-scrollable">
                        <table class="table table-striped table-hover full-width"
                            id="example4">
                            <tbody>
                                <!-- fourth loop start here -->
                                <?php 
                                $sub_child_role_modules = DB::table('role_modules')->where(['parent_id'=>$child_role_module->id])->get(); 
                                if(count($sub_child_role_modules)>0)
                                {
                                    foreach($sub_child_role_modules as $sub_child_role_module)
                                    {
                                    $scrm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$sub_child_role_module->id])->first();
                                ?>
                                <tr class="odd gradeX">
                                    <td style="width: 65%;">
                                        <input type="checkbox" name="sub_child_role_module[]" value="{{$sub_child_role_module->id}}" class="sub_child_role_modules roles_{{$role->id}} role_modules_{{$role_module->id}} sub_child_role_modules_{{$sub_child_role_module->id}}"
                                        data-sub_child_role_module_id="{{$sub_child_role_module->id}}"
                                        {{ ($scrm_ur) ? 'checked' : ''; }}
                                        > 
                                        <span class="sub_child_role_module_name" data-sub_child_role_module_id="{{$sub_child_role_module->id}}">&nbsp;&nbsp;&nbsp; <a href="javascript:void(0)"> {{$sub_child_role_module->name}}</a></span>
                                    </td>
                                    <td>
                                        <input type="checkbox" name="print_role_module_id_{{$sub_child_role_module->id}}" class="save_sub_child_role_modules save_roles_{{$role->id}} save_role_modules_{{$role_module->id}} save_child_role_modules_{{$child_role_module->id}}">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="print_role_module_id_{{$sub_child_role_module->id}}" class="edit_sub_child_role_modules edit_roles_{{$role->id}} edit_role_modules_{{$role_module->id}} edit_child_role_modules_{{$child_role_module->id}}">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="print_role_module_id_{{$sub_child_role_module->id}}" class="delete_sub_child_role_modules delete_roles_{{$role->id}} delete_role_modules_{{$role_module->id}} delete_child_role_modules_{{$child_role_module->id}}">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="print_role_module_id_{{$sub_child_role_module->id}}" class="print_sub_child_role_modules print_roles_{{$role->id}} print_role_modules_{{$role_module->id}} print_child_role_modules_{{$child_role_module->id}}">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" style="display:none;" id="sub_sub_child_role_modules_{{$sub_child_role_module->id}}">
                                        <div class="table-scrollable">
                                            <table class="table table-striped table-hover full-width"
                                                id="example4">
                                                <tbody>
                                                    <!-- fourth loop start here -->
                                                    <?php 
                                                    $sub_sub_child_role_modules = DB::table('role_modules')->where(['parent_id'=>$sub_child_role_module->id])->get(); 
                                                    if(count($sub_sub_child_role_modules)>0)
                                                    {
                                                        foreach($sub_sub_child_role_modules as $sub_sub_child_role_module)
                                                        {
                                                        $sscrm_ur = DB::table('user_roles')->where(['code'=>$code,'role_id'=>$role->id,'role_module_id'=>$sub_sub_child_role_module->id])->first();
                                                    ?>
                                                    <tr class="odd gradeX">
                                                        <td style="width: 65%;">
                                                            <input type="checkbox" name="sub_sub_child_role_module[]" value="{{$sub_sub_child_role_module->id}}" class="sub_sub_child_role_module roles_{{$role->id}} role_modules_{{$role_module->id}}
                                                            sub_sub_child_role_modules_{{$sub_child_role_module->id}}"
                                                            {{ ($sscrm_ur) ? 'checked' : ''; }}
                                                            > &nbsp;&nbsp;&nbsp; <a href="javascript:void(0)">{{$sub_sub_child_role_module->name}}</a>
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_{{$sub_sub_child_role_module->id}}" class="save_sub_sub_child_role_modules save_roles_{{$role->id}} save_role_modules_{{$role_module->id}} save_sub_child_role_modules_{{$sub_child_role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_{{$sub_sub_child_role_module->id}}" class="edit_sub_sub_child_role_modules edit_roles_{{$role->id}} edit_role_modules_{{$role_module->id}} edit_sub_child_role_modules_{{$sub_child_role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_{{$sub_sub_child_role_module->id}}" class="delete_sub_sub_child_role_modules delete_roles_{{$role->id}} delete_role_modules_{{$role_module->id}} delete_sub_child_role_modules_{{$sub_child_role_module->id}}">
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="print_role_module_id_{{$sub_sub_child_role_module->id}}" class="print_sub_sub_child_role_modules print_roles_{{$role->id}} print_role_modules_{{$role_module->id}} print_sub_child_role_modules_{{$sub_child_role_module->id}}">
                                                        </td>
                                                    </tr>
                                                    <?php } }else{?>
                                                    <?php }?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                    
                                </tr>
                                <?php } }else{?>
                                <?php }?>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
            <?php } }else{?>
            <?php }?>
        </tbody>
    </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php } }else{?>
                                                    <?php }?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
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
        </form>
        <!-- close form here -->
    </div>
</div>
@endsection()