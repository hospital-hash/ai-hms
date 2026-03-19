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
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?> <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">UHID  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" placeholder="UHID " required="required" value="" autocomplete="off">
                                    <div class="patient_list"></div>
                                </div>
                            </div>
                            <div class="form-group row">
                                
                                <label class="col-lg-2 col-md-2 control-label">Patient Name  </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Select Gender</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control gender_id" id="gender_id"  readonly>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Age </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control age" name="age" id="age" placeholder="age" readonly>
                                </div>
                            </div>
                        
                        </div>
                    </div>
               </form>
            </div>
        </div>
        <!-- open charge here -->
        <!-- close charge here -->
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> Upload Image</th>
                                        <th nowrap> File Name	</th>
                                        <th nowrap>Remarks</th>
                                        <th nowrap> Add</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <tr class="odd gradeX">
                                        <td>1</td>
                                        <td><input type="file" name=""></td>
                                        <td><input type="text" class="form-control file_name" name="file_name" id="file_name" placeholder="file_name" value=""></td>
                                        <td><input type="text" class="form-control remarks" name="remarks" id="remarks" placeholder="remarks" value=""></td>
                                        <td> <a href="javascript:void(0)" class="btn btn-info m-r-20">Add</a></td>
                                    </tr>
                                    <tr class="odd gradeX">
                                        <td colspan="5" align="right"> 
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20">Submit</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20">reset</a>
                                        </td>
                                        
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
        
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()